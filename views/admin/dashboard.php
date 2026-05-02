<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="?page=admin.dashboard">Admin Panel</a>
        <div class="navbar-nav">
            <a class="nav-link" href="?page=admin.dashboard">Dashboard</a>
            <a class="nav-link" href="?page=admin.semesters">Semesters</a>
            <a class="nav-link" href="?page=admin.courses">Courses</a>
            <a class="nav-link" href="?page=admin.professors">Professors</a>
            <a class="nav-link" href="?page=admin.students">Students</a>
            <a class="nav-link" href="?page=admin.assignments">Assignments</a>
            <a class="nav-link" href="?page=logout">Logout (<?php echo h($_SESSION['name']); ?>)</a>
        </div>
    </div>
</nav>
<div class="container mt-4">
    <h2>Dashboard</h2>
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h4><?php echo $stats['students']; ?></h4>
                    <p>Students</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h4><?php echo $stats['professors']; ?></h4>
                    <p>Professors</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h4><?php echo $stats['semesters']; ?></h4>
                    <p>Semesters</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-8">
            <canvas id="gpaChart"></canvas>
        </div>
    </div>
</div>

<script>
var ctx = document.getElementById('gpaChart').getContext('2d');
var labels = [];
var data = [];
<?php foreach ($stats['avg_gpa'] as $s): ?>
labels.push('<?php echo $s['label'] . ' ' . $s['academic_year']; ?>');
data.push(<?php echo round($s['avg_gpa'], 2); ?>);
<?php endforeach; ?>

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Average GPA',
            data: data,
            backgroundColor: 'rgba(54, 162, 235, 0.5)'
        }]
    },
    options: { scales: { y: { beginAtZero: true, max: 4 } } }
});
</script>
</body>
</html>