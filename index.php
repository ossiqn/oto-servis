<?php
session_start();
require_once 'config.php';

$db = db();

$sliders = [];
$q_sliders = $db->query("SELECT * FROM sliders ORDER BY id ASC");
if($q_sliders) while($row = $q_sliders->fetch_assoc()) $sliders[] = $row;

$services = [];
$q_services = $db->query("SELECT * FROM services ORDER BY id ASC");
if($q_services) while($row = $q_services->fetch_assoc()) $services[] = $row;

$gallery = [];
$q_gallery = $db->query("SELECT * FROM gallery ORDER BY id DESC");
if($q_gallery) while($row = $q_gallery->fetch_assoc()) $gallery[] = $row;

$gallery_cats = [];
$q_cats = $db->query("SELECT DISTINCT category FROM gallery WHERE category != ''");
if($q_cats) while($row = $q_cats->fetch_assoc()) $gallery_cats[] = $row;

$testimonials = [];
$q_test = $db->query("SELECT * FROM testimonials ORDER BY id DESC");
if($q_test) while($row = $q_test->fetch_assoc()) $testimonials[] = $row;

$brands = [];
$q_brands = $db->query("SELECT * FROM brands ORDER BY id ASC");
if($q_brands) while($row = $q_brands->fetch_assoc()) $brands[] = $row;

$stats = [];
$q_stats = $db->query("SELECT * FROM stats ORDER BY id ASC");
if($q_stats) while($row = $q_stats->fetch_assoc()) $stats[] = $row;

$appt_success = false;
$appt_error = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['make_appointment'])) {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = $_POST['email'] ?? '';
    $vehicle = $_POST['vehicle'] ?? '';
    $service_type = $_POST['service_type'] ?? '';
    $preferred_date = !empty($_POST['preferred_date']) ? $_POST['preferred_date'] : null;
    $message = $_POST['message'] ?? '';

    if ($name && $phone) {
        $stmt = $db->prepare("INSERT INTO appointments (name,phone,email,vehicle,service_type,preferred_date,message) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssss", $name, $phone, $email, $vehicle, $service_type, $preferred_date, $message);
        $appt_success = $stmt->execute();
    } else {
        $appt_error = true;
    }
}

