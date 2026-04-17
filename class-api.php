<?php
namespace Fluxcams;
if (!defined('ABSPATH')) { exit; }

class API {
    protected static $endpoint = 'https://chaturbate.com/affiliates/api/onlinerooms/?format=json&wm=';

    public static function init(){ }

    protected static function cache_key(){ return 'fluxcams_rooms_v1'; }

    public static function fetch_rooms(){
        $ttl = intval(Utils::get_option('cache_ttl', 45));
        $wm  = sanitize_text_field(Utils::get_option('wm', '6spLY'));
        $key = self::cache_key().'_'.$wm;

        $rooms = wp_cache_get($key, 'fluxcams');
        if (false === $rooms){
            $rooms = get_transient($key);
        }
        if (!empty($rooms) && is_array($rooms)) return $rooms;

        $url = self::$endpoint . rawurlencode($wm);
        $resp = wp_remote_get($url, ['timeout'=>6,'sslverify'=>true]);
        if (is_wp_error($resp)){ return []; }
        $code = wp_remote_retrieve_response_code($resp);
        if ($code !== 200){ return []; }
        $data = json_decode(wp_remote_retrieve_body($resp), true);
        if (!is_array($data)){ return []; }

        $rooms = array_map(function($r){
            $r['gender'] = $r['gender'] ?? '';
            return $r;
        }, $data);

        set_transient($key, $rooms, max(15, $ttl));
        wp_cache_set($key, $rooms, 'fluxcams', max(15, $ttl));
        return $rooms;
    }

    public static function filter_by_gender($rooms, $gender){
        $map = [ 'women'=>'f', 'men'=>'m', 'trans'=>'s', 'couples'=>'c' ];
        $g = $map[$gender] ?? null;
        if (!$g) return $rooms;
        return array_values(array_filter($rooms, function($r) use($g){ return ($r['gender'] ?? '') === $g; }));
    }

    public static function find_by_username($username){
        $rooms = self::fetch_rooms();
        foreach($rooms as $r){ if (strcasecmp($r['username'] ?? '', $username) === 0){ return $r; } }
        return null;
    }

    public static function search($args){
        $rooms = self::fetch_rooms();
        $q = strtolower($args['q'] ?? '');
        $gender = $args['gender'] ?? '';
        $hd = $args['hd'] ?? '';
        $show = $args['show'] ?? '';
        $lang = $args['lang'] ?? '';
        $country = strtoupper($args['country'] ?? '');

        if ($gender){ $rooms = self::filter_by_gender($rooms, $gender); }
        $rooms = array_values(array_filter($rooms, function($r) use($q,$hd,$show,$lang,$country){
            if ($q){
                $hay = strtolower(($r['username'] ?? '').' '.($r['room_subject'] ?? '').' '.implode(' ', $r['tags'] ?? []));
                if (strpos($hay, $q) === false) return false;
            }
            if ($hd && empty($r['is_hd'])) return false;
            if ($show && strtolower($r['current_show'] ?? '') !== strtolower($show)) return false;
            if ($lang){
                $langs = strtolower(is_array($r['spoken_languages'] ?? '') ? implode(',', $r['spoken_languages']) : ($r['spoken_languages'] ?? ''));
                if (strpos($langs, strtolower($lang)) === false) return false;
            }
            if ($country){
                if (strtoupper($r['country'] ?? '') !== $country) return false;
            }
            return true;
        }));
        return $rooms;
    }


public static function similar_by_gender($gender, $exclude_username='', $limit=8){
    $rooms = self::filter_by_gender(self::fetch_rooms(), $gender);
    $out = [];
    foreach($rooms as $r){
        if (strcasecmp($r['username'] ?? '', $exclude_username) === 0) continue;
        $out[] = $r;
        if (count($out) >= intval($limit)) break;
    }
    return $out;
}

}
