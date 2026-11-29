<?php

namespace App\Support;

use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Str;

/**
 * BaseAwareUrlGenerator
 *
 * Extende o UrlGenerator padrão do Laravel para gerar URLs de assets que
 * respeitam o caminho base real da aplicação em cada requisição.
 *
 * Isso permite que o SALES FIT funcione em diferentes formas de acesso sem
 * quebrar o carregamento de CSS/JS/imagens:
 *
 *   - raiz do vhost (http://sales-fit.test)            ->  /build/...
 *   - subpasta do Laragon (http://localhost/sales-fit/public)
 *                                                      ->  /sales-fit/public/build/...
 *   - php artisan serve (http://127.0.0.1:8000)        ->  /build/...
 */
class BaseAwareUrlGenerator extends UrlGenerator
{
    /**
     * Caminho base (ex.: "/sales-fit/public" ou "" na raiz).
     */
    protected string $basePath = '';

    /**
     * Define o caminho base detectado para a requisição atual.
     */
    public function setBasePath(string $basePath): void
    {
        $this->basePath = trim($basePath, '/');
    }

    /**
     * Gera a URL de um asset prefixando o caminho base da aplicação.
     */
    public function asset($path, $secure = null)
    {
        if ($this->isValidUrl($path)) {
            return $path;
        }

        $root = $this->assetRoot ?: $this->formatRoot($this->formatScheme($secure));

        $url = Str::finish($this->removeIndex($root), '/').trim($path, '/');

        if ($this->basePath !== '' && str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return '/'.$this->basePath.$url;
        }

        return $url;
    }
}