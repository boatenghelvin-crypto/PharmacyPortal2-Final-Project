<?php $pageTitle='Add Prescription'; ob_start(); ?>
<form method="post" action="index.php?action=addPrescription">
<label>Patient username<input name="patient_username" maxlength="45" required></label>
<label>Medication ID<input type="number" name="medication_id" min="1" required></label>
<label>Dosage instructions<textarea name="dosage_instructions" maxlength="200" required></textarea></label>
<label>Quantity<input type="number" name="quantity" min="1" required></label>
<button type="submit">Save Prescription</button></form>
<?php $body=ob_get_clean(); include __DIR__.'/layout.php'; ?>
