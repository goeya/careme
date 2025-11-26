<?php
// signup.php: Combined file with Design and ENHANCED Security Validation

require_once 'db.php';

$create_error = '';
$create_success = '';
$email = $username = '';
$agree_terms_checked = ''; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $agree_terms = isset($_POST['agree_terms']);
    
    if ($agree_terms) {
        $agree_terms_checked = 'checked';
    }

    // --- Validation Start ---
    
    // 1. Basic field presence check
    if ($email === '' || $username === '' || $password === '' || $confirm_password === '') {
        $create_error = 'Please fill out all fields.';
    // 2. Email format validation
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $create_error = 'Please enter a valid email address.';
    // 3. Terms agreement check
    } elseif (!$agree_terms) {
        $create_error = 'You must agree to the Terms and Privacy Policy.';
    // 4. Username Rules (ENHANCED)
    } elseif (strlen($username) < 3 || strlen($username) > 20 || !preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $create_error = 'Username must be 3-20 characters long and contain only letters, numbers, and underscores.';
    // 5. Password match check
    } elseif ($password !== $confirm_password) {
        $create_error = 'Passwords do not match.';
    // 6. Password Complexity Check (ENHANCED)
    } elseif (strlen($password) < 10 || 
              !preg_match('/[A-Z]/', $password) ||    // Must contain an uppercase letter
              !preg_match('/[a-z]/', $password) ||    // Must contain a lowercase letter
              !preg_match('/[0-9]/', $password) ||    // Must contain a number
              !preg_match('/[^a-zA-Z0-9\s]/', $password)) // Must contain a special character (excluding space)
    {
        $create_error = 'Password must be at least 10 characters long and include an uppercase letter, a lowercase letter, a number, and a special character.';
    } else {
        // --- Database Checks ---

        // Check if username or email exists (SQL Injection safe)
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ? OR email = ?");
        mysqli_stmt_bind_param($stmt, "ss", $username, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $exists = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        if ($exists) {
            $create_error = 'Username or email already taken.';
        } else {
            // --- User Insertion ---
            
            // Password hashing using bcrypt (RECOMMENDED)
            $pass_hash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'staff'; 

            // Insert new user using a prepared statement
            $stmt = mysqli_prepare($conn, "INSERT INTO users (email, username, password, role) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $email, $username, $pass_hash, $role);
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($ok) {
                $create_success = 'Account created successfully — you can now log in.';
                $email = $username = '';
                $agree_terms_checked = '';
            } else {
                $create_error = 'Database error: could not create account. ';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>CareLink — Sign Up</title>

<style>
    /* ... (CSS code remains the same for styling) ... */
    :root {
        /* Color Palette based on the screenshot (consistent with login page) */
        --primary-blue: #5a7be9; /* Main button and accent color */
        --secondary-blue: #4562c5; /* Darker hover/text color */
        --light-bg: #f8f9faff; /* Light, overall body background color */
        --panel-bg: #e6eefc; /* Right panel background */
        --input-fill: #e6eefc; /* Input field background */
        --input-border: #04101fff; 
        --text-color: #333;
        --muted-text: #495e8c;
    }

    /* Reset basic styles */
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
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
        border-radius: 20px; 
        overflow: hidden; 
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    }

    /* --- Left Panel (Illustration/Banner) - Copying the login side look --- */
  .left-panel {
        flex: 1.2; /* Takes up slightly more space than the right panel */
        background-color: #d8e6f7; 
        position: relative;
        display: flex;
    }

    /* This container holds the large doctor illustration and background graphic */
    .illustration-container {
        width: 100%;
        height: 100%;
        /* Placeholder for the illustration/background image */
        background: url('carelinkbanner.jpg') no-repeat center bottom/cover; 
    }

    /* --- Right Panel (Sign Up Form Area) --- */
    .right-panel {
        flex: 1;
        padding: 50px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        background-color: var(--panel-bg);
        text-align: center; /* Center content like logo and title */
    }

    .right-panel form {
        width: 100%;
        max-width: 350px; 
        text-align: left; /* Align form inputs left */
    }

    /* Logo Styling */
    .carelink-logo {
        width: 100%;
        margin-bottom: 15px;
        text-align: center;
    }
    .carelink-logo img {
        width: 100%;
        max-width: 180px;
        height: auto;
    }

    h2 {
        font-size: 1.8em;
        margin-bottom: 5px;
        color: var(--secondary-blue);
        font-weight: 500;
        text-align: center;
    }
    
    .login-link-text {
        text-align: center;
        font-size: 0.9em;
        margin-bottom: 25px;
        color: var(--muted-text);
    }
    .login-link-text a {
        color: var(--primary-blue);
        text-decoration: none;
        font-weight: 600;
    }

    /* Wrapper for input fields to contain the icon */
    .input-wrapper {
        position: relative;
        margin-bottom: 15px;
    }
    
    /* Input field styling matches the screenshot: rounded, soft background */
    .right-panel input[type="email"], 
    .right-panel input[type="text"], 
    .right-panel input[type="password"] {
        width: 100%;
        padding: 15px 15px 15px 50px; /* Space for the icon */
        border: none;
        border-radius: 10px; 
        background-color: var(--primary-blue); /* Solid blue/purple background */
        color: white; /* White text for contrast */
        font-size: 1em;
        outline: none;
        transition: background-color 0.3s ease;
        opacity: 0.8; /* Slightly transparent look */
    }
    

    .right-panel input::placeholder {
        color: rgba(255, 255, 255, 0.9); /* Lighter placeholder text */
    }

    /* Icon styling via pseudo-element */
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
        /* Icons are white in the screenshot */
        filter: invert(100%); 
        z-index: 2;
        opacity: 0.9;
    }

    /* Specific Icons for each field */
    .input-wrapper.email::before {
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>');
    }
    .input-wrapper.username::before {
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>');
    }
    .input-wrapper.password::before, .input-wrapper.confirm::before {
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1s3.1 1.39 3.1 3.1v2z"/></svg>');
    }

    /* Checkbox and Terms styling */
    .checkbox-container {
        display: flex;
        align-items: flex-start; /* Align text block to the top of the checkbox */
        margin: 15px 0;
        font-size: 11px;
        color: #495e8c;
    }
    .checkbox-container input[type="checkbox"] {
        margin-top: 2px; /* Visual alignment */
        margin-right: 8px;
        width: 14px;
        height: 14px;
    }
    .checkbox-container a {
        color: var(--primary-blue); 
        text-decoration: none;
    }

    /* Sign Up Button (rounded pill shape) */
    .right-panel button[type="submit"] {
        width: 100%;
        padding: 12px;
        background-color: var(--primary-blue);
        color: white;
        border: none;
        border-radius: 25px; /* More rounded pill shape than the inputs */
        font-size: 1.1em;
        cursor: pointer;
        margin-top: 10px;
        transition: background-color 0.3s ease;
        font-weight: 600;
        opacity: 0.95;
    }

    .right-panel button[type="submit"]:hover {
        background-color: var(--secondary-blue);
    }
    
    /* Alerts/Messages */
    .alert, .success {
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 6px;
        font-size: 0.9em;
        width: 100%;
        text-align: center;
    }
    .alert {
        background-color: #f56c6c;
        color: white;
    }
    .success {
        background-color: #4caf50;
        color: white;
    }

    /* Responsive adjustments */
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

                <h2>Sign up for Carelink</h2>
                <p class="login-link-text">Create a free account or <a href="index.php">Log in</a></p>

                <?php if ($create_error): ?>
                    <div class="alert"><?= htmlspecialchars($create_error) ?></div>
                <?php endif; ?>
                <?php if ($create_success): ?>
                    <div class="success"><?= htmlspecialchars($create_success) ?></div>
                <?php endif; ?>

                <div class="input-wrapper email">
                    <input type="email" name="email" placeholder="Email" required value="<?=htmlspecialchars($email)?>" />
                </div>

                <div class="input-wrapper username">
                    <input type="text" name="username" placeholder="Username" required value="<?=htmlspecialchars($username)?>" />
                </div>
                
                <p style="font-size: 0.8em; color: var(--muted-text); margin-top: -10px; margin-bottom: 5px;">
                    Username must be 3-20 characters (letters, numbers, underscore only).
                </p>

                <div class="input-wrapper password">
                    <input type="password" name="password" placeholder="Password" required />
                </div>

                <div class="input-wrapper confirm">
                    <input type="password" name="confirm_password" placeholder="Confirm password" required />
                </div>
                
                <p style="font-size: 0.8em; color: var(--muted-text); margin-top: -10px; margin-bottom: 5px;">
                    Password needs 10+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special character.
                </p>

                <div class="checkbox-container">
                    <input type="checkbox" id="agree_terms" name="agree_terms" required <?= $agree_terms_checked ?> />
                    <label for="agree_terms">
                        By creating an account, you agree to our <a href="#" target="_blank">Terms</a>
                        and have read and acknowledge the <a href="#" target="_blank">Global Privacy Statement</a>.
                    </label>
                </div>

                <button type="submit">Sign up</button>
            </form>
        </div>
    </div>
</body>
</html>