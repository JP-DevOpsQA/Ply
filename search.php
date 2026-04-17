<?php
use Fluxcams\Templates; use Fluxcams\API; use Fluxcams\Utils;
if (!defined('ABSPATH')) exit;
$s = sanitize_text_field($_GET['s'] ?? '');
$q = sanitize_text_field($_GET['q'] ?? '');
if (!$s && $q) { $s = $q; }

$gender = sanitize_text_field($_GET['gender'] ?? '');
$hd = !empty($_GET['hd']) ? 1 : 0;
$show = sanitize_text_field($_GET['show'] ?? '');
$lang = sanitize_text_field($_GET['lang'] ?? '');
$country = strtoupper(sanitize_text_field($_GET['country'] ?? ''));
$prefer_us = !empty($_GET['prefer_us']) ? 1 : 0;
$only_us   = !empty($_GET['only_us']) ? 1 : 0;
if ($only_us){ $country = 'US'; }
$args = compact('gender','hd','show','lang','country','prefer_us');
$args['q'] = $s; // pass query as 'q' to API

$rooms = API::search($args);
$sort = sanitize_text_field($_GET['sort'] ?? Utils::get_option('default_sort','trending'));
$rooms = Utils::sort_rooms($rooms, $sort);
if ($prefer_us){
  usort($rooms, function($a,$b){
    $au = (strtoupper($a['country'] ?? '')==='US') ? 1 : 0;
    $bu = (strtoupper($b['country'] ?? '')==='US') ? 1 : 0;
    if ($au !== $bu) return $bu <=> $au;
    return 0;
  });
}
$paged = max(1, intval($_GET['page'] ?? 1));
$per = max(6, intval(Utils::get_option('per_page',60)));
list($slice,$pages,$total) = Utils::paginate($rooms, $per, $paged);

Templates::header('Search', 'Find live cams fast (optimized for US prime time).');
?>
<form class="flux-search" method="get" action="<?php echo esc_url(home_url('/search/'));?>">
  <input type="text" name="s" value="<?php echo esc_attr($s);?>" placeholder="Search by name, tags, language" />
  <select name="gender">
    <option value="">Any gender</option>
    <option value="women" <?php selected($gender, 'women');?>>Women</option>
    <option value="men" <?php selected($gender, 'men');?>>Men</option>
    <option value="couples" <?php selected($gender, 'couples');?>>Couples</option>
    <option value="trans" <?php selected($gender, 'trans');?>>Trans</option>
  </select>
  <label><input type="checkbox" name="hd" value="1" <?php checked($hd,1);?>/> HD only</label>
  <select name="show">
    <option value="">Any show</option>
    <option value="public" <?php selected($show, 'public');?>>Public</option>
    <option value="private" <?php selected($show, 'private');?>>Private</option>
  </select>
  <input type="text" name="lang" value="<?php echo esc_attr($lang);?>" placeholder="Language (e.g., English)" />
  <input type="text" name="country" value="<?php echo esc_attr($country);?>" placeholder="Country code (e.g., US)" />
  <label><input type="checkbox" name="prefer_us" value="1" <?php checked($prefer_us,1);?>/> Prefer USA</label>
  <label><input type="checkbox" name="only_us" value="1" <?php checked($only_us,1);?>/> Only USA</label>
  <button type="submit">Search</button>
</form>

<?php
$chips = [];
if ($s) $chips[] = 'Query: '.esc_html($s);
if ($gender) $chips[] = ucfirst($gender);
if ($hd) $chips[] = 'HD';
if ($show) $chips[] = 'Show: '.esc_html($show);
if ($lang) $chips[] = esc_html($lang);
if ($country) $chips[] = esc_html($country);
if ($prefer_us) $chips[] = 'Prefer USA';
if ($only_us) $chips[] = 'Only USA';
if (!empty($chips)){
  echo '<div class="active-filters">Filters: ';
  foreach ($chips as $label){
    echo '<span class="chip">'.$label.'</span> ';
  }
  echo '</div>';
}
?>

<div class="flux-toolbar">
  <form method="get">
    <?php foreach($_GET as $k=>$v){ if ($k==='sort') continue; echo '<input type="hidden" name="'.esc_attr($k).'" value="'.esc_attr($v).'"/>'; } ?>
    <label>Sort
      <select name="sort" onchange="this.form.submit()">
        <option value="trending" <?php selected($sort,'trending');?>>Trending</option>
        <option value="new" <?php selected($sort,'new');?>>New</option>
        <option value="followers" <?php selected($sort,'followers');?>>Followers</option>
        <option value="timeonline" <?php selected($sort,'timeonline');?>>Time online</option>
      </select>
    </label>
  </form>
  <div class="stats"><?php echo intval($total);?> matches</div>
</div>

<div class="grid">
<?php foreach($slice as $r){ Templates::card($r); } ?>
</div>

<?php Utils::render_pagination($paged, $pages, home_url('/search/')); ?>
<?php Templates::footer(); ?>
