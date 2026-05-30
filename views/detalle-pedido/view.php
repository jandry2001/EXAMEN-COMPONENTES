<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\DetallePedido $model */

$this->title = $model->id_detalle;
$this->params['breadcrumbs'][] = ['label' => 'Detalle Pedidos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="detalle-pedido-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (!\Yii::$app->user->isGuest && \Yii::$app->user->identity->role === 'admin'): ?>
            <?= Html::a('Update', ['update', 'id_detalle' => $model->id_detalle], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Delete', ['delete', 'id_detalle' => $model->id_detalle], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Are you sure you want to delete this item?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id_detalle',
            'cantidad',
            'subtotal',
            'pedidos_id_pedido',
            'productos_id_producto',
        ],
    ]) ?>

</div>
