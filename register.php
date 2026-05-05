<?php
require_once 'config.php';

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Email ko lowercase kar do
    $email = strtolower($email);
    
    // Validations
    if(empty($username) || empty($email) || empty($password)) {
        $error = "All fields are required!";
    } elseif($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check email for invalid characters
        if(!preg_match('/^[a-z0-9@._-]+$/', $email)) {
            $error = "Email can only contain: letters a-z, numbers 0-9, and characters: @ . _ -";
        }
        // Check password requirements
        elseif(strlen($password) < 8) {
            $error = "Password must be at least 8 characters";
        }
        elseif(!preg_match('/[A-Z]/', $password)) {
            $error = "Password must contain at least 1 UPPERCASE letter (A-Z)";
        }
        elseif(!preg_match('/[0-9]/', $password)) {
            $error = "Password must contain at least 1 NUMBER (0-9)";
        }
        // ✅ SIMPLE SPECIAL CHARACTERS: ! @ # $ % ^ & *
        elseif(!preg_match('/[!@#$%^&*]/', $password)) {
            $error = "Password must contain at least 1 SPECIAL character (! @ # $ % ^ & *)";
        } else {
            // Check if email already exists
            $check_sql = "SELECT * FROM users WHERE email='$email'";
            $check_result = mysqli_query($conn, $check_sql);
            
            if(mysqli_num_rows($check_result) > 0) {
                $error = "Email already registered!";
            } else {
                // Hash password and insert new user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (username, email, password) 
                        VALUES ('$username', '$email', '$hashed_password')";
                
                if(mysqli_query($conn, $sql)) {
                    $success = "Registration successful! <a href='login.php' style='color:#815058; font-weight:bold;'>Login here</a>";
                    $_POST = array();
                } else {
                    $error = "Error: " . mysqli_error($conn);
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Smart To-Do List</title>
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
            padding: 20px;
        }

        .register-container {
            display: flex;
            width: 1000px;
            min-height: 550px;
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
            margin-bottom: 20px;
        }

        .features-list {
            list-style: none;
            margin-top: 20px;
        }

        .features-list li {
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .features-list li::before {
            content: "✓";
            color: #00e5ff;
            font-weight: bold;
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
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #672d2d;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .form-group input {
            width: 100%;
            padding: 14px 45px 14px 15px;
            border: 2px solid #f1b2bf;
            border-radius: 10px;
            font-size: 1rem;
            font-family: "Fira Sans Condensed", sans-serif;
            transition: all 0.3s;
            height: 50px;
            background-color: white;
        }

        .form-group input:focus {
            outline: none;
            border-color: #815058;
            box-shadow: 0 0 0 3px rgba(129, 80, 88, 0.1);
        }

        .form-group input.email-invalid,
        .form-group input.password-invalid {
            border-color: #dc3545;
            background-color: #fff8f8;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 52%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #815058;
            font-size: 1.3rem;
            user-select: none;
            z-index: 10;
            background: none;
            border: none;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s;
            padding: 0;
        }

        .password-toggle:hover {
            color: #470212;
            background-color: rgba(129, 80, 88, 0.1);
        }

        .register-btn {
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
            transition: all 0.3s;
            height: 52px;
        }

        .register-btn:hover {
            transform: translateY(-3px);
            background: linear-gradient(to right, #6c4550, #815058);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .error-message {
            background-color: #ffe6e6;
            color: #d9534f;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: left;
            border-left: 4px solid #d9534f;
            font-size: 0.95rem;
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            border-left: 4px solid #c3e6cb;
            font-size: 0.95rem;
        }

        .success-message a {
            color: #815058;
            font-weight: bold;
            text-decoration: none;
        }

        .success-message a:hover {
            text-decoration: underline;
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #672d2d;
            font-size: 0.95rem;
        }

        .login-link a {
            color: #815058;
            text-decoration: none;
            font-weight: bold;
            margin-left: 5px;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .back-home {
            text-align: center;
            margin-top: 20px;
        }

        .back-home a {
            color: #815058;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .back-home a:hover {
            color: #470212;
        }

        .field-warning {
            font-size: 0.8rem;
            color: #dc3545;
            margin-top: 4px;
            font-style: italic;
            display: none;
        }

        .field-warning.show {
            display: block;
        }

        @media (max-width: 768px) {
            .register-container {
                flex-direction: column;
                width: 95%;
                height: auto;
                margin: 10px;
            }
            
            .left-section, .right-section {
                padding: 30px 25px;
            }
            
            .left-section h1 {
                font-size: 2.2rem;
            }
            
            .right-section h2 {
                font-size: 1.8rem;
            }
            
            .form-group input {
                padding: 12px 40px 12px 12px;
                height: 46px;
            }
            
            .password-toggle {
                right: 10px;
                font-size: 1.2rem;
                width: 28px;
                height: 28px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .register-container {
                width: 100%;
                border-radius: 15px;
            }
            
            .left-section, .right-section {
                padding: 25px 20px;
            }
            
            .left-section h1 {
                font-size: 1.8rem;
            }
            
            .logo {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <!-- Left Section -->
        <div class="left-section">
            <div class="logo">
                <span class="one">Smart</span> -
                <span class="two">to</span> -
                <span class="three">do list</span>
            </div>
            <h1>Join Us Today!</h1>
            <p>Create your account and unlock all the amazing features of our Smart To-Do List.</p>
            
            <ul class="features-list">
                <li>Save tasks permanently</li>
                <li>Set reminders and deadlines</li>
                <li>Voice-controlled task addition</li>
                <li>Access from any device</li>
                <li>Track your productivity</li>
                <li>100% Free forever</li>
            </ul>
        </div>

        <!-- Right Section -->
        <div class="right-section">
            <h2>Create Your Account</h2>
            
            <?php if($error): ?>
                <div class="error-message">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="success-message">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" id="registerForm">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" 
                           placeholder="Choose a username" 
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" 
                           placeholder="Enter your email" 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars(strtolower($_POST['email'])) : ''; ?>"
                           required>
                    <div class="field-warning" id="emailWarning">❌ Only a-z, 0-9, @ . _ - allowed</div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" 
                           placeholder="Create a password" 
                           required>
                    <span class="password-toggle" id="togglePassword">
                        👁️
                    </span>
                    <!-- ✅ Simple special characters warning -->
                    <div class="field-warning" id="passwordWarning">❌ Password must be: 8+ chars, A-Z, 0-9, and special char (! @ # $ % ^ & *)</div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" 
                           placeholder="Re-enter your password" 
                           required>
                    <span class="password-toggle" id="toggleConfirmPassword">
                        👁️
                    </span>
                    <div class="field-warning" id="confirmWarning">❌ Passwords do not match</div>
                </div>

                <button type="submit" class="register-btn">Create Account</button>
            </form>

            <div class="login-link">
                Already have an account? <a href="login.php">Login here</a>
            </div>

            <div class="back-home">
                <a href="index.html">← Back to Home</a>
            </div>
        </div>
    </div>

    <script>
        // Password show/hide toggle
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.textContent = type === 'password' ? '👁️' : '👁️‍🗨️';
        });
        
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const confirmPasswordInput = document.getElementById('confirm_password');
        
        toggleConfirmPassword.addEventListener('click', function() {
            const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPasswordInput.setAttribute('type', type);
            this.textContent = type === 'password' ? '👁️' : '👁️‍🗨️';
        });

        // Email validation
        const emailInput = document.getElementById('email');
        const emailWarning = document.getElementById('emailWarning');
        
        emailInput.addEventListener('input', function() {
            this.value = this.value.toLowerCase();
            const validEmail = /^[a-z0-9@._-]*$/.test(this.value);
            
            if (this.value.length > 0 && !validEmail) {
                emailInput.classList.add('email-invalid');
                emailWarning.classList.add('show');
            } else {
                emailInput.classList.remove('email-invalid');
                emailWarning.classList.remove('show');
            }
        });

        // Password validation with simple special characters
        const passwordWarning = document.getElementById('passwordWarning');
        const confirmWarning = document.getElementById('confirmWarning');
        
        function validatePassword() {
            const password = passwordInput.value;
            
            // Check requirements (simple special chars: ! @ # $ % ^ & *)
            const hasMinLength = password.length >= 8;
            const hasUppercase = /[A-Z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            const hasSpecial = /[!@#$%^&*]/.test(password);  // ✅ Simple special chars only
            
            // Show warning if any requirement missing
            if (password.length > 0) {
                if (!hasMinLength || !hasUppercase || !hasNumber || !hasSpecial) {
                    passwordInput.classList.add('password-invalid');
                    passwordWarning.classList.add('show');
                } else {
                    passwordInput.classList.remove('password-invalid');
                    passwordWarning.classList.remove('show');
                }
            } else {
                passwordInput.classList.remove('password-invalid');
                passwordWarning.classList.remove('show');
            }
            
            // Check confirm password match
            if (confirmPasswordInput.value.length > 0) {
                if (password === confirmPasswordInput.value) {
                    confirmPasswordInput.style.borderColor = '#28a745';
                    confirmPasswordInput.classList.remove('password-invalid');
                    confirmWarning.classList.remove('show');
                } else {
                    confirmPasswordInput.style.borderColor = '#dc3545';
                    confirmPasswordInput.classList.add('password-invalid');
                    confirmWarning.classList.add('show');
                }
            } else {
                confirmPasswordInput.style.borderColor = '#f1b2bf';
                confirmPasswordInput.classList.remove('password-invalid');
                confirmWarning.classList.remove('show');
            }
        }
        
        passwordInput.addEventListener('input', validatePassword);
        confirmPasswordInput.addEventListener('input', validatePassword);
    </script>
</body>
</html>