<?php
/**
 * Plugin Name: Fluxcams — USA Optimized Cams (Affiliate)
 * Description: Ultra-fast, SEO-focused affiliate cams plugin for US traffic. Women/Men/Couples/Trans hubs, server-side pagination, rich model pages, search with facets, schema, GA4 events, and CTA under iframe to sponsor room.
 * \g<1>1.3.1-stable
 * Author: Fluxcams
 * Text Domain: fluxcams
 */

if (!defined('ABSPATH')) { exit; }

// Constants
define('FLUXCAMS_VER', '1.3.0');
define('FLUXCAMS_DIR', plugin_dir_path(__FILE__));
define('FLUXCAMS_URL', plugin_dir_url(__FILE__));

require_once FLUXCAMS_DIR . 'inc/class-utils.php';
require_once FLUXCAMS_DIR . 'inc/class-settings.php';
require_once FLUXCAMS_DIR . 'inc/class-api.php';
require_once FLUXCAMS_DIR . 'inc/class-router.php';
require_once FLUXCAMS_DIR . 'inc/class-templates.php';
require_once FLUXCAMS_DIR . 'inc/class-schema.php';

// Bootstrap
add_action('plugins_loaded', function(){
    \Fluxcams\Settings::init();
    \Fluxcams\API::init();
    \Fluxcams\Router::init();
    \Fluxcams\Templates::init();
    \Fluxcams\Schema::init();
});

// Assets
add_action('wp_enqueue_scripts', function(){
    wp_register_style('fluxcams-style', FLUXCAMS_URL.'assets/css/style.css', [], FLUXCAMS_VER);
    wp_register_script('fluxcams-front', FLUXCAMS_URL.'assets/js/front.js', [], FLUXCAMS_VER, true);
});

// Activation / Deactivation
register_activation_hook(__FILE__, function(){
    \Fluxcams\Router::register_rewrites();
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__, function(){
    flush_rewrite_rules();
});


// === Front page -> render Women (200 OK, no redirect), strict by REQUEST_URI, with canonical ===
function fluxcams_front_as_women_strict(){
    if (is_admin()) return;
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    if ($uri === '/' || $uri === ''){
        add_action('wp_head', function(){
            echo '<link rel="canonical" href="' . esc_url(home_url('/women/')) . '" />';
        }, 1);
        $gender = 'women';
        include plugin_dir_path(__FILE__) . 'templates/archive-gender.php';
        exit;
    }
}
add_action('template_redirect','fluxcams_front_as_women_strict', 0);

// Force no-cache headers for plugin routes
function fluxcams_send_nocache(){
    if (is_admin()) return;
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    if (preg_match('#^/(women|men|couples|trans)(/|\?|$)#i', $uri) ||
        preg_match('#^/room/[^/]+(/|\?|$)#i', $uri) ||
        preg_match('#^/search(/|\?|$)#i', $uri) ||
        $uri === '/' || $uri === ''){
        if (!defined('DONOTCACHE_PAGE')) define('DONOTCACHE_PAGE', true);
        if (!headers_sent()){
            header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0, private');
            header('Pragma: no-cache');
            header('Expires: 0');
        }
    }
}
add_action('init','fluxcams_send_nocache', 0);


/**
 * === Fluxcams auto-maintenance (activation/deactivation/update) ===
 * - Flush rewrite rules so /women/, /room/<user>/, etc. funcionen tras activar/actualizar.
 * - Reset OPcache si está habilitado para evitar "código viejo" tras subir zip nuevo.
 * - Añade un endpoint manual: /wp-admin/?fluxcams=flush para forzar flush+opcache solo administradores.
 */
if (!function_exists('fluxcams__maybe_reset_opcache')){
    function fluxcams__maybe_reset_opcache(){
        if (function_exists('opcache_reset')) {
            @opcache_reset();
        }
        if (function_exists('apcu_clear_cache')) {
            @apcu_clear_cache();
        }
    }
}
if (!function_exists('fluxcams__flush_rewrites')){
    function fluxcams__flush_rewrites(){
        if (function_exists('flush_rewrite_rules')) {
            flush_rewrite_rules();
        }
    }
}

// Al activar/desactivar
register_activation_hook(__FILE__, function(){
    fluxcams__flush_rewrites();
    fluxcams__maybe_reset_opcache();
});
register_deactivation_hook(__FILE__, function(){
    fluxcams__flush_rewrites();
    fluxcams__maybe_reset_opcache();
});

// Tras actualizar el plugin vía zip (upgrader)
add_action('upgrader_process_complete', function($upgrader, $hook_extra){
    if (empty($hook_extra['type']) || $hook_extra['type'] !== 'plugin') return;
    if (empty($hook_extra['action']) || !in_array($hook_extra['action'], ['install','update'], true)) return;
    // Si entre los plugins afectados está este mismo, limpiamos todo
    if (!empty($hook_extra['plugins']) && is_array($hook_extra['plugins'])){
        $me = plugin_basename(__FILE__);
        if (in_array($me, $hook_extra['plugins'], true)){
            fluxcams__flush_rewrites();
            fluxcams__maybe_reset_opcache();
        }
    }
}, 10, 2);

// Botón/URL manual para admins: /wp-admin/?fluxcams=flush
add_action('admin_init', function(){
    if (!is_admin()) return;
    if (!current_user_can('manage_options')) return;
    if (!isset($_GET['fluxcams']) || $_GET['fluxcams'] !== 'flush') return;
    fluxcams__flush_rewrites();
    fluxcams__maybe_reset_opcache();
    add_action('admin_notices', function(){
        echo '<div class="notice notice-success"><p>Fluxcams: reglas de enlaces permanentes regeneradas y OPcache limpiado.</p></div>';
    });
});

