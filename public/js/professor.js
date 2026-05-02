$(document).ready(function() {
    
    // Step 1: Semester selected -> load courses
    $('#semesterSelect').change(function() {
        var semId = $(this).val();
        
        if (!semId) {
            $('#courseSelect').html('<option value="">-- Select Course --</option>').prop('disabled', true);
            $('#gradeTable').hide();
            $('#saveBtn').hide();
            return;
        }
        
        $.ajax({
            url: 'api/grades.php',
            type: 'GET',
            data: {action: 'courses', semester_id: semId},
            dataType: 'json',
            success: function(data) {
                var opts = '<option value="">-- Select Course --</option>';
                if (data && data.length > 0) {
                    $.each(data, function(i, c) {
                        opts += '<option value="' + c.id + '">' + c.name + '</option>';
                    });
                }
                $('#courseSelect').html(opts).prop('disabled', false);
                $('#gradeTable').hide();
                $('#saveBtn').hide();
            },
            error: function(xhr, status, error) {
                console.log('Error loading courses:', error);
                $('#feedback').html('<div class="alert alert-danger">Error loading courses</div>');
            }
        });
    });
    
    // Step 2: Course selected -> load students
    $('#courseSelect').change(function() {
        var semId = $('#semesterSelect').val();
        var courseId = $(this).val();
        
        if (!courseId) {
            $('#gradeTable').hide();
            $('#saveBtn').hide();
            return;
        }
        
        $.ajax({
            url: 'api/grades.php',
            type: 'GET',
            data: {action: 'students', semester_id: semId, course_id: courseId},
            dataType: 'json',
            success: function(students) {
                if (students.error) {
                    $('#feedback').html('<div class="alert alert-danger">' + students.error + '</div>');
                    return;
                }
                
                var html = '<tbody>';
                if (students && students.length > 0) {
                    $.each(students, function(i, s) {
                        var gradeVal = (s.grade !== null && s.grade !== undefined) ? s.grade : '';
                        html += '<tr>' +
                            '<td>' + s.name + '</td>' +
                            '<td>' + s.id + '</td>' +
                            '<td><select name="grade_' + s.id + '" data-student="' + s.id + '" class="form-control grade-input">' +
                            buildOptions(gradeVal) + 
                            '</select></td>' +
                            '</tr>';
                    });
                } else {
                    html += '<tr><td colspan="3" class="text-center">No students enrolled in this course</td></tr>';
                }
                html += '</tbody>';
                
                $('#gradeTable').find('tbody').replaceWith(html);
                $('#gradeTable').show();
                $('#saveBtn').show();
            },
            error: function(xhr, status, error) {
                console.log('Error loading students:', error);
                $('#feedback').html('<div class="alert alert-danger">Error loading students</div>');
            }
        });
    });
    
    // Step 3: Save grades
    $('#saveBtn').click(function() {
        var semId = $('#semesterSelect').val();
        var courseId = $('#courseSelect').val();
        var grades = [];
        
        $('.grade-input').each(function() {
            grades.push({
                student_id: $(this).data('student'), 
                grade: $(this).val()
            });
        });
        
        $.ajax({
            url: 'api/grades.php',
            type: 'POST',
            data: {
                action: 'save', 
                semester_id: semId, 
                course_id: courseId, 
                grades: grades
            },
            dataType: 'json',
            success: function(res) {
                var cls = res.success ? 'alert-success' : 'alert-danger';
                var msg = res.success ? res.saved + ' grade(s) saved successfully.' : (res.error || 'Error saving grades');
                $('#feedback').html('<div class="alert ' + cls + '">' + msg + '</div>');
            },
            error: function(xhr, status, error) {
                console.log('Error saving grades:', error);
                $('#feedback').html('<div class="alert alert-danger">Error saving grades</div>');
            }
        });
    });
    
    function buildOptions(selected) {
        var opts = [
            ['', '--Grade--'],
            ['4.0', 'A (4.0)'],
            ['3.0', 'B (3.0)'],
            ['2.0', 'C (2.0)'],
            ['1.0', 'D (1.0)'],
            ['0.0', 'F (0.0)']
        ];
        
        var html = '';
        for (var i = 0; i < opts.length; i++) {
            var val = opts[i][0];
            var label = opts[i][1];
            var isSelected = (val === selected || val == selected) ? ' selected' : '';
            html += '<option value="' + val + '"' + isSelected + '>' + label + '</option>';
        }
        return html;
    }
    
});