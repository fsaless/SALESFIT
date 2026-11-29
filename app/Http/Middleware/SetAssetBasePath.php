<?php

namespace App\Http\Middleware;

use App\Support\BaseAwareUrlGenerator;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Detecta o caminho base da aplicação na requisição atual e ajusta a
 * geração de URLs de assets (CSS, JS e imagens) para que funcionem
 * independentemente da forma de acesso:
 *
 *   - http://sales-fit.test/                         (raiz do vhost)
 *   - http://localhost/sales-fit/public/             (subpasta do Laragon)
 *   - http://127.0.0.1:8000/                         (php artisan serve)
 */
class SetAssetBasePath
{
    public function handle(Request $request, Closure $next): Response
    {
        $basePath = $this->detectBasePath($request);

        $url = app('url');

        if ($url instanceof BaseAwareUrlGenerator) {
            $url->setBasePath($basePath);
        }

        return $next($request);
    }

    /**
     * Infere o prefixo base da aplicação a partir do SCRIPT_NAME.
     *
     * Exemplos:
     *   /sales-fit/public/index.php  ->  /sales-fit/public
     *   /index.php                   ->  ''
     */
    protected function detectBasePath(Request $request): string
    {
        $scriptName = $request->server->get('SCRIPT_NAME', '');
        $scriptName = str_replace('\\', '/', $scriptName);

        $dir = dirname($scriptName);

        if ($dir === '.' || $dir === '/' || $dir === '\\') {
            return '';
        }

        return '/'.trim($dir, '/');
    }
}