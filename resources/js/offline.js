/* =========================================================
   SALES FIT — Offline Database + Sync (merged)
   IndexedDB storage (SFDB) and sync queue (SFSync).
   No dependencies. Vanilla JS only.
   ========================================================= */
var SFDB = (function () {
    'use strict';

    var DB_NAME = 'sales-fit-offline';
    var DB_VERSION = 1;
    var db = null;

    function open() {
        if (db) return Promise.resolve(db);
        return new Promise(function (resolve, reject) {
            var req = indexedDB.open(DB_NAME, DB_VERSION);
            req.onupgradeneeded = function (e) {
                var d = e.target.result;
                if (!d.objectStoreNames.contains('workouts')) {
                    d.createObjectStore('workouts', { keyPath: 'id' });
                }
                if (!d.objectStoreNames.contains('exercises')) {
                    d.createObjectStore('exercises', { keyPath: 'id' });
                }
                if (!d.objectStoreNames.contains('offline_sessions')) {
                    var sessStore = d.createObjectStore('offline_sessions', { keyPath: 'client_operation_id' });
                    sessStore.createIndex('sync_status', 'sync_status', { unique: false });
                }
                if (!d.objectStoreNames.contains('sync_queue')) {
                    var syncStore = d.createObjectStore('sync_queue', { keyPath: 'client_operation_id' });
                    syncStore.createIndex('sync_status', 'sync_status', { unique: false });
                }
            };
            req.onsuccess = function (e) {
                db = e.target.result;
                resolve(db);
            };
            req.onerror = function (e) {
                reject(e.target.error);
            };
        });
    }

    function tx(storeName, mode) {
        return open().then(function (d) {
            return d.transaction(storeName, mode).objectStore(storeName);
        });
    }

    function put(storeName, data) {
        return tx(storeName, 'readwrite').then(function (store) {
            return new Promise(function (resolve, reject) {
                var req = store.put(data);
                req.onsuccess = function () { resolve(req.result); };
                req.onerror = function () { reject(req.error); };
            });
        });
    }

    function get(storeName, key) {
        return tx(storeName, 'readonly').then(function (store) {
            return new Promise(function (resolve, reject) {
                var req = store.get(key);
                req.onsuccess = function () { resolve(req.result); };
                req.onerror = function () { reject(req.error); };
            });
        });
    }

    function getAll(storeName) {
        return tx(storeName, 'readonly').then(function (store) {
            return new Promise(function (resolve, reject) {
                var req = store.getAll();
                req.onsuccess = function () { resolve(req.result); };
                req.onerror = function () { reject(req.error); };
            });
        });
    }

    function remove(storeName, key) {
        return tx(storeName, 'readwrite').then(function (store) {
            return new Promise(function (resolve, reject) {
                var req = store.delete(key);
                req.onsuccess = function () { resolve(); };
                req.onerror = function () { reject(req.error); };
            });
        });
    }

    function getByIndex(storeName, indexName, value) {
        return tx(storeName, 'readonly').then(function (store) {
            var index = store.index(indexName);
            return new Promise(function (resolve, reject) {
                var req = index.getAll(value);
                req.onsuccess = function () { resolve(req.result); };
                req.onerror = function () { reject(req.error); };
            });
        });
    }

    return {
        open: open,
        put: put,
        get: get,
        getAll: getAll,
        remove: remove,
        getByIndex: getByIndex,

        saveWorkout: function (workout) { return put('workouts', workout); },
        getWorkout: function (id) { return get('workouts', id); },

        saveExercise: function (exercise) { return put('exercises', exercise); },
        getExercise: function (id) { return get('exercises', id); },

        saveOfflineSession: function (session) { return put('offline_sessions', session); },
        getOfflineSession: function (id) { return get('offline_sessions', id); },
        getPendingSessions: function () { return getByIndex('offline_sessions', 'sync_status', 'pending'); },

        addToSyncQueue: function (op) { return put('sync_queue', op); },
        getSyncQueue: function () { return getByIndex('sync_queue', 'sync_status', 'pending'); },
        removeSyncOperation: function (clientOpId) { return remove('sync_queue', clientOpId); },
        markSynced: function (clientOpId) {
            return get('sync_queue', clientOpId).then(function (op) {
                if (op) {
                    op.sync_status = 'synced';
                    return put('sync_queue', op);
                }
            });
        },

        prepareWorkoutData: function (workoutData, exercisesData) {
            return open().then(function () {
                var promises = [];
                promises.push(put('workouts', {
                    id: workoutData.id,
                    name: workoutData.name,
                    week_day: workoutData.week_day,
                    show_url: workoutData.show_url,
                    complete_url: workoutData.complete_url,
                    exercises: exercisesData.map(function (e) { return e.id; }),
                    saved_at: Date.now(),
                }));
                exercisesData.forEach(function (ex) {
                    promises.push(put('exercises', {
                        id: ex.id,
                        name: ex.name,
                        muscle_group: ex.muscle_group,
                        description: ex.description,
                        sets: ex.sets,
                        reps: ex.reps,
                        rest_seconds: ex.rest_seconds,
                        image_start: ex.image_start,
                        image_peak: ex.image_peak,
                    }));
                });
                return Promise.all(promises);
            });
        },
    };
})();

