USE pharmacy_portal_db;
-- Confirm view contents:
SELECT * FROM MedicationInventoryView;
SELECT * FROM PatientPrescriptionSummaryView;
-- Successful add/update procedure test (unique username only when first run):
CALL AddOrUpdateUser(NULL,'patient_example_test','example@demo.test','patient');
-- Capture before-state:
SELECT medicationId,quantityAvailable FROM Inventory WHERE medicationId=1;
SELECT COUNT(*) AS salesBefore FROM Sales;
-- Success: rx 1 starts with stock 35 and authorized quantity 12.
CALL ProcessSale(1,1);
SELECT medicationId,quantityAvailable FROM Inventory WHERE medicationId=1;
SELECT * FROM Sales ORDER BY saleId DESC LIMIT 3;
-- Failure (run separately so your SQL client continues after the intentional error):
-- CALL ProcessSale(4,10);
-- Then verify Inventory and Sales counts unchanged for that failed call.
-- (Rx 4 allows 20 units, but medicine 2 has under 10 in stock.)
-- Check trigger enforcement (run separately; expected failure):
-- UPDATE Inventory SET quantityAvailable=-1 WHERE medicationId=1;
