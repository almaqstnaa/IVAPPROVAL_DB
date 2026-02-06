<?php
session_start();
require 'vendor/autoload.php';

// Check if user is logged in
$fullname = $_SESSION['fullname'] ?? 'User';

try {
    $client = new MongoDB\Client("mongodb://localhost:27017");
    $db = $client->ivapproval_db;
    $collection = $db->users;

    $id = $_GET['id'] ?? $_SESSION['user_id'] ?? '';
    if (empty($id) || strlen($id) != 24) {
        die("<div style='color:white; background:red; padding:20px;'>Invalid User ID.</div>");
    }

    $user = $collection->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $updateData = [
            'fullname' => $_POST['fullname'],
            'email'    => $_POST['email'],
            'status'   => (int)$_POST['status'],
            'modified' => date('Y-m-d H:i:s')
        ];

        // Password Update Logic
        if (!empty($_POST['new_password'])) {
            $updateData['password'] = password_hash($_POST['new_password'], PASSWORD_BCRYPT);
        }

        // Avatar Upload Logic
        if (!empty($_FILES['avatar']['name'])) {
            $fileName = time() . "_" . $_FILES['avatar']['name'];
            if (!is_dir('webroot/img/')) {
                mkdir('webroot/img/', 0777, true);
            }
            move_uploaded_file($_FILES['avatar']['tmp_name'], "webroot/img/" . $fileName);
            $updateData['avatar'] = $fileName;
        }

        $collection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($id)],
            ['$set' => $updateData]
        );

        header("Location: profile.php?id=$id");
        exit;
    }
} catch (Exception $e) { 
    die("Error: " . $e->getMessage()); 
}

