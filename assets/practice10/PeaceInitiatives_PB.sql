-- Student Name: Pavan Kumar Borra | COMP-699-B (Fall 2026)
USE pborra;
DROP TABLE IF EXISTS peace_initiatives;
CREATE TABLE peace_initiatives (
    initiative_id INT AUTO_INCREMENT PRIMARY KEY,
    project_code VARCHAR(20) UNIQUE NOT NULL,
    project_title VARCHAR(150) NOT NULL,
    target_region VARCHAR(80) NOT NULL,
    lead_coordinator VARCHAR(100) NOT NULL,
    allocated_budget DECIMAL(10, 2) NOT NULL,
    status ENUM('Planning', 'Active', 'Completed') DEFAULT 'Active',
    start_date DATE NOT NULL
);
INSERT INTO peace_initiatives (project_code, project_title, target_region, lead_coordinator, allocated_budget, status, start_date) VALUES
('NPI-101', 'Black Sea Youth Diplomacy Exchange', 'Black Sea Basin', 'Elena Popescu', 45000.00, 'Active', '2026-09-01'),
('NPI-102', 'Nashua Community Mediation Workshops', 'Southern New Hampshire', 'Sarah Jenkins', 12500.00, 'Completed', '2026-08-15'),
('NPI-103', 'Cross-Border Environmental & Maritime Dialogue', 'Romania / Bulgaria Coast', 'Taras Kovalenko', 68000.00, 'Active', '2026-10-01'),
('NPI-104', 'Academic Conflict Resolution Symposium', 'Rivier University Campus', 'Dr. Marcus Vance', 18000.00, 'Planning', '2026-11-20');
SELECT status, COUNT(*) AS total_projects, SUM(allocated_budget) AS total_funding FROM peace_initiatives GROUP BY status;