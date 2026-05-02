<!DOCTYPE html>
<html>
<head>
    <title>Grade Entry</title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Professor Panel</span>
        <a href="?page=logout" class="btn btn-outline-light">Logout (<?php echo h($_SESSION['name']); ?>)</a>
    </div>
</nav>

<div class="container mt-4">
    <h2>Enter Grades</h2>
    
    <!-- Feedback area -->
    <div id="feedback"></div>
    
    <!-- Semester & Course selection -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label">Semester</label>
            <select id="semesterSelect" class="form-select">
                <option value="">-- Select Semester --</option>
                <?php foreach ($semesters as $s): ?>
                <option value="<?php echo $s['id']; ?>">
                    <?php echo h($s['label']); ?> <?php echo h($s['academic_year']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Course</label>
            <select id="courseSelect" class="form-select" disabled>
                <option value="">-- Select Course --</option>
            </select>
        </div>
    </div>
    
    <!-- Students table -->
    <table class="table table-bordered" id="gradeTable" style="display:none;">
        <thead class="table-dark">
            <tr>
                <th>Student Name</th>
                <th>ID</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
    
    <!-- Save button -->
    <button id="saveBtn" class="btn btn-success" style="display:none;">
        <i class="bi bi-save"></i> Save Grades
    </button>
</div>

<script src="public/js/professor.js"></script>

</body>
</html>