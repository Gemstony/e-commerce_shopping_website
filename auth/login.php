<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <?php
    session_start();
    
    // Handle registration success message
    $message = '';
    $message_type = '';
    $auto_hide = '';
    
    if (isset($_GET['registration']) && $_GET['registration'] === 'success') {
        $message = 'Registration successful! Please login with your new account.';
        $message_type = 'success';
        $auto_hide = 'auto-hide-alert';
    }
    ?>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #063970;
        }

        .alert {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            padding: 15px 20px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            z-index: 1000;
            max-width: 400px;
            width: 90%;
        }

        .alert-success {
            background-color: #d1e7dd;
            color: #0f5132;
            border-left: 5px solid #198754;
        }

        .auto-hide-alert {
            animation: fadeOut 3s forwards;
        }

        @keyframes fadeOut {
            0% { opacity: 1; }
            70% { opacity: 1; }
            100% { opacity: 0; visibility: hidden; }
        }

        .login-container {
            background: #ffffff;
            padding: 2rem;
            width: 100%;
            max-width: 400px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #333;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 0.7rem;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
        }

        .form-group input:focus {
            outline: none;
            border-color: #4e54c8;
        }

        .login-btn {
            width: 100%;
            padding: 0.8rem;
            border: none;
            border-radius: 5px;
            background: #4e54c8;
            color: #fff;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 1rem;
        }

        .login-btn:hover {
            background: #3b40a4;
        }

        .footer-text {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.9rem;
            color: #666;
        }

        /* Responsive adjustments */
        @media (max-width: 480px) {
            .login-container {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <?php if (!empty($message)): ?>
    <div class="alert alert-<?php echo $message_type; ?> <?php echo $auto_hide; ?>">
        <strong>Success!</strong> <?php echo $message; ?>
    </div>
    <?php endif; ?>

    <div class="login-container">
        <h2>Login</h2>
        <form method="POST" action="../controller/login_controller.php" >
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Enter your password" required>
            </div>

            <button class="login-btn" type="submit">Login</button>
        </form>
        <div class="footer-text">
           <a href="register.php">Register</a>
        </div>
    </div>

</body>
</html>
