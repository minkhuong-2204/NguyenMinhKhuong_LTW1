<?php
require __DIR__ . "/includes/header.php";
require __DIR__ . "/functions/common.php";

// Mảng 1: Danh sách Laptop (10 sản phẩm)
$laptops = [
    [
        'id' => 'LT001',
        'proname' => 'Laptop Dell Inspiron 15 3520 i5',
        'quantity' => 12,
        'price' => 14500000
    ],
    [
        'id' => 'LT002',
        'proname' => 'Laptop Asus Vivobook 15 OLED A1505VA',
        'quantity' => 8,
        'price' => 16200000
    ],
    [
        'id' => 'LT003',
        'proname' => 'Laptop Lenovo IdeaPad Slim 3 15IAH8',
        'quantity' => 15,
        'price' => 12900000
    ],
    [
        'id' => 'LT004',
        'proname' => 'Laptop HP Pavilion 15-eg2081TU i5',
        'quantity' => 10,
        'price' => 15800000
    ],
    [
        'id' => 'LT005',
        'proname' => 'MacBook Air M2 13.6 inch 8GB/256GB',
        'quantity' => 6,
        'price' => 23500000
    ],
    [
        'id' => 'LT006',
        'proname' => 'Laptop Acer Aspire 5 A515-58P-56RP',
        'quantity' => 14,
        'price' => 13400000
    ],
    [
        'id' => 'LT007',
        'proname' => 'Laptop MSI Modern 14 C13M-608VN',
        'quantity' => 9,
        'price' => 12500000
    ],
    [
        'id' => 'LT008',
        'proname' => 'Laptop Dell Vostro 3530 i7-1355U',
        'quantity' => 5,
        'price' => 19800000
    ],
    [
        'id' => 'LT009',
        'proname' => 'Laptop Asus TUF Gaming F15 FX507ZC4',
        'quantity' => 7,
        'price' => 18900000
    ],
    [
        'id' => 'LT010',
        'proname' => 'Laptop Lenovo ThinkPad E14 Gen 5',
        'quantity' => 4,
        'price' => 20500000
    ]
];

// Mảng 2: Danh sách Phụ kiện máy tính (10 sản phẩm)
$accessories = [
    [
        'id' => 'PK001',
        'proname' => 'Chuột không dây Logitech MX Master 3S',
        'quantity' => 25,
        'price' => 1850000
    ],
    [
        'id' => 'PK002',
        'proname' => 'Bàn phím cơ Keychron K2 Pro RGB',
        'quantity' => 18,
        'price' => 1950000
    ],
    [
        'id' => 'PK003',
        'proname' => 'Tai nghe chụp tai Sony WH-CH520',
        'quantity' => 20,
        'price' => 990000
    ],
    [
        'id' => 'PK004',
        'proname' => 'Cáp chuyển đổi USB-C sang HDMI Ugreen',
        'quantity' => 40,
        'price' => 280000
    ],
    [
        'id' => 'PK005',
        'proname' => 'Đế tản nhiệt Laptop Cooler Master X-Slim',
        'quantity' => 30,
        'price' => 350000
    ],
    [
        'id' => 'PK006',
        'proname' => 'Ổ cứng SSD di động Samsung T7 1TB',
        'quantity' => 15,
        'price' => 2100000
    ],
    [
        'id' => 'PK007',
        'proname' => 'Webcam Logitech C922 Pro HD Stream',
        'quantity' => 12,
        'price' => 1750000
    ],
    [
        'id' => 'PK008',
        'proname' => 'Balo Laptop Targus 15.6 inch Classic',
        'quantity' => 35,
        'price' => 450000
    ],
    [
        'id' => 'PK009',
        'proname' => 'Lót chuột cỡ lớn DareU ESP108',
        'quantity' => 50,
        'price' => 120000
    ],
    [
        'id' => 'PK010',
        'proname' => 'Hub chia cổng USB-C 7 in 1 Anker',
        'quantity' => 22,
        'price' => 890000
    ]
];

?>

<main>
    <section class="container mt-5 mb-5">
        <?php showProductTable($laptops, "Danh sách Loại C1") ?>
    </section>

    <section class="container mt-5 mb-5">
        <?php showProductTable($accessories, "Danh sách Loại C2", "VNĐ", 2) ?>
    </section>
    
    <div class="container mt-5 mb-5">
        <h3>Lorem ipsum dolor sit amet.</h3>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sed quia delectus quo accusamus dolore facere repellat mollitia necessitatibus ipsa perferendis eveniet aut recusandae asperiores doloribus libero, ipsam sunt ipsum. Quae dignissimos tempore similique, debitis aperiam ut vitae iure deleniti? Sequi ipsa ipsam at quibusdam impedit error quaerat facilis provident odit iure nulla eveniet, praesentium voluptatum nemo. Animi, accusamus dignissimos assumenda ut pariatur natus debitis explicabo, cumque odit porro, facere autem cum? Explicabo, atque possimus, quibusdam nulla, vitae et neque molestiae in ipsum fuga sapiente quam! Rem, ut assumenda repudiandae iusto velit iste id soluta unde accusantium est labore, odit perspiciatis?</p>
    </div>
</main>

<?php require __DIR__ . "/includes/footer.php" ?>