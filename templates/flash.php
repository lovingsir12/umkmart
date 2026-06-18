<?php $flash = get_flash(); if ($flash): ?>
<div class="alert alert-<?= e($flash['type']) ?>">
    <?= e($flash['message']) ?>
    <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
</div>
<?php endif; ?>
