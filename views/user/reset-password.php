<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = 'Restablecer Contraseña: ' . $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Gestión de Usuarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->username, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Restablecer Contraseña';
?>
<div class="user-reset-password">

    <div class="mb-4">
        <h1 class="font-outfit uppercase text-dark mb-1"><?= Html::encode($this->title) ?></h1>
        <p class="text-muted mb-0">Establece una nueva contraseña de acceso para el usuario <strong><?= Html::encode($model->username) ?></strong>.</p>
    </div>

    <div class="card border-0 shadow-sm p-4 bg-white rounded-4" style="max-width: 600px; margin: 0 auto;">
        
        <div class="card-header bg-transparent border-0 ps-0 pb-3 mb-3 border-bottom border-light">
            <h5 class="font-outfit fw-bold text-dark mb-0">
                <i class="bi bi-key-fill me-2 text-orange"></i> Cambiar Credenciales
            </h5>
        </div>

        <?php $form = ActiveForm::begin([
            'fieldConfig' => [
                'labelOptions' => ['class' => 'form-label font-outfit small uppercase fw-bold tracking-wider text-muted'],
                'errorOptions' => ['class' => 'invalid-feedback font-outfit small mt-1 d-block'],
            ]
        ]); ?>

        <div class="mb-4">
            <?= $form->field($model, 'password', [
                'template' => "{label}\n<div class='input-group shadow-sm rounded-3 overflow-hidden'><span class='input-group-text bg-white border-end-0 text-muted'><i class='bi bi-lock-fill'></i></span>{input}</div>\n{hint}\n{error}",
            ])->passwordInput([
                'placeholder' => 'Mínimo 8 caracteres...',
                'autofocus' => true,
                'class' => 'form-control border-start-0 ps-0'
            ])->label('Nueva Contraseña') ?>
            <div class="form-text text-muted font-outfit small mt-1">La contraseña debe ser segura y confidencial. Se encriptará inmediatamente.</div>
        </div>

        <div class="form-group mt-4 pt-3 border-top border-light d-flex gap-3">
            <?= Html::submitButton('<i class="bi bi-key-fill me-2"></i> Restablecer Contraseña', ['class' => 'btn btn-form-submit flex-grow-1']) ?>
            <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-outline-secondary flex-grow-0 py-2.5 font-outfit uppercase fw-bold text-xs d-flex align-items-center']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

</div>

