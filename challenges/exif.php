<?php require __DIR__.'/../includes/bootstrap.php'; lab_head('Image Metadata Hunt'); ?>
<main id="main"><div class="breadcrumb"><a href="/">All challenges</a> / File Forensics</div><header class="challenge-title"><p class="eyebrow">FILE FORENSICS</p><h1>Image Metadata Hunt</h1><p>Look beyond the pixels. Piece together clues hidden inside an image.</p></header><div class="challenge-layout"><div class="panel">
    <p>Here's our latest team photo. It looks completely ordinary in a
    browser or photo viewer -- but files can carry a lot more than what's
    visible on screen.</p>

    <img src="../assets/team_photo.jpg" alt="ARC Labs team photo" class="puzzle-image">

    <a class="download-btn" href="../assets/team_photo.jpg" download>Download image</a>

    <details class="hint-box"><summary>Need a hint?</summary><div class="hint-content">
      Don't just view it -- inspect it with a metadata tool:
      <pre>exiftool -a -G1 team_photo.jpg</pre>
      The <code>-a</code> flag shows all tags (including duplicates) and
      <code>-G1</code> groups them by family, so you don't miss anything
      hiding outside the tags a default viewer would show you. Check every
      populated field: Comment/UserComment, Artist/Copyright, GPS, and any
      custom XMP fields. Some fragments are Base64-encoded -- try
      <code>base64 -d</code> on anything that looks like it.
    </div></details>

    <?php arc_render_flag_form('exif'); ?></div><aside><div class="sidebar-card"><h2>The investigation</h2><p>Read the evidence, work through the clues, and capture the flag.</p><p>15–20 MIN<br>FILE FORENSICS</p></div><div class="sidebar-card"><h2>Explore the lab</h2><a href="/challenges/caesar_rot.php" >Caesar / ROT Chain</a><a href="/challenges/vigenere.php" >Vigenère Cipher</a><a href="/challenges/xor.php" >XOR Cipher</a><a href="/challenges/hash.php" >Hash ID &amp; Cracking</a><a href="/challenges/b64xor.php" >Base64 + XOR Combo</a><a href="/challenges/exif.php" aria-current="page">Image Metadata Hunt</a></div><div class="sidebar-card"><h2>A useful lead</h2><p>Sometimes the best clue is somewhere else.</p><a href="/challenges/recon.php">About the lab</a></div></aside></div></main><?php lab_foot(); ?>