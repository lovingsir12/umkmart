<?php if (($total_pages ?? 0) > 1): ?>
<nav class="pagination" aria-label="Pagination">
    <?php if ($page > 1): ?>
        <a href="?<?= e(build_pagination_query($page - 1)) ?>" class="pagination-link">&laquo; Sebelumnya</a>
    <?php endif; ?>
    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="?<?= e(build_pagination_query($i)) ?>" class="pagination-link <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
    <?php if ($page < $total_pages): ?>
        <a href="?<?= e(build_pagination_query($page + 1)) ?>" class="pagination-link">Selanjutnya &raquo;</a>
    <?php endif; ?>
</nav>
<?php endif; ?>
<?php
function build_pagination_query(int $page): string {
    $params = $_GET;
    $params['page'] = $page;
    return http_build_query($params);
}
?>
