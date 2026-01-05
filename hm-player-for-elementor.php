<?php
/**
 * Plugin Name: HM Player for Elementor
 * Description: Advanced Audio & Video Player Widgets for Elementor with unique classes (hm-player-)
 * Version: 1.0.0
 * Author: حسین محمدی
 * Author URI: https://hosseinmohammadi.ir
 * Text Domain: hm-player
 * License: GPL2
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * Elementor tested up to: 3.18
 * Elementor Pro tested up to: 3.18
 */

if (!defined('ABSPATH')) {
  exit;
}

define('HM_PLAYER_PATH', plugin_dir_path(__FILE__));
define('HM_PLAYER_URL', plugin_dir_url(__FILE__));

// فقط وقتی المنتور فعال است، ویجت‌ها لود شوند
add_action('plugins_loaded', function () {
  if (!did_action('elementor/loaded')) {
    add_action('admin_notices', 'hm_player_elementor_missing_notice');
    return;
  }

    add_action('elementor/widgets/register', function($widgets_manager) {
        // مسیرها را دقیق بنویسید
        $widgets_dir = __DIR__ . '/widgets';

        // include files — فقط وقتی فایل وجود دارد
        if (file_exists($widgets_dir . '/hm-video-player.php')) {
            require_once $widgets_dir . '/hm-video-player.php';
        }
        if (file_exists($widgets_dir . '/hm-audio-player.php')) {
            require_once $widgets_dir . '/hm-audio-player.php';
        }

        // بررسی کن که کلاس‌ها وجود دارند قبل از ثبت
        if (class_exists('\HM_Video_Player_Widget')) {
            // متد register در ورژن‌های جدید هم پشتیبانی می‌شود
            $widgets_manager->register(new \HM_Video_Player_Widget());
        }

        if (class_exists('\HM_Audio_Player_Widget')) {
            $widgets_manager->register(new \HM_Audio_Player_Widget());
        }
    }, 20); // priority اختیاری

  add_action('elementor/frontend/after_enqueue_styles', 'hm_player_enqueue_assets');
  add_action('elementor/frontend/after_register_scripts', 'hm_player_enqueue_assets');
});

function hm_player_enqueue_assets() {
  if (!is_singular() && !is_admin()) return;

  $post_id = get_the_ID();
  if (!$post_id) return;

  $document = \Elementor\Plugin::$instance->documents->get($post_id);
  if (!$document || !$document->is_built_with_elementor()) return;

  $has_widget = hm_player_has_widget($post_id, 'hm-video-player') || hm_player_has_widget($post_id, 'hm-audio-player');
  if (!$has_widget) return;

  wp_enqueue_style(
    'hm-player-style',
    HM_PLAYER_URL . 'assets/css/hm-player.css',
    [],
    '1.0.0'
  );

  wp_enqueue_script(
    'hm-player-script',
    HM_PLAYER_URL . 'assets/js/hm-player.js',
    [],
    '1.0.0',
    true
  );
}

function hm_player_has_widget($post_id, $widget_name) {
  $document = \Elementor\Plugin::$instance->documents->get($post_id);
  if (!$document) return false;
  $elements = $document->get_elements_data();
  return hm_player_search_elements($elements, $widget_name);
}

function hm_player_search_elements($elements, $widget_name) {
  foreach ($elements as $element) {
    if (isset($element['widgetType']) && $element['widgetType'] === $widget_name) {
      return true;
    }
    if (!empty($element['elements'])) {
      if (hm_player_search_elements($element['elements'], $widget_name)) {
        return true;
      }
    }
  }
  return false;
}

// هشدار در صورت عدم نصب المنتور
function hm_player_elementor_missing_notice() {
  ?>
  <div class="notice notice-error">
    <p>
      <strong>HM Player for Elementor:</strong> 
      این افزونه نیاز به <strong>Elementor</strong> دارد. 
      لطفاً ابتدا <a href="<?php echo admin_url('plugin-install.php?s=elementor&tab=search&type=term'); ?>">Elementor</a> را نصب و فعال کنید.
    </p>
  </div>
  <?php
}