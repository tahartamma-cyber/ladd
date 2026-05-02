<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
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
    <h2>Courses</h2>
    <?php showFlash(); ?>
    
    <form method="POST" class="row g-3 mb-4">
        <input type="hidden" name="id" id="course_id">
        <div class="col-md-3">
            <input type="text" name="name" id="course_name" class="form-control" placeholder="Course Name" required>
        </div>
        <div class="col-md-2">
            <input type="number" name="credits" id="course_credits" class="form-control" placeholder="Credits" required>
        </div>
        <div class="col-md-3">
            <select name="semester_id" id="course_sem" class="form-select" required>
                <option value="">Select Semester</option>
                <?php foreach ($semesters as $s): ?>
                <option value="<?php echo $s['id']; ?>"><?php echo h($s['label']); ?> <?php echo h($s['academic_year']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
    
    <table class="table table-bordered">
        <thead><tr><th>Name</th><th>Credits</th><th>Semester</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($courses as $c): ?>
        <tr>
            <td><?php echo h($c['name']); ?></td>
            <td><?php echo $c['credits']; ?></td>
            <td><?php echo h($c['sem_label']); ?> <?php echo h($c['academic_year']); ?></td>
            <td>
                <button onclick="editCourse(<?php echo $c['id']; ?>, '<?php echo h($c['name']); ?>', <?php echo $c['credits']; ?>, <?php echo $c['semester_id']; ?>)" class="btn btn-sm btn-info">Edit</button>
                <a href="?page=admin.courses&delete=<?php echo $c['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script>
function editCourse(id, name, credits, semId) {
    document.getElementById('course_id').value = id;
    document.getElementById('course_name').value = name;
    document.getElementById('course_credits').value = credits;
    document.getElementById('course_sem').value = semId;
}
</script>
</body>
</html>