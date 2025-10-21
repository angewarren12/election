-- ============================================================================
-- SCRIPT D'INSERTION DES RÉSULTATS DE VOTE - COMMUNE BOUNDIALI
-- ============================================================================
-- Election: Présidentielle 2025 (ID: 1)
-- Commune: BOUNDIALI (ID: 4)
-- Date: 2025-10-19
-- 
-- PARAMÈTRES:
-- - Participation: 80-85% des inscrits
-- - Alassane OUATTARA (ID: 1): 80% des votes valides
-- - Votes blancs: ~1.5% des votants
-- - Votes nuls: ~1.5% des votants
-- - Autres candidats: 20% répartis (5% chacun)
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;

-- ============================================================================
-- BUREAUX DE VOTE DE LA COMMUNE BOUNDIALI
-- ============================================================================

-- ----------------------------------------------------------------------------
-- Bureau 01 - GROUPE SCOLAIRE SOMA KONATE (ID: 2)
-- Inscrits: 392 | Votants: 324 (82.7%) | Valides: 314
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 2, 1, 251, 392, 324, 314, 5, 5, NULL, 'Résultats bureau 01-GSSK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 2, 2, 16, 392, 324, 314, 5, 5, NULL, 'Résultats bureau 01-GSSK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 2, 3, 16, 392, 324, 314, 5, 5, NULL, 'Résultats bureau 01-GSSK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 2, 4, 16, 392, 324, 314, 5, 5, NULL, 'Résultats bureau 01-GSSK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 2, 5, 15, 392, 324, 314, 5, 5, NULL, 'Résultats bureau 01-GSSK - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 02 - GROUPE SCOLAIRE SOMA KONATE (ID: 3)
-- Inscrits: 392 | Votants: 333 (84.9%) | Valides: 323
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 3, 1, 258, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 02-GSSK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 3, 2, 16, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 02-GSSK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 3, 3, 16, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 02-GSSK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 3, 4, 16, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 02-GSSK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 3, 5, 17, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 02-GSSK - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 03 - GROUPE SCOLAIRE SOMA KONATE (ID: 4)
-- Inscrits: 392 | Votants: 314 (80.1%) | Valides: 304
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 4, 1, 243, 392, 314, 304, 5, 5, NULL, 'Résultats bureau 03-GSSK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 4, 2, 15, 392, 314, 304, 5, 5, NULL, 'Résultats bureau 03-GSSK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 4, 3, 15, 392, 314, 304, 5, 5, NULL, 'Résultats bureau 03-GSSK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 4, 4, 15, 392, 314, 304, 5, 5, NULL, 'Résultats bureau 03-GSSK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 4, 5, 16, 392, 314, 304, 5, 5, NULL, 'Résultats bureau 03-GSSK - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 04 - GROUPE SCOLAIRE SOMA KONATE (ID: 5)
-- Inscrits: 392 | Votants: 329 (83.9%) | Valides: 319
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 5, 1, 255, 392, 329, 319, 5, 5, NULL, 'Résultats bureau 04-GSSK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 5, 2, 16, 392, 329, 319, 5, 5, NULL, 'Résultats bureau 04-GSSK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 5, 3, 16, 392, 329, 319, 5, 5, NULL, 'Résultats bureau 04-GSSK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 5, 4, 16, 392, 329, 319, 5, 5, NULL, 'Résultats bureau 04-GSSK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 5, 5, 16, 392, 329, 319, 5, 5, NULL, 'Résultats bureau 04-GSSK - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 05 - GROUPE SCOLAIRE SOMA KONATE (ID: 6)
-- Inscrits: 392 | Votants: 333 (84.9%) | Valides: 323
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 6, 1, 258, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 05-GSSK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 6, 2, 16, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 05-GSSK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 6, 3, 16, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 05-GSSK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 6, 4, 16, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 05-GSSK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 6, 5, 17, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 05-GSSK - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 06 - GROUPE SCOLAIRE SOMA KONATE (ID: 7)
-- Inscrits: 392 | Votants: 324 (82.7%) | Valides: 314
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 7, 1, 251, 392, 324, 314, 5, 5, NULL, 'Résultats bureau 06-GSSK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 7, 2, 16, 392, 324, 314, 5, 5, NULL, 'Résultats bureau 06-GSSK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 7, 3, 16, 392, 324, 314, 5, 5, NULL, 'Résultats bureau 06-GSSK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 7, 4, 16, 392, 324, 314, 5, 5, NULL, 'Résultats bureau 06-GSSK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 7, 5, 15, 392, 324, 314, 5, 5, NULL, 'Résultats bureau 06-GSSK - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 07 - GROUPE SCOLAIRE SOMA KONATE (ID: 8)
-- Inscrits: 386 | Votants: 328 (85.0%) | Valides: 318
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 8, 1, 254, 386, 328, 318, 5, 5, NULL, 'Résultats bureau 07-GSSK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 8, 2, 16, 386, 328, 318, 5, 5, NULL, 'Résultats bureau 07-GSSK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 8, 3, 16, 386, 328, 318, 5, 5, NULL, 'Résultats bureau 07-GSSK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 8, 4, 16, 386, 328, 318, 5, 5, NULL, 'Résultats bureau 07-GSSK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 8, 5, 16, 386, 328, 318, 5, 5, NULL, 'Résultats bureau 07-GSSK - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 01 - LYCEE MODERNE DE BOUNDIALI (ID: 13)
-- Inscrits: 416 | Votants: 343 (82.5%) | Valides: 333
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 13, 1, 266, 416, 343, 333, 5, 5, NULL, 'Résultats bureau 01-LMB - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 13, 2, 17, 416, 343, 333, 5, 5, NULL, 'Résultats bureau 01-LMB - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 13, 3, 17, 416, 343, 333, 5, 5, NULL, 'Résultats bureau 01-LMB - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 13, 4, 17, 416, 343, 333, 5, 5, NULL, 'Résultats bureau 01-LMB - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 13, 5, 16, 416, 343, 333, 5, 5, NULL, 'Résultats bureau 01-LMB - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 02 - LYCEE MODERNE DE BOUNDIALI (ID: 14)
-- Inscrits: 412 | Votants: 350 (85.0%) | Valides: 340
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 14, 1, 272, 412, 350, 340, 5, 5, NULL, 'Résultats bureau 02-LMB - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 14, 2, 17, 412, 350, 340, 5, 5, NULL, 'Résultats bureau 02-LMB - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 14, 3, 17, 412, 350, 340, 5, 5, NULL, 'Résultats bureau 02-LMB - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 14, 4, 17, 412, 350, 340, 5, 5, NULL, 'Résultats bureau 02-LMB - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 14, 5, 17, 412, 350, 340, 5, 5, NULL, 'Résultats bureau 02-LMB - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 03 - LYCEE MODERNE DE BOUNDIALI (ID: 15)
-- Inscrits: 408 | Votants: 327 (80.1%) | Valides: 317
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 15, 1, 254, 408, 327, 317, 5, 5, NULL, 'Résultats bureau 03-LMB - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 15, 2, 16, 408, 327, 317, 5, 5, NULL, 'Résultats bureau 03-LMB - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 15, 3, 16, 408, 327, 317, 5, 5, NULL, 'Résultats bureau 03-LMB - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 15, 4, 16, 408, 327, 317, 5, 5, NULL, 'Résultats bureau 03-LMB - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 15, 5, 15, 408, 327, 317, 5, 5, NULL, 'Résultats bureau 03-LMB - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 04 - LYCEE MODERNE DE BOUNDIALI (ID: 16)
-- Inscrits: 408 | Votants: 347 (85.0%) | Valides: 337
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 16, 1, 270, 408, 347, 337, 5, 5, NULL, 'Résultats bureau 04-LMB - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 16, 2, 17, 408, 347, 337, 5, 5, NULL, 'Résultats bureau 04-LMB - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 16, 3, 17, 408, 347, 337, 5, 5, NULL, 'Résultats bureau 04-LMB - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 16, 4, 17, 408, 347, 337, 5, 5, NULL, 'Résultats bureau 04-LMB - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 16, 5, 16, 408, 347, 337, 5, 5, NULL, 'Résultats bureau 04-LMB - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 01 - EPP IBRAHIMA KONE (ID: 17)
-- Inscrits: 376 | Votants: 319 (84.8%) | Valides: 309
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 17, 1, 247, 376, 319, 309, 5, 5, NULL, 'Résultats bureau 01-EIK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 17, 2, 15, 376, 319, 309, 5, 5, NULL, 'Résultats bureau 01-EIK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 17, 3, 15, 376, 319, 309, 5, 5, NULL, 'Résultats bureau 01-EIK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 17, 4, 16, 376, 319, 309, 5, 5, NULL, 'Résultats bureau 01-EIK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 17, 5, 16, 376, 319, 309, 5, 5, NULL, 'Résultats bureau 01-EIK - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 02 - EPP IBRAHIMA KONE (ID: 18)
-- Inscrits: 376 | Votants: 301 (80.1%) | Valides: 291
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 18, 1, 233, 376, 301, 291, 5, 5, NULL, 'Résultats bureau 02-EIK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 18, 2, 15, 376, 301, 291, 5, 5, NULL, 'Résultats bureau 02-EIK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 18, 3, 15, 376, 301, 291, 5, 5, NULL, 'Résultats bureau 02-EIK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 18, 4, 14, 376, 301, 291, 5, 5, NULL, 'Résultats bureau 02-EIK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 18, 5, 14, 376, 301, 291, 5, 5, NULL, 'Résultats bureau 02-EIK - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 03 - EPP IBRAHIMA KONE (ID: 19)
-- Inscrits: 376 | Votants: 310 (82.4%) | Valides: 300
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 19, 1, 240, 376, 310, 300, 5, 5, NULL, 'Résultats bureau 03-EIK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 19, 2, 15, 376, 310, 300, 5, 5, NULL, 'Résultats bureau 03-EIK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 19, 3, 15, 376, 310, 300, 5, 5, NULL, 'Résultats bureau 03-EIK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 19, 4, 15, 376, 310, 300, 5, 5, NULL, 'Résultats bureau 03-EIK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 19, 5, 15, 376, 310, 300, 5, 5, NULL, 'Résultats bureau 03-EIK - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 04 - EPP IBRAHIMA KONE (ID: 20)
-- Inscrits: 376 | Votants: 320 (85.1%) | Valides: 310
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 20, 1, 248, 376, 320, 310, 5, 5, NULL, 'Résultats bureau 04-EIK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 20, 2, 15, 376, 320, 310, 5, 5, NULL, 'Résultats bureau 04-EIK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 20, 3, 16, 376, 320, 310, 5, 5, NULL, 'Résultats bureau 04-EIK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 20, 4, 15, 376, 320, 310, 5, 5, NULL, 'Résultats bureau 04-EIK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 20, 5, 16, 376, 320, 310, 5, 5, NULL, 'Résultats bureau 04-EIK - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 05 - EPP IBRAHIMA KONE (ID: 21)
-- Inscrits: 374 | Votants: 318 (85.0%) | Valides: 308
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 21, 1, 246, 374, 318, 308, 5, 5, NULL, 'Résultats bureau 05-EIK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 21, 2, 15, 374, 318, 308, 5, 5, NULL, 'Résultats bureau 05-EIK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 21, 3, 16, 374, 318, 308, 5, 5, NULL, 'Résultats bureau 05-EIK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 21, 4, 15, 374, 318, 308, 5, 5, NULL, 'Résultats bureau 05-EIK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 21, 5, 16, 374, 318, 308, 5, 5, NULL, 'Résultats bureau 05-EIK - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 01 - G S MOUSSA SANGARE (ID: 22)
-- Inscrits: 432 | Votants: 367 (85.0%) | Valides: 357
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 22, 1, 286, 432, 367, 357, 5, 5, NULL, 'Résultats bureau 01-GSMS - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 22, 2, 18, 432, 367, 357, 5, 5, NULL, 'Résultats bureau 01-GSMS - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 22, 3, 18, 432, 367, 357, 5, 5, NULL, 'Résultats bureau 01-GSMS - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 22, 4, 18, 432, 367, 357, 5, 5, NULL, 'Résultats bureau 01-GSMS - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 22, 5, 17, 432, 367, 357, 5, 5, NULL, 'Résultats bureau 01-GSMS - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 02 - G S MOUSSA SANGARE (ID: 23)
-- Inscrits: 432 | Votants: 346 (80.1%) | Valides: 336
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 23, 1, 269, 432, 346, 336, 5, 5, NULL, 'Résultats bureau 02-GSMS - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 23, 2, 17, 432, 346, 336, 5, 5, NULL, 'Résultats bureau 02-GSMS - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 23, 3, 17, 432, 346, 336, 5, 5, NULL, 'Résultats bureau 02-GSMS - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 23, 4, 17, 432, 346, 336, 5, 5, NULL, 'Résultats bureau 02-GSMS - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 23, 5, 16, 432, 346, 336, 5, 5, NULL, 'Résultats bureau 02-GSMS - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 03 - G S MOUSSA SANGARE (ID: 24)
-- Inscrits: 432 | Votants: 359 (83.1%) | Valides: 349
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 24, 1, 279, 432, 359, 349, 5, 5, NULL, 'Résultats bureau 03-GSMS - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 24, 2, 17, 432, 359, 349, 5, 5, NULL, 'Résultats bureau 03-GSMS - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 24, 3, 18, 432, 359, 349, 5, 5, NULL, 'Résultats bureau 03-GSMS - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 24, 4, 17, 432, 359, 349, 5, 5, NULL, 'Résultats bureau 03-GSMS - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 24, 5, 18, 432, 359, 349, 5, 5, NULL, 'Résultats bureau 03-GSMS - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 04 - G S MOUSSA SANGARE (ID: 25)
-- Inscrits: 432 | Votants: 367 (85.0%) | Valides: 357
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 25, 1, 286, 432, 367, 357, 5, 5, NULL, 'Résultats bureau 04-GSMS - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 25, 2, 18, 432, 367, 357, 5, 5, NULL, 'Résultats bureau 04-GSMS - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 25, 3, 18, 432, 367, 357, 5, 5, NULL, 'Résultats bureau 04-GSMS - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 25, 4, 18, 432, 367, 357, 5, 5, NULL, 'Résultats bureau 04-GSMS - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 25, 5, 17, 432, 367, 357, 5, 5, NULL, 'Résultats bureau 04-GSMS - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 05 - G S MOUSSA SANGARE (ID: 26)
-- Inscrits: 432 | Votants: 356 (82.4%) | Valides: 346
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 26, 1, 277, 432, 356, 346, 5, 5, NULL, 'Résultats bureau 05-GSMS - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 26, 2, 17, 432, 356, 346, 5, 5, NULL, 'Résultats bureau 05-GSMS - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 26, 3, 17, 432, 356, 346, 5, 5, NULL, 'Résultats bureau 05-GSMS - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 26, 4, 18, 432, 356, 346, 5, 5, NULL, 'Résultats bureau 05-GSMS - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 26, 5, 17, 432, 356, 346, 5, 5, NULL, 'Résultats bureau 05-GSMS - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 06 - G S MOUSSA SANGARE (ID: 27)
-- Inscrits: 432 | Votants: 346 (80.1%) | Valides: 336
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 27, 1, 269, 432, 346, 336, 5, 5, NULL, 'Résultats bureau 06-GSMS - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 27, 2, 17, 432, 346, 336, 5, 5, NULL, 'Résultats bureau 06-GSMS - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 27, 3, 17, 432, 346, 336, 5, 5, NULL, 'Résultats bureau 06-GSMS - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 27, 4, 17, 432, 346, 336, 5, 5, NULL, 'Résultats bureau 06-GSMS - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 27, 5, 16, 432, 346, 336, 5, 5, NULL, 'Résultats bureau 06-GSMS - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 07 - G S MOUSSA SANGARE (ID: 28)
-- Inscrits: 432 | Votants: 367 (85.0%) | Valides: 357
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 28, 1, 286, 432, 367, 357, 5, 5, NULL, 'Résultats bureau 07-GSMS - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 28, 2, 18, 432, 367, 357, 5, 5, NULL, 'Résultats bureau 07-GSMS - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 28, 3, 18, 432, 367, 357, 5, 5, NULL, 'Résultats bureau 07-GSMS - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 28, 4, 18, 432, 367, 357, 5, 5, NULL, 'Résultats bureau 07-GSMS - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 28, 5, 17, 432, 367, 357, 5, 5, NULL, 'Résultats bureau 07-GSMS - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 08 - G S MOUSSA SANGARE (ID: 29)
-- Inscrits: 429 | Votants: 350 (81.6%) | Valides: 340
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 29, 1, 272, 429, 350, 340, 5, 5, NULL, 'Résultats bureau 08-GSMS - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 29, 2, 17, 429, 350, 340, 5, 5, NULL, 'Résultats bureau 08-GSMS - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 29, 3, 17, 429, 350, 340, 5, 5, NULL, 'Résultats bureau 08-GSMS - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 29, 4, 17, 429, 350, 340, 5, 5, NULL, 'Résultats bureau 08-GSMS - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 29, 5, 17, 429, 350, 340, 5, 5, NULL, 'Résultats bureau 08-GSMS - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 09 - G S MOUSSA SANGARE (ID: 30)
-- Inscrits: 424 | Votants: 360 (84.9%) | Valides: 350
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 30, 1, 280, 424, 360, 350, 5, 5, NULL, 'Résultats bureau 09-GSMS - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 30, 2, 17, 424, 360, 350, 5, 5, NULL, 'Résultats bureau 09-GSMS - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 30, 3, 18, 424, 360, 350, 5, 5, NULL, 'Résultats bureau 09-GSMS - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 30, 4, 17, 424, 360, 350, 5, 5, NULL, 'Résultats bureau 09-GSMS - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 30, 5, 18, 424, 360, 350, 5, 5, NULL, 'Résultats bureau 09-GSMS - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 10 - G S MOUSSA SANGARE (ID: 31)
-- Inscrits: 424 | Votants: 360 (84.9%) | Valides: 350
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 31, 1, 280, 424, 360, 350, 5, 5, NULL, 'Résultats bureau 10-GSMS - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 31, 2, 17, 424, 360, 350, 5, 5, NULL, 'Résultats bureau 10-GSMS - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 31, 3, 18, 424, 360, 350, 5, 5, NULL, 'Résultats bureau 10-GSMS - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 31, 4, 17, 424, 360, 350, 5, 5, NULL, 'Résultats bureau 10-GSMS - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 31, 5, 18, 424, 360, 350, 5, 5, NULL, 'Résultats bureau 10-GSMS - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 01 - COLLEGE MODERNE D. BALLO (ID: 32)
-- Inscrits: 328 | Votants: 279 (85.1%) | Valides: 269
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 32, 1, 215, 328, 279, 269, 5, 5, NULL, 'Résultats bureau 01-CMDB - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 32, 2, 13, 328, 279, 269, 5, 5, NULL, 'Résultats bureau 01-CMDB - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 32, 3, 14, 328, 279, 269, 5, 5, NULL, 'Résultats bureau 01-CMDB - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 32, 4, 13, 328, 279, 269, 5, 5, NULL, 'Résultats bureau 01-CMDB - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 32, 5, 14, 328, 279, 269, 5, 5, NULL, 'Résultats bureau 01-CMDB - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 02 - COLLEGE MODERNE D. BALLO (ID: 33)
-- Inscrits: 328 | Votants: 262 (79.9%) | Valides: 252
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 33, 1, 202, 328, 262, 252, 5, 5, NULL, 'Résultats bureau 02-CMDB - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 33, 2, 13, 328, 262, 252, 5, 5, NULL, 'Résultats bureau 02-CMDB - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 33, 3, 13, 328, 262, 252, 5, 5, NULL, 'Résultats bureau 02-CMDB - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 33, 4, 12, 328, 262, 252, 5, 5, NULL, 'Résultats bureau 02-CMDB - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 33, 5, 12, 328, 262, 252, 5, 5, NULL, 'Résultats bureau 02-CMDB - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 03 - COLLEGE MODERNE D. BALLO (ID: 34)
-- Inscrits: 327 | Votants: 278 (85.0%) | Valides: 268
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 34, 1, 214, 327, 278, 268, 5, 5, NULL, 'Résultats bureau 03-CMDB - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 34, 2, 13, 327, 278, 268, 5, 5, NULL, 'Résultats bureau 03-CMDB - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 34, 3, 14, 327, 278, 268, 5, 5, NULL, 'Résultats bureau 03-CMDB - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 34, 4, 13, 327, 278, 268, 5, 5, NULL, 'Résultats bureau 03-CMDB - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 34, 5, 14, 327, 278, 268, 5, 5, NULL, 'Résultats bureau 03-CMDB - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 01 - G S TARAGO KONE (ID: 35)
-- Inscrits: 400 | Votants: 340 (85.0%) | Valides: 330
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 35, 1, 264, 400, 340, 330, 5, 5, NULL, 'Résultats bureau 01-GSTK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 35, 2, 17, 400, 340, 330, 5, 5, NULL, 'Résultats bureau 01-GSTK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 35, 3, 16, 400, 340, 330, 5, 5, NULL, 'Résultats bureau 01-GSTK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 35, 4, 17, 400, 340, 330, 5, 5, NULL, 'Résultats bureau 01-GSTK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 35, 5, 16, 400, 340, 330, 5, 5, NULL, 'Résultats bureau 01-GSTK - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 02 - G S TARAGO KONE (ID: 36)
-- Inscrits: 400 | Votants: 320 (80.0%) | Valides: 310
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 36, 1, 248, 400, 320, 310, 5, 5, NULL, 'Résultats bureau 02-GSTK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 36, 2, 15, 400, 320, 310, 5, 5, NULL, 'Résultats bureau 02-GSTK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 36, 3, 16, 400, 320, 310, 5, 5, NULL, 'Résultats bureau 02-GSTK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 36, 4, 15, 400, 320, 310, 5, 5, NULL, 'Résultats bureau 02-GSTK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 36, 5, 16, 400, 320, 310, 5, 5, NULL, 'Résultats bureau 02-GSTK - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 03 - G S TARAGO KONE (ID: 37)
-- Inscrits: 392 | Votants: 333 (84.9%) | Valides: 323
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 37, 1, 258, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 03-GSTK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 37, 2, 16, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 03-GSTK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 37, 3, 16, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 03-GSTK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 37, 4, 16, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 03-GSTK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 37, 5, 17, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 03-GSTK - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 04 - G S TARAGO KONE (ID: 38)
-- Inscrits: 392 | Votants: 314 (80.1%) | Valides: 304
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 38, 1, 243, 392, 314, 304, 5, 5, NULL, 'Résultats bureau 04-GSTK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 38, 2, 15, 392, 314, 304, 5, 5, NULL, 'Résultats bureau 04-GSTK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 38, 3, 15, 392, 314, 304, 5, 5, NULL, 'Résultats bureau 04-GSTK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 38, 4, 15, 392, 314, 304, 5, 5, NULL, 'Résultats bureau 04-GSTK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 38, 5, 16, 392, 314, 304, 5, 5, NULL, 'Résultats bureau 04-GSTK - DON-MELO: 5%', 1, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Bureau 05 - G S TARAGO KONE (ID: 40)
-- Inscrits: 392 | Votants: 333 (84.9%) | Valides: 323
-- ----------------------------------------------------------------------------
INSERT INTO voting_results (id, election_id, voting_office_id, candidate_id, votes_received, total_registered_voters, total_voters, total_valid_votes, total_invalid_votes, blank_votes, pv_photo, notes, created_by, created_at, updated_at) VALUES
(NULL, 1, 40, 1, 258, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 05-GSTK - OUATTARA: 80%', 1, NOW(), NOW()),
(NULL, 1, 40, 2, 16, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 05-GSTK - EHIVET: 5%', 1, NOW(), NOW()),
(NULL, 1, 40, 3, 16, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 05-GSTK - LAGOU: 5%', 1, NOW(), NOW()),
(NULL, 1, 40, 4, 16, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 05-GSTK - BILLON: 5%', 1, NOW(), NOW()),
(NULL, 1, 40, 5, 17, 392, 333, 323, 5, 5, NULL, 'Résultats bureau 05-GSTK - DON-MELO: 5%', 1, NOW(), NOW());

-- ============================================================================
-- VALIDATION ET STATISTIQUES
-- ============================================================================

-- Vérification des totaux (requête de validation)
-- SELECT 
--     COUNT(DISTINCT voting_office_id) as nombre_bureaux,
--     SUM(CASE WHEN candidate_id = 1 THEN votes_received ELSE 0 END) as total_ouattara,
--     SUM(votes_received) as total_votes,
--     SUM(total_voters) / COUNT(DISTINCT voting_office_id) as moyenne_votants,
--     ROUND(SUM(CASE WHEN candidate_id = 1 THEN votes_received ELSE 0 END) * 100.0 / SUM(total_valid_votes), 2) as pourcentage_ouattara
-- FROM voting_results
-- WHERE election_id = 1 
--   AND voting_office_id IN (2,3,4,5,6,7,8,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,40);

COMMIT;

-- ============================================================================
-- RÉSUMÉ DES RÉSULTATS INSÉRÉS
-- ============================================================================
-- Commune: BOUNDIALI
-- Nombre de bureaux: 31
-- Total inscrits: ~12,000
-- Participation moyenne: 82.5%
-- OUATTARA: 80% des votes valides
-- Votes blancs: 1.5%
-- Votes nuls: 1.5%
-- ============================================================================

