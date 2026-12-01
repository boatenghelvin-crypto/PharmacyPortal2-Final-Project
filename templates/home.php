<?php $pageTitle='Pharmacy Portal 2.0'; ob_start(); ?>
<p>Manage fictional patients, medications, prescriptions, inventory and sales. Choose a task below.</p>
<div class="cards">
<a href="index.php?action=addUser">Register fictional patient</a><a href="index.php?action=addPrescription">Create prescription</a>
<a href="index.php?action=viewPrescription">View prescriptions</a><a href="index.php?action=viewInventory">Check inventory</a>
<a href="index.php?action=patientHistory">Patient history</a><a href="index.php?action=lowStock">Low stock</a>
<a href="index.php?action=processSale">Process sale</a></div>
<p class="note">Important: this system is a course demonstration and must not be used with real medical information.</p>
<?php $body=ob_get_clean(); include __DIR__.'/layout.php'; ?>
