<?php
require 'includes/db.php';
require_admin();

// ----- actions -----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) { flash('Session expired. Please try again.', 'err'); header('Location: admin.php'); exit; }
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $title = trim($_POST['title'] ?? '');
        $cat   = ($_POST['category'] ?? '') === 'Sports' ? 'Sports' : 'Workshop';
        $desc  = trim($_POST['description'] ?? '');
        $loc   = trim($_POST['location'] ?? '');
        $date  = trim($_POST['event_date'] ?? '');
        $seats = (int)($_POST['seat_limit'] ?? 0);
        $ts = strtotime($date);
        if ($title === '' || $loc === '' || !$ts) {
            flash('Enter a title, location and a valid date.', 'err');
        } elseif ($seats < 1) {
            flash('Seat limit must be at least 1.', 'err');
        } else {
            $st = $pdo->prepare('INSERT INTO events (title,category,description,location,event_date,seat_limit) VALUES (?,?,?,?,?,?)');
            $st->execute([$title, $cat, $desc, $loc, date('Y-m-d H:i', $ts), $seats]);
            flash('Event created.');
        }
    } elseif ($action === 'delete') {
        $st = $pdo->prepare('DELETE FROM events WHERE id = ?');
        $st->execute([(int)($_POST['event_id'] ?? 0)]);
        flash('Event deleted.');
    } elseif ($action === 'remove_attendee') {
        $st = $pdo->prepare('DELETE FROM registrations WHERE id = ?');
        $st->execute([(int)($_POST['reg_id'] ?? 0)]);
        flash('Attendee removed.');
        header('Location: admin.php?view=' . (int)($_POST['event_id'] ?? 0)); exit;
    }
    header('Location: admin.php'); exit;
}

$view = (int)($_GET['view'] ?? 0);
$pageTitle = 'Admin';
include 'includes/header.php';

if ($view):
    $st = $pdo->prepare('SELECT * FROM events WHERE id = ?');
    $st->execute([$view]);
    $ev = $st->fetch();
    if (!$ev) { echo '<p class="empty">Event not found. <a href="admin.php">Back</a></p>'; include 'includes/footer.php'; exit; }
    $st = $pdo->prepare('SELECT g.id AS reg_id, g.created_at, u.name, u.email
        FROM registrations g JOIN users u ON u.id = g.user_id WHERE g.event_id = ? ORDER BY g.created_at');
    $st->execute([$view]);
    $rows = $st->fetchAll();
?>
<p><a href="admin.php">&larr; Back to all events</a></p>
<section class="intro">
  <h1><?= e($ev['title']) ?></h1>
  <p><?= e(fmt_date($ev['event_date'])) ?> &middot; <?= e($ev['location']) ?> &middot; <?= count($rows) ?> of <?= (int)$ev['seat_limit'] ?> seats taken</p>
  <a class="btn" href="export.php?event=<?= (int)$ev['id'] ?>">Export attendees (CSV)</a>
</section>
<?php if (!$rows): ?>
  <p class="empty">No one has registered yet.</p>
<?php else: ?>
<div class="table-wrap">
<table>
  <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Registered at</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $i => $r): ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <td><?= e($r['name']) ?></td>
      <td><?= e($r['email']) ?></td>
      <td><?= e($r['created_at']) ?></td>
      <td>
        <form method="post" onsubmit="return confirm('Remove this attendee?')">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="remove_attendee">
          <input type="hidden" name="reg_id" value="<?= (int)$r['reg_id'] ?>">
          <input type="hidden" name="event_id" value="<?= (int)$ev['id'] ?>">
          <button class="link danger" type="submit">Remove</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif;
else:
    $events = $pdo->query('SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) AS taken
        FROM events e ORDER BY e.event_date ASC')->fetchAll();
?>
<section class="intro">
  <h1>Admin panel</h1>
  <p>Create events, set seat limits, see who registered and export the list.</p>
</section>

<div class="two-col">
  <form method="post" class="form panel">
    <h2>Create an event</h2>
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="create">
    <label>Title <input type="text" name="title" required></label>
    <label>Type
      <select name="category"><option>Workshop</option><option>Sports</option></select>
    </label>
    <label>Date and time <input type="datetime-local" name="event_date" required></label>
    <label>Location <input type="text" name="location" required></label>
    <label>Seat limit <input type="number" name="seat_limit" min="1" value="30" required></label>
    <label>Description <textarea name="description" rows="3"></textarea></label>
    <button class="btn" type="submit">Create event</button>
  </form>

  <div class="panel">
    <h2>All events (<?= count($events) ?>)</h2>
    <?php if (!$events): ?><p class="empty">No events yet. Create the first one.</p><?php endif; ?>
    <div class="table-wrap">
    <table>
      <thead><tr><th>Event</th><th>Seats</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($events as $ev): ?>
        <tr>
          <td><b><?= e($ev['title']) ?></b><br><small><?= e(fmt_date($ev['event_date'])) ?></small></td>
          <td><?= (int)$ev['taken'] ?>/<?= (int)$ev['seat_limit'] ?><?= $ev['taken'] >= $ev['seat_limit'] ? ' <span class="tag full-tag">Full</span>' : '' ?></td>
          <td class="actions">
            <a href="admin.php?view=<?= (int)$ev['id'] ?>">Attendees</a>
            <a href="export.php?event=<?= (int)$ev['id'] ?>">Export</a>
            <form method="post" onsubmit="return confirm('Delete this event and all its registrations?')">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="event_id" value="<?= (int)$ev['id'] ?>">
              <button class="link danger" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
    <p><a class="btn ghost" href="export.php">Export all attendees (CSV)</a></p>
  </div>
</div>
<?php endif;
include 'includes/footer.php'; ?>
