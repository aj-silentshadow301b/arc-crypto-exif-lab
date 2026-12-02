<?php require __DIR__.'/../includes/bootstrap.php'; lab_head('Silent Witness'); ?>
<main id="main"><div class="breadcrumb"><a href="/">All challenges</a> / Recovered Artifact</div><header class="challenge-title"><p class="eyebrow">RECOVERED ARTIFACT</p><h1>Silent Witness</h1><p>An ordinary photograph witnessed something. Find the story it never told.</p></header><div class="challenge-layout"><div class="panel">
    <p>The last image in the case file looks ordinary. Download the original evidence and investigate what it might reveal beyond its first impression.</p>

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

    <?php arc_render_flag_form('exif'); ?></div><aside><div class="sidebar-card"><h2>The investigation</h2><p>Read the evidence, work through the clues, and capture the flag.</p><p>15–20 MIN<br>RECOVERED ARTIFACT</p></div><div class="sidebar-card"><h2>Explore the lab</h2><a href="/challenges/dead-letter.php" >Dead Letter</a><a href="/challenges/ghost-protocol.php" >Ghost Protocol</a><a href="/challenges/broken-signal.php" >Broken Signal</a><a href="/challenges/false-identity.php" >False Identity</a><a href="/challenges/double-blind.php" >Double Blind</a><a href="/challenges/silent-witness.php" aria-current="page">Silent Witness</a></div><div class="sidebar-card"><h2>A useful lead</h2><p>Sometimes the best clue is somewhere else.</p><a href="/challenges/recon.php">About the lab</a></div></aside></div></main><?php lab_foot(); ?>