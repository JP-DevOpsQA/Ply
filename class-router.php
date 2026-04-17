<?php
namespace Fluxcams;
if (!defined('ABSPATH')) { exit; }

class Router {
    public static function init(){
        add_action('init', [__CLASS__, 'register_rewrites']);
        add_filter('query_vars', [__CLASS__, 'vars']);
        add_filter('template_include', [__CLASS__, 'route']);
    }

    public static function register_rewrites(){
        add_rewrite_rule('^women(?:/)?$', 'index.php?flux_view=gender&gender=women', 'top');
        add_rewrite_rule('^men(?:/)?$', 'index.php?flux_view=gender&gender=men', 'top');
        add_rewrite_rule('^couples(?:/)?$', 'index.php?flux_view=gender&gender=couples', 'top');
        add_rewrite_rule('^trans(?:/)?$', 'index.php?flux_view=gender&gender=trans', 'top');
        add_rewrite_rule('^tag/([^/]+)/?$', 'index.php?flux_view=tag&tag=$matches[1]', 'top');
        add_rewrite_rule('^room/([^/]+)/?$', 'index.php?flux_view=room&username=$matches[1]', 'top');
        add_rewrite_rule('^search/?$', 'index.php?flux_view=search', 'top');
        /* Fluxcams: disabled front-page redirect closure (mobile-safe) */
    }

    public static function vars($vars){
        $vars[] = 'flux_view';
        $vars[] = 'gender';
        $vars[] = 'tag';
        $vars[] = 'username';
        $vars[] = 'page';
        $vars[] = 'q';
        $vars[] = 'hd';
        $vars[] = 'show';
        $vars[] = 'lang';
        $vars[] = 'country';
        $vars[] = 'sort';
        return $vars;
    }

    public static function route($template){
        $view = get_query_var('flux_view');
        switch($view){
            case 'gender': return FLUXCAMS_DIR.'templates/archive-gender.php';
            case 'tag':    return FLUXCAMS_DIR.'templates/archive-tag.php';
            case 'room':   return self::room_template();
            case 'search': return FLUXCAMS_DIR.'templates/search.php';
            default:
                return $template;
        }
    }

    protected static function room_template(){
        $username = sanitize_title_for_query(get_query_var('username'));
        $room = API::find_by_username($username);
        if (!$room){
            status_header(404);
            return FLUXCAMS_DIR.'templates/room-offline.php';
        }
        $online = (strtolower($room['current_show'] ?? '') !== 'away');
        if (!$online){
            $behavior = Utils::get_option('offline_behavior', 'template');
            if ($behavior === '302_category'){
                wp_redirect(home_url('/'.self::gender_path($room).'/'), 302); // exit removed by stable build
            } elseif ($behavior === '302_home'){
                wp_redirect(home_url('/'), 302); // exit removed by stable build
            } else {
                return FLUXCAMS_DIR.'templates/room-offline.php';
            }
        }
        return FLUXCAMS_DIR.'templates/room-online.php';
    }

    public static function gender_path($room){
        $g = $room['gender'] ?? '';
        switch($g){
            case 'f': return 'women';
            case 'm': return 'men';
            case 'c': return 'couples';
            case 's': return 'trans';
            default: return 'women';
        }
    }
}