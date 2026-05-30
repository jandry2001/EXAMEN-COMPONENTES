<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */

$this->title = 'Inicio | Panel de Control';

// Retrieve counts for metrics
$totalProductos = \app\models\Productos::find()->count();
$totalClientes = \app\models\Clientes::find()->count();
$totalPedidos = \app\models\Pedidos::find()->count();
$totalDetalles = \app\models\DetallePedido::find()->count();

// Retrieve recent products
$recentProducts = \app\models\Productos::find()->limit(4)->all();
?>
<div class="site-index">

    <!-- Hero banner -->
    <div class="p-3 p-md-5 mb-4 bg-dark text-white rounded-4 shadow-sm position-relative overflow-hidden" style="background: linear-gradient(135deg, #111111 0%, #1e293b 100%) !important;">
        <div class="position-absolute end-0 bottom-0 opacity-10 d-none d-lg-block" style="transform: translate(10%, 20%);">
            <i class="bi bi-dribbble" style="font-size: 20rem;"></i>
        </div>

        <div class="position-relative" style="z-index: 1;">
            <span class="badge bg-orange text-uppercase tracking-wider font-outfit px-2 px-sm-3 py-1 py-sm-2 mb-3 d-inline-block" style="font-size: 0.65rem;">
                Courtside Elite Basketball Store
            </span>
            <h1 class="font-outfit fw-extrabold uppercase mb-2" style="font-size: clamp(1.25rem, 4vw, 2.5rem);">
                ¡Bienvenido, <?= Html::encode(\Yii::$app->user->isGuest ? 'Invitado' : \Yii::$app->user->identity->nombre) ?>!
            </h1>
            <p class="text-white-50 font-outfit mb-4" style="max-width: 600px; font-size: clamp(0.82rem, 2vw, 1.05rem);">
                Administra inventarios, controla clientes y supervisa pedidos en tiempo real con nuestra interfaz deportiva premium.
            </p>

            <div class="d-flex flex-column flex-sm-row gap-2 gap-sm-3">
                <?= Html::a('<i class="bi bi-tag-fill me-2"></i> Ver Catálogo', ['/productos/index'], ['class' => 'btn btn-primary px-3 py-2']) ?>
                <?= Html::a('<i class="bi bi-person-fill me-2"></i> Administrar Clientes', ['/clientes/index'], ['class' => 'btn btn-outline-light px-3 py-2 font-outfit uppercase fw-bold border-2']) ?>
            </div>
        </div>
    </div>

    <!-- Quick statistics -->
    <div class="row g-3 mb-4 mb-md-5">
        <?php
        $stats = [
            ['icon' => 'bi-tag-fill', 'label' => 'Productos', 'value' => $totalProductos, 'bg' => 'rgba(255,90,0,0.1)', 'color' => '#ff5a00'],
            ['icon' => 'bi-people-fill', 'label' => 'Clientes', 'value' => $totalClientes, 'bg' => 'rgba(59,130,246,0.1)', 'color' => '#3b82f6'],
            ['icon' => 'bi-receipt-cutoff', 'label' => 'Pedidos', 'value' => $totalPedidos, 'bg' => 'rgba(34,197,94,0.1)', 'color' => '#22c55e'],
            ['icon' => 'bi-list-task', 'label' => 'Detalles', 'value' => $totalDetalles, 'bg' => 'rgba(234,179,8,0.1)', 'color' => '#eab308'],
        ];
        foreach ($stats as $s): ?>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3 p-md-4 bg-white rounded-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 44px; height: 44px; min-width: 44px; background: <?= $s['bg'] ?>; color: <?= $s['color'] ?>;">
                        <i class="bi <?= $s['icon'] ?> fs-4"></i>
                    </div>
                    <div class="min-width-0">
                        <h6 class="text-muted font-outfit uppercase tracking-wider mb-0" style="font-size: 0.65rem;"><?= $s['label'] ?></h6>
                        <h3 class="font-outfit text-dark mb-0 fw-extrabold" style="font-size: clamp(1.3rem, 3vw, 1.8rem);"><?= $s['value'] ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Recent Catalog -->
    <div class="mb-4">
        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom flex-wrap gap-2">
            <h4 class="font-outfit uppercase text-dark mb-0"><i class="bi bi-lightning-fill text-orange"></i> Catálogo Reciente</h4>
            <?= Html::a('Ver Todo <i class="bi bi-arrow-right"></i>', ['/productos/index'], ['class' => 'text-orange text-decoration-none font-outfit fw-bold uppercase small']) ?>
        </div>

        <div class="row g-3">
            <?php foreach ($recentProducts as $product): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card shadow-sm">
                        <div class="product-image-container">
                            <?php if ($product->categoria): ?>
                                <span class="product-category-badge"><?= Html::encode($product->categoria) ?></span>
                            <?php endif; ?>
                            <span class="product-price-badge">$<?= number_format($product->precio, 2) ?></span>

                            <?php if ($product->imagen): ?>
                                <?= Html::img(['productos/view-image', 'id' => $product->id_producto], [
                                    'alt' => $product->nombre_producto,
                                    'loading' => 'lazy'
                                ]) ?>
                            <?php else: ?>
                                <div class="w-100 h-100 bg-secondary bg-opacity-10 d-flex flex-column align-items-center justify-content-center text-muted">
                                    <i class="bi bi-image fs-1 mb-1"></i>
                                    <span class="fw-bold font-outfit" style="font-size: 0.65rem; text-transform: uppercase;">Sin Foto</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="product-card-body">
                            <h6 class="product-card-title"><?= Html::encode($product->nombre_producto) ?></h6>
                            <div class="product-stock-status">
                                <?php if ($product->stock > 0): ?>
                                    <span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>En Stock (<?= $product->stock ?>)</span>
                                <?php else: ?>
                                    <span class="text-danger"><i class="bi bi-x-circle-fill me-1"></i>Agotado</span>
                                <?php endif; ?>
                            </div>
                            <div class="product-card-footer mt-auto">
                                <?= Html::a('<i class="bi bi-eye"></i> Detalles', ['/productos/view', 'id_producto' => $product->id_producto], ['class' => 'btn btn-outline-secondary btn-sm w-100 font-outfit']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>
