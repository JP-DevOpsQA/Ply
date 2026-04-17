<?php
use Fluxcams\Templates; use Fluxcams\API; use Fluxcams\Utils; use Fluxcams\Schema;
if (!defined('ABSPATH')) exit;
$tag = sanitize_title_for_query(get_query_var('tag'));
$rooms = array_values(array_filter(API::fetch_rooms(), function($r) use($tag){
  $tags = $r['tags'] ?? [];
  return in_array($tag, array_map('strtolower', array_map('trim',$tags)));
}));
$sort = sanitize_text_field($_GET['sort'] ?? Utils::get_option('default_sort','trending'));
$rooms = Utils::sort_rooms($rooms, $sort);
$paged = max(1, intval($_GET['page'] ?? 1));
$per = max(6, intval(Utils::get_option('per_page',24)));
list($slice,$pages,$total) = Utils::paginate($rooms, $per, $paged);
$title = 'Tag: '.ucfirst($tag);
$desc  = 'Discover live cams matching this interest. Optimized for US evening viewing.';
Templates::header($title,$desc);
Schema::breadcrumbs([
  'Home' => home_url('/women/'),
  'Tag: '.ucfirst($tag) => home_url('/tag/'.rawurlencode($tag).'/')
]);
?>
<div class="grid">
<?php foreach($slice as $r){ Templates::card($r); } ?>
</div>
<?php Utils::render_pagination($paged, $pages, home_url('/tag/'.rawurlencode($tag).'/')); ?>
<?php Templates::footer(); ?>
