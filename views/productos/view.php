<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Productos $model */

$this->title = $model->nombre_producto;
$this->params['breadcrumbs'][] = ['label' => 'Productos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

$isAdmin = !\Yii::$app->user->isGuest && \Yii::$app->user->identity->role === 'admin';
?>
<div class="productos-view">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="font-outfit uppercase text-dark mb-1"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0">Detalles específicos e información del almacén para este producto.</p>
        </div>
        <div>
            <?= Html::a('<i class="bi bi-chevron-left"></i> Volver al Catálogo', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
    </div>

    <div class="row">
        <!-- Left Side: Product Image Display Card -->
        <div class="col-12 col-md-5 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden p-3 bg-white rounded-4">
                <div class="product-image-display bg-light rounded-3 d-flex align-items-center justify-content-center overflow-hidden border" style="aspect-ratio: 1;">
                    <?php if ($model->imagen): ?>
                        <?= Html::img(['productos/view-image', 'id' => $model->id_producto], [
                            'class' => 'img-fluid w-100 h-100',
                            'style' => 'object-fit: cover;',
                            'alt' => $model->nombre_producto
                        ]) ?>
                    <?php else: ?>
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-image fs-1 d-block mb-2"></i>
                            <span class="text-uppercase font-outfit fw-bold text-xs tracking-wider">Sin Imagen Disponible</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right Side: Details and Table Parameters -->
        <div class="col-12 col-md-7 mb-4">
            <div class="card border-0 shadow-sm p-4 bg-white rounded-4 h-100 d-flex flex-column">
                <div class="mb-4">
                    <span class="badge bg-orange text-uppercase tracking-wider font-outfit px-3 py-2 mb-2" style="font-size: 0.7rem;">
                        <?= Html::encode($model->categoria ?: 'General') ?>
                    </span>
                    <h2 class="font-outfit text-dark uppercase mb-2"><?= Html::encode($model->nombre_producto) ?></h2>
                    <h3 class="text-orange font-outfit fw-extrabold mb-3" style="font-size: 1.8rem;">
                        $<?= number_format($model->precio, 2) ?>
                    </h3>
                    
                    <div class="d-flex align-items-center gap-3">
                        <?php if ($model->stock > 0): ?>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2">
                                <i class="bi bi-check-circle-fill me-1"></i> EN STOCK
                            </span>
                        <?php else: ?>
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 py-2">
                                <i class="bi bi-x-circle-fill me-1"></i> AGOTADO
                            </span>
                        <?php endif; ?>
                        
                        <span class="text-muted small">
                            <i class="bi bi-boxes"></i> <?= $model->stock ?> unidades disponibles
                        </span>
                    </div>
                </div>

                <div class="border-top pt-4 flex-grow-1">
                    <h6 class="font-outfit text-muted uppercase tracking-wider mb-3">Especificaciones de Base de Datos</h6>
                    <?= DetailView::widget([
                        'model' => $model,
                        'options' => ['class' => 'table table-hover table-striped detail-view-table border-0 w-100'],
                        'attributes' => [
                            [
                                'attribute' => 'id_producto',
                                'label' => 'ID de Producto',
                                'contentOptions' => ['class' => 'font-monospace']
                            ],
                            'nombre_producto',
                            'categoria',
                            [
                                'attribute' => 'precio',
                                'value' => '$' . number_format($model->precio, 2)
                            ],
                            'stock',
                            [
                                'attribute' => 'imagen',
                                'value' => $model->imagen ?: 'Ninguna vinculada',
                                'contentOptions' => ['class' => 'text-muted small font-monospace']
                            ]
                        ],
                    ]) ?>
                </div>

                <!-- Admin Action Controls -->
                <?php if ($isAdmin): ?>
                    <div class="border-top pt-4 mt-4 d-flex gap-3">
                        <?= Html::a('<i class="bi bi-pencil-fill me-2"></i> Editar Producto', ['update', 'id_producto' => $model->id_producto], ['class' => 'btn btn-primary flex-grow-1']) ?>
                        <?= Html::a('<i class="bi bi-trash-fill me-2"></i> Eliminar', ['delete', 'id_producto' => $model->id_producto], [
                            'class' => 'btn btn-danger flex-grow-0',
                            'style' => 'background-color: #ef4444; border-color: #ef4444;',
                            'data' => [
                                'confirm' => '¿Estás seguro de que deseas eliminar permanentemente este producto del almacén?',
                                'method' => 'post',
                            ],
                        ]) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>
