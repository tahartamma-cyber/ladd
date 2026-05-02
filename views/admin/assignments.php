<!DOCTYPE html>
<html>
<head>
    <title>Assignments</title>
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
    <h2>Professor Assignments</h2>
    <?php showFlash(); ?>
    
    <form method="POST" class="row g-3 mb-4">
        <div class="col-md-3">
            <select name="professor_id" class="form-select" required>
                <option value="">Select Professor</option>
                <?php foreach ($professors as $p): ?>
                <option value="<?php echo $p['id']; ?>"><?php echo h($p['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="course_id" class="form-select" required>
                <option value="">Select Course</option>
                <?php foreach ($courses as $c): ?>
                <option value="<?php echo $c['id']; ?>"><?php echo h($c['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="semester_id" class="form-select" required>
                <option value="">Select Semester</option>
                <?php foreach ($semesters as $s): ?>
                <option value="<?php echo $s['id']; ?>"><?php echo h($s['label']); ?> <?php echo h($s['academic_year']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Assign</button>
        </div>
    </form>
    
    <table class="table table-bordered">
        <thead><tr><th>Professor</th><th>Course</th><th>Semester</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($assignments as $a): ?>
        <tr>
            <td><?php echo h($a['prof_name']); ?></td>
            <td><?php echo h($a['course_name']); ?></td>
            <td><?php echo h($a['label']); ?> <?php echo h($a['academic_year']); ?></td>
            <td>
                <a href="?page=admin.assignments&delete=<?php echo $a['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>