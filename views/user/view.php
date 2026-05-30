<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = 'Detalles de Usuario: ' . $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Gestión de Usuarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $model->username;
\yii\web\YiiAsset::register($this);
?>
<div class="user-view">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="font-outfit uppercase text-dark mb-1"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0">Información detallada de la cuenta y sus accesos.</p>
        </div>
        <div>
            <?= Html::a('<i class="bi bi-chevron-left"></i> Volver a la Lista', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
    </div>

    <div class="row">
        <!-- Left Column: User Avatar and Badges -->
        <div class="col-12 col-md-4 mb-4">
            <div class="card border-0 shadow-sm p-4 bg-white rounded-4 text-center">
                <div class="d-flex justify-content-center mb-3">
                    <?php if ($model->foto_perfil): ?>
                        <?= Html::img(['site/view-avatar', 'id' => $model->id], [
                            'class' => 'rounded-circle border border-4 border-orange shadow',
                            'style' => 'width: 130px; height: 130px; object-fit: cover;'
                        ]) ?>
                    <?php else: ?>
                        <div class="rounded-circle bg-orange d-flex align-items-center justify-content-center fw-bold text-white text-uppercase shadow" style="width: 130px; height: 130px; font-size: 3rem;">
                            <?= substr($model->username, 0, 2) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <h4 class="font-outfit uppercase text-dark mb-1"><?= Html::encode($model->nombre . ' ' . $model->apellido) ?></h4>
                <p class="text-muted small mb-3">@<?= Html::encode($model->username) ?></p>

                <div>
                    <span class="badge bg-orange text-uppercase font-outfit px-3 py-2" style="font-size: 0.75rem;">
                        Rol: <?= Html::encode($model->role) ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Right Column: Details parameters -->
        <div class="col-12 col-md-8 mb-4">
            <div class="card border-0 shadow-sm p-4 bg-white rounded-4 h-100 d-flex flex-column">
                <h4 class="font-outfit text-dark mb-4 border-bottom pb-2">Especificaciones de Registro</h4>
                
                <?= DetailView::widget([
                    'model' => $model,
                    'options' => ['class' => 'table table-hover table-striped detail-view-table border-0 w-100'],
                    'attributes' => [
                        'id',
                        'username',
                        'nombre',
                        'apellido',
                        'role',
                        [
                            'attribute' => 'foto_perfil',
                            'value' => $model->foto_perfil ?: 'Ninguno registrado',
                            'contentOptions' => ['class' => 'text-muted small font-monospace']
                        ],
                    ],
                ]) ?>

                <div class="border-top pt-4 mt-4 d-flex gap-3">
                    <?= Html::a('<i class="bi bi-pencil-fill me-2"></i> Editar Usuario', ['update', 'id' => $model->id], ['class' => 'btn btn-primary flex-grow-1']) ?>
                    <?= Html::a('<i class="bi bi-key-fill me-2"></i> Restablecer Contraseña', ['reset-password', 'id' => $model->id], ['class' => 'btn btn-warning flex-grow-1 font-outfit uppercase fw-bold border-0 shadow-sm']) ?>
                    
                    <?php if ($model->id != Yii::$app->user->id): ?>
                        <?= Html::a('<i class="bi bi-trash-fill me-2"></i> Eliminar', ['delete', 'id' => $model->id], [
                            'class' => 'btn btn-danger flex-grow-0',
                            'style' => 'background-color: #ef4444; border-color: #ef4444;',
                            'data' => [
                                'confirm' => '¿Estás seguro de que deseas eliminar permanentemente esta cuenta de usuario?',
                                'method' => 'post',
                            ],
                        ]) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>
