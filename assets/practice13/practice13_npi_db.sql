-- ============================================================================
-- Student Name: Pavan Kumar Borra
-- Course: COMP-699-B CS Web Applications (Fall 2026) | Practice 13
-- Database: pborra (csmysql.campus.rivier.edu)
-- ============================================================================

USE pborra;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS project_rating_reviews;
DROP TABLE IF EXISTS president_ballot_audit;
DROP TABLE IF EXISTS npi_diplomatic_projects;
DROP TABLE IF EXISTS class_president_candidates;
DROP TABLE IF EXISTS regional_hubs;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE regional_hubs (
    hub_id INT AUTO_INCREMENT PRIMARY KEY,
    hub_code VARCHAR(15) UNIQUE NOT NULL,
    city_name VARCHAR(100) NOT NULL,
    country_state VARCHAR(80) NOT NULL,
    latitude DECIMAL(8, 4) NOT NULL,
    longitude DECIMAL(8, 4) NOT NULL,
    coordinator_lead VARCHAR(100) NOT NULL
);

INSERT INTO regional_hubs (hub_code, city_name, country_state, latitude, longitude, coordinator_lead) VALUES
('HUB-NH', 'Nashua', 'New Hampshire, USA', 42.7654, -71.4676, 'Dr. Marcus Vance'),
('HUB-RO', 'Constanta', 'Romania (Black Sea)', 44.1598, 28.6348, 'Elena Popescu'),
('HUB-UA', 'Odesa', 'Ukraine (Black Sea)', 46.4825, 30.7233, 'Taras Kovalenko'),
('HUB-GE', 'Batumi', 'Georgia (Black Sea)', 41.6168, 41.6367, 'Nino Beridze');

CREATE TABLE class_president_candidates (
    candidate_id INT AUTO_INCREMENT PRIMARY KEY,
    hub_id INT NOT NULL,
    candidate_name VARCHAR(100) NOT NULL,
    degree_track VARCHAR(100) NOT NULL,
    manifesto_slogan VARCHAR(200) NOT NULL,
    vote_count INT NOT NULL DEFAULT 0,
    FOREIGN KEY (hub_id) REFERENCES regional_hubs(hub_id) ON DELETE CASCADE
);

INSERT INTO class_president_candidates (hub_id, candidate_name, degree_track, manifesto_slogan, vote_count) VALUES
(1, 'Pavan Kumar Borra', 'MS Computer Science (Rivier)', 'Full-Stack Civic Tech, Open Data & Black Sea Youth Diplomacy', 24),
(2, 'Elena Popescu', 'International Mediation Fellow', 'Cross-Border Maritime Corridors & Transparent Grant Governance', 19),
(1, 'Dr. Marcus Vance', 'Peace & Conflict Studies Lead', 'Academic Symposiums & Student-Led Community Mediation', 15),
(3, 'Taras Kovalenko', 'Environmental Security Cohort', 'Coastal Youth Exchange & Sustainable Port Cooperation', 12);

CREATE TABLE president_ballot_audit (
    ballot_id INT AUTO_INCREMENT PRIMARY KEY,
    candidate_id INT NOT NULL,
    voter_label VARCHAR(80) DEFAULT 'COMP-699-B Student',
    cast_timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (candidate_id) REFERENCES class_president_candidates(candidate_id) ON DELETE CASCADE
);

INSERT INTO president_ballot_audit (candidate_id, voter_label) VALUES
(1, 'Rivier MSCS Cohort #1'),
(1, 'Nashua Civic Delegate'),
(2, 'Constanta Forum Member'),
(3, 'Rivier Faculty Observer');

CREATE TABLE npi_diplomatic_projects (
    project_id INT AUTO_INCREMENT PRIMARY KEY,
    hub_id INT NOT NULL,
    project_code VARCHAR(20) UNIQUE NOT NULL,
    project_title VARCHAR(150) NOT NULL,
    budget_usd DECIMAL(10, 2) NOT NULL,
    total_stars INT NOT NULL DEFAULT 0,
    rating_count INT NOT NULL DEFAULT 0,
    FOREIGN KEY (hub_id) REFERENCES regional_hubs(hub_id) ON DELETE CASCADE
);

