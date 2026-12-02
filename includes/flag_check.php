<?php
/**
 * ARC Labs training site -- flag verification helper.
 *
 * Only SHA-256 hashes of flags live in this file (which itself sits in
 * includes/, outside of anything linked from the site). The plaintext
 * flags are never rendered to students. See the separate, non-deployed
 * instructor answer key for plaintext values.
 */

const ARC_FLAG_HASHES = [
    'caesar_rot' => '1d4ebc595468202348049acff0c54adba5364ce8618afc24158430d596d1b2e4',
    'vigenere'   => '4ad11c122b01535454739de8d82308bd5000ffcd6296cae6eefec9b43c579090',
    'xor'        => '2e20f4b4825a232051f48884ba5a32f8d4488f452f34b91116384d6e9c8f72dc',
    'hash'       => 'd6edc8cb83c9a18424cbcaaca09297b336982ab1abb7b2bc24e724e5b3e5fbe6',
    'b64xor'     => '5f7e6acd482bf6842130b0970cf7f54fa69372c90ea30879ff8a801a8630bffe',
    'exif'       => '0ac7f0af5586d9e4e61c7e0a1b238bfd986c4d288ec051d70f58e9370a196e36',
];

/**
 * Check a submitted flag against the stored hash for a given challenge.
 * Trims whitespace and is case-sensitive (flags are case-sensitive by design).
 */
function arc_check_flag(string $challenge, string $submitted): bool
{
    if (!isset(ARC_FLAG_HASHES[$challenge])) {
        return false;
    }
    $submitted = trim($submitted);
    return hash_equals(ARC_FLAG_HASHES[$challenge], hash('sha256', $submitted));
}

/**
 * Render the flag submission form + result message for a challenge page.
 */
function arc_render_flag_form(string $challenge): void
{
    $result = null;
    $message = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['flag'])) {
        $csrf = $_POST['csrf'] ?? '';
        if (!is_string($csrf) || !hash_equals($_SESSION['csrf'], $csrf)) {
            $message = 'This form expired. Please submit again.';
        } elseif (!is_string($_POST['flag']) || strlen($_POST['flag']) > 512) {
            $message = 'Enter a flag of at most 512 characters.';
        } else {
            $now = time();
            $_SESSION['attempts'] = array_values(array_filter($_SESSION['attempts'] ?? [], fn($t) => $t > $now - 60));
            if (count($_SESSION['attempts']) >= 30) {
                $message = 'Take a moment. You can try again in one minute.';
            } else {
                $_SESSION['attempts'][] = $now;
                $result = arc_check_flag($challenge, $_POST['flag']);
                if ($result) $_SESSION['solved'][$challenge] = true;
            }
        }
    }
    ?>
    <section class="submission" aria-label="Flag submission">
    <p class="eyebrow">CAPTURE THE FLAG</p>
    <h2>Found the answer?</h2>
    <p>Submit your flag below. Flags are case-sensitive.</p>
    <form class="flag-form" method="post">
        <input type="hidden" name="csrf" value="<?= esc($_SESSION['csrf']) ?>">
        <label class="sr-only" for="flag">Your flag</label>
        <input id="flag" type="text" name="flag" placeholder="FLAG{...}" autocomplete="off" spellcheck="false" required maxlength="512"
               value="<?= isset($_POST['flag']) && is_string($_POST['flag']) ? esc($_POST['flag']) : '' ?>">
        <button type="submit">Verify flag</button>
    </form>
    <?php if ($result === true): ?>
        <div class="result correct" role="status">Flag captured. Challenge complete!</div>
    <?php elseif ($result === false): ?>
        <div class="result wrong" role="status">Not quite. Check the exact flag and try again.</div>
    <?php elseif ($message): ?>
        <div class="result wrong" role="status"><?= esc($message) ?></div>
    <?php elseif (isset($_SESSION['solved'][$challenge])): ?>
        <div class="result correct">You've captured this flag.</div>
    <?php endif; ?>
    </section>
    <?php
}
