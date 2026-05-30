<?php

use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Gestión de Usuarios';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h1 class="font-outfit uppercase text-dark mb-1"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 d-none d-sm-block">Administra las cuentas de usuario y los roles de acceso del sistema.</p>
        </div>
        <div>
            <?= Html::a('<i class="bi bi-person-plus-fill me-2"></i> Crear Usuario', ['create'], ['class' => 'btn btn-primary shadow-sm']) ?>
        </div>
    </div>

    <!-- Search Form -->
    <div class="mb-3">
        <?= Html::beginForm(['user/index'], 'get') ?>
        <div class="input-group shadow-sm rounded-3 overflow-hidden">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" name="search" class="form-control border-start-0 ps-0 font-outfit" placeholder="Buscar por nombre, usuario o rol..." value="<?= Html::encode(Yii::$app->request->get('search')) ?>" style="box-shadow: none;">
            <button class="btn btn-primary" type="submit">Buscar</button>
            <?php if (Yii::$app->request->get('search')): ?>
                <?= Html::a('Limpiar', ['user/index'], ['class' => 'btn btn-outline-secondary']) ?>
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
                        <div class="me-3" style="flex-shrink: 0;">
                            <?php if ($model->foto_perfil): ?>
                                <?= Html::img(['site/view-avatar', 'id' => $model->id], [
                                    'class' => 'rounded-circle border border-2 border-orange',
                                    'style' => 'width: 46px; height: 46px; object-fit: cover;'
                                ]) ?>
                            <?php else: ?>
                                <div class="rounded-circle bg-orange d-flex align-items-center justify-content-center fw-bold text-white text-uppercase" style="width: 46px; height: 46px; font-size: 1.1rem;">
                                    <?= substr($model->username, 0, 2) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="min-width-0">
                            <h6 class="mb-0 font-outfit fw-bold text-dark text-truncate" style="line-height: 1.25;"><?= Html::encode($model->nombre . ' ' . $model->apellido) ?></h6>
                            <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
                                <small class="text-muted text-truncate">@<?= Html::encode($model->username) ?></small>
                                <?php if ($model->role === 'admin'): ?>
                                    <span class="badge bg-danger text-uppercase font-outfit" style="font-size: 0.55rem; padding: 0.15rem 0.4rem;">admin</span>
                                <?php else: ?>
                                    <span class="badge text-uppercase font-outfit text-white" style="font-size: 0.55rem; padding: 0.15rem 0.4rem; background-color: #0dcaf0 !important;">operador</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 text-muted small">
                        <div><i class="bi bi-shield-lock me-2 text-orange"></i>ID Cuenta: <?= Html::encode($model->id) ?></div>
                    </div>
                    <div class="d-flex gap-2 justify-content-end mt-auto pt-3 border-top border-light flex-wrap">
                        <?= Html::a('<i class="bi bi-eye"></i>', ['view', 'id' => $model->id], [
                            'class' => 'btn btn-outline-info rounded-circle p-0 d-inline-flex align-items-center justify-content-center border-2',
                            'style' => 'width: 34px; height: 34px;',
                            'title' => 'Ver Detalles'
                        ]) ?>
                        <?= Html::a('<i class="bi bi-pencil"></i>', ['update', 'id' => $model->id], [
                            'class' => 'btn btn-outline-primary rounded-circle p-0 d-inline-flex align-items-center justify-content-center border-2',
                            'style' => 'width: 34px; height: 34px;',
                            'title' => 'Editar'
                        ]) ?>
                        <?= Html::a('<i class="bi bi-key-fill"></i>', ['reset-password', 'id' => $model->id], [
                            'class' => 'btn btn-warning rounded-circle p-0 d-inline-flex align-items-center justify-content-center border-0 shadow-sm',
                            'style' => 'width: 34px; height: 34px;',
                            'title' => 'Restablecer Contraseña'
                        ]) ?>
                        <?= Html::a('<i class="bi bi-trash"></i>', ['delete', 'id' => $model->id], [
                            'class' => 'btn btn-outline-danger rounded-circle p-0 d-inline-flex align-items-center justify-content-center border-2',
                            'style' => 'width: 34px; height: 34px;',
                            'title' => 'Eliminar',
                            'data' => [
                                'confirm' => '¿Estás seguro de que deseas eliminar permanentemente este usuario?',
                                'method' => 'post',
                            ]
                        ]) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($dataProvider->getModels())): ?>
            <div class="col-12">
                <div class="alert alert-light text-center py-5 rounded-4 border-dashed">
                    <i class="bi bi-people text-muted fs-1 mb-2 d-block"></i>
                    No se encontraron usuarios registrados.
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
