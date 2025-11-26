<?php
// index.php - Combined file with Inline CSS

session_start();
// NOTE: Ensure 'db.php' is accessible and connects to your database
require_once 'db.php'; 

// If already logged in, redirect to dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

// Handle POST login
$login_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic sanitization
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $login_error = 'Please provide username and password.';
    } else {
        // Use prepared statement to avoid SQL injection
        $stmt = mysqli_prepare($conn, "SELECT id, username, password, role FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        // NOTE: Assume passwords in DB are hashed with password_hash()!
        if ($user && password_verify($password, $user['password'])) {
            // Successful login
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php");
            exit();
        } else {
            $login_error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>CareLink — Login</title>
    
    <style>
        :root {
            /* Color Palette based on the screenshot */
            --primary-blue: #8bb4eeff; /* Main button and accent color */
            --secondary-blue: #4562c5; /* Darker hover/text color */
            --light-bg: #f7f7f7ff; /* Light, overall background color */
            --panel-bg: #e6eefc; /* Right panel background */
            --input-fill: #e6eefc; /* Input field background */
            --input-border: #0a1829ff; 
            --text-color: #333;
        }

        /* Reset basic styles */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif; /* Clean, default font */
        }

        body {
            background-color: var(--light-bg);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--text-color);
        }

        /* --- Container for the split layout --- */
        .container {
            display: flex;
            max-width: 1000px;
            width: 90%;
            min-height: 600px;
            /* Large border radius for the whole block */
            border-radius: 20px; 
            overflow: hidden; 
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }

/* --- Left Panel (Illustration/Banner) --- */
.left-panel {
        flex: 1.2; /* Takes up slightly more space than the right panel */
        background-color: #d8e6f7; 
        position: relative;
        display: flex;
    }
        .illustration-container {
            width: 100%;
            height: 100%;
            background: url('carelinkbanner.jpg') no-repeat center bottom/cover; 
        }

        /* --- Right Panel (Login Form Area) --- */
        .right-panel {
            flex: 1;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: var(--panel-bg);
        }

        .right-panel form {
            width: 100%;
            max-width: 300px; /* Constraints width for centered look */
            text-align: center;
        }

        /* Logo Styling */
        .carelink-logo {
            margin-bottom: 20px;
        }
        .carelink-logo img {
            width: 100%;
            max-width: 180px;
            height: auto;
        }

        .right-panel h2 {
            font-size: 2em;
            margin-bottom: 30px;
            color: var(--secondary-blue);
            font-weight: 500;
        }

        /* Wrapper for input fields to contain the icon */
        .input-wrapper {
            position: relative;
            margin-bottom: 15px;
        }

        /* Form Inputs */
        .right-panel input[type="text"],
        .right-panel input[type="password"] {
            width: 100%;
            padding: 15px 15px 15px 50px; /* Padding for the icon space */
            border: none;
            border-radius: 10px; /* Matches screenshot styling */
            background-color: var(--input-fill);
            font-size: 1em;
            color: var(--text-color);
            transition: all 0.3s ease;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .right-panel input:focus {
            background-color: white;
            box-shadow: 0 0 0 2px var(--primary-blue);
            outline: none;
        }

        /* Input Icons (SVGs are inlined via data URI) */
        .input-wrapper::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            background-size: contain;
            background-repeat: no-repeat;
            opacity: 0.7;
        }

        .input-wrapper.username::before {
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%235a7be9"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>');
        }

        .input-wrapper.password::before {
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%235a7be9"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1s3.1 1.39 3.1 3.1v2z"/></svg>');
        }

        /* Login Button */
        .right-panel button[type="submit"] {
            width: 100%;
            padding: 15px;
            background-color: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1em;
            cursor: pointer;
            margin-top: 20px;
            transition: background-color 0.3s ease;
            font-weight: 600;
        }

        .right-panel button[type="submit"]:hover {
            background-color: var(--secondary-blue);
        }

        /* Separator/Divider */
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #a0a0a0;
            font-size: 0.9em;
            margin: 20px 0;
            width: 100%;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #c9d6ea;
        }

        .divider:not(:empty)::before {
            margin-right: .5em;
        }

        .divider:not(:empty)::after {
            margin-left: .5em;
        }

        /* Google Sign-in Button */
        .google-signin {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 15px;
            background-color: #f7f9fe; 
            border: 1px solid var(--input-border);
            color: var(--text-color);
            border-radius: 10px;
            font-size: 1.1em;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s ease;
            font-weight: 500;
        }

        .google-signin img {
            margin-right: 10px;
            width: 20px;
            height: 20px;
        }

        /* Sign Up link and small notes */
        .right-panel p {
            margin-top: 20px;
            font-size: 0.95em;
            color: #666;
        }

        .right-panel p a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
        }

        .alert {
            background-color: #fdd;
            color: #c00;
            border: 1px solid #f99;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            font-size: 0.9em;
            width: 100%;
        }

        /* Responsive adjustments for smaller screens */
        @media (max-width: 850px) {
            .container {
                flex-direction: column;
                width: 100%;
                min-height: 100vh;
                border-radius: 0;
                box-shadow: none;
            }

            .left-panel {
                display: none; 
            }

            .right-panel {
                padding: 30px 20px;
                flex-grow: 1; 
            }
        }
    </style>
    </head>
<body>
    <div class="container">
        <div class="left-panel">
            <div class="illustration-container">
                </div>
        </div>

        <div class="right-panel">
            <form method="POST" novalidate>
                <div class="carelink-logo">
                    <img src="carelinklogo.jpg" alt="CareLink Logo" /> 
                </div>

                <h2>Login</h2>

                <?php if ($login_error): ?>
                    <div class="alert"><?= htmlspecialchars($login_error) ?></div>
                <?php endif; ?>

                <div class="input-wrapper username">
                    <input type="text" name="username" placeholder="Enter Username" required value="<?= isset($username) ? htmlspecialchars($username) : '' ?>">
                </div>

                <div class="input-wrapper password">
                    <input type="password" name="password" placeholder="Enter Password" required>
                </div>

                <button type="submit">Log In</button>

                <div class="divider">Or</div>

                <a href="#" class="google-signin">
                    <img src="google-icon.png" alt="Google Icon" /> 
                    Continue with Google
                </a>

                <p>Don't have an account? <a href="signup.php">Sign up!</a></p>

            </form>
        </div>
    </div>
</body>
</html>