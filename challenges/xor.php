<?php require __DIR__.'/../includes/bootstrap.php'; lab_head('XOR Cipher'); ?>
<main id="main"><div class="breadcrumb"><a href="/">All challenges</a> / Byte Operations</div><header class="challenge-title"><p class="eyebrow">BYTE OPERATIONS</p><h1>XOR Cipher</h1><p>Turn hex into bytes and unravel a repeating-key XOR cipher.</p></header><div class="challenge-layout"><div class="panel">
    <p>A flag was XOR'd against a short repeating hex key. The ciphertext is
    provided as a hex string below (and as a download).</p>

    <p><strong>Key (hex):</strong> <code>4c1e</code></p>

    <a class="download-btn" href="../assets/xor_cipher.txt" download>Download ciphertext (.txt)</a>
    <p class="ciphertext">0a520d593766236c1378207f2b6d137f3e7b1378397031</p>

    <details class="hint-box"><summary>Need a hint?</summary><div class="hint-content">
      Convert the hex to raw bytes, then XOR each byte against the repeating
      key bytes. CyberChef's "From Hex" + "XOR" recipe works well, or a
      one-liner in Python: <code>bytes(a ^ b for a, b in zip(ct, cycle(key)))</code>.
    </div></details>

    <?php arc_render_flag_form('xor'); ?></div><aside><div class="sidebar-card"><h2>The investigation</h2><p>Read the evidence, work through the clues, and capture the flag.</p><p>10–15 MIN<br>BYTE OPERATIONS</p></div><div class="sidebar-card"><h2>Explore the lab</h2><a href="/challenges/caesar_rot.php" >Caesar / ROT Chain</a><a href="/challenges/vigenere.php" >Vigenère Cipher</a><a href="/challenges/xor.php" aria-current="page">XOR Cipher</a><a href="/challenges/hash.php" >Hash ID &amp; Cracking</a><a href="/challenges/b64xor.php" >Base64 + XOR Combo</a><a href="/challenges/exif.php" >Image Metadata Hunt</a></div><div class="sidebar-card"><h2>A useful lead</h2><p>Sometimes the best clue is somewhere else.</p><a href="/challenges/recon.php">About the lab</a></div></aside></div></main><?php lab_foot(); ?>