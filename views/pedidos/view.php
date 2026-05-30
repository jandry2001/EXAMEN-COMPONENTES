<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Pedidos $model */

$this->title = $model->id_pedido;
$this->params['breadcrumbs'][] = ['label' => 'Pedidos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="pedidos-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (!\Yii::$app->user->isGuest && \Yii::$app->user->identity->role === 'admin'): ?>
            <?= Html::a('Update', ['update', 'id_pedido' => $model->id_pedido], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Delete', ['delete', 'id_pedido' => $model->id_pedido], [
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
            'id_pedido',
            'fecha_pedido',
            'total',
            'clientes_id_cliente',
        ],
    ]) ?>

</div>
