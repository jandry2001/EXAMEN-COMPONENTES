<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = 'Mi Perfil';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-perfil">

    <div class="mb-4">
        <h1 class="font-outfit uppercase text-dark mb-1"><?= Html::encode($this->title) ?></h1>
        <p class="text-muted mb-0">Administra tu información personal y personaliza tu avatar de usuario.</p>
    </div>

    <div class="row">
        <!-- Left Column: Current User Avatar Display -->
        <div class="col-12 col-md-4 mb-4">
            <div class="card border-0 shadow-sm p-4 bg-white rounded-4 text-center">
                <div class="d-flex justify-content-center mb-3">
                    <?php if ($model->foto_perfil): ?>
                        <?= Html::img(['site/view-avatar', 'id' => $model->id], [
                            'class' => 'rounded-circle border border-4 border-orange shadow',
                            'style' => 'width: 150px; height: 150px; object-fit: cover;'
                        ]) ?>
                    <?php else: ?>
                        <div class="rounded-circle bg-orange d-flex align-items-center justify-content-center fw-bold text-white text-uppercase shadow" style="width: 150px; height: 150px; font-size: 3.5rem;">
                            <?= substr($model->username, 0, 2) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <h4 class="font-outfit uppercase text-dark mb-1"><?= Html::encode($model->nombre . ' ' . $model->apellido) ?></h4>
                <p class="text-muted small mb-3">@<?= Html::encode($model->username) ?></p>

                <div class="d-inline-block">
                    <span class="badge bg-orange text-uppercase font-outfit px-3 py-2" style="font-size: 0.75rem;">
                        Rol: <?= Html::encode($model->role) ?>
                    </span>
                </div>

                <div class="border-top mt-4 pt-3 text-start">
                    <p class="text-muted small mb-1"><i class="bi bi-shield-lock-fill"></i> Nivel de Privilegios</p>
                    <p class="small mb-0">
                        <?php if ($model->role === 'admin'): ?>
                            Tienes **Acceso Total** en la plataforma (Ver, Crear, Editar, Eliminar registros).
                        <?php else: ?>
                            Tienes **Acceso de Operador** (Ver y Crear registros). No se te permite editar ni eliminar.
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Column: Profile Edit Form -->
        <div class="col-12 col-md-8 mb-4">
            <div class="card border-0 shadow-sm p-4 bg-white rounded-4">
                <h4 class="font-outfit text-dark mb-4 border-bottom pb-2">
                    <i class="bi bi-pencil-square text-orange me-2"></i> Editar Datos Personales
                </h4>

                <?php $form = ActiveForm::begin([
                    'options' => ['enctype' => 'multipart/form-data'],
                    'fieldConfig' => [
                        'labelOptions' => ['class' => 'form-label font-outfit small uppercase fw-bold tracking-wider text-muted'],
                        'errorOptions' => ['class' => 'invalid-feedback font-outfit small mt-1 d-block'],
                    ]
                ]); ?>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label font-outfit small uppercase fw-bold tracking-wider text-muted">Usuario</label>
                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-0" value="<?= Html::encode($model->username) ?>" readonly disabled>
                        </div>
                        <div class="form-text text-muted font-outfit small mt-1">El nombre de usuario no es modificable.</div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label font-outfit small uppercase fw-bold tracking-wider text-muted">Rol del Sistema</label>
                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-shield-check"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-0" value="<?= Html::encode($model->role) ?>" readonly disabled>
                        </div>
                        <div class="form-text text-muted font-outfit small mt-1">Los roles se gestionan por el administrador.</div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <?= $form->field($model, 'nombre', [
                            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-person-fill'></i></span>{input}</div>\n{hint}\n{error}",
                        ])->textInput([
                            'class' => 'form-control border-start-0 ps-0',
                            'placeholder' => 'Tu nombre...'
                        ]) ?>
                    </div>
                    <div class="col-md-6 mb-4">
                        <?= $form->field($model, 'apellido', [
                            'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-person-fill'></i></span>{input}</div>\n{hint}\n{error}",
                        ])->textInput([
                            'class' => 'form-control border-start-0 ps-0',
                            'placeholder' => 'Tu apellido...'
                        ]) ?>
                    </div>
                </div>

                <div class="mb-4">
                    <?= $form->field($model, 'imageFile', [
                        'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-image-fill'></i></span>{input}</div>\n{hint}\n{error}",
                    ])->fileInput([
                        'class' => 'form-control border-start-0 ps-0'
                    ]) ?>
                    <div class="form-text text-muted font-outfit small mt-1">Sube una foto cuadrada (JPG, PNG, GIF) de hasta 2MB para tu avatar.</div>
                </div>

                <div class="form-group mt-4 pt-3 border-top border-light text-end">
                    <?= Html::submitButton('<i class="bi bi-save2-fill me-2"></i> Guardar Cambios', ['class' => 'btn btn-form-submit px-4']) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>

</div>
