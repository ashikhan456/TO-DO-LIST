<?php
session_start();
require_once 'config.php';

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ✅ Email ko lowercase kar do
    $email = strtolower(mysqli_real_escape_string($conn, $_POST['email']));
    $password = $_POST['password'];
    
    // ✅ Database se user find karo (case-insensitive)
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // ✅ Password verify karo (secure)
        if(password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Account not found! Please check your email or register first.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart To-Do List</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Space+Grotesk:wght@300..700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Fira Sans Condensed", sans-serif;
            background-color: #f7d5e1;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-image: url('images/pinky.jpg');
            background-size: cover;
            background-position: center;
        }

        .login-container {
            display: flex;
            width: 900px;
            height: 500px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .left-section {
            flex: 1;
            background: linear-gradient(135deg, #470212, #815058, #6c4550);
            color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left-section h1 {
            font-size: 2.8rem;
            margin-bottom: 20px;
            color: #f7e0e0;
        }

        .left-section p {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
            font-weight: 300;
        }

        .logo {
            font-size: 2.5rem;
            margin-bottom: 30px;
        }

        .logo .one {
            color: #00e5ff;
            font-weight: bold;
        }

        .logo .two {
            color: #ffffff;
        }

        .logo .three {
            color: #ffcc70;
            font-weight: bold;
        }

        .right-section {
            flex: 1;
            background-color: rgba(255, 255, 255, 0.95);
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right-section h2 {
            color: #470212;
            margin-bottom: 30px;
            font-size: 2rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #672d2d;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid #f1b2bf;
            border-radius: 10px;
            font-size: 1rem;
            font-family: "Fira Sans Condensed", sans-serif;
            transition: border 0.3s;
            padding-right: 45px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #815058;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 52px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #815058;
            font-size: 1.2rem;
            user-select: none;
        }

        .password-toggle:hover {
            color: #470212;
        }

        .login-btn {
            background: linear-gradient(to right, #815058, #6c4550);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
            transition: transform 0.3s;
        }

        .login-btn:hover {
            transform: translateY(-3px);
            background: linear-gradient(to right, #6c4550, #815058);
        }

        .error-message {
            background-color: #ffe6e6;
            color: #d9534f;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            border-left: 4px solid #d9534f;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
            color: #672d2d;
        }

        .register-link a {
            color: #815058;
            text-decoration: none;
            font-weight: bold;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .back-home {
            text-align: center;
            margin-top: 15px;
        }

        .back-home a {
            color: #815058;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .guest-section {
            margin-top: 25px;
            text-align: center;
        }

        .or-divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
            color: #815058;
        }

        .or-divider::before,
        .or-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #f1b2bf;
        }

        .or-divider span {
            padding: 0 15px;
        }

        .guest-btn {
            display: block;
            background: transparent;
            color: #815058;
            border: 2px solid #815058;
            padding: 14px;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
            width: 100%;
        }

        .guest-btn:hover {
            background: #815058;
            color: white;
        }

        .guest-note {
            font-size: 0.9rem;
            color: #666;
            margin-top: 10px;
            font-style: italic;
        }

        .email-note {
            font-size: 0.8rem;
            color: #6c4550;
            margin-top: 4px;
            font-style: italic;
            text-align: right;
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                width: 90%;
                height: auto;
            }
            
            .left-section, .right-section {
                padding: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="left-section">
            <div class="logo">
                <span class="one">Smart</span> -
                <span class="two">to</span> -
                <span class="three">do list</span>
            </div>
            <h1>Welcome Back!</h1>
            <p>Sign in to access your personalized task dashboard, reminders, and voice-controlled task management features.</p>
        </div>

        <div class="right-section">
            <h2>Login to Your Account</h2>
            
            <?php if($error): ?>
                <div class="error-message">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" 
                           placeholder="Enter your email" 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars(strtolower($_POST['email'])) : ''; ?>"
                           required>
                    
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    <span class="password-toggle" id="togglePassword">
                        👁️
                    </span>
                </div>

                <button type="submit" class="login-btn">Login</button>
            </form>

            <div class="register-link">
                Don't have an account? <a href="register.php">Create one here</a>
            </div>

            <div class="guest-section">
                <div class="or-divider">
                    <span>OR</span>
                </div>
                <a href="dashboard.php?guest=true" class="guest-btn">
                    Continue as Guest
                </a>
                <p class="guest-note">
                    Guest users can try all features. Tasks will be saved in browser only.
                </p>
            </div>

            <div class="back-home">
                <a href="index.html">← Back to Home</a>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.textContent = type === 'password' ? '👁️' : '👁️‍🗨️';
        });
        
        // Email lowercase conversion
        const emailInput = document.getElementById('email');
        emailInput.addEventListener('input', function() {
            this.value = this.value.toLowerCase();
        });
    </script>
</body>
</html>