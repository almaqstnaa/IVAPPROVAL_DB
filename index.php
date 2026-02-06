<?php
session_start();
require 'config.php';

// 1. Check Login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// --- UPDATE: Pull Role ID from MongoDB ---
$userData = $usersCol->findOne(['_id' => new MongoDB\BSON\ObjectId($_SESSION['user_id'])]);
$userRoleID = $userData['user_group_id'] ?? 2; 
$fullname = $userData['fullname'] ?? $_SESSION['fullname'] ?? 'User';
$displayRole = ($userRoleID == 1) ? 'Administrator' : 'General User';

// 2. Pull Statistical Data
$total_user = $usersCol->countDocuments();
$total_contact = $db->contacts->countDocuments();
$total_auditlog = $db->audit_logs->countDocuments();
$total_todo = $db->todos->countDocuments();

// 3. Pull Account Activity
$userLogs = $db->audit_logs->find(
    ['user_id' => $_SESSION['user_id']],
    ['sort' => ['created' => -1], 'limit' => 5]
);

$system_abbr = "IV-APPROVAL";
$system_name = "IV-APPROVAL SYSTEM";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | <?= $system_abbr; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Morphext/2.4.4/morphext.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --brand-maroon: #5B0F14;
            --wine-burgundy: #5B0F14;
            --deep-maroon-transparent: rgba(91, 15, 20, 0.85);
            --text-dark: #141414;
            --text-grey: #555555;
        }
        body { 
            background: radial-gradient(circle at center, #450a0a 0%, #f6f2ee 100%);         
            background-attachment: fixed; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: var(--text-dark);
            min-height: 100vh;
            padding-top: 100px;
            overflow-x: hidden;
        }

        /* Navigation */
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
            position: relative;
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

        /* Titles */
.page_title { 
    font-family: 'Bebas Neue', sans-serif; 
    font-size: 4.5rem; 
    color: var(--brand-maroon); 
    line-height: 0.9;
    text-shadow: 3px 3px 0px rgba(0,0,0,0.1); /* Shadow jenis 'solid' nipis */
}        .system-subtitle { color: var(--text-grey); text-transform: uppercase; font-weight: 800; font-size: 0.85rem; letter-spacing: 2px; }
        .burgundy-line { width:80px; height: 4px; background-color: var(--brand-maroon); display: block; }
.welcome-text { 
    font-weight: 800; 
    font-size: 200%; 
    color: #ffffffc6; 
    letter-spacing: 1px;
    /* Kita gunakan shadow hitam yang lebih pekat (0.5) */
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5); 
}
        /* Grid Images */
        /* Grid Images - Warna Original */
.activity-container { 
    display: grid; 
    grid-template-columns: repeat(5, 1fr); 
    grid-template-rows: repeat(2, 140px); 
    gap: 12px; 
}
.image-container { 
    border-radius: 12px; 
    overflow: hidden; 
    border: 1px solid rgba(0, 0, 0, 0.1); 
    transition: 0.4s; 
}
.image-container img { 
    width: 100%; 
    height: 100%; 
    object-fit: cover; 
    /* Filter grayscale telah dibuang untuk kekalkan warna asal */
    transition: 0.5s; 
}
.image-container:hover { 
    transform: scale(1.03); 
    border-color: var(--brand-maroon); 
    box-shadow: 0 10px 20px rgba(0,0,0,0.2); 
}
.img-three { grid-area: 1 / 2 / 3 / 4; }
.img-six { grid-area: 2 / 4 / 3 / 6; }

        /* Cards */
        .stat-card { background: #FFFFFF; border: none; border-radius: 15px; transition: 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .stat-card .h3 { color: var(--brand-maroon); font-weight: 800; }
        .smart-card { background: var(--deep-maroon-transparent) !important; backdrop-filter: blur(15px); border-radius: 24px; color: white; border: none; }
        .sidebar-card { background: var(--deep-maroon-transparent) !important; backdrop-filter: blur(15px); border-radius: 20px; color: white; border: none; }
        .list-group-item { background: transparent !important; color: white !important; border-bottom: 1px solid rgba(255,255,255,0.1) !important; }

        /* Buttons */
        .kotak { 
            padding: 20px 10px; border-radius: 15px; text-align: center; color: var(--brand-maroon); 
            transition: 0.3s; cursor: pointer; display: inline-block; width: 150px; margin: 10px;
            background: #FFFFFF; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: none;
        }
        .kotak:hover { background: var(--brand-maroon) !important; color: white !important; transform: translateY(-5px); }

        /* Report */
        .report-section { background: white; border-radius: 15px; padding: 25px; margin-bottom: 30px; }
        .grid-container { display: flex; flex-wrap: wrap; gap: 4px; width: 150px; margin: 0 auto; }
        .grid-box { width: 12px; height: 12px; border-radius: 2px; background: #eee; }
        .grid-box.active { background: var(--brand-maroon); }

        /* Footer */
        .footer-maroon {
            background: linear-gradient(180deg, #5B0F14 0%, #3d0a0d 100%);
            color: rgba(255, 255, 255, 0.8);
            width: 100%;
            padding: 70px 0 30px 0;
            margin-top: 80px;
        }
        .footer-heading { font-family: 'Bebas Neue', sans-serif; font-size: 40px; color: #FFFFFF; }
        .footer-link { color: rgba(255, 255, 255, 0.6); text-decoration: none; transition: 0.3s; }
        .footer-link:hover { color: #FFFFFF; padding-left: 5px; }
        .footer-icon { width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; color: white; text-decoration: none; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg netflix-navbar fixed-top">
        <div class="container-fluid px-5">
            <a class="navbar-brand" href="../index.php"><i class="fas fa-check-double me-2"></i>IVAPPROVAL</a>
            <div class="collapse navbar-collapse" id="navbarContent">
               <ul class="navbar-nav me-auto mb-2 mb-lg-0">
    <li class="nav-item"><a class="nav-link active" href="/ivapproval_db/index.php">DASHBOARD</a></li>
    <li class="nav-item"><a class="nav-link" href="/ivapproval_db/applications/index.php">APPLICATIONS</a></li>
    <?php if ($userRoleID == 1): ?>
        <li class="nav-item"><a class="nav-link" href="/ivapproval_db/semesters/index.php">SEMESTERS</a></li>
        <li class="nav-item"><a class="nav-link" href="/ivapproval_db/programs/index.php">PROGRAMS</a></li>
    <?php endif; ?>
</ul>
                <div class="dropdown text-end">
                    <a href="#" class="text-white text-decoration-none dropdown-toggle fw-bold d-flex align-items-center" data-bs-toggle="dropdown">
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

    <div class="container-fluid px-5">
        <div class="row align-items-center mb-5">
            <div class="col-md-12">
                <p></p>
                <p class="welcome-text">WELCOME BACK, <?= strtoupper($displayRole); ?></p>
                <h1 class="page_title"><?= strtoupper(htmlspecialchars($fullname)); ?></h1>
                <div class="system-subtitle-container">
                    <span class="system-subtitle"><?= $system_name ?></span>
                    <span class="burgundy-line"></span>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-9">
                <div class="activity-container mb-4 d-none d-sm-grid">
                    <div class="image-container"><img src="/ivapproval_db/webroot/img/header/uitm.jpg"></div>
                    <div class="image-container"><img src="/ivapproval_db/webroot/img/header/interview.jpg"></div>
                    <div class="image-container img-three"><img src="/ivapproval_db/webroot/img/header/map.png"></div>
                    <div class="image-container"><img src="/ivapproval_db/webroot/img/header/petronas.jpg"></div>
                    <div class="image-container"><img src="/ivapproval_db/webroot/img/header/deloitte.jpg"></div>
                    <div class="image-container img-six"><img src="/ivapproval_db/webroot/img/header/ptar.jpg"></div>
                </div>

                <div class="report-section shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold m-0" style="color: var(--brand-maroon);">REPORT SUMMARY</h5>
                        <div>
                            <button class="btn btn-warning btn-sm fw-bold me-2 px-3 rounded-pill text-white">Hide Chart</button>
                            <button class="btn btn-primary btn-sm fw-bold px-3 rounded-pill" onclick="location.reload()">Refresh</button>
                        </div>
                    </div>
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="report-label small fw-bold text-muted">Total Users</div>
                            <div class="grid-container mt-3">
                                <?php for($i=0; $i<100; $i++) echo ($i < 50) ? '<div class="grid-box active"></div>' : '<div class="grid-box"></div>'; ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="report-label small fw-bold text-muted">Total Contacts</div>
                            <div class="grid-container mt-3">
                                <?php for($i=0; $i<100; $i++) echo ($i < 25) ? '<div class="grid-box active" style="background:#6f42c1;"></div>' : '<div class="grid-box"></div>'; ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="report-label small fw-bold text-muted">Audit Logs</div>
                            <div class="grid-container mt-3">
                                <?php for($i=0; $i<100; $i++) echo ($i < 10) ? '<div class="grid-box active" style="background:#e83e8c;"></div>' : '<div class="grid-box"></div>'; ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="report-label small fw-bold text-muted">Tasks</div>
                            <div class="grid-container mt-3">
                                <?php for($i=0; $i<100; $i++) echo ($i < 75) ? '<div class="grid-box active" style="background:#17a2b8;"></div>' : '<div class="grid-box"></div>'; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card p-3 text-center">
            <i class="fa fa-users fa-2x mb-2" style="color: var(--brand-maroon);"></i> <div class="stat-title small fw-bold text-muted">USERS</div>
            <div class="h3 mb-0"><?= $total_user; ?></div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stat-card p-3 text-center">
            <i class="fa fa-address-book fa-2x mb-2" style="color: var(--brand-maroon);"></i> <div class="stat-title small fw-bold text-muted">CONTACTS</div>
            <div class="h3 mb-0"><?= $total_contact; ?></div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card stat-card p-3 text-center">
            <i class="fa fa-history fa-2x mb-2" style="color: var(--brand-maroon);"></i> <div class="stat-title small fw-bold text-muted">LOGS</div>
            <div class="h3 mb-0"><?= $total_auditlog; ?></div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card stat-card p-3 text-center">
            <i class="fa fa-tasks fa-2x mb-2" style="color: var(--brand-maroon);"></i> <div class="stat-title small fw-bold text-muted">TASKS</div>
            <div class="h3 mb-0"><?= $total_todo; ?></div>
        </div>
    </div>
</div>

                <div class="card smart-card mb-4">
                    <div class="card-body py-5 px-4">
                        <h5 class="fw-bold text-uppercase mb-3" style="letter-spacing: 2px;">Intelligent Management</h5>
                        <div class="bg-white mb-4" style="height: 4px; width: 60px;"></div>
                        <p class="fs-4 fw-light text-white">
                            Simplify your workflow for <br>
                            <span id="js-rotating" class="fw-bold" style="font-size: 2rem;">Registration, Approval Process, Audit Trails, Performance Reports, Daily Tasks</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card sidebar-card mb-4 text-center p-4">
                    <?php $avatar = (!empty($userData['avatar'])) ? '/ivapproval_db/webroot/img/'.$userData['avatar'] : '/ivapproval_db/webroot/img/avatar_default.png'; ?>
                    <img src="<?= $avatar ?>" class="rounded-circle shadow mb-3 mx-auto" width="100" height="100" style="border: 4px solid white; object-fit: cover;">
                    <h5 class="mb-1 fw-bold"><?= htmlspecialchars($fullname); ?></h5>
                    <p class="opacity-75 small mb-3"><?= $displayRole; ?></p>
                    <a href="profile.php" class="btn btn-light btn-sm w-100 fw-bold rounded-pill">VIEW PROFILE</a>
                </div>

                <div class="card sidebar-card mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-4 text-uppercase small"><i class="fa fa-history me-2"></i> Recent Activity</h6>
                        <div class="list-group list-group-flush">
                            <?php foreach ($userLogs as $log): ?>
                                <div class="list-group-item px-0">
                                    <div class="d-flex w-100 justify-content-between align-items-center">
                                        <small class="fw-bold"><?= $log['action']; ?></small>
                                        <small class="opacity-50" style="font-size: 0.7rem;">
                                            <?= date('d M', $log['created']->toDateTime()->getTimestamp()); ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <div class="kotak" onclick="location.href='/ivapproval_db/applications/index.php'"><i class="fa fa-file-alt fa-2x mb-2"></i><br><small class="fw-bold">Apply</small></div>
                    <div class="kotak"><i class="fa fa-envelope fa-2x mb-2"></i><br><small class="fw-bold">Email</small></div>
                    <?php if($userRoleID == 1): ?>
                        <div class="kotak"><i class="fa fa-cog fa-2x mb-2"></i><br><small class="fw-bold">Settings</small></div>
                    <?php endif; ?>
                    <div class="kotak"><i class="fa fa-life-ring fa-2x mb-2"></i><br><small class="fw-bold">Support</small></div>
                </div>
            </div>
        </div> </div> 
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Morphext/2.4.4/morphext.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#js-rotating").Morphext({
                animation: "fadeInDown",
                separator: ",",
                speed: 3000
            });
        });
    </script>
</body>
</html>