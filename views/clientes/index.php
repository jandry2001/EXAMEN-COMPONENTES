<?php

use app\models\Clientes;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Clientes';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="clientes-index">

    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h1 class="font-outfit uppercase text-dark mb-1"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 d-none d-sm-block">Administra los clientes y la información de contacto registrada en el sistema.</p>
        </div>
        <div>
            <?= Html::a('<i class="bi bi-person-plus-fill me-2"></i> Crear Cliente', ['create'], ['class' => 'btn btn-primary shadow-sm']) ?>
        </div>
    </div>

    <!-- Search Form -->
    <div class="mb-3">
        <?= Html::beginForm(['clientes/index'], 'get') ?>
        <div class="input-group shadow-sm rounded-3 overflow-hidden">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" name="search" class="form-control border-start-0 ps-0 font-outfit" placeholder="Buscar por nombre, correo o teléfono..." value="<?= Html::encode(Yii::$app->request->get('search')) ?>" style="box-shadow: none;">
            <button class="btn btn-primary" type="submit">Buscar</button>
            <?php if (Yii::$app->request->get('search')): ?>
                <?= Html::a('Limpiar', ['clientes/index'], ['class' => 'btn btn-outline-secondary']) ?>
            <?php endif; ?>
        </div>
        <?= Html::endForm() ?>
    </div>

    <!-- Responsive Cards Grid -->
    <div class="row g-3">
        <?php foreach ($dataProvider->getModels() as $model): ?>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white h-100 d-flex flex-column transition-hover">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-orange-soft text-orange d-flex align-items-center justify-content-center me-3" style="width: 44px; height: 44px; min-width: 44px;">
                            <i class="bi bi-person-fill fs-5"></i>
                        </div>
                        <div class="min-width-0">
                            <h6 class="mb-0 font-outfit fw-bold text-dark text-truncate"><?= Html::encode($model->nombre) ?></h6>
                            <small class="text-muted font-outfit">ID: <?= Html::encode($model->id_cliente) ?></small>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2 text-muted small text-break">
                            <i class="bi bi-envelope me-2 text-orange" style="flex-shrink:0;"></i>
                            <span class="text-truncate"><?= Html::encode($model->correo) ?></span>
                        </div>
                        <div class="d-flex align-items-center text-muted small">
                            <i class="bi bi-telephone me-2 text-orange" style="flex-shrink:0;"></i>
                            <?= Html::encode($model->telefono) ?>
                        </div>
                    </div>
                    <div class="d-flex gap-2 justify-content-end mt-auto pt-3 border-top border-light">
                        <?= Html::a('<i class="bi bi-eye"></i>', ['view', 'id_cliente' => $model->id_cliente], [
                            'class' => 'btn btn-outline-info rounded-circle p-0 d-inline-flex align-items-center justify-content-center border-2',
                            'style' => 'width: 34px; height: 34px;',
                            'title' => 'Ver Detalles'
                        ]) ?>
                        <?php if (!\Yii::$app->user->isGuest && \Yii::$app->user->identity->role === 'admin'): ?>
                            <?= Html::a('<i class="bi bi-pencil"></i>', ['update', 'id_cliente' => $model->id_cliente], [
                                'class' => 'btn btn-outline-primary rounded-circle p-0 d-inline-flex align-items-center justify-content-center border-2',
                                'style' => 'width: 34px; height: 34px;',
                                'title' => 'Editar'
                            ]) ?>
                            <?= Html::a('<i class="bi bi-trash"></i>', ['delete', 'id_cliente' => $model->id_cliente], [
                                'class' => 'btn btn-outline-danger rounded-circle p-0 d-inline-flex align-items-center justify-content-center border-2',
                                'style' => 'width: 34px; height: 34px;',
                                'title' => 'Eliminar',
                                'data' => [
                                    'confirm' => '¿Estás seguro de que deseas eliminar permanentemente este cliente?',
                                    'method' => 'post',
                                ]
                            ]) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($dataProvider->getModels())): ?>
            <div class="col-12">
                <div class="alert alert-light text-center py-5 rounded-4 border-dashed">
                    <i class="bi bi-people text-muted fs-1 mb-2 d-block"></i>
                    No se encontraron clientes registrados.
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        <?= \yii\bootstrap5\LinkPager::widget([
            'pagination' => $dataProvider->pagination,
            'options' => ['class' => 'pagination shadow-sm rounded-3 overflow-hidden']
        ]) ?>
    </div>

</div>
