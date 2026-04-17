<?php
namespace Fluxcams;
if (!defined('ABSPATH')) { exit; }

class Templates {

public static function build_meta(){
    $view = get_query_var('flux_view');
    $title = 'Fluxcams';
    $desc  = 'Live HD cams curated for US prime time — fast, clean, and always fresh.';

    if ($view === 'gender'){
        $g = strtolower(get_query_var('gender'));
        $map = ['women'=>'Women','men'=>'Men','couples'=>'Couples','trans'=>'Trans'];
        $gname = $map[$g] ?? 'Women';
        $title = "$gname Live Cams | Fluxcams";
        $desc = "$gname live cam shows in HD. Fast thumbnails, clean layout, smart filters and US‑prime‑time curation. Browse trending, new today, and most‑followed models.";
    } elseif ($view === 'room'){
        $username = sanitize_title_for_query(get_query_var('username'));
        $room = \Fluxcams\API::find_by_username($username);
        if ($room){
            $gpath = \Fluxcams\Router::gender_path($room);
            $gname = ucfirst($gpath);
            $tags  = isset($room['tags']) && is_array($room['tags']) ? array_slice($room['tags'],0,5) : [];
            $tags_str = $tags ? ' — '.implode(', ', array_map('ucfirst',$tags)) : '';
            $title = "{$room['username']} – Live {$gname} Cam | Fluxcams";
            $desc  = "{$room['username']} live {$gname} cam in HD. Viewers: ".intval($room['num_users'] ?? 0).". Followers: ".intval($room['num_followers'] ?? 0)."{$tags_str}. Clean player, quick access to full room and similar live cams.";
        }
    } elseif ($view === 'search'){
        $q = trim((string)($_GET['q'] ?? ''));
        $g = trim((string)($_GET['gender'] ?? 'any'));
        $gname = $g && $g!=='any' ? ucfirst($g) : 'All';
        $title = "Search {$gname} Live Cams".($q?": {$q}":"")." | Fluxcams";
        $desc  = "Find live cams fast. Filters for gender, HD, show type, language and country. Optimized for US prime time.";
    } else {
        if (is_front_page() || is_home()){
            $title = "Fluxcams — Live Cams, Fast & Clean";
            $desc  = "Live HD cams curated for US prime time. Women, Men, Couples and Trans categories, powerful search, and SEO‑friendly model pages.";
        }
    }
    return [$title,$desc];
}

public static function title_filter($current){
    list($title,$desc) = self::build_meta();
    return $title ?: $current;
}

    public static function init(){
        add_action('wp_head', [__CLASS__, 'meta']);
        add_filter('pre_get_document_title', [__CLASS__, 'title_filter']);
    }

    public static function meta(){
        list($t,$d) = self::build_meta();
        echo '<meta property="og:site_name" content="Fluxcams" />'."\n";
        echo '<meta name="theme-color" content="#0B0F19" />'."\n";
        echo '<link rel="icon" href="'.esc_url(FLUXCAMS_URL.'assets/img/fluxcams-logo.svg').'" />'."\n";
    }

    public static function header($title, $desc=''){
        
// Garantizar hooks meta (una sola vez)
if ( method_exists( __CLASS__, 'boot_meta_hooks' ) ) {
    static $done = false;
    if ( ! $done ) {
        $done = true;
        self::boot_meta_hooks();
    }
}
wp_enqueue_style('fluxcams-style');
        wp_enqueue_script('fluxcams-front');
        get_header();
        echo '<div class="flux-wrap"><header class="flux-header">';
        echo '<a class="brand" href="'.esc_url(home_url('/women/')).'"><img src="'.esc_url(FLUXCAMS_URL.'assets/img/fluxcams-logo.svg').'" alt="Fluxcams"/></a>';
        echo '<nav class="nav">';
        echo '<a '.(self::is_active('/women/')?'class="active"':'').' href="'.esc_url(home_url('/women/')).'">Women</a>';
        echo '<a '.(self::is_active('/men/')?'class="active"':'').' href="'.esc_url(home_url('/men/')).'">Men</a>';
        echo '<a '.(self::is_active('/couples/')?'class="active"':'').' href="'.esc_url(home_url('/couples/')).'">Couples</a>';
        echo '<a '.(self::is_active('/trans/')?'class="active"':'').' href="'.esc_url(home_url('/trans/')).'">Trans</a>';
        echo '<a '.(self::is_active('/search')?'class="active"':'').' href="'.esc_url(home_url('/search/')).'">Search</a>';
        echo '</nav>';
        echo '</header>';
        echo '<div class="hero"><h1>'.esc_html($title).'</h1>'.($desc?'<p>'.esc_html($desc).'</p>':'').'</div>';
    }

    public static function footer(){
        echo '</div>';
        get_footer();
    }

    protected static function is_active($path){
        $req = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
        return str_contains(trailingslashit($req), $path);
    }

    public static function card($r){
        $img = $r['image_url_360x270'] ?? ($r['image_url'] ?? '');
        $u   = home_url('/room/'.rawurlencode($r['username']).'/');
        $badges = [];
        if (!empty($r['is_hd'])) $badges[] = 'HD';
        if (!empty($r['is_new'])) $badges[] = 'New';
        $show = strtolower($r['current_show'] ?? '');
        $country = Utils::country_name($r['country'] ?? '');
        echo '<a class="card" href="'.esc_url($u).'">';
        echo '<div class="thumb"><img loading="lazy" src="'.esc_url($img).'" width="360" height="270" alt="'.esc_attr($r['username']).'"/></div>';
        echo '<div class="meta">';
        echo '<div class="row1"><span class="name">'.esc_html($r['username']).'</span>';
        if ($badges){ echo '<span class="badges">'.esc_html(implode(' • ',$badges)).'</span>'; }
        echo '</div>';
        echo '<div class="row2">';
        echo '<span class="online '.($show!=='away'?'on':'off').'">'.($show!=='away'?'Live now':'Offline').'</span>';
        if (!empty($r['num_users'])){ echo '<span class="viewers">'.intval($r['num_users']).' watching</span>'; }
        if ($country){ echo '<span class="country">'.$country.'</span>'; }
        echo '</div>';
        echo '</div>';
        echo '</a>';
    }

    // --- META DESCRIPTION HANDLER ---
    private static $meta_desc = '';

    public static function set_meta_desc( $desc ) {
        $desc = trim( wp_strip_all_tags( (string) $desc ) );
        if ( $desc !== '' ) {
            if ( function_exists('mb_substr') && mb_strlen($desc) > 165 ) {
                $desc = mb_substr($desc, 0, 160) . '…';
            } elseif ( strlen($desc) > 165 ) {
                $desc = substr($desc, 0, 160) . '…';
            }
            self::$meta_desc = $desc;
        }
    }

    public static function print_meta_desc() {
        if ( self::$meta_desc !== '' ) {
            echo '<meta name="description" content="' . esc_attr( self::$meta_desc ) . "\" />\n";
        }
    }

    public static function boot_meta_hooks() {
        // Pintar <meta> en <head>
        add_action( 'wp_head', [ __CLASS__, 'print_meta_desc' ], 1 );

        // Yoast
        add_filter( 'wpseo_metadesc', function( $v ) {
            return self::$meta_desc !== '' ? self::$meta_desc : $v;
        }, 10, 1 );

        // RankMath
        add_filter( 'rank_math/frontend/description', function( $v ) {
            return self::$meta_desc !== '' ? self::$meta_desc : $v;
        }, 10, 1 );
    }

}
