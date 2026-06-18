<nav class="breadcrumb" aria-label="Breadcrumb">
    <ol>
        <li><a href="<?= BASE_URL ?>">Beranda</a></li>
        <?php foreach ($breadcrumb_items as $item): ?>
            <li>
                <?php if (isset($item['url'])): ?>
                    <a href="<?= e($item['url']) ?>"><?= e($item['label']) ?></a>
                <?php else: ?>
                    <span><?= e($item['label']) ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
