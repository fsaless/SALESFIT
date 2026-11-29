# SALES FIT — notas de execução

## Ambiente (necessário)
- PHP >= 8.1
- Composer
- Node.js + npm
- No Windows deste ambiente, o `composer` precisa de duas variáveis porque existem duas "instâncias" conflitantes:
  - `COMPOSER` aponta para `C:\laragon\bin\composer` (inexistente) → deve ser **removida** antes de rodar composer.
  - `COMPOSER_HOME` deve apontar para `C:\Users\lf887\.composer` (criar a pasta uma vez).
  - Exemplo (PowerShell): `Remove-Item Env:COMPOSER -ErrorAction SilentlyContinue; $env:COMPOSER_HOME = "C:\Users\lf887\.composer"`

## Como rodar (etapa 1)
1. `composer install` (já feito)
2. `npm install && npm run build` (gera `public/build/...`)
3. `php artisan key:generate` (já feito)
4. `php artisan serve` → http://127.0.0.1:8000

## Comandos úteis
- `php artisan route:list` → confirma as 4 rotas da etapa 1.
- `php artisan optimize` → cacheia bootstrap (já testado sem erros).
- `php artisan view:clear`

## Estrutura de pastas criada/decisões
- `app/Http/Controllers/DashboardController.php` → dados demonstrativos isolados em métodos `build*` para fácil substituição.
- `app/Http/Controllers/PagesController.php` → páginas temporárias (`/workouts`, `/progress`, `/profile`).
- `routes/web.php` → rotas nomeadas: `dashboard`, `workouts`, `progress`, `profile`.
- `resources/views/layouts/app.blade.php` → layout principal (sidebar no desktop, bottom-nav no mobile, header no topo do mobile).
- `resources/views/components/` → `header`, `bottom-nav`, `sidebar`, `stat-card`, `workout-card`, `day-card`, `icon` (sprite SVG inline).
- `resources/views/dashboard/index.blade.php` → Dashboard completo (saudação, treino de hoje, progresso com anel, próximos treinos, desempenho semanal).
- `resources/views/pages/placeholder.blade.php` → usada para as 3 rotas temporárias.
- `resources/css/sales-fit.css` → identidade visual completa (tokens, layout, componentes, responsivo, animações de entrada).
- `resources/js/sales-fit.js` → animação das barras via IntersectionObserver (vanilla JS).
- `public/images/`, `public/images/exercises/` → prontas para receber imagens.
- `public/images/logo-sales-fit.svg` → logo placeholder (substituível por `logo-sales-fit.png` sem tocar no código).
- `public/images/exercise-placeholder.svg` → imagem ilustrativa do treino de hoje (substituível via `workout['image']`).

## Preparado para a próxima etapa
- Controller isolado em métodos `build*` que retornam arrays — basta trocar o conteúdo de cada método por consultas a Models.
- página de Workout CTA (`data-workout-cta`) já em hover/click handlers no JS; quando a tela de treino existir é só apontar `href`.
- Logo PNG entra automaticamente se o arquivo `public/images/logo-sales-fit.png` existir.
- Imagem do treino entra automaticamente se `workout['image']` apontar para um arquivo existente.
- Pasta `public/images/exercises/` já existe para abrigar as ilustrações dos exercícios.
- O que **não** foi feito (próximas etapas): banco de dados, migrations, models, autenticação, usuários, exercícios, conclusão, histórico, gráficos reais, metas, API.

## Layout
- Mobile-first. Bottom-nav fixa respeita `safe-area-inset-bottom`. Última seção tem padding-bottom para nunca ficar escondida sob a nav.
- Seção "Próximos treinos" é a única com scroll horizontal controlado; demais nunca rolam na horizontal.
- A partir de 1024px: sidebar à esquerda + dashboard em grid, sem bottom-nav/header mobile.

