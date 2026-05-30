<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\DetallePedido $model */

$this->title = 'Update Detalle Pedido: ' . $model->id_detalle;
$this->params['breadcrumbs'][] = ['label' => 'Detalle Pedidos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_detalle, 'url' => ['view', 'id_detalle' => $model->id_detalle]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="detalle-pedido-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
