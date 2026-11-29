<?php
require 'includes/db.php';
require_admin();

$eventId = (int)($_GET['event'] ?? 0);
$sql = 'SELECT e.title, e.event_date, u.name, u.email, g.created_at
        FROM registrations g
        JOIN users u ON u.id = g.user_id
        JOIN events e ON e.id = g.event_id';
$params = [];
if ($eventId) { $sql .= ' WHERE e.id = ?'; $params[] = $eventId; }
$sql .= ' ORDER BY e.event_date, g.created_at';
$st = $pdo->prepare($sql);
$st->execute($params);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="attendees' . ($eventId ? '-event' . $eventId : '') . '.csv"');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // so Excel reads UTF-8 correctly
fputcsv($out, ['Event', 'Event date', 'Attendee name', 'Email', 'Registered at']);
while ($row = $st->fetch()) {
    fputcsv($out, [$row['title'], $row['event_date'], $row['name'], $row['email'], $row['created_at']]);
}
fclose($out);
