# Security and training scope

CryptArc is a public educational puzzle lab using fictional data. Classical ciphers, a weak demo hash, source comments, and image metadata are intentional puzzle materials, not security controls.

The hosted app accepts bounded flag submissions. It offers no uploads, shell execution, remote URL fetching, accounts, or connections to real systems. Apache denies access to internal helpers. Cloudflare forwards an explicit list of routes. Session cookies are HttpOnly, Secure in production, and SameSite=Lax. Forms use CSRF tokens and a per-session submission throttle.

Use synthetic data only. Never add real credentials, production data, identifying photos, or personal metadata. Do not target services or accounts outside this lab.

Source and puzzle assets are public. This is a self-guided lab, not a competitive CTF platform or durable student record system. Progress resets when the server restarts. Report defects in a GitHub issue with a minimal reproduction using fictional data; do not include credentials or personal information.
