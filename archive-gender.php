<?php


$desc_gender = [
  'women'   => 'Live Women cams in HD — trending rooms, smooth playback, quick filters.',
  'men'     => 'Live Men cams in HD — trending rooms, smooth playback, quick filters.',
  'couples' => 'Live Couples cams in HD — trending rooms, smooth playback, quick filters.',
  'trans'   => 'Live Trans cams in HD — trending rooms, smooth playback, quick filters.'
];
$meta_desc = $desc_gender[$genderPath] ?? 'Watch live HD cams — smooth playback, quick filters.';
\Fluxcams\Templates::set_meta_desc($meta_desc);


// ==== META DESCRIPTION (GENDER) ====
$desc_gender = [
  'women'   => 'Live Women cams in HD, trending rooms, smooth playback, quick filters.',
  'men'     => 'Live Men cams in HD, trending rooms, smooth playback, quick filters.',
  'couples' => 'Live Couples cams in HD, trending rooms, smooth playback, quick filters.',
  'trans'   => 'Live Trans cams in HD, trending rooms, smooth playback, quick filters.'
];
$meta_desc = $desc_gender[$genderPath] ?? 'Watch live HD cams, smooth playback, quick filters.';
\Fluxcams\Templates::set_meta_desc($meta_desc);
use Fluxcams\Templates; use Fluxcams\API; use Fluxcams\Utils; use Fluxcams\Schema;
if (!defined('ABSPATH')) exit;
$gender = get_query_var('gender','women');
$rooms = API::filter_by_gender(API::fetch_rooms(), $gender);

$sort = sanitize_text_field($_GET['sort'] ?? Utils::get_option('default_sort','trending'));
$rooms = Utils::sort_rooms($rooms, $sort);
$paged = max(1, intval($_GET['page'] ?? 1));
$per = max(6, intval(Utils::get_option('per_page',60)));
list($slice,$pages,$total) = Utils::paginate($rooms, $per, $paged);
$desc  = ($gender==='women'?'Live HD cams curated for US prime time — fast, clean, and always fresh.':'Explore live cams right now.');
Templates::header($title,$desc);
Schema::breadcrumbs([
  'Home' => home_url('/women/'),
  ucfirst($gender) => home_url('/'.$gender.'/')
]);
?>
<div class="flux-toolbar">
  <div class="chips">
    <a href="<?php echo esc_url(add_query_arg('sort','new'));?>">New today</a>
    <a href="<?php echo esc_url(add_query_arg('sort','followers'));?>">Most followed</a>
    <a href="<?php echo esc_url(add_query_arg('lang','English'));?>">English</a>
    <a href="<?php echo esc_url(add_query_arg('country','US'));?>">US</a>
  </div>
  <form method="get">
    <label>Sort
      <select name="sort" onchange="this.form.submit()">
        <option value="trending" <?php selected($sort,'trending');?>>Trending</option>
        <option value="new" <?php selected($sort,'new');?>>New</option>
        <option value="followers" <?php selected($sort,'followers');?>>Followers</option>
        <option value="timeonline" <?php selected($sort,'timeonline');?>>Time online</option>
      </select>
    </label>
  </form>
  <div class="stats"><?php echo intval($total);?> live now</div>
</div>

<div class="grid">
<?php foreach($slice as $r){ Templates::card($r); } ?>
</div>

<?php Utils::render_pagination($paged, $pages, home_url('/'.$gender.'/')); ?>
<?php Templates::footer(); ?>