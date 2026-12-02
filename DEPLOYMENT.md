# CryptArc deployment

PHP 8.4 with Apache runs on Render. Cloudflare Pages forwards allowed routes to Render, preserving submissions and host-only session cookies. Public address: https://cryptarc.pages.dev.

## Render

Docker web service from this repository, branch `main`, root Dockerfile, Free compute plan. Set `APP_ENV=production`. Apache listens on `PORT` (default 10000). Use `/health.php` for optional HTTP health checks. Enable deployment on commits.

## Cloudflare Pages

Project `cryptarc`, connected to this GitHub repository, production branch `main`. Root directory `cloudflare`, build command `node build.mjs`, output directory `dist`. Set production and preview `LAB_ORIGIN` to the HTTPS Render service URL. The build generates `_worker.js`, which forwards only an explicit allowlist of pages and assets.

## Operation

Free Render instances sleep when idle and can take about a minute to start. Session progress is temporary and resets on restart, redeploy, or sleep. No database, accounts, uploads, or real credentials are used. Apache denies direct access to `includes/`; only application directories enter the image. Preserve the supplied metadata image byte-for-byte.

Flag checks stay server-side with CSRF protection, input bounds, and a session submission throttle. This is a self-guided educational lab with public puzzle materials, not an anti-cheating platform.
