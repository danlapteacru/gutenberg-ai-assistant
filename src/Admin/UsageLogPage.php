<?php

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant\Admin;

use DanLapteacru\AiEditorAssistant\Logging\Schema;

class UsageLogPage
{
    public function register(): void
    {
        add_action('admin_menu', [$this, 'addMenuPage']);
    }

    public function addMenuPage(): void
    {
        add_management_page(
            __('AI Usage Log', 'ai-editor-assistant'),
            __('AI Usage Log', 'ai-editor-assistant'),
            'manage_options',
            'ai-assistant-usage-log',
            [$this, 'renderPage']
        );
    }

    public function renderPage(): void
    {
        global $wpdb;

        $table = Schema::getTableName();
        $page = max(1, (int) ($_GET['paged'] ?? 1));
        $perPage = 50;
        $offset = ($page - 1) * $perPage;

        $total = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$table}");
        $rows = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT l.*, u.user_login FROM {$table} l LEFT JOIN {$wpdb->users} u ON l.user_id = u.ID ORDER BY l.created_at DESC LIMIT %d OFFSET %d",
                $perPage,
                $offset
            )
        );

        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <table class="widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Date', 'ai-editor-assistant'); ?></th>
                        <th><?php esc_html_e('User', 'ai-editor-assistant'); ?></th>
                        <th><?php esc_html_e('Action', 'ai-editor-assistant'); ?></th>
                        <th><?php esc_html_e('Model', 'ai-editor-assistant'); ?></th>
                        <th><?php esc_html_e('Input Tokens', 'ai-editor-assistant'); ?></th>
                        <th><?php esc_html_e('Output Tokens', 'ai-editor-assistant'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)) : ?>
                        <tr><td colspan="6"><?php esc_html_e('No usage recorded yet.', 'ai-editor-assistant'); ?></td></tr>
                    <?php else : ?>
                        <?php foreach ($rows as $row) : ?>
                            <tr>
                                <td><?php echo esc_html($row->created_at); ?></td>
                                <td><?php echo esc_html($row->user_login ?? '#' . $row->user_id); ?></td>
                                <td><?php echo esc_html($row->action); ?></td>
                                <td><?php echo esc_html($row->model); ?></td>
                                <td><?php echo esc_html(number_format_i18n((int) $row->input_tokens)); ?></td>
                                <td><?php echo esc_html(number_format_i18n((int) $row->output_tokens)); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            <?php
            $totalPages = (int) ceil($total / $perPage);
            if ($totalPages > 1) {
                echo '<div class="tablenav"><div class="tablenav-pages">';
                echo wp_kses_post(paginate_links([
                    'base'    => add_query_arg('paged', '%#%'),
                    'format'  => '',
                    'total'   => $totalPages,
                    'current' => $page,
                ]));
                echo '</div></div>';
            }
            ?>
        </div>
        <?php
    }
}