$rev_success = false;
$rev_error = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $r_name = trim($_POST['r_name'] ?? '');
    $r_comment = trim($_POST['r_comment'] ?? '');
    $r_rating = intval($_POST['r_rating'] ?? 5);

    if ($r_name && $r_comment) {
        $stmt = $db->prepare("INSERT INTO testimonials (name, comment, rating) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $r_name, $r_comment, $r_rating);
        $rev_success = $stmt->execute();
        
        header("Location: index.php?rev=ok#yorumlar");
        exit;
    } else {
        $rev_error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta name="theme-color" content="#b8860b">
<title><?php echo cfg('site_name'); ?> | <?php echo cfg('site_slogan'); ?></title>
<meta name="description" content="<?php echo cfg('meta_description'); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&display=swap" rel="stylesheet">
<style>
:root{
    --gold:#b8860b;
    --gold-light:#d4a017;
    --gold-dark:#8b6508;
    --gold-pale:#f5f0e0;
    --dark:#080808;
    --dark2:#0f0f0f;
    --dark3:#181818;
    --dark4:#222;
    --charcoal:#2a2a2a;
    --light:#faf8f3;
    --light2:#f3f0e7;
    --white:#fff;
    --text:#1c1c1c;
    --text-mid:#4a4a4a;
    --text-light:#7a7a7a;
    --text-lighter:#b0b0b0;
    --border:#e5e2d8;
    --border-dark:rgba(255,255,255,0.07);
    --r:3px;
    --r-md:8px;
    --r-lg:16px;
    --shadow-sm:0 2px 12px rgba(0,0,0,0.06);
    --shadow-md:0 8px 30px rgba(0,0,0,0.08);
    --shadow-lg:0 20px 60px rgba(0,0,0,0.1);
    --shadow-gold:0 8px 30px rgba(184,134,11,0.25);
    --ease:cubic-bezier(.25,.46,.45,.94);
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:'Montserrat',sans-serif;color:var(--text);background:var(--white);overflow-x:hidden;-webkit-tap-highlight-color:transparent;line-height:1.6}
::selection{background:var(--gold);color:var(--white)}
img{max-width:100%;height:auto;display:block}
a{text-decoration:none;color:inherit}
.topbar{background:var(--dark);border-bottom:1px solid rgba(184,134,11,0.15)}
.topbar-inner{max-width:1440px;margin:0 auto;padding:9px 40px;display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap}
.topbar-info{display:flex;gap:24px}
.ti{display:flex;align-items:center;gap:7px;font-size:.75rem;font-weight:500;color:rgba(255,255,255,.6)}
.ti i{color:var(--gold);font-size:.72rem}
.ti a{color:rgba(255,255,255,.6);transition:color .3s}
.ti a:hover{color:var(--gold-light)}
.topbar-right{display:flex;align-items:center;gap:16px}
.topbar-socials{display:flex;gap:10px}
.topbar-socials a{color:rgba(255,255,255,.4);font-size:.85rem;transition:all .3s}
.topbar-socials a:hover{color:var(--gold-light);transform:translateY(-2px)}
.topbar-divider{width:1px;height:16px;background:rgba(255,255,255,.08)}
.topbar-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(184,134,11,.12);border:1px solid rgba(184,134,11,.25);color:var(--gold-light);padding:4px 12px;border-radius:20px;font-size:.7rem;font-weight:700;letter-spacing:.5px}
.topbar-badge span{width:6px;height:6px;background:var(--gold-light);border-radius:50%;animation:pulse 2s infinite}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.4}}
.navbar{position:sticky;top:0;z-index:999;background:rgba(255,255,255,.97);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);border-bottom:1px solid var(--border);box-shadow:0 1px 20px rgba(0,0,0,.05)}
.navbar-inner{max-width:1440px;margin:0 auto;padding:0 40px;display:flex;justify-content:space-between;align-items:center;height:78px}
.nav-brand{display:flex;align-items:center;gap:14px;text-decoration:none}
.nav-brand-icon{position:relative;width:48px;height:48px}
.nav-brand-icon-bg{position:absolute;inset:0;background:var(--dark);border-radius:var(--r-md)}
.nav-brand-icon-gold{position:absolute;inset:1px;background:linear-gradient(135deg,var(--gold-dark) 0%,var(--gold-light) 100%);border-radius:calc(var(--r-md) - 1px);opacity:.12}
.nav-brand-icon i{position:relative;z-index:1;font-size:1.35rem;color:var(--gold);display:flex;align-items:center;justify-content:center;height:100%}
.nav-brand-texts h1{font-family:'Playfair Display',serif;font-size:1.25rem;font-weight:700;color:var(--dark);letter-spacing:.3px;line-height:1.15}
.nav-brand-texts p{font-size:.6rem;color:var(--text-light);font-weight:600;letter-spacing:2.5px;text-transform:uppercase;margin-top:1px}
.nav-menu{display:flex;align-items:center;gap:2px}
.nav-a{padding:9px 16px;color:var(--text-mid);font-size:.82rem;font-weight:600;border-radius:var(--r);transition:all .3s;letter-spacing:.2px}
.nav-a:hover{color:var(--gold-dark);background:var(--gold-pale)}
.nav-cta{margin-left:8px;background:var(--dark);color:var(--white) !important;border-radius:var(--r);padding:11px 22px;font-size:.8rem;font-weight:700;letter-spacing:.5px;transition:all .4s var(--ease);position:relative;overflow:hidden}
.nav-cta::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,var(--gold),var(--gold-dark));opacity:0;transition:opacity .3s}
.nav-cta:hover::before{opacity:1}
.nav-cta span{position:relative;z-index:1}
.nav-cta i{position:relative;z-index:1}
.mobile-btn{display:none;background:none;border:1.5px solid var(--border);width:40px;height:40px;border-radius:var(--r);align-items:center;justify-content:center;cursor:pointer;color:var(--text);font-size:1rem;transition:all .3s}
.mobile-btn:hover{border-color:var(--gold);color:var(--gold)}
.hero{position:relative;height:calc(100vh - 38px);min-height:580px;max-height:850px;overflow:hidden;background:var(--dark)}
.hero-slides{position:absolute;inset:0}
.hs{position:absolute;inset:0;opacity:0;transition:opacity 1.4s ease;background-size:cover;background-position:center;background-repeat:no-repeat}
.hs.on{opacity:1}
.hs::after{content:'';position:absolute;inset:0;background:linear-gradient(110deg,rgba(5,5,5,.82) 0%,rgba(5,5,5,.55) 45%,rgba(5,5,5,.2) 100%)}
.hero-wrap{position:relative;z-index:2;height:100%;max-width:1440px;margin:0 auto;padding:0 40px;display:flex;align-items:center}
.hero-box{max-width:700px}
.hero-eyebrow{display:inline-flex;align-items:center;gap:10px;font-size:.7rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--gold-light);margin-bottom:22px;padding:6px 16px;border-left:2px solid var(--gold)}
.hero-h{font-family:'Playfair Display',serif;font-size:clamp(2rem,4.5vw,4rem);font-weight:900;color:var(--white);line-height:1.12;margin-bottom:20px}
.hero-h em{font-style:italic;color:var(--gold-light)}
.hero-p{font-size:1rem;color:rgba(255,255,255,.75);line-height:1.8;max-width:520px;margin-bottom:38px;font-weight:400}
.hero-btns{display:flex;gap:14px;flex-wrap:wrap}
.btn{display:inline-flex;align-items:center;gap:10px;padding:13px 30px;border-radius:var(--r);font-family:inherit;font-size:.82rem;font-weight:700;letter-spacing:.4px;cursor:pointer;border:none;transition:all .35s var(--ease)}
.btn-gold{background:var(--gold);color:var(--white);box-shadow:var(--shadow-gold)}
.btn-gold:hover{background:var(--gold-dark);transform:translateY(-3px);box-shadow:0 12px 35px rgba(184,134,11,.4)}
.btn-ghost{background:rgba(255,255,255,.08);color:var(--white);border:1.5px solid rgba(255,255,255,.3)}
.btn-ghost:hover{background:rgba(255,255,255,.15);border-color:rgba(255,255,255,.6);transform:translateY(-3px)}
.hero-scroll{position:absolute;bottom:35px;left:50%;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;gap:8px;color:rgba(255,255,255,.5);font-size:.68rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;z-index:5}
.hero-scroll-line{width:1px;height:40px;background:linear-gradient(to bottom,rgba(255,255,255,.5),transparent);animation:scrollAnim 2s ease infinite}
@keyframes scrollAnim{0%{opacity:1;transform:scaleY(1);transform-origin:top}100%{opacity:0;transform:scaleY(0.5);transform-origin:bottom}}
.hero-dots{position:absolute;bottom:35px;right:40px;display:flex;flex-direction:column;gap:8px;z-index:5}
.hd{width:3px;height:20px;background:rgba(255,255,255,.25);border-radius:2px;cursor:pointer;transition:all .4s}
.hd.on{background:var(--gold);height:35px}
.stats{background:var(--dark2);border-top:1px solid rgba(255,255,255,.04);border-bottom:1px solid rgba(255,255,255,.04)}
.stats-row{max-width:1440px;margin:0 auto;display:grid;grid-template-columns:repeat(4,1fr)}
.stat{padding:45px 30px;text-align:center;border-right:1px solid rgba(255,255,255,.05);transition:background .3s;position:relative;overflow:hidden}
.stat::before{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,var(--gold),transparent);opacity:0;transition:opacity .4s}
.stat:hover::before{opacity:1}
.stat:last-child{border-right:none}
.stat-ico{font-size:1.5rem;color:var(--gold);margin-bottom:14px;opacity:.8}
.stat-val{font-family:'Playfair Display',serif;font-size:2.6rem;font-weight:700;color:var(--white);line-height:1;margin-bottom:7px}
.stat-lbl{font-size:.72rem;color:rgba(255,255,255,.4);font-weight:600;letter-spacing:1.5px;text-transform:uppercase}
.section{padding:100px 0}
.sec-sm{padding:70px 0}
.container{max-width:1440px;margin:0 auto;padding:0 40px}
.sec-head{margin-bottom:65px}
.sec-head.c{text-align:center;margin-left:auto;margin-right:auto;max-width:700px}
.sec-eye{display:inline-flex;align-items:center;gap:12px;font-size:.7rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:14px}
.sec-eye::before,.sec-eye::after{content:'';width:30px;height:1px;background:var(--gold);opacity:.5}
.sec-eye.c::before,.sec-eye.c::after{display:inline-block}
.sec-h{font-family:'Playfair Display',serif;font-size:clamp(1.7rem,3vw,2.6rem);font-weight:700;color:var(--dark);line-height:1.25;margin-bottom:14px}
.sec-h.w{color:var(--white)}
.sec-p{font-size:.92rem;color:var(--text-light);line-height:1.85;font-weight:400}
.sec-p.w{color:rgba(255,255,255,.6)}
.sec-line{width:50px;height:3px;background:var(--gold);border-radius:2px;margin-top:18px}
.sec-line.c{margin-left:auto;margin-right:auto}
.services-wrap{display:grid;grid-template-columns:repeat(auto-fill,minmax(295px,1fr));gap:1px;background:var(--border)}
.svc{background:var(--white);padding:38px 32px;position:relative;overflow:hidden;transition:all .4s var(--ease)}
.svc::after{content:'';position:absolute;left:0;top:0;bottom:0;width:0;background:linear-gradient(180deg,var(--gold),var(--gold-dark));transition:width .4s var(--ease)}
.svc:hover::after{width:4px}
.svc:hover{transform:translateY(-4px);box-shadow:var(--shadow-lg);z-index:2}
.svc-icon-wrap{width:60px;height:60px;border-radius:var(--r-md);background:var(--light);display:flex;align-items:center;justify-content:center;margin-bottom:22px;transition:all .4s}
.svc-icon-wrap i{font-size:1.4rem;color:var(--gold);transition:all .4s}
.svc:hover .svc-icon-wrap{background:var(--gold)}
.svc:hover .svc-icon-wrap i{color:var(--white)}
.svc h3{font-size:1rem;font-weight:700;color:var(--dark);margin-bottom:10px;letter-spacing:-.2px}
.svc p{font-size:.85rem;color:var(--text-light);line-height:1.75;margin-bottom:18px}
.svc-price{font-size:.76rem;font-weight:700;color:var(--gold-dark);letter-spacing:.5px;display:flex;align-items:center;gap:8px}
.svc-price::before{content:'';width:16px;height:1px;background:var(--gold)}
.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;align-items:stretch;min-height:600px}
.about-visual{position:relative;overflow:hidden}
.about-visual img{width:100%;height:100%;object-fit:cover;min-height:550px}
.about-visual-over{position:absolute;inset:0;background:linear-gradient(135deg,rgba(8,8,8,.4) 0%,transparent 60%)}
.about-award{position:absolute;bottom:30px;left:30px;background:var(--gold);color:var(--white);padding:22px 26px;border-radius:var(--r-md)}
.about-award .num{font-family:'Playfair Display',serif;font-size:2.8rem;font-weight:900;line-height:1;display:block}
.about-award .lbl{font-size:.68rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;opacity:.9}
.about-content{background:var(--light);padding:80px 70px;display:flex;flex-direction:column;justify-content:center}
.about-features{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:35px;margin-bottom:40px}
.af{display:flex;gap:13px;padding:18px;background:var(--white);border-radius:var(--r-md);border:1px solid var(--border);transition:all .3s}
.af:hover{border-color:rgba(184,134,11,.3);box-shadow:var(--shadow-sm)}
.af-icon{width:38px;height:38px;background:var(--gold-pale);border-radius:var(--r);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.af-icon i{font-size:.95rem;color:var(--gold)}
.af-text h4{font-size:.82rem;font-weight:700;color:var(--dark);margin-bottom:3px}
.af-text p{font-size:.75rem;color:var(--text-light);line-height:1.5}
.about-btns{display:flex;gap:12px;flex-wrap:wrap}
.btn-dark{background:var(--dark);color:var(--white)}
.btn-dark:hover{background:var(--charcoal);transform:translateY(-3px);box-shadow:0 10px 30px rgba(0,0,0,.2)}
.btn-border{background:transparent;color:var(--dark);border:1.5px solid var(--border)}
.btn-border:hover{border-color:var(--gold);color:var(--gold)}
.gallery-sec{background:var(--light)}
.gallery-filters{display:flex;justify-content:center;gap:8px;margin-bottom:45px;flex-wrap:wrap}
.gf{padding:8px 22px;border:1.5px solid var(--border);background:var(--white);border-radius:30px;font-size:.78rem;font-weight:700;letter-spacing:.3px;cursor:pointer;transition:all .3s;color:var(--text-light);font-family:inherit}
.gf:hover,.gf.on{background:var(--dark);color:var(--white);border-color:var(--dark)}
.gallery-grid{display:grid;grid-template-columns:repeat(4,1fr);grid-auto-rows:200px;gap:8px}
.gi{overflow:hidden;cursor:pointer;position:relative;border-radius:var(--r)}
.gi:nth-child(5n+1){grid-column:span 2;grid-row:span 2}
.gi img{width:100%;height:100%;object-fit:cover;transition:transform .6s var(--ease)}
.gi:hover img{transform:scale(1.06)}
.gi-over{position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.75) 0%,rgba(0,0,0,.2) 40%,transparent 60%);opacity:0;transition:opacity .4s;display:flex;flex-direction:column;justify-content:flex-end;padding:18px}
.gi:hover .gi-over{opacity:1}
.gi-over h4{color:var(--white);font-size:.88rem;font-weight:700;margin-bottom:3px}
.gi-over span{color:rgba(255,255,255,.65);font-size:.74rem}
.gi-zoom{position:absolute;top:12px;right:12px;width:36px;height:36px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--white);font-size:.85rem;transform:scale(0);transition:transform .3s}
.gi:hover .gi-zoom{transform:scale(1)}
.lightbox{display:none;position:fixed;inset:0;background:rgba(0,0,0,.93);z-index:10000;align-items:center;justify-content:center;padding:20px}
.lightbox.on{display:flex}
.lb-img{max-width:90vw;max-height:88vh;object-fit:contain;border-radius:var(--r-md)}
.lb-x{position:fixed;top:18px;right:18px;width:42px;height:42px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);border-radius:50%;color:#fff;font-size:1rem;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .3s;backdrop-filter:blur(5px)}
.lb-x:hover{background:var(--gold);border-color:var(--gold)}
.brands-section{background:var(--white);border-top:1px solid var(--border);border-bottom:1px solid var(--border)}
.brands-label{text-align:center;font-size:.7rem;font-weight:700;letter-spacing:3px;color:var(--text-lighter);text-transform:uppercase;margin-bottom:40px}
.brands-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:12px}
.brand-card{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;padding:28px 20px;background:var(--light);border:1.5px solid var(--border);border-radius:var(--r-lg);transition:all .4s var(--ease);cursor:default}
.brand-card:hover{border-color:var(--gold);background:var(--white);transform:translateY(-5px);box-shadow:0 12px 35px rgba(184,134,11,.12)}
.brand-card img{height:42px;width:auto;object-fit:contain;filter:grayscale(100%);opacity:.55;transition:all .4s;max-width:90px}
.brand-card:hover img{filter:grayscale(0%);opacity:1;transform:scale(1.05)}
.brand-card span{font-size:.72rem;font-weight:700;color:var(--text-lighter);letter-spacing:.5px;text-align:center;transition:color .3s}
.brand-card:hover span{color:var(--gold-dark)}
.reviews-sec{background:var(--dark2);overflow:hidden}
.rev-track{display:flex;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;-ms-overflow-style:none;scrollbar-width:none;cursor:grab;padding-bottom:5px}
.rev-track::-webkit-scrollbar{display:none}
.rev-track:active{cursor:grabbing}
.rev{min-width:370px;background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.07);border-radius:var(--r-lg);padding:32px;flex-shrink:0;scroll-snap-align:start;transition:all .3s}
.rev:hover{background:rgba(255,255,255,.06);border-color:rgba(184,134,11,.25)}
.rev-stars{display:flex;gap:3px;margin-bottom:16px}
.rev-stars i{font-size:.8rem;color:var(--gold)}
.rev-quote{font-size:.88rem;color:rgba(255,255,255,.68);line-height:1.85;font-style:italic;margin-bottom:24px;padding-left:18px;border-left:2px solid rgba(184,134,11,.4)}
.rev-author{display:flex;align-items:center;gap:13px}
.rev-av{width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-dark));display:flex;align-items:center;justify-content:center;color:var(--white);font-weight:800;font-size:1rem;flex-shrink:0}
.rev-name{color:var(--white);font-size:.88rem;font-weight:700;margin-bottom:2px}
.rev-vehicle{color:rgba(255,255,255,.4);font-size:.75rem}

