<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\DetallePedido $model */

$this->title = 'Create Detalle Pedido';
$this->params['breadcrumbs'][] = ['label' => 'Detalle Pedidos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="detalle-pedido-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
