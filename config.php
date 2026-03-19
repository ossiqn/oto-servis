<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'aracservis');

function db() {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) die("DB Hatası: " . $conn->connect_error);
        $conn->set_charset("utf8mb4");
    }
    return $conn;
}

function cfg($key, $default = '') {
    $stmt = db()->prepare("SELECT config_value FROM site_config WHERE config_key = ?");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc();
    return $r ? $r['config_value'] : $default;
}

function getSliders() {
    $r = db()->query("SELECT * FROM sliders WHERE is_active=1 ORDER BY display_order ASC");
    return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
}

function getServices() {
    $r = db()->query("SELECT * FROM services WHERE is_active=1 ORDER BY display_order ASC");
    return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
}

function getGallery($cat = null) {
    if ($cat) {
        $stmt = db()->prepare("SELECT * FROM gallery WHERE is_active=1 AND category=? ORDER BY created_at DESC");
        $stmt->bind_param("s", $cat);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    $r = db()->query("SELECT * FROM gallery WHERE is_active=1 ORDER BY created_at DESC");
    return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
}

function getGalleryCats() {
    $r = db()->query("SELECT DISTINCT category FROM gallery WHERE is_active=1 AND category IS NOT NULL ORDER BY category");
    return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
}

function getTestimonials() {
    $r = db()->query("SELECT * FROM testimonials WHERE is_active=1 ORDER BY created_at DESC LIMIT 12");
    return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
}

function getBrands() {
    $r = db()->query("SELECT * FROM brands WHERE is_active=1 ORDER BY display_order ASC");
    return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
}

function getStats() {
    $r = db()->query("SELECT * FROM stats LIMIT 1");
    return $r ? $r->fetch_assoc() : [
        'ziyaret_sayisi' => 0,
        'musteri_sayisi' => 0,
        'tamamlanan_islem' => 0
    ];
}

function isAdmin() {
    return isset($_SESSION['admin']) && $_SESSION['admin'] === true;
}
?>