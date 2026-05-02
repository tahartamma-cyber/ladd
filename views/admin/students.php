<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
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
    <h2>Students</h2>
    <?php showFlash(); ?>
    
    <form method="POST" class="row g-3 mb-4">
        <input type="hidden" name="id" id="stu_id">
        <div class="col-md-3">
            <input type="text" name="name" id="stu_name" class="form-control" placeholder="Name" required>
        </div>
        <div class="col-md-3">
            <input type="email" name="email" id="stu_email" class="form-control" placeholder="Email" required>
        </div>
        <div class="col-md-3">
            <input type="password" name="password" id="stu_pass" class="form-control" placeholder="Password">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
    
    <table class="table table-bordered">
        <thead><tr><th>Name</th><th>Email</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($students as $s): ?>
        <tr>
            <td><?php echo h($s['name']); ?></td>
            <td><?php echo h($s['email']); ?></td>
            <td>
                <button onclick="editStu(<?php echo $s['id']; ?>, '<?php echo h($s['name']); ?>', '<?php echo h($s['email']); ?>')" class="btn btn-sm btn-info">Edit</button>
                <a href="?page=admin.enrollments&student_id=<?php echo $s['id']; ?>" class="btn btn-sm btn-warning">Enrollments</a>
                <a href="?page=admin.students&delete=<?php echo $s['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script>
function editStu(id, name, email) {
    document.getElementById('stu_id').value = id;
    document.getElementById('stu_name').value = name;
    document.getElementById('stu_email').value = email;
}
</script>
</body>
</html>