<?php
session_start();
require_once 'config.php';

define('ADMIN_USER', 'ossiqn');
define('ADMIN_PASS', 'ossiqn123');

try {
    $db = db();

    $db->query("CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(100) NOT NULL
    )");

    $db->query("CREATE TABLE IF NOT EXISTS site_config (
        config_key VARCHAR(100) PRIMARY KEY,
        config_value TEXT
    )");

    $db->query("CREATE TABLE IF NOT EXISTS sliders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255),
        subtitle TEXT,
        image VARCHAR(500),
        button_text VARCHAR(100) DEFAULT 'Randevu Al',
        button_url VARCHAR(255) DEFAULT '#randevu',
        display_order INT DEFAULT 0,
        is_active TINYINT(1) DEFAULT 1
    )");

    $db->query("CREATE TABLE IF NOT EXISTS services (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255),
        description TEXT,
        icon VARCHAR(100) DEFAULT 'fa-wrench',
        price_info VARCHAR(100),
        display_order INT DEFAULT 0,
        is_active TINYINT(1) DEFAULT 1
    )");

    $db->query("CREATE TABLE IF NOT EXISTS gallery (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255),
        description TEXT,
        image VARCHAR(500),
        category VARCHAR(100),
        is_active TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $db->query("CREATE TABLE IF NOT EXISTS testimonials (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150),
        vehicle VARCHAR(100),
        comment TEXT,
        rating INT DEFAULT 5,
        is_active TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $db->query("CREATE TABLE IF NOT EXISTS brands (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        logo VARCHAR(500),
        display_order INT DEFAULT 0,
        is_active TINYINT(1) DEFAULT 1
    )");

    $db->query("CREATE TABLE IF NOT EXISTS stats (
        id INT AUTO_INCREMENT PRIMARY KEY,
        label VARCHAR(100),
        value VARCHAR(50),
        icon VARCHAR(100) DEFAULT 'fa-star',
        display_order INT DEFAULT 0,
        is_active TINYINT(1) DEFAULT 1
    )");

    $db->query("CREATE TABLE IF NOT EXISTS appointments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        phone VARCHAR(50) NOT NULL,
        email VARCHAR(150),
        vehicle VARCHAR(150),
        service_type VARCHAR(150),
        preferred_date DATE,
        message TEXT,
        status ENUM('beklemede', 'onaylandi', 'tamamlandi', 'iptal') DEFAULT 'beklemede',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

} catch(Exception $e) {
}

if (isset($_POST['do_login'])) {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    
    $stmt = db()->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->bind_param("s", $u);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();
    
    if ($admin && password_verify($p, $admin['password'])) {
        $_SESSION['admin'] = true;
        $_SESSION['admin_user'] = $admin['username'];
        header('Location: admin.php');
        exit;
    }
    
    if ($u === ADMIN_USER && $p === ADMIN_PASS) {
        $_SESSION['admin'] = true;
        $_SESSION['admin_user'] = ADMIN_USER;
        
        $hash = password_hash($p, PASSWORD_DEFAULT);
        $stmt2 = db()->prepare("INSERT INTO admins (username,password,email) VALUES (?,?,?) ON DUPLICATE KEY UPDATE password=VALUES(password)");
        $email = 'admin@ossiqnservis.com';
        $stmt2->bind_param("sss", $u, $hash, $email);
        $stmt2->execute();
        
        header('Location: admin.php');
        exit;
    }
    
    $login_error = true;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

$page = $_GET['p'] ?? 'dashboard';
$msg = '';

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    $page = 'login';
}

if ($_SESSION['admin'] ?? false) {

    if (isset($_POST['save_config'])) {
        foreach ($_POST as $k => $v) {
            if ($k === 'save_config') continue;
            $k = db()->real_escape_string($k);
            $v = db()->real_escape_string($v);
            db()->query("INSERT INTO site_config (config_key,config_value) VALUES ('$k','$v') ON DUPLICATE KEY UPDATE config_value='$v'");
        }
        $msg = 'success|Ayarlar kaydedildi.';
    }

    if (isset($_POST['save_slider'])) {
        $id = intval($_POST['id'] ?? 0);
        $title = $_POST['title'] ?? '';
        $subtitle = $_POST['subtitle'] ?? '';
        $image = $_POST['image'] ?? '';
        $btn_text = $_POST['button_text'] ?? 'Randevu Al';
        $btn_url = $_POST['button_url'] ?? '#randevu';
        $order = intval($_POST['display_order'] ?? 0);
        $active = intval($_POST['is_active'] ?? 1);
        
        if ($id > 0) {
            $stmt = db()->prepare("UPDATE sliders SET title=?,subtitle=?,image=?,button_text=?,button_url=?,display_order=?,is_active=? WHERE id=?");
            $stmt->bind_param("sssssiii", $title,$subtitle,$image,$btn_text,$btn_url,$order,$active,$id);
        } else {
            $stmt = db()->prepare("INSERT INTO sliders (title,subtitle,image,button_text,button_url,display_order,is_active) VALUES (?,?,?,?,?,?,?)");
            $stmt->bind_param("sssssii", $title,$subtitle,$image,$btn_text,$btn_url,$order,$active);
        }
        $stmt->execute();
        $msg = 'success|Slider kaydedildi.';
    }

    if (isset($_POST['save_service'])) {
        $id = intval($_POST['id'] ?? 0);
        $title = $_POST['title'] ?? '';
        $desc = $_POST['description'] ?? '';
        $icon = $_POST['icon'] ?? 'fa-wrench';
        $price = $_POST['price_info'] ?? '';
        $order = intval($_POST['display_order'] ?? 0);
        $active = intval($_POST['is_active'] ?? 1);
        
        if ($id > 0) {
            $stmt = db()->prepare("UPDATE services SET title=?,description=?,icon=?,price_info=?,display_order=?,is_active=? WHERE id=?");
            $stmt->bind_param("ssssiiii", $title,$desc,$icon,$price,$order,$active,$id);
        } else {
            $stmt = db()->prepare("INSERT INTO services (title,description,icon,price_info,display_order,is_active) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param("ssssii", $title,$desc,$icon,$price,$order,$active);
        }
        $stmt->execute();
        $msg = 'success|Hizmet kaydedildi.';
    }

    if (isset($_POST['save_gallery'])) {
        $id = intval($_POST['id'] ?? 0);
        $title = $_POST['title'] ?? '';
        $desc = $_POST['description'] ?? '';
        $image = $_POST['image'] ?? '';
        $cat = $_POST['category'] ?? '';
        $active = intval($_POST['is_active'] ?? 1);
        
        if ($id > 0) {
            $stmt = db()->prepare("UPDATE gallery SET title=?,description=?,image=?,category=?,is_active=? WHERE id=?");
            $stmt->bind_param("ssssi i", $title,$desc,$image,$cat,$active,$id);
        } else {
            $stmt = db()->prepare("INSERT INTO gallery (title,description,image,category,is_active) VALUES (?,?,?,?,?)");
            $stmt->bind_param("ssssi", $title,$desc,$image,$cat,$active);
        }
        $stmt->execute();
        $msg = 'success|Galeri görseli kaydedildi.';
    }

    if (isset($_POST['save_testimonial'])) {
        $id = intval($_POST['id'] ?? 0);
        $name = $_POST['name'] ?? '';
        $vehicle = $_POST['vehicle'] ?? '';
        $comment = $_POST['comment'] ?? '';
        $rating = intval($_POST['rating'] ?? 5);
        $active = intval($_POST['is_active'] ?? 1);
        
        if ($id > 0) {
            $stmt = db()->prepare("UPDATE testimonials SET name=?,vehicle=?,comment=?,rating=?,is_active=? WHERE id=?");
            $stmt->bind_param("sssiii", $name,$vehicle,$comment,$rating,$active,$id);
        } else {
            $stmt = db()->prepare("INSERT INTO testimonials (name,vehicle,comment,rating,is_active) VALUES (?,?,?,?,?)");
            $stmt->bind_param("sssii", $name,$vehicle,$comment,$rating,$active);
        }
        $stmt->execute();
        $msg = 'success|Yorum kaydedildi.';
    }

    if (isset($_POST['save_brand'])) {
        $id = intval($_POST['id'] ?? 0);
        $name = $_POST['name'] ?? '';
        $logo = $_POST['logo'] ?? '';
        $order = intval($_POST['display_order'] ?? 0);
        $active = intval($_POST['is_active'] ?? 1);
        
        if ($id > 0) {
            $stmt = db()->prepare("UPDATE brands SET name=?,logo=?,display_order=?,is_active=? WHERE id=?");
            $stmt->bind_param("ssiii", $name,$logo,$order,$active,$id);
        } else {
            $stmt = db()->prepare("INSERT INTO brands (name,logo,display_order,is_active) VALUES (?,?,?,?)");
            $stmt->bind_param("ssii", $name,$logo,$order,$active);
        }
        $stmt->execute();
        $msg = 'success|Marka kaydedildi.';
    }

    if (isset($_POST['save_stat'])) {
        $id = intval($_POST['id'] ?? 0);
        $label = $_POST['label'] ?? '';
        $value = $_POST['value'] ?? '';
        $icon = $_POST['icon'] ?? 'fa-star';
        $order = intval($_POST['display_order'] ?? 0);
        $active = intval($_POST['is_active'] ?? 1);
        
        if ($id > 0) {
            $stmt = db()->prepare("UPDATE stats SET label=?,value=?,icon=?,display_order=?,is_active=? WHERE id=?");
            $stmt->bind_param("sssiii", $label,$value,$icon,$order,$active,$id);
        } else {
            $stmt = db()->prepare("INSERT INTO stats (label,value,icon,display_order,is_active) VALUES (?,?,?,?,?)");
            $stmt->bind_param("sssii", $label,$value,$icon,$order,$active);
        }
        $stmt->execute();
        $msg = 'success|İstatistik kaydedildi.';
    }

    if (isset($_POST['update_appointment'])) {
        $id = intval($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'beklemede';
        $stmt = db()->prepare("UPDATE appointments SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $msg = 'success|Randevu güncellendi.';
    }

    if (isset($_GET['del'])) {
        $table_map = [
            'slider' => 'sliders',
            'service' => 'services',
            'gallery' => 'gallery',
            'testimonial' => 'testimonials',
            'brand' => 'brands',
            'stat' => 'stats',
            'appointment' => 'appointments'
        ];
        $type = $_GET['del'];
        $id = intval($_GET['id'] ?? 0);
        if (isset($table_map[$type]) && $id > 0) {
            db()->query("DELETE FROM {$table_map[$type]} WHERE id=$id");
            $msg = 'success|Kayıt silindi.';
        }
        header("Location: admin.php?p=$page");
        exit;
    }
}

$counts = [];
if ($_SESSION['admin'] ?? false) {
    $counts['sliders'] = db()->query("SELECT COUNT(*) FROM sliders")->fetch_row()[0] ?? 0;
    $counts['services'] = db()->query("SELECT COUNT(*) FROM services")->fetch_row()[0] ?? 0;
    $counts['gallery'] = db()->query("SELECT COUNT(*) FROM gallery")->fetch_row()[0] ?? 0;
    $counts['testimonials'] = db()->query("SELECT COUNT(*) FROM testimonials")->fetch_row()[0] ?? 0;
    $counts['brands'] = db()->query("SELECT COUNT(*) FROM brands")->fetch_row()[0] ?? 0;
    $counts['appointments'] = db()->query("SELECT COUNT(*) FROM appointments WHERE status='beklemede'")->fetch_row()[0] ?? 0;
}

function msgBox($msg) {
    if (!$msg) return '';
    [$type, $text] = explode('|', $msg, 2);
    $cls = $type === 'success' ? 'alert-ok' : 'alert-er';
    $ico = $type === 'success' ? 'check-circle' : 'exclamation-circle';
    return "<div class='alert $cls'><i class='fas fa-$ico'></i> $text</div>";
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Panel | <?php echo cfg('site_name','Oto Servis'); ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{
    --gold:#b8860b;--gold-light:#d4a017;--gold-pale:#fdf8ec;
    --dark:#0a0a0a;--dark2:#111;--dark3:#1a1a1a;
    --sidebar-w:260px;--header-h:64px;
    --white:#fff;--light:#f7f7f8;--light2:#eeeef0;
    --text:#1a1a1a;--text-mid:#4a4a4a;--text-light:#888;
    --border:#e4e4e7;--border-dark:rgba(255,255,255,.06);
    --r:6px;--r-md:10px;--r-lg:14px;
    --shadow:0 4px 20px rgba(0,0,0,.06);
    --success:#16a34a;--danger:#dc2626;--warning:#d97706;--info:#2563eb;
}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Inter',sans-serif;background:var(--light);color:var(--text);min-height:100vh}
a{text-decoration:none;color:inherit}
img{max-width:100%}

.login-wrap{min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--dark) 0%,var(--dark3) 100%);padding:20px}
.login-card{background:var(--white);border-radius:var(--r-lg);padding:48px 42px;width:100%;max-width:440px;box-shadow:0 25px 80px rgba(0,0,0,.35)}
.login-logo{text-align:center;margin-bottom:32px}
.login-logo-icon{width:60px;height:60px;background:var(--dark);border-radius:var(--r-md);display:flex;align-items:center;justify-content:center;margin:0 auto 14px}
.login-logo-icon i{color:var(--gold);font-size:1.7rem}
.login-logo h1{font-size:1.3rem;font-weight:800;color:var(--dark)}
.login-logo p{font-size:.78rem;color:var(--text-light);margin-top:4px}
.form-group{margin-bottom:16px}
.form-label{display:block;font-size:.75rem;font-weight:600;color:var(--text-mid);margin-bottom:6px;letter-spacing:.3px}
.form-input{width:100%;padding:11px 14px;border:1.5px solid var(--border);border-radius:var(--r);font-size:.88rem;font-family:inherit;color:var(--text);transition:border-color .3s}
.form-input:focus{outline:none;border-color:var(--gold)}
.btn-login{width:100%;padding:12px;background:var(--dark);color:var(--white);border:none;border-radius:var(--r);font-size:.88rem;font-weight:700;cursor:pointer;font-family:inherit;transition:all .3s;margin-top:6px}
.btn-login:hover{background:var(--gold)}
.login-err{background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:11px 14px;border-radius:var(--r);font-size:.82rem;margin-bottom:16px;display:flex;align-items:center;gap:8px}

.layout{display:flex;min-height:100vh}
.sidebar{width:var(--sidebar-w);background:var(--dark);position:fixed;top:0;left:0;height:100vh;display:flex;flex-direction:column;z-index:100;overflow-y:auto}
.sidebar::-webkit-scrollbar{width:3px}.sidebar::-webkit-scrollbar-track{background:transparent}.sidebar::-webkit-scrollbar-thumb{background:rgba(255,255,255,.1);border-radius:2px}
.sidebar-logo{padding:22px 22px 16px;border-bottom:1px solid var(--border-dark)}
.sidebar-logo-inner{display:flex;align-items:center;gap:12px}
.sl-icon{width:40px;height:40px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:var(--r-md);display:flex;align-items:center;justify-content:center}
.sl-icon i{color:var(--gold);font-size:1.1rem}
.sl-text h2{font-size:.95rem;font-weight:700;color:var(--white)}
.sl-text p{font-size:.62rem;color:rgba(255,255,255,.35);letter-spacing:1px;text-transform:uppercase;margin-top:1px}
.sidebar-nav{padding:16px 14px;flex:1}
.nav-section-label{font-size:.62rem;font-weight:700;letter-spacing:2px;color:rgba(255,255,255,.25);text-transform:uppercase;padding:0 10px;margin-bottom:6px;margin-top:16px}
.nav-section-label:first-child{margin-top:0}
.nav-item{display:flex;align-items:center;gap:11px;padding:10px 12px;border-radius:var(--r);color:rgba(255,255,255,.55);font-size:.82rem;font-weight:500;transition:all .3s;margin-bottom:2px;position:relative}
.nav-item:hover{background:rgba(255,255,255,.06);color:rgba(255,255,255,.9)}
.nav-item.active{background:rgba(184,134,11,.15);color:var(--gold-light);border-left:3px solid var(--gold)}
.nav-item i{width:18px;font-size:.88rem;text-align:center;flex-shrink:0}
.nav-badge{margin-left:auto;background:var(--danger);color:#fff;font-size:.65rem;font-weight:700;padding:2px 7px;border-radius:10px}
.sidebar-footer{padding:14px;border-top:1px solid var(--border-dark)}
.sf-user{display:flex;align-items:center;gap:10px;padding:10px;background:rgba(255,255,255,.04);border-radius:var(--r-md);margin-bottom:10px}
.sf-av{width:34px;height:34px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:.85rem;font-weight:700;flex-shrink:0}
.sf-info h4{font-size:.8rem;color:var(--white);font-weight:600}
.sf-info p{font-size:.68rem;color:rgba(255,255,255,.4)}
.btn-logout{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;padding:9px;background:rgba(220,38,38,.12);border:1px solid rgba(220,38,38,.2);color:rgba(255,100,100,.8);border-radius:var(--r);font-size:.78rem;font-weight:600;cursor:pointer;transition:all .3s;text-decoration:none;font-family:inherit}
.btn-logout:hover{background:rgba(220,38,38,.2);color:#fff}

.main{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column}
.top-header{height:var(--header-h);background:var(--white);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 28px;position:sticky;top:0;z-index:50;box-shadow:var(--shadow)}
.page-title{font-size:1rem;font-weight:700;color:var(--dark)}
.page-breadcrumb{font-size:.75rem;color:var(--text-light);margin-top:1px}
.header-right{display:flex;align-items:center;gap:12px}
.header-site-btn{display:flex;align-items:center;gap:7px;padding:8px 16px;background:var(--gold-pale);border:1px solid rgba(184,134,11,.2);border-radius:var(--r);color:var(--gold);font-size:.78rem;font-weight:600;transition:all .3s}
.header-site-btn:hover{background:var(--gold);color:var(--white);border-color:var(--gold)}

.content{padding:24px 28px;flex:1}

.dash-cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;margin-bottom:28px}
.dc{background:var(--white);border:1px solid var(--border);border-radius:var(--r-md);padding:22px;display:flex;align-items:center;gap:16px;transition:all .3s;cursor:pointer}
.dc:hover{border-color:var(--gold);box-shadow:var(--shadow);transform:translateY(-2px)}
.dc-ico{width:48px;height:48px;border-radius:var(--r-md);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
.dc-ico.blue{background:#dbeafe;color:#2563eb}
.dc-ico.gold{background:var(--gold-pale);color:var(--gold)}
.dc-ico.green{background:#dcfce7;color:#16a34a}
.dc-ico.purple{background:#f3e8ff;color:#7c3aed}
.dc-ico.red{background:#fee2e2;color:#dc2626}
.dc-ico.cyan{background:#cffafe;color:#0891b2}
.dc-val{font-size:1.8rem;font-weight:800;color:var(--dark);line-height:1}
.dc-lbl{font-size:.75rem;color:var(--text-light);font-weight:500;margin-top:3px}

.card{background:var(--white);border:1px solid var(--border);border-radius:var(--r-md);overflow:hidden;margin-bottom:20px}
.card-head{display:flex;justify-content:space-between;align-items:center;padding:18px 22px;border-bottom:1px solid var(--border)}
.card-head h3{font-size:.92rem;font-weight:700;color:var(--dark);display:flex;align-items:center;gap:8px}
.card-head h3 i{color:var(--gold)}
.card-body{padding:22px}

.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:.82rem}
table th{padding:10px 14px;background:var(--light);font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-mid);text-align:left;border-bottom:1px solid var(--border)}
table td{padding:11px 14px;border-bottom:1px solid var(--light2);vertical-align:middle;color:var(--text)}
table tr:last-child td{border-bottom:none}
table tr:hover td{background:rgba(184,134,11,.03)}
.td-img{width:50px;height:40px;object-fit:cover;border-radius:var(--r);border:1px solid var(--border)}
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:12px;font-size:.7rem;font-weight:700}
.badge-green{background:#dcfce7;color:#15803d}
.badge-red{background:#fee2e2;color:#b91c1c}
.badge-gold{background:var(--gold-pale);color:var(--gold-dark)}
.badge-blue{background:#dbeafe;color:#1d4ed8}
.badge-orange{background:#fff7ed;color:#c2410c}

.btn{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:var(--r);font-size:.78rem;font-weight:600;cursor:pointer;border:none;font-family:inherit;transition:all .3s}
.btn-primary{background:var(--dark);color:var(--white)}
.btn-primary:hover{background:var(--gold)}
.btn-gold{background:var(--gold);color:var(--white)}
.btn-gold:hover{background:var(--gold-dark)}
.btn-sm{padding:5px 10px;font-size:.72rem}
.btn-danger{background:#fee2e2;color:#dc2626;border:1px solid #fecaca}
.btn-danger:hover{background:#dc2626;color:#fff;border-color:#dc2626}
.btn-success{background:#dcfce7;color:#16a34a;border:1px solid #bbf7d0}
.btn-success:hover{background:#16a34a;color:#fff}
.btn-edit{background:#dbeafe;color:#2563eb;border:1px solid #bfdbfe}
.btn-edit:hover{background:#2563eb;color:#fff}
.btn-actions{display:flex;gap:6px;flex-wrap:wrap}

.modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:1000;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(4px)}
.modal.open{display:flex}
.modal-box{background:var(--white);border-radius:var(--r-lg);width:100%;max-width:680px;max-height:90vh;overflow-y:auto;box-shadow:0 25px 80px rgba(0,0,0,.3)}
.modal-head{display:flex;justify-content:space-between;align-items:center;padding:20px 24px;border-bottom:1px solid var(--border);position:sticky;top:0;background:var(--white);z-index:1}
.modal-head h3{font-size:.95rem;font-weight:700;color:var(--dark)}
.modal-close{width:32px;height:32px;background:var(--light2);border:none;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.85rem;color:var(--text-light);transition:all .3s}
.modal-close:hover{background:var(--danger);color:var(--white)}
.modal-body{padding:24px}
.modal-foot{padding:16px 24px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;gap:10px;position:sticky;bottom:0;background:var(--white)}

.fg{margin-bottom:16px}
.fg-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.flbl{display:block;font-size:.74rem;font-weight:600;color:var(--text-mid);margin-bottom:6px;letter-spacing:.3px}
.finput{width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:var(--r);font-size:.85rem;font-family:inherit;color:var(--text);transition:border-color .3s;background:var(--white)}
.finput:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px rgba(184,134,11,.1)}
textarea.finput{min-height:90px;resize:vertical}
select.finput{cursor:pointer}
.finput-sm{padding:7px 11px;font-size:.8rem}

.alert{display:flex;align-items:center;gap:9px;padding:12px 16px;border-radius:var(--r-md);font-size:.84rem;font-weight:600;margin-bottom:16px}
.alert-ok{background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d}
.alert-er{background:#fef2f2;border:1px solid #fecaca;color:#b91c1c}

.icon-preview{display:inline-flex;align-items:center;gap:10px;margin-top:8px;padding:8px 14px;background:var(--light);border-radius:var(--r);font-size:.82rem;color:var(--text-mid)}
.icon-preview i{color:var(--gold);font-size:1.1rem}

.img-preview{max-width:200px;max-height:120px;object-fit:cover;border-radius:var(--r);border:1px solid var(--border);margin-top:8px}

.star-select{display:flex;gap:4px;margin-top:6px}
.star-select input[type=radio]{display:none}
.star-select label{font-size:1.4rem;color:var(--light2);cursor:pointer;transition:color .2s}
.star-select input:checked~label,.star-select label:hover,.star-select label:hover~label{color:var(--gold)}
.star-select{flex-direction:row-reverse;justify-content:flex-end}

.appt-status select{padding:5px 10px;border:1.5px solid var(--border);border-radius:var(--r);font-size:.78rem;font-family:inherit;cursor:pointer}

@media(max-width:768px){
    .sidebar{transform:translateX(-100%);transition:transform .3s}.sidebar.open{transform:translateX(0)}
    .main{margin-left:0}
    .content{padding:16px}
    .top-header{padding:0 16px}
    .dash-cards{grid-template-columns:1fr 1fr}
    .fg-row{grid-template-columns:1fr}
}
</style>
</head>
<body>

<?php if ($page === 'login'): ?>
<div class="login-wrap">
    <div class="login-card">
        <div class="login-logo">
            <div class="login-logo-icon"><i class="fas fa-car-side"></i></div>
            <h1><?php echo cfg('site_name','Oto Servis'); ?></h1>
            <p>Yönetim Paneli</p>
        </div>
        <?php if (isset($login_error)): ?>
        <div class="login-err"><i class="fas fa-exclamation-circle"></i> Kullanıcı adı veya şifre hatalı.</div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Kullanıcı Adı</label>
                <input type="text" name="username" class="form-input" placeholder="ossiqn" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label">Şifre</label>
                <input type="password" name="password" class="form-input" placeholder="••••••••" required>
            </div>
            <button type="submit" name="do_login" class="btn-login"><i class="fas fa-sign-in-alt"></i> Giriş Yap</button>
        </form>
    </div>
</div>

<?php else: ?>

<div class="layout">
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="sidebar-logo-inner">
            <div class="sl-icon"><i class="fas fa-car-side"></i></div>
            <div class="sl-text"><h2><?php echo cfg('site_name','Oto Servis'); ?></h2><p>Admin Panel</p></div>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-label">Genel</div>
        <a href="admin.php?p=dashboard" class="nav-item <?php echo $page==='dashboard'?'active':''; ?>"><i class="fas fa-gauge-high"></i> Dashboard</a>
        <a href="admin.php?p=settings" class="nav-item <?php echo $page==='settings'?'active':''; ?>"><i class="fas fa-sliders"></i> Site Ayarları</a>
        
        <div class="nav-section-label">İçerik</div>
        <a href="admin.php?p=sliders" class="nav-item <?php echo $page==='sliders'?'active':''; ?>"><i class="fas fa-images"></i> Slider Yönetimi</a>
        <a href="admin.php?p=services" class="nav-item <?php echo $page==='services'?'active':''; ?>"><i class="fas fa-wrench"></i> Hizmetler</a>
        <a href="admin.php?p=gallery" class="nav-item <?php echo $page==='gallery'?'active':''; ?>"><i class="fas fa-photo-film"></i> Galeri</a>
        <a href="admin.php?p=testimonials" class="nav-item <?php echo $page==='testimonials'?'active':''; ?>"><i class="fas fa-star"></i> Yorumlar</a>
        <a href="admin.php?p=brands" class="nav-item <?php echo $page==='brands'?'active':''; ?>"><i class="fas fa-car"></i> Markalar</a>
        <a href="admin.php?p=stats" class="nav-item <?php echo $page==='stats'?'active':''; ?>"><i class="fas fa-chart-bar"></i> İstatistikler</a>
        
        <div class="nav-section-label">Müşteri</div>
        <a href="admin.php?p=appointments" class="nav-item <?php echo $page==='appointments'?'active':''; ?>">
            <i class="fas fa-calendar-check"></i> Randevular
            <?php if ($counts['appointments'] > 0): ?><span class="nav-badge"><?php echo $counts['appointments']; ?></span><?php endif; ?>
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="sf-user">
            <div class="sf-av"><?php echo strtoupper(substr($_SESSION['admin_user']??'A',0,1)); ?></div>
            <div class="sf-info"><h4><?php echo htmlspecialchars($_SESSION['admin_user']??'Admin'); ?></h4><p>Yönetici</p></div>
        </div>
        <a href="admin.php?logout=1" class="btn-logout"><i class="fas fa-right-from-bracket"></i> Çıkış Yap</a>
    </div>
</aside>

<main class="main">
    <header class="top-header">
        <div>
            <div class="page-title">
                <?php
                $titles = ['dashboard'=>'Dashboard','settings'=>'Site Ayarları','sliders'=>'Slider Yönetimi','services'=>'Hizmetler','gallery'=>'Galeri','testimonials'=>'Yorumlar','brands'=>'Markalar','stats'=>'İstatistikler','appointments'=>'Randevular'];
                echo $titles[$page] ?? 'Yönetim Paneli';
                ?>
            </div>
            <div class="page-breadcrumb">Anasayfa › <?php echo $titles[$page] ?? ''; ?></div>
        </div>
        <div class="header-right">
            <a href="index.php" target="_blank" class="header-site-btn"><i class="fas fa-external-link-alt"></i> Siteyi Görüntüle</a>
        </div>
    </header>

    <div class="content">
        <?php echo msgBox($msg); ?>

        <?php if ($page === 'dashboard'): ?>
        <div class="dash-cards">
            <div class="dc" onclick="location.href='admin.php?p=sliders'"><div class="dc-ico blue"><i class="fas fa-images"></i></div><div><div class="dc-val"><?php echo $counts['sliders']; ?></div><div class="dc-lbl">Slider</div></div></div>
            <div class="dc" onclick="location.href='admin.php?p=services'"><div class="dc-ico gold"><i class="fas fa-wrench"></i></div><div><div class="dc-val"><?php echo $counts['services']; ?></div><div class="dc-lbl">Hizmet</div></div></div>
            <div class="dc" onclick="location.href='admin.php?p=gallery'"><div class="dc-ico green"><i class="fas fa-photo-film"></i></div><div><div class="dc-val"><?php echo $counts['gallery']; ?></div><div class="dc-lbl">Galeri</div></div></div>
            <div class="dc" onclick="location.href='admin.php?p=testimonials'"><div class="dc-ico purple"><i class="fas fa-star"></i></div><div><div class="dc-val"><?php echo $counts['testimonials']; ?></div><div class="dc-lbl">Yorum</div></div></div>
            <div class="dc" onclick="location.href='admin.php?p=brands'"><div class="dc-ico cyan"><i class="fas fa-car"></i></div><div><div class="dc-val"><?php echo $counts['brands']; ?></div><div class="dc-lbl">Marka</div></div></div>
            <div class="dc" onclick="location.href='admin.php?p=appointments'"><div class="dc-ico red"><i class="fas fa-calendar-check"></i></div><div><div class="dc-val"><?php echo $counts['appointments']; ?></div><div class="dc-lbl">Bekleyen Randevu</div></div></div>
        </div>

        <div class="card">
            <div class="card-head"><h3><i class="fas fa-clock"></i> Son Randevular</h3><a href="admin.php?p=appointments" class="btn btn-sm btn-gold">Tümünü Gör</a></div>
            <div class="card-body" style="padding:0">
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Ad Soyad</th><th>Telefon</th><th>Araç</th><th>Hizmet</th><th>Tarih</th><th>Durum</th></tr></thead>
                        <tbody>
                        <?php
                        $appts = db()->query("SELECT * FROM appointments ORDER BY created_at DESC LIMIT 8")->fetch_all(MYSQLI_ASSOC);
                        foreach ($appts as $a):
                        $badges = ['beklemede'=>'badge-orange','onaylandi'=>'badge-blue','tamamlandi'=>'badge-green','iptal'=>'badge-red'];
                        $labels = ['beklemede'=>'Beklemede','onaylandi'=>'Onaylandı','tamamlandi'=>'Tamamlandı','iptal'=>'İptal'];
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($a['name']); ?></td>
                            <td><a href="tel:<?php echo $a['phone']; ?>"><?php echo htmlspecialchars($a['phone']); ?></a></td>
                            <td><?php echo htmlspecialchars($a['vehicle'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($a['service_type'] ?? '-'); ?></td>
                            <td><?php echo $a['preferred_date'] ? date('d.m.Y',strtotime($a['preferred_date'])) : date('d.m.Y',strtotime($a['created_at'])); ?></td>
                            <td><span class="badge <?php echo $badges[$a['status']] ?? 'badge-gold'; ?>"><?php echo $labels[$a['status']] ?? $a['status']; ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php elseif ($page === 'settings'): ?>
        <form method="POST">
            <div class="card">
                <div class="card-head"><h3><i class="fas fa-building"></i> Firma Bilgileri</h3></div>
                <div class="card-body">
                    <div class="fg-row">
                        <div class="fg"><label class="flbl">Site Adı</label><input type="text" name="site_name" class="finput" value="<?php echo htmlspecialchars(cfg('site_name')); ?>"></div>
                        <div class="fg"><label class="flbl">Slogan</label><input type="text" name="site_slogan" class="finput" value="<?php echo htmlspecialchars(cfg('site_slogan')); ?>"></div>
                        <div class="fg"><label class="flbl">Telefon 1</label><input type="text" name="site_phone" class="finput" value="<?php echo htmlspecialchars(cfg('site_phone')); ?>"></div>
                        <div class="fg"><label class="flbl">Telefon 2</label><input type="text" name="site_phone2" class="finput" value="<?php echo htmlspecialchars(cfg('site_phone2')); ?>"></div>
                        <div class="fg"><label class="flbl">E-posta</label><input type="email" name="site_email" class="finput" value="<?php echo htmlspecialchars(cfg('site_email')); ?>"></div>
                        <div class="fg"><label class="flbl">WhatsApp (Numara)</label><input type="text" name="site_whatsapp" class="finput" value="<?php echo htmlspecialchars(cfg('site_whatsapp')); ?>" placeholder="905551234567"></div>
                        <div class="fg" style="grid-column:1/-1"><label class="flbl">Adres</label><input type="text" name="site_address" class="finput" value="<?php echo htmlspecialchars(cfg('site_address')); ?>"></div>
                        <div class="fg"><label class="flbl">Çalışma Saatleri</label><input type="text" name="site_working_hours" class="finput" value="<?php echo htmlspecialchars(cfg('site_working_hours')); ?>"></div>
                        <div class="fg"><label class="flbl">Pazar Saatleri</label><input type="text" name="site_sunday" class="finput" value="<?php echo htmlspecialchars(cfg('site_sunday')); ?>"></div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-head"><h3><i class="fas fa-share-nodes"></i> Sosyal Medya</h3></div>
                <div class="card-body">
                    <div class="fg-row">
                        <div class="fg"><label class="flbl"><i class="fab fa-instagram" style="color:#e1306c"></i> Instagram URL</label><input type="url" name="site_instagram" class="finput" value="<?php echo htmlspecialchars(cfg('site_instagram')); ?>"></div>
                        <div class="fg"><label class="flbl"><i class="fab fa-facebook" style="color:#1877f2"></i> Facebook URL</label><input type="url" name="site_facebook" class="finput" value="<?php echo htmlspecialchars(cfg('site_facebook')); ?>"></div>
                        <div class="fg"><label class="flbl"><i class="fab fa-youtube" style="color:#ff0000"></i> YouTube URL</label><input type="url" name="site_youtube" class="finput" value="<?php echo htmlspecialchars(cfg('site_youtube')); ?>"></div>
                        <div class="fg"><label class="flbl"><i class="fab fa-twitter" style="color:#1da1f2"></i> Twitter URL</label><input type="url" name="site_twitter" class="finput" value="<?php echo htmlspecialchars(cfg('site_twitter')); ?>"></div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-head"><h3><i class="fas fa-circle-info"></i> Hakkımızda</h3></div>
                <div class="card-body">
                    <div class="fg"><label class="flbl">Başlık</label><input type="text" name="site_about_title" class="finput" value="<?php echo htmlspecialchars(cfg('site_about_title')); ?>"></div>
                    <div class="fg"><label class="flbl">Metin</label><textarea name="site_about_text" class="finput"><?php echo htmlspecialchars(cfg('site_about_text')); ?></textarea></div>
                    <div class="fg"><label class="flbl">Görsel URL</label><input type="url" name="site_about_image" class="finput" value="<?php echo htmlspecialchars(cfg('site_about_image')); ?>"><img src="<?php echo cfg('site_about_image'); ?>" class="img-preview" onerror="this.style.display='none'"></div>
                </div>
            </div>
            <div class="card">
                <div class="card-head"><h3><i class="fas fa-map-location-dot"></i> Harita & SEO</h3></div>
                <div class="card-body">
                    <div class="fg"><label class="flbl">Google Maps Linki</label><input type="url" name="site_maps" class="finput" value="<?php echo htmlspecialchars(cfg('site_maps')); ?>"></div>
                    <div class="fg"><label class="flbl">Google Maps Embed URL</label><input type="url" name="site_maps_embed" class="finput" value="<?php echo htmlspecialchars(cfg('site_maps_embed')); ?>" placeholder="https://maps.google.com/maps?q=...&output=embed"></div>
                    <div class="fg"><label class="flbl">Meta Açıklama</label><textarea name="meta_description" class="finput" style="min-height:70px"><?php echo htmlspecialchars(cfg('meta_description')); ?></textarea></div>
                    <div class="fg"><label class="flbl">Meta Anahtar Kelimeler</label><input type="text" name="meta_keywords" class="finput" value="<?php echo htmlspecialchars(cfg('meta_keywords')); ?>"></div>
                </div>
            </div>
            <button type="submit" name="save_config" class="btn btn-gold" style="padding:12px 30px;font-size:.88rem"><i class="fas fa-floppy-disk"></i> Ayarları Kaydet</button>
        </form>

        <?php elseif ($page === 'sliders'): ?>
        <div class="card">
            <div class="card-head"><h3><i class="fas fa-images"></i> Slider Listesi</h3><button class="btn btn-gold btn-sm" onclick="openModal('sliderModal')"><i class="fas fa-plus"></i> Yeni Slider</button></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Görsel</th><th>Başlık</th><th>Alt Başlık</th><th>Sıra</th><th>Durum</th><th>İşlem</th></tr></thead>
                    <tbody>
                    <?php $rows = db()->query("SELECT * FROM sliders ORDER BY display_order ASC")->fetch_all(MYSQLI_ASSOC); foreach ($rows as $r): ?>
                    <tr>
                        <td><img src="<?php echo htmlspecialchars($r['image']); ?>" class="td-img" onerror="this.style.opacity=.3"></td>
                        <td><?php echo htmlspecialchars($r['title']); ?></td>
                        <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?php echo htmlspecialchars($r['subtitle']); ?></td>
                        <td><?php echo $r['display_order']; ?></td>
                        <td><span class="badge <?php echo $r['is_active']?'badge-green':'badge-red'; ?>"><?php echo $r['is_active']?'Aktif':'Pasif'; ?></span></td>
                        <td><div class="btn-actions">
                            <button class="btn btn-sm btn-edit" onclick="editSlider(<?php echo htmlspecialchars(json_encode($r,JSON_UNESCAPED_UNICODE)); ?>)"><i class="fas fa-pen"></i></button>
                            <a href="admin.php?p=sliders&del=slider&id=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Silmek istediğinizden emin misiniz?')"><i class="fas fa-trash"></i></a>
                        </div></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal" id="sliderModal">
            <div class="modal-box">
                <div class="modal-head"><h3 id="sliderModalTitle">Yeni Slider</h3><button class="modal-close" onclick="closeModal('sliderModal')"><i class="fas fa-times"></i></button></div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="s_id" value="0">
                        <div class="fg"><label class="flbl">Başlık</label><input type="text" name="title" id="s_title" class="finput" required></div>
                        <div class="fg"><label class="flbl">Alt Başlık</label><textarea name="subtitle" id="s_subtitle" class="finput"></textarea></div>
                        <div class="fg"><label class="flbl">Görsel URL</label><input type="url" name="image" id="s_image" class="finput" oninput="document.getElementById('s_img_prev').src=this.value"><img id="s_img_prev" src="" class="img-preview" onerror="this.style.display='none'" onload="this.style.display='block'"></div>
                        <div class="fg-row">
                            <div class="fg"><label class="flbl">Buton Metni</label><input type="text" name="button_text" id="s_btn_text" class="finput" value="Randevu Al"></div>
                            <div class="fg"><label class="flbl">Buton URL</label><input type="text" name="button_url" id="s_btn_url" class="finput" value="#randevu"></div>
                            <div class="fg"><label class="flbl">Sıra</label><input type="number" name="display_order" id="s_order" class="finput" value="0"></div>
                            <div class="fg"><label class="flbl">Durum</label><select name="is_active" id="s_active" class="finput"><option value="1">Aktif</option><option value="0">Pasif</option></select></div>
                        </div>
                    </div>
                    <div class="modal-foot"><button type="button" class="btn" onclick="closeModal('sliderModal')">İptal</button><button type="submit" name="save_slider" class="btn btn-gold"><i class="fas fa-floppy-disk"></i> Kaydet</button></div>
                </form>
            </div>
        </div>

        <?php elseif ($page === 'services'): ?>
        <div class="card">
            <div class="card-head"><h3><i class="fas fa-wrench"></i> Hizmet Listesi</h3><button class="btn btn-gold btn-sm" onclick="openModal('svcModal')"><i class="fas fa-plus"></i> Yeni Hizmet</button></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>İkon</th><th>Başlık</th><th>Fiyat</th><th>Sıra</th><th>Durum</th><th>İşlem</th></tr></thead>
                    <tbody>
                    <?php $rows = db()->query("SELECT * FROM services ORDER BY display_order ASC")->fetch_all(MYSQLI_ASSOC); foreach ($rows as $r): ?>
                    <tr>
                        <td><i class="fas <?php echo htmlspecialchars($r['icon']); ?>" style="color:var(--gold);font-size:1.2rem"></i></td>
                        <td><?php echo htmlspecialchars($r['title']); ?></td>
                        <td><?php echo htmlspecialchars($r['price_info'] ?? '-'); ?></td>
                        <td><?php echo $r['display_order']; ?></td>
                        <td><span class="badge <?php echo $r['is_active']?'badge-green':'badge-red'; ?>"><?php echo $r['is_active']?'Aktif':'Pasif'; ?></span></td>
                        <td><div class="btn-actions">
                            <button class="btn btn-sm btn-edit" onclick="editSvc(<?php echo htmlspecialchars(json_encode($r,JSON_UNESCAPED_UNICODE)); ?>)"><i class="fas fa-pen"></i></button>
                            <a href="admin.php?p=services&del=service&id=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Silmek istediğinizden emin misiniz?')"><i class="fas fa-trash"></i></a>
                        </div></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal" id="svcModal">
            <div class="modal-box">
                <div class="modal-head"><h3>Hizmet</h3><button class="modal-close" onclick="closeModal('svcModal')"><i class="fas fa-times"></i></button></div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="sv_id" value="0">
                        <div class="fg"><label class="flbl">Başlık</label><input type="text" name="title" id="sv_title" class="finput" required></div>
                        <div class="fg"><label class="flbl">Açıklama</label><textarea name="description" id="sv_desc" class="finput"></textarea></div>
                        <div class="fg-row">
                            <div class="fg"><label class="flbl">Font Awesome İkon (fa-wrench vb.)</label><input type="text" name="icon" id="sv_icon" class="finput" value="fa-wrench" oninput="document.getElementById('sv_ico_prev').className='fas '+this.value"><div class="icon-preview"><i id="sv_ico_prev" class="fas fa-wrench"></i><span>Önizleme</span></div></div>
                            <div class="fg"><label class="flbl">Fiyat Bilgisi</label><input type="text" name="price_info" id="sv_price" class="finput" placeholder="₺2.500'den başlayan"></div>
                            <div class="fg"><label class="flbl">Sıra</label><input type="number" name="display_order" id="sv_order" class="finput" value="0"></div>
                            <div class="fg"><label class="flbl">Durum</label><select name="is_active" id="sv_active" class="finput"><option value="1">Aktif</option><option value="0">Pasif</option></select></div>
                        </div>
                    </div>
                    <div class="modal-foot"><button type="button" class="btn" onclick="closeModal('svcModal')">İptal</button><button type="submit" name="save_service" class="btn btn-gold"><i class="fas fa-floppy-disk"></i> Kaydet</button></div>
                </form>
            </div>
        </div>

        <?php elseif ($page === 'gallery'): ?>
        <div class="card">
            <div class="card-head"><h3><i class="fas fa-photo-film"></i> Galeri</h3><button class="btn btn-gold btn-sm" onclick="openModal('galModal')"><i class="fas fa-plus"></i> Yeni Görsel</button></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Görsel</th><th>Başlık</th><th>Kategori</th><th>Durum</th><th>İşlem</th></tr></thead>
                    <tbody>
                    <?php $rows = db()->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC); foreach ($rows as $r): ?>
                    <tr>
                        <td><img src="<?php echo htmlspecialchars($r['image']); ?>" class="td-img" onerror="this.style.opacity=.3"></td>
                        <td><?php echo htmlspecialchars($r['title']); ?></td>
                        <td><span class="badge badge-blue"><?php echo htmlspecialchars($r['category'] ?? '-'); ?></span></td>
                        <td><span class="badge <?php echo $r['is_active']?'badge-green':'badge-red'; ?>"><?php echo $r['is_active']?'Aktif':'Pasif'; ?></span></td>
                        <td><div class="btn-actions">
                            <button class="btn btn-sm btn-edit" onclick="editGal(<?php echo htmlspecialchars(json_encode($r,JSON_UNESCAPED_UNICODE)); ?>)"><i class="fas fa-pen"></i></button>
                            <a href="admin.php?p=gallery&del=gallery&id=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Silmek istediğinizden emin misiniz?')"><i class="fas fa-trash"></i></a>
                        </div></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal" id="galModal">
            <div class="modal-box">
                <div class="modal-head"><h3>Galeri Görseli</h3><button class="modal-close" onclick="closeModal('galModal')"><i class="fas fa-times"></i></button></div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="gl_id" value="0">
                        <div class="fg"><label class="flbl">Başlık</label><input type="text" name="title" id="gl_title" class="finput"></div>
                        <div class="fg"><label class="flbl">Açıklama</label><textarea name="description" id="gl_desc" class="finput"></textarea></div>
                        <div class="fg"><label class="flbl">Görsel URL *</label><input type="url" name="image" id="gl_image" class="finput" required oninput="document.getElementById('gl_prev').src=this.value"><img id="gl_prev" src="" class="img-preview" onerror="this.style.display='none'" onload="this.style.display='block'"></div>
                        <div class="fg-row">
                            <div class="fg"><label class="flbl">Kategori</label><input type="text" name="category" id="gl_cat" class="finput" placeholder="Motor Bakım, Boya vb."></div>
                            <div class="fg"><label class="flbl">Durum</label><select name="is_active" id="gl_active" class="finput"><option value="1">Aktif</option><option value="0">Pasif</option></select></div>
                        </div>
                    </div>
                    <div class="modal-foot"><button type="button" class="btn" onclick="closeModal('galModal')">İptal</button><button type="submit" name="save_gallery" class="btn btn-gold"><i class="fas fa-floppy-disk"></i> Kaydet</button></div>
                </form>
            </div>
        </div>

        <?php elseif ($page === 'testimonials'): ?>
        <div class="card">
            <div class="card-head"><h3><i class="fas fa-star"></i> Yorumlar</h3><button class="btn btn-gold btn-sm" onclick="openModal('revModal')"><i class="fas fa-plus"></i> Yeni Yorum</button></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Ad</th><th>Araç</th><th>Yorum</th><th>Puan</th><th>Durum</th><th>İşlem</th></tr></thead>
                    <tbody>
                    <?php $rows = db()->query("SELECT * FROM testimonials ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC); foreach ($rows as $r): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['name']); ?></td>
                        <td><?php echo htmlspecialchars($r['vehicle'] ?? '-'); ?></td>
                        <td style="max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?php echo htmlspecialchars($r['comment']); ?></td>
                        <td><?php echo str_repeat('★',$r['rating']); ?></td>
                        <td><span class="badge <?php echo $r['is_active']?'badge-green':'badge-red'; ?>"><?php echo $r['is_active']?'Aktif':'Pasif'; ?></span></td>
                        <td><div class="btn-actions">
                            <button class="btn btn-sm btn-edit" onclick="editRev(<?php echo htmlspecialchars(json_encode($r,JSON_UNESCAPED_UNICODE)); ?>)"><i class="fas fa-pen"></i></button>
                            <a href="admin.php?p=testimonials&del=testimonial&id=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Silmek istediğinizden emin misiniz?')"><i class="fas fa-trash"></i></a>
                        </div></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal" id="revModal">
            <div class="modal-box">
                <div class="modal-head"><h3>Yorum</h3><button class="modal-close" onclick="closeModal('revModal')"><i class="fas fa-times"></i></button></div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="rv_id" value="0">
                        <div class="fg-row">
                            <div class="fg"><label class="flbl">Ad Soyad</label><input type="text" name="name" id="rv_name" class="finput" required></div>
                            <div class="fg"><label class="flbl">Araç Bilgisi</label><input type="text" name="vehicle" id="rv_vehicle" class="finput" placeholder="BMW 520d 2020"></div>
                        </div>
                        <div class="fg"><label class="flbl">Yorum</label><textarea name="comment" id="rv_comment" class="finput" required></textarea></div>
                        <div class="fg-row">
                            <div class="fg"><label class="flbl">Puan</label>
                                <select name="rating" id="rv_rating" class="finput">
                                    <option value="5">★★★★★ (5)</option>
                                    <option value="4">★★★★☆ (4)</option>
                                    <option value="3">★★★☆☆ (3)</option>
                                    <option value="2">★★☆☆☆ (2)</option>
                                    <option value="1">★☆☆☆☆ (1)</option>
                                </select>
                            </div>
                            <div class="fg"><label class="flbl">Durum</label><select name="is_active" id="rv_active" class="finput"><option value="1">Aktif</option><option value="0">Pasif</option></select></div>
                        </div>
                    </div>
                    <div class="modal-foot"><button type="button" class="btn" onclick="closeModal('revModal')">İptal</button><button type="submit" name="save_testimonial" class="btn btn-gold"><i class="fas fa-floppy-disk"></i> Kaydet</button></div>
                </form>
            </div>
        </div>

        <?php elseif ($page === 'brands'): ?>
        <div class="card">
            <div class="card-head"><h3><i class="fas fa-car"></i> Markalar</h3><button class="btn btn-gold btn-sm" onclick="openModal('brandModal')"><i class="fas fa-plus"></i> Yeni Marka</button></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Logo</th><th>Marka Adı</th><th>Sıra</th><th>Durum</th><th>İşlem</th></tr></thead>
                    <tbody>
                    <?php $rows = db()->query("SELECT * FROM brands ORDER BY display_order ASC")->fetch_all(MYSQLI_ASSOC); foreach ($rows as $r): ?>
                    <tr>
                        <td><img src="<?php echo htmlspecialchars($r['logo']); ?>" style="height:35px;width:auto;object-fit:contain;filter:grayscale(1);opacity:.7" onerror="this.style.display='none'"></td>
                        <td><?php echo htmlspecialchars($r['name']); ?></td>
                        <td><?php echo $r['display_order']; ?></td>
                        <td><span class="badge <?php echo $r['is_active']?'badge-green':'badge-red'; ?>"><?php echo $r['is_active']?'Aktif':'Pasif'; ?></span></td>
                        <td><div class="btn-actions">
                            <button class="btn btn-sm btn-edit" onclick="editBrand(<?php echo htmlspecialchars(json_encode($r,JSON_UNESCAPED_UNICODE)); ?>)"><i class="fas fa-pen"></i></button>
                            <a href="admin.php?p=brands&del=brand&id=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Silmek istediğinizden emin misiniz?')"><i class="fas fa-trash"></i></a>
                        </div></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal" id="brandModal">
            <div class="modal-box">
                <div class="modal-head"><h3>Marka</h3><button class="modal-close" onclick="closeModal('brandModal')"><i class="fas fa-times"></i></button></div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="br_id" value="0">
                        <div class="fg"><label class="flbl">Marka Adı</label><input type="text" name="name" id="br_name" class="finput" required></div>
                        <div class="fg"><label class="flbl">Logo URL</label><input type="url" name="logo" id="br_logo" class="finput" oninput="document.getElementById('br_prev').src=this.value"><img id="br_prev" src="" style="height:50px;width:auto;margin-top:8px;object-fit:contain" onerror="this.style.display='none'" onload="this.style.display='block'"></div>
                        <div class="fg-row">
                            <div class="fg"><label class="flbl">Sıra</label><input type="number" name="display_order" id="br_order" class="finput" value="0"></div>
                            <div class="fg"><label class="flbl">Durum</label><select name="is_active" id="br_active" class="finput"><option value="1">Aktif</option><option value="0">Pasif</option></select></div>
                        </div>
                    </div>
                    <div class="modal-foot"><button type="button" class="btn" onclick="closeModal('brandModal')">İptal</button><button type="submit" name="save_brand" class="btn btn-gold"><i class="fas fa-floppy-disk"></i> Kaydet</button></div>
                </form>
            </div>
        </div>

        <?php elseif ($page === 'stats'): ?>
        <div class="card">
            <div class="card-head"><h3><i class="fas fa-chart-bar"></i> İstatistikler</h3><button class="btn btn-gold btn-sm" onclick="openModal('statModal')"><i class="fas fa-plus"></i> Yeni İstatistik</button></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>İkon</th><th>Değer</th><th>Etiket</th><th>Sıra</th><th>Durum</th><th>İşlem</th></tr></thead>
                    <tbody>
                    <?php $rows = db()->query("SELECT * FROM stats ORDER BY display_order ASC")->fetch_all(MYSQLI_ASSOC); foreach ($rows as $r): ?>
                    <tr>
                        <td><i class="fas <?php echo htmlspecialchars($r['icon']); ?>" style="color:var(--gold);font-size:1.2rem"></i></td>
                        <td><strong><?php echo htmlspecialchars($r['value']); ?></strong></td>
                        <td><?php echo htmlspecialchars($r['label']); ?></td>
                        <td><?php echo $r['display_order']; ?></td>
                        <td><span class="badge <?php echo $r['is_active']?'badge-green':'badge-red'; ?>"><?php echo $r['is_active']?'Aktif':'Pasif'; ?></span></td>
                        <td><div class="btn-actions">
                            <button class="btn btn-sm btn-edit" onclick="editStat(<?php echo htmlspecialchars(json_encode($r,JSON_UNESCAPED_UNICODE)); ?>)"><i class="fas fa-pen"></i></button>
                            <a href="admin.php?p=stats&del=stat&id=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Silmek istediğinizden emin misiniz?')"><i class="fas fa-trash"></i></a>
                        </div></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal" id="statModal">
            <div class="modal-box">
                <div class="modal-head"><h3>İstatistik</h3><button class="modal-close" onclick="closeModal('statModal')"><i class="fas fa-times"></i></button></div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="st_id" value="0">
                        <div class="fg-row">
                            <div class="fg"><label class="flbl">Değer (20+, 15.000+ vb.)</label><input type="text" name="value" id="st_val" class="finput" required placeholder="20+"></div>
                            <div class="fg"><label class="flbl">Etiket</label><input type="text" name="label" id="st_lbl" class="finput" required placeholder="Yıllık Tecrübe"></div>
                            <div class="fg"><label class="flbl">Font Awesome İkon</label><input type="text" name="icon" id="st_icon" class="finput" value="fa-star" oninput="document.getElementById('st_ico_prev').className='fas '+this.value"><div class="icon-preview"><i id="st_ico_prev" class="fas fa-star"></i></div></div>
                            <div class="fg"><label class="flbl">Sıra</label><input type="number" name="display_order" id="st_order" class="finput" value="0"></div>
                        </div>
                        <div class="fg"><label class="flbl">Durum</label><select name="is_active" id="st_active" class="finput"><option value="1">Aktif</option><option value="0">Pasif</option></select></div>
                    </div>
                    <div class="modal-foot"><button type="button" class="btn" onclick="closeModal('statModal')">İptal</button><button type="submit" name="save_stat" class="btn btn-gold"><i class="fas fa-floppy-disk"></i> Kaydet</button></div>
                </form>
            </div>
        </div>

        <?php elseif ($page === 'appointments'): ?>
        <div class="card">
            <div class="card-head"><h3><i class="fas fa-calendar-check"></i> Randevular</h3></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Ad Soyad</th><th>Telefon</th><th>E-posta</th><th>Araç</th><th>Hizmet</th><th>Tarih</th><th>Mesaj</th><th>Durum</th><th>İşlem</th></tr></thead>
                    <tbody>
                    <?php $rows = db()->query("SELECT * FROM appointments ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC); foreach ($rows as $r):
                    $badges = ['beklemede'=>'badge-orange','onaylandi'=>'badge-blue','tamamlandi'=>'badge-green','iptal'=>'badge-red'];
                    $labels = ['beklemede'=>'Beklemede','onaylandi'=>'Onaylandı','tamamlandi'=>'Tamamlandı','iptal'=>'İptal'];
                    ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($r['name']); ?></strong></td>
                        <td><a href="tel:<?php echo $r['phone']; ?>" style="color:var(--gold)"><?php echo htmlspecialchars($r['phone']); ?></a></td>
                        <td><?php echo htmlspecialchars($r['email'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($r['vehicle'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($r['service_type'] ?? '-'); ?></td>
                        <td><?php echo $r['preferred_date'] ? date('d.m.Y',strtotime($r['preferred_date'])) : '-'; ?></td>
                        <td style="max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="<?php echo htmlspecialchars($r['message'] ?? ''); ?>"><?php echo htmlspecialchars(substr($r['message'] ?? '-',0,40)); ?></td>
                        <td><span class="badge <?php echo $badges[$r['status']] ?? 'badge-gold'; ?>"><?php echo $labels[$r['status']] ?? $r['status']; ?></span></td>
                        <td>
                            <div class="btn-actions">
                                <form method="POST" style="display:flex;gap:5px;align-items:center">
                                    <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                                    <select name="status" class="finput finput-sm">
                                        <?php foreach(['beklemede'=>'Beklemede','onaylandi'=>'Onayla','tamamlandi'=>'Tamamla','iptal'=>'İptal'] as $v=>$l): ?>
                                        <option value="<?php echo $v; ?>" <?php echo $r['status']===$v?'selected':''; ?>><?php echo $l; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" name="update_appointment" class="btn btn-sm btn-success"><i class="fas fa-check"></i></button>
                                </form>
                                <a href="admin.php?p=appointments&del=appointment&id=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Silmek istediğinizden emin misiniz?')"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php endif; ?>
    </div>
</main>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('open'); document.body.style.overflow='hidden'; }
function closeModal(id) { document.getElementById(id).classList.remove('open'); document.body.style.overflow=''; }
document.querySelectorAll('.modal').forEach(m => m.addEventListener('click', e => { if(e.target===m) closeModal(m.id); }));
document.addEventListener('keydown', e => { if(e.key==='Escape') document.querySelectorAll('.modal.open').forEach(m => closeModal(m.id)); });

function editSlider(d) {
    document.getElementById('s_id').value=d.id;
    document.getElementById('s_title').value=d.title||'';
    document.getElementById('s_subtitle').value=d.subtitle||'';
    document.getElementById('s_image').value=d.image||'';
    document.getElementById('s_img_prev').src=d.image||'';
    document.getElementById('s_btn_text').value=d.button_text||'';
    document.getElementById('s_btn_url').value=d.button_url||'';
    document.getElementById('s_order').value=d.display_order||0;
    document.getElementById('s_active').value=d.is_active;
    document.getElementById('sliderModalTitle').textContent='Slider Düzenle';
    openModal('sliderModal');
}
function editSvc(d) {
    document.getElementById('sv_id').value=d.id;
    document.getElementById('sv_title').value=d.title||'';
    document.getElementById('sv_desc').value=d.description||'';
    document.getElementById('sv_icon').value=d.icon||'fa-wrench';
    document.getElementById('sv_ico_prev').className='fas '+(d.icon||'fa-wrench');
    document.getElementById('sv_price').value=d.price_info||'';
    document.getElementById('sv_order').value=d.display_order||0;
    document.getElementById('sv_active').value=d.is_active;
    openModal('svcModal');
}
function editGal(d) {
    document.getElementById('gl_id').value=d.id;
    document.getElementById('gl_title').value=d.title||'';
    document.getElementById('gl_desc').value=d.description||'';
    document.getElementById('gl_image').value=d.image||'';
    document.getElementById('gl_prev').src=d.image||'';
    document.getElementById('gl_cat').value=d.category||'';
    document.getElementById('gl_active').value=d.is_active;
    openModal('galModal');
}
function editRev(d) {
    document.getElementById('rv_id').value=d.id;
    document.getElementById('rv_name').value=d.name||'';
    document.getElementById('rv_vehicle').value=d.vehicle||'';
    document.getElementById('rv_comment').value=d.comment||'';
    document.getElementById('rv_rating').value=d.rating||5;
    document.getElementById('rv_active').value=d.is_active;
    openModal('revModal');
}
function editBrand(d) {
    document.getElementById('br_id').value=d.id;
    document.getElementById('br_name').value=d.name||'';
    document.getElementById('br_logo').value=d.logo||'';
    document.getElementById('br_prev').src=d.logo||'';
    document.getElementById('br_order').value=d.display_order||0;
    document.getElementById('br_active').value=d.is_active;
    openModal('brandModal');
}
function editStat(d) {
    document.getElementById('st_id').value=d.id;
    document.getElementById('st_val').value=d.value||'';
    document.getElementById('st_lbl').value=d.label||'';
    document.getElementById('st_icon').value=d.icon||'fa-star';
    document.getElementById('st_ico_prev').className='fas '+(d.icon||'fa-star');
    document.getElementById('st_order').value=d.display_order||0;
    document.getElementById('st_active').value=d.is_active;
    openModal('statModal');
}
</script>
<?php endif; ?>
</body>
</html>