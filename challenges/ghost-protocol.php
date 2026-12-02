<?php require __DIR__.'/../includes/bootstrap.php'; lab_head('Ghost Protocol'); ?>
<main id="main"><div class="breadcrumb"><a href="/">All challenges</a> / Hidden Trail</div><header class="challenge-title"><p class="eyebrow">HIDDEN TRAIL</p><h1>Ghost Protocol</h1><p>Someone left a trail across the lab. Connect the clues and recover the secret.</p></header><div class="challenge-layout"><div class="panel">
    <p>This message belongs to a missing investigation. The information you need may be elsewhere in the archive. Look closely at what the team left behind.</p>

    <p class="ciphertext">FCCR{vjgvpprf_kva_qovnu}</p>

    <details class="hint-box"><summary>Need a hint?</summary><div class="hint-content">
      No key hint here on purpose. Try recon on the rest of the site first.
      If you want to solve it without the hint at all, look into Kasiski
      examination or index-of-coincidence analysis for key-length recovery.
    </div></details>

    <?php arc_render_flag_form('vigenere'); ?></div><aside><div class="sidebar-card"><h2>The investigation</h2><p>Read the evidence, work through the clues, and capture the flag.</p><p>15–20 MIN<br>HIDDEN TRAIL</p></div><div class="sidebar-card"><h2>Explore the lab</h2><a href="/challenges/dead-letter.php" >Dead Letter</a><a href="/challenges/ghost-protocol.php" aria-current="page">Ghost Protocol</a><a href="/challenges/broken-signal.php" >Broken Signal</a><a href="/challenges/false-identity.php" >False Identity</a><a href="/challenges/double-blind.php" >Double Blind</a><a href="/challenges/silent-witness.php" >Silent Witness</a></div><div class="sidebar-card"><h2>A useful lead</h2><p>Sometimes the best clue is somewhere else.</p><a href="/challenges/recon.php">About the lab</a></div></aside></div></main><?php lab_foot(); ?>