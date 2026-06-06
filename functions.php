<?php
require_once __DIR__ . '/db.php';

function getSettings() {
    $row = fetchOne("SELECT * FROM settings ORDER BY id DESC LIMIT 1");
    return $row ?: [
        'rate_per_kwh' => 0.15,
        'high_consumption_threshold' => 50,
        'peak_hours' => '17:00-21:00'
    ];
}

function getTotalConsumption() {
    $row = fetchOne("SELECT SUM(kwh) AS total_kwh FROM daily_usage");
    return $row['total_kwh'] ?: 0;
}

function getTotalCost() {
    $row = fetchOne("SELECT SUM(cost) AS total_cost FROM daily_usage");
    return $row['total_cost'] ?: 0;
}

function getActiveMachinesCount() {
    $row = fetchOne("SELECT COUNT(DISTINCT name) AS count FROM machines WHERE status = 'active'");
    return $row['count'] ?: 0;
}

function getHighConsumptionMachines($threshold) {
    return fetchAll("SELECT name, IF(SUM(status='active') > 0, 'active', 'inactive') AS status, MAX(power_consumption_kwh) AS power_consumption_kwh, MAX(cost) AS cost, MAX(efficiency) AS efficiency FROM machines WHERE power_consumption_kwh > " . intval($threshold) . " GROUP BY name ORDER BY power_consumption_kwh DESC LIMIT 5");
}

function getMachineCards() {
    return fetchAll("SELECT name, IF(SUM(status='active') > 0, 'active', 'inactive') AS status, MAX(power_consumption_kwh) AS power_consumption_kwh, MAX(cost) AS cost, MAX(efficiency) AS efficiency, SUM(running_hours) AS running_hours FROM machines GROUP BY name ORDER BY CAST(SUBSTRING_INDEX(name, ' ', -1) AS UNSIGNED) ASC");
}

function getDailyUsage($limit = 14) {
    return fetchAll("SELECT usage_date, SUM(kwh) AS total_kwh, SUM(cost) AS total_cost FROM daily_usage GROUP BY usage_date ORDER BY usage_date DESC LIMIT " . intval($limit));
}

function getReportData($period) {
    if ($period === 'weekly') {
        $sql = "SELECT YEAR(usage_date) AS year, WEEK(usage_date, 1) AS week, SUM(kwh) AS total_kwh, SUM(cost) AS total_cost FROM daily_usage GROUP BY year, week ORDER BY year DESC, week DESC LIMIT 12";
    } elseif ($period === 'monthly') {
        $sql = "SELECT YEAR(usage_date) AS year, MONTH(usage_date) AS month, SUM(kwh) AS total_kwh, SUM(cost) AS total_cost FROM daily_usage GROUP BY year, month ORDER BY year DESC, month DESC LIMIT 12";
    } else {
        $sql = "SELECT usage_date AS label, SUM(kwh) AS total_kwh, SUM(cost) AS total_cost FROM daily_usage GROUP BY usage_date ORDER BY usage_date DESC LIMIT 30";
    }
    return fetchAll($sql);
}

function getAlerts() {
    return fetchAll("SELECT a.*, m.name AS machine_name FROM alerts a LEFT JOIN machines m ON a.machine_id = m.id ORDER BY created_at DESC");
}

function getMachineList() {
    return fetchAll("SELECT name, IF(SUM(status='active') > 0, 'active', 'inactive') AS status, MAX(power_consumption_kwh) AS power_consumption_kwh, MAX(cost) AS cost, MAX(efficiency) AS efficiency, SUM(running_hours) AS running_hours FROM machines GROUP BY name ORDER BY CAST(SUBSTRING_INDEX(name, ' ', -1) AS UNSIGNED) ASC");
}

function getMachineById($id) {
    return fetchOne("SELECT * FROM machines WHERE id = " . intval($id));
}
