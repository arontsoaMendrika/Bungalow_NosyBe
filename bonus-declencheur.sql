-- Bonus B : la base refuse elle-même un chevauchement de réservations CONFIRMEE.
-- Test : sqlite3 test.sqlite < schema.sql ; sqlite3 test.sqlite < seed.sql ; sqlite3 test.sqlite < bonus-declencheur.sql
CREATE TRIGGER IF NOT EXISTS refuse_chevauchement
BEFORE INSERT ON reservation
WHEN NEW.statut = 'CONFIRMEE'
 AND EXISTS (
     SELECT 1 FROM reservation
      WHERE id_bungalow = NEW.id_bungalow
        AND statut = 'CONFIRMEE'
        AND arrivee < NEW.depart
        AND depart  > NEW.arrivee)
BEGIN
    SELECT RAISE(ABORT, 'CHEVAUCHEMENT');
END;

-- Démonstration : le premier INSERT passe, le second est refusé avec CHEVAUCHEMENT.
INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
VALUES (2, 'Test Un', 'un@exemple.mg', '2027-05-10', '2027-05-13', 2, 0, 'CONFIRMEE', 540000, 12000, 162000, '2026-12-18');
INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
VALUES (2, 'Test Deux', 'deux@exemple.mg', '2027-05-12', '2027-05-14', 2, 0, 'CONFIRMEE', 360000, 8000, 108000, '2026-12-18');
