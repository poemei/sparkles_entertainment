<?php
/* [AI:GPT-6.2 | 2026-12-08] */
/** Close the presentation shell and preserve framework script support. */
$SITE = $GLOBALS['SITE'] ?? ($SITE ?? []);
$siteName = (string) ($SITE['name'] ?? 'Sparkles Entertainment');
$copyrightName = (string) ($SITE['copyright_name'] ?? $siteName);
?>
</main>
<footer class="sparkles-footer">
    <div class="sparkles-shell sparkles-footer-inner">
        <div>
            <strong>✦ <?= htmlspecialchars($siteName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong>
            <p>Bringing entertainment to life across Second Life.</p>
        </div>
        <p>© <?= date('Y') ?> <?= htmlspecialchars($copyrightName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?><br>
            Built with <a href="https://www.chaos-mvc.org" rel="noopener noreferrer">ChAoS MVC</a></p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoFForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcX/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
<?php /* [End AI:GPT-6.2] */ ?>
