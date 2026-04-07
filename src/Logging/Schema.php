<?php

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant\Logging;

class Schema
{
    public static function getTableName(): string
    {
        global $wpdb;
        return $wpdb->prefix . 'ai_assistant_usage_log';
    }

    public static function create(): void
    {
        global $wpdb;

        $table = self::getTableName();
        $charset = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            user_id bigint(20) unsigned NOT NULL,
            action varchar(50) NOT NULL,
            model varchar(100) NOT NULL,
            input_tokens int unsigned NOT NULL DEFAULT 0,
            output_tokens int unsigned NOT NULL DEFAULT 0,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY created_at (created_at)
        ) {$charset};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }
}