$title = "Update Settings";
$system_name = "IV-APPROVAL SYSTEM";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> | <?= $system_name ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
    --brand-maroon: #5B0F14;
    --navbar-maroon: #5B0F14; 
    --wine-burgundy: #5B0F14; /* TAMBAH BARIS INI */
    --deep-maroon-transparent: rgba(91, 15, 20, 0.85); /* Betulkan opacity jika perlu */
    --text-dark: #141414;
    --text-grey: #555555;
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
        box-shadow: 0 8px 30px rgba(91, 15, 20, 0.2);
        border-bottom: 2px solid rgba(255, 255, 255, 0.1);
    }
        /* Navbar Warna Wine Burgundy */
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
            transition: all 0.3s ease;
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


          /* Typography */
        .page_title { 
            font-family: 'Bebas Neue', sans-serif;
            font-size: 4.5rem;
            color: var(--wine-burgundy); /* Warna title ikut tema wine */
            letter-spacing: 2px;
            line-height: 1;
        }

        .system-subtitle {
            color: var(--text-grey);
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 0.9rem;
            margin-top: 10px;
        }

        .red-line {
            height: 4px;
            width: 80px;
            background-color: var(--wine-burgundy);
            margin-top: 15px;
            box-shadow: 0 0 10px rgba(91, 15, 20, 0.3);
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

        /* Update Card */
       /* Update Card */
.update-card { 
    background: var(--deep-maroon-transparent); 
    backdrop-filter: blur(15px);
    border-radius: 24px; 
    color: white; 
    padding: 30px; 
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    
    max-width: 900px;      /* Kecilkan lebar kotak (tadi 300px tak cukup, 700px lebih ideal) */
    margin: 0 auto 50px;   /* '50px' di hujung ini beri jarak bawah supaya tak rapat footer */
}

/* Kawal saiz gambar profil dalam kotak */
.profile-img-edit {
    width: 150px; 
    height: 150px; 
    object-fit: cover;
    border: 4px solid rgba(255,255,255,0.2);
}

        .form-label { font-weight: 700; color: #fff; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
        .form-control { 
            background: rgba(255,255,255,0.1); 
            border: 1px solid rgba(255,255,255,0.2); 
            color: white; 
            border-radius: 10px; 
            padding: 12px;
        }
        .form-control:focus { background: rgba(255,255,255,0.2); color: white; border-color: #fff; box-shadow: none; }
        
        .password-section {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 15px;
            border-left: 4px solid #fff;
        }

        .btn-save {
            background-color: #fff !important;
            color: var(--brand-maroon) !important;
            font-weight: 800;
            padding: 15px 40px;
            border-radius: 12px;
            border: none;
            transition: 0.3s;
        }

        .btn-save:hover { background-color: #f0f0f0 !important; transform: scale(1.02); }

       .main-content {
    padding-bottom: 0px/* jarak dengan footer */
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
    <li class="nav-item"><a class="nav-link" href="../applications/index.php">APPLICATIONS</a></li>
    <li class="nav-item"><a class="nav-link" href="../semesters/index.php">SEMESTERS</a></li>
    <li class="nav-item"><a class="nav-link" href="../programs/index.php">PROGRAMS</a></li>
</ul>
                  <div class="dropdown text-end">
                <a href="#" class="text-white text-decoration-none dropdown-toggle fw-bold d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="/ivapproval_db/webroot/img/avatar_default.png" class="rounded-circle me-2" width="30" height="30" style="border: 1px solid #fff; object-fit: cover;">
                    HI, <?= strtoupper(htmlspecialchars($fullname)); ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3">
    <li><a class="dropdown-item py-2" href="profile.php"><i class="fa fa-user me-2 text-muted"></i> Profile</a></li>
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item py-2 text-danger" href="../login.php"><i class="fa fa-sign-out me-2"></i> Logout</a></li>
</ul>
            </div>
                </div>
        </div>
    </nav>

    <main class="flex-grow-1 main-content" style="padding-top: 150px;">
    <div class="container-fluid px-5">
        <div class="row mb-4 align-items-end"> <div class="col-md-8">
                <h1 class="page_title mb-0"><?= strtoupper($title); ?></h1>
                <p class="system-subtitle mb-0"><?= $system_name; ?></p>
                <div class="red-line"></div>
            </div>
            <div class="col-md-4 text-md-end">
                <button class="btn btn-back shadow-sm" onclick="history.back()">
                    <i class="fa-solid fa-chevron-left me-2"></i> BACK
                </button>
            </div>
        </div> <div class="row mb-4">
            <div class="col-md-12 d-flex">
                <a href="profile.php?id=<?= $id ?>" class="custom-tab-btn">
                    <i class="fa-solid fa-user-circle me-2"></i> ACCOUNT OVERVIEW
                </a>
                <a href="#" class="custom-tab-btn active">
                    <i class="fa-solid fa-user-gear me-2"></i> EDIT SETTINGS
                </a>
            </div>
        </div>
        <div class="row">
            <div class="col-md-8">
                <div class="update-card">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row mb-5 align-items-center">
                            <div class="col-md-3">
                                <?php $img = (!empty($user['avatar'])) ? 'webroot/img/'.$user['avatar'] : 'webroot/img/avatar_default.png'; ?>
                                <img src="<?= $img ?>" class="rounded-4 shadow w-100" style="border: 4px solid rgba(255,255,255,0.2);">
                            </div>
                            <div class="col-md-9">
                                <label class="form-label">Update Profile Picture</label>
                                <input type="file" name="avatar" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($user['fullname']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>
                        </div>

                        <div class="password-section mb-4">
                            <label class="form-label text-white"><i class="fa-solid fa-key me-2"></i>Change Password</label>
                            <input type="password" name="new_password" class="form-control mt-2" placeholder="Leave blank to keep current password">
                        </div>

                        <div class="mb-4">
                            <label class="form-label d-block mb-3">Account Status</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" id="st1" value="1" <?= $user['status']==1?'checked':'' ?>>
                                <label class="form-check-label text-white" for="st1">Active</label>
                            </div>
                            <div class="form-check form-check-inline ms-3">
                                <input class="form-check-input" type="radio" name="status" id="st0" value="0" <?= $user['status']==0?'checked':'' ?>>
                                <label class="form-check-label text-white" for="st0">Disabled</label>
                            </div>
                        </div>

                        <div class="text-end mt-5">
                            <button type="submit" class="btn btn-save shadow">SAVE CHANGES</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-4">
                <div class="update-card p-4">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-circle-info me-2"></i> Guidance</h5>
                    <p class="small opacity-75">All updates made here will be reflected instantly in the system database.</p>
                    <hr class="bg-white">
                    <p class="small mb-0"><strong>Note:</strong> If you change your email address, you must use the new email for your next login session.</p>
                </div>
            </div>
        </div>
    </div>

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
    <li><a href="../applications/index.php" class="footer-link">Applications</a></li>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>