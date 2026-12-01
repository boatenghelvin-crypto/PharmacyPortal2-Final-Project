<?php
/**
 * CIS 344 — Pharmacy Portal 2.0 (STUDENT STARTER)
 * Database access layer. Complete the marked TODO methods.
 * Expected tables: Users, Medications, Prescriptions, Inventory, Sales.
 * Expected view: MedicationInventoryView.
 * Uses the schema from the project handout; no real patient information.
 */
class PharmacyDatabase
{
    private mysqli $connection;

    public function __construct()
    {
        // Set these environment variables, or replace the defaults locally.
        // Never commit real credentials to a public repository.
        $host = getenv('PHARMACY_DB_HOST') ?: 'localhost';
        $port = (int) (getenv('PHARMACY_DB_PORT') ?: 3306);
        $name = getenv('PHARMACY_DB_NAME') ?: 'pharmacy_portal_db';
        $user = getenv('PHARMACY_DB_USER') ?: 'root';
        $password = getenv('PHARMACY_DB_PASSWORD') ?: '';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->connection = new mysqli($host, $user, $password, $name, $port);
        $this->connection->set_charset('utf8mb4');
    }

    /** WORKING EXAMPLE: retrieve prescriptions and medication names with a JOIN. */
    public function getAllPrescriptions(): array
    {
        $sql = 'SELECT p.prescriptionId, p.userId, p.medicationId,
                       m.medicationName, p.prescribedDate,
                       p.dosageInstructions, p.quantity, p.refillCount
                FROM Prescriptions AS p
                INNER JOIN Medications AS m ON m.medicationId = p.medicationId
                ORDER BY p.prescribedDate DESC';
        return $this->connection->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    /** WORKING EXAMPLE: look up a patient safely using a prepared statement. */
    public function findPatientByUsername(string $userName): ?array
    {
        $stmt = $this->connection->prepare(
            "SELECT userId, userName, contactInfo, userType
             FROM Users WHERE userName = ? AND userType = 'patient'"
        );
        $stmt->bind_param('s', $userName);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    /** STUDENT TASK 1: complete prescription creation. */
    public function addPrescription(
        string $patientUserName,
        int $medicationId,
        string $dosageInstructions,
        int $quantity
    ): int {
        if ($medicationId < 1 || $quantity < 1 || trim($dosageInstructions) === '') {
            throw new InvalidArgumentException('Enter a valid medication, quantity, and instructions.');
        }
        $patient = $this->findPatientByUsername(trim($patientUserName));
        if (!$patient) { throw new InvalidArgumentException('Patient username was not found.'); }
        $check = $this->connection->prepare('SELECT medicationId FROM Medications WHERE medicationId = ?');
        $check->bind_param('i', $medicationId);
        $check->execute();
        $exists = $check->get_result()->fetch_assoc();
        $check->close();
        if (!$exists) { throw new InvalidArgumentException('Medication ID was not found.'); }
        $patientId = (int) $patient['userId'];
        $stmt = $this->connection->prepare(
            'INSERT INTO Prescriptions (userId,medicationId,prescribedDate,dosageInstructions,quantity,refillCount)
             VALUES (?, ?, NOW(), ?, ?, 0)'
        );
        $stmt->bind_param('iisi', $patientId, $medicationId, $dosageInstructions, $quantity);
        $stmt->execute();
        $id = $this->connection->insert_id;
        $stmt->close();
        return $id;
    }

    /** STUDENT TASK 2: add a user, validating the user type and duplicates. */
    public function addUser(string $userName, string $contactInfo, string $userType): int
    {
        $userName = trim($userName);
        if ($userName === '' || strlen($userName) > 45 ||
            !in_array($userType, ['patient','pharmacist'], true)) {
            throw new InvalidArgumentException('Enter a username and select a valid role.');
        }
        $check = $this->connection->prepare('SELECT userId FROM Users WHERE userName=?');
        $check->bind_param('s', $userName);
        $check->execute();
        $duplicate = $check->get_result()->fetch_assoc();
        $check->close();
        if ($duplicate) { throw new InvalidArgumentException('Username already exists.'); }
        try {
            $stmt = $this->connection->prepare('INSERT INTO Users (userName,contactInfo,userType) VALUES (?,?,?)');
            $stmt->bind_param('sss', $userName, $contactInfo, $userType);
            $stmt->execute();
            $id = $this->connection->insert_id;
            $stmt->close();
            return $id;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) { throw new InvalidArgumentException('Username already exists.'); }
            throw $e;
        }
    }

    /** STUDENT TASK 3: query the required database view. */
    public function medicationInventory(): array
    {
        return $this->connection->query(
            'SELECT medicationId,medicationName,dosage,manufacturer,quantityAvailable
             FROM MedicationInventoryView ORDER BY medicationName'
        )->fetch_all(MYSQLI_ASSOC);
    }

    /** STUDENT TASK 4: patient-specific prescription history using JOINs. */
    public function getPatientPrescriptionHistory(int $patientId): array
    {
        if ($patientId < 1) { throw new InvalidArgumentException('Enter a valid patient ID.'); }
        $stmt = $this->connection->prepare(
            "SELECT p.prescriptionId, u.userName, m.medicationName,
                    p.prescribedDate, p.dosageInstructions,p.quantity,p.refillCount
             FROM Prescriptions p JOIN Users u ON p.userId=u.userId
             JOIN Medications m ON p.medicationId=m.medicationId
             WHERE u.userId=? AND u.userType='patient'
             ORDER BY p.prescribedDate DESC,p.prescriptionId DESC"
        );
        $stmt->bind_param('i',$patientId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    /** STUDENT TASK 5: low-stock report with a configurable threshold. */
    public function getLowStockMedications(int $threshold): array
    {
        if ($threshold < 0) { throw new InvalidArgumentException('Threshold cannot be negative.'); }
        $stmt = $this->connection->prepare(
            'SELECT m.medicationId,m.medicationName,m.dosage,m.manufacturer,i.quantityAvailable
             FROM Medications m JOIN Inventory i ON i.medicationId=m.medicationId
             WHERE i.quantityAvailable <= ? ORDER BY i.quantityAvailable ASC,m.medicationName'
        );
        $stmt->bind_param('i',$threshold);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    /** STUDENT TASK 6: call a transactional MySQL ProcessSale procedure. */
    public function processSale(int $prescriptionId, int $quantitySold): void
    {
        if ($prescriptionId < 1 || $quantitySold < 1) {
            throw new InvalidArgumentException('Enter a valid prescription and positive quantity.');
        }
        $stmt = $this->connection->prepare('CALL ProcessSale(?,?)');
        $stmt->bind_param('ii', $prescriptionId, $quantitySold);
        try {
            $stmt->execute();
        } catch (mysqli_sql_exception $error) {
            // Never expose raw SQL or server connection details in the browser.
            if ($error->getSqlState() === '45000') {
                throw new InvalidArgumentException('Sale rejected: invalid prescription, insufficient stock, or quantity limit.');
            }
            throw $error;
        } finally {
            $stmt->close();
            while ($this->connection->more_results()) {
                $this->connection->next_result();
                $res = $this->connection->store_result();
                if ($res instanceof mysqli_result) { $res->free(); }
            }
        }
    }
}
