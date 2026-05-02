<!DOCTYPE html>
<html>
<head>
    <title>Semesters</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            <a class="nav-link" href="?page=logout">Logout</a>
        </div>
    </div>
</nav>
<div class="container mt-4">
    <h2>Semesters</h2>
    <?php showFlash(); ?>
    
    <form method="POST" class="row g-3 mb-4">
        <input type="hidden" name="id" id="sem_id">
        <div class="col-md-3">
            <input type="text" name="label" id="sem_label" class="form-control" placeholder="Label (e.g. S1)" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="academic_year" id="sem_year" class="form-control" placeholder="Year (e.g. 2024/2025)" required>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
    
    <table class="table table-bordered">
        <thead><tr><th>Label</th><th>Year</th><th>Active</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($semesters as $s): ?>
        <tr>
            <td><?php echo h($s['label']); ?></td>
            <td><?php echo h($s['academic_year']); ?></td>
            <td><?php echo $s['is_active'] ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>'; ?></td>
            <td>
                <a href="?page=admin.semesters&toggle=<?php echo $s['id']; ?>" class="btn btn-sm btn-warning">Set Active</a>
                <button onclick="editSem(<?php echo $s['id']; ?>, '<?php echo h($s['label']); ?>', '<?php echo h($s['academic_year']); ?>')" class="btn btn-sm btn-info">Edit</button>
                <a href="?page=admin.semesters&delete=<?php echo $s['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script>
function editSem(id, label, year) {
    document.getElementById('sem_id').value = id;
    document.getElementById('sem_label').value = label;
    document.getElementById('sem_year').value = year;
}
</script>
</body>
</html>