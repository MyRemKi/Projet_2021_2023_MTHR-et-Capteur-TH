-- =========================================
-- BASE DE DONNÉES MTHR (MySQL)
-- =========================================

CREATE DATABASE IF NOT EXISTS mthr;
USE mthr;

-- =========================================
-- TABLE DES DONNÉES CAPTEURS
-- =========================================

CREATE TABLE donnees (
    id_donnees INT AUTO_INCREMENT PRIMARY KEY,
    date_echantillon DATETIME NOT NULL,
    temperature DECIMAL(5,2),
    humidite_relative DECIMAL(5,2),
    pression_atmospherique DECIMAL(6,2)
);

-- =========================================
-- DONNÉES FICTIVES
-- =========================================

INSERT INTO donnees (date_echantillon, temperature, humidite_relative, pression_atmospherique) VALUES
('2026-06-23 08:00:00', 21.50, 55.20, 1013.20),
('2026-06-23 09:00:00', 22.10, 53.80, 1013.10),
('2026-06-23 10:00:00', 23.40, 52.00, 1012.90),
('2026-06-23 11:00:00', 24.00, 50.50, 1012.80),
('2026-06-23 12:00:00', 25.30, 48.70, 1012.60),
('2026-06-23 13:00:00', 26.10, 47.20, 1012.40),
('2026-06-23 14:00:00', 26.80, 46.50, 1012.10),
('2026-06-23 15:00:00', 27.20, 45.90, 1011.90),
('2026-06-23 16:00:00', 27.60, 44.80, 1011.70),
('2026-06-23 17:00:00', 27.10, 46.10, 1011.60);

-- =========================================
-- TEST
-- =========================================

SELECT * FROM donnees ORDER BY id_donnees DESC;