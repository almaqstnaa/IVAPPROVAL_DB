<?php
session_start();
require 'config.php';

$error = "";

if (isset($_POST['submit'])) {
    try {
        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $cpassword = $_POST['cpassword'];

        $existingUser = $usersCol->findOne(['email' => $email]);

        if ($existingUser) {
            $error = "Email address already registered!";
        } elseif ($password !== $cpassword) {
            $error = "Passwords do not match!";
        } else {
            $insertData = [
                'fullname' => $fullname,
                'email'    => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'status'   => 1,
                'created'  => date("Y-m-d H:i:s"),
                'modified' => date("Y-m-d H:i:s")
            ];

            $result = $usersCol->insertOne($insertData);

            if ($result->getInsertedCount() > 0) {
                echo "<script>alert('Registration Successful!'); window.location='login.php';</script>";
                exit();
            }
        }
    } catch (Exception $e) {
        $error = "Database Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | <?= $system_abbr ?? 'IV-Approval'; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
    :root {
        --brand-maroon: #7a0c12; 
        --deep-maroon-transparent: rgba(61, 8, 12, 0.85); 
        --text-bright: #ffffff;
        --text-muted: #e0e0e0;
    }

    body, html {
        height: 100%;
        margin: 0;
        font-family: 'Plus Jakarta Sans', sans-serif;
        overflow: hidden;
    }

    .bg-image {
        background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=2070&auto=format&fit=crop'); 
        background-size: cover;
        background-position: center;
        height: 100vh;
        width: 100vw;
        position: fixed;
        top: 0;
        left: 0;
        z-index: -2;
    }

    .overlay {
        background: rgba(0, 0, 0, 0.6);
        height: 100vh;
        width: 100vw;
        position: fixed;
        z-index: -1;
    }

    .register-container {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        padding: 20px;
    }

    .register-card {
        background: var(--deep-maroon-transparent);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-radius: 28px;
        padding: 40px 45px; 
        width: 100%;
        max-width: 450px; /* Lebar sikit untuk input row */
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.15);
        text-align: center;
    }

    .register-card h1 {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 3.5rem;
        color: var(--text-bright);
        margin-bottom: 0px;
        letter-spacing: 2px;
    }

    .system-subtitle {
        color: var(--text-muted);
        font-size: 0.85rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 15px;
        font-weight: 600;
    }

    .tricolor_line { 
        height: 3px; 
        background: var(--text-bright); 
        width: 40px;
        margin: 0 auto 30px auto;
        border-radius: 10px;
        opacity: 0.8;
    }

    .form-label {
        color: var(--text-bright) !important;
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: block;
        text-align: left;
        margin-bottom: 8px;
    }

    .form-control {
        background: rgba(0, 0, 0, 0.4) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        border-radius: 12px !important;
        color: white !important;
        padding: 12px 15px;
        font-size: 0.9rem;
    }

    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }

    .form-control:focus {
        background: rgba(0, 0, 0, 0.6) !important;
        border-color: var(--brand-maroon) !important;
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.1) !important;
    }

    .btn-submit {
        background-color: var(--brand-maroon);
        border: 1px solid rgba(255,255,255,0.1);
        color: white !important;
        padding: 15px;
        font-weight: 800;
        width: 100%;
        margin-top: 10px;
        border-radius: 12px;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        transition: 0.3s ease;
    }

    .btn-submit:hover {
        background-color: #941018;
        transform: translateY(-2px);
    }

    .postlink_space {
        margin-top: 25px;
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    .postlink_space a {
        color: var(--text-bright);
        text-decoration: underline;
        font-weight: 700;
    }

    .footer-text {
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.75rem;
        margin-top: 30px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 20px;
    }
    </style>
</head>
<body>

<div class="bg-image"></div>
<div class="overlay"></div>

<div class="register-container">
    <div class="register-card">
        <h1>SIGN UP</h1>
        <div class="system-subtitle">IV-Approval System</div>
        <div class="tricolor_line"></div>

        <?php if($error): ?>
            <div class="alert alert-danger py-2 text-center" style="background: #e87c03; border: none; color: white; border-radius: 10px; font-size: 0.85rem;">
                <i class="fas fa-exclamation-triangle me-2"></i> <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="fullname" required class="form-control" placeholder="Enter your full name">
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" required class="form-control" placeholder="email@example.com">
            </div>

            <div class="row">
                <div class="col-6 mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" required class="form-control" placeholder="Min. 6 chars">
                </div>
                <div class="col-6 mb-4">
                    <label class="form-label">Confirm</label>
                    <input type="password" name="cpassword" required class="form-control" placeholder="Repeat">
                </div>
            </div>

            <button type="submit" name="submit" class="btn btn-submit">Register Now</button>
        </form>

        <div class="postlink_space">
            Already have an account? <a href="login.php">Log In</a>
        </div>

        <div class="footer-text text-center">
            <b>IVA SYSTEM</b><br>
            Leading The IV-APPROVAL Evolution<br>
            &copy; 2022 - <?= date('Y'); ?>.
        </div>
    </div>
</div>

</body>
</html>