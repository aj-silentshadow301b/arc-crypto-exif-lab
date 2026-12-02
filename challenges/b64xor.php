<?php require __DIR__.'/../includes/bootstrap.php'; lab_head('Base64 + XOR Combo'); ?>
<main id="main"><div class="breadcrumb"><a href="/">All challenges</a> / Encoding</div><header class="challenge-title"><p class="eyebrow">ENCODING</p><h1>Base64 + XOR Combo</h1><p>Two layers, one flag. Unwind the encoding in the right order.</p></header><div class="challenge-layout"><div class="panel">
    <p>This flag was XOR'd against a single-byte key, then the result was
    Base64-encoded. You'll need to reverse both layers, <strong>in the
    opposite order they were applied</strong>.</p>

    <p><strong>Key (hex):</strong> <code>13</code></p>

    <p class="ciphertext">VV9SVGh/cmp2YXZ3THZ9cHx3en10TGB8f2V2d24=</p>

    <details class="hint-box"><summary>Need a hint?</summary><div class="hint-content">
      Step 1: Base64-decode the string to get raw bytes.
      Step 2: XOR those bytes against the key. Encoding order matters --
      always reverse the outermost layer first.
    </div></details>

    <?php arc_render_flag_form('b64xor'); ?></div><aside><div class="sidebar-card"><h2>The investigation</h2><p>Read the evidence, work through the clues, and capture the flag.</p><p>10–15 MIN<br>ENCODING</p></div><div class="sidebar-card"><h2>Explore the lab</h2><a href="/challenges/caesar_rot.php" >Caesar / ROT Chain</a><a href="/challenges/vigenere.php" >Vigenère Cipher</a><a href="/challenges/xor.php" >XOR Cipher</a><a href="/challenges/hash.php" >Hash ID &amp; Cracking</a><a href="/challenges/b64xor.php" aria-current="page">Base64 + XOR Combo</a><a href="/challenges/exif.php" >Image Metadata Hunt</a></div><div class="sidebar-card"><h2>A useful lead</h2><p>Sometimes the best clue is somewhere else.</p><a href="/challenges/recon.php">About the lab</a></div></aside></div></main><?php lab_foot(); ?>