.add-review-box{max-width:600px;margin:40px auto 0;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);padding:30px;border-radius:var(--r-lg);}
.rev-form .finput{background:rgba(0,0,0,0.4);border-color:rgba(255,255,255,0.1);color:#fff;}
.rev-form .finput:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(184,134,11,.1);}
.rev-form select option{background:var(--dark);color:#fff;}

.appt-sec{background:linear-gradient(150deg,var(--dark) 0%,var(--dark3) 100%);position:relative;overflow:hidden}
.appt-sec::before{content:'';position:absolute;top:-30%;right:-5%;width:700px;height:700px;border-radius:50%;background:radial-gradient(circle,rgba(184,134,11,.06) 0%,transparent 65%);pointer-events:none}
.appt-sec::after{content:'';position:absolute;bottom:-20%;left:-5%;width:500px;height:500px;border-radius:50%;background:radial-gradient(circle,rgba(184,134,11,.04) 0%,transparent 65%);pointer-events:none}
.appt-grid{display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center;position:relative;z-index:1}
.appt-info-list{display:flex;flex-direction:column;gap:18px;margin-top:35px}
.ai-item{display:flex;align-items:start;gap:15px;padding:20px;background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.06);border-radius:var(--r-md)}
.ai-ico{width:44px;height:44px;background:rgba(184,134,11,.12);border:1px solid rgba(184,134,11,.2);border-radius:var(--r);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.ai-ico i{color:var(--gold);font-size:1rem}
.ai-body h4{font-size:.88rem;font-weight:700;color:var(--white);margin-bottom:4px}
.ai-body p{font-size:.8rem;color:rgba(255,255,255,.48);line-height:1.6}
.appt-form{background:var(--white);border-radius:var(--r-lg);padding:48px 42px;box-shadow:0 30px 80px rgba(0,0,0,.3)}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.fg{margin-bottom:14px}
.fg.full{grid-column:1/-1}
.flabel{display:block;font-size:.72rem;font-weight:700;color:var(--text-mid);margin-bottom:6px;letter-spacing:.5px;text-transform:uppercase}
.finput{width:100%;padding:12px 15px;border:1.5px solid var(--border);border-radius:var(--r-md);font-size:.85rem;font-family:inherit;color:var(--text);background:var(--white);transition:all .3s}
.finput:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px rgba(184,134,11,.1)}
.finput::placeholder{color:var(--text-lighter)}
textarea.finput{min-height:95px;resize:vertical}
select.finput{cursor:pointer;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' fill='%23999'%3E%3Cpath d='M0 0l5 6 5-6z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 14px center}
.fsubmit{width:100%;padding:15px;background:var(--dark);color:var(--white);border:none;border-radius:var(--r-md);font-family:inherit;font-size:.85rem;font-weight:700;cursor:pointer;transition:all .4s var(--ease);letter-spacing:.5px;position:relative;overflow:hidden}
.fsubmit::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,var(--gold),var(--gold-dark));opacity:0;transition:opacity .3s}
.fsubmit:hover::before{opacity:1}
.fsubmit span{position:relative;z-index:1}
.fsubmit:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(184,134,11,.3)}
.falert-ok{background:#f0faf4;border:1px solid #b3dfc4;color:#1a5c36;padding:13px 16px;border-radius:var(--r-md);font-size:.84rem;font-weight:600;margin-bottom:18px;display:flex;align-items:center;gap:9px}
.falert-er{background:#fdf3f3;border:1px solid #f0c0c0;color:#7a1e1e;padding:13px 16px;border-radius:var(--r-md);font-size:.84rem;margin-bottom:18px}
.contact-sec{background:var(--light)}
.contact-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(235px,1fr));gap:16px;margin-bottom:50px}
.cc{background:var(--white);border:1.5px solid var(--border);border-radius:var(--r-lg);padding:32px 24px;text-align:center;transition:all .4s var(--ease)}
.cc:hover{border-color:var(--gold);transform:translateY(-5px);box-shadow:var(--shadow-md)}
.cc-ico{width:56px;height:56px;background:linear-gradient(135deg,var(--gold),var(--gold-dark));border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;color:var(--white);font-size:1.2rem}
.cc h4{font-size:.92rem;font-weight:700;color:var(--dark);margin-bottom:8px}
.cc p,.cc a{font-size:.84rem;color:var(--text-light);line-height:1.65}
.cc a{transition:color .3s}
.cc a:hover{color:var(--gold)}
.map-box{border-radius:var(--r-lg);overflow:hidden;height:380px;border:1.5px solid var(--border)}
.map-box iframe{width:100%;height:100%;border:none;display:block}
.footer{background:var(--dark);padding:65px 0 0}
.footer-grid{max-width:1440px;margin:0 auto;padding:0 40px 50px;display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:50px;border-bottom:1px solid var(--border-dark)}
.footer-logo{display:flex;align-items:center;gap:12px;margin-bottom:16px}
.footer-logo-icon{width:44px;height:44px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:var(--r-md);display:flex;align-items:center;justify-content:center}
.footer-logo-icon i{color:var(--gold);font-size:1.2rem}
.footer-logo-txt h3{font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--white);font-weight:700}
.footer-logo-txt p{font-size:.6rem;color:rgba(255,255,255,.35);letter-spacing:2px;text-transform:uppercase}
.footer-about{font-size:.82rem;color:rgba(255,255,255,.45);line-height:1.85;margin-bottom:22px}
.footer-socials{display:flex;gap:8px}
.footer-socials a{width:36px;height:36px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);border-radius:var(--r);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.4);font-size:.85rem;transition:all .3s}
.footer-socials a:hover{background:var(--gold);border-color:var(--gold);color:var(--white);transform:translateY(-3px)}
.footer-col h4{font-size:.72rem;font-weight:700;color:rgba(255,255,255,.9);letter-spacing:2.5px;text-transform:uppercase;margin-bottom:20px;padding-bottom:10px;border-bottom:1px solid rgba(184,134,11,.2)}
.footer-links{list-style:none;display:flex;flex-direction:column;gap:9px}
.footer-links a{font-size:.82rem;color:rgba(255,255,255,.45);transition:all .3s;display:flex;align-items:center;gap:7px}
.footer-links a::before{content:'›';color:var(--gold);font-size:1rem;transition:transform .3s}
.footer-links a:hover{color:rgba(255,255,255,.85);padding-left:3px}
.footer-links a:hover::before{transform:translateX(2px)}
.footer-contact-items{display:flex;flex-direction:column;gap:11px}
.fci{display:flex;align-items:start;gap:9px;font-size:.8rem;color:rgba(255,255,255,.45)}
.fci i{color:var(--gold);font-size:.8rem;margin-top:2px;flex-shrink:0}
.fci a{color:rgba(255,255,255,.45);transition:color .3s}
.fci a:hover{color:var(--gold-light)}
.footer-bottom{max-width:1440px;margin:0 auto;padding:18px 40px;display:flex;justify-content:space-between;align-items:center;font-size:.75rem;color:rgba(255,255,255,.25);flex-wrap:wrap;gap:8px}
.footer-bottom a{color:rgba(184,134,11,.6);transition:color .3s}
.footer-bottom a:hover{color:var(--gold-light)}
.wa-btn{position:fixed;bottom:24px;right:24px;z-index:900;width:54px;height:54px;background:#25d366;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.65rem;box-shadow:0 6px 24px rgba(37,211,102,.4);transition:all .3s;animation:waPulse 3s infinite}
.wa-btn:hover{transform:scale(1.1);background:#20b858}
@keyframes waPulse{0%,100%{box-shadow:0 6px 24px rgba(37,211,102,.4)}50%{box-shadow:0 6px 36px rgba(37,211,102,.6)}}
@media(max-width:1200px){.brands-grid{grid-template-columns:repeat(4,1fr)}.gallery-grid{grid-template-columns:repeat(3,1fr)}.about-grid{grid-template-columns:1fr}.about-visual{display:none}.about-content{padding:60px 50px}}
@media(max-width:1024px){.footer-grid{grid-template-columns:1fr 1fr;gap:30px}.appt-grid{grid-template-columns:1fr;gap:40px}.stats-row{grid-template-columns:1fr 1fr}}
@media(max-width:768px){
    .topbar-inner{padding:8px 18px;justify-content:center}.topbar-info{flex-wrap:wrap;justify-content:center;gap:8px}.topbar-right{width:100%;justify-content:center}
    .navbar-inner{padding:0 18px;height:62px}.mobile-btn{display:flex}
    .nav-menu{display:none;position:fixed;top:62px;left:0;width:100%;background:var(--white);flex-direction:column;padding:18px;border-top:1px solid var(--border);box-shadow:0 20px 40px rgba(0,0,0,.1);z-index:998;gap:3px}
    .nav-menu.open{display:flex}.nav-a{text-align:center;padding:11px}.nav-cta{text-align:center}
    .hero-wrap{padding:0 18px}.hero-scroll{display:none}
    .hero-dots{right:16px;bottom:20px}
    .container{padding:0 18px}.section{padding:60px 0}.sec-sm{padding:45px 0}
    .stats-row{grid-template-columns:1fr 1fr}.stat{padding:32px 15px}
    .services-wrap{grid-template-columns:1fr}
    .gallery-grid{grid-template-columns:1fr 1fr;grid-auto-rows:150px}.gi:nth-child(5n+1){grid-column:span 1;grid-row:span 1}
    .brands-grid{grid-template-columns:repeat(3,1fr);gap:8px}.brand-card{padding:18px 12px}.brand-card img{height:30px}
    .rev{min-width:280px}
    .appt-form{padding:26px 20px}
    .form-row{grid-template-columns:1fr}
    .footer-grid{grid-template-columns:1fr;padding:0 18px 35px;gap:25px}
    .footer-bottom{padding:15px 18px;justify-content:center;text-align:center}
}
@media(max-width:480px){.brands-grid{grid-template-columns:repeat(2,1fr)}.contact-grid{grid-template-columns:1fr}.hero-h{font-size:1.75rem}.hero-btns{flex-direction:column}}
</style>
</head>
<body>

<div class="topbar">
    <div class="topbar-inner">
        <div class="topbar-info">
            <div class="ti"><i class="fas fa-phone-alt"></i><a href="tel:<?php echo cfg('site_phone'); ?>"><?php echo cfg('site_phone'); ?></a></div>
            <div class="ti"><i class="fas fa-envelope"></i><a href="mailto:<?php echo cfg('site_email'); ?>"><?php echo cfg('site_email'); ?></a></div>
            <div class="ti"><i class="fas fa-clock"></i><?php echo cfg('site_working_hours'); ?></div>
            <div class="ti"><i class="fas fa-map-marker-alt"></i><?php echo cfg('site_address'); ?></div>
        </div>
        <div class="topbar-right">
            <div class="topbar-socials">
                <a href="<?php echo cfg('site_instagram'); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="<?php echo cfg('site_facebook'); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="<?php echo cfg('site_youtube'); ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                <a href="https://wa.me/<?php echo cfg('site_whatsapp'); ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
            </div>
            <div class="topbar-divider"></div>
            <div class="topbar-badge"><span></span>Hizmetinizdeyiz</div>
        </div>
    </div>
</div>

<nav class="navbar">
    <div class="navbar-inner">
        <a href="#" class="nav-brand">
            <div class="nav-brand-icon">
                <div class="nav-brand-icon-bg"></div>
                <div class="nav-brand-icon-gold"></div>
                <i class="fas fa-car-side"></i>
            </div>
            <div class="nav-brand-texts">
                <h1><?php echo cfg('site_name'); ?></h1>
                <p><?php echo cfg('site_slogan'); ?></p>
            </div>
        </a>
        <button class="mobile-btn" onclick="toggleNav()" id="mBtn"><i class="fas fa-bars" id="mIcon"></i></button>
        <div class="nav-menu" id="navMenu">
            <a href="#anasayfa" class="nav-a" onclick="closeNav()">Anasayfa</a>
            <a href="#hizmetler" class="nav-a" onclick="closeNav()">Hizmetler</a>
            <a href="#hakkimizda" class="nav-a" onclick="closeNav()">Hakkımızda</a>
            <a href="#galeri" class="nav-a" onclick="closeNav()">Galeri</a>
            <a href="#yorumlar" class="nav-a" onclick="closeNav()">Yorumlar</a>
            <a href="#iletisim" class="nav-a" onclick="closeNav()">İletişim</a>
            <a href="#randevu" class="nav-cta" onclick="closeNav()"><span><i class="fas fa-calendar-check"></i> Randevu Al</span></a>
        </div>
    </div>
</nav>

<section class="hero" id="anasayfa">
    <div class="hero-slides">
        <?php foreach ($sliders as $i => $s): ?>
        <div class="hs <?php echo $i===0?'on':''; ?>" style="background-image:url('<?php echo htmlspecialchars($s['image']); ?>')"></div>
        <?php endforeach; ?>
    </div>
    <div class="hero-wrap">
        <div class="hero-box" id="heroBox">
            <div class="hero-eyebrow"><i class="fas fa-award"></i><?php echo cfg('site_name'); ?> — Güvenilir Servis</div>
            <h2 class="hero-h" id="heroH"></h2>
            <p class="hero-p" id="heroP"></p>
            <div class="hero-btns">
                <a href="#randevu" class="btn btn-gold"><i class="fas fa-calendar-check"></i>Randevu Al</a>
                <a href="tel:<?php echo cfg('site_phone'); ?>" class="btn btn-ghost"><i class="fas fa-phone"></i>Hemen Ara</a>
            </div>
        </div>
    </div>
    <div class="hero-scroll"><div class="hero-scroll-line"></div></div>
    <div class="hero-dots" id="heroDots">
        <?php foreach ($sliders as $i => $s): ?>
        <div class="hd <?php echo $i===0?'on':''; ?>" onclick="goSlide(<?php echo $i; ?>)"></div>
        <?php endforeach; ?>
    </div>
</section>

<?php if (!empty($stats)): ?>
<div class="stats">
    <div class="stats-row">
        <?php foreach ($stats as $st): ?>
        <div class="stat">
            <div class="stat-ico"><i class="fas <?php echo htmlspecialchars($st['icon']); ?>"></i></div>
            <div class="stat-val"><?php echo htmlspecialchars($st['value']); ?></div>
            <div class="stat-lbl"><?php echo htmlspecialchars($st['label']); ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<?php if (!empty($services)): ?>
<section class="section" id="hizmetler" style="padding-top:90px;padding-bottom:0">
    <div class="container">
        <div class="sec-head c">
            <div class="sec-eye c">Hizmetlerimiz</div>
            <h2 class="sec-h">Kapsamlı Araç Bakım<br>& Onarım Hizmetleri</h2>
            <p class="sec-p">Deneyimli kadromuz ve modern ekipmanlarımızla tüm marka araçlara profesyonel servis</p>
            <div class="sec-line c"></div>
        </div>
    </div>
    <div class="services-wrap">
        <?php foreach ($services as $sv): ?>
        <div class="svc">
            <div class="svc-icon-wrap"><i class="fas <?php echo htmlspecialchars($sv['icon']); ?>"></i></div>
            <h3><?php echo htmlspecialchars($sv['title']); ?></h3>
            <p><?php echo htmlspecialchars($sv['description']); ?></p>
            <?php if ($sv['price_info']): ?>
            <div class="svc-price"><?php echo htmlspecialchars($sv['price_info']); ?></div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="section" id="hakkimizda" style="padding:0">
    <div class="about-grid">
        <div class="about-visual">
            <img src="<?php echo htmlspecialchars(cfg('site_about_image','https://images.unsplash.com/photo-1625047509248-ec889cbff17f?w=800')); ?>" alt="Hakkımızda" loading="lazy">
            <div class="about-visual-over"></div>
            <div class="about-award"><span class="num">20+</span><span class="lbl">Yıllık Tecrübe</span></div>
        </div>
        <div class="about-content">
            <div class="sec-eye">Hakkımızda</div>
            <h2 class="sec-h"><?php echo htmlspecialchars(cfg('site_about_title')); ?></h2>
            <p class="sec-p"><?php echo htmlspecialchars(cfg('site_about_text')); ?></p>
            <div class="about-features">
                <div class="af"><div class="af-icon"><i class="fas fa-certificate"></i></div><div class="af-text"><h4>Sertifikalı Ekip</h4><p>Alanında uzman teknisyenler</p></div></div>
                <div class="af"><div class="af-icon"><i class="fas fa-microchip"></i></div><div class="af-text"><h4>Modern Teknoloji</h4><p>Son nesil teşhis sistemleri</p></div></div>
                <div class="af"><div class="af-icon"><i class="fas fa-shield-halved"></i></div><div class="af-text"><h4>İşçilik Garantisi</h4><p>Tüm hizmetlere garanti</p></div></div>
                <div class="af"><div class="af-icon"><i class="fas fa-stopwatch"></i></div><div class="af-text"><h4>Hızlı Teslimat</h4><p>Söz verilen sürede teslim</p></div></div>
            </div>
            <div class="about-btns">
                <a href="#randevu" class="btn btn-dark"><i class="fas fa-calendar-check"></i>Randevu Al</a>
                <a href="tel:<?php echo cfg('site_phone'); ?>" class="btn btn-border"><i class="fas fa-phone"></i><?php echo cfg('site_phone'); ?></a>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($gallery)): ?>
<section class="section gallery-sec" id="galeri">
    <div class="container">
        <div class="sec-head c">
            <div class="sec-eye c">Galeri</div>
            <h2 class="sec-h">Yaptığımız İşlerden<br>Seçme Örnekler</h2>
            <p class="sec-p">Ekibimizin gerçekleştirdiği çalışmalardan bazı kareler</p>
            <div class="sec-line c"></div>
        </div>
        <div class="gallery-filters">
            <button class="gf on" onclick="filterG('all',this)">Tümü</button>
            <?php foreach ($gallery_cats as $gc): ?>
            <button class="gf" onclick="filterG('<?php echo htmlspecialchars($gc['category']); ?>',this)"><?php echo htmlspecialchars($gc['category']); ?></button>
            <?php endforeach; ?>
        </div>
        <div class="gallery-grid">
            <?php foreach ($gallery as $gi): ?>
            <div class="gi" data-cat="<?php echo htmlspecialchars($gi['category']); ?>" onclick="openLB('<?php echo htmlspecialchars($gi['image']); ?>')">
                <img src="<?php echo htmlspecialchars($gi['image']); ?>" alt="<?php echo htmlspecialchars($gi['title']); ?>" loading="lazy">
                <div class="gi-over">
                    <div class="gi-zoom"><i class="fas fa-magnifying-glass-plus"></i></div>
                    <h4><?php echo htmlspecialchars($gi['title']); ?></h4>
                    <span><?php echo htmlspecialchars($gi['category']); ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<div class="lightbox" id="lightbox" onclick="if(event.target===this)closeLB()">
    <button class="lb-x" onclick="closeLB()"><i class="fas fa-times"></i></button>
    <img class="lb-img" id="lbImg" src="" alt="">
</div>

<?php if (!empty($brands)): ?>
<div class="sec-sm brands-section">
    <div class="container">
        <p class="brands-label">Hizmet Verdiğimiz Markalar</p>
        <div class="brands-grid">
            <?php foreach ($brands as $b): ?>
            <div class="brand-card">
                <img src="<?php echo htmlspecialchars($b['logo']); ?>" alt="<?php echo htmlspecialchars($b['name']); ?>" loading="lazy">
                <span><?php echo htmlspecialchars($b['name']); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<section class="section reviews-sec" id="yorumlar">
    <div class="container">
        <div class="sec-head c">
            <div class="sec-eye c" style="color:var(--gold-light)">Referanslar</div>
            <h2 class="sec-h w">Müşterilerimiz<br>Ne Diyor?</h2>
            <p class="sec-p w">Gerçek müşterilerimizden gerçek deneyimler</p>
            <div class="sec-line c"></div>
        </div>

        <?php if (!empty($testimonials)): ?>
        <div class="rev-track" id="revTrack">
            <?php foreach ($testimonials as $t): ?>
            <div class="rev">
                <div class="rev-stars">
                    <?php for($i=0;$i<intval($t['rating']);$i++): ?><i class="fas fa-star"></i><?php endfor; ?>
                    <?php for($i=intval($t['rating']);$i<5;$i++): ?><i class="far fa-star"></i><?php endfor; ?>
                </div>
                <p class="rev-quote"><?php echo htmlspecialchars($t['comment']); ?></p>
                <div class="rev-author">
                    <div class="rev-av"><?php echo mb_strtoupper(mb_substr($t['name'],0,1,'UTF-8'),'UTF-8'); ?></div>
                    <div>
                        <div class="rev-name"><?php echo htmlspecialchars($t['name']); ?></div>
                        <div class="rev-vehicle"><?php echo htmlspecialchars($t['vehicle'] ?? ''); ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="add-review-box">
            <h3 class="sec-h w" style="font-size:1.3rem; margin-bottom: 20px;">Siz de Değerlendirin</h3>
            <?php if (isset($_GET['rev']) && $_GET['rev'] == 'ok'): ?>
            <div class="falert-ok"><i class="fas fa-check-circle"></i> Yorumunuz başarıyla eklendi! Teşekkür ederiz.</div>
            <?php elseif ($rev_error): ?>
            <div class="falert-er"><i class="fas fa-exclamation-circle"></i> Lütfen ad soyad ve yorum alanlarını doldurun.</div>
            <?php endif; ?>
            
            <form method="POST" action="#yorumlar" class="rev-form">
                <div class="form-row">
                    <div class="fg">
                        <input type="text" name="r_name" class="finput" placeholder="Adınız Soyadınız" required>
                    </div>
                    <div class="fg">
                        <select name="r_rating" class="finput">
                            <option value="5">5 Yıldız - Mükemmel</option>
                            <option value="4">4 Yıldız - Çok İyi</option>
                            <option value="3">3 Yıldız - İdare Eder</option>
                            <option value="2">2 Yıldız - Kötü</option>
                            <option value="1">1 Yıldız - Çok Kötü</option>
                        </select>
                    </div>
                    <div class="fg full">
                        <textarea name="r_comment" class="finput" placeholder="Hizmetimiz hakkındaki düşünceleriniz..." required></textarea>
                    </div>
                    <div class="fg full">
                        <button type="submit" name="submit_review" class="fsubmit" style="background:var(--gold);color:var(--white);"><span>Yorumu Gönder</span></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<section class="section appt-sec" id="randevu">
    <div class="container">
        <div class="appt-grid">
            <div>
                <div class="sec-eye" style="color:var(--gold-light)">Online Randevu</div>
                <h2 class="sec-h w">Randevunuzu<br>Hemen Oluşturun</h2>
                <p class="sec-p w">Formu doldurun, ekibimiz en kısa sürede sizi arasın.</p>
                <div class="appt-info-list">
                    <div class="ai-item">
                        <div class="ai-ico"><i class="fas fa-phone-alt"></i></div>
                        <div class="ai-body"><h4>Telefon</h4><p><?php echo cfg('site_phone'); ?><?php $p2=cfg('site_phone2');if($p2) echo '  ·  '.$p2; ?></p></div>
                    </div>
                    <div class="ai-item">
                        <div class="ai-ico"><i class="fas fa-clock"></i></div>
                        <div class="ai-body"><h4>Çalışma Saatleri</h4><p><?php echo cfg('site_working_hours'); ?><br><?php echo cfg('site_sunday'); ?></p></div>
                    </div>
                    <div class="ai-item">
                        <div class="ai-ico"><i class="fas fa-location-dot"></i></div>
                        <div class="ai-body"><h4>Adresimiz</h4><p><?php echo cfg('site_address'); ?></p></div>
                    </div>
                </div>
            </div>
            <div class="appt-form">
                <?php if ($appt_success): ?>
                <div class="falert-ok"><i class="fas fa-check-circle"></i>Randevunuz alındı! En kısa sürede sizi arayacağız.</div>
                <?php elseif ($appt_error): ?>
                <div class="falert-er"><i class="fas fa-exclamation-circle"></i> Ad soyad ve telefon alanları zorunludur.</div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-row">
                        <div class="fg"><label class="flabel">Ad Soyad *</label><input type="text" name="name" class="finput" placeholder="Adınız Soyadınız" required></div>
                        <div class="fg"><label class="flabel">Telefon *</label><input type="tel" name="phone" class="finput" placeholder="0555 000 00 00" required></div>
                        <div class="fg"><label class="flabel">E-posta</label><input type="email" name="email" class="finput" placeholder="email@ornek.com"></div>
                        <div class="fg"><label class="flabel">Araç Bilgisi</label><input type="text" name="vehicle" class="finput" placeholder="Marka Model Yıl"></div>
                        <div class="fg"><label class="flabel">Hizmet</label>
                            <select name="service_type" class="finput">
                                <option value="">Seçiniz</option>
                                <?php foreach ($services as $sv): ?>
                                <option value="<?php echo htmlspecialchars($sv['title']); ?>"><?php echo htmlspecialchars($sv['title']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="fg"><label class="flabel">Tercih Tarihi</label><input type="date" name="preferred_date" class="finput" min="<?php echo date('Y-m-d'); ?>"></div>
                        <div class="fg full"><label class="flabel">Mesajınız</label><textarea name="message" class="finput" placeholder="Aracınızla ilgili notlarınızı yazabilirsiniz..."></textarea></div>
                        <div class="fg full"><button type="submit" name="make_appointment" class="fsubmit"><span><i class="fas fa-calendar-check"></i>   Randevu Oluştur</span></button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="section contact-sec" id="iletisim">
    <div class="container">
        <div class="sec-head c">
            <div class="sec-eye c">İletişim</div>
            <h2 class="sec-h">Bize Ulaşın</h2>
            <p class="sec-p">Her türlü soru ve ihtiyacınız için buradayız</p>
            <div class="sec-line c"></div>
        </div>
        <div class="contact-grid">
            <div class="cc">
                <div class="cc-ico"><i class="fas fa-phone-alt"></i></div>
                <h4>Telefon</h4>
                <p><a href="tel:<?php echo cfg('site_phone'); ?>"><?php echo cfg('site_phone'); ?></a></p>
                <?php $p2=cfg('site_phone2');if($p2): ?><p><a href="tel:<?php echo $p2; ?>"><?php echo $p2; ?></a></p><?php endif; ?>
            </div>
            <div class="cc">
                <div class="cc-ico"><i class="fas fa-envelope"></i></div>
                <h4>E-posta</h4>
                <p><a href="mailto:<?php echo cfg('site_email'); ?>"><?php echo cfg('site_email'); ?></a></p>
            </div>
            <div class="cc">
                <div class="cc-ico"><i class="fas fa-location-dot"></i></div>
                <h4>Adres</h4>
                <p><?php echo cfg('site_address'); ?></p>
                <?php $maps=cfg('site_maps');if($maps && $maps!='#'): ?><a href="<?php echo $maps; ?>" target="_blank" style="display:inline-flex;align-items:center;gap:5px;color:var(--gold);font-size:.78rem;font-weight:700;margin-top:10px"><i class="fas fa-diamond-turn-right"></i>Yol Tarifi Al</a><?php endif; ?>
            </div>
            <div class="cc">
                <div class="cc-ico"><i class="fas fa-clock"></i></div>
                <h4>Çalışma Saatleri</h4>
                <p><?php echo cfg('site_working_hours'); ?></p>
                <p><?php echo cfg('site_sunday'); ?></p>
            </div>
        </div>
        <?php $embed=cfg('site_maps_embed');if($embed && strpos($embed,'maps.google.com')!==false && $embed!='https://maps.google.com/maps?q=istanbul&output=embed'): ?>
        <div class="map-box"><iframe src="<?php echo htmlspecialchars($embed); ?>" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe></div>
        <?php endif; ?>
    </div>
</section>

<footer class="footer">
    <div class="footer-grid">
        <div>
            <div class="footer-logo">
                <div class="footer-logo-icon"><i class="fas fa-car-side"></i></div>
                <div class="footer-logo-txt"><h3><?php echo cfg('site_name'); ?></h3><p><?php echo cfg('site_slogan'); ?></p></div>
            </div>
            <p class="footer-about"><?php echo cfg('site_about_text'); ?></p>
            <div class="footer-socials">
                <a href="<?php echo cfg('site_instagram'); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="<?php echo cfg('site_facebook'); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="<?php echo cfg('site_youtube'); ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                <a href="<?php echo cfg('site_twitter'); ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                <a href="https://wa.me/<?php echo cfg('site_whatsapp'); ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
        <div>
            <h4>Hizmetler</h4>
            <ul class="footer-links">
                <?php foreach (array_slice($services,0,7) as $sv): ?>
                <li><a href="#hizmetler"><?php echo htmlspecialchars($sv['title']); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h4>Hızlı Menü</h4>
            <ul class="footer-links">
                <li><a href="#anasayfa">Anasayfa</a></li>
                <li><a href="#hizmetler">Hizmetler</a></li>
                <li><a href="#hakkimizda">Hakkımızda</a></li>
                <li><a href="#galeri">Galeri</a></li>
                <li><a href="#yorumlar">Müşteri Yorumları</a></li>
                <li><a href="#randevu">Randevu Al</a></li>
                <li><a href="admin.php">Yönetim Paneli</a></li>
            </ul>
        </div>
        <div>
            <h4>İletişim</h4>
            <div class="footer-contact-items">
                <div class="fci"><i class="fas fa-phone-alt"></i><a href="tel:<?php echo cfg('site_phone'); ?>"><?php echo cfg('site_phone'); ?></a></div>
                <div class="fci"><i class="fas fa-envelope"></i><a href="mailto:<?php echo cfg('site_email'); ?>"><?php echo cfg('site_email'); ?></a></div>
                <div class="fci"><i class="fas fa-location-dot"></i><span><?php echo cfg('site_address'); ?></span></div>
                <div class="fci"><i class="fas fa-clock"></i><span><?php echo cfg('site_working_hours'); ?></span></div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <span>© <?php echo date('Y'); ?> <?php echo cfg('site_name'); ?> — Tüm hakları saklıdır.</span>
        <span>Profesyonel Web Çözümleri</span>
    </div>
</footer>

<a href="https://wa.me/<?php echo cfg('site_whatsapp'); ?>?text=Merhaba%2C%20bilgi%20almak%20istiyorum." target="_blank" class="wa-btn" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>

<script>
const slidesData = <?php echo json_encode(array_map(fn($s) => ['title'=>$s['title'],'subtitle'=>$s['subtitle']], $sliders), JSON_UNESCAPED_UNICODE); ?>;
let cur = 0;
const slideEls = document.querySelectorAll('.hs');
const dotEls = document.querySelectorAll('.hd');
const heroH = document.getElementById('heroH');
const heroP = document.getElementById('heroP');
let timer;

function updateText(i) {
    if (!slidesData[i]) return;
    heroH.innerHTML = slidesData[i].title;
    heroP.innerHTML = slidesData[i].subtitle;
}

function goSlide(n) {
    if (slideEls.length === 0) return;
    slideEls[cur].classList.remove('on');
    dotEls[cur].classList.remove('on');
    cur = (n + slideEls.length) % slideEls.length;
    slideEls[cur].classList.add('on');
    dotEls[cur].classList.add('on');
    updateText(cur);
    clearInterval(timer);
    timer = setInterval(() => goSlide(cur + 1), 5500);
}

if (slideEls.length > 0) {
    updateText(0);
    if (slideEls.length > 1) {
        timer = setInterval(() => goSlide(cur + 1), 5500);
    }
}

function toggleNav() {
    const m = document.getElementById('navMenu');
    const ico = document.getElementById('mIcon');
    m.classList.toggle('open');
    ico.className = m.classList.contains('open') ? 'fas fa-times' : 'fas fa-bars';
}
function closeNav() {
    document.getElementById('navMenu').classList.remove('open');
    document.getElementById('mIcon').className = 'fas fa-bars';
}

document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        const t = document.querySelector(a.getAttribute('href'));
        if (t) { e.preventDefault(); t.scrollIntoView({behavior:'smooth',block:'start'}); }
    });
});

function filterG(cat, btn) {
    document.querySelectorAll('.gf').forEach(b => b.classList.remove('on'));
    btn.classList.add('on');
    document.querySelectorAll('.gi').forEach(el => {
        el.style.display = (cat === 'all' || el.dataset.cat === cat) ? '' : 'none';
    });
}

function openLB(src) {
    document.getElementById('lbImg').src = src;
    document.getElementById('lightbox').classList.add('on');
    document.body.style.overflow = 'hidden';
}
function closeLB() {
    document.getElementById('lightbox').classList.remove('on');
    document.getElementById('lbImg').src = '';
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLB(); });

const rt = document.getElementById('revTrack');
if (rt) {
    let d=false, sx, sl;
    rt.addEventListener('mousedown', e => { d=true; sx=e.pageX-rt.offsetLeft; sl=rt.scrollLeft; });
    rt.addEventListener('mousemove', e => { if(!d) return; e.preventDefault(); rt.scrollLeft = sl-(e.pageX-rt.offsetLeft-sx); });
    ['mouseup','mouseleave'].forEach(ev => rt.addEventListener(ev, () => d=false));
}
</script>
</body>
</html>