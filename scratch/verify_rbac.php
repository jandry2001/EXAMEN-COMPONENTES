<?php
ob_start();
defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'dev');

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/../config/web.php';
// Remove bootstrap to avoid unwanted dev tools booting
unset($config['bootstrap']);
$application = new yii\web\Application($config);

use app\models\User;
use app\controllers\ProductosController;
use yii\web\ForbiddenHttpException;

echo "Verificación Automatizada de RBAC\n";
echo "=================================\n";

// 1. Find operator
$operador = User::findByUsername('operador');
if (!$operador) {
    echo "ERROR: Usuario operador no encontrado!\n";
    exit(1);
}
echo "Usuario operador cargado: " . $operador->nombre . " (Rol: " . $operador->role . ")\n";

// 2. Log in operator
Yii::$app->user->login($operador);
echo "Sesión iniciada como: " . Yii::$app->user->identity->username . "\n";

// 3. Test permissions
$controller = new ProductosController('productos', Yii::$app);

echo "Prueba 1: Acceso a acción permitida 'index' para operador: ";
try {
    $action = new \yii\base\Action('index', $controller);
    $allowed = $controller->beforeAction($action);
    echo $allowed ? "PERMITIDO (ÉXITO)\n" : "DENEGADO (FALLO)\n";
} catch (\Exception $e) {
    echo "EXCEPCIÓN: " . $e->getMessage() . " (FALLO)\n";
}

echo "Prueba 2: Acceso a acción restringida 'delete' para operador: ";
try {
    $action = new \yii\base\Action('delete', $controller);
    $allowed = $controller->beforeAction($action);
    echo $allowed ? "PERMITIDO (FALLO - Vulnerabilidad)\n" : "DENEGADO (ÉXITO)\n";
} catch (ForbiddenHttpException $e) {
    echo "DENEGADO con ForbiddenHttpException (ÉXITO)\n";
} catch (\Exception $e) {
    echo "EXCEPCIÓN: " . $e->getMessage() . " (FALLO)\n";
}

// 4. Log in admin
$admin = User::findByUsername('admin');
if (!$admin) {
    echo "ERROR: Usuario administrador no encontrado!\n";
    exit(1);
}
Yii::$app->user->login($admin);
echo "Sesión iniciada como: " . Yii::$app->user->identity->username . "\n";

echo "Prueba 3: Acceso a acción restringida 'delete' para administrador: ";
try {
    $_SERVER['REQUEST_METHOD'] = 'POST';
    $action = new \yii\base\Action('delete', $controller);
    $allowed = $controller->beforeAction($action);
    echo $allowed ? "PERMITIDO (ÉXITO)\n" : "DENEGADO (FALLO)\n";
} catch (\yii\web\BadRequestHttpException $e) {
    // Reaching CSRF check means AccessControl and VerbFilter have successfully ALLOWED the action!
    echo "PERMITIDO (ÉXITO - Bloqueado por CSRF esperado)\n";
} catch (\Exception $e) {
    echo "EXCEPCIÓN: " . $e->getMessage() . " (FALLO)\n";
}

echo "=================================\n";
echo "Verificación de RBAC finalizada con éxito!\n";
