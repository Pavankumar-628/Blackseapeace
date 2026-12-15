-- Student Name: Pavan Kumar Borra | COMP-699-B (Fall 2026)
USE pborra;
DROP TABLE IF EXISTS mediation_workshops;
CREATE TABLE mediation_workshops (
    workshop_id INT AUTO_INCREMENT PRIMARY KEY,
    topic VARCHAR(150) NOT NULL,
    facilitator VARCHAR(100) NOT NULL,
    venue VARCHAR(120) NOT NULL,
    session_date DATETIME NOT NULL,
    max_capacity INT NOT NULL,
    enrolled_count INT DEFAULT 0,
    delivery_mode ENUM('In-Person', 'Hybrid', 'Virtual') DEFAULT 'Hybrid'
);
INSERT INTO mediation_workshops (topic, facilitator, venue, session_date, max_capacity, enrolled_count, delivery_mode) VALUES
('De-escalation & Active Listening in Civic Disputes', 'Dr. Marcus Vance', 'Rivier University - Memorial Hall', '2026-11-18 14:00:00', 50, 42, 'Hybrid'),
('Black Sea Geopolitical History & Peace Frameworks', 'Nino Beridze', 'Online Zoom Auditorium', '2026-11-22 10:00:00', 150, 118, 'Virtual'),
('Youth Leadership & Cross-Cultural Negotiation', 'Elena Popescu', 'Nashua Public Library - Theater', '2026-12-03 16:30:00', 40, 39, 'In-Person'),
('Grant Writing for Grassroots Peace Organizations', 'Sarah Jenkins', 'Rivier University - Benoit Hall', '2026-12-10 13:00:00', 30, 15, 'Hybrid');
SELECT topic, facilitator, venue, (max_capacity - enrolled_count) AS seats_remaining FROM mediation_workshops;