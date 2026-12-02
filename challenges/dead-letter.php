<?php require __DIR__.'/../includes/bootstrap.php'; lab_head('Dead Letter'); ?>
<main id="main"><div class="breadcrumb"><a href="/">All challenges</a> / Intercepted Note</div><header class="challenge-title"><p class="eyebrow">INTERCEPTED NOTE</p><h1>Dead Letter</h1><p>An intercepted note. An unknown method. Find the message they tried to bury.</p></header><div class="challenge-layout"><div class="panel">
    <p>An intercepted note arrived without a sender. Its familiar shape may be your first lead. Recover the original message from the evidence below.</p>

    <p class="ciphertext">ZFUA{wuymul_uhx_lin_wigvi}</p>

    <details class="hint-box"><summary>Need a hint?</summary><div class="hint-content">
      Hint: try reversing ROT13 first (it's its own inverse), then brute-force
      all 25 Caesar shifts on what's left. A tool like CyberChef's "ROT13" and
      "Caesar Brute Force" recipes, chained together, will get you there fast.
    </div></details>

<?php arc_render_flag_form('caesar_rot'); ?></div><aside><div class="sidebar-card"><h2>The investigation</h2><p>Read the evidence, work through the clues, and capture the flag.</p><p>10–15 MIN<br>INTERCEPTED NOTE</p></div><div class="sidebar-card"><h2>Explore the lab</h2><a href="/challenges/dead-letter.php" aria-current="page">Dead Letter</a><a href="/challenges/ghost-protocol.php" >Ghost Protocol</a><a href="/challenges/broken-signal.php" >Broken Signal</a><a href="/challenges/false-identity.php" >False Identity</a><a href="/challenges/double-blind.php" >Double Blind</a><a href="/challenges/silent-witness.php" >Silent Witness</a></div><div class="sidebar-card"><h2>A useful lead</h2><p>Sometimes the best clue is somewhere else.</p><a href="/challenges/recon.php">About the lab</a></div></aside></div></main><?php lab_foot(); ?>