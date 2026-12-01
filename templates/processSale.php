<?php $pageTitle='Process Sale'; ob_start(); ?>
<?php if (isset($_GET['success'])): ?><p class="success">Sale recorded and inventory updated in a single transaction.</p><?php endif; ?>
<form method="post" action="index.php?action=processSale"><label>Prescription ID<input name="prescription_id" type="number" min="1" required></label><label>Quantity sold<input name="quantity_sold" type="number" min="1" required></label><button type="submit">Process Sale</button></form>
<p class="note">The database checks available stock and prescription limits. Failed sales are rolled back.</p>
<?php $body=ob_get_clean(); include __DIR__.'/layout.php'; ?>
