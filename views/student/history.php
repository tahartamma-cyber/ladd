<!DOCTYPE html>
<html>
<title>GPA History</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">Student Portal</span>
        <div>
            <a href="?page=student.dashboard" class="btn btn-light btn-sm">Dashboard</a>
            <a href="api/gpa.php?action=export" class="btn btn-success btn-sm">Export CSV</a>
            <a href="?page=logout" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>
<div class="container mt-4">
    <h2>GPA History</h2>
    <canvas id="gpaChart" class="mb-4"></canvas>
    <div id="historyContent"></div>
</div>
<script src="public/js/student.js"></script>
<script>loadHistory();</script>
</body>
</html>