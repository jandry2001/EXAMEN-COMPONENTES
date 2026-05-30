<?php

use app\models\Productos;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Catálogo de Productos';
$this->params['breadcrumbs'][] = $this->title;

$isAdmin = !\Yii::$app->user->isGuest && \Yii::$app->user->identity->role === 'admin';
?>
<div class="productos-index">

    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h1 class="font-outfit uppercase text-dark mb-1"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 d-none d-sm-block">Explora nuestro inventario y administra los artículos del almacén.</p>
        </div>
        <div>
            <?= Html::a('<i class="bi bi-plus-lg me-2"></i> Nuevo Producto', ['create'], ['class' => 'btn btn-primary shadow-sm']) ?>
        </div>
    </div>

    <!-- Search Form -->
    <div class="mb-3">
        <?= Html::beginForm(['productos/index'], 'get') ?>
        <div class="input-group shadow-sm rounded-3 overflow-hidden">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" name="search" class="form-control border-start-0 ps-0 font-outfit" placeholder="Buscar por nombre o categoría..." value="<?= Html::encode(Yii::$app->request->get('search')) ?>" style="box-shadow: none;">
            <button class="btn btn-primary" type="submit">Buscar</button>
            <?php if (Yii::$app->request->get('search')): ?>
                <?= Html::a('Limpiar', ['productos/index'], ['class' => 'btn btn-outline-secondary']) ?>
            <?php endif; ?>
        </div>
        <?= Html::endForm() ?>
    </div>

    <!-- Toggle View Mode -->
    <div class="d-flex align-items-center mb-4 bg-white p-2 rounded-3 border shadow-sm flex-wrap gap-2">
        <span class="font-outfit text-muted small uppercase fw-bold tracking-wider ms-1 d-none d-sm-inline">Vista:</span>
        <div class="btn-group" role="group">
            <button type="button" class="btn btn-outline-secondary btn-sm font-outfit uppercase fw-bold active" id="btn-grid-view">
                <i class="bi bi-grid-3x3-gap-fill me-1"></i><span class="d-none d-sm-inline"> Tarjetas</span>
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm font-outfit uppercase fw-bold" id="btn-table-view">
                <i class="bi bi-table me-1"></i><span class="d-none d-sm-inline"> Tabla</span>
            </button>
        </div>
    </div>

    <!-- Grid / Cards View Container -->
    <div id="view-cards-container">
        <div class="row g-3">
            <?php 
            $models = $dataProvider->getModels();
            if (empty($models)): 
            ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-inboxes text-muted fs-1 mb-3 d-block"></i>
                    <h5 class="text-muted">No se encontraron productos registrados.</h5>
                </div>
            <?php else: ?>
                <?php foreach ($models as $model): ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="product-card shadow-sm">
                            <div class="product-image-container">
                                <?php if ($model->categoria): ?>
                                    <span class="product-category-badge"><?= Html::encode($model->categoria) ?></span>
                                <?php endif; ?>
                                <span class="product-price-badge">$<?= number_format($model->precio, 2) ?></span>
                                
                                <?php if ($model->imagen): ?>
                                    <?= Html::img(['productos/view-image', 'id' => $model->id_producto], [
                                        'alt' => $model->nombre_producto,
                                        'loading' => 'lazy'
                                    ]) ?>
                                <?php else: ?>
                                    <div class="w-100 h-100 bg-secondary bg-opacity-10 d-flex flex-column align-items-center justify-content-center text-muted">
                                        <i class="bi bi-image fs-1 mb-1"></i>
                                        <span class="text-xs uppercase fw-bold font-outfit">Sin Foto</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="product-card-body">
                                <h5 class="product-card-title"><?= Html::encode($model->nombre_producto) ?></h5>
                                
                                <div class="product-stock-status">
                                    <?php if ($model->stock > 0): ?>
                                        <span class="text-success"><i class="bi bi-check-circle-fill me-1"></i> En Stock (<?= $model->stock ?> uds)</span>
                                    <?php else: ?>
                                        <span class="text-danger"><i class="bi bi-x-circle-fill me-1"></i> Agotado</span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="product-card-footer mt-auto d-flex align-items-center gap-2">
                                    <?= Html::a('<i class="bi bi-eye me-1"></i> Ver', ['view', 'id_producto' => $model->id_producto], [
                                        'class' => 'btn btn-outline-secondary btn-sm flex-grow-1 font-outfit d-flex align-items-center justify-content-center',
                                        'style' => 'height: 36px; border-radius: 8px;'
                                    ]) ?>
                                    
                                    <?php if ($isAdmin): ?>
                                        <?= Html::a('<i class="bi bi-pencil"></i>', ['update', 'id_producto' => $model->id_producto], [
                                            'class' => 'btn btn-outline-primary rounded-circle p-0 d-inline-flex align-items-center justify-content-center border-2',
                                            'style' => 'width: 36px; height: 36px; min-width: 36px; border-color: #0d6efd; color: #0d6efd;',
                                            'title' => 'Editar'
                                        ]) ?>
                                        <?= Html::a('<i class="bi bi-trash"></i>', ['delete', 'id_producto' => $model->id_producto], [
                                            'class' => 'btn btn-outline-danger rounded-circle p-0 d-inline-flex align-items-center justify-content-center border-2',
                                            'style' => 'width: 36px; height: 36px; min-width: 36px; border-color: #dc3545; color: #dc3545;',
                                            'title' => 'Eliminar',
                                            'data' => [
                                                'confirm' => '¿Estás seguro de que deseas eliminar este producto?',
                                                'method' => 'post',
                                            ],
                                        ]) ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Table / GridView View Container (Initially Hidden) -->
    <div id="view-table-container" style="display: none;">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover table-striped custom-table align-middle'],
            'columns' => [
                [
                    'attribute' => 'imagen',
                    'label' => 'Vista Previa',
                    'format' => 'raw',
                    'contentOptions' => ['style' => 'width: 80px; text-align: center;'],
                    'value' => function ($model) {
                        if ($model->imagen) {
                            return Html::img(['productos/view-image', 'id' => $model->id_producto], [
                                'alt' => $model->nombre_producto,
                                'class' => 'rounded border border-2 border-white shadow-sm',
                                'style' => 'width: 45px; height: 45px; object-fit: cover;'
                            ]);
                        }
                        return Html::tag('div', '<i class="bi bi-image"></i>', [
                            'class' => 'rounded bg-secondary bg-opacity-10 text-muted d-flex align-items-center justify-content-center border',
                            'style' => 'width: 45px; height: 45px; font-size: 1.2rem;'
                        ]);
                    }
                ],
                [
                    'attribute' => 'nombre_producto',
                    'contentOptions' => ['class' => 'fw-semibold text-dark'],
                ],
                'categoria',
                [
                    'attribute' => 'precio',
                    'value' => function ($model) {
                        return '$' . number_format($model->precio, 2);
                    }
                ],
                [
                    'attribute' => 'stock',
                    'format' => 'raw',
                    'value' => function ($model) {
                        if ($model->stock > 0) {
                            return Html::tag('span', 'En Stock (' . $model->stock . ')', ['class' => 'badge bg-success bg-opacity-10 text-success border border-success border-opacity-25']);
                        }
                        return Html::tag('span', 'Agotado', ['class' => 'badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25']);
                    }
                ],
                [
                    'class' => ActionColumn::className(),
                    'urlCreator' => function ($action, Productos $model, $key, $index, $column) {
                        return Url::toRoute([$action, 'id_producto' => $model->id_producto]);
                    },
                    'visibleButtons' => [
                        'update' => $isAdmin,
                        'delete' => $isAdmin,
                    ],
                    'contentOptions' => ['style' => 'width: 120px; text-align: right;'],
                    'buttons' => [
                        'view' => function ($url, $model) {
                            return Html::a('<i class="bi bi-eye"></i>', $url, ['class' => 'btn btn-outline-secondary btn-xs me-1', 'title' => 'Ver']);
                        },
                        'update' => function ($url, $model) {
                            return Html::a('<i class="bi bi-pencil"></i>', $url, ['class' => 'btn btn-outline-primary btn-xs me-1', 'title' => 'Editar']);
                        },
                        'delete' => function ($url, $model) {
                            return Html::a('<i class="bi bi-trash"></i>', $url, [
                                'class' => 'btn btn-outline-danger btn-xs', 
                                'title' => 'Eliminar',
                                'data' => [
                                    'confirm' => '¿Estás seguro de que deseas eliminar este producto?',
                                    'method' => 'post',
                                ]
                            ]);
                        },
                    ]
                ],
            ],
        ]); ?>
    </div>

</div>

<!-- Javascript View Toggle -->
<?php
$this->registerJs("
    $('#btn-grid-view').click(function() {
        $(this).addClass('active');
        $('#btn-table-view').removeClass('active');
        $('#view-cards-container').fadeIn(200);
        $('#view-table-container').hide();
    });
    
    $('#btn-table-view').click(function() {
        $(this).addClass('active');
        $('#btn-grid-view').removeClass('active');
        $('#view-table-container').fadeIn(200);
        $('#view-cards-container').hide();
    });
");
?>
