<?php
include 'database.php';  // includes your database connection

// Departments with IDs
$departments = [
    1 => 'Computer Science & Engineering',
    2 => 'Electrical & Electronic Engineering',
    3 => 'Civil Engineering',
    4 => 'Business Administration',
    5 => 'Pharmacy',
    6 => 'Law',
    7 => 'English',
    8 => 'Islamic Studies',
    9 => 'General Education'
];

// Teachers with their department IDs (example subset)
$teachers = [
    1 => ['Dr. Mohammed Mahmudur Rahman', 'Md. Jahangir Alam', 'Mr. Jamir Ahmed', 'Ms. Tanjia Chowdhury', 'Ms. Jeenat Sultana', 'Mr. Priyam Chowdhury', 'Ms. Nabila', 'Tahsin Azad Tias'],
    2 => ['Farhana Hossain', 'Prof. Ashutosh Nath', 'Kazi Samira Shamsi Huq', 'Mohammad Iftekher Uddin', 'Muhammad Liakat Ali', 'Tajrin Jahan Rumky', 'Mosran Kabir', 'Professor Dr. Sunil Dhar', 'Professor Dr. Md. Mahbubul Alam', 'Prof. Dr. Tofael Ahmed', 'Sarwar Uddin Chy', 'Md. Saiful Islam'],
    3 => ['Engr. Md. Abul Hasan, MIEB', 'Dr. Tasnima Zannat', 'Sayma Akter', 'Fatema Tuj Jahara', 'Md. Ayanul Huq Chowdhury', 'Salma Sarmin', 'Fahmida Rafiq', 'Sajid Hasan', 'Fahmida Khanam Ovi', 'Arka Prava Das', 'S.M. Masudur Rahman', 'Md. Arafat Ahmed', 'Maisha Tahrin', 'Umma Salma'],
    4 => ['Prof. Dr. Israt Jahan', 'Prof. Dr. Engr. Md. Muzammel Hoque', 'Rehnuma Sultana Khan', 'Mohammad Sirajul Islam, Ph.D.', 'Ali Ekramul Haque', 'C.M. Atiqur Rhaman', 'A.B.M. Rasehedul Hasan', 'Asma Jarin', 'Maquesurat Ferdous', 'Shimul Das', 'Tasnim Islam', 'Md. Shajjad Hossain', 'Md. Hasan', 'MD. Shahnewas Jiko'],
    5 => ['Ms. Zilly Homa', 'Ms. Momena Akter', 'Md. Mustafiz Chowdhury', 'MOHAMMED ABU TAYAB', 'Umme Tahmida', 'Mifta Ahmed Jyoti', 'Suhana Manzur Chowdhury', 'Tahia Mamtaj'],
    6 => ['Professor Md. Mohiuddin Khaled', 'Suraya Momtaz', 'Md. Murtaja Islam Johanjeb Tareq', 'Md. Easin', 'Rowshan Jahan Farhana', 'Khadijatul Kubra', 'Tarin Hasan', 'Md. Jahedul Islam'],
    7 => ['Mr. Arman Hossain', 'Mohammad Taher Hossain Salim', 'Ms. Saimuna Tarin', 'Ms. Shimul Bhattacharjee', 'Ms. Tanjila Ilyas', 'Ms. Sirawatul Ikbal', 'Mr. Shahadat Hossain Chowdhury (Rasel)', 'Mr. Ferdin Easin', 'Kishan Saha', 'Mr. Montasir Sajid'],
    8 => ['Dr. Mohammad Nurunnabi', 'Sayed Mohammad Jalal Uddin Al Azhari', 'Rezaul Mustofa Reza', 'Md. Mohiuddin'],
    9 => ['Prof. Sarwar Jahan', 'Mohammed Jamir Uddin', 'Dr. Bijoy Sonker Barua', 'Sk Md Habib Ullah', 'Sadia Salma', 'Mohammad Anisur Rahman', 'Mohammad Faisal', 'Mosammed Amina Khanam']
];

try {
    // Insert departments with specified IDs
    foreach ($departments as $id => $name) {
        $stmt = $pdo->prepare("INSERT INTO departments (id, name) VALUES (?, ?) ON DUPLICATE KEY UPDATE name = VALUES(name)");
        $stmt->execute([$id, $name]);
    }

    // Insert teachers with department_id
    // Skips teachers that are already there, so the script is safe to run again
    $stmt = $pdo->prepare("INSERT INTO teachers (name, department_id)
        SELECT ?, ? FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM teachers WHERE name = ? AND department_id = ?)");
    foreach ($teachers as $deptId => $teacherNames) {
        foreach ($teacherNames as $teacher) {
            $stmt->execute([$teacher, $deptId, $teacher, $deptId]);
        }
    }

    echo "Departments and teachers inserted successfully!";
} catch (PDOException $e) {
    die("Insert failed: " . $e->getMessage());
}