## Carregamento de assets (CSS/JS/imagens)
- O CSS principal vive em `resources/css/sales-fit.css` e é servido pelo Vite via `@vite([...])` no `layouts/app.blade.php` (`vite.config.js` aponta para `sales-fit.css`/`sales-fit.js`).
- **Produção**: `npm run build` gera `public/build/manifest.json`; o HTML emite `<link href="/build/assets/sales-fit-*.css">`.
- **Desenvolvimento**: `npm run dev` inicia o Vite em http://localhost:5173 e cria `public/hot`; o layout passa a referenciar o servidor de dev.
- **Correção de subpasta (importante)**: a aplicação roda sob `http://localhost/sales-fit/public/` no Laragon. Para os assets não quebrarem (404 de `/build/...` apontando para a raiz errada), existe:
  - `app/Support/BaseAwareUrlGenerator.php` — estende o `UrlGenerator` e prefixa o caminho base real (ex.: `/sales-fit/public`) nas URLs de assets.
  - `app/Http/Middleware/SetAssetBasePath.php` — detecta o base path via `SCRIPT_NAME` e aplica ao gerador (registrado como middleware global no `Kernel`).
  - `app/Providers/AppServiceProvider.php` — rebind do singleton `url` para `BaseAwareUrlGenerator`.
  - Funciona igualmente em: vhost raiz (`sales-fit.test`), subpasta do Laragon e `php artisan serve`.

## Banco de dados (Parte 2.1)
- Conexão: MySQL 8 (Laragon, `127.0.0.1:3306`, root sem senha). Banco: **`sales_fit`** (`DB_DATABASE` no `.env`). Criado com `CREATE DATABASE sales_fit CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci`.
- Tabelas: `workouts` (name, week_day, description, is_rest_day), `exercises` (name, muscle_group, description, sets, reps em string p/ faixas "8-12", rest_seconds, image), `workout_exercise` (workout_id, exercise_id, position, sets/reps/rest_seconds específicos, FKs com cascade, índices em workout_id/exercise_id/(workout_id,position) e unique (workout_id,exercise_id)).
- Models: `app/Models/Workout.php`, `Exercise.php`, `WorkoutExercise.php`.
  - `Workout::exercises()` → belongsToMany com `withPivot('position','sets','reps','rest_seconds')`, `withTimestamps()`, `orderByPivot('position')`.
  - `Workout::workoutExercises()` → hasMany de `WorkoutExercise` (valores específicos por treino).
  - `Exercise::workouts()` → belongsToMany inverso, mesma config de pivot.
  - `WorkoutExercise` → belongsTo de `Workout` e `Exercise`; `$table = 'workout_exercise'`.
- Imagens de exercício: campo `image` espera `images/exercises/nome-do-exercicio.webp` (pasta `public/images/exercises/` já existe).
- Migrations: `2026_08_20_142834_create_workouts_table`, `2026_08_20_142834_create_exercises_table`, `2026_08_20_142835_create_workout_exercise_table` (rodadas no batch 1). As tabelas padrão (users, password_reset_tokens, failed_jobs, personal_access_tokens) também foram migradas.
- Testado via script temporário: ordem preservada (position), valores específicos por treino (mesmo exercício com 5x6-10 num treino e 3x8 noutro), relação inversa Exercise->workouts, WorkoutExercise intermediário e flag de descanso. Dados de teste removidos ao final (tabelas com 0 linhas).
- Não criado ainda: factories, controllers, telas, auth (conforme escopo da Parte 2.1).

## Seeders (Parte 2.1)
- `database/seeders/ExerciseSeeder.php` → 26 exercícios oficiais com valores padrão (sets/reps/rest) e imagem `images/exercises/{slug}.webp` (via `Str::slug`).
- `database/seeders/WorkoutSeeder.php` → 7 treinos da divisão semanal (Seg à Dom; Sáb e Dom = `is_rest_day` true).
- `database/seeders/WorkoutExerciseSeeder.php` → associa exercícios aos treinos via `sync` com `position` (1..n) e valores específicos de sets/reps/rest por treino no pivot.
- `DatabaseSeeder.php` chama os 3 na ordem (exercises → workouts → workout_exercise).
- Rodar: `php artisan migrate:fresh --seed` → 7 workouts, 26 exercises, 28 associações (Panturrilha e Agachamento Búlgaro aparecem em 2 treinos cada).
- Seeders são idempotentes (`updateOrCreate` + `sync`); podem ser reexecutados com `php artisan db:seed`.

