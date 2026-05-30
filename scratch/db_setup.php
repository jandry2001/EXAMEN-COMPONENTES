<?php
defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'dev');

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/../config/console.php';
$application = new yii\console\Application($config);

$db = Yii::$app->db;

echo "Checking and updating database schema...\n";

// Add 'foto_perfil' column to 'user' if not exists
$userSchema = $db->getTableSchema('user');
if ($userSchema === null) {
    echo "Creating user table since it does not exist...\n";
    $db->createCommand("CREATE TABLE `user` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(255) NOT NULL,
        `nombre` VARCHAR(150) DEFAULT NULL,
        `apellido` VARCHAR(150) DEFAULT NULL,
        `password_hash` VARCHAR(255) NOT NULL,
        `auth_key` VARCHAR(45) DEFAULT NULL,
        `access_token` VARCHAR(45) DEFAULT NULL,
        `role` VARCHAR(45) DEFAULT NULL,
        `foto_perfil` VARCHAR(255) DEFAULT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;")->execute();
} else {
    $userColumns = $userSchema->columnNames;
    if (!in_array('foto_perfil', $userColumns)) {
        echo "Adding column 'foto_perfil' to 'user' table...\n";
        $db->createCommand("ALTER TABLE `user` ADD COLUMN `foto_perfil` VARCHAR(255) DEFAULT NULL")->execute();
    } else {
        echo "Column 'foto_perfil' already exists in 'user' table.\n";
    }
}

// Add 'imagen' column to 'productos' if not exists
$productosSchema = $db->getTableSchema('productos');
if ($productosSchema !== null) {
    $productosColumns = $productosSchema->columnNames;
    if (!in_array('imagen', $productosColumns)) {
        echo "Adding column 'imagen' to 'productos' table...\n";
        $db->createCommand("ALTER TABLE `productos` ADD COLUMN `imagen` VARCHAR(255) DEFAULT NULL")->execute();
    } else {
        echo "Column 'imagen' already exists in 'productos' table.\n";
    }
} else {
    echo "Warning: 'productos' table not found!\n";
}

// Clear table user first or check if users exist
echo "Truncating user table for clean seed...\n";
$db->createCommand("TRUNCATE TABLE `user`")->execute();

// Seed users
echo "Inserting base users...\n";

$adminPasswordHash = Yii::$app->security->generatePasswordHash('admin12345');
$adminAuthKey = Yii::$app->security->generateRandomString();
$adminAccessToken = Yii::$app->security->generateRandomString();

$db->createCommand()->insert('user', [
    'username' => 'admin',
    'nombre' => 'Administrador',
    'apellido' => 'General',
    'password_hash' => $adminPasswordHash,
    'auth_key' => $adminAuthKey,
    'access_token' => $adminAccessToken,
    'role' => 'admin'
])->execute();

$operadorPasswordHash = Yii::$app->security->generatePasswordHash('operador12345');
$operadorAuthKey = Yii::$app->security->generateRandomString();
$operadorAccessToken = Yii::$app->security->generateRandomString();

$db->createCommand()->insert('user', [
    'username' => 'operador',
    'nombre' => 'Operador',
    'apellido' => 'Tienda',
    'password_hash' => $operadorPasswordHash,
    'auth_key' => $operadorAuthKey,
    'access_token' => $operadorAccessToken,
    'role' => 'operador'
])->execute();

echo "Database migrations and seeding completed successfully!\n";
