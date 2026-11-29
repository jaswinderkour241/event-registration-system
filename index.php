<?php
require 'includes/db.php';
$user = current_user();
$uid = $user ? (int)$user['id'] : 0;
$st = $pdo->prepare('SELECT e.*,
    (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) AS taken,
    (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id AND r.user_id = ?) AS mine
    FROM events e ORDER BY e.event_date ASC');
$st->execute([$uid]);
$events = $st->fetchAll();
$pageTitle = 'Events';
include 'includes/header.php';
?>
<section class="intro">
  <h1>Workshops and sports days</h1>
  <p>Pick an event and reserve your seat. When all seats are taken, the event closes automatically.</p>
</section>
<div class="filters" role="group" aria-label="Filter events">
  <button class="chip active" data-filter="all">All</button>
  <button class="chip" data-filter="Workshop">Workshops</button>
  <button class="chip" data-filter="Sports">Sports days</button>
</div>
<?php if (!$events): ?>
  <p class="empty">No events yet. Check back soon.</p>
<?php endif; ?>
<div class="grid">
<?php foreach ($events as $ev) { include 'includes/card.php'; } ?>
</div>
<?php include 'includes/footer.php'; ?>
