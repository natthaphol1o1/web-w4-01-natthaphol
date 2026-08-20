<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Login System</title>
      <style>
            body { font-family: sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
            .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; text-align: center; }
            input[type="text"], input[type="password"] { width: 90%; padding: 10px; margin: 10px 0 20px 0; border: 1px solid #ccc; border-radius: 5px; }
            button { background-color: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
            button:hover { background-color: #45a049; }
      </style>
</head>
<body>
      <div class="card">
            <h2>Welcome Back</h2>
            <form action="check_login.php" method="post">
                  <label for="username">Username</label>
                  <input type="text" name="username" required>
                  
                  <label for="password">Password</label>
                  <input type="password" name="password" required> <!-- เปลี่ยนเป็น type="password" จะได้มองไม่เห็นรหัส -->

                  <button type="submit">Login</button>
            </form>
      </div>
</body>
</html>