## Tela de Treinos (Parte 2.2)
- Rotas: `workouts` (`GET /workouts` → `WorkoutController@index`) e `workouts.show` (`GET /workouts/{workout}` → `WorkoutController@show`, estrutura preparada para a próxima etapa).
- `app/Http/Controllers/WorkoutController.php` — index carrega via Eloquent com `withCount('exercises')` e ordena por `FIELD(week_day, ...)` (Seg→Dom); show usa `loadCount('exercises')`.
- Views: `resources/views/workouts/index.blade.php` (cards da divisão semanal) e `resources/views/workouts/show.blade.php` (transição "Em breve").
- Cards: treino ativo é `<a>` para `workouts.show` com nome/dia/contagem de exercícios/badge "Hoje"; descanso é `<div>` com badge "DESCANSO" (estilo tracejado/muted) e sem link.
- CSS novo em `resources/css/sales-fit.css`: `.sf-wgrid`, `.sf-wcard` (+ `--rest`, `--today`), `.sf-wcard__*`, `.sf-wlist__count`. Grid: 1 col mobile → 2 (≥600px) → 3 (≥1024px).
- `PagesController` perdeu o método `workouts()` (rota agora usa `WorkoutController`).
- Testado: subpasta e raiz (artisan serve) com as 4 páginas OK; contagens 5/7/5/7/4; descansos Sáb/Dom como não-link; `/workouts/{id}` (1=Quadríceps, 5=Glúteos, 6=Descanso) OK; logs sem novos erros.

## Tela individual do treino + exercícios (Parte 2.2 — prompt 2/2)
- `WorkoutController@show` agora carrega `exercises` via relacionamento (ordem pelo pivot `position`, com `sets`/`reps`/`rest_seconds` específicos) e passa `exerciseCount` + `totalSets` (soma dos `sets` do pivot).
- `resources/views/workouts/show.blade.php` → hero (`sf-whero`: dia, nome, N exercícios / M séries) + seção EXERCÍCIOS (`sf-exgrid`) com cards `sf-excard` (thumbnail com placeholder se `image` vazia, grupo muscular, chips de séries/repetições/descanso, botão "Ver exercício" → `exercises.show`). Descanso mostra "Dia de descanso" sem lista. Botão "Voltar aos treinos" (`sf-btn--ghost`).
- `app/Http/Controllers/ExerciseController.php` (novo) → `show(Exercise $exercise)` com Route Model Binding; rota `GET /exercises/{exercise}` → `exercises.show`.
- `resources/views/exercises/show.blade.php` → placeholder "Em breve" (próxima etapa).
- CSS novo: `.sf-whero*`, `.sf-exgrid`, `.sf-excard*`, `.sf-btn--ghost`, `.sf-wback` (1 col mobile → 2 col ≥600px).
- Dados reais: Quadríceps 5 ex / 17 séries, Peito 7/22, Posterior 5/18, Costas 7/23, Glúteos 4/13; Agachamento Búlgaro = 3x10/90s (Quadríceps) e 3x10-12/60s (Glúteos). Ordem exata do pivot.
- Testado: `/workouts` → `/workouts/{1..7}` → `/exercises/{id}` todos 200; 404 para exercício inexistente; sidebar e bottom-nav marcam "Treinos" ativo; logs sem erros da aplicação.
- **Atenção**: `php artisan serve` cria processo filho que sobrevive ao `Stop-Process` do pai; para limpar use `Stop-Process` por match de CommandLine (portas).

