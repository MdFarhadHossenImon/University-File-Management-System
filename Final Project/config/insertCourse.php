<?php
include 'database.php';  // Your PDO connection setup

// Courses with their department IDs (teacher_id is NULL for now)
$courses = [
    ['English', 7],
    ['English Lab (English Skill Development)', 7],
    ['Physics', 9],
    ['Physics Lab', 9],
    ['Mathematics I (Differential & Integral Calculus)', 9],
    ['Structured Programming Language', 1],
    ['Structured Programming Language Lab', 1],
    ['Electrical Engineering Fundamentals', 2],
    ['Electrical Engineering Fundamentals Lab', 2],
    ['Computer Aided Engineering Drawing', 3],
    ['Mathematics II- Differential Equations, Laplace & Fourier Transformation', 9],
    ['Chemistry', 1],
    ['Chemistry Lab', 1],
    ['Digital Logic Design', 1],
    ['Digital Logic Design Lab', 1],
    ['Discrete Mathematics', 1],
    ['Object Oriented Programming', 1],
    ['Object Oriented Programming Lab', 1],
    ['Mathematics III (Geometry, Vector and Complex Analysis)', 9],
    ['History of the emergence of independent Bangladesh', 9],
    ['Algorithm Design and Analysis', 1],
    ['Algorithm Design and Analysis Lab', 1],
    ['Electronic Devices and Circuits', 2],
    ['Electronic Devices and Circuits Lab', 2],
    ['Data Structure', 1],
    ['Data Structure Lab', 1],
    ['Bangla Language and Literature', 9],
    ['Mathematics IV – Applied Statistics', 9],
    ['Database Management System', 1],
    ['Database Management System Lab', 1],
    ['Data Communication', 1],
    ['Data Communication Lab', 1],
    ['Computer Architecture', 1],
    ['Software Development Project I', 1],
    ['Career Planning & Professional Grooming', 1],
    ['Computer Networks', 1],
    ['Computer Networks Lab', 1],
    ['Web Programming', 1],
    ['Web Programming Lab', 1],
    ['Numerical Methods', 1],
    ['Numerical Methods Lab', 1],
    ['System Analysis and Design', 1],
    ['System Analysis and Design Lab', 1],
    ['Sociology and Ethics', 9],
    ['Mobile App Development', 1],
    ['Software Engineering', 1],
    ['Software Engineering Lab', 1],
    ['Microprocessor & Embedded System', 1],
    ['Microprocessor & Embedded System Lab', 1],
    ['Accounting', 4],
    ['Theory of Computing', 1],
    ['Operating System', 1],
    ['Operating System Lab', 1],
    ['Software Development Project II', 1],
    ['Compiler Design', 1],
    ['Compiler Design Lab', 1],
    ['Digital Signal Processing', 1],
    ['Digital Signal Processing Lab', 1],
    ['Artificial Intelligence', 1],
    ['Artificial Intelligence Lab', 1],
    ['Computer Security and Forensic', 1],
    ['Computer Security and Forensic Lab', 1],
    ['Elective I', 1],
    ['Project/Thesis', 1],
    ['Machine Learning', 1],
    ['Machine Learning Lab', 1],
    ['Computer Graphics', 1],
    ['Computer Graphics Lab', 1],
    ['Elective II', 1],
    ['Elective II Lab', 1],
    ['Elective III', 1],
    ['Elective III Lab', 1],
    ['Industrial Training', 1]
];

try {
    // Skips courses that are already there, so the script is safe to run again
    $stmt = $pdo->prepare("INSERT INTO courses (name, department_id, teacher_id)
        SELECT ?, ?, NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM courses WHERE name = ? AND department_id = ?)");

    foreach ($courses as $course) {
        $stmt->execute([$course[0], $course[1], $course[0], $course[1]]);
    }

    echo "Courses inserted successfully!";
} catch (PDOException $e) {
    die("Insert failed: " . $e->getMessage());
}
?>
