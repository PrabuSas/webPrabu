<?php
include 'connect.php';
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, email, password, alamat) VALUES ('$username', '$email', '$password', '$alamat')";
    if (mysqli_query($conn, $query)) {
        header("Location: login.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 350px; }
        h2 { text-align: center; color: #1c1e21; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #0084ff; border: none; color: white; border-radius: 6px; cursor: pointer; font-weight: bold; }
        button:hover { background: #0073e6; }
        a { display: block; text-align: center; margin-top: 10px; font-size: 0.9rem; color: #0084ff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Daftar Akun</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <textarea name="alamat" placeholder="Alamat"></textarea>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register">Register</button>
            <a href="login.php">Sudah punya akun? Login</a>
        </form>
    </div>
</body>
</html>