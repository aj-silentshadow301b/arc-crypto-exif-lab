# CryptArc · Crypto & EXIF web lab

Six independent cryptography and file-metadata investigations with PHP, Cloudflare Pages, and Render.

**Public lab:** https://cryptarc.pages.dev

## Challenges

- Caesar / ROT Chain
- Vigenère Cipher with a source reconnaissance clue
- Repeating-key XOR
- Hash identification and a synthetic wordlist
- Base64 + XOR
- Image metadata hunt with the original EXIF/XMP evidence

Flags use `FLAG{...}` and are checked server-side against SHA-256 digests. The dashboard tracks completed challenges in the current PHP session. Hints are expandable; original evidence downloads are preserved.

## Run locally

With PHP 8.4 installed, run `php -S 127.0.0.1:8000` and open http://127.0.0.1:8000. The development server is for local use. Public hosting uses the Apache Docker image, which denies access to internal helpers.

With Docker, run `docker build -t cryptarc .`, then `docker run --rm -p 8000:10000 -e APP_ENV=local cryptarc`.

## Hosting

See [DEPLOYMENT.md](DEPLOYMENT.md) for Cloudflare Pages and Render settings. Free Render services sleep when idle; first requests can take about a minute. Progress resets on server restart, redeployment, or sleep.

## Scope

The puzzles use fictional data and deliberately weak cryptography. The app offers no uploads, shell, or connections to external attack targets. Use only synthetic materials. See [SECURITY.md](SECURITY.md).
