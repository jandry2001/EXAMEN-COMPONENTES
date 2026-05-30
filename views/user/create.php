<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = 'Crear Nuevo Usuario';
$this->params['breadcrumbs'][] = ['label' => 'Gestión de Usuarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-create">

    <div class="mb-4">
        <h1 class="font-outfit uppercase text-dark mb-1"><?= Html::encode($this->title) ?></h1>
        <p class="text-muted mb-0">Registra una nueva cuenta de acceso y asigna sus privilegios.</p>
    </div>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
