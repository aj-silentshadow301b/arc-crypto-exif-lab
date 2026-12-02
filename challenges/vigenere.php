<?php require __DIR__.'/../includes/bootstrap.php'; lab_head('Vigenère Cipher'); ?>
<main id="main"><div class="breadcrumb"><a href="/">All challenges</a> / Classical</div><header class="challenge-title"><p class="eyebrow">CLASSICAL</p><h1>Vigenère Cipher</h1><p>Find a hidden key. Follow the clues. Break the repeating-key cipher.</p></header><div class="challenge-layout"><div class="panel">
    <p>This flag was encrypted with a short, repeating-key VigenÃ¨re cipher.
    We haven't published the key anywhere obvious on this page -- but it
    might be sitting somewhere else on the site if you look closely
    (view-source is your friend).</p>

    <p class="ciphertext">FCCR{vjgvpprf_kva_qovnu}</p>

    <details class="hint-box"><summary>Need a hint?</summary><div class="hint-content">
      No key hint here on purpose. Try recon on the rest of the site first.
      If you want to solve it without the hint at all, look into Kasiski
      examination or index-of-coincidence analysis for key-length recovery.
    </div></details>

    <?php arc_render_flag_form('vigenere'); ?></div><aside><div class="sidebar-card"><h2>The investigation</h2><p>Read the evidence, work through the clues, and capture the flag.</p><p>15–20 MIN<br>CLASSICAL</p></div><div class="sidebar-card"><h2>Explore the lab</h2><a href="/challenges/caesar_rot.php" >Caesar / ROT Chain</a><a href="/challenges/vigenere.php" aria-current="page">Vigenère Cipher</a><a href="/challenges/xor.php" >XOR Cipher</a><a href="/challenges/hash.php" >Hash ID &amp; Cracking</a><a href="/challenges/b64xor.php" >Base64 + XOR Combo</a><a href="/challenges/exif.php" >Image Metadata Hunt</a></div><div class="sidebar-card"><h2>A useful lead</h2><p>Sometimes the best clue is somewhere else.</p><a href="/challenges/recon.php">About the lab</a></div></aside></div></main><?php lab_foot(); ?>