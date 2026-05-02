<!DOCTYPE html>
<html>
<head>
    <title>Enrollments</title>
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
    <h2>Enrollments for <?php echo h($student['name']); ?></h2>
    <?php showFlash(); ?>
    
    <form method="POST">
        <input type="hidden" name="student_id" value="<?php echo $studentId; ?>">
        <div class="list-group">
            <?php foreach ($semesters as $s): ?>
            <label class="list-group-item">
                <input type="checkbox" name="semester_ids[]" value="<?php echo $s['id']; ?>" 
                    <?php echo in_array($s['id'], $enrolledIds) ? 'checked' : ''; ?>>
                <?php echo h($s['label']); ?> <?php echo h($s['academic_year']); ?>
            </label>
            <?php endforeach; ?>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Save Enrollments</button>
        <a href="?page=admin.students" class="btn btn-secondary mt-3">Back</a>
    </form>
</div>
</body>
</html>