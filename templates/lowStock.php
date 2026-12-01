<?php $pageTitle='Low Stock Report'; ob_start(); ?>
<form method="get" action="index.php" class="inline"><input type="hidden" name="action" value="lowStock"><label>Threshold<input name="threshold" type="number" min="0" value="<?= e($threshold) ?>" required></label><button>Show</button></form>
<div class="scroll"><table><thead><tr><th>ID</th><th>Medication</th><th>Dosage</th><th>Manufacturer</th><th>Available</th></tr></thead><tbody>
<?php foreach ($lowStock as $r): ?><tr><?php foreach (['medicationId','medicationName','dosage','manufacturer','quantityAvailable'] as $k): ?><td><?= e($r[$k]) ?></td><?php endforeach; ?></tr><?php endforeach; ?>
</tbody></table></div><?php if (!$lowStock): ?><p>No medications at or below that threshold.</p><?php endif; ?>
<?php $body=ob_get_clean(); include __DIR__.'/layout.php'; ?>
