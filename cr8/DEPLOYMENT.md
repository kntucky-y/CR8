# Apache subdomain deployment

The deployment build is a complete Apache document root containing the Vite app, PHP API, and runtime assets.

## Build

From the project directory, run:

```sh
npm ci
npm run build:deploy
```

Upload the **contents** of `dist/` to the subdomain's document root. Do not upload the project root or `.git` directory. Keep the existing `uploads/` and `cr8images/` directories when deploying updates so user-uploaded files are not lost.

## Server requirements

- Apache 2.4 with `mod_rewrite` allowed in `.htaccess`. Keep the included `.htaccess` files to rewrite rules: with compression and cache header blocks in the root file, the dcism.org server returned a 500 for every URL.
- PHP with the `mysqli` extension and support for PHP environment variables.
- MySQL with the CR8 database and tables.
- HTTPS enabled for the subdomain.
- Write access for the PHP/web-server user to `uploads/` and `cr8images/`.

Configure these environment variables for the PHP runtime:

| Variable | Required | Purpose |
| --- | --- | --- |
| `CR8_DB_HOST` | Yes | MySQL host |
| `CR8_DB_USER` | Yes | MySQL username |
| `CR8_DB_PASSWORD` | Yes | MySQL password |
| `CR8_DB_NAME` | Yes | Database name |
| `CR8_APP_URL` | Yes for password-reset email | Public app URL, e.g. `https://shop.school.edu` |
| `CR8_ALLOWED_ORIGINS` | Only for cross-origin clients | Comma-separated exact origins; leave unset for same-origin-only API access |
| `CR8_SMTP_USERNAME` | Yes for password-reset email | SMTP username |
| `CR8_SMTP_PASSWORD` | Yes for password-reset email | SMTP password or app password |
| `CR8_SMTP_FROM` | Yes for password-reset email | Verified sender email address |
| `CR8_SMTP_HOST` | No | SMTP host; defaults to `smtp.gmail.com` |
| `CR8_SMTP_FROM_NAME` | No | Sender display name; defaults to `CR8` |

Set environment variables in the school server's Apache/PHP-FPM configuration or hosting control panel, not in committed files. If the host offers neither, copy `api/config.local.example.php` to `api/config.local.php`, fill in the values and upload it to `api/`. Git ignores that file. Environment variables take priority over it. If using a separate admin website, add its exact HTTPS origin to `CR8_ALLOWED_ORIGINS`.

## Subdomain setup

1. Ask the school server administrator to point the subdomain's DNS record to the server and configure its Apache virtual host with `dist/` as the document root.
2. Enable HTTPS and the PHP runtime for that virtual host.
3. Configure the database and PHP environment variables above, then upload the deployment build.
4. Ensure the web-server user can write to `uploads/` and `cr8images/`.
5. Test the home page, refresh a routed page, sign-in, product images, and API access at `/api/products.php`.

The project does not include a database schema export. The school database must already contain the tables expected by the PHP API.
