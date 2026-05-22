<!DOCTYPE html>
<html>
<head>
    <title>Job Tracker</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="bg-light">

<!-- Navbar -->
<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container d-flex justify-content-between">

        <span class="navbar-brand mb-0 h1">
            <i class="fa-solid fa-briefcase me-2"></i>
            Job Tracker
        </span>

        <button id="themeToggle" class="btn btn-sm btn-outline-light">
            <i id="themeIcon" class="fa-solid fa-moon"></i>
        </button>

    </div>
</nav>
<?php if (isset($_GET['success'])): ?>
<div id="successToast" class="success-toast">
    <i class="fa-solid fa-circle-check me-2"></i>
    Job saved successfully!
</div>
<?php endif; ?>

<div class="container mt-4">