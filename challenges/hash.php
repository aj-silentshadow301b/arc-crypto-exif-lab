<?php require __DIR__.'/../includes/bootstrap.php'; lab_head('Hash ID & Cracking'); ?>
<main id="main"><div class="breadcrumb"><a href="/">All challenges</a> / Hash Analysis</div><header class="challenge-title"><p class="eyebrow">HASH ANALYSIS</p><h1>Hash ID &amp; Cracking</h1><p>Identify a mystery hash and recover a fictional password from a wordlist.</p></header><div class="challenge-layout"><div class="panel">
    <p>One of our (fake) staff accounts reused a weak, dictionary-style
    password. We've pulled the password hash below. First figure out
    what hash algorithm it is, then crack it using the provided wordlist
    -- <strong>not</strong> a public breach list.</p>

    <p class="ciphertext">f3f2b1af0693f074be7115bd00f4c3ad</p>

    <a class="download-btn" href="../assets/hash.txt" download>Download hash (.txt)</a>
    <a class="download-btn" href="../assets/wordlist.txt" download>Download wordlist (.txt)</a>

    <details class="hint-box"><summary>Need a hint?</summary><div class="hint-content">
      Length/format usually tells you the algorithm: 32 hex characters
      typically means MD5, 40 means SHA-1. Try:
      <pre>hashcat -m 0 hash.txt wordlist.txt</pre>
      or
      <pre>john --wordlist=wordlist.txt hash.txt</pre>
      Once you recover the plaintext password, wrap it as
      <code>FLAG{the_password}</code> to submit.
    </div></details>

    <?php arc_render_flag_form('hash'); ?></div><aside><div class="sidebar-card"><h2>The investigation</h2><p>Read the evidence, work through the clues, and capture the flag.</p><p>10–15 MIN<br>HASH ANALYSIS</p></div><div class="sidebar-card"><h2>Explore the lab</h2><a href="/challenges/caesar_rot.php" >Caesar / ROT Chain</a><a href="/challenges/vigenere.php" >Vigenère Cipher</a><a href="/challenges/xor.php" >XOR Cipher</a><a href="/challenges/hash.php" aria-current="page">Hash ID &amp; Cracking</a><a href="/challenges/b64xor.php" >Base64 + XOR Combo</a><a href="/challenges/exif.php" >Image Metadata Hunt</a></div><div class="sidebar-card"><h2>A useful lead</h2><p>Sometimes the best clue is somewhere else.</p><a href="/challenges/recon.php">About the lab</a></div></aside></div></main><?php lab_foot(); ?>