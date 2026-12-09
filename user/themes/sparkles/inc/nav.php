<?php
/* [AI:GPT-6.2 | 2026-12-08] */
/** Primary navigation; retain the framework authentication contract. */
$SITE = $GLOBALS['SITE'] ?? ($SITE ?? []);
$siteName = (string) ($SITE['name'] ?? 'Sparkles Entertainment');
$e = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<nav class="sparkles-nav" aria-label="Primary navigation">
    <a class="sparkles-brand" href="/">
        <span class="sparkles-mark" aria-hidden="true">✦</span>
        <span><?= $e($siteName) ?><small>Bringing entertainment to life</small></span>
    </a>
    <ul class="sparkles-links">
        <li><a href="/">Home</a></li>
        <li><a href="/posts">Posts</a></li>
        <li><a href="https://discord.gg/QnbT5fAPcx" rel="noopener noreferrer">Discord</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ((int) ($_SESSION['user_level'] ?? 0) >= 7): ?>
                <li><a href="/admin">Admin</a></li>
            <?php endif; ?>
            <li>
                <form action="/logout" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token'] ?? '') ?>">
                    <button class="sparkles-link-button" type="submit">Logout</button>
                </form>
            </li>
        <?php else: ?>
            <li><a href="/login">Login</a></li>
            <li><a class="sparkles-join" href="/register">Register</a></li>
        <?php endif; ?>
    </ul>
</nav>
<?php /* [End AI:GPT-6.2] */ ?>
