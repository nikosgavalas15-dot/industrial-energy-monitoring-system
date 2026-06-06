<?php
require_once __DIR__ . '/functions.php';
$settings = getSettings();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $conn;
    $rate = floatval($_POST['rate_per_kwh'] ?? 0);
    $threshold = floatval($_POST['high_consumption_threshold'] ?? 0);
    $peakHours = $conn->real_escape_string($_POST['peak_hours'] ?? '');
    $name = $conn->real_escape_string($_POST['machine_name'] ?? '');
    $status = $conn->real_escape_string($_POST['machine_status'] ?? 'inactive');
    $kwh = floatval($_POST['machine_kwh'] ?? 0);
    $cost = floatval($_POST['machine_cost'] ?? 0);
    $efficiency = floatval($_POST['machine_efficiency'] ?? 0);
    $runningHours = intval($_POST['machine_running_hours'] ?? 0);

    if (isset($_POST['save_settings'])) {
        execute("INSERT INTO settings (rate_per_kwh, high_consumption_threshold, peak_hours, updated_at) VALUES ($rate, $threshold, '$peakHours', NOW())");
        $message = 'Οι ρυθμίσεις αποθηκεύτηκαν.';
    }

    if (isset($_POST['add_machine']) && $name !== '') {
        execute("INSERT INTO machines (name, status, power_consumption_kwh, cost, efficiency, running_hours) VALUES ('$name', '$status', $kwh, $cost, $efficiency, $runningHours)");
        $message = 'Η μηχανή προστέθηκε επιτυχώς.';
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ρυθμίσεις - Σύστημα Παρακολούθησης Ενεργειακής Κατανάλωσης</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Ρυθμίσεις</h1>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="machines.php">Μηχανές</a>
            <a href="reports.php">Αναφορές</a>
            <a href="alerts.php">Ειδοποιήσεις</a>
            <a href="settings.php" class="active">Ρυθμίσεις</a>
        </nav>
    </header>
    <main>
        <?php if ($message): ?>
            <div class="notice"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <section class="settings-section">
            <h2>Τιμή kWh και Όρια Κατανάλωσης</h2>
            <form method="post">
                <label>Τιμή kWh (€):</label>
                <input type="number" name="rate_per_kwh" step="0.01" value="<?php echo htmlspecialchars($settings['rate_per_kwh']); ?>" required>
                <label>Όριο υψηλής κατανάλωσης (kWh):</label>
                <input type="number" name="high_consumption_threshold" step="0.1" value="<?php echo htmlspecialchars($settings['high_consumption_threshold']); ?>" required>
                <label>Ώρες αιχμής:</label>
                <input type="text" name="peak_hours" value="<?php echo htmlspecialchars($settings['peak_hours']); ?>" placeholder="π.χ. 17:00-21:00">
                <button type="submit" name="save_settings">Αποθήκευση Ρυθμίσεων</button>
            </form>
        </section>

        <section class="settings-section">
            <h2>Προσθήκη Νέας Μηχανής</h2>
            <form method="post">
                <label>Όνομα Μηχανής:</label>
                <input type="text" name="machine_name" required>
                <label>Κατάσταση:</label>
                <select name="machine_status">
                    <option value="active">active</option>
                    <option value="inactive">inactive</option>
                </select>
                <label>Κατανάλωση kWh:</label>
                <input type="number" name="machine_kwh" step="0.1" required>
                <label>Κόστος (€):</label>
                <input type="number" name="machine_cost" step="0.01" required>
                <label>Efficiency (%):</label>
                <input type="number" name="machine_efficiency" step="0.1" required>
                <label>Ώρες Λειτουργίας:</label>
                <input type="number" name="machine_running_hours" required>
                <button type="submit" name="add_machine">Προσθήκη Μηχανής</button>
            </form>
        </section>
    </main>
    <footer>
        <p>Διαχείριση ρυθμίσεων και μηχανών.</p>
    </footer>
</body>
</html>
