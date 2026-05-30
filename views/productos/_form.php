<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Productos $model */
/** @var yii\bootstrap5\ActiveForm $form */
?>

<div class="productos-form card border-0 shadow-sm p-4 bg-white rounded-4" style="max-width: 600px; margin: 0 auto;">

    <div class="card-header bg-transparent border-0 ps-0 pb-3 mb-3 border-bottom border-light">
        <h5 class="font-outfit fw-bold text-dark mb-0">
            <i class="bi bi-tag-fill me-2 text-orange"></i> Datos del Producto
        </h5>
    </div>

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
        'fieldConfig' => [
            'labelOptions' => ['class' => 'form-label font-outfit small uppercase fw-bold tracking-wider text-muted'],
            'errorOptions' => ['class' => 'invalid-feedback font-outfit small mt-1 d-block'],
        ]
    ]); ?>

    <div class="mb-4">
        <?= $form->field($model, 'nombre_producto', [
            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-tag-fill'></i></span>{input}</div>\n{hint}\n{error}",
        ])->textInput([
            'class' => 'form-control border-start-0 ps-0',
            'placeholder' => 'Nombre del producto...'
        ]) ?>
    </div>

    <div class="mb-4">
        <?= $form->field($model, 'categoria', [
            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-grid-fill'></i></span>{input}</div>\n{hint}\n{error}",
        ])->textInput([
            'class' => 'form-control border-start-0 ps-0',
            'placeholder' => 'Ej: Calzado, Ropa, Balones...'
        ]) ?>
    </div>

    <div class="mb-4">
        <?= $form->field($model, 'precio', [
            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-currency-dollar'></i></span>{input}</div>\n{hint}\n{error}",
        ])->textInput([
            'class' => 'form-control border-start-0 ps-0',
            'placeholder' => '0.00',
            'type' => 'number',
            'step' => '0.01'
        ]) ?>
    </div>

    <div class="mb-4">
        <?= $form->field($model, 'stock', [
            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-hash'></i></span>{input}</div>\n{hint}\n{error}",
        ])->textInput([
            'class' => 'form-control border-start-0 ps-0',
            'type' => 'number',
            'placeholder' => '0'
        ]) ?>
    </div>

    <div class="mb-4">
        <?= $form->field($model, 'imageFile', [
            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-image-fill'></i></span>{input}</div>\n{hint}\n{error}",
        ])->fileInput([
            'class' => 'form-control border-start-0 ps-0'
        ]) ?>
    </div>

    <?php if ($model->imagen): ?>
        <div class="mb-4 text-center">
            <label class="form-label d-block text-start font-outfit small uppercase fw-bold tracking-wider text-muted">Imagen Actual</label>
            <?= Html::img(['productos/view-image', 'id' => $model->id_producto], [
                'class' => 'img-thumbnail rounded-3 shadow-sm border-2 border-white',
                'style' => 'max-width: 150px; max-height: 150px; object-fit: cover;'
            ]) ?>
        </div>
    <?php endif; ?>

    <div class="form-group mt-4 pt-3 border-top border-light">
        <?= Html::submitButton($model->isNewRecord ? '<i class="bi bi-plus-lg me-2"></i> Crear Producto' : '<i class="bi bi-save-fill me-2"></i> Guardar Cambios', [
            'class' => 'btn btn-form-submit w-100'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

