<?php
// Update commit untuk testing
session_start();

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit;
}

// Cek submit
$error = "";
if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Login statis
    if ($user === "admin" && $pass === "1234") {
        $_SESSION['username'] = $user;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<body>
    <h2>Login</h2>

    <?php if ($error != "") echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        Username : <input type="text" name="username"><br><br>
        Password : <input type="password" name="password"><br><br>
        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>