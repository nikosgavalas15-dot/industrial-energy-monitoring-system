-- Database: energy_monitoring
CREATE DATABASE IF NOT EXISTS energy_monitoring CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE energy_monitoring;

DROP TABLE IF EXISTS alerts;
DROP TABLE IF EXISTS daily_usage;
DROP TABLE IF EXISTS machines;
DROP TABLE IF EXISTS settings;

CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rate_per_kwh DECIMAL(8,4) NOT NULL DEFAULT 0.15,
    high_consumption_threshold DECIMAL(8,2) NOT NULL DEFAULT 50,
    peak_hours VARCHAR(50) DEFAULT '17:00-21:00',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS machines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'inactive',
    power_consumption_kwh DECIMAL(10,2) NOT NULL DEFAULT 0,
    cost DECIMAL(10,2) NOT NULL DEFAULT 0,
    efficiency DECIMAL(5,2) NOT NULL DEFAULT 0,
    running_hours INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS daily_usage (
    id INT AUTO_INCREMENT PRIMARY KEY,
    machine_id INT NOT NULL,
    usage_date DATE NOT NULL,
    kwh DECIMAL(10,2) NOT NULL,
    cost DECIMAL(10,2) NOT NULL,
    INDEX idx_usage_date (usage_date),
    FOREIGN KEY (machine_id) REFERENCES machines(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    machine_id INT NULL,
    message VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (machine_id) REFERENCES machines(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO settings (rate_per_kwh, high_consumption_threshold, peak_hours) VALUES (0.18, 50.00, '17:00-21:00');
INSERT INTO machines (name, status, power_consumption_kwh, cost, efficiency, running_hours) VALUES
('Μηχανή 1', 'active', 42.50, 7.65, 88.3, 14),
('Μηχανή 2', 'active', 56.25, 10.12, 79.7, 18),
('Μηχανή 3', 'inactive', 62.80, 11.30, 72.5, 11),
('Μηχανή 4', 'active', 33.10, 5.95, 92.1, 9),
('Μηχανή 5', 'active', 48.40, 8.71, 84.9, 13);

INSERT INTO daily_usage (machine_id, usage_date, kwh, cost) VALUES
(1, '2026-05-10', 9.5, 1.71),
(2, '2026-05-10', 12.2, 2.20),
(3, '2026-05-10', 14.8, 2.66),
(4, '2026-05-10', 6.1, 1.10),
(5, '2026-05-10', 8.2, 1.48),
(1, '2026-05-11', 8.8, 1.58),
(2, '2026-05-11', 11.7, 2.11),
(3, '2026-05-11', 13.9, 2.51),
(4, '2026-05-11', 5.7, 1.03),
(5, '2026-05-11', 7.8, 1.41),
(1, '2026-05-12', 10.2, 1.84),
(2, '2026-05-12', 12.8, 2.30),
(3, '2026-05-12', 15.4, 2.77),
(4, '2026-05-12', 6.3, 1.13),
(5, '2026-05-12', 8.6, 1.55);

INSERT INTO alerts (machine_id, message, resolved) VALUES
(3, 'Η μηχανή 3 ξεπέρασε το όριο κατανάλωσης', 0),
(NULL, 'Αυξημένη χρήση στις ώρες αιχμής', 0);
