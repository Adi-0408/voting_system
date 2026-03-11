<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Online Voting System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 100vh; display: flex; justify-content: center; align-items: center; }
        .login-card { background: rgba(255, 255, 255, 0.95); padding: 40px; width: 100%; max-width: 400px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); text-align: center; }
        h1 { color: #333; margin-bottom: 30px; font-size: 28px; font-weight: 600; }
        .input-group { margin-bottom: 20px; text-align: left; }
        label { display: block; margin-bottom: 8px; color: #555; font-size: 14px; font-weight: 500; }
        input { width: 100%; padding: 12px 15px; border: 2px solid #eee; border-radius: 10px; font-size: 15px; outline: none; transition: 0.3s; }
        input:focus { border-color: #764ba2; box-shadow: 0 0 8px rgba(118, 75, 162, 0.2); }
        button { width: 100%; padding: 12px; background: linear-gradient(to right, #667eea, #764ba2); border: none; color: white; font-size: 16px; font-weight: 600; border-radius: 50px; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        button:hover { transform: scale(1.03); }
        .register-link { margin-top: 20px; font-size: 14px; color: #666; }
        .register-link a { color: #764ba2; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>Welcome Back</h1>
        <form action="login_logic.php" method="POST">
            <div class="input-group">
                <label>PRN Number</label>
                <input type="number" name="prn" placeholder="Enter PRN" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required>
            </div>
            <button type="submit">Login</button>
            <div class="register-link">New User? <a href="register.php">Register Here</a></div>
        </form>
    </div>
</body>
</html>