INSERT INTO npi_diplomatic_projects (hub_id, project_code, project_title, budget_usd, total_stars, rating_count) VALUES
(2, 'NPI-101', 'Black Sea Youth Diplomacy & Coding Exchange', 45000.00, 48, 10),
(1, 'NPI-102', 'Greater Nashua Community Mediation Clinics', 14500.00, 39, 8),
(3, 'NPI-103', 'Humanitarian Maritime Logistics Corridor', 68000.00, 57, 12),
(4, 'NPI-104', 'Caucasus-Black Sea Environmental Peace Forum', 22000.00, 31, 7);

CREATE TABLE project_rating_reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    reviewer_name VARCHAR(80) NOT NULL,
    star_score TINYINT NOT NULL CHECK (star_score BETWEEN 1 AND 5),
    review_comment VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES npi_diplomatic_projects(project_id) ON DELETE CASCADE
);

INSERT INTO project_rating_reviews (project_id, reviewer_name, star_score, review_comment) VALUES
(1, 'Sarah Jenkins', 5, 'Strong cross-cultural student participation between NH and Romania.'),
(3, 'Andrei Ionescu', 5, 'Critical maritime telemetry and humanitarian coordination.'),
(2, 'Rivier Peace Guild', 5, 'Practical de-escalation training for local Nashua leaders.');

DROP PROCEDURE IF EXISTS sp_CastClassPresidentVote;
DROP PROCEDURE IF EXISTS sp_SubmitProjectRating;
DROP PROCEDURE IF EXISTS sp_GetElectionLeaderboard;
DROP PROCEDURE IF EXISTS sp_GetProjectRatingsSummary;

DELIMITER //

CREATE PROCEDURE sp_CastClassPresidentVote(IN p_candidate_id INT, IN p_voter_label VARCHAR(80))
BEGIN
    UPDATE class_president_candidates SET vote_count = vote_count + 1 WHERE candidate_id = p_candidate_id;
    INSERT INTO president_ballot_audit (candidate_id, voter_label)
    VALUES (p_candidate_id, COALESCE(NULLIF(p_voter_label, ''), 'COMP-699-B Student'));
    CALL sp_GetElectionLeaderboard();
END //

CREATE PROCEDURE sp_SubmitProjectRating(IN p_project_id INT, IN p_reviewer VARCHAR(80), IN p_stars INT, IN p_comment VARCHAR(255))
BEGIN
    IF p_stars >= 1 AND p_stars <= 5 THEN
        UPDATE npi_diplomatic_projects SET total_stars = total_stars + p_stars, rating_count = rating_count + 1 WHERE project_id = p_project_id;
        INSERT INTO project_rating_reviews (project_id, reviewer_name, star_score, review_comment)
        VALUES (p_project_id, COALESCE(NULLIF(p_reviewer, ''), 'Anonymous'), p_stars, p_comment);
    END IF;
    CALL sp_GetProjectRatingsSummary();
END //

CREATE PROCEDURE sp_GetElectionLeaderboard()
BEGIN
    SELECT c.candidate_id, c.candidate_name, c.degree_track, c.manifesto_slogan, c.vote_count, h.city_name, h.country_state
    FROM class_president_candidates c INNER JOIN regional_hubs h ON c.hub_id = h.hub_id ORDER BY c.vote_count DESC;
END //

CREATE PROCEDURE sp_GetProjectRatingsSummary()
BEGIN
    SELECT p.project_id, p.project_code, p.project_title, p.budget_usd, h.city_name, h.country_state, p.total_stars, p.rating_count,
           ROUND(p.total_stars / GREATEST(p.rating_count, 1), 2) AS avg_rating
    FROM npi_diplomatic_projects p INNER JOIN regional_hubs h ON p.hub_id = h.hub_id ORDER BY avg_rating DESC;
END //

DELIMITER ;
