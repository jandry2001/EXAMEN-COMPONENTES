<?php
defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'dev');

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/../config/console.php';
$application = new yii\console\Application($config);

$db = Yii::$app->db;

echo "Seeding products...\n";

// Clear products table
$db->createCommand("SET FOREIGN_KEY_CHECKS = 0;")->execute();
$db->createCommand("TRUNCATE TABLE `productos`")->execute();
$db->createCommand("SET FOREIGN_KEY_CHECKS = 1;")->execute();

$products = [
    [
        'nombre_producto' => 'Zapatillas Jordan',
        'categoria' => 'Calzado',
        'precio' => 120.00,
        'stock' => 15,
        'imagen' => 'jordan_shoes.png'
    ],
    [
        'nombre_producto' => 'Air Impact Pro',
        'categoria' => 'Calzado',
        'precio' => 145.00,
        'stock' => 20,
        'imagen' => 'air_impact_pro.png'
    ],
    [
        'nombre_producto' => 'Elite Guard Low',
        'categoria' => 'Calzado',
        'precio' => 110.00,
        'stock' => 8,
        'imagen' => 'elite_guard_low.png'
    ],
    [
        'nombre_producto' => 'Courtside Shorts',
        'categoria' => 'Ropa',
        'precio' => 45.00,
        'stock' => 35,
        'imagen' => 'courtside_shorts.png'
    ],
    [
        'nombre_producto' => 'Elite Game Ball',
        'categoria' => 'Equipamiento',
        'precio' => 60.00,
        'stock' => 50,
        'imagen' => 'elite_game_ball.png'
    ],
];

foreach ($products as $p) {
    echo "Inserting " . $p['nombre_producto'] . "...\n";
    $db->createCommand()->insert('productos', $p)->execute();
}

echo "Products seeded successfully!\n";
