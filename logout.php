<?php
/**
 * logout.php
 * Smart To-Do List - User Logout Script
 * 
 * This file handles user logout by destroying the session
 * and redirecting to the login page.
 */

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to login page
    header("Location: login.php");
    exit();
}

// Get username for goodbye message
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';

// Clear all session variables
$_SESSION = array();

// If session cookie exists, delete it
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy the session
session_destroy();

// Clear any other cookies if set
setcookie('remember_me', '', time() - 3600, '/');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Smart To-Do List</title>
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

        .logout-container {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 50px;
            border-radius: 20px;
            text-align: center;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logout-icon {
            font-size: 4rem;
            color: #815058;
            margin-bottom: 20px;
            animation: bounce 1s infinite alternate;
        }

        @keyframes bounce {
            from { transform: translateY(0); }
            to { transform: translateY(-10px); }
        }

        h1 {
            color: #470212;
            margin-bottom: 15px;
            font-size: 2.2rem;
        }

        p {
            color: #672d2d;
            font-size: 1.1rem;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .username {
            color: #815058;
            font-weight: bold;
        }

        .button-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 30px;
        }

        .login-btn, .home-btn {
            display: block;
            text-decoration: none;
            padding: 15px;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: bold;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            width: 100%;
        }

        .login-btn {
            background: linear-gradient(to right, #815058, #6c4550);
            color: white;
        }

        .login-btn:hover {
            background: linear-gradient(to right, #6c4550, #815058);
            transform: translateY(-3px);
        }

        .home-btn {
            background: transparent;
            color: #815058;
            border: 2px solid #815058;
        }

        .home-btn:hover {
            background: #815058;
            color: white;
            transform: translateY(-3px);
        }

        .auto-redirect {
            color: #666;
            font-size: 0.9rem;
            margin-top: 20px;
            font-style: italic;
        }

        .countdown {
            color: #815058;
            font-weight: bold;
        }

        .footer-note {
            margin-top: 30px;
            color: #888;
            font-size: 0.85rem;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }

        @media (max-width: 768px) {
            .logout-container {
                padding: 30px;
            }
            
            h1 {
                font-size: 1.8rem;
            }
            
            .logout-icon {
                font-size: 3rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .logout-container {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <div class="logout-icon">👋</div>
        
        <h1>Logged Out Successfully</h1>
        
        <p>
            Goodbye, <span class="username"><?php echo htmlspecialchars($username); ?></span>!<br>
            You have been successfully logged out of your account.
        </p>
        
        <div class="button-container">
            <a href="login.php" class="login-btn">Login Again</a>
            <a href="index.html" class="home-btn">Back to Home</a>
        </div>
        
        <div class="auto-redirect">
            You will be automatically redirected to the login page in <span id="countdown" class="countdown">10</span> seconds...
        </div>
        
        <div class="footer-note">
            Smart To-Do List &copy; <?php echo date('Y'); ?> | Stay Organized, Stay Productive
        </div>
    </div>

    <script>
        // Auto redirect countdown
        let seconds = 10;
        const countdownElement = document.getElementById('countdown');
        const countdownInterval = setInterval(function() {
            seconds--;
            countdownElement.textContent = seconds;
            
            if (seconds <= 0) {
                clearInterval(countdownInterval);
                window.location.href = 'login.php';
            }
        }, 1000);
        
        // Cancel redirect if user clicks any button
        document.querySelectorAll('.login-btn, .home-btn').forEach(button => {
            button.addEventListener('click', function() {
                clearInterval(countdownInterval);
            });
        });
    </script>
</body>
</html>