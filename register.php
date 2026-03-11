<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .register-card { background: rgba(255, 255, 255, 0.95); padding: 40px; width: 100%; max-width: 450px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); text-align: center; }
        h1 { color: #333; margin-bottom: 20px; font-size: 26px; }
        .input-group { margin-bottom: 15px; text-align: left; }
        label { display: block; margin-bottom: 5px; color: #555; font-size: 13px; font-weight: 600; }
        input { width: 100%; padding: 10px 15px; border: 2px solid #eee; border-radius: 8px; font-size: 14px; outline: none; transition: 0.3s; }
        input:focus { border-color: #764ba2; box-shadow: 0 0 5px rgba(118, 75, 162, 0.2); }
        button { width: 100%; padding: 12px; background: linear-gradient(to right, #667eea, #764ba2); border: none; color: white; font-size: 16px; font-weight: 600; border-radius: 50px; cursor: pointer; margin-top: 15px; }
        button:hover { transform: scale(1.03); }
        .login-link { margin-top: 15px; font-size: 13px; color: #666; }
        .login-link a { color: #764ba2; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="register-card">
        <h1>Create Account</h1>
        <form action="register_logic.php" method="POST">
            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>
            <div class="input-group">
                <label>PRN Number</label>
                <input type="number" name="prn" placeholder="Enter PRN Number" required>
            </div>
            <div class="input-group">
                <label>Roll Number</label>
                <input type="number" name="roll_no" placeholder="Enter Roll Number" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Create password" required>
            </div>
            <div class="input-group">
                <label>Confirm Password</label>
                <input type="password" name="cpassword" placeholder="Confirm password" required>
            </div>
            <button type="submit">Register Now</button>
            <div class="login-link">Already have an account? <a href="login.php">Login here</a></div>
        </form>
    </div>
</body>
</html>