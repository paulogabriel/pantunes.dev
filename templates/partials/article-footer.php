<?php // Footer for article pages. Expects $pt. ?>
<footer class="site-footer">
  <div class="site-footer-inner">
    <p class="contact-footer mono is-visible">© <?= date('Y') ?> paulo antunes · <?php if ($pt): ?><a href="/pt/artigos">artigos</a> · <a href="/pt/design-system">design system</a> · <a href="/resume" hreflang="en">currículo (em inglês)</a><?php else: ?><a href="/articles">articles</a> · <a href="/design-system">design system</a> · <a href="/resume">resume</a><?php endif; ?></p>
  </div>
</footer>
