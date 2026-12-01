-- Run after schema.sql. Fictional data only. Run once on a fresh database.
USE pharmacy_portal_db;
INSERT INTO Users (userName,contactInfo,userType) VALUES
 ('patient_ava','ava.demo@example.test','patient'),
 ('patient_noah','noah.demo@example.test','patient'),
 ('patient_mia','mia.demo@example.test','patient'),
 ('pharmacist_lee','lee.demo@example.test','pharmacist');
INSERT INTO Medications (medicationName,dosage,manufacturer,unitPrice) VALUES
 ('Demo Relief Tablets','10 mg','Sample Labs',5.00),
 ('Demo Allergy Tablets','5 mg','Learning Pharma',7.25),
 ('Demo Vitamin Capsules','250 mg','Classroom Health',3.50);
INSERT INTO Inventory (medicationId,quantityAvailable) VALUES (1,35),(2,6),(3,60);
INSERT INTO Prescriptions (userId,medicationId,prescribedDate,dosageInstructions,quantity,refillCount) VALUES
 (1,1,'2026-11-10 09:00:00','One tablet daily; classroom example only',12,1),
 (2,2,'2026-11-11 10:30:00','One tablet as directed; fictional',4,0),
 (3,3,'2026-11-12 13:00:00','One capsule daily; fictional',10,2),
 (1,2,'2026-11-13 11:00:00','Classroom example only',20,0);
