<?php
      session_start();

      // เช็คว่าถ้าไม่มี Session username (ยังไม่ล็อกอิน) ให้เด้งกลับไปหน้า login
      if(!isset($_SESSION["username"])){
            header("location: login.php");
            exit;
      }
?>
<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Dashboard</title>
      <style>
            body { font-family: sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
            .card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); text-align: center; }
            h1 { color: #333; }
            .logout-btn { display: inline-block; margin-top: 20px; text-decoration: none; background-color: #ff4c4c; color: white; padding: 10px 20px; border-radius: 5px; }
            .logout-btn:hover { background-color: #e60000; }
      </style>
</head>
<body>
      <div class="card">
            <h1>สวัสดีคุณ <?= htmlspecialchars($_SESSION["username"]) ?> 👋</h1>
            <p>ยินดีต้อนรับเข้าสู่ระบบ</p>
            <a href="logout.php" class="logout-btn">Logout</a>
      </div>
</body>
</html>