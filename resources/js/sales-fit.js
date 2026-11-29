/* =========================================================
   SALES FIT — runtime JavaScript
   Lightweight, progressive enhancement only.
   No dependencies. Safe on every page.
   ========================================================= */
(function () {
    'use strict';

    // ── CONFIRM MODAL ──────────────────────────────────────
    // Reusable confirm modal replacing native confirm()
    function sfConfirm(opts) {
        return new Promise(function (resolve) {
            var overlay = document.createElement('div');
            overlay.className = 'sf-confirm-overlay';
            overlay.setAttribute('role', 'dialog');
            overlay.setAttribute('aria-modal', 'true');
            overlay.setAttribute('aria-label', opts.title || 'Confirmação');

            overlay.innerHTML =
                '<div class="sf-confirm-backdrop" data-sf-confirm-close></div>' +
                '<div class="sf-confirm-modal">' +
                    '<h2 class="sf-confirm-title">' + (opts.title || '') + '</h2>' +
                    '<p class="sf-confirm-message">' + (opts.message || '') + '</p>' +
                    '<div class="sf-confirm-actions">' +
                        '<button class="sf-confirm-btn sf-confirm-btn--cancel" data-sf-confirm-cancel>' +
                            (opts.cancelText || 'Cancelar') +
                        '</button>' +
                        '<button class="sf-confirm-btn sf-confirm-btn--confirm" data-sf-confirm-ok>' +
                            (opts.confirmText || 'Confirmar') +
                        '</button>' +
                    '</div>' +
                '</div>';

            document.body.appendChild(overlay);
            overlay.offsetHeight;
            overlay.classList.add('sf-confirm-overlay--visible');

            var btnConfirm = overlay.querySelector('[data-sf-confirm-ok]');
            var btnCancel = overlay.querySelector('[data-sf-confirm-cancel]');
            var backdrop = overlay.querySelector('[data-sf-confirm-close]');

            function close(result) {
                overlay.classList.remove('sf-confirm-overlay--visible');
                setTimeout(function () {
                    if (overlay.parentNode) overlay.parentNode.removeChild(overlay);
                }, 200);
                resolve(result);
            }

            btnConfirm.addEventListener('click', function () { close(true); });
            btnCancel.addEventListener('click', function () { close(false); });
            backdrop.addEventListener('click', function () { close(false); });

            document.addEventListener('keydown', function handler(e) {
                if (e.key === 'Escape') {
                    document.removeEventListener('keydown', handler);
                    close(false);
                }
            });

            btnConfirm.focus();
        });
    }

    window.sfConfirm = sfConfirm;

    // ── NOTICE MODAL (single OK button) ────────────────────
    // Reuses sfConfirm DOM structure, single button.
    function sfNotice(opts) {
        return new Promise(function (resolve) {
            var overlay = document.createElement('div');
            overlay.className = 'sf-confirm-overlay';
            overlay.setAttribute('role', 'alertdialog');
            overlay.setAttribute('aria-modal', 'true');
            overlay.setAttribute('aria-label', opts.title || 'Aviso');

            overlay.innerHTML =
                '<div class="sf-confirm-backdrop" data-sf-confirm-close></div>' +
                '<div class="sf-confirm-modal">' +
                    '<h2 class="sf-confirm-title">' + (opts.title || '') + '</h2>' +
                    '<p class="sf-confirm-message">' + (opts.message || '') + '</p>' +
                    '<div class="sf-confirm-actions">' +
                        '<button class="sf-confirm-btn sf-confirm-btn--confirm" data-sf-confirm-ok>' +
                            (opts.buttonText || 'OK') +
                        '</button>' +
                    '</div>' +
                '</div>';

            document.body.appendChild(overlay);
            overlay.offsetHeight;
            overlay.classList.add('sf-confirm-overlay--visible');

            var btnOk = overlay.querySelector('[data-sf-confirm-ok]');
            var backdrop = overlay.querySelector('[data-sf-confirm-close]');

            function close() {
                overlay.classList.remove('sf-confirm-overlay--visible');
                setTimeout(function () {
                    if (overlay.parentNode) overlay.parentNode.removeChild(overlay);
                }, 200);
                resolve();
            }

            btnOk.addEventListener('click', close);
            backdrop.addEventListener('click', close);

            document.addEventListener('keydown', function handler(e) {
                if (e.key === 'Escape' || e.key === 'Enter') {
                    document.removeEventListener('keydown', handler);
                    close();
                }
            });

            btnOk.focus();
        });
    }

    window.sfNotice = sfNotice;

    // ── PAGE INITIALIZATION ────────────────────────────────
    // Runs on DOMContentLoaded and after PJAX swaps.
    function initPage() {
        // Animate weekly performance bars once visible.
        var bars = document.querySelectorAll('[data-bar-target]');
        if (bars.length) {
            var fillBars = function () {
                bars.forEach(function (bar) {
                    bar.style.height = (bar.dataset.barTarget || 0) + '%';
                });
            };
            if ('IntersectionObserver' in window) {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            fillBars();
                            io.disconnect();
                        }
                    });
                }, { threshold: 0.25 });
                var container = bars[0] ? bars[0].closest('.sf-bars') : null;
                if (container) {
                    io.observe(container);
                } else {
                    fillBars();
                }
            } else {
                setTimeout(fillBars, 300);
            }
        }

        // Activate the workout CTA button feedback.
        var cta = document.querySelector('[data-workout-cta]');
        if (cta) {
            cta.addEventListener('click', function () {
                cta.dataset.clicked = '1';
            });
        }

        // Smoothly stop horizontal inertial scroll lingering on the days row.
        var days = document.querySelector('.sf-days');
        if (days) {
            days.addEventListener('wheel', function (e) {
                if (Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
                    days.scrollLeft += e.deltaY;
                }
            }, { passive: true });
        }

        // ── AVATAR PREVIEW ──────────────────────────────────
        var avatarInput = document.getElementById('sf-avatar-input');
        var avatarPreview = document.getElementById('sf-avatar-preview');
        var avatarSubmit = document.getElementById('sf-avatar-submit');
        if (avatarInput && avatarPreview && avatarSubmit) {
            avatarInput.addEventListener('change', function () {
                var file = this.files[0];
                if (!file) {
                    avatarSubmit.disabled = true;
                    return;
                }
                var reader = new FileReader();
                reader.onload = function (e) {
                    avatarPreview.innerHTML = '<img class="sf-profile__avatar-preview-img" src="' + e.target.result + '" alt="Preview">';
                    avatarSubmit.disabled = false;
                };
                reader.readAsDataURL(file);
            });
        }

        // ── TOAST AUTO-DISMISS ──────────────────────────────
        var toast = document.getElementById('sf-toast');
        if (toast) {
            setTimeout(function () {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 300ms ease';
                setTimeout(function () { toast.remove(); }, 350);
            }, 4000);
        }

        // Stagger reveals for elements without explicit delay classes.
        var riseItems = document.querySelectorAll('.sf-rise:not([class*="sf-rise-"])');
        riseItems.forEach(function (el, i) {
            el.style.animationDelay = (i * 60) + 'ms';
        });

        // ── MODAL (vanilla JS) ──────────────────────────────
        document.querySelectorAll('[data-modal]').forEach(function (modal) {
            var backdrop = modal.querySelector('[data-modal-close]');
            if (backdrop) {
                backdrop.addEventListener('click', function () {
                    modal.style.display = 'none';
                });
            }
        });

        document.addEventListener('open-modal', function (e) {
            var modal = document.querySelector('[data-modal="' + e.detail + '"]');
            if (modal) modal.style.display = 'block';
        });

        // ── DROPDOWN (vanilla JS) ────────────────────────────
        document.querySelectorAll('[data-dropdown]').forEach(function (dropdown) {
            var trigger = dropdown.querySelector('[data-dropdown-trigger]');
            var menu = dropdown.querySelector('[data-dropdown-menu]');
            if (!trigger || !menu) return;

            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                var isVisible = menu.style.display !== 'none';
                menu.style.display = isVisible ? 'none' : 'block';
            });

            document.addEventListener('click', function (e) {
                if (!dropdown.contains(e.target)) {
                    menu.style.display = 'none';
                }
            });
        });

        // ── LOGOUT CONFIRMATION ────────────────────────────────
        var logoutTrigger = document.getElementById('sf-logout-trigger');
        var logoutForm = document.getElementById('sf-logout-form');
        if (logoutTrigger && logoutForm) {
            logoutTrigger.addEventListener('click', function () {
                sfConfirm({
                    title: 'Sair da conta?',
                    message: 'Tem certeza que deseja sair da sua conta?',
                    confirmText: 'Sair da conta',
                    cancelText: 'Cancelar',
                }).then(function (confirmed) {
                    if (confirmed) {
                        logoutForm.submit();
                    }
                });
            });
        }

        // ── MODO TREINO ──────────────────────────────────────
        initWorkoutMode();
    }

    // ── WORKOUT MODE (separate function for re-init) ───────
    function initWorkoutMode() {
        var root = document.getElementById('sf-start');
        if (!root) return;

        var workout, exercises;
        try {
            workout = JSON.parse(root.dataset.workout);
            exercises = JSON.parse(root.dataset.exercises);
        } catch (err) {
            console.error('SALES FIT: failed to parse workout data', err);
            return;
        }
        if (!Array.isArray(exercises) || exercises.length === 0) return;
        var totalExercises = exercises.length;
        var currentExercise = 0;
        var currentSerie = 0;
        var restInterval = null;
        var restPaused = false;
        var restRemaining = 0;
        var allowUnload = false;

        // DOM refs
        var $progressFill = document.getElementById('sf-progress-fill');
        var $progressText = document.getElementById('sf-progress-text');
        var $group = document.getElementById('sf-group');
        var $name = document.getElementById('sf-name');
        var $imgStart = document.getElementById('sf-img-start');
        var $imgPeak = document.getElementById('sf-img-peak');
        var $statSets = document.getElementById('sf-stat-sets');
        var $statReps = document.getElementById('sf-stat-reps');
        var $statRest = document.getElementById('sf-stat-rest');
        var $series = document.getElementById('sf-series');
        var $rest = document.getElementById('sf-rest');
        var $restStatus = document.getElementById('sf-rest-status');
        var $restTimer = document.getElementById('sf-rest-timer');
        var $restPause = document.getElementById('sf-rest-pause');
        var $restSkip = document.getElementById('sf-rest-skip');
        var $descText = document.getElementById('sf-desc-text');
        var $btn = document.getElementById('sf-btn');
        var $btnText = document.getElementById('sf-btn-text');

        function imgHtml(url, name, label) {
            if (url) {
                var img = document.createElement('img');
                img.src = url;
                img.alt = name + ' \u2014 ' + label;
                img.loading = 'lazy';
                var wrapper = document.createElement('div');
                wrapper.appendChild(img);
                return wrapper.innerHTML;
            }
            return '<div class="sf-start__img-placeholder"><svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 6.5h11M6.5 17.5h11M3 12h3m12 0h3M7.5 6.5L12 3l4.5 3.5M7.5 17.5L12 21l4.5-3.5"/></svg><span>Imagem em breve</span></div>';
        }

        function renderExercise(idx) {
            var ex = exercises[idx];
            $group.textContent = ex.muscle_group;
            $name.textContent = ex.name;
            $imgStart.innerHTML = imgHtml(ex.image_start, ex.name, 'início');
            $imgPeak.innerHTML = imgHtml(ex.image_peak, ex.name, 'pico');
            $statSets.textContent = ex.sets;
            $statReps.textContent = ex.reps;
            $statRest.textContent = ex.rest_seconds + 's';
            $descText.textContent = ex.description || '';

            var seriesHtml = '';
            for (var s = 1; s <= ex.sets; s++) {
                var cls = s === 1 ? 'sf-start__serie sf-start__serie--active' : 'sf-start__serie';
                seriesHtml += '<div class="' + cls + '" data-serie="' + s + '"><span class="sf-start__serie-num">' + s + '</span><span class="sf-start__serie-label">SÉRIE ' + s + '</span></div>';
            }
            $series.innerHTML = seriesHtml;

            var pct = ((idx + 1) / totalExercises) * 100;
            $progressFill.style.width = pct + '%';
            $progressText.textContent = 'EXERCÍCIO ' + (idx + 1) + ' DE ' + totalExercises;

            var announcer = document.getElementById('sf-sr-announce');
            if (announcer) {
                announcer.textContent = 'Exercício ' + (idx + 1) + ' de ' + totalExercises + ': ' + ex.name + ', ' + ex.sets + ' séries';
            }

            currentSerie = 0;
            updateBtn();
        }

        function updateBtn() {
            var ex = exercises[currentExercise];
            if (currentSerie >= ex.sets) {
                if (currentExercise < totalExercises - 1) {
                    $btnText.textContent = 'PRÓXIMO EXERCÍCIO \u2192';
                    $btn.className = 'sf-start__btn sf-start__btn--next';
                } else {
                    $btnText.textContent = 'FINALIZAR TREINO';
                    $btn.className = 'sf-start__btn sf-start__btn--finish';
                }
            } else {
                $btnText.textContent = 'INICIAR SÉRIE ' + (currentSerie + 1);
                $btn.className = 'sf-start__btn';
            }
        }

        function markSerieDone(serieNum) {
            var items = $series.querySelectorAll('.sf-start__serie');
            items.forEach(function (item) {
                var s = parseInt(item.dataset.serie, 10);
                if (s === serieNum) {
                    item.classList.add('sf-start__serie--done');
                    item.classList.remove('sf-start__serie--active');
                } else if (s === serieNum + 1) {
                    item.classList.add('sf-start__serie--active');
                }
            });
        }

        function formatTime(seconds) {
            var m = Math.floor(seconds / 60);
            var s = seconds % 60;
            return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
        }

        function startRest(seconds) {
            restRemaining = seconds;
            restPaused = false;
            $rest.style.display = 'flex';
            $restStatus.textContent = 'DESCANSO';
            $restStatus.className = 'sf-start__rest-status';
            $restTimer.textContent = formatTime(restRemaining);
            $restPause.textContent = 'PAUSAR';

            clearInterval(restInterval);
            restInterval = setInterval(function () {
                if (restPaused) return;
                restRemaining--;
                if (restRemaining <= 0) {
                    restRemaining = 0;
                    clearInterval(restInterval);
                    restInterval = null;
                    $restTimer.textContent = '00:00';
                    $restStatus.textContent = 'DESCANSO FINALIZADO';
                    $restStatus.className = 'sf-start__rest-status sf-start__rest-status--done';
                    updateBtn();
                } else {
                    $restTimer.textContent = formatTime(restRemaining);
                }
            }, 1000);
        }

        function stopRest() {
            clearInterval(restInterval);
            restInterval = null;
            $rest.style.display = 'none';
        }

        $restPause.addEventListener('click', function () {
            restPaused = !restPaused;
            $restPause.textContent = restPaused ? 'CONTINUAR' : 'PAUSAR';
            if (restPaused) {
                $restStatus.textContent = 'DESCANSO PAUSADO';
                $restStatus.className = 'sf-start__rest-status sf-start__rest-status--paused';
            } else {
                $restStatus.textContent = 'DESCANSO';
                $restStatus.className = 'sf-start__rest-status';
            }
        });

        $restSkip.addEventListener('click', function () {
            restRemaining = 0;
            clearInterval(restInterval);
            restInterval = null;
            $restTimer.textContent = '00:00';
            $restStatus.textContent = 'DESCANSO FINALIZADO';
            $restStatus.className = 'sf-start__rest-status sf-start__rest-status--done';
            updateBtn();
        });

        $btn.addEventListener('click', function () {
            var ex = exercises[currentExercise];

            if (currentSerie >= ex.sets) {
                stopRest();
                if (currentExercise < totalExercises - 1) {
                    currentExercise++;
                    renderExercise(currentExercise);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    var exerciseEl = document.getElementById('sf-exercise');
                    if (exerciseEl) {
                        exerciseEl.focus({ preventScroll: true });
                    }
                } else {
                    allowUnload = true;
                    $btn.disabled = true;
                    $btnText.textContent = 'FINALIZANDO...';

                    var doFinish = function () {
                        fetch(workout.complete_url, {
                            method: 'PATCH',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                            },
                        }).then(function (res) {
                            if (res.ok) {
                                window.location.href = workout.show_url;
                            } else {
                                throw new Error('Server error');
                            }
                        }).catch(function () {
                            if (typeof window.SFSync !== 'undefined') {
                                window.SFSync.createOfflineSession(workout.id, workout.show_url, workout.complete_url)
                                    .then(function (clientOpId) {
                                        return window.SFSync.completeOfflineSession(clientOpId, 0);
                                    })
                                    .then(function () {
                                        $btnText.textContent = 'TREINO SALVO OFFLINE';
                                        $btn.className = 'sf-start__btn sf-start__btn--finish';
                                        $btn.disabled = false;
                                        sfNotice({
                                            title: 'Treino salvo offline',
                                            message: 'Treino salvo neste dispositivo. Será sincronizado quando a internet voltar.',
                                            buttonText: 'OK',
                                        }).then(function () {
                                            window.location.href = workout.show_url;
                                        });
                                    })
                                    .catch(function () {
                                        allowUnload = false;
                                        $btn.disabled = false;
                                        $btnText.textContent = 'FINALIZAR TREINO';
                                        alert('Erro ao salvar treino. Tente novamente.');
                                    });
                            } else {
                                allowUnload = false;
                                $btn.disabled = false;
                                $btnText.textContent = 'FINALIZAR TREINO';
                                alert('Erro de conexão. Verifique sua internet.');
                            }
                        });
                    };

                    if (typeof window.SFSync !== 'undefined') {
                        window.SFSync.createOfflineSession(workout.id, workout.show_url, workout.complete_url)
                            .then(function () {
                                if (navigator.onLine) {
                                    doFinish();
                                } else {
                                    return window.SFSync.completeOfflineSession(
                                        window.SFSync.generateUUID(), 0
                                    ).then(function () {
                                        $btnText.textContent = 'TREINO SALVO OFFLINE';
                                        sfNotice({
                                            title: 'Treino salvo offline',
                                            message: 'Treino salvo neste dispositivo. Será sincronizado quando a internet voltar.',
                                            buttonText: 'OK',
                                        }).then(function () {
                                            window.location.href = workout.show_url;
                                        });
                                    });
                                }
                            })
                            .catch(function () {
                                doFinish();
                            });
                    } else {
                        doFinish();
                    }
                }
                return;
            }

            currentSerie++;
            markSerieDone(currentSerie);

            if (currentSerie >= ex.sets) {
                stopRest();
                updateBtn();
            } else {
                startRest(ex.rest_seconds);
            }
        });

        // ── EXIT CONFIRMATION (custom modal) ─────────────────
        var backLink = document.querySelector('.sf-start__back');
        if (backLink) {
            backLink.addEventListener('click', function (e) {
                e.preventDefault();
                sfConfirm({
                    title: 'Sair do treino?',
                    message: 'Seu progresso atual será perdido.',
                    confirmText: 'Sair do treino',
                    cancelText: 'Cancelar',
                }).then(function (confirmed) {
                    if (confirmed) {
                        allowUnload = true;
                        window.location.href = backLink.href;
                    }
                });
            });
        }

        // ── BEFOREUNLOAD PROTECTION ──────────────────────────
        window.addEventListener('beforeunload', function (e) {
            if (allowUnload) return;
            e.preventDefault();
            e.returnValue = '';
        });

        renderExercise(0);
    }

    // ── PJAX NAVIGATION ────────────────────────────────────
    // Intercepts internal link clicks and swaps content
    // without full page reload. Uses SW cache when offline.
    (function initPJAX() {
        var mainContent = document.getElementById('sf-main');
        if (!mainContent) return;

        var isNavigating = false;

        function shouldIntercept(anchor) {
            if (!anchor || !anchor.href) return false;
            if (anchor.target === '_blank') return false;
            if (anchor.hasAttribute('data-no-pjax')) return false;
            if (anchor.protocol !== location.protocol) return false;
            if (anchor.hostname !== location.hostname) return false;
            // Don't intercept hash-only links
            if (anchor.pathname === location.pathname && anchor.hash) return false;
            // Don't intercept same-page links
            if (anchor.pathname === location.pathname && anchor.search === location.search) return false;
            return true;
        }

        function updateActiveNav(pathname) {
            var navItems = document.querySelectorAll('.sf-nav__item');
            navItems.forEach(function (item) {
                var href = item.getAttribute('href');
                var isActive = href === '/' ? pathname === '/' : pathname.startsWith(href);
                item.classList.toggle('sf-nav__item--active', isActive);
                if (isActive) {
                    item.setAttribute('aria-current', 'page');
                } else {
                    item.removeAttribute('aria-current');
                }
            });
        }

        document.addEventListener('click', function (e) {
            if (isNavigating) return;

            var anchor = e.target.closest('a');
            if (!shouldIntercept(anchor)) return;

            // Don't intercept the workout back link (it has its own confirm logic)
            if (anchor.closest('.sf-start__back')) return;

            e.preventDefault();

            var url = anchor.href;

            isNavigating = true;
            mainContent.style.opacity = '0.6';
            mainContent.style.transition = 'opacity 150ms ease';

            fetch(url, { headers: { 'Accept': 'text/html' } })
                .then(function (response) {
                    if (!response.ok) throw new Error('Network error');
                    return response.text();
                })
                .then(function (html) {
                    var parser = new DOMParser();
                    var doc = parser.parseFromString(html, 'text/html');

                    var newContent = doc.getElementById('sf-main');
                    if (!newContent) {
                        window.location.href = url;
                        return;
                    }

                    // Update content
                    mainContent.innerHTML = newContent.innerHTML;

                    // Update title
                    var newTitle = doc.querySelector('title');
                    if (newTitle) document.title = newTitle.textContent;

                    // Update active nav
                    var parsedUrl = new URL(url);
                    updateActiveNav(parsedUrl.pathname);

                    // Update workout-mode class
                    var appDiv = document.querySelector('.sf-app');
                    var newAppDiv = doc.querySelector('.sf-app');
                    if (appDiv && newAppDiv) {
                        appDiv.className = newAppDiv.className;
                    }

                    // Push to history
                    history.pushState({}, '', url);

                    // Scroll to top
                    window.scrollTo({ top: 0 });

                    // Re-init page JS
                    mainContent.style.opacity = '1';
                    initPage();

                    isNavigating = false;
                })
                .catch(function () {
                    // Fallback: full navigation (SW will serve from cache)
                    window.location.href = url;
                });
        });

        // Handle browser back/forward
        window.addEventListener('popstate', function () {
            isNavigating = true;
            mainContent.style.opacity = '0.6';

            fetch(location.href, { headers: { 'Accept': 'text/html' } })
                .then(function (response) {
                    if (!response.ok) throw new Error('Network error');
                    return response.text();
                })
                .then(function (html) {
                    var parser = new DOMParser();
                    var doc = parser.parseFromString(html, 'text/html');

                    var newContent = doc.getElementById('sf-main');
                    if (!newContent) {
                        window.location.reload();
                        return;
                    }

                    mainContent.innerHTML = newContent.innerHTML;

                    var newTitle = doc.querySelector('title');
                    if (newTitle) document.title = newTitle.textContent;

                    updateActiveNav(location.pathname);

                    var appDiv = document.querySelector('.sf-app');
                    var newAppDiv = doc.querySelector('.sf-app');
                    if (appDiv && newAppDiv) {
                        appDiv.className = newAppDiv.className;
                    }

                    window.scrollTo({ top: 0 });
                    mainContent.style.opacity = '1';
                    initPage();
                    isNavigating = false;
                })
                .catch(function () {
                    window.location.reload();
                });
        });
    })();

    // ── INIT ───────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', initPage);
})();
