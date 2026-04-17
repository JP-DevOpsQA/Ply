<?php
use Fluxcams\Templates; use Fluxcams\API; use Fluxcams\Utils; use Fluxcams\Schema;
if (!defined('ABSPATH')) exit;
$username = sanitize_title_for_query(get_query_var('username'));
$room = API::find_by_username($username);


// ==== META DESCRIPTION (ROOM) ====
$bits = [];
if (!empty($room['room_subject'])) $bits[] = trim($room['room_subject']);
if (!empty($room['age'])) $bits[] = intval($room['age']) . ' y/o';
if (!empty($room['location'])) $bits[] = trim($room['location']);
if (!empty($room['tags']) && is_array($room['tags'])) {
    $top = array_slice($room['tags'], 0, 4);
    if ($top) $bits[] = implode(', ', array_map('ucfirst', $top));
}
$bits[] = 'HD live cam, smooth playback, fast navigation';

$meta_desc = implode(' — ', array_filter($bits));
\Fluxcams\Templates::set_meta_desc($meta_desc);

Templates::header($title);
Schema::breadcrumbs([
  'Home' => home_url('/women/'),
  ucfirst($genderPath) => home_url('/'.$genderPath.'/'),
  $room['username'] => home_url('/room/'.rawurlencode($room['username']).'/')
]);

?>

<div class="room">
<?php
$username = $room['username'];
$track = 'flux';
$affid = '6spLY';

// Extraer affiliate ID del link de la API
if (!empty($room['chat_room_url_revshare'])) {
    preg_match('/campaign=([^&]+)/', $room['chat_room_url_revshare'], $matches);
    if (!empty($matches[1])) {
        $affid = $matches[1];
    }
}

$embedded_cam = '<div class="video-wrapper" style="max-width:100%;margin:0 auto;"><div style="height:39px;max-width:1280px;margin:0 auto;background-color:#333333;border-bottom:3px solid #ffa500;"></div><div style="max-width:1280px;margin:0 auto;border:2px solid #ddd;background:#f9f9f9;padding:10px;"><div style="position:relative;width:100%;height:0;padding-bottom:65%;overflow:hidden;"><iframe loading="lazy" title="' . htmlspecialchars($username) . ' Live Sex Cam Show" style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;" src="https://cbxyz.com/in/?track=' . $track . '&tour=dU9X&campaign=' . $affid . '&signup_notice=1&disable_sound=1&mobileRedirect=never&b=' . $username . '"></iframe></div></div></div>';

echo $embedded_cam;
?>

<div class="cta-under">
    <?php if (!empty($room['chat_room_url_revshare'])): ?>
      <a class="btn-primary" href="<?php echo esc_url($room['chat_room_url_revshare']);?>" target="_blank" rel="nofollow sponsored">Go to <?php echo esc_html($room['username']);?>’s full room</a>
    <?php endif; ?>
  </div>
  <div class="room-meta">
    <div class="cols">
      <div>
        <h2><?php echo esc_html($room['username']);?></h2>
        <?php if (!empty($room['room_subject'])): ?><p class="subject"><?php echo esc_html($room['room_subject']);?></p><?php endif; ?>
        <ul class="facts">
          <?php if (!empty($room['is_hd'])): ?><li>HD stream</li><?php endif; ?>
          <?php if (!empty($room['age'])): ?><li>Age: <?php echo intval($room['age']);?></li><?php endif; ?>
          <?php if (!empty($room['country'])): ?><li>Country: <?php echo esc_html(Utils::country_name($room['country']));?></li><?php endif; ?>
          <?php if (!empty($room['spoken_languages'])): ?><li>Languages: <?php echo esc_html(is_array($room['spoken_languages'])? implode(', ',$room['spoken_languages']) : $room['spoken_languages']);?></li><?php endif; ?>
          <?php if (!empty($room['num_users'])): ?><li>Viewers: <?php echo intval($room['num_users']);?></li><?php endif; ?>
          <?php if (!empty($room['num_followers'])): ?><li>Followers: <?php echo intval($room['num_followers']);?></li><?php endif; ?>
          <li>Usually online 8pm–2am ET / 5pm–11pm PT</li>
        </ul>
      </div>
      <div>
        <h3>What to expect</h3>
        <ul class="expect">
          <?php
            $tags = array_slice((array)($room['tags'] ?? []),0,5);
            if (!$tags) $tags = ['HD','Friendly chat','Private-friendly'];
            foreach($tags as $t){ echo '<li>'.esc_html(ucfirst($t)).'</li>'; }
          ?>
        </ul>
      </div>
    </div>

    <div class="desc">
      <h3>About this live cam</h3>
      <p>
        <?php
        $desc = $room['room_subject'] ?: ($room['username'].' is live now.');
        echo esc_html($desc.' Watch in HD with fast load times and a clean, distraction‑free layout. If you like high‑quality streams, real‑time chat, and quick access to private shows, this page is built for you.');
        ?>
      </p>
      <p>
        <?php echo esc_html('Looking for peak US viewing times? Many viewers join during evening hours in the United States (ET/PT). Bookmark this page to come back when the room is live and trending.');?>
      </p>
    </div>

    <?php
    $faq = [
      'Is this cam stream HD?' => !empty($room['is_hd'])? 'Yes — this stream is HD-enabled for crisp video.' : 'Video quality varies per session; many shows stream in high quality.',
      'What languages does the model speak?' => !empty($room['spoken_languages'])? 'Reported languages: '.(is_array($room['spoken_languages'])? implode(', ',$room['spoken_languages']) : $room['spoken_languages']).'.' : 'Language details vary by model; check the chat topic for updates.',
      'When is the model usually online?' => 'Evenings in US time are common: roughly 8pm–2am ET (5pm–11pm PT).',
      'How do I enter the full room?' => 'Click the button below the player — it opens the official sponsor room in a new tab.'
    ];
    ?>
    <div class="faq">
      <h3>FAQs</h3>
      <?php foreach($faq as $q=>$a): ?>
        <details><summary><?php echo esc_html($q);?></summary><p><?php echo esc_html($a);?></p></details>
      <?php endforeach; ?>
    <?php $related = \Fluxcams\API::similar_by_gender($genderPath, $room['username'], 8); ?>
    <div class="related-section">
      <h3>Similar live cams</h3>
      <div class="grid related"><?php foreach($related as $rr){ \Fluxcams\Templates::card($rr); } ?></div>
    </div>

</div>
    <?php 