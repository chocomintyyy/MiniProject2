<?php
session_start();
include 'db.php';

    if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

   // Find this section in your login.php
    if ($username == "admin" && $password == "1234") {
         $_SESSION['user_id'] = $username;
        $_SESSION['role'] = "admin"; 
        header("Location: index.php");
        exit();
    }else if ($username == "student" && $password == "student123" ){
         $_SESSION['user_id'] = $username;
         $_SESSION['role'] = "student"; 
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Login</title>
</head>
<body class=" d-flex align-items-center" style="background-color:#e6e6fa; height: 100vh;">
    <div class="container bg-white p-5 rounded shadow" style="max-width: 400px;">
        <h2 class="text-center">Login</h2>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</body>
</html>