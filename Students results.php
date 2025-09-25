<?php
require_once "config.php";

if ($_POST) {
    $student_id = $_POST['student_id'];
    
    $database = new Database();
    $db = $database->getConnection();
    
    $stmt = $db->prepare("SELECT s.*, sch.name as school_name FROM students s JOIN schools sch ON s.school_id = sch.id WHERE s.student_id = ?");
    $stmt->execute([$student_id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$student) {
        die("Student not found with ID: $student_id");
    }
    
    $stmt = $db->prepare("SELECT * FROM results WHERE student_id = ? ORDER BY term, subject");
    $stmt->execute([$student['id']]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Results - <?php echo $student['name']; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .coat-of-arms { width: 80px; height: 80px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #009739; color: white; }
        .badge { padding: 3px 8px; border-radius: 12px; font-size: 12px; color: white; }
        .badge-pass { background-color: #4caf50; }
        .badge-credit { background-color: #2196f3; }
        .badge-merit { background-color: #3f51b5; }
        .badge-distinction { background-color: #ff4081; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Ministry of Education</h1>
        <h2>Republic of Zambia</h2>
        <h3>Student Results Transcript</h3>
    </div>
    
    <div class="student-info">
        <p><strong>Student:</strong> <?php echo $student['name']; ?></p>
        <p><strong>Student ID:</strong> <?php echo $student['student_id']; ?></p>
        <p><strong>School:</strong> <?php echo $student['school_name']; ?></p>
        <p><strong>Class:</strong> <?php echo $student['grade']; ?></p>
        <p><strong>Date Generated:</strong> <?php echo date('Y-m-d'); ?></p>
    </div>
    
    <?php
    if (empty($results)) {
        echo "<p>No results found for this student.</p>";
    } else {
        // Group results by term
        $results_by_term = [];
        foreach ($results as $result) {
            $results_by_term[$result['term']][] = $result;
        }
        
        foreach ($results_by_term as $term => $term_results) {
            echo "<h3>{$term} Results</h3>";
            echo "<table>
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Score</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>";
            
            $total_score = 0;
            foreach ($term_results as $result) {
                $grade = getGrade($result['score']);
                $total_score += $result['score'];
                
                echo "<tr>
                        <td>{$result['subject']}</td>
                        <td>{$result['score']}</td>
                        <td>{$grade['grade']} <span class='badge badge-{$grade['badge']}'>{$grade['grade']}</span></td>
                    </tr>";
            }
            
            $average = $total_score / count($term_results);
            $overall_grade = getGrade($average);
            
            echo "</tbody></table>";
            echo "<p><strong>Term Average:</strong> " . round($average, 2) . "% - <strong>Overall Grade:</strong> {$overall_grade['grade']}</p>";
        }
    }
    ?>
    
    <div style="margin-top: 40px; text-align: center;">
        <p>This is an official transcript from the Ministry of Education</p>
        <button onclick="window.print()" class="btn-success"><i class="fas fa-print"></i> Print Results</button>
    </div>
</body>
</html>
<?php
}

function getGrade($score) {
    if ($score >= 70) return ['grade' => 'Distinction', 'badge' => 'distinction'];
    if ($score >= 61) return ['grade' => 'Merit', 'badge' => 'merit'];
    if ($score >= 51) return ['grade' => 'Credit', 'badge' => 'credit'];
    if ($score >= 40) return ['grade' => 'Pass', 'badge' => 'pass'];
    return ['grade' => 'Fail', 'badge' => ''];
}
?>