## Tela de detalhes do exercício (Parte 2.3)
- Rota mudou para **aninhada**: `GET /workouts/{workout}/exercises/{exercise}` → `exercises.show` (Route Model Binding nos dois parâmetros). A rota plana `/exercises/{exercise}` foi removida.
- `app/Http/Controllers/ExerciseController.php` → `show(Workout $workout, Exercise $exercise)` busca o exercício com `$workout->exercises()->where('exercises.id', ...)->firstOrFail()` — valida que o exercício pertence ao treino e já traz o pivot com os valores específicos; retorna **404** se o exercício não pertencer ao treino, se não existir, ou se o treino não existir.
- `resources/views/exercises/show.blade.php` → tela completa: barra superior (voltar + nome), imagem grande (placeholder elegante se `image` vazia/inexistente; `<img alt="nome">` quando existir), nome + pill do grupo muscular, cards SÉRIES / REPETIÇÕES / DESCANSO (valores do **pivot**, específicos do treino), seções "Como executar" (descrição do banco, com mensagem discreta se vazia) e "Dicas" (preparada para próxima etapa), botão "Voltar ao treino" (→ `workouts.show` do treino de origem).
- `resources/views/workouts/show.blade.php` → link "Ver exercício" agora usa `route('exercises.show', [$workout, $exercise])`.
- CSS novo: `.sf-exdetail__*` (top/back/media/heading/group/name), `.sf-exinfo__*` (3 cards), `.sf-exdetail__section`/`__text`/`__empty`, `.sf-exdetail__backbar`. Desktop: imagem limitada a 720px centralizada, grid de info com max-width 560px — sem exagerar a imagem.
- Testado: valores específicos por treino (Agachamento Búlgaro = 3x10/90s no Quadríceps, 3x10-12/60s nos Glúteos); 404 para exercício que não pertence ao treino, exercício inexistente e treino inexistente; `<img>` com alt quando imagem existe e placeholder quando não; botões de retorno apontam para o treino correto; logs sem erros da aplicação.

## Imagens dos exercícios (Parte 2.4)
- `database/seeders/ExerciseSeeder.php` → trocou `Str::slug($name)` por um mapa explícito `IMAGE_SLUGS` (nome → slug) para garantir **exatamente** o padrão solicitado: minúsculas, sem acentos, com hífen e sem preposições. Corrigiu 4 casos que o slug gerava diferente: `crucifixo-crossover.webp` (era `crucifixocrossover`), `desenvolvimento-ombro.webp` (era `...-de-ombro`), `triceps-polia.webp` (era `triceps-na-polia`), `gluteo-polia.webp` (era `gluteo-na-polia`).
- Reexecutado `php artisan db:seed --class=ExerciseSeeder` (idempotente via `updateOrCreate`) → **26/26 exercícios** com `image = images/exercises/{slug}.webp` no padrão exato.
- Arquivos físicos **ainda não existem** em `public/images/exercises/` (0 arquivos) — a tela de detalhes continua mostrando o placeholder (`file_exists` no Blade) sem quebrar.
- URL da imagem: `asset($exercise->image)` já funciona corretamente no ambiente (BaseAwareUrlGenerator cobre subpasta e raiz) — verificado em ambos os cenários.
- Verificado: fluxo completo `/` `/workouts` `/workouts/1` `/workouts/1/exercises/4` = 200; detalhe dos 4 nomes corrigidos abre com placeholder; acesso indevido do Crucifixo no Quadríceps retorna 404 (pertence ao Peito); logs sem novos erros.

## Validação das imagens (Parte 2.4 — prompt 2/2)
- **Estado físico**: `public/images/exercises/` está VAZIA — **0/26 imagens disponíveis** (todos os 26 arquivos faltam: afundo, leg-press, cadeira-extensora, agachamento-bulgaro, panturrilha, supino-maquina, supino-inclinado, crucifixo-crossover, desenvolvimento-ombro, elevacao-lateral, triceps-polia, triceps-frances, mesa-flexora, stiff, cadeira-flexora, flexora-unilateral, puxada-frontal, remada-curvada, remada-baixa, remada-cavalinho, rosca-direta, rosca-martelo, rosca-scott, hip-thrust, gluteo-polia, cadeira-abdutora).
- **Decisão conforme escopo**: não inventar/baixar/embutir imagens externas. Placeholders continuam ativos para todos os exercícios; quando o arquivo for adicionado, o `<img>` com `alt` correto é renderizado automaticamente (lógica `file_exists` já no Blade).
- Testado (subpasta e raiz): `/workouts/1/exercises/1` (Afundo), `/workouts/1/exercises/2` (Leg Press), `/workouts/2/exercises/6` (Supino Máquina), `/workouts/4/exercises/17` (Puxada Frontal), `/workouts/5/exercises/24` (Hip Thrust) → 200 com placeholder, layout intacto.
- Validação com webp temporário: `<img src=".../afundo.webp" alt="Afundo">` renderiza e placeholder some; servidor responde 200 `image/webp`; CSS usa `object-fit: cover` + `aspect-ratio 4/3` (sem deformação); `alt` usa o nome do exercício. Arquivo temporário removido (pasta volta a 0 arquivos).
- Logs: nenhum novo erro; processos órfãos: 0. Nenhuma view/CSS/controller alterado nesta etapa.

