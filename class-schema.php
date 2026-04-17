<?php
namespace Fluxcams;
if (!defined('ABSPATH')) { exit; }

class Schema {
    public static function init(){}

    public static function breadcrumbs($trail){
        if (empty($trail)) return;
        $data = [
            "@context" => "https://schema.org",
            "@type"    => "BreadcrumbList",
            "itemListElement" => []
        ];
        $pos = 1;
        foreach ($trail as $name => $url){
            $data['itemListElement'][] = [
                "@type"    => "ListItem",
                "position" => $pos++,
                "name"     => $name,
                "item"     => $url
            ];
        }
        echo '<script type="application/ld+json">'.wp_json_encode($data).'</script>';
    }

    public static function itemlist($items, $url){
        if (empty($items)) return;
        $data = [
            "@context" => "https://schema.org",
            "@type"    => "ItemList",
            "itemListElement" => []
        ];
        $pos = 1;
        foreach ($items as $r){
            $u = home_url('/room/'.rawurlencode($r['username']).'/');
            $data['itemListElement'][] = [
                "@type"    => "ListItem",
                "position" => $pos++,
                "url"      => $u,
                "name"     => $r['username'] ?? ''
            ];
        }
        echo '<script type="application/ld+json">'.wp_json_encode($data).'</script>';
    }
}
