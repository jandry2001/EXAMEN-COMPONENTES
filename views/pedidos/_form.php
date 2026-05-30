<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Clientes;

/** @var yii\web\View $this */
/** @var app\models\Pedidos $model */
/** @var yii\bootstrap5\ActiveForm $form */

// Set default date if it's a new record
if ($model->isNewRecord && !$model->fecha_pedido) {
    $model->fecha_pedido = date('Y-m-d H:i:s');
}
// Convert DB datetime format to HTML5 datetime-local format
$fechaValue = $model->fecha_pedido ? date('Y-m-d\TH:i', strtotime($model->fecha_pedido)) : '';
?>

<div class="pedidos-form card border-0 shadow-sm p-4 bg-white rounded-4" style="max-width: 600px; margin: 0 auto;">

    <div class="card-header bg-transparent border-0 ps-0 pb-3 mb-3 border-bottom border-light">
        <h5 class="font-outfit fw-bold text-dark mb-0">
            <i class="bi bi-cart-fill me-2 text-orange"></i> Datos del Pedido
        </h5>
    </div>

    <?php $form = ActiveForm::begin([
        'fieldConfig' => [
            'labelOptions' => ['class' => 'form-label font-outfit small uppercase fw-bold tracking-wider text-muted'],
            'errorOptions' => ['class' => 'invalid-feedback font-outfit small mt-1 d-block'],
        ]
    ]); ?>

    <div class="mb-4">
        <?= $form->field($model, 'clientes_id_cliente', [
            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-person-fill'></i></span>{input}</div>\n{hint}\n{error}",
        ])->dropDownList(
            ArrayHelper::map(Clientes::find()->asArray()->all(), 'id_cliente', 'nombre'),
            [
                'prompt' => 'Seleccione un cliente...',
                'class' => 'form-select border-start-0 ps-0',
                'style' => 'background-image: none;'
            ]
        ) ?>
    </div>

    <div class="mb-4">
        <?= $form->field($model, 'fecha_pedido', [
            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-calendar-event'></i></span>{input}</div>\n{hint}\n{error}",
        ])->textInput([
            'type' => 'datetime-local',
            'value' => $fechaValue,
            'class' => 'form-control border-start-0 ps-0'
        ]) ?>
    </div>

    <div class="mb-4">
        <?= $form->field($model, 'total', [
            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-currency-dollar'></i></span>{input}</div>\n{hint}\n{error}",
        ])->textInput([
            'class' => 'form-control border-start-0 ps-0',
            'placeholder' => '0.00',
            'type' => 'number',
            'step' => '0.01'
        ]) ?>
    </div>

    <div class="form-group mt-4 pt-3 border-top border-light">
        <?= Html::submitButton($model->isNewRecord ? '<i class="bi bi-cart-plus-fill me-2"></i> Crear Pedido' : '<i class="bi bi-save-fill me-2"></i> Guardar Cambios', [
            'class' => 'btn btn-form-submit w-100'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

