<?php
require_once __DIR__ . '/functions.php';
$machines = getMachineList();
function formatNumber($value, $decimals = 2) {
    return number_format((float)$value, $decimals, '.', ',');
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Μηχανές - Σύστημα Παρακολούθησης Ενεργειακής Κατανάλωσης</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Μηχανές</h1>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="machines.php" class="active">Μηχανές</a>
            <a href="reports.php">Αναφορές</a>
            <a href="alerts.php">Ειδοποιήσεις</a>
            <a href="settings.php">Ρυθμίσεις</a>
        </nav>
    </header>
    <main>
        <section class="machine-list">
            <?php if (empty($machines)): ?>
                <p class="empty-state">Δεν υπάρχουν καταχωρημένες μηχανές προς το παρόν.</p>
            <?php endif; ?>
            <?php foreach ($machines as $machine): ?>
                <article class="machine-card">
                    <h2><?php echo htmlspecialchars($machine['name']); ?></h2>
                    <ul>
                        <li>Κατάσταση: <?php echo htmlspecialchars($machine['status']); ?></li>
                        <li>kWh: <?php echo formatNumber($machine['power_consumption_kwh']); ?></li>
                        <li>Κόστος: € <?php echo formatNumber($machine['cost']); ?></li>
                        <li>Efficiency: <?php echo formatNumber($machine['efficiency']); ?>%</li>
                        <li>Ώρες Λειτουργίας: <?php echo intval($machine['running_hours']); ?></li>
                    </ul>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
    <footer>
        <p>Βάση δεδομένων XAMPP / MySQL.</p>
    </footer>
</body>
</html>
