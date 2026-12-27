<?php
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit('Jalankan seed melalui terminal: php seed.php');
}

require_once __DIR__ . '/db.php';

$envFile = __DIR__ . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || substr($trimmed, 0, 1) === '#' || strpos($trimmed, '=') === false) {
            continue;
        }
        [$key, $value] = explode('=', $trimmed, 2);
        $key = trim($key);
        $value = trim($value, " \t\n\r\0\x0B\"'");
        if ($key !== '' && getenv($key) === false) {
            putenv("$key=$value");
        }
    }
}

$adminName = getenv('SEED_ADMIN_NAME');
$adminEmail = getenv('SEED_ADMIN_EMAIL');
$adminPass = getenv('SEED_ADMIN_PASS');

if (
    $adminName === false || trim($adminName) === ''
    || $adminEmail === false || trim($adminEmail) === ''
    || $adminPass === false || $adminPass === ''
) {
    fwrite(STDERR, "SEED_ADMIN_NAME, SEED_ADMIN_EMAIL, dan SEED_ADMIN_PASS wajib diisi di environment atau .env.\n");
    exit(1);
}

$adminName = trim($adminName);
$adminEmail = trim($adminEmail);
$demoUserName = trim((string) getenv('SEED_USER_NAME'));
$demoUserEmail = trim((string) getenv('SEED_USER_EMAIL'));
$demoUserPass = (string) getenv('SEED_USER_PASS');

$users = [
    [
        'name' => $adminName,
        'email' => $adminEmail,
        'password' => password_hash($adminPass, PASSWORD_BCRYPT),
        'role' => 'admin',
    ],
];

if ($demoUserName !== '' && $demoUserEmail !== '' && $demoUserPass !== '') {
    $users[] = [
        'name' => $demoUserName,
        'email' => $demoUserEmail,
        'password' => password_hash($demoUserPass, PASSWORD_BCRYPT),
        'role' => 'user',
    ];
}

