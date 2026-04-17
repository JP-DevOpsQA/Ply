<?php
namespace Fluxcams;
if (!defined('ABSPATH')) { exit; }

class Utils {

    public static function get_option($key, $default = ''){
        $opts = get_option('fluxcams_settings', []);
        return isset($opts[$key]) ? $opts[$key] : $default;
    }

    public static function sort_rooms($rooms, $sort){
        if (!is_array($rooms)) return [];
        if ($sort === 'new'){
            usort($rooms, function($a,$b){ return ($b['is_new'] ?? 0) <=> ($a['is_new'] ?? 0); });
        } elseif ($sort === 'followers'){
            usort($rooms, function($a,$b){ return intval($b['num_followers'] ?? 0) <=> intval($a['num_followers'] ?? 0); });
        } elseif ($sort === 'timeonline'){
            usort($rooms, function($a,$b){ return intval($b['seconds_online'] ?? 0) <=> intval($a['seconds_online'] ?? 0); });
        }
        return $rooms;
    }

    public static function paginate($all, $per, $paged){
        $all   = is_array($all) ? $all : [];
        $per   = max(1, intval($per));
        $total = count($all);
        $pages = max(1, (int)ceil($total / $per));
        $paged = min(max(1, intval($paged)), $pages);
        $start = ($paged - 1) * $per;
        $slice = array_slice($all, $start, $per);
        return [$slice, $pages, $total];
    }

    // Compact pagination with ellipsis + First/Prev/Next/Last
    public static function render_pagination($current, $total, $base_url){
        $current = max(1, intval($current));
        $total   = max(1, intval($total));
        if ($total <= 1) return;

        $args = $_GET; unset($args['page']);
        echo '<nav class="flux-pagination">';

        if ($current > 1){
            echo '<a class="first" href="'.esc_url(add_query_arg(array_merge($args,['page'=>1]), $base_url)).'">First</a>';
            echo '<a class="prev"  href="'.esc_url(add_query_arg(array_merge($args,['page'=>$current-1]), $base_url)).'">Prev</a>';
        }

        $window = 1; $edges = 1; $last = 0;
        for ($i=1; $i<=$total; $i++){
            $show = ($i <= $edges) || ($i > $total - $edges) || ($i >= $current - $window && $i <= $current + $window);
            if (!$show) continue;
            if ($i > $last+1) echo '<span class="dots">…</span>';
            $cls = ($i === $current) ? ' class="current"' : '';
            $url = esc_url(add_query_arg(array_merge($args,['page'=>$i]), $base_url));
            echo '<a'.$cls.' href="'.$url.'">'.$i.'</a>';
            $last = $i;
        }

        if ($current < $total){
            echo '<a class="next" href="'.esc_url(add_query_arg(array_merge($args,['page'=>$current+1]), $base_url)).'">Next</a>';
            echo '<a class="last" href="'.esc_url(add_query_arg(array_merge($args,['page'=>$total]), $base_url)).'">Last</a>';
        }

        echo '</nav>';
    }

    // Header preconnects hook used by wp_head
    public static function set_header_preconnects(){
        echo '<link rel="preconnect" href="https://www.chaturbate.com" crossorigin />';
        echo '<link rel="preconnect" href="https://cbjpeg.stream.highwebmedia.com" crossorigin />';
        echo '<link rel="dns-prefetch" href="//www.chaturbate.com" />';
        echo '<link rel="dns-prefetch" href="//cbjpeg.stream.highwebmedia.com" />';
    }

    // Country code (ISO alpha-2) to readable English name
    public static function country_name($code){
        $code = strtoupper(trim((string)$code));
        if ($code === '' ) return '';
        $map = [
            'US'=>'United States','GB'=>'United Kingdom','UK'=>'United Kingdom','CA'=>'Canada','AU'=>'Australia',
            'DE'=>'Germany','FR'=>'France','ES'=>'Spain','IT'=>'Italy','NL'=>'Netherlands','SE'=>'Sweden','NO'=>'Norway',
            'DK'=>'Denmark','FI'=>'Finland','IE'=>'Ireland','PT'=>'Portugal','PL'=>'Poland','CZ'=>'Czechia','CH'=>'Switzerland',
            'AT'=>'Austria','BE'=>'Belgium','BR'=>'Brazil','AR'=>'Argentina','MX'=>'Mexico','CO'=>'Colombia','CL'=>'Chile',
            'PE'=>'Peru','VE'=>'Venezuela','UY'=>'Uruguay','DO'=>'Dominican Republic','PR'=>'Puerto Rico',
            'RU'=>'Russia','UA'=>'Ukraine','RO'=>'Romania','HU'=>'Hungary','GR'=>'Greece','TR'=>'Turkey',
            'JP'=>'Japan','KR'=>'South Korea','CN'=>'China','TW'=>'Taiwan','HK'=>'Hong Kong','SG'=>'Singapore','TH'=>'Thailand',
            'IN'=>'India','ID'=>'Indonesia','PH'=>'Philippines','MY'=>'Malaysia','VN'=>'Vietnam',
        ];
        return $map[$code] ?? $code;
    }
}
