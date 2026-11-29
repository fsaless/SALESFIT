# SALES FIT — Guia de Deploy

## Requisitos do Servidor

| Requisito | Versão mínima |
|-----------|---------------|
| PHP | 8.1 |
| MySQL | 8.0 |
| Node.js | 18+ (para build do Vite) |
| Composer | 2.x |
| Apache com mod_rewrite | — |
| ou Nginx | — |

### Extensões PHP necessáções

- `php-mysql` (PDO MySQL)
- `php-mbstring`
- `php-xml`
- `php-curl`
- `php-zip`
- `php-gd` (upload de avatar)
- `php-bcmath`
- `php-tokenizer`
- `php-fileinfo`

## Estrutura de Diretórios

O **document root** do servidor deve apontar para a pasta `public/`:

```
sales-fit/
├── app/
├── bootstrap/
├── config/
├── database/
├── docs/
├── public/          ← DOCUMENT ROOT
│   ├── index.php
│   ├── .htaccess
│   ├── build/       ← assets Vite (CSS/JS compilados)
│   └── images/
├── resources/
├── routes/
├── storage/
└── vendor/
```

## Passo a Passo do Deploy

### 1. Copiar os arquivos

Copie todos os arquivos do projeto para o servidor, **exceto**:

- `.env` (nunca copie o `.env` local)
- `node_modules/`
- `vendor/`
- `public/build/`

### 2. Instalar dependências PHP

```bash
composer install --optimize-autoloader --no-dev
```

### 3. Configurar o `.env`

```bash
cp .env.example .env
php artisan key:generate
```

Edite o `.env` com as credenciais do servidor de produção:

```env
APP_NAME="SALES FIT"
APP_ENV=production
APP_KEY=<gerado automaticamente>
APP_DEBUG=false
APP_URL=https://seudominio.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sales_fit
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha

SESSION_DRIVER=file
SESSION_SECURE_COOKIE=true
SESSION_LIFETIME=120

FILESYSTEM_DISK=local
```

### 4. Criar o banco de dados

```sql
CREATE DATABASE sales_fit CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Executar migrations

```bash
php artisan migrate --force
```

### 6. Criar symlink do storage

```bash
php artisan storage:link
```

Isso cria o symlink `public/storage` → `storage/app/public`, necessário para servir avatares.

### 7. Build dos assets

```bash
npm install
npm run build
```

### 8. Configurar permissões

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 9. Configurar o servidor web

#### Apache

O `.htaccess` na pasta `public/` já está configurado com RewriteRules. Certifique-se de que `mod_rewrite` está habilitado:

```bash
a2enmod rewrite
systemctl restart apache2
```

#### Nginx

```nginx
server {
    listen 80;
    server_nameseudominio.com;
    root /var/www/sales-fit/public;

    add_header X-Frame-Options "DENY";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realroot$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## Comandos de Produção

| Comando | Quando usar |
|---------|-------------|
| `composer install --no-dev` | Primeiro deploy ou atualização |
| `php artisan key:generate` | Primeiro deploy |
| `php artisan migrate --force` | Deploy com novas migrations |
| `php artisan storage:link` | Primeiro deploy |
| `npm install && npm run build` | Deploy com alterações em CSS/JS |
| `php artisan config:cache` | Opcional: melhora performance |
| `php artisan route:cache` | Opcional: melhora performance |
| `php artisan view:cache` | Opcional: melhora performance |
| `php artisan config:clear` | Para limpar cache de config |
| `php artisan route:clear` | Para limpar cache de rotas |
| `php artisan view:clear` | Para limpar cache de views |

## Variáveis de Ambiente Essenciais

| Variável | Produção | Descrição |
|----------|----------|-----------|
| `APP_NAME` | `"SALES FIT"` | Nome da aplicação |
| `APP_ENV` | `production` | Ambiente |
| `APP_KEY` | *(gerado)* | Chave de criptografia |
| `APP_DEBUG` | `false` | Desativa erros detalhados |
| `APP_URL` | `https://dominio.com` | URL pública |
| `DB_CONNECTION` | `mysql` | Driver do banco |
| `DB_HOST` | `127.0.0.1` | Host do MySQL |
| `DB_PORT` | `3306` | Porta do MySQL |
| `DB_DATABASE` | `sales_fit` | Nome do banco |
| `DB_USERNAME` | *(seu usuário)* | Usuário do MySQL |
| `DB_PASSWORD` | *(sua senha)* | Senha do MySQL |
| `SESSION_DRIVER` | `file` | Driver de sessão |
| `SESSION_SECURE_COOKIE` | `true` | Cookies somente HTTPS |
| `FILESYSTEM_DISK` | `local` | Disk para avatares |

## Notas Importantes

### Avatares

- Avatares são armazenados em `storage/app/public/avatars/{user_id}/`
- O symlink `public/storage` deve existir (`php artisan storage:link`)
- Formatos aceitos: JPEG, PNG, WebP (máximo 2MB)

### Assets Vite

- Os arquivos compilados ficam em `public/build/`
- Execute `npm run build` após qualquer alteração em CSS ou JS
- Os manifests são gerados automaticamente

### Segurança

- `APP_DEBUG=false` em produção
- `SESSION_SECURE_COOKIE=true` em HTTPS
- Headers de segurança já configurados no middleware `SecurityHeaders`
- CSRF protegido em todos os formulários
- Rate limiting no perfil e avatar

### Cache

Para melhor performance em produção:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Para limpar cache:

```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
```
