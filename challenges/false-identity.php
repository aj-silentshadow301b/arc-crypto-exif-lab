<?php require __DIR__.'/../includes/bootstrap.php'; lab_head('False Identity'); ?>
<main id="main"><div class="breadcrumb"><a href="/">All challenges</a> / Digital Trace</div><header class="challenge-title"><p class="eyebrow">DIGITAL TRACE</p><h1>False Identity</h1><p>A fictional identity leaves a digital trace. Discover what is behind it.</p></header><div class="challenge-layout"><div class="panel">
    <p>A fictional staff account left this digital fingerprint behind. Use the supplied evidence and small wordlist to recover the missing credential. Wrap the recovered password as <code>FLAG{the_password}</code>.</p>

    <p class="ciphertext">f3f2b1af0693f074be7115bd00f4c3ad</p>

    <a class="download-btn" href="../assets/hash.txt" download>Download hash (.txt)</a>
    <a class="download-btn" href="../assets/wordlist.txt" download>Download wordlist (.txt)</a>

    <details class="hint-box"><summary>Need a hint?</summary><div class="hint-content">
      Length/format usually tells you the algorithm: 32 hex characters
      typically means MD5, 40 means SHA-1. Try:
      <pre>hashcat -m 0 hash.txt wordlist.txt</pre>
      or
      <pre>john --wordlist=wordlist.txt hash.txt</pre>
      Once you recover the plaintext password, wrap it as
      <code>FLAG{the_password}</code> to submit.
    </div></details>

    <?php arc_render_flag_form('hash'); ?></div><aside><div class="sidebar-card"><h2>The investigation</h2><p>Read the evidence, work through the clues, and capture the flag.</p><p>10–15 MIN<br>DIGITAL TRACE</p></div><div class="sidebar-card"><h2>Explore the lab</h2><a href="/challenges/dead-letter.php" >Dead Letter</a><a href="/challenges/ghost-protocol.php" >Ghost Protocol</a><a href="/challenges/broken-signal.php" >Broken Signal</a><a href="/challenges/false-identity.php" aria-current="page">False Identity</a><a href="/challenges/double-blind.php" >Double Blind</a><a href="/challenges/silent-witness.php" >Silent Witness</a></div><div class="sidebar-card"><h2>A useful lead</h2><p>Sometimes the best clue is somewhere else.</p><a href="/challenges/recon.php">About the lab</a></div></aside></div></main><?php lab_foot(); ?>