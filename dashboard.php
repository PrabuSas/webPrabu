<?php
include 'connect.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Ambil total user
$total_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$total_data = mysqli_fetch_assoc($total_res);

// Ambil semua data user
$users_res = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <meta http-equiv="refresh" content="10"> <!-- Auto refresh setiap 10 detik biar "realtime" -->
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f4f7f6; }
        .navbar { background: #333; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; }
        .logout-btn { background: #ff4757; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 14px; }
        .container { padding: 30px; }
        .stats-card { background: white; padding: 20px; border-radius: 10px; display: inline-block; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; border-left: 5px solid #0084ff; }
        .stats-card h3 { margin: 0; color: #666; font-size: 14px; }
        .stats-card p { margin: 5px 0 0; font-size: 24px; font-weight: bold; color: #333; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #0084ff; color: white; }
        tr:hover { background: #f9f9f9; }
        .welcome { font-size: 18px; }
    </style>
</head>
<body>

<div class="navbar">
    <a href="logout.php" class="logout-btn">Logout</a>
    <div class="welcome">Halo, <b><?php echo $_SESSION['user']; ?></b>!</div>
</div>

<div class="container">
    <div class="stats-card">
        <h3>Total User Terdaftar</h3>
        <p><?php echo $total_data['total']; ?> Orang</p>
    </div>

    <h2>Daftar Pengguna (Realtime)</h2>
    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Password (Hashed)</th>
                <th>Alamat</th>
                <th>Waktu Daftar</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($users_res)): ?>
            <tr>
                <td><?php echo $row['username']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><small style="color: #999;"><?php echo substr($row['password'], 0, 20); ?>...</small></td>
                <td><?php echo $row['alamat']; ?></td>
                <td><?php echo $row['created_at']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>