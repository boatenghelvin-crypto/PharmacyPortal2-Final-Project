<?php $pageTitle='Medication Inventory'; ob_start(); ?>
<div class="scroll"><table><thead><tr><th>ID</th><th>Medication</th><th>Dosage</th><th>Manufacturer</th><th>Available</th></tr></thead><tbody>
<?php foreach (($inventory ?? []) as $m): ?><tr><td><?= e($m['medicationId']) ?></td><td><?= e($m['medicationName']) ?></td><td><?= e($m['dosage']) ?></td><td><?= e($m['manufacturer']) ?></td><td><?= e($m['quantityAvailable']) ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php if (empty($inventory)): ?><p>No inventory records.</p><?php endif; ?>
<?php $body=ob_get_clean(); include __DIR__.'/layout.php'; ?>
