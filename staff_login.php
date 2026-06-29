<?php 
include 'db.php'; 
session_start(); 

// 🚫 REDIRECT HATA DIYA: Ab agar session active bhi hoga, tab bhi direct dashboard par nahi jayega, login screen hi khulegi.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Portal | City Hospital Login</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        body { 
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; 
            margin: 0; 
            background: #f4f6f9; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh;
        }
        .login-box {
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            width: 100%;
            max-width: 400px;
            border-top: 4px solid #4f46e5; 
            text-align: center;
        }
        .hospital-logo {
            color: #1e293b; 
            font-size: 1.6rem;
            font-weight: 800;
            margin-bottom: 4px;
            letter-spacing: 0.5px;
        }
        .login-box p { 
            color: #64748b; 
            font-size: 0.85rem; 
            font-weight: 500;
            margin-bottom: 30px; 
        }
        
        .form-group { text-align: left; margin-bottom: 20px; }
        .form-group label { 
            display: block; 
            font-size: 0.8rem; 
            font-weight: 600; 
            color: #475569; 
            margin-bottom: 6px; 
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 0.9rem;
            color: #1e293b;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-group input:focus { 
            border-color: #4f46e5; 
            outline: none; 
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12); 
        }
        
        .btn-login {
            width: 100%;
            padding: 12px;
            background: #1e2538; 
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            box-shadow: 0 4px 6px -1px rgba(30, 37, 56, 0.15);
            transition: background 0.2s, transform 0.1s;
        }
        .btn-login:hover { background: #2e3954; }
        .btn-login:active { transform: scale(0.99); }
        
        .error-msg {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            border: 1px solid #fca5a5;
            text-align: left;
            font-weight: 500;
        }
        .back-link { 
            margin-top: 25px; 
            display: inline-block; 
            color: #64748b; 
            text-decoration: none; 
            font-size: 0.85rem; 
            font-weight: 500;
        }
        .back-link:hover { color: #4f46e5; }
    </style>
</head>
<body>

<div class="login-box">
    <div class="hospital-logo">CITY HOSPITAL</div>
    <p>Staff Administration Portal</p>

    <?php
    if (isset($_POST['login'])) {
        $username = $conn->real_escape_string(trim($_POST['username']));
        $password = $conn->real_escape_string(trim($_POST['password']));

        // Database authentication
        $sql = "SELECT * FROM staff WHERE username='$username' AND password='$password'";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $_SESSION['staff'] = $user['username'];

            header("Location: staff_dashboard.php");
            exit();
        } else {
            echo "<div class='error-msg'>❌ Invalid Username or Password.</div>";
        }
    }
    ?>

   <form method="POST" action="" autocomplete="off">
    <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username" required autofocus autocomplete="off">
    </div>
    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••••••" required autocomplete="new-password">
    </div>
    <button type="submit" name="login" class="btn-login">Secure Login</button>
</form>
    <a href="index.php" class="back-link">← Return to Main Website</a>
</div>

</body>
</html>