var SFSync = (function () {
    'use strict';

    var SYNC_URL = null;

    function getCsrfToken() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    function setSyncUrl(url) {
        SYNC_URL = url;
    }

    function getSyncUrl() {
        if (SYNC_URL) return SYNC_URL;

        // 1. Read from meta tag injected by Blade (absolute URL with base path)
        var meta = document.querySelector('meta[name="sync-url"]');
        if (meta && meta.getAttribute('content')) {
            SYNC_URL = meta.getAttribute('content');
            return SYNC_URL;
        }

        // 2. Fallback: browser resolves relative path against current page
        var link = document.createElement('a');
        link.href = '/workouts/sync';
        SYNC_URL = link.href;
        return SYNC_URL;
    }

    function generateUUID() {
        if (typeof crypto !== 'undefined' && crypto.randomUUID) {
            return crypto.randomUUID();
        }
        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
            var r = Math.random() * 16 | 0;
            var v = c === 'x' ? r : (r & 0x3 | 0x8);
            return v.toString(16);
        });
    }

    function createOfflineSession(workoutId, showUrl, completeUrl) {
        var clientOpId = generateUUID();
        var now = new Date().toISOString();

        var session = {
            client_operation_id: clientOpId,
            workout_id: workoutId,
            show_url: showUrl,
            complete_url: completeUrl,
            started_at: now,
            completed_at: null,
            duration_seconds: null,
            status: 'in_progress',
            sync_status: 'pending',
        };

        return SFDB.saveOfflineSession(session).then(function () {
            return SFDB.addToSyncQueue({
                client_operation_id: clientOpId,
                workout_id: workoutId,
                started_at: now,
                completed_at: null,
                duration_seconds: null,
                sync_status: 'pending',
            }).then(function () {
                return clientOpId;
            });
        });
    }

    function completeOfflineSession(clientOpId, durationSeconds) {
        var now = new Date().toISOString();

        return SFDB.getOfflineSession(clientOpId).then(function (session) {
            if (!session) return null;

            session.completed_at = now;
            session.duration_seconds = durationSeconds;
            session.status = 'completed';
            session.sync_status = 'pending';

            return SFDB.saveOfflineSession(session).then(function () {
                return SFDB.addToSyncQueue({
                    client_operation_id: clientOpId,
                    workout_id: session.workout_id,
                    started_at: session.started_at,
                    completed_at: now,
                    duration_seconds: durationSeconds,
                    sync_status: 'pending',
                }).then(function () {
                    return session;
                });
            });
        });
    }

    function processQueue() {
        return SFDB.getSyncQueue().then(function (operations) {
            if (!operations || operations.length === 0) return 0;

            var count = 0;
            var chain = Promise.resolve();

            operations.forEach(function (op) {
                chain = chain.then(function () {
                    return syncOperation(op).then(function () {
                        count++;
                    }).catch(function () {
                        // keep pending for next attempt
                    });
                });
            });

            return chain.then(function () { return count; });
        });
    }

    function syncOperation(op) {
        return fetch(getSyncUrl(), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                client_operation_id: op.client_operation_id,
                workout_id: op.workout_id,
                started_at: op.started_at,
                completed_at: op.completed_at,
                duration_seconds: op.duration_seconds,
            }),
        }).then(function (res) {
            if (res.ok) {
                return SFDB.markSynced(op.client_operation_id).then(function () {
                    return SFDB.getOfflineSession(op.client_operation_id).then(function (session) {
                        if (session) {
                            session.sync_status = 'synced';
                            return SFDB.saveOfflineSession(session);
                        }
                    });
                });
            }
            throw new Error('Sync failed');
        });
    }

    function getPendingCount() {
        return SFDB.getSyncQueue().then(function (ops) {
            return ops ? ops.length : 0;
        });
    }

    return {
        setSyncUrl: setSyncUrl,
        getSyncUrl: getSyncUrl,
        generateUUID: generateUUID,
        createOfflineSession: createOfflineSession,
        completeOfflineSession: completeOfflineSession,
        processQueue: processQueue,
        syncOperation: syncOperation,
        getPendingCount: getPendingCount,
    };
})();

window.SFSync = SFSync;
