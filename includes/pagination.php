<?php
function lh_positive_int($value, int $default = 1): int
{
    $number = filter_var($value, FILTER_VALIDATE_INT);
    return $number && $number > 0 ? (int) $number : $default;
}

function lh_pagination_state(int $total_items, int $per_page, string $page_param = 'page'): array
{
    $per_page = max(1, $per_page);
    $total_pages = max(1, (int) ceil($total_items / $per_page));
    $current_page = lh_positive_int($_GET[$page_param] ?? 1, 1);
    $current_page = min($current_page, $total_pages);

    return [
        'page' => $current_page,
        'per_page' => $per_page,
        'total_items' => $total_items,
        'total_pages' => $total_pages,
        'offset' => ($current_page - 1) * $per_page,
        'page_param' => $page_param,
    ];
}

function lh_page_url(string $page_param, int $page, array $extra = []): string
{
    $params = array_merge($_GET, $extra);
    $params[$page_param] = $page;

    foreach ($params as $key => $value) {
        if ($value === '' || $value === null) unset($params[$key]);
    }

    return '?' . http_build_query($params);
}

function lh_render_pagination(array $state, array $extra = []): void
{
    if (($state['total_pages'] ?? 1) <= 1) return;

    $page = (int) $state['page'];
    $total_pages = (int) $state['total_pages'];
    $page_param = $state['page_param'];
    $start = max(1, $page - 2);
    $end = min($total_pages, $page + 2);
    ?>
    <nav class="lh-pagination" aria-label="Phân trang">
        <a class="lh-page-link <?php echo $page <= 1 ? 'is-disabled' : ''; ?>" href="<?php echo $page <= 1 ? '#' : htmlspecialchars(lh_page_url($page_param, $page - 1, $extra)); ?>">Trước</a>
        <?php if ($start > 1): ?>
            <a class="lh-page-link" href="<?php echo htmlspecialchars(lh_page_url($page_param, 1, $extra)); ?>">1</a>
            <?php if ($start > 2): ?><span class="lh-page-dots">...</span><?php endif; ?>
        <?php endif; ?>
        <?php for ($i = $start; $i <= $end; $i++): ?>
            <a class="lh-page-link <?php echo $i === $page ? 'is-active' : ''; ?>" href="<?php echo htmlspecialchars(lh_page_url($page_param, $i, $extra)); ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
        <?php if ($end < $total_pages): ?>
            <?php if ($end < $total_pages - 1): ?><span class="lh-page-dots">...</span><?php endif; ?>
            <a class="lh-page-link" href="<?php echo htmlspecialchars(lh_page_url($page_param, $total_pages, $extra)); ?>"><?php echo $total_pages; ?></a>
        <?php endif; ?>
        <a class="lh-page-link <?php echo $page >= $total_pages ? 'is-disabled' : ''; ?>" href="<?php echo $page >= $total_pages ? '#' : htmlspecialchars(lh_page_url($page_param, $page + 1, $extra)); ?>">Sau</a>
    </nav>
    <?php
}
?>
