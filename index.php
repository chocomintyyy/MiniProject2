<?php 
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'db.php';


$stats_sql = "SELECT c.course_name, COUNT(s.id) AS total 
              FROM students s 
              JOIN courses c ON s.course_id = c.course_id 
              GROUP BY c.course_name";
$stats_result = mysqli_query($conn, $stats_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #e6e6fa;"> <nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Student Portal</span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2>Dashboard Summary</h2>
            <hr>
        </div>
        
        <?php while($stats = mysqli_fetch_assoc($stats_result)): ?>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted"><?php echo htmlspecialchars($stats['course_name']); ?></h6>
                    <h3 class="fw-bold"><?php echo $stats['total']; ?></h3>
                    <small>Students Enrolled</small>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>Student Records</h4>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="add_student.php" class="btn btn-success">Add New Student</a>
                <?php endif; ?>
            </div>

            <div class="input-group mb-4">
                <span class="input-group-text bg-white">🔍</span>
                <input type="text" id="searchInput" class="form-control" placeholder="Search students by name..." onkeyup="searchStudent()">
            </div>
            
            <div id="searchResults">
                </div>
        </div>
    </div>
</div>

<script>
function searchStudent() {
    let query = document.getElementById('searchInput').value;

    fetch('ajax.php?q=' + query)
        .then(response => response.text())
        .then(data => {
            document.getElementById('searchResults').innerHTML = data;
        });
}
// Load all students on startup
window.onload = searchStudent;
</script>
</body>
</html>