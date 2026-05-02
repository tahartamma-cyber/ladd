function loadCurrent() {
    $.get('api/gpa.php', {action: 'current'}, function(data) {
        if (data.error) {
            $('#content').html('<div class="alert alert-warning">' + data.error + '</div>');
            return;
        }
        
        var html = '<h4>' + data.semester.label + ' ' + data.semester.academic_year + '</h4>';
        html += '<table class="table table-bordered"><thead><tr><th>Course</th><th>Credits</th><th>Grade</th><th>Points</th></tr></thead><tbody>';
        
        var totalCredits = 0, totalPoints = 0;
        $.each(data.courses, function(i, c) {
            var grade = c.grade !== null ? c.grade : 'Pending';
            html += '<tr><td>' + c.name + '</td><td>' + c.credits + '</td><td>' + grade + '</td><td>' + (c.grade_points || 0) + '</td></tr>';
            totalCredits += c.credits;
            totalPoints += c.grade_points || 0;
        });
        
        var gpaClass = 'alert-secondary';
        if (data.gpa >= 3.7) gpaClass = 'alert-success';
        else if (data.gpa >= 3.0) gpaClass = 'alert-info';
        else if (data.gpa >= 2.0) gpaClass = 'alert-warning';
        else if (data.gpa !== null) gpaClass = 'alert-danger';
        
        html += '</tbody></table>';
        html += '<div class="alert ' + gpaClass + '"><strong>GPA: ' + (data.gpa || 'N/A') + '</strong></div>';
        $('#content').html(html);
    }, 'json');
}

function loadHistory() {
    $.get('api/gpa.php', {action: 'history'}, function(semesters) {
        var labels = [], gpas = [];
        var html = '';
        
        $.each(semesters, function(i, s) {
            labels.push(s.label + ' ' + s.academic_year);
            gpas.push(s.gpa || 0);
            
            html += '<h4>' + s.label + ' ' + s.academic_year + ' (GPA: ' + (s.gpa || 'N/A') + ')</h4>';
            html += '<table class="table table-sm table-bordered mb-4"><thead><tr><th>Course</th><th>Grade</th></tr></thead><tbody>';
            $.each(s.courses, function(j, c) {
                html += '<tr><td>' + c.name + '</td><td>' + (c.grade !== null ? c.grade : 'Pending') + '</td></tr>';
            });
            html += '</tbody></table>';
        });
        
        $('#historyContent').html(html);
        
        new Chart(document.getElementById('gpaChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'GPA',
                    data: gpas,
                    borderColor: 'rgb(75, 192, 192)',
                    tension: 0.1
                }]
            },
            options: { scales: { y: { beginAtZero: true, max: 4 } } }
        });
    }, 'json');
}