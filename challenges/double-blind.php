<?php require __DIR__.'/../includes/bootstrap.php'; lab_head('Double Blind'); ?>
<main id="main"><div class="breadcrumb"><a href="/">All challenges</a> / Sealed Evidence</div><header class="challenge-title"><p class="eyebrow">SEALED EVIDENCE</p><h1>Double Blind</h1><p>The evidence is not what it first appears. Look again, then go deeper.</p></header><div class="challenge-layout"><div class="panel">
    <p>A sealed message was recovered from an abandoned case. The analyst left a small key but no instructions. Determine how to read the evidence below.</p>

    <p><strong>Key (hex):</strong> <code>13</code></p>

    <p class="ciphertext">VV9SVGh/cmp2YXZ3THZ9cHx3en10TGB8f2V2d24=</p>

    <details class="hint-box"><summary>Need a hint?</summary><div class="hint-content">
      Step 1: Base64-decode the string to get raw bytes.
      Step 2: XOR those bytes against the key. Sealed Evidence order matters --
      always reverse the outermost layer first.
    </div></details>

    <?php arc_render_flag_form('b64xor'); ?></div><aside><div class="sidebar-card"><h2>The investigation</h2><p>Read the evidence, work through the clues, and capture the flag.</p><p>10–15 MIN<br>SEALED EVIDENCE</p></div><div class="sidebar-card"><h2>Explore the lab</h2><a href="/challenges/dead-letter.php" >Dead Letter</a><a href="/challenges/ghost-protocol.php" >Ghost Protocol</a><a href="/challenges/broken-signal.php" >Broken Signal</a><a href="/challenges/false-identity.php" >False Identity</a><a href="/challenges/double-blind.php" aria-current="page">Double Blind</a><a href="/challenges/silent-witness.php" >Silent Witness</a></div><div class="sidebar-card"><h2>A useful lead</h2><p>Sometimes the best clue is somewhere else.</p><a href="/challenges/recon.php">About the lab</a></div></aside></div></main><?php lab_foot(); ?>