<?php
require_once __DIR__ . '/functions.php';
$settings = getSettings();
$totalConsumption = getTotalConsumption();
$totalCost = getTotalCost();
$activeMachines = getActiveMachinesCount();
$topMachines = getHighConsumptionMachines($settings['high_consumption_threshold']);
$daily = array_reverse(getDailyUsage(14));

function formatNumber($value, $decimals = 2) {
    return number_format((float)$value, $decimals, '.', ',');
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Σύστημα Παρακολούθησης Ενεργειακής Κατανάλωσης Βιομηχανίας</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header>
        <h1>Σύστημα Παρακολούθησης Ενεργειακής Κατανάλωσης Βιομηχανίας</h1>
        <nav>
            <a href="index.php" class="active">Dashboard</a>
            <a href="machines.php">Μηχανές</a>
            <a href="reports.php">Αναφορές</a>
            <a href="alerts.php">Ειδοποιήσεις</a>
            <a href="settings.php">Ρυθμίσεις</a>
        </nav>
    </header>
    <main>
        <section class="stats-grid">
            <article class="stat-card">
                <h2>Συνολική Κατανάλωση</h2>
                <p><?php echo formatNumber($totalConsumption); ?> kWh</p>
            </article>
            <article class="stat-card">
                <h2>Συνολικό Κόστος</h2>
                <p>€ <?php echo formatNumber($totalCost); ?></p>
            </article>
            <article class="stat-card">
                <h2>Ενεργές Μηχανές</h2>
                <p><?php echo intval($activeMachines); ?></p>
            </article>
            <article class="stat-card">
                <h2>Όριο Κατανάλωσης</h2>
                <p><?php echo formatNumber($settings['high_consumption_threshold']); ?> kWh</p>
            </article>
        </section>

        <section class="chart-panel">
            <div class="panel-header"><h2>Καθημερινή Κατανάλωση</h2></div>
            <canvas id="dailyChart"></canvas>
        </section>

        <section class="top-cards">
            <h2>Μηχανές με Υψηλή Κατανάλωση</h2>
            <div class="card-grid">
                <?php if (count($topMachines) === 0): ?>
                    <div class="empty-state">Δεν υπάρχει μηχανή πάνω από το όριο.</div>
                <?php endif; ?>
                <?php foreach ($topMachines as $machine): ?>
                    <article class="machine-card">
                        <h3><?php echo htmlspecialchars($machine['name']); ?></h3>
                        <p>Κατάσταση: <?php echo htmlspecialchars($machine['status']); ?></p>
                        <p>kWh: <?php echo formatNumber($machine['power_consumption_kwh']); ?></p>
                        <p>Κόστος: € <?php echo formatNumber($machine['cost']); ?></p>
                        <p>Efficiency: <?php echo formatNumber($machine['efficiency']); ?>%</p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    <footer>
        <p>Αναπτύχθηκε για το εργαστήριο XAMPP / PHP / MySQL.</p>
    </footer>
    <script>
        const dailyLabels = <?php echo json_encode(array_column($daily, 'usage_date')); ?>;
        const dailyData = <?php echo json_encode(array_map(fn($row) => floatval($row['total_kwh']), $daily)); ?>;
        const ctx = document.getElementById('dailyChart');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: dailyLabels,
                datasets: [{
                    label: 'kWh ανά ημέρα',
                    data: dailyData,
                    borderColor: '#2c7be5',
                    backgroundColor: 'rgba(44,123,229,0.2)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
