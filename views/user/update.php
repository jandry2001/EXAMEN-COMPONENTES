<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = 'Editar Usuario: ' . $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Gestión de Usuarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->username, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Editar';
?>
<div class="user-update">

    <div class="mb-4">
        <h1 class="font-outfit uppercase text-dark mb-1"><?= Html::encode($this->title) ?></h1>
        <p class="text-muted mb-0">Modifica los detalles personales o el rol del usuario seleccionado.</p>
    </div>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
