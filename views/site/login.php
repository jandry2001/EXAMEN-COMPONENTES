<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Iniciar Sesión';
?>
<div class="site-login">

    <p class="text-muted small text-center mb-4">Ingresa tus credenciales para acceder al panel de administración.</p>

    <?php $form = ActiveForm::begin([
        'id' => 'login-form',
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'form-label'],
            'inputOptions' => ['class' => 'form-control'],
            'errorOptions' => ['class' => 'invalid-feedback d-block'],
        ],
    ]); ?>

    <?= $form->field($model, 'username')->textInput([
        'autofocus' => true, 
        'placeholder' => 'Tu usuario (ej: admin)',
        'class' => 'form-control'
    ]) ?>

    <?= $form->field($model, 'password')->passwordInput([
        'placeholder' => 'Tu contraseña',
        'class' => 'form-control'
    ]) ?>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <?= $form->field($model, 'rememberMe')->checkbox([
            'class' => 'form-check-input me-2',
            'template' => "<div class=\"form-check d-flex align-items-center\">{input} {label}</div>",
            'labelOptions' => ['class' => 'form-check-label small text-muted mb-0'],
        ]) ?>
    </div>

    <div class="form-group mb-4">
        <?= Html::submitButton('Ingresar a la Tienda', [
            'class' => 'btn btn-form-submit w-100', 
            'name' => 'login-button'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

    <!-- Credentials guidelines -->
    <div class="bg-light p-3 rounded-3 border">
        <h6 class="font-outfit uppercase text-dark small mb-2"><i class="bi bi-info-circle text-orange"></i> Credenciales de Prueba</h6>
        <ul class="list-unstyled mb-0 small text-muted">
            <li class="mb-1"><strong>Administrador (Acceso total):</strong></li>
            <li class="ps-3 mb-2 font-monospace">Usuario: admin / Clave: admin12345</li>
            <li class="mb-1"><strong>Operador (Sólo ver y crear):</strong></li>
            <li class="ps-3 font-monospace">Usuario: operador / Clave: operador12345</li>
        </ul>
    </div>

</div>
