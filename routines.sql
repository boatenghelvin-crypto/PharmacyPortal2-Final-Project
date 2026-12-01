USE pharmacy_portal_db;
DROP VIEW IF EXISTS MedicationInventoryView;
DROP VIEW IF EXISTS PatientPrescriptionSummaryView;
CREATE VIEW MedicationInventoryView AS
SELECT m.medicationId,m.medicationName,m.dosage,m.manufacturer,
       COALESCE(i.quantityAvailable,0) AS quantityAvailable
FROM Medications m LEFT JOIN Inventory i ON i.medicationId=m.medicationId;
CREATE VIEW PatientPrescriptionSummaryView AS
SELECT u.userName AS patientUserName,m.medicationName,p.prescribedDate,p.quantity,p.refillCount
FROM Prescriptions p JOIN Users u ON u.userId=p.userId
JOIN Medications m ON m.medicationId=p.medicationId
WHERE u.userType='patient';

DROP TRIGGER IF EXISTS trg_inventory_no_negative;
DROP PROCEDURE IF EXISTS ProcessSale;
DROP PROCEDURE IF EXISTS AddOrUpdateUser;
DELIMITER $$
CREATE TRIGGER trg_inventory_no_negative BEFORE UPDATE ON Inventory
FOR EACH ROW BEGIN
  IF NEW.quantityAvailable < 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Inventory cannot become negative';
  END IF;
END$$

CREATE PROCEDURE ProcessSale(IN p_prescriptionId INT, IN p_quantitySold INT)
BEGIN
  DECLARE v_medId INT DEFAULT NULL;
  DECLARE v_stock INT DEFAULT NULL;
  DECLARE v_price DECIMAL(10,2) DEFAULT NULL;
  DECLARE v_rxQuantity INT DEFAULT NULL;
  DECLARE v_sold INT DEFAULT 0;
  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    RESIGNAL;
  END;
  IF p_prescriptionId IS NULL OR p_prescriptionId < 1 OR p_quantitySold IS NULL OR p_quantitySold < 1 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Valid prescription and positive sale quantity required';
  END IF;
  START TRANSACTION;
  SELECT p.medicationId,p.quantity,m.unitPrice
    INTO v_medId,v_rxQuantity,v_price
    FROM Prescriptions p JOIN Medications m ON m.medicationId=p.medicationId
    WHERE p.prescriptionId=p_prescriptionId FOR UPDATE;
  IF v_medId IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Prescription does not exist';
  END IF;
  SELECT COALESCE(SUM(quantitySold),0) INTO v_sold FROM Sales WHERE prescriptionId=p_prescriptionId;
  IF v_sold+p_quantitySold>v_rxQuantity THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Sale exceeds remaining prescription quantity';
  END IF;
  SELECT quantityAvailable INTO v_stock FROM Inventory WHERE medicationId=v_medId FOR UPDATE;
  IF v_stock IS NULL OR v_stock<p_quantitySold THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Insufficient inventory';
  END IF;
  INSERT INTO Sales (prescriptionId,quantitySold,saleAmount)
    VALUES (p_prescriptionId,p_quantitySold,ROUND(p_quantitySold*v_price,2));
  UPDATE Inventory SET quantityAvailable=quantityAvailable-p_quantitySold WHERE medicationId=v_medId;
  COMMIT;
END$$

CREATE PROCEDURE AddOrUpdateUser(IN p_userId INT,IN p_userName VARCHAR(45),
                                  IN p_contactInfo VARCHAR(180),IN p_userType VARCHAR(20))
BEGIN
  IF p_userName IS NULL OR TRIM(p_userName)='' OR p_userType IS NULL
     OR p_userType NOT IN ('patient','pharmacist') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Valid username and role required';
  END IF;
  IF p_userId IS NULL THEN
    INSERT INTO Users(userName,contactInfo,userType)
    VALUES(TRIM(p_userName),COALESCE(p_contactInfo,''),p_userType);
    SELECT LAST_INSERT_ID() AS userId;
  ELSE
    IF NOT EXISTS(SELECT 1 FROM Users WHERE userId=p_userId) THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='User not found';
    END IF;
    UPDATE Users SET userName=TRIM(p_userName),contactInfo=COALESCE(p_contactInfo,''),userType=p_userType
     WHERE userId=p_userId;
    SELECT p_userId AS userId;
  END IF;
END$$
DELIMITER ;
