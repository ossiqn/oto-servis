CREATE DATABASE IF NOT EXISTS `aracservis` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `aracservis`;

CREATE TABLE `site_config` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `config_key` VARCHAR(100) UNIQUE,
    `config_value` TEXT,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `services` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `icon` VARCHAR(100) DEFAULT 'fa-wrench',
    `image` TEXT,
    `price_info` VARCHAR(255),
    `is_active` TINYINT DEFAULT 1,
    `display_order` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `stats` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ziyaret_sayisi` int(11) DEFAULT 0,
  `musteri_sayisi` int(11) DEFAULT 0,
  `tamamlanan_islem` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `stats` (`id`, `ziyaret_sayisi`, `musteri_sayisi`, `tamamlanan_islem`) 
VALUES (1, 0, 0, 0);

CREATE TABLE `gallery` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `title` VARCHAR(255),
    `description` TEXT,
    `image` TEXT NOT NULL,
    `category` VARCHAR(100),
    `is_active` TINYINT DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `stats`;

CREATE TABLE `stats` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `icon` varchar(100) DEFAULT 'fas fa-chart-bar',
  `value` varchar(100) DEFAULT '0',
  `label` varchar(100) DEFAULT 'İstatistik',
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `stats` (`icon`, `value`, `label`, `display_order`, `is_active`) VALUES
('fas fa-users', '1250', 'Mutlu Müşteri', 1, 1),
('fas fa-car', '3500', 'Araç Servisi', 2, 1),
('fas fa-tools', '850', 'Tamamlanan İşlem', 3, 1),
('fas fa-star', '150', 'Olumlu Yorum', 4, 1);

CREATE TABLE `testimonials` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `vehicle` VARCHAR(255),
    `comment` TEXT NOT NULL,
    `rating` INT DEFAULT 5,
    `is_active` TINYINT DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `brands` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `logo` TEXT,
    `is_active` TINYINT DEFAULT 1,
    `display_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `sliders` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `title` VARCHAR(255),
    `subtitle` TEXT,
    `image` TEXT,
    `button_text` VARCHAR(100),
    `button_url` VARCHAR(255),
    `is_active` TINYINT DEFAULT 1,
    `display_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `admins` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `username` VARCHAR(100) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `appointments` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(50) NOT NULL,
    `email` VARCHAR(255),
    `vehicle` VARCHAR(255),
    `service_type` VARCHAR(255),
    `preferred_date` DATE,
    `message` TEXT,
    `status` ENUM('beklemede','onaylandi','tamamlandi','iptal') DEFAULT 'beklemede',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `admins` (`username`, `password`, `email`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@premiumotoservis.com');

INSERT INTO `services` (`title`, `description`, `icon`, `price_info`, `display_order`) VALUES
('Motor Bakım & Onarım', 'Komple motor bakım, yağ değişimi, filtre değişimi, kayış değişimi, motor revizyonu ve tüm motor arıza tespit işlemleri profesyonel ekibimiz tarafından yapılmaktadır.', 'fa-engine', 'Başlangıç: ₺2.500', 1),
('Fren Sistemi', 'Fren balata değişimi, fren diski tornalama/değişimi, fren hidroliği değişimi, ABS arıza tespiti ve onarımı. Güvenliğiniz bizim önceliğimiz.', 'fa-brake-warning', 'Başlangıç: ₺1.500', 2),
('Şanzıman & Vites', 'Manuel ve otomatik şanzıman bakım, onarım ve revizyonu. Debriyaj seti değişimi, şanzıman yağı değişimi işlemleri.', 'fa-gears', 'Başlangıç: ₺3.000', 3),
('Elektrik & Elektronik', 'Araç elektrik tesisatı, akü, marş motoru, dinamö, klima sistemi, far ayarı, sensör arıza tespiti ve onarımı.', 'fa-bolt', 'Başlangıç: ₺1.000', 4),
('Boya & Kaporta', 'Profesyonel araç boyama, göçük düzeltme, kaporta onarımı, pasta cila, seramik kaplama hizmetleri.', 'fa-spray-can', 'Başlangıç: ₺5.000', 5),
('Lastik & Rot Balans', 'Lastik değişimi, rot balans ayarı, lastik onarımı, mevsimlik lastik saklama hizmeti.', 'fa-tire', 'Başlangıç: ₺800', 6),
('Periyodik Bakım', 'Araç periyodik bakım paketleri. Yağ, filtre, antifriz, fren hidroliği kontrolleri tek pakette.', 'fa-clipboard-check', 'Başlangıç: ₺2.000', 7),
('Egzoz Sistemi', 'Egzoz onarımı, katalitik konvertör, egzoz borusu değişimi, emisyon ayarı işlemleri.', 'fa-wind', 'Başlangıç: ₺1.200', 8),
('Süspansiyon & Direksiyon', 'Amortisör değişimi, rotil, rotbaşı, viraj demiri, direksiyon kutusu onarımı.', 'fa-car-side', 'Başlangıç: ₺1.800', 9),
('Araç Detaylı Yıkama', 'İç dış detaylı temizlik, motor yıkama, deri bakım, koltuk yıkama, ozon ile koku giderme.', 'fa-shower', 'Başlangıç: ₺500', 10),
('Klima Bakım', 'Klima gazı dolumu, klima kompresör tamiri, kalorifer peteği değişimi, polen filtresi değişimi.', 'fa-snowflake', 'Başlangıç: ₺900', 11),
('Arıza Tespit', 'Bilgisayarlı arıza tespit, OBD tarama, sensör kontrolü, motor analizi. Tüm marka ve modellere uygun.', 'fa-laptop-medical', 'Başlangıç: ₺300', 12);

INSERT INTO `testimonials` (`name`, `vehicle`, `comment`, `rating`) VALUES
('Mehmet Yılmaz', 'BMW 320i', 'Motor bakımını yaptırdım, çok memnun kaldım. Profesyonel ekip, uygun fiyat. Herkese tavsiye ederim.', 5),
('Ayşe Kaya', 'Mercedes C200', 'Fren sistemi tamamen yenilendi. Araç tertemiz teslim edildi. Teşekkürler!', 5),
('Ali Demir', 'Audi A4', 'Şanzıman problemi vardı, kısa sürede çözüldü. Fiyat da gayet makul. 5 yıldız!', 5),
('Fatma Çelik', 'Volkswagen Golf', 'Periyodik bakım yaptırdım. Her şey detaylı açıklandı, güven veriyor.', 5),
('Hasan Öztürk', 'Toyota Corolla', 'Klima sorunu vardı, aynı gün çözüldü. Hızlı ve güvenilir servis.', 4),
('Zeynep Arslan', 'Volvo XC60', 'Boya kaporta işi mükemmel oldu. Fabrika çıkışlı gibi teslim ettiler.', 5);

INSERT INTO `brands` (`name`, `logo`, `display_order`) VALUES
('BMW', 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/44/BMW.svg/150px-BMW.svg.png', 1),
('Mercedes', 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/90/Mercedes-Logo.svg/150px-Mercedes-Logo.svg.png', 2),
('Audi', 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/92/Audi-Logo_2016.svg/150px-Audi-Logo_2016.svg.png', 3),
('Volkswagen', 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/6d/Volkswagen_logo_2019.svg/150px-Volkswagen_logo_2019.svg.png', 4),
('Toyota', 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e7/Toyota.svg/150px-Toyota.svg.png', 5),
('Honda', 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/38/Honda.svg/150px-Honda.svg.png', 6),
('Volvo', 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/44/Volvo_Cars_logo.svg/150px-Volvo_Cars_logo.svg.png', 7),
('Renault', 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/49/Renault_2009_logo.svg/150px-Renault_2009_logo.svg.png', 8),
('Fiat', 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/12/Fiat_Automobiles_logo.svg/150px-Fiat_Automobiles_logo.svg.png', 9),
('Hyundai', 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/44/Hyundai_Motor_Company_logo.svg/150px-Hyundai_Motor_Company_logo.svg.png', 10),
('Ford', 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a0/Ford_Motor_Company_Logo.svg/150px-Ford_Motor_Company_Logo.svg.png', 11),
('Peugeot', 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/45/Peugeot_2010_logo.svg/150px-Peugeot_2010_logo.svg.png', 12);

INSERT INTO `sliders` (`title`, `subtitle`, `image`, `button_text`, `button_url`, `display_order`) VALUES
('Profesyonel Araç Bakım', 'Uzman ekibimizle aracınız güvende. Tüm marka ve modellere hizmet veriyoruz.', 'https://images.unsplash.com/photo-1625047509248-ec889cbff17f?w=1400', 'Randevu Al', '#randevu', 1),
('Motor Revizyon', '20 yıllık tecrübemizle motor bakım ve revizyon hizmetleri.', 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=1400', 'Hizmetlerimiz', '#hizmetler', 2),
('Boya & Kaporta', 'Aracınızı fabrika çıkışlı hale getiriyoruz.', 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=1400', 'Galeri', '#galeri', 3);

INSERT INTO `gallery` (`title`, `description`, `image`, `category`) VALUES
('BMW Motor Bakım', 'BMW 520d komple motor bakım işlemi', 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=800', 'Motor Bakım'),
('Mercedes Boya İşlemi', 'Mercedes C200 full boya işlemi', 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800', 'Boya Kaporta'),
('Audi Fren Sistemi', 'Audi A4 fren disk ve balata değişimi', 'https://images.unsplash.com/photo-1625047509248-ec889cbff17f?w=800', 'Fren Sistemi'),
('VW Periyodik Bakım', 'Volkswagen Golf periyodik bakım', 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=800', 'Periyodik Bakım'),
('Toyota Motor Revizyon', 'Toyota Corolla motor revizyonu', 'https://images.unsplash.com/photo-1530046339160-ce3e530c7d2f?w=800', 'Motor Bakım'),
('Detaylı İç Temizlik', 'Araç iç detaylı temizlik işlemi', 'https://images.unsplash.com/photo-1507136566006-cfc505b114fc?w=800', 'Detaylı Yıkama'),
('Volvo Şanzıman Bakım', 'Volvo XC60 otomatik şanzıman bakımı', 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=800', 'Şanzıman'),
('Lastik Değişimi', 'Mevsimlik lastik değişimi ve rot balans', 'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=800', 'Lastik');