$userStmt = $pdo->prepare('INSERT IGNORE INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
foreach ($users as $item) {
    $userStmt->execute([$item['name'], $item['email'], $item['password'], $item['role']]);
}

$categories = ['Casing', 'Earphone', 'Power Bank', 'Kabel & Adapter', 'Keyboard', 'Mouse'];
$categoryStmt = $pdo->prepare('INSERT IGNORE INTO categories (name) VALUES (?)');
foreach ($categories as $categoryName) {
    $categoryStmt->execute([$categoryName]);
}

$categoryIds = [];
foreach ($pdo->query('SELECT id, name FROM categories')->fetchAll() as $row) {
    $categoryIds[$row['name']] = (int) $row['id'];
}

$products = [
    [
        'name' => 'Armor Matte MagSafe Case',
        'category' => 'Casing',
        'brand' => 'Spigen',
        'price' => 249000,
        'stock' => 20,
        'description' => 'Casing pelindung matte anti sidik jari dengan cincin magnet bawaan untuk pengisian daya nirkabel yang stabil.',
        'specifications' => "Material: TPU fleksibel + Polikarbonat matte\nKetebalan: 1.8 mm\nFitur: Pelindung kamera dan sudut Air Cushion",
        'compatibility' => 'iPhone 15, iPhone 15 Pro, iPhone 16 Series',
        'warranty' => 'Garansi Toko 6 Bulan',
        'image' => 'assets/img/products/casing-matte.jpg',
        'is_featured' => 0,
    ],
    [
        'name' => 'Lift Pro Silent Wireless Mouse',
        'category' => 'Mouse',
        'brand' => 'Logitech',
        'price' => 429000,
        'stock' => 16,
        'description' => 'Mouse nirkabel ergonomis dengan klik senyap dan sensor presisi tinggi untuk kerja maupun kuliah seharian.',
        'specifications' => "Sensor: Optik 400 - 4000 DPI\nKonektivitas: Bluetooth LE + USB Receiver\nTombol: 6 tombol termasuk navigasi samping",
        'compatibility' => 'Windows, macOS, Linux, iPadOS',
        'warranty' => 'Garansi Resmi 12 Bulan',
        'image' => 'assets/img/products/mouse-wireless.jpg',
        'is_featured' => 0,
    ],
    [
        'name' => 'K2 Compact Mechanical Keyboard 75%',
        'category' => 'Keyboard',
        'brand' => 'Keychron',
        'price' => 1199000,
        'stock' => 9,
        'description' => 'Keyboard mekanikal layout 75% ringkas dengan keycaps PBT tahan lama dan koneksi Bluetooth multi-perangkat.',
        'specifications' => "Layout: 84 tombol (75%) hot-swappable\nSwitch: Tactile Brown\nKonektivitas: Bluetooth 5.1 + Kabel USB-C",
        'compatibility' => 'macOS, Windows, Linux, Android',
        'warranty' => 'Garansi Resmi 12 Bulan',
        'image' => 'assets/img/products/keyboard-mechanical.jpg',
        'is_featured' => 0,
    ],
    [
        'name' => 'Slim Matte Shield Case',
        'category' => 'Casing',
        'brand' => 'Spigen',
        'price' => 169000,
        'stock' => 28,
        'description' => 'Casing pelindung tipis berwarna hitam matte anti sidik jari dengan bibir pelindung kamera presisi untuk pemakaian harian.',
        'specifications' => "Material: TPU fleksibel matte anti slip\nKetebalan: 1.6 mm ultra tipis\nFitur: Raised lip pelindung kamera dan tombol responsif",
        'compatibility' => 'Samsung Galaxy A55, A35, S24 Series',
        'warranty' => 'Garansi Toko 6 Bulan',
        'image' => 'assets/img/products/seed-case-matte-black.jpg',
        'is_featured' => 1,
    ],
    [
        'name' => 'Galaxy Buds Pure Wireless TWS',
        'category' => 'Earphone',
        'brand' => 'Samsung',
        'price' => 799000,
        'stock' => 15,
        'description' => 'Earbuds nirkabel putih bersih dengan kotak pengisi daya ringkas, peredam bising aktif, dan indikator LED baterai.',
        'specifications' => "Driver: Dynamic 1-way speaker jernih\nKonektivitas: Bluetooth 5.2 Auto Switch\nBaterai: Hingga 30 jam dengan charging case",
        'compatibility' => 'Android, iOS, Windows, macOS',
        'warranty' => 'Garansi Resmi 12 Bulan',
        'image' => 'assets/img/products/seed-earbuds-white.jpg',
        'is_featured' => 1,
    ],
    [
        'name' => 'Nexode Slim Power Bank 10000mAh',
        'category' => 'Power Bank',
        'brand' => 'UGREEN',
        'price' => 389000,
        'stock' => 19,
        'description' => 'Power bank tipis berbalut bodi matte dark space-gray yang mendukung fast charging 20W PD untuk mobilitas harian.',
        'specifications' => "Kapasitas: 10000 mAh Li-Polymer\nOutput: USB-C PD 20W & USB-A QC 18W\nProteksi: Kontrol suhu dan over-charge protection",
        'compatibility' => 'iPhone, Samsung Galaxy, Xiaomi, Tablet, TWS',
        'warranty' => 'Garansi Resmi 18 Bulan',
        'image' => 'assets/img/products/seed-powerbank-ugreen.jpg',
        'is_featured' => 1,
    ],
    [
        'name' => 'Fast Charge USB-C to USB-C Cable 60W',
        'category' => 'Kabel & Adapter',
        'brand' => 'UGREEN',
        'price' => 89000,
        'stock' => 42,
        'description' => 'Kabel data dan pengisian cepat USB-C ke USB-C fleksibel berwarna hitam matte dengan konektor metal tahan tekukan.',
        'specifications' => "Daya Maksimal: 60W (20V / 3A) USB Power Delivery\nPanjang: 1 meter\nTransfer Data: USB 2.0 hingga 480 Mbps",
        'compatibility' => 'Semua Smartphone, Tablet, dan Laptop USB-C',
        'warranty' => 'Garansi Resmi 12 Bulan',
        'image' => 'assets/img/products/seed-cable-usbc-black.jpg',
        'is_featured' => 0,
    ],
    [
        'name' => 'Pastel 65% Wireless Mechanical Keyboard',
        'category' => 'Keyboard',
        'brand' => 'Ajazz',
        'price' => 649000,
        'stock' => 11,
        'description' => 'Keyboard mekanikal compact 65% bertema pastel putih-ungu-pink lengkap dengan rotary volume knob dan koneksi tri-mode.',
        'specifications' => "Layout: 67 tombol (65%) + Rotary Knob Volume\nSwitch: Linear hot-swappable 5-pin\nKonektivitas: Bluetooth 5.0, Dongle 2.4GHz, dan Kabel USB-C",
        'compatibility' => 'Windows, macOS, Linux, Android, iPadOS',
        'warranty' => 'Garansi Resmi 12 Bulan',
        'image' => 'assets/img/products/seed-keyboard-pastel-knob.jpg',
        'is_featured' => 1,
    ],
    [
        'name' => 'Ergo Grip Silent Wireless Mouse',
        'category' => 'Mouse',
        'brand' => 'Logitech',
        'price' => 289000,
        'stock' => 22,
        'description' => 'Mouse nirkabel ergonomis hitam matte dengan sandaran ibu jari bertekstur, tombol samping navigasi, dan sakelar DPI aksen oranye.',
        'specifications' => "Sensor: Optik presisi 800 - 3200 DPI\nTombol: 6 tombol termasuk DPI switch & navigasi samping\nKonektivitas: Wireless 2.4GHz USB Receiver",
        'compatibility' => 'Windows, macOS, Linux, ChromeOS',
        'warranty' => 'Garansi Resmi 12 Bulan',
        'image' => 'assets/img/products/seed-mouse-ergo-black.jpg',
        'is_featured' => 1,
    ],
    [
        'name' => 'RT180 Mini Power Bank 10000mAh',
        'category' => 'Power Bank',
        'brand' => 'ROBOT',
        'price' => 179000,
        'stock' => 25,
        'description' => 'Power bank mini putih matte berukuran saku dengan kapasitas 10000mAh yang ringan dibawa bepergian dan aman masuk kabin pesawat.',
        'specifications' => "Kapasitas: 10000 mAh (37Wh flight-friendly)\nPort: Dual Output USB-A + Input USB-C / Micro\nFitur: Smart IC auto-detect arus pengisian",
        'compatibility' => 'Android, iPhone, TWS, Smartwatch',
        'warranty' => 'Garansi Resmi 12 Bulan',
        'image' => 'assets/img/products/seed-powerbank-robot.jpg',
        'is_featured' => 0,
    ],
    [
        'name' => 'Aero Compact Travel Wireless Mouse',
        'category' => 'Mouse',
        'brand' => 'Xiaomi',
        'price' => 149000,
        'stock' => 4,
        'description' => 'Mouse wireless hitam matte berprofil ringkas dengan aksen silver di bagian bawah, ringan, senyap, dan nyaman untuk mobilitas.',
        'specifications' => "Sensor: Optik 1000 - 1600 DPI dengan tombol DPI\nKonektivitas: Wireless 2.4GHz hemat daya\nBobot: 65 gram desain ambidextrous ringkas",
        'compatibility' => 'Windows, macOS, Linux, Android OTG',
        'warranty' => 'Garansi Resmi 12 Bulan',
        'image' => 'assets/img/products/seed-mouse-compact-black.jpg',
        'is_featured' => 0,
    ],
];

$checkProduct = $pdo->prepare('SELECT id FROM products WHERE name = ? LIMIT 1');
$insertProduct = $pdo->prepare(
    'INSERT INTO products (name, category_id, brand, price, stock, description, specifications, compatibility, warranty, image, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);

foreach ($products as $item) {
    $checkProduct->execute([$item['name']]);
    if (!$checkProduct->fetch()) {
        $insertProduct->execute([
            $item['name'],
            $categoryIds[$item['category']],
            $item['brand'],
            $item['price'],
            $item['stock'],
            $item['description'],
            $item['specifications'],
            $item['compatibility'],
            $item['warranty'],
            $item['image'],
            $item['is_featured'],
        ]);
    }
}

$galleryItems = [
    [
        'title' => 'Keyboard Mekanikal 65% Pastel',
        'image' => 'assets/img/products/seed-keyboard-pastel-knob.jpg',
        'caption' => 'Layout compact 65% bertema pastel dengan kenop volume putar untuk meja kerja estetik.',
    ],
    [
        'title' => 'Power Bank Tipis UGREEN',
        'image' => 'assets/img/products/seed-powerbank-ugreen.jpg',
        'caption' => 'Desain metallic space-gray yang ringkas dan bertenaga untuk perjalanan.',
    ],
    [
        'title' => 'Audio Nirkabel Galaxy Buds',
        'image' => 'assets/img/products/seed-earbuds-white.jpg',
        'caption' => 'Earbuds putih minimalis dengan suara jernih dan charging case saku.',
    ],
    [
        'title' => 'Mouse Ergonomis Grip Nyaman',
        'image' => 'assets/img/products/seed-mouse-ergo-black.jpg',
        'caption' => 'Kontur pas di tangan dengan tombol DPI cepat untuk kerja maupun kuliah.',
    ],
    [
        'title' => 'Casing Matte Anti Sidik Jari',
        'image' => 'assets/img/products/seed-case-matte-black.jpg',
        'caption' => 'Perlindungan tipis bertekstur matte elegan tanpa membuat ponsel tebal.',
    ],
];

$checkGallery = $pdo->prepare('SELECT id FROM gallery WHERE title = ? LIMIT 1');
$insertGallery = $pdo->prepare('INSERT INTO gallery (title, image, caption) VALUES (?, ?, ?)');

foreach ($galleryItems as $item) {
    $checkGallery->execute([$item['title']]);
    if (!$checkGallery->fetch()) {
        $insertGallery->execute([$item['title'], $item['image'], $item['caption']]);
    }
}

echo "Seed selesai (11 produk, 6 kategori, 5 gallery).\n";
echo "Admin : {$adminEmail}\n";
if ($demoUserName !== '' && $demoUserEmail !== '' && $demoUserPass !== '') {
    echo "User  : {$demoUserEmail}\n";
}
