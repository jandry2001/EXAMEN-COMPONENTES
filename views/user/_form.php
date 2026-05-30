<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="user-form card border-0 shadow-sm p-4 bg-white rounded-4" style="max-width: 800px; margin: 0 auto;">

    <div class="card-header bg-transparent border-0 ps-0 pb-3 mb-3 border-bottom border-light">
        <h5 class="font-outfit fw-bold text-dark mb-0">
            <i class="bi bi-person-gear me-2 text-orange"></i> Datos de la Cuenta
        </h5>
    </div>

    <?php $form = ActiveForm::begin([
        'fieldConfig' => [
            'labelOptions' => ['class' => 'form-label font-outfit small uppercase fw-bold tracking-wider text-muted'],
            'errorOptions' => ['class' => 'invalid-feedback font-outfit small mt-1'],
        ]
    ]); ?>

    <div class="row">
        <div class="col-md-6 mb-4">
            <?= $form->field($model, 'username', [
                'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-person'></i></span>{input}</div>\n{hint}\n{error}",
            ])->textInput([
                'class' => 'form-control border-start-0 ps-0',
                'placeholder' => 'Ej: jsmith',
                'disabled' => !$model->isNewRecord
            ]) ?>
        </div>
        
        <div class="col-md-6 mb-4">
            <?= $form->field($model, 'role', [
                'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-shield-check'></i></span>{input}</div>\n{hint}\n{error}",
            ])->dropDownList([
                'operador' => 'Operador (Ver y Crear)',
                'admin' => 'Administrador (Acceso Total)',
            ], [
                'class' => 'form-select border-start-0 ps-0',
                'style' => 'background-image: none;'
            ]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <?= $form->field($model, 'nombre', [
                'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-person-fill'></i></span>{input}</div>\n{hint}\n{error}",
            ])->textInput([
                'class' => 'form-control border-start-0 ps-0',
                'placeholder' => 'Nombre...'
            ]) ?>
        </div>
        
        <div class="col-md-6 mb-4">
            <?= $form->field($model, 'apellido', [
                'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-person-fill'></i></span>{input}</div>\n{hint}\n{error}",
            ])->textInput([
                'class' => 'form-control border-start-0 ps-0',
                'placeholder' => 'Apellido...'
            ]) ?>
        </div>
    </div>

    <?php if ($model->isNewRecord): ?>
        <div class="mb-4">
            <?= $form->field($model, 'password', [
                'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-lock-fill'></i></span>{input}</div>\n<div class='form-text text-muted font-outfit small mt-1'>{hint}</div>\n{error}",
            ])->passwordInput([
                'class' => 'form-control border-start-0 ps-0',
                'placeholder' => 'Establecer contraseña inicial (mín. 8 caracteres)...'
            ])->hint('Asegúrate de establecer una contraseña segura. El usuario podrá personalizarla después.') ?>
        </div>
    <?php endif; ?>

    <div class="form-group mt-4 pt-3 border-top border-light">
        <?= Html::submitButton($model->isNewRecord ? '<i class="bi bi-person-plus-fill me-2"></i> Crear Usuario' : '<i class="bi bi-save-fill me-2"></i> Guardar Cambios', [
            'class' => 'btn btn-form-submit w-100'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
