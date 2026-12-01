<?php $pageTitle='Patient Prescription History'; ob_start(); ?>
<form method="get" action="index.php" class="inline"><input type="hidden" name="action" value="patientHistory"><label>Patient ID<input name="patient_id" type="number" min="1" value="<?= e($patientId ?? '') ?>" required></label><button>Search</button></form>
<?php if ($patientId !== null): ?><div class="scroll"><table><thead><tr><th>Prescription ID</th><th>Patient</th><th>Medication</th><th>Date</th><th>Instructions</th><th>Quantity</th><th>Refills</th></tr></thead><tbody>
<?php foreach ($history as $r): ?><tr><?php foreach (['prescriptionId','userName','medicationName','prescribedDate','dosageInstructions','quantity','refillCount'] as $k): ?><td><?= e($r[$k]) ?></td><?php endforeach; ?></tr><?php endforeach; ?>
</tbody></table></div><?php if (!$history): ?><p>No prescriptions found for this patient ID.</p><?php endif; ?><?php endif; ?>
<?php $body=ob_get_clean(); include __DIR__.'/layout.php'; ?>
