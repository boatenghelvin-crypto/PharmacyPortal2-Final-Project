<?php
/** Pharmacy Portal 2.0 | Controller; based on instructor's routing starter. */
require_once __DIR__ . '/PharmacyDatabase.php';

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
class PharmacyPortal {
    private PharmacyDatabase $db;
    public function __construct() { $this->db = new PharmacyDatabase(); }
    private function pageError(string $message): void {
        http_response_code(400);
        $pageTitle='Unable to complete request';
        $body='<p class="alert">'.e($message).'</p><p><a href="index.php">Return home</a></p>';
        include __DIR__.'/templates/layout.php';
    }
    public function handleRequest(): void {
        $action=$_GET['action'] ?? 'home';
        try {
            switch ($action) {
                case 'addPrescription': $this->addPrescription(); break;
                case 'viewPrescription': $this->viewPrescriptions(); break;
                case 'viewInventory': $this->viewInventory(); break;
                case 'addUser': $this->addUser(); break;
                case 'patientHistory': $this->patientHistory(); break;
                case 'lowStock': $this->lowStock(); break;
                case 'processSale': $this->processSale(); break;
                default: $this->home();
            }
        } catch (InvalidArgumentException $ex) {
            $this->pageError($ex->getMessage());
        } catch (Throwable $ex) {
            error_log('Pharmacy Portal: '.$ex->getMessage());
            http_response_code(500);
            $pageTitle='Temporary error';
            $body='<p class="alert">Could not complete the request. Please check the setup or try again.</p>';
            include __DIR__.'/templates/layout.php';
        }
    }
    // Retained starter example: home route
    private function home(): void { include __DIR__.'/templates/home.php'; }
    // Retained starter example: prescriptions route
    private function viewPrescriptions(): void {
        $prescriptions=$this->db->getAllPrescriptions();
        include __DIR__.'/templates/viewPrescription.php';
    }
    // Retained student starter flow, with completed insert validation
    private function addPrescription(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            include __DIR__.'/templates/addPrescription.php'; return;
        }
        $patientUserName=trim((string)($_POST['patient_username'] ?? ''));
        $medicationId=filter_var($_POST['medication_id'] ?? null,FILTER_VALIDATE_INT);
        $quantity=filter_var($_POST['quantity'] ?? null,FILTER_VALIDATE_INT);
        $instructions=trim((string)($_POST['dosage_instructions'] ?? ''));
        if ($patientUserName==='' || $medicationId===false || $medicationId===null || $medicationId<1 ||
            $quantity===false || $quantity===null || $quantity<1 || $instructions==='') {
            throw new InvalidArgumentException('Enter a patient username, medication ID, instructions, and positive quantity.');
        }
        $this->db->addPrescription($patientUserName,$medicationId,$instructions,$quantity);
        header('Location: index.php?action=viewPrescription'); exit;
    }
    private function viewInventory(): void {
        $inventory=$this->db->medicationInventory();
        include __DIR__.'/templates/viewInventory.php';
    }
    private function addUser(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { include __DIR__.'/templates/addUser.php'; return; }
        $name=trim((string)($_POST['user_name'] ?? ''));
        $contact=trim((string)($_POST['contact_info'] ?? ''));
        $role=(string)($_POST['user_type'] ?? '');
        if ($name==='' || strlen($name)>45 || strlen($contact)>180 || !in_array($role,['patient','pharmacist'],true)) {
            throw new InvalidArgumentException('Enter a valid name, contact information, and role.');
        }
        $this->db->addUser($name,$contact,$role);
        header('Location: index.php?action=addUser&success=1'); exit;
    }
    private function patientHistory(): void {
        $history=[]; $patientId=null;
        if (isset($_GET['patient_id']) && $_GET['patient_id']!=='') {
            $patientId=filter_var($_GET['patient_id'],FILTER_VALIDATE_INT);
            if ($patientId===false || $patientId<1) { throw new InvalidArgumentException('Patient ID must be a positive number.'); }
            $history=$this->db->getPatientPrescriptionHistory($patientId);
        }
        include __DIR__.'/templates/patientHistory.php';
    }
    private function lowStock(): void {
        $threshold=filter_var($_GET['threshold'] ?? 10,FILTER_VALIDATE_INT);
        if ($threshold===false || $threshold<0) { throw new InvalidArgumentException('Threshold must be zero or greater.'); }
        $lowStock=$this->db->getLowStockMedications($threshold);
        include __DIR__.'/templates/lowStock.php';
    }
    private function processSale(): void {
        if ($_SERVER['REQUEST_METHOD']!=='POST') { include __DIR__.'/templates/processSale.php'; return; }
        $rx=filter_var($_POST['prescription_id'] ?? null,FILTER_VALIDATE_INT);
        $qty=filter_var($_POST['quantity_sold'] ?? null,FILTER_VALIDATE_INT);
        if ($rx===false || $rx===null || $qty===false || $qty===null || $rx<1 || $qty<1) {
            throw new InvalidArgumentException('Enter a valid prescription and positive quantity.');
        }
        $this->db->processSale($rx,$qty);
        header('Location: index.php?action=processSale&success=1'); exit;
    }
}
$portal=new PharmacyPortal(); $portal->handleRequest();
