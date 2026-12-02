<?php require __DIR__.'/../includes/bootstrap.php'; lab_head('Caesar / ROT Chain'); ?>
<main id="main"><div class="breadcrumb"><a href="/">All challenges</a> / Classical</div><header class="challenge-title"><p class="eyebrow">CLASSICAL</p><h1>Caesar / ROT Chain</h1><p>Reverse two classical ciphers and uncover the message between the layers.</p></header><div class="challenge-layout"><div class="panel">
    <p>One of our devs encoded a note using <strong>two classical ciphers, one after
    another</strong>. We don't know the exact order or the Caesar shift amount --
    you'll need to figure both out.</p>

    <p class="ciphertext">ZFUA{wuymul_uhx_lin_wigvi}</p>

    <details class="hint-box"><summary>Need a hint?</summary><div class="hint-content">
      Hint: try reversing ROT13 first (it's its own inverse), then brute-force
      all 25 Caesar shifts on what's left. A tool like CyberChef's "ROT13" and
      "Caesar Brute Force" recipes, chained together, will get you there fast.
    </div></details>

<?php arc_render_flag_form('caesar_rot'); ?></div><aside><div class="sidebar-card"><h2>The investigation</h2><p>Read the evidence, work through the clues, and capture the flag.</p><p>10–15 MIN<br>CLASSICAL</p></div><div class="sidebar-card"><h2>Explore the lab</h2><a href="/challenges/caesar_rot.php" aria-current="page">Caesar / ROT Chain</a><a href="/challenges/vigenere.php" >Vigenère Cipher</a><a href="/challenges/xor.php" >XOR Cipher</a><a href="/challenges/hash.php" >Hash ID &amp; Cracking</a><a href="/challenges/b64xor.php" >Base64 + XOR Combo</a><a href="/challenges/exif.php" >Image Metadata Hunt</a></div><div class="sidebar-card"><h2>A useful lead</h2><p>Sometimes the best clue is somewhere else.</p><a href="/challenges/recon.php">About the lab</a></div></aside></div></main><?php lab_foot(); ?>