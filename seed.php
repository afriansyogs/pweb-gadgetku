<?php
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit('Jalankan seed melalui terminal: php seed.php');
}

require_once __DIR__ . '/db.php';

$users = [
    [
        'name' => 'Admin GadgetKu',
        'email' => 'admin@gadgetku.test',
        'password' => password_hash('admin123', PASSWORD_BCRYPT),
        'role' => 'admin',
    ],
    [
        'name' => 'Pengunjung Demo',
        'email' => 'user@gadgetku.test',
        'password' => password_hash('user123', PASSWORD_BCRYPT),
        'role' => 'user',
    ],
];

$userStmt = $pdo->prepare('INSERT IGNORE INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
foreach ($users as $item) {
    $userStmt->execute([$item['name'], $item['email'], $item['password'], $item['role']]);
}

$categories = ['Casing', 'Charger', 'Earphone', 'Mouse', 'Keyboard'];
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
        'stock' => 24,
        'description' => 'Casing pelindung matte anti sidik jari dengan cincin magnet bawaan untuk pengisian daya nirkabel yang stabil.',
        'specifications' => "Material: TPU fleksibel + Polikarbonat matte\nKetebalan: 1.8 mm\nFitur: Pelindung kamera dan sudut Air Cushion",
        'compatibility' => 'iPhone 15, iPhone 15 Pro, iPhone 16 Series',
        'warranty' => 'Garansi Toko 6 Bulan',
        'image' => 'assets/img/products/casing-matte.jpg',
        'is_featured' => 1,
    ],
    [
        'name' => 'Nexode 65W GaN Fast Charger',
        'category' => 'Charger',
        'brand' => 'UGREEN',
        'price' => 379000,
        'stock' => 18,
        'description' => 'Adaptor fast charging GaN II ringkas yang mampu mengisi laptop dan smartphone secara bersamaan.',
        'specifications' => "Output Maksimal: 65W PD 3.0 / PPS\nPort: 2x USB-C + 1x USB-A\nProteksi: Kontrol suhu dan tegangan otomatis",
        'compatibility' => 'Laptop USB-C, MacBook Air, iPhone, Android',
        'warranty' => 'Garansi Resmi 12 Bulan',
        'image' => 'assets/img/products/charger-gan-65w.jpg',
        'is_featured' => 1,
    ],
    [
        'name' => 'Liberty NC Wireless Earbuds ANC',
        'category' => 'Earphone',
        'brand' => 'Soundcore',
        'price' => 649000,
        'stock' => 12,
        'description' => 'TWS dengan peredam bising aktif adaptif, mikrofon jernih untuk rapat daring, dan baterai hingga 40 jam.',
        'specifications' => "Driver: 11 mm dynamic driver\nKonektivitas: Bluetooth 5.3 Multipoint\nBaterai: 8 jam + 32 jam case, IPX4",
        'compatibility' => 'Android, iOS, Windows, macOS',
        'warranty' => 'Garansi Resmi 18 Bulan',
        'image' => 'assets/img/products/earphone-tws.jpg',
        'is_featured' => 1,
    ],
    [
        'name' => 'Lift Pro Silent Wireless Mouse',
        'category' => 'Mouse',
        'brand' => 'Logitech',
        'price' => 429000,
        'stock' => 20,
        'description' => 'Mouse nirkabel ergonomis dengan klik senyap dan sensor presisi untuk aktivitas kerja maupun kuliah.',
        'specifications' => "Sensor: Optik 400 - 4000 DPI\nKonektivitas: Bluetooth LE + USB Receiver\nTombol: 6 tombol navigasi",
        'compatibility' => 'Windows, macOS, Linux, iPadOS',
        'warranty' => 'Garansi Resmi 12 Bulan',
        'image' => 'assets/img/products/mouse-wireless.jpg',
        'is_featured' => 1,
    ],
    [
        'name' => 'K2 Compact Mechanical Keyboard 75%',
        'category' => 'Keyboard',
        'brand' => 'Keychron',
        'price' => 1199000,
        'stock' => 8,
        'description' => 'Keyboard mekanikal compact 75% dengan keycaps PBT dan koneksi Bluetooth multi-perangkat.',
        'specifications' => "Layout: 84 tombol (75%) hot-swappable\nSwitch: Tactile Brown\nKonektivitas: Bluetooth 5.1 + Kabel USB-C",
        'compatibility' => 'macOS, Windows, Linux, Android',
        'warranty' => 'Garansi Resmi 12 Bulan',
        'image' => 'assets/img/products/keyboard-mechanical.jpg',
        'is_featured' => 1,
    ],
    [
        'name' => 'Pebble Compact Travel Mouse',
        'category' => 'Mouse',
        'brand' => 'Logitech',
        'price' => 239000,
        'stock' => 4,
        'description' => 'Mouse tipis, ringan, dan hening yang praktis dibawa bersama laptop untuk mobilitas harian.',
        'specifications' => "Sensor: 1000 DPI optik\nKonektivitas: Bluetooth & USB Receiver\nBaterai: 1x AA hingga 18 bulan",
        'compatibility' => 'Windows, macOS, ChromeOS, Android',
        'warranty' => 'Garansi Resmi 12 Bulan',
        'image' => 'assets/img/products/mouse-compact.jpg',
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
        'title' => 'Setup Meja Kerja Minimalis',
        'image' => 'assets/img/products/keyboard-mechanical.jpg',
        'caption' => 'Keyboard mekanikal compact 75% yang rapi untuk produktivitas harian.',
    ],
    [
        'title' => 'Fast Charging GaN 65W',
        'image' => 'assets/img/products/charger-gan-65w.jpg',
        'caption' => 'Satu adaptor ringkas untuk mengisi daya laptop dan smartphone sekaligus.',
    ],
    [
        'title' => 'Audio Jernih dengan ANC',
        'image' => 'assets/img/products/earphone-tws.jpg',
        'caption' => 'Earbuds nirkabel dengan peredam bising aktif untuk fokus kerja.',
    ],
    [
        'title' => 'Mouse Ergonomis Silent Click',
        'image' => 'assets/img/products/mouse-wireless.jpg',
        'caption' => 'Desain nyaman digenggam dengan klik senyap untuk ruang belajar.',
    ],
    [
        'title' => 'Proteksi Casing MagSafe',
        'image' => 'assets/img/products/casing-matte.jpg',
        'caption' => 'Perlindungan harian dengan sentuhan matte elegan dan magnet presisi.',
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

echo "Seed selesai.\n";
echo "Admin : admin@gadgetku.test / admin123\n";
echo "User  : user@gadgetku.test / user123\n";
