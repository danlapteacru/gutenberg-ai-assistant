<?php
/**
 * Plugin Name: AI Editor Assistant
 * Plugin URI:  https://github.com/danlapteacru/ai-editor-assistant
 * Description: AI-powered writing assistant sidebar for the Gutenberg editor.
 * Version:     1.0.0
 * Author:      Dan Lapteacru
 * Author URI:  https://github.com/danlapteacru
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ai-editor-assistant
 * Requires at least: 6.4
 * Requires PHP: 8.1
 */

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant;

use DanLapteacru\AiEditorAssistant\Support\Activator;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AI_EDITOR_ASSISTANT_VERSION', '1.0.0' );
define( 'AI_EDITOR_ASSISTANT_FILE', __FILE__ );
define( 'AI_EDITOR_ASSISTANT_DIR', plugin_dir_path( __FILE__ ) );
define( 'AI_EDITOR_ASSISTANT_URL', plugin_dir_url( __FILE__ ) );

require_once __DIR__ . '/vendor/autoload.php';

register_activation_hook( __FILE__, array( Activator::class, 'activate' ) );

add_action(
	'plugins_loaded',
	static function (): void {
		Plugin::getInstance()->boot();
	}
);
