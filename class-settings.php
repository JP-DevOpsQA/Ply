<?php
namespace Fluxcams;
if (!defined('ABSPATH')) { exit; }

class Settings {
    public static function init(){
        add_action('admin_init', [__CLASS__, 'register']);
        add_action('admin_menu', [__CLASS__, 'menu']);
        add_action('wp_head', ['\\Fluxcams\\Utils','set_header_preconnects']);
    }

    public static function menu(){
        add_options_page('Fluxcams', 'Fluxcams', 'manage_options', 'fluxcams', [__CLASS__,'page']);
    }

    public static function register(){
        register_setting('fluxcams_settings_group', 'fluxcams_settings');
        add_settings_section('flux_main', 'Main Settings', '__return_false', 'fluxcams');
        add_settings_field('wm', 'Affiliate WM ID', [__CLASS__,'field_text'], 'fluxcams', 'flux_main', ['key'=>'wm','default'=>'6spLY']);
        add_settings_field('cache_ttl', 'Cache TTL (seconds)', [__CLASS__,'field_text'], 'fluxcams', 'flux_main', ['key'=>'cache_ttl','default'=>'45']);
        add_settings_field('per_page', 'Cards per page', [__CLASS__,'field_text'], 'fluxcams', 'flux_main', ['key'=>'per_page','default'=>'24']);
        add_settings_field('default_sort', 'Default sort', [__CLASS__,'field_select'], 'fluxcams', 'flux_main', ['key'=>'default_sort','default'=>'trending','options'=>['trending'=>'Trending','new'=>'New','followers'=>'Followers','timeonline'=>'Time online']]);
        add_settings_field('offline_behavior', 'Offline behavior', [__CLASS__,'field_select'], 'fluxcams', 'flux_main', ['key'=>'offline_behavior','default'=>'template','options'=>['template'=>'SEO-friendly offline template','302_category'=>'302 → Category','302_home'=>'302 → Home']]);
    }

    public static function field_text($args){
        $opts = get_option('fluxcams_settings', []);
        $val = $opts[$args['key']] ?? $args['default'];
        echo '<input type="text" name="fluxcams_settings['.esc_attr($args['key']).']" value="'.esc_attr($val).'" class="regular-text">';
    }

    public static function field_select($args){
        $opts = get_option('fluxcams_settings', []);
        $val = $opts[$args['key']] ?? $args['default'];
        echo '<select name="fluxcams_settings['.esc_attr($args['key']).']">';
        foreach($args['options'] as $k=>$label){
            echo '<option value="'.esc_attr($k).'" '.selected($val,$k,false).'>'.esc_html($label).'</option>';
        }
        echo '</select>';
    }

    public static function page(){
        echo '<div class="wrap"><h1>Fluxcams Settings</h1><form method="post" action="options.php">';
        settings_fields('fluxcams_settings_group');
        do_settings_sections('fluxcams');
        submit_button();
        echo '</form></div>';
    }
}
