<?php
declare(strict_types=1);
ini_set('session.use_strict_mode', '1');
session_name('cryptarc_session');
session_set_cookie_params(['lifetime'=>0, 'path'=>'/', 'secure'=>getenv('APP_ENV') === 'production', 'httponly'=>true, 'samesite'=>'Lax']);
session_start();
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; img-src 'self'; style-src 'self'; script-src 'self'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$_SESSION['solved'] ??= [];
require_once __DIR__.'/flag_check.php';
function esc(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function lab_head(string $title, string $active=''): void { ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="description" content="CryptArc: six hands-on cryptography and image metadata challenges. Decode, investigate, and capture the flag."><title><?= esc($title) ?> · CryptArc</title><link rel="icon" href="/assets/mark.svg" type="image/svg+xml"><link rel="stylesheet" href="/assets/style.css"><link rel="stylesheet" href="/assets/vfx.css"><script src="/assets/effects.js" defer></script></head>
<body><?php require __DIR__.'/background.php'; ?><a class="skip" href="#main">Skip to content</a><header class="topbar"><a class="brand" href="/"><img src="/assets/mark.svg" alt="" width="36" height="36">Crypt<span>Arc</span><small>NIGHT ARCHIVE</small></a><nav aria-label="Main navigation"><a href="/" <?= $active==='home'?'aria-current="page"':'' ?>>Challenges</a><a href="/challenges/recon.php" <?= $active==='recon'?'aria-current="page"':'' ?>>About the lab</a><a href="https://alwinjo-silentshadow-portfolio.pages.dev/" target="_blank" rel="noopener noreferrer">Portfolio</a></nav><span class="top-label">FOLLOW THE UNKNOWN</span></header>
<?php }
function lab_foot(): void { ?><footer><a class="brand" href="/">Crypt<span>Arc</span></a><p>Leave no clue unexplored.<br>Use the supplied puzzle materials for educational practice.</p><a class="creator-signature" href="https://alwinjo-silentshadow-portfolio.pages.dev/" target="_blank" rel="noopener noreferrer" aria-label="Alwinjo (Silent Shadow) portfolio"><small>Created by</small><strong>Alwinjo (Silent Shadow)</strong></a></footer></body></html><?php }
