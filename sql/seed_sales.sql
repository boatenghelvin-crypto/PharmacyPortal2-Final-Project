-- Run AFTER schema.sql, seed.sql, and routines.sql; once, for a fresh database.
USE pharmacy_portal_db;
CALL ProcessSale(1,2);
CALL ProcessSale(2,1);
CALL ProcessSale(3,3);
-- Three Sales rows now exist, and medication stock reflects each sale exactly once.
SELECT * FROM Sales;
SELECT * FROM MedicationInventoryView;
