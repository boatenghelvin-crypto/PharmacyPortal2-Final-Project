<?php $pageTitle='Add User'; ob_start(); ?>
<?php if (isset($_GET['success'])): ?><p class="success">User created successfully.</p><?php endif; ?>
<form method="post" action="index.php?action=addUser">
<label>Username<input name="user_name" maxlength="45" required></label>
<label>Contact information<input name="contact_info" maxlength="180" required placeholder="fictional@example.test"></label>
<label>Role<select name="user_type"><option value="patient">Patient</option><option value="pharmacist">Pharmacist</option></select></label>
<button type="submit">Create User</button></form>
<?php $body=ob_get_clean(); include __DIR__.'/layout.php'; ?>
