<?php 
include 'db.php'; 
session_start(); 

$error_message = "";

if (isset($_POST['login'])) {
    // Sanitize input data to secure parameters
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        /* SECURE PREPARED STATEMENT */
        // Replaced vulnerable inline string concat with a parameterized query
        $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Verify cryptographically hashed password match
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role']    = $user['role'];

                // Redirect to system operations panel
                header("Location: candidate/dashboard.php");
                exit();
            } else {
                $error_message = "Authentication Failure: Invalid credentials entered.";
            }
        } else {
            $error_message = "Authentication Failure: Profile registry record not found.";
        }
        $stmt->close();
    } else {
        $error_message = "Mandatory fields missing. Provide complete input data.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personnel Authentication Portal</title>
    <style>
        :root {
            --primary-military: #23301a;
            --primary-dark: #0f172a;
            --accent-gold: #cd9e43;
            --accent-green: #16a34a;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-canvas: #f8fafc;
            --border-element: #e2e8f0;
            --error-red: #ef4444;
        }

        * {
            box-sizing: border-box;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-canvas);
            color: var(--text-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Entrance Animation Sequence Container */
        .auth-wrapper {
            width: 100%;
            max-width: 440px;
            padding: 20px;
            opacity: 0;
            transform: translateY(20px);
            animation: slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .auth-card {
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08), 0 8px 10px -6px rgba(15, 23, 42, 0.05);
            border: 1px solid var(--border-element);
            border-top: 4px solid var(--primary-military);
            position: relative;
        }

        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: var(--accent-gold);
            border-bottom-left-radius: 2px;
            border-bottom-right-radius: 2px;
        }

        .header-region {
            text-align: center;
            margin-bottom: 35px;
        }

        h2 {
            margin: 0 0 8px 0;
            color: var(--primary-military);
            text-transform: uppercase;
            font-size: 22px;
            letter-spacing: 0.75px;
            font-weight: 700;
        }

        .subtitle {
            margin: 0;
            color: var(--text-muted);
            font-size: 13.5px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 20px;
        }

        label {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-element);
            border-radius: 6px;
            font-size: 14px;
            background-color: #ffffff;
            color: var(--text-dark);
        }

        input:focus {
            outline: none;
            border-color: var(--primary-military);
            box-shadow: 0 0 0 3px rgba(35, 48, 26, 0.08);
            transform: scale(1.005);
        }

        .alert-container {
            background-color: #fef2f2;
            border: 1px solid #fca5a5;
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 25px;
            color: var(--error-red);
            font-size: 13.5px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: shakeAlert 0.4s ease-in-out;
        }

        .btn-submit {
            width: 100%;
            background: var(--primary-military);
            color: white;
            padding: 14px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(35, 48, 26, 0.15);
            margin-top: 10px;
        }

        .btn-submit:hover {
            background: #182212;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(35, 48, 26, 0.2);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .routing-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--border-element);
            text-align: center;
            font-size: 13.5px;
            color: var(--text-muted);
        }

        .routing-footer a {
            color: var(--accent-green);
            text-decoration: none;
            font-weight: 700;
            margin-left: 4px;
            display: inline-block;
        }

        .routing-footer a:hover {
            text-decoration: underline;
            transform: translateX(2px);
        }

        /* Core Animation Keyframes */
        @keyframes slideUpFade {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shakeAlert {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-4px); }
            40%, 80% { transform: translateX(4px); }
        }
    </style>
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">
        
        <div class="header-region">
            <h2>Candidate Portal Login</h2>
            <p class="subtitle">Access your recruitment and processing status parameters.</p>
        </div>

        <!-- Render Runtime System Alerts -->
        <?php if (!empty($error_message)): ?>
            <div class="alert-container">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" style="flex-shrink: 0;">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                </svg>
                <span><?php echo htmlspecialchars($error_message); ?></span>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Registered Email Address</label>
                <input type="email" name="email" placeholder="" required autocomplete="username">
            </div>

            <div class="form-group">
                <label>Security Access Password</label>
                <input type="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
            </div>

            <button type="submit" name="login" class="btn-submit">Execute Authentication</button>
        </form>

        <div class="routing-footer">
            Not registered yet? <a href="register.php">Create Account Profile</a>
        </div>
    </div>
</div>

</body>
</html>