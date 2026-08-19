<?php 
 
require_once "project/session.php"; 
require_once "project/functions.php"; 
 
/* ==========================
   UPDATE PROFILE
========================== */

$profileError = "";
$profileSuccess = "";

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['update_profile'])) {

    require_csrf();

    $newUsername = trim($_POST['username'] ?? '');
    $newMobile   = trim($_POST['mobile'] ?? '');
    $newCity     = trim($_POST['city'] ?? '');

    if (empty($newUsername)) {
        $profileError = "Name cannot be empty.";
    } elseif ($newMobile !== '' && !preg_match('/^[0-9+\-\s]{7,15}$/', $newMobile)) {
        $profileError = "Please enter a valid mobile number.";
    } else {

        $newPhoto = $user['photo'];

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] != UPLOAD_ERR_NO_FILE) {
            $uploadDir = __DIR__ . "/assets/images/users";
            $uploadError = null;
            $uploaded = uploadImage($_FILES['photo'], $uploadDir, $uploadError);

            if ($uploaded !== "") {
                if (!empty($newPhoto) && file_exists($uploadDir . "/" . $newPhoto)) {
                    unlink($uploadDir . "/" . $newPhoto);
                }
                $newPhoto = $uploaded;
            } else {
                $profileError = $uploadError ?: "Failed to upload profile photo.";
            }
        }

        if (empty($profileError)) {
            $stmt = $db->prepare("UPDATE users SET username=?, mobile=?, city=?, photo=? WHERE id=?");
            $stmt->bindValue(1, $newUsername);
            $stmt->bindValue(2, $newMobile);
            $stmt->bindValue(3, $newCity);
            $stmt->bindValue(4, $newPhoto);
            $stmt->bindValue(5, $user['id']);
            $stmt->execute();

            // Refresh $user so the rest of this page reflects the change
            // immediately without needing a redirect.
            $refetch = $db->prepare("SELECT * FROM users WHERE id=?");
            $refetch->bindValue(1, $user['id']);
            $user = $refetch->execute()->fetchArray(SQLITE3_ASSOC);

            $profileSuccess = "Profile updated successfully.";
        }
    }
}

/* Profile Letter */ 
$letter=strtoupper(substr($user['email'],0,1)); 
 
/* Total Orders */ 
$stmt=$db->prepare("SELECT COUNT(*) FROM orders WHERE user_id=?"); 
$stmt->bindValue(1,$user['id']); 
$totalOrders=$stmt->execute()->fetchArray(SQLITE3_NUM)[0]; 
 
/* Stitching */ 
$stmt=$db->prepare("SELECT COUNT(*) FROM orders WHERE user_id=? AND service='stitching'"); 
$stmt->bindValue(1,$user['id']); 
$stitchingCount=$stmt->execute()->fetchArray(SQLITE3_NUM)[0]; 
 
/* Shopping */ 
$stmt=$db->prepare("SELECT COUNT(*) FROM orders WHERE user_id=? AND service='shopping'"); 
$stmt->bindValue(1,$user['id']); 
$shoppingCount=$stmt->execute()->fetchArray(SQLITE3_NUM)[0]; 
 
/* Embroidery */ 
$stmt=$db->prepare("SELECT COUNT(*) FROM orders WHERE user_id=? AND service='embroidery'"); 
$stmt->bindValue(1,$user['id']); 
$embroideryCount=$stmt->execute()->fetchArray(SQLITE3_NUM)[0]; 
 
/* Orders */ 
$stmt=$db->prepare(" 
SELECT 
orders.*, 
products.name, 
products.image, 
order_tracking.step 
FROM orders 
LEFT JOIN products 
ON products.id=orders.product_id 
LEFT JOIN order_tracking 
ON order_tracking.order_id=orders.id 
WHERE orders.user_id=? 
ORDER BY orders.id DESC 
"); 
 
$stmt->bindValue(1,$user['id']); 
$orders=$stmt->execute(); 
 
?> 
<!DOCTYPE html> 
<html lang="en"> 
 
<head> 
 
<meta charset="UTF-8"> 
<meta name="viewport" content="width=device-width, initial-scale=1.0">
 
<title>Profile Dashboard</title> 
 
<!-- Modern Inter Font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style> 
:root {
    --primary: #8b5207;
    --secondary: #fdcd8d;
    --accent: #d57a2c;

    --white: #ffffff;
    --light: #faf7f2;
    --dark: #222222;

    --green: #27ae60;
    --red: #e74c3c;

    --shadow: 0 10px 30px rgba(0,0,0,.08);
    --border-color: #f1ebd9;
    --radius-sm: 8px;
    --radius-md: 12px;
    --radius-lg: 24px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

body { 
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; 
    background: var(--light); 
    color: var(--dark);
    margin: 0; 
    padding-bottom: 60px;
    line-height: 1.5;
} 

/* Container Constraints */
.dashboard-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Redesigned Premium Profile Header Card - Side-by-side luxurious layout */
.profile-card { 
    background: var(--white); 
    border-radius: var(--radius-lg); 
    margin: 40px auto 30px; 
    box-shadow: var(--shadow); 
    overflow: hidden;
    position: relative;
    border: 1px solid var(--border-color);
    display: flex;
    flex-wrap: wrap;
    align-items: stretch;
} 

/* Artistic Left Decor Banner Column */
.profile-banner-side {
    width: 200px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.profile-banner-side::before {
    content: '';
    position: absolute;
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background: var(--secondary);
    opacity: 0.15;
    top: -50px;
    right: -50px;
}

.profile-banner-side::after {
    content: '';
    position: absolute;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: var(--white);
    opacity: 0.1;
    bottom: -30px;
    left: -30px;
}

/* Decorative Icon inside banner */
.profile-banner-side-icon {
    position: relative;
    z-index: 2;
    color: var(--white);
    opacity: 0.85;
}

/* Main Profile Info Section */
.profile-info-main {
    flex: 1;
    padding: 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
    flex-wrap: wrap;
}

.profile-identity {
    display: flex;
    align-items: center;
    gap: 25px;
    flex-wrap: wrap;
}

/* Premium Profile Avatar Letter */
.dp { 
    width: 96px; 
    height: 96px; 
    border-radius: 50%; 
    background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%); 
    color: var(--white); 
    font-size: 40px; 
    font-weight: 800;
    display: flex; 
    align-items: center; 
    justify-content: center; 
    border: 4px solid var(--secondary);
    box-shadow: 0 8px 24px rgba(139, 82, 7, 0.2);
    transition: var(--transition);
} 

.profile-card:hover .dp {
    transform: rotate(5deg) scale(1.05);
    box-shadow: 0 12px 30px rgba(139, 82, 7, 0.35);
}

.profile-details-text {
    text-align: left;
}

.profile-details-text h2 {
    font-size: 26px;
    font-weight: 800;
    color: var(--dark);
    margin: 0 0 6px 0;
    letter-spacing: -0.5px;
}

/* Redesigned email container */
.profile-email-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--light);
    color: var(--primary);
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 500;
    border: 1px solid var(--border-color);
}

/* Luxurious Logout Button */
.btn-logout { 
    display: inline-flex; 
    align-items: center;
    gap: 10px;
    background: var(--red); 
    color: var(--white); 
    padding: 12px 28px; 
    border-radius: var(--radius-sm); 
    text-decoration: none; 
    font-weight: 700; 
    font-size: 14px;
    transition: var(--transition);
    box-shadow: 0 6px 20px rgba(231, 76, 60, 0.2);
    border: 1px solid rgba(231, 76, 60, 0.1);
} 

.btn-logout:hover { 
    background: #c0392b; 
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(231, 76, 60, 0.35);
} 

/* Modern Grid Summary Stats with Warm Palette */ 
.summary-grid { 
    display: grid; 
    grid-template-columns: repeat(4, 1fr); 
    gap: 16px; 
    margin-bottom: 40px; 
} 
 
.stat-card { 
    background: var(--white); 
    padding: 24px; 
    border-radius: var(--radius-md); 
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow); 
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center; 
    position: relative;
    overflow: hidden;
    transition: var(--transition);
} 

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(139, 82, 7, 0.12);
    border-color: var(--accent);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: var(--primary);
    opacity: 0;
    transition: var(--transition);
}

.stat-card:hover::before {
    opacity: 1;
}

.stat-icon {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
    font-size: 22px;
    transition: var(--transition);
}

/* Warm Dynamic styling classes per card */
.stat-card.total { --primary: var(--primary); }
.stat-card.total .stat-icon { background: var(--secondary); color: var(--primary); }

.stat-card.stitching { --primary: var(--accent); }
.stat-card.stitching .stat-icon { background: #fff2e0; color: var(--accent); }

.stat-card.shopping { --primary: #ab7835; }
.stat-card.shopping .stat-icon { background: #fdf5ea; color: #ab7835; }

.stat-card.embroidery { --primary: var(--primary); }
.stat-card.embroidery .stat-icon { background: #faf0df; color: var(--primary); }

.stat-title {
    font-size: 13px;
    font-weight: 700;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 6px;
}

.stat-value {
    font-size: 30px;
    font-weight: 800;
    color: var(--dark);
    line-height: 1.2;
}
 
/* Orders Container & Header */
.orders-section { 
    margin-top: 45px; 
} 

.section-title-wrapper {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    border-bottom: 2px solid var(--border-color);
    padding-bottom: 12px;
}

.section-title {
    font-size: 22px;
    font-weight: 800;
    color: var(--dark);
    margin: 0;
    position: relative;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: -14px;
    left: 0;
    width: 60px;
    height: 3px;
    background: var(--primary);
}

.section-subtitle {
    font-size: 14px;
    color: #7c6e5c;
    font-weight: 500;
}

/* Beautiful Order Card */
.order-card { 
    background: var(--white); 
    padding: 24px; 
    border-radius: var(--radius-md); 
    margin-bottom: 24px; 
    box-shadow: var(--shadow); 
    border: 1px solid var(--border-color);
    transition: var(--transition);
    position: relative;
} 

.order-card:hover {
    box-shadow: 0 12px 30px rgba(139, 82, 7, 0.08);
    border-color: var(--secondary);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 20px;
    gap: 16px;
    flex-wrap: wrap;
}

/* Service Badges with Warm Palette */
.badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 14px;
    border-radius: 9999px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-stitching {
    background-color: #fdf5ea;
    color: var(--primary);
    border: 1px solid var(--secondary);
}

.badge-shopping {
    background-color: var(--light);
    color: var(--accent);
    border: 1px solid var(--secondary);
}

.badge-embroidery {
    background-color: #fcf4e8;
    color: #b25e0d;
    border: 1px solid var(--secondary);
}

.order-meta {
    font-size: 13px;
    color: #7c6e5c;
    font-weight: 500;
}

/* Order Details Grid */
.order-body {
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 20px;
    align-items: center;
    margin-bottom: 24px;
}

.product-img-wrapper {
    position: relative;
    border-radius: var(--radius-sm);
    overflow: hidden;
    border: 1px solid var(--border-color);
    background: var(--light);
    width: 110px;
    height: 110px;
}

.product-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.order-card:hover .product-img {
    transform: scale(1.05);
}

.product-details {
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.product-name {
    font-size: 19px;
    font-weight: 700;
    color: var(--dark);
    margin: 0 0 8px 0;
    line-height: 1.3;
}

.order-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 12px;
    font-size: 13px;
}

.info-item {
    color: #6b7280;
}

.info-item strong {
    color: var(--dark);
}

.price-tag {
    font-size: 15px;
    font-weight: 700;
    color: var(--primary);
    background-color: var(--secondary);
    padding: 2px 10px;
    border-radius: 4px;
    display: inline-block;
}

/* Requirement Block */
.requirement-box {
    background: #faf8f5;
    border-left: 4px solid var(--accent);
    padding: 12px 16px;
    border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
    margin: 16px 0;
    font-size: 13px;
    color: #4b3d2a;
    border-top: 1px solid var(--border-color);
    border-bottom: 1px solid var(--border-color);
    border-right: 1px solid var(--border-color);
}

.requirement-box-title {
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 4px;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Divider */
.card-divider {
    border: 0;
    border-top: 1px solid var(--border-color);
    margin: 20px 0;
}

/* Modern Status Stepper Timeline */
.timeline-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 18px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stepper-container {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    position: relative;
    padding: 10px 0;
}

/* Connection line between steps */
.stepper-line {
    position: absolute;
    top: 24px;
    left: 40px;
    right: 40px;
    height: 3px;
    background: var(--border-color);
    z-index: 1;
}

.stepper-line-progress {
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    background: var(--green);
    z-index: 1;
    transition: width 0.5s ease;
}

.step-node {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 2;
    flex: 1;
    text-align: center;
}

.step-bullet {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--white);
    border: 3px solid #ebd9c8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    color: #8a7a6a;
    font-weight: 700;
    transition: var(--transition);
}

.step-node.completed .step-bullet {
    background: var(--green);
    border-color: var(--green);
    color: var(--white);
    box-shadow: 0 0 10px rgba(39, 174, 96, 0.4);
}

.step-node.active .step-bullet {
    background: var(--white);
    border-color: var(--accent);
    color: var(--accent);
    box-shadow: 0 0 10px rgba(213, 122, 44, 0.4);
}

.step-label {
    margin-top: 10px;
    font-size: 12px;
    font-weight: 600;
    color: #8a7a6a;
    transition: var(--transition);
    max-width: 100px;
}

.step-node.completed .step-label {
    color: var(--green);
}

.step-node.active .step-label {
    color: var(--accent);
    font-weight: 700;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: var(--white);
    border-radius: var(--radius-md);
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow);
}

.empty-icon {
    font-size: 48px;
    color: var(--primary);
    margin-bottom: 16px;
    opacity: 0.6;
}

.empty-state h3 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 8px;
}

.empty-state p {
    color: #7c6e5c;
    font-size: 14px;
    max-width: 400px;
    margin: 0 auto;
}

/* Responsive Design */
@media (max-width: 768px) {
    .profile-banner-side {
        width: 100%;
        height: 10px;
    }
    
    .profile-info-main {
        padding: 24px;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .profile-identity {
        flex-direction: column;
        gap: 15px;
    }

    .profile-details-text {
        text-align: center;
    }

    .summary-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    
    .order-body {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .product-img-wrapper {
        margin: 0 auto;
    }
    
    .product-details {
        text-align: center;
    }
    
    .order-info-grid {
        justify-content: center;
    }
    
    .stepper-line {
        display: none;
    }
    
    .stepper-container {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
        padding-left: 20px;
    }
    
    .stepper-container::before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: 35px;
        width: 3px;
        background: var(--border-color);
    }
    
    .step-node {
        flex-direction: row;
        align-items: center;
        gap: 15px;
        text-align: left;
    }
    
    .step-label {
        margin-top: 0;
        max-width: none;
    }
}

@media (max-width: 480px) {
    .summary-grid {
        grid-template-columns: 1fr;
    }
}
</style> 
 
</head> 
 
<body> 
<?php include "navbar.php"; ?> 
 
<div class="dashboard-container">

    <!-- Redesigned Luxurious Profile Header Card -->
    <div class="profile-card"> 
        <div class="profile-banner-side">
            <div class="profile-banner-side-icon">
                <!-- Golden Crown / Premium SVG icon -->
                <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.98 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"></path>
                </svg>
            </div>
        </div>
        <div class="profile-info-main">
            <div class="profile-identity">
                <div class="dp"> 
                    <?php
                        $photoFsPath = __DIR__ . "/assets/images/users/" . ($user['photo'] ?? '');
                        if (!empty($user['photo']) && file_exists($photoFsPath)) {
                            echo '<img src="assets/images/users/' . htmlspecialchars($user['photo']) . '" alt="Profile Photo" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">';
                        } else {
                            echo htmlspecialchars($letter);
                        }
                    ?>
                </div> 
                <div class="profile-details-text">
                    <h2><?=htmlspecialchars($user['username'])?></h2> 
                    <div class="profile-email-badge">
                        <!-- Email Envelope Icon -->
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <?=htmlspecialchars($user['email'])?>
                    </div>
                </div>
            </div>
            <div>
                <a class="btn-logout" href="#edit-profile" onclick="document.getElementById('edit-profile-box').style.display='block';return false;" style="margin-right:8px;">
                    Edit Profile
                </a>
                <a class="btn-logout" href="logout.php"> 
                    <!-- SVG Logout Icon -->
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Logout 
                </a> 
            </div>
        </div>
    </div> 

    <!-- Edit Profile Form -->
    <div id="edit-profile-box" style="display:<?= ($profileError || $profileSuccess) ? 'block' : 'none' ?>; background:#fff; border-radius:14px; padding:20px; margin-bottom:20px; box-shadow:0 2px 10px rgba(0,0,0,0.06);">
        <h3 style="margin-bottom:14px;">Edit Profile</h3>

        <?php if ($profileError): ?>
            <div style="background:#ffe5e5;color:#d63031;border-left:5px solid #d63031;border-radius:10px;padding:10px 14px;margin-bottom:14px;font-weight:600;">
                <?= htmlspecialchars($profileError) ?>
            </div>
        <?php endif; ?>

        <?php if ($profileSuccess): ?>
            <div style="background:#e4f9e6;color:#1e8b3a;border-left:5px solid #1e8b3a;border-radius:10px;padding:10px 14px;margin-bottom:14px;font-weight:600;">
                <?= htmlspecialchars($profileSuccess) ?>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" style="display:grid;gap:12px;max-width:420px;">
            <?= csrf_field() ?>
            <input type="hidden" name="update_profile" value="1">

            <label>
                Name
                <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required style="width:100%;padding:8px;border-radius:8px;border:1px solid #ddd;">
            </label>

            <label>
                Mobile
                <input type="text" name="mobile" value="<?= htmlspecialchars($user['mobile'] ?? '') ?>" style="width:100%;padding:8px;border-radius:8px;border:1px solid #ddd;">
            </label>

            <label>
                City
                <input type="text" name="city" value="<?= htmlspecialchars($user['city'] ?? '') ?>" style="width:100%;padding:8px;border-radius:8px;border:1px solid #ddd;">
            </label>

            <label>
                Profile Photo
                <input type="file" name="photo" accept="image/jpeg,image/png,image/gif,image/webp" style="width:100%;padding:8px;border-radius:8px;border:1px solid #ddd;">
            </label>

            <button type="submit" class="btn-logout" style="justify-content:center;">Save Changes</button>
        </form>
    </div>
 
    <!-- Dashboard Stats Grid -->
    <div class="summary-grid"> 
        <div class="stat-card total">
            <div class="stat-icon">
                <!-- SVG Shopping Bag Icon -->
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
            </div>
            <div class="stat-title">Total Orders</div>
            <div class="stat-value"><?=$totalOrders?></div>
        </div> 
     
        <div class="stat-card stitching">
            <div class="stat-icon">
                <!-- SVG Scissors Icon / Stitching -->
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.121 14.121L19 19m-4.879-4.879l-1.414-1.414M12 12.001a3 3 0 11-6 0 3 3 0 016 0zm3.172-3.172L19 4M15.172 8.83l-1.414 1.414M12 12.001a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
            <div class="stat-title">Stitching</div>
            <div class="stat-value"><?=$stitchingCount?></div>
        </div> 
     
        <div class="stat-card shopping">
            <div class="stat-icon">
                <!-- SVG Shopping Cart Icon -->
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
            <div class="stat-title">Shopping</div>
            <div class="stat-value"><?=$shoppingCount?></div>
        </div> 
     
        <div class="stat-card embroidery">
            <div class="stat-icon">
                <!-- SVG Embroidery / Sparkles Icon -->
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                </svg>
            </div>
            <div class="stat-title">Embroidery</div>
            <div class="stat-value"><?=$embroideryCount?></div>
        </div> 
    </div> 
 
    <!-- Orders & Tracking List -->
    <div class="orders-section"> 
        <div class="section-title-wrapper">
            <h2 class="section-title">My Orders & Tracking</h2> 
            <span class="section-subtitle">Realtime updates of your design journey</span>
        </div>

        <?php 
        $has_orders = false; 
        while($row=$orders->fetchArray(SQLITE3_ASSOC)){ 
            $has_orders = true; 
            
            // Set dynamic service badge classes
            $badgeClass = 'badge-stitching';
            if($row['service'] == 'shopping') {
                $badgeClass = 'badge-shopping';
            } elseif($row['service'] == 'embroidery') {
                $badgeClass = 'badge-embroidery';
            }
        ?> 
        <div class="order-card"> 
            <!-- Order Header info -->
            <div class="order-header">
                <div>
                    <span class="badge <?=$badgeClass?>"><?=htmlspecialchars($row['service'])?></span>
                </div>
                <div class="order-meta">
                    <b>Placed on:</b> <?=htmlspecialchars($row['created_at'])?>
                </div>
            </div>

            <!-- Product and Info Grid -->
            <div class="order-body"> 
                <div class="product-img-wrapper"> 
                    <img class="product-img" src="assets/images/products/<?=htmlspecialchars($row['image'])?>" alt="<?=htmlspecialchars($row['name'])?>"> 
                </div> 
                <div class="product-details"> 
                    <h3 class="product-name"><?=htmlspecialchars($row['name'])?></h3> 
                    <div class="order-info-grid">
                        <div class="info-item">
                            <b>Order No:</b> <strong>#<?=htmlspecialchars($row['order_no'])?></strong>
                        </div>
                        <div class="info-item">
                            <b>Price:</b> <span class="price-tag">₹<?=number_format($row['price'], 2)?></span>
                        </div>
                    </div>
                </div> 
            </div> 

            <!-- Requirement description block if present -->
            <?php if (!empty($row['requirement'])): ?> 
                <div class="requirement-box">
                    <div class="requirement-box-title">Special Requirement</div>
                    <?=nl2br(htmlspecialchars($row['requirement'] ?? ''))?>
                </div> 
            <?php endif; ?> 

            <hr class="card-divider"> 

            <!-- Premium Visual Timeline/Stepper Tracker -->
            <div class="timeline-title">Status Tracking</div> 
            
            <?php 
            if($row['service'] == "stitching") { 
                $steps = stitchingSteps(); 
            } elseif($row['service'] == "shopping") { 
                $steps = shoppingSteps(); 
            } else { 
                $steps = embroiderySteps(); 
            } 
            
            $total_steps_count = count($steps);
            $current_step = intval($row['step']);
            
            // Calculate active step index (0-based) for line rendering
            $step_keys = array_keys($steps);
            $current_idx = 0;
            foreach($step_keys as $index => $key) {
                if ($current_step >= $key) {
                    $current_idx = $index;
                }
            }
            
            // Progress percentage for visual line
            $progress_percentage = 0;
            if ($total_steps_count > 1) {
                $progress_percentage = ($current_idx / ($total_steps_count - 1)) * 100;
            }
            ?> 
            
            <div class="stepper-container"> 
                <!-- Line indicator -->
                <div class="stepper-line">
                    <div class="stepper-line-progress" style="width: <?=$progress_percentage?>%;"></div>
                </div>
                
                <?php 
                $num = 1;
                foreach($steps as $no => $title) { 
                    $is_completed = ($current_step >= $no);
                    $is_active = ($current_step == $no);
                    
                    $node_class = '';
                    if ($is_completed) {
                        $node_class = 'completed';
                    } elseif ($is_active) {
                        $node_class = 'active';
                    }
                ?> 
                    <div class="step-node <?=$node_class?>">
                        <div class="step-bullet">
                            <?php if ($is_completed && !$is_active): ?>
                                <!-- Checkmark SVG -->
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                </svg>
                            <?php else: ?>
                                <?=$num?>
                            <?php endif; ?>
                        </div>
                        <div class="step-label"><?=htmlspecialchars($title)?></div>
                    </div> 
                <?php 
                    $num++;
                } 
                ?> 
            </div> 
        </div> 
        <?php 
        } 
        if (!$has_orders) { 
        ?>
            <!-- Modern Empty State UI -->
            <div class="empty-state">
                <div class="empty-icon">
                    <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.116 60.116 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"></path>
                    </svg>
                </div>
                <h3>No Orders Found</h3>
                <p>You have not placed any orders yet. Visit our shop or services to place your first order.</p>
            </div>
        <?php
        } 
        ?> 
    </div> 

</div>
 
</body> 
 
</html>
