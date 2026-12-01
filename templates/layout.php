<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle ?? 'Pharmacy Portal 2.0') ?> | Pharmacy Portal 2.0</title><link rel="stylesheet" href="assets/style.css"></head>
<body><header class="site-header"><div class="wrap top"><a class="brand" href="index.php">✚ PharmacyPortal <span>2.0</span></a><span class="tag">CIS 344 • Fictional demonstration data</span></div>
<nav class="wrap"><a href="index.php">Home</a><a href="index.php?action=addUser">Add User</a><a href="index.php?action=addPrescription">Add Prescription</a><a href="index.php?action=viewPrescription">Prescriptions</a><a href="index.php?action=viewInventory">Inventory</a><a href="index.php?action=patientHistory">History</a><a href="index.php?action=lowStock">Low Stock</a><a href="index.php?action=processSale">Process Sale</a></nav></header>
<main class="wrap content"><section class="card"><h1><?= e($pageTitle ?? 'Pharmacy Portal 2.0') ?></h1><?= $body ?? '' ?></section></main>
<footer class="wrap foot">Classroom prototype · Helvin Boateng · No real patient data</footer></body></html>
