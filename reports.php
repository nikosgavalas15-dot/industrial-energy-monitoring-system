<?php
require_once __DIR__ . '/functions.php';
$daily = array_reverse(getReportData('daily'));
$weekly = array_reverse(getReportData('weekly'));
$monthly = array_reverse(getReportData('monthly'));
function formatNumber($value, $decimals = 2) {
    return number_format((float)$value, $decimals, '.', ',');
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Αναφορές - Σύστημα Παρακολούθησης Ενεργειακής Κατανάλωσης</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header>
        <h1>Αναφορές</h1>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="machines.php">Μηχανές</a>
            <a href="reports.php" class="active">Αναφορές</a>
            <a href="alerts.php">Ειδοποιήσεις</a>
            <a href="settings.php">Ρυθμίσεις</a>
        </nav>
    </header>
    <main>
        <section class="chart-panel">
            <div class="panel-header"><h2>Ημερήσια Κατανάλωση</h2></div>
            <canvas id="dailyReport"></canvas>
        </section>
        <section class="chart-panel">
            <div class="panel-header"><h2>Εβδομαδιαία Κατανάλωση</h2></div>
            <canvas id="weeklyReport"></canvas>
        </section>
        <section class="chart-panel">
            <div class="panel-header"><h2>Μηνιαία Κατανάλωση</h2></div>
            <canvas id="monthlyReport"></canvas>
        </section>
    </main>
    <footer>
        <p>Γραφήματα ενεργειακής κατανάλωσης και κόστους.</p>
    </footer>
    <script>
        const dailyLabels = <?php echo json_encode(array_column($daily, 'label')); ?>;
        const dailyKwh = <?php echo json_encode(array_map(fn($row) => floatval($row['total_kwh']), $daily)); ?>;
        const weeklyLabels = <?php echo json_encode(array_map(fn($row) => $row['year'] . '-W' . $row['week'], $weekly)); ?>;
        const weeklyKwh = <?php echo json_encode(array_map(fn($row) => floatval($row['total_kwh']), $weekly)); ?>;
        const monthlyLabels = <?php echo json_encode(array_map(fn($row) => $row['year'] . '-' . str_pad($row['month'], 2, '0', STR_PAD_LEFT), $monthly)); ?>;
        const monthlyKwh = <?php echo json_encode(array_map(fn($row) => floatval($row['total_kwh']), $monthly)); ?>;

        function renderChart(id, labels, data, label) {
            const ctx = document.getElementById(id);
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label,
                        data,
                        backgroundColor: 'rgba(45, 140, 240, 0.65)',
                        borderColor: 'rgba(45, 140, 240, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }

        renderChart('dailyReport', dailyLabels, dailyKwh, 'Ημερήσια kWh');
        renderChart('weeklyReport', weeklyLabels, weeklyKwh, 'Εβδομαδιαία kWh');
        renderChart('monthlyReport', monthlyLabels, monthlyKwh, 'Μηνιαία kWh');
    </script>
</body>
</html>
