<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;
use app\models\Pedidos;
use app\models\Productos;

/** @var yii\web\View $this */
/** @var app\models\DetallePedido $model */
/** @var yii\bootstrap5\ActiveForm $form */

// Fetch lists
$pedidosList = ArrayHelper::map(
    Pedidos::find()->joinWith('clientesIdCliente')->all(),
    'id_pedido',
    function($pedido) {
        $nombreCliente = $pedido->clientesIdCliente ? $pedido->clientesIdCliente->nombre : 'Sin Cliente';
        return 'Pedido #' . $pedido->id_pedido . ' - ' . $nombreCliente;
    }
);

$productosList = ArrayHelper::map(
    Productos::find()->all(),
    'id_producto',
    function($producto) {
        return $producto->nombre_producto . ' ($' . number_format($producto->precio, 2) . ') - Stock: ' . $producto->stock;
    }
);

// Map products prices for automatic calculation in JS
$productPricesJson = Json::encode(ArrayHelper::map(Productos::find()->all(), 'id_producto', 'precio'));
?>

<div class="detalle-pedido-form card border-0 shadow-sm p-4 bg-white rounded-4" style="max-width: 600px; margin: 0 auto;">

    <div class="card-header bg-transparent border-0 ps-0 pb-3 mb-3 border-bottom border-light">
        <h5 class="font-outfit fw-bold text-dark mb-0">
            <i class="bi bi-box-seam-fill me-2 text-orange"></i> Detalle del Pedido
        </h5>
    </div>

    <?php $form = ActiveForm::begin([
        'fieldConfig' => [
            'labelOptions' => ['class' => 'form-label font-outfit small uppercase fw-bold tracking-wider text-muted'],
            'errorOptions' => ['class' => 'invalid-feedback font-outfit small mt-1 d-block'],
        ]
    ]); ?>

    <div class="mb-4">
        <?= $form->field($model, 'pedidos_id_pedido', [
            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-receipt'></i></span>{input}</div>\n{hint}\n{error}",
        ])->dropDownList(
            $pedidosList,
            [
                'prompt' => 'Seleccione el pedido...',
                'class' => 'form-select border-start-0 ps-0',
                'style' => 'background-image: none;'
            ]
        ) ?>
    </div>

    <div class="mb-4">
        <?= $form->field($model, 'productos_id_producto', [
            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-tag-fill'></i></span>{input}</div>\n{hint}\n{error}",
        ])->dropDownList(
            $productosList,
            [
                'prompt' => 'Seleccione el producto...',
                'class' => 'form-select border-start-0 ps-0',
                'style' => 'background-image: none;'
            ]
        ) ?>
    </div>

    <div class="mb-4">
        <?= $form->field($model, 'cantidad', [
            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-hash'></i></span>{input}</div>\n{hint}\n{error}",
        ])->textInput([
            'class' => 'form-control border-start-0 ps-0',
            'type' => 'number',
            'min' => '1',
            'placeholder' => '1'
        ]) ?>
    </div>

    <div class="mb-4">
        <?= $form->field($model, 'subtotal', [
            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-currency-dollar'></i></span>{input}</div>\n{hint}\n{error}",
        ])->textInput([
            'class' => 'form-control border-start-0 ps-0',
            'type' => 'number',
            'step' => '0.01',
            'placeholder' => '0.00',
            'readonly' => true,
            'style' => 'background-color: #f8f9fa;'
        ])->hint('El subtotal se calcula automáticamente en función del producto seleccionado y la cantidad.') ?>
    </div>

    <div class="form-group mt-4 pt-3 border-top border-light">
        <?= Html::submitButton($model->isNewRecord ? '<i class="bi bi-plus-circle-fill me-2"></i> Crear Detalle' : '<i class="bi bi-save-fill me-2"></i> Guardar Cambios', [
            'class' => 'btn btn-form-submit w-100'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php
// Script to calculate subtotal dynamically
$this->registerJs("
    (function() {
        var productPrices = " . $productPricesJson . ";
        
        function calculateSubtotal() {
            var prodId = $('#detallepedido-productos_id_producto').val();
            var qty = parseFloat($('#detallepedido-cantidad').val()) || 0;
            if (prodId && productPrices[prodId] !== undefined) {
                var price = parseFloat(productPrices[prodId]);
                var subtotal = price * qty;
                $('#detallepedido-subtotal').val(subtotal.toFixed(2));
            } else {
                $('#detallepedido-subtotal').val('0.00');
            }
        }
        
        $('#detallepedido-productos_id_producto, #detallepedido-cantidad').on('change keyup input', function() {
            calculateSubtotal();
        });
    })();
");
?>

