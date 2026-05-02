<!DOCTYPE html>
<html>
<head>
    <title>My Grades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">Student Portal</span>
        <div>
            <a href="?page=student.history" class="btn btn-light btn-sm">History</a>
            <a href="?page=logout" class="btn btn-outline-light btn-sm">Logout (<?php echo h($_SESSION['name']); ?>)</a>
        </div>
    </div>
</nav>
<div class="container mt-4">
    <h2>Current Semester</h2>
    <div id="content">
        <div class="text-center"><div class="spinner-border"></div></div>
    </div>
</div>
<script src="public/js/student.js"></script>
<script>loadCurrent();</script>
</body>
</html>