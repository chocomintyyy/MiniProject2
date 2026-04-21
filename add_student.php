<?php
session_start();
include 'db.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit("Access Denied");
}

if (isset($_POST['submit'])) {
    $name = htmlspecialchars($_POST['name']);
    $sid = htmlspecialchars($_POST['sid']);
    $course_id = $_POST['course_id']; 
    
    $folder = "uploads/";
    // Ensure the folder exists
    if (!is_dir($folder)) mkdir($folder);
    
    $img_name = time() . "_" . $_FILES['img']['name'];
    $path = $folder . $img_name;

    if (move_uploaded_file($_FILES['img']['tmp_name'], $path)) {
       
        $stmt = mysqli_prepare($conn, "INSERT INTO students (student_name, student_id, course_id, image_path) VALUES (?, ?, ?, ?)");
        
        // "ssis" = string, string, integer, string
        mysqli_stmt_bind_param($stmt, "ssis", $name, $sid, $course_id, $path);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Database Error: " . mysqli_error($conn);
        }
    } else {
        $error = "Failed to upload image.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Add Student</title>
</head>
<body class="container mt-5" style="background-color: #e6e6fa;">

<div class="card shadow p-4">
    <h2 class="mb-4">Add New Student</h2>
    
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Student Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Student ID</label>
            <input type="text" name="sid" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Select Course</label>
            <select name="course_id" class="form-select" required>
                <option value="">-- Choose Course --</option>
                <?php
                $c_query = "SELECT * FROM courses ORDER BY course_name ASC";
                $c_result = mysqli_query($conn, $c_query);
                while($course = mysqli_fetch_assoc($c_result)) {
                    echo "<option value='".$course['course_id']."'>".$course['course_name']."</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Profile Picture</label>
            <input type="file" name="img" class="form-control" required>
        </div>

        <div class="d-flex gap-2">
            <button name="submit" class="btn btn-primary">Save Student</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
</body>
</html>