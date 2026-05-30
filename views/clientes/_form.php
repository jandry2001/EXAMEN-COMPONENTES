<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Clientes $model */
/** @var yii\bootstrap5\ActiveForm $form */
?>

<div class="clientes-form card border-0 shadow-sm p-4 bg-white rounded-4" style="max-width: 600px; margin: 0 auto;">

    <div class="card-header bg-transparent border-0 ps-0 pb-3 mb-3 border-bottom border-light">
        <h5 class="font-outfit fw-bold text-dark mb-0">
            <i class="bi bi-person-badge-fill me-2 text-orange"></i> Datos del Cliente
        </h5>
    </div>

    <?php $form = ActiveForm::begin([
        'fieldConfig' => [
            'labelOptions' => ['class' => 'form-label font-outfit small uppercase fw-bold tracking-wider text-muted'],
            'errorOptions' => ['class' => 'invalid-feedback font-outfit small mt-1 d-block'],
        ]
    ]); ?>

    <div class="mb-4">
        <?= $form->field($model, 'nombre', [
            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-person-fill'></i></span>{input}</div>\n{hint}\n{error}",
        ])->textInput([
            'class' => 'form-control border-start-0 ps-0',
            'placeholder' => 'Nombre completo del cliente...'
        ]) ?>
    </div>

    <div class="mb-4">
        <?= $form->field($model, 'correo', [
            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-envelope-fill'></i></span>{input}</div>\n{hint}\n{error}",
        ])->textInput([
            'class' => 'form-control border-start-0 ps-0',
            'placeholder' => 'correo@ejemplo.com'
        ]) ?>
    </div>

    <div class="mb-4">
        <?= $form->field($model, 'telefono', [
            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-telephone-fill'></i></span>{input}</div>\n{hint}\n{error}",
        ])->textInput([
            'class' => 'form-control border-start-0 ps-0',
            'placeholder' => 'Ej: 0991234567'
        ]) ?>
    </div>

    <div class="form-group mt-4 pt-3 border-top border-light">
        <?= Html::submitButton($model->isNewRecord ? '<i class="bi bi-person-plus-fill me-2"></i> Crear Cliente' : '<i class="bi bi-save-fill me-2"></i> Guardar Cambios', [
            'class' => 'btn btn-form-submit w-100'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

