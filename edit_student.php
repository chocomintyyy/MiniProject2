<?php
session_start();
include 'db.php';

// Check for Admin Role
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// 1. Fetch current student data
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($result);
}

// 2. Handle the Update Logic
if (isset($_POST['update'])) {
    $name = htmlspecialchars($_POST['name']);
    $sid = htmlspecialchars($_POST['sid']);
    $course_id = $_POST['course_id'];
    $student_id_db = $_POST['id'];

    
    $sql = "UPDATE students SET student_name = ?, student_id = ?, course_id = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssii", $name, $sid, $course_id, $student_id_db);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?msg=updated");
        exit();
    } else {
        $error = "Update failed: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Edit Student</title>
</head>
<body class="container mt-5" style="background-color: #e6e6fa;">

<div class="card shadow p-4">
    <h2>Edit Student Record</h2>
    <form action="" method="POST">
        <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

        <div class="mb-3">
            <label>Student Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo $student['student_name']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Student ID</label>
            <input type="text" name="sid" class="form-control" value="<?php echo $student['student_id']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Course</label>
            <select name="course_id" class="form-select" required>
                <?php
                $c_query = "SELECT * FROM courses";
                $c_result = mysqli_query($conn, $c_query);
                while($course = mysqli_fetch_assoc($c_result)) {
                    // Check if this is the student's current course
                    $selected = ($course['course_id'] == $student['course_id']) ? "selected" : "";
                    echo "<option value='".$course['course_id']."' $selected>".$course['course_name']."</option>";
                }
                ?>
            </select>
        </div>

        <button name="update" class="btn btn-warning">Update Record</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>