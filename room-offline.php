<?php
use Fluxcams\Templates; use Fluxcams\API; use Fluxcams\Utils; use Fluxcams\Schema;
if (!defined('ABSPATH')) exit;
$username = sanitize_title_for_query(get_query_var('username'));
$title = $username.' – Currently Offline | Fluxcams';
Templates::header($title, 'This model is currently offline. Here are similar live cams you can watch right now.');
Schema::breadcrumbs([
  'Home' => home_url('/women/'),
  'Offline' => home_url('/room/'.rawurlencode($username).'/')
]);
?>
<div class="offline">
  <p><?php echo esc_html($username);?> is not live at the moment. Try these similar live cams:</p>
  <div class="grid">
    <?php
      $all = API::fetch_rooms();
      $all = Utils::sort_rooms($all, 'trending');
      foreach(array_slice($all,0,12) as $r){ Templates::card($r); }
    ?>
  </div>
</div>
<?php Templates::footer(); ?>
