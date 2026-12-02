<?php require __DIR__.'/../includes/bootstrap.php'; lab_head('Broken Signal'); ?>
<main id="main"><div class="breadcrumb"><a href="/">All challenges</a> / Lost Transmission</div><header class="challenge-title"><p class="eyebrow">LOST TRANSMISSION</p><h1>Broken Signal</h1><p>A damaged transmission reached the archive. Make sense of what remains.</p></header><div class="challenge-layout"><div class="panel">
    <p>The archive recovered a strange transmission and a short key. The evidence is available below and as a download. Reconstruct the message.</p>

    <p><strong>Key (hex):</strong> <code>4c1e</code></p>

    <a class="download-btn" href="../assets/xor_cipher.txt" download>Download ciphertext (.txt)</a>
    <p class="ciphertext">0a520d593766236c1378207f2b6d137f3e7b1378397031</p>

    <details class="hint-box"><summary>Need a hint?</summary><div class="hint-content">
      Convert the hex to raw bytes, then XOR each byte against the repeating
      key bytes. CyberChef's "From Hex" + "XOR" recipe works well, or a
      one-liner in Python: <code>bytes(a ^ b for a, b in zip(ct, cycle(key)))</code>.
    </div></details>

    <?php arc_render_flag_form('xor'); ?></div><aside><div class="sidebar-card"><h2>The investigation</h2><p>Read the evidence, work through the clues, and capture the flag.</p><p>10–15 MIN<br>LOST TRANSMISSION</p></div><div class="sidebar-card"><h2>Explore the lab</h2><a href="/challenges/dead-letter.php" >Dead Letter</a><a href="/challenges/ghost-protocol.php" >Ghost Protocol</a><a href="/challenges/broken-signal.php" aria-current="page">Broken Signal</a><a href="/challenges/false-identity.php" >False Identity</a><a href="/challenges/double-blind.php" >Double Blind</a><a href="/challenges/silent-witness.php" >Silent Witness</a></div><div class="sidebar-card"><h2>A useful lead</h2><p>Sometimes the best clue is somewhere else.</p><a href="/challenges/recon.php">About the lab</a></div></aside></div></main><?php lab_foot(); ?>