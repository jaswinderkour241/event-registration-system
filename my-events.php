<?php
require 'includes/db.php';
require_login();
$user = current_user();
if ($user['role'] === 'admin') { header('Location: admin.php'); exit; }
$st = $pdo->prepare('SELECT e.*,
    (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) AS taken,
    1 AS mine
    FROM events e JOIN registrations g ON g.event_id = e.id AND g.user_id = ?
    ORDER BY e.event_date ASC');
$st->execute([$user['id']]);
$events = $st->fetchAll();
$removeOnCancel = true;
$pageTitle = 'My events';
include 'includes/header.php';
?>
<section class="intro">
  <h1>My registered events</h1>
  <p>Events you have reserved a seat for.</p>
</section>
<p class="empty" id="emptyMsg" <?= $events ? 'hidden' : '' ?>>You have not registered for any events yet. <a href="index.php">Browse events</a></p>
<div class="grid">
<?php foreach ($events as $ev) { include 'includes/card.php'; } ?>
</div>
<?php include 'includes/footer.php'; ?>
