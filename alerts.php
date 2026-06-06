<?php
require_once __DIR__ . '/functions.php';
$alerts = getAlerts();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ειδοποιήσεις - Σύστημα Παρακολούθησης Ενεργειακής Κατανάλωσης</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Ειδοποιήσεις</h1>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="machines.php">Μηχανές</a>
            <a href="reports.php">Αναφορές</a>
            <a href="alerts.php" class="active">Ειδοποιήσεις</a>
            <a href="settings.php">Ρυθμίσεις</a>
        </nav>
    </header>
    <main>
        <section class="alerts-list">
            <?php if (empty($alerts)): ?>
                <p class="empty-state">Δεν υπάρχουν ειδοποιήσεις.</p>
            <?php endif; ?>

            <?php foreach ($alerts as $alert): ?>
                <article class="alert-card <?php echo $alert['resolved'] ? 'resolved' : 'active-alert'; ?>">
                    <h2><?php echo htmlspecialchars($alert['message']); ?></h2>
                    <p>Μηχανή: <?php echo htmlspecialchars($alert['machine_name'] ?: 'Γενική'); ?></p>
                    <p>Ημερομηνία: <?php echo htmlspecialchars($alert['created_at']); ?></p>
                    <p>Κατάσταση: <?php echo $alert['resolved'] ? 'Επιλυμένη' : 'Ενεργή'; ?></p>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
    <footer>
        <p>Παρακολούθηση ειδοποιήσεων για υπερβάσεις ορίων.</p>
    </footer>
</body>
</html>