## Duas imagens por exercício (Parte 2.5)
- **Migration**: `2026_08_22_100000_add_image_start_and_image_peak_to_exercises_table.php` — adiciona `image_start` e `image_peak` (nullable) à tabela `exercises`, após o campo `image` (preservado). Rodada no batch 2.
- **Model Exercise**: `$fillable` agora inclui `image_start` e `image_peak` (além dos campos existentes).
- **ExerciseSeeder**: para cada um dos 26 exercícios, gera os 3 caminhos via mapa `IMAGE_SLUGS`: `images/exercises/{slug}.webp` (antigo), `images/exercises/{slug}_start.webp`, `images/exercises/{slug}_peak.webp`. Exemplo: afundo → `afundo.webp`, `afundo_start.webp`, `afundo_peak.webp`. Mantido `updateOrCreate` idempotente.
- **View `exercises/show.blade.php`**: seção `sf-exdetail__media` substituída por `sf-exdetail__dual` com duas colunas `sf-exdetail__dual-col` (INÍCIO / PICO). Cada coluna tem label `sf-exdetail__dual-label` + img (quando arquivo existe com `alt="Nome — início"`) ou placeholder (quando não existe). `file_exists` protege cada imagem individualmente (uma pode existir e a outra não).
- **CSS**: `.sf-exdetail__dual` usa `grid-template-columns: 1fr 1fr` (lado a lado sempre, mobile e desktop). Labels `sf-exdetail__dual-label` em laranja `#FF9418`, 10px uppercase. Imagens e placeholders herdam `aspect-ratio: 4/3`, `object-fit: cover`, `border-radius`, `border: 1px solid var(--sf-border)`, `box-shadow`. Desktop (≥1024px): `max-width: 720px; margin-inline: auto` centraliza.
- **Dados verificados**: 26 exercícios com `image_start` ✓, 26 com `image_peak` ✓, caminhos no padrão `{slug}_start.webp` / `{slug}_peak.webp` ✓.
- **Testes (5 rotas指定adas)**:
  - `/workouts/1/exercises/1` (Afundo) → 200, 2 placeholders, labels INÍCIO e PICO, pivot 3 séries ✓
  - `/workouts/1/exercises/2` (Leg Press) → 200, 2 placeholders, labels INÍCIO e PICO, pivot 4 séries ✓
  - `/workouts/2/exercises/6` (Supino Máquina) → 200, 2 placeholders, labels ✓
  - `/workouts/4/exercises/17` (Puxada Frontal) → 200, 2 placeholders, labels ✓
  - `/workouts/5/exercises/24` (Hip Thrust) → 200, 2 placeholders, labels ✓
  - Workout detail `/workouts/1` → 200, cards de exercícios intactos ✓
  - Dashboard `/` → 200, grid intacto ✓
  - CSS compilado com grid dual 1fr 1fr, aspect-ratio 4/3, object-fit cover ✓
  - Logs: 0 erros. Nenhuma view/CSS/controller existente alterado (apenas exercises/show.blade.php e sales-fit.css).
- **Arquivos não físicos**: 52 arquivos esperados (26 `_start.webp` + 26 `_peak.webp`) ainda não existem em `public/images/exercises/`. Placeholders continuam funcionando. Campo `image` antigo preservado para remoção futura.
