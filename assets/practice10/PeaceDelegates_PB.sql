-- Student Name: Pavan Kumar Borra | COMP-699-B (Fall 2026)
USE pborra;
DROP TABLE IF EXISTS peace_delegates;
CREATE TABLE peace_delegates (
    delegate_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) UNIQUE NOT NULL,
    country_region VARCHAR(80) NOT NULL,
    organization VARCHAR(120) NOT NULL,
    committee_role ENUM('Keynote Speaker', 'Mediator', 'Youth Delegate', 'Observer') DEFAULT 'Observer',
    registration_date DATE NOT NULL,
    is_confirmed BOOLEAN DEFAULT TRUE
);
INSERT INTO peace_delegates (full_name, email, country_region, organization, committee_role, registration_date, is_confirmed) VALUES
('Elena Popescu', 'e.popescu@blackseapeace.org', 'Romania (Black Sea)', 'Bucharest Civic Forum', 'Mediator', '2026-10-02', TRUE),
('Dr. Marcus Vance', 'mvance@rivier.edu', 'United States (NH)', 'Rivier University Peace Guild', 'Keynote Speaker', '2026-10-05', TRUE),
('Taras Kovalenko', 'tkovalenko@odessadialogue.ua', 'Ukraine (Black Sea)', 'Odesa Maritime Youth Coalition', 'Youth Delegate', '2026-10-12', TRUE),
('Nino Beridze', 'nberidze@batumibridge.ge', 'Georgia (Black Sea)', 'Batumi Conflict Resolution Center', 'Mediator', '2026-10-18', TRUE),
('Sarah Jenkins', 'sjenkins@nashuacivic.org', 'United States (NH)', 'Greater Nashua Interfaith Council', 'Observer', '2026-10-25', FALSE);
SELECT * FROM peace_delegates;