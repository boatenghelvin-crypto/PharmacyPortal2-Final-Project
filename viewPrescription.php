<?php $pageTitle='All Prescriptions'; ob_start(); ?>
<div class="scroll"><table><thead><tr><th>ID</th><th>Patient ID</th><th>Medication ID</th><th>Medication</th><th>Date</th><th>Instructions</th><th>Quantity</th><th>Refills</th></tr></thead><tbody>
<?php foreach (($prescriptions ?? []) as $p): ?><tr>
<?php foreach (['prescriptionId','userId','medicationId','medicationName','prescribedDate','dosageInstructions','quantity','refillCount'] as $field): ?><td><?= e($p[$field] ?? '') ?></td><?php endforeach; ?>
</tr><?php endforeach; ?></tbody></table></div><?php if (empty($prescriptions)): ?><p>No prescriptions found.</p><?php endif; ?>
<?php $body=ob_get_clean(); include __DIR__.'/layout.php'; ?>
