<?php
session_start();
require 'vendor/autoload.php';

// Pastikan user sudah login
$fullname = $_SESSION['fullname'] ?? 'User';
$userRoleID = $_SESSION['role_id'] ?? 0;

try {
    $client = new MongoDB\Client("mongodb://localhost:27017");
    $db = $client->ivapproval_db;
    $collection = $db->users;

    $id = $_GET['id'] ?? $_SESSION['user_id'] ?? '';

    if (!empty($id) && strlen($id) == 24 && ctype_xdigit($id)) {
        $user = $collection->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);
    } else {
        die("ID Pengguna tidak sah.");
    }

    if (!$user) { die("User tidak dijumpai."); }

} catch (Exception $e) {
    die("Ralat MongoDB: " . $e->getMessage());
}

$title = "User Profile";
$system_name = "IV-APPROVAL SYSTEM";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> | <?= $system_name ?></title>
    <<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/qr-code-styling@1.5.0/lib/qr-code-styling.js"></script>

    <style>
         :root {
            --brand-maroon: #5B0F14;
            --netflix-red: #5B0F14;
            --wine-burgundy: #5B0F14;
            --card-white: #FFFFFF;
            --text-dark: #141414;
            --text-grey: #555555;
            --deep-maroon-transparent: rgba(61, 15, 20, 0.85);
        }

        body { 
            background: radial-gradient(circle at center, #450a0a 0%, #f6f2ee 100%);         
            background-attachment: fixed; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: var(--text-dark);
            min-height: 100vh;
        }

          .netflix-navbar {
            background-color: var(--wine-burgundy) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 10px 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            border-bottom: 3px solid rgba(255,255,255,0.1);
        }

        .navbar-brand { 
            font-family: 'Bebas Neue', sans-serif; 
            font-size: 3rem; 
            color: #FFFFFF !important; 
            letter-spacing: 2px;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
        }

        .nav-link { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: rgba(255, 255, 255, 0.8) !important; 
            font-weight: 700; 
            text-transform: uppercase; 
            font-size: 1.1rem; 
            margin: 0 15px; 
            transition: all 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: #FFFFFF !important;
            text-shadow: 0 0 10px rgba(255,255,255,0.5);
        }
      .dropdown-item {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 0.9rem;
    color: var(--text-dark);
    padding: 10px 20px;
    transition: all 0.2s ease;
}

.dropdown-item:hover,
.dropdown-item:active,
.dropdown-item:focus {
    background-color: var(--wine-burgundy) !important;
    color: #FFFFFF !important;
}

.dropdown-menu {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    border: none;
}

        .page_title { 
            font-family: 'Bebas Neue', sans-serif;
            font-size: 4.5rem;
            color: var(--wine-burgundy);
            line-height: 1;
        }

        .system-subtitle {
            color: var(--text-grey);
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .red-line {
            height: 4px;
            width: 80px;
            background-color: var(--wine-burgundy);
            margin-top: 15px;
        }

 /* Boxed Navigation Buttons */
        .custom-tab-btn, .btn-back {
            background-color: #FFFFFF !important;
            color: var(--brand-maroon) !important;
            border: none !important;
            padding: 12px 25px;
            border-radius: 12px;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            margin-right: 10px;
        }

        .custom-tab-btn.active {
            background-color: var(--brand-maroon) !important;
            color: #FFFFFF !important;
        }

        .custom-tab-btn:hover, .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        .profile-card { 
            background: var(--deep-maroon-transparent); 
            backdrop-filter: blur(15px);
            border-radius: 24px; 
            color: white; 
            overflow: hidden; 
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .profile-header-bg { background: linear-gradient(to right, #2a0507, #5B0F14); height: 120px; }
        
        .profile-img { 
            border: 6px solid #5B0F14; 
            object-fit: cover; 
            background: #fff;
            margin-top: -70px;
        }

        .info-table { width: 100%; color: white; }
        .info-table th { color: #ccc; font-weight: 500; font-size: 0.75rem; text-transform: uppercase; padding-top: 20px; }
        .info-table td { font-size: 1.1rem; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 8px; }

       .main-content {
    padding-bottom: 250px; /* jarak dengan footer */
}
  .footer-maroon {
    background: linear-gradient(180deg, #5B0F14 0%, #3d0a0d 100%);
    color: rgba(255, 255, 255, 0.8);
    width: 100%;
    padding: 70px 0 30px 0;
    /* Removed the solid red line, using a soft border instead */
    border-top: 1px solid rgba(255, 255, 255, 0.1); 
}

.footer-heading {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 40px;
    letter-spacing: 1px;
    color: #FFFFFF;
    margin-bottom: 20px;
}

.footer-link {
    color: rgba(255, 255, 255, 0.6);
    text-decoration: none;
    transition: 0.3s ease;
    font-size: 1rem;
}

.footer-link:hover {
    color: #FFFFFF;
    transform: translateX(5px);
    display: inline-block;
}

.footer-icon {
    width: 60px; 
    height: 60px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: white;
    transition: 0.3s;
    text-decoration: none;
}

.footer-icon:hover {
    background: #FFFFFF;
    color: #5B0F14;
    transform: translateY(-5px);
}
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg netflix-navbar fixed-top">
        <div class="container-fluid px-5">
            <a class="navbar-brand" href="../index.php"><i class="fas fa-check-double me-2"></i>IVAPPROVAL</a>
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="../index.php">DASHBOARD</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php">APPLICATIONS</a></li>                    <?php if ($userRoleID == 1): ?>
                    <li class="nav-item"><a class="nav-link" href="../semesters/index.php">SEMESTERS</a></li>
                    <li class="nav-item"><a class="nav-link" href="../programs/index.php">PROGRAMS</a></li>
                    <?php endif; ?>
                </ul>
                  <div class="dropdown text-end">
                <a href="#" class="text-white text-decoration-none dropdown-toggle fw-bold d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="/ivapproval_db/webroot/img/avatar_default.png" class="rounded-circle me-2" width="30" height="30" style="border: 1px solid #fff; object-fit: cover;">
                    HI, <?= strtoupper(htmlspecialchars($fullname)); ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3">
                    <li><a class="dropdown-item py-2" href="/ivapproval_db/profile.php"><i class="fa fa-user me-2 text-muted"></i> Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2 text-danger" href="/ivapproval_db/login.php"><i class="fa fa-sign-out me-2"></i> Logout</a></li>
                </ul>
            </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1" style="padding-top: 150px; padding-bottom: 80px;">
        <div class="container-fluid px-5">
            <div class="row mb-4 align-items-end">
                <div class="col-md-8">
                    <h1 class="page_title mb-0"><?= strtoupper($title); ?></h1>
                    <p class="system-subtitle mb-0"><?= $system_name; ?></p>
                    <div class="red-line"></div>
                </div>
                <div class="col-md-4 text-md-end">
                    <button class="btn btn-back shadow-sm" onclick="history.back()">
                        <i class="fa-solid fa-chevron-left me-2"></i> BACK
                    </button>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-12 d-flex">
                    <a href="#" class="custom-tab-btn active">
                        <i class="fa-solid fa-user-circle me-2"></i> ACCOUNT OVERVIEW
                    </a>
                    <a href="update.php?id=<?= $id ?>" class="custom-tab-btn">
                        <i class="fa-solid fa-user-gear me-2"></i> EDIT SETTINGS
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8 mb-4">
                    <div class="profile-card">
                        <div class="profile-header-bg"></div>
                        <div class="px-5 pb-5">
                            <div class="d-flex align-items-end">
                                <?php $avatar = (!empty($user['avatar'])) ? 'webroot/img/'.$user['avatar'] : 'webroot/img/avatar_default.png'; ?>
                                <img src="<?= $avatar ?>" class="profile-img rounded-4" width="150" height="150">
                                <div class="ms-4 mb-2">
                                    <h2 class="fw-bold mb-1 text-white"><?= htmlspecialchars($user['fullname']) ?></h2>
                                    <span class="badge bg-success px-3 py-2 rounded-pill small">VERIFIED ACCOUNT</span>
                                </div>
                            </div>

                            <div class="row mt-5">
                                <div class="col-md-6">
                                    <table class="info-table">
                                        <tr><th>Full Name</th></tr>
                                        <tr><td><?= htmlspecialchars($user['fullname']) ?></td></tr>
                                        <tr><th>Email Address</th></tr>
                                        <tr><td><?= htmlspecialchars($user['email']) ?></td></tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="info-table">
                                        <tr><th>Role / Group</th></tr>
                                        <tr><td><?= htmlspecialchars($user['user_group']['name'] ?? 'General User') ?></td></tr>
                                        <tr><th>Member Since</th></tr>
                                        <tr><td><?= !empty($user['created']) ? date("d M Y", strtotime($user['created'])) : 'N/A'; ?></td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="profile-card p-4 text-center">
                        <h6 class="fw-bold mb-4 text-uppercase">Profile QR Identity</h6>
                        <div id="qr" class="d-inline-block bg-white p-3 rounded-4 shadow-sm"></div>
                        <p class="text-white-50 small mt-4">Scan to verify this user identity.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

     <footer class="footer-maroon mt-auto">
    <div class="container-fluid px-5">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h4 class="footer-heading"><i class="fas fa-check-double me-2"></i>IVAPPROVAL</h4>
                <p class="small pe-md-5">
                    A streamlined application management system designed to provide a seamless approval experience for students and administrators alike.
                </p>
                <div class="d-flex gap-2 mt-4">
                    <a href="#" class="footer-icon"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="footer-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="footer-icon"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>

            <div class="col-md-2 mb-4">
                <h6 class="text-white fw-bold mb-4 small" style="letter-spacing: 2px;">NAVIGATION</h6>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="../index.php" class="footer-link">Dashboard</a></li>
                    <li><a href="index.php" class="footer-link">Applications</a></li>
                    <li><a href="../semesters/index.php" class="footer-link">Semesters</a></li>
                    <li><a href="../programs/index.php" class="footer-link">Programs</a></li>
                </ul>
            </div>

            <div class="col-md-2 mb-4">
                <h6 class="text-white fw-bold mb-4 small" style="letter-spacing: 2px;">RESOURCES</h6>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="#" class="footer-link">User Guide</a></li>
                    <li><a href="#" class="footer-link">System Status</a></li>
                    <li><a href="#" class="footer-link">Privacy Policy</a></li>
                    <li><a href="#" class="footer-link">Terms of Service</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-4 text-md-end">
                <h6 class="text-white fw-bold mb-4 small" style="letter-spacing: 2px;">CONTACT US</h6>
                <p class="small mb-2 text-white-50"><i class="fas fa-envelope me-2"></i> support@ivapproval.edu.my</p>
                <p class="small mb-2 text-white-50"><i class="fas fa-phone-alt me-2"></i> +603-5544 1234</p>
                <p class="small text-white-50">
                    <i class="fas fa-map-marker-alt me-2"></i> Administration Building, Block A,<br>
                    Main Campus, 40450 Shah Alam.
                </p>
            </div>
        </div>

        <div class="row mt-5 pt-4 border-top border-white border-opacity-10">
            <div class="col-md-6">
                <p class="small opacity-50">© 2026 IVAPPROVAL Management System. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="small opacity-50">Version 2.4.0 • Built with Passion</p>
            </div>
        </div>
    </div>
</footer>
    <script>
        const qrCode = new QRCodeStyling({
            width: 180, height: 180, data: window.location.href,
            dotsOptions: { color: "#5B0F14", type: "extra-rounded" },
            backgroundOptions: { color: "#ffffff" },
            cornersSquareOptions: { type: "extra-rounded" }
        });
        qrCode.append(document.getElementById("qr"));
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>