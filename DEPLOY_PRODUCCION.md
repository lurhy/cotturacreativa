# Deploy a Producción (Cottura Creativa)

## 1) Pre-deploy (backup)

- Backup de base de datos.
- Backup de archivos críticos:
  - `.env`
  - `storage/`
  - `storage2/`
  - `config/` (si hay cambios manuales en servidor)

## 2) Actualizar código desde GitHub

```bash
git fetch origin
git checkout main
git pull origin main
```

## 3) Dependencias (si aplica)

```bash
composer install --no-dev --optimize-autoloader
```

> Si usan pipeline/build externo, ejecutar también el paso de assets correspondiente.

## 4) Limpiar cachés de October/Laravel

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

## 5) Verificaciones funcionales rápidas

- Abrir:
  - `/robots.txt`
  - `/sitemap.xml`
- Confirmar que responden `200 OK`.
- Validar páginas clave:
  - `/`
  - `/about`
  - `/services`
  - `/artists`
  - `/shop`

## 6) Verificaciones SEO rápidas

- En el HTML de páginas públicas confirmar:
  - `title` con marca **Cottura Creativa**
  - `meta description`
  - `link rel="canonical"`
  - `og:title`, `og:description`, `og:image`, `og:url`, `og:site_name`
  - `twitter:title`, `twitter:description`, `twitter:card`, `twitter:image`, `twitter:site`
  - `hreflang` + `x-default`
- En checkout/transaccionales confirmar `noindex, nofollow`.

## 7) Search Console

- Enviar/reenviar: `https://cotturacreativa.com/sitemap.xml`
- Solicitar inspección/indexación de URLs clave.
- Revisar cobertura durante 2–4 semanas.

## 8) Rollback rápido

Si hay problema:

```bash
git log --oneline -n 5
git reset --hard <commit_anterior_estable>
php artisan config:clear
php artisan cache:clear
```

## Notas

- `APP_NAME` debe permanecer como `Cottura Creativa` en `.env`.
- `APP_URL` debe apuntar a `https://cotturacreativa.com`.
- El sitemap es dinámico (ruta `/sitemap.xml` desde `plugins/quivi/spaghettiboost/routes.php`).
