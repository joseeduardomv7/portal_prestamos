<?php

if (!function_exists('render_pagination')) {
    function render_pagination(array $pagination, string $baseUrl): void
    {
        if (($pagination['total'] ?? 0) <= ($pagination['per_page'] ?? 20)) {
            return;
        }

        $page = (int)($pagination['page'] ?? 1);
        $totalPages = (int)($pagination['total_pages'] ?? 1);
        $sep = str_contains($baseUrl, '?') ? '&' : '?';

        echo '<div class="d-flex justify-content-center align-items-center gap-2 my-3 flex-wrap">';
        if ($pagination['has_prev'] ?? false) {
            echo '<a class="btn btn-outline-secondary btn-sm" href="' . htmlspecialchars($baseUrl . $sep . 'page=' . ($page - 1), ENT_QUOTES) . '">Anterior</a>';
        }

        echo '<span class="small text-muted">Página ' . $page . ' de ' . $totalPages . ' · ' . (int)($pagination['total'] ?? 0) . ' registros</span>';

        if ($pagination['has_next'] ?? false) {
            echo '<a class="btn btn-primary btn-sm" href="' . htmlspecialchars($baseUrl . $sep . 'page=' . ($page + 1), ENT_QUOTES) . '">Mostrar otros 20</a>';
        }

        echo '</div>';
    }
}
