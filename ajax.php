<?php
session_start();
include 'db.php';

// Check user role for Role-Based Access Control (RBAC) 
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'student';
$q = isset($_GET['q']) ? "%" . $_GET['q'] . "%" : "%";


$sql = "SELECT s.id, s.student_name, s.student_id, s.image_path, c.course_name 
        FROM students s 
        JOIN courses c ON s.course_id = c.course_id 
        WHERE s.student_name LIKE ? 
        ORDER BY s.student_name ASC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $q);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);


echo '<table class="table table-bordered bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Student ID</th>
                <th>Course</th>'; 


if ($role == 'admin') {
    echo '<th>Actions</th>';
}

echo '      </tr>
        </thead>
        <tbody>';

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td><img src='".htmlspecialchars($row['image_path'])."' width='50' class='rounded'></td>
                <td>".htmlspecialchars($row['student_name'])."</td>
                <td>".htmlspecialchars($row['student_id'])."</td>
                <td>".htmlspecialchars($row['course_name'])."</td>"; 

        if ($role == 'admin') {
            echo "<td>
                    <a href='edit_student.php?id=".$row['id']."' class='btn btn-sm btn-warning'>Edit</a>
                    <a href='delete_stud.php?id=".$row['id']."' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                  </td>";
        }
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5' class='text-center text-muted'>No matching students found.</td></tr>";
}

echo '</tbody></table>';
?>