<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);

// Register Google Fonts and Bootstrap Icons
$this->registerCssFile('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap');
$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css');
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="h-100">
<?php $this->beginBody() ?>

<?php if (Yii::$app->user->isGuest): ?>
    <!-- Layout for Guests (Login, etc.) -->
    <div class="login-wrapper d-flex align-items-center justify-content-center min-vh-100 px-3">
        <div class="login-card p-4 rounded-4 shadow-lg bg-white border-0" style="width: 100%; max-width: 440px;">
            <div class="text-center mb-4">
                <span class="fs-4 fw-bold text-dark tracking-wider uppercase font-outfit">
                    COURTSIDE <span class="text-orange">ELITE</span>
                </span>
                <p class="text-muted small mb-0 mt-1">Panel de Control &amp; Catálogo</p>
            </div>
            <?= Alert::widget() ?>
            <?= $content ?>
        </div>
    </div>
<?php else: ?>
    <!-- Dashboard Layout for Logged In Users -->
    <div id="wrapper">
        <!-- Sidebar -->
        <aside id="sidebar-wrapper">
            <div class="sidebar-heading px-3 py-3 d-flex align-items-center justify-content-between border-bottom border-secondary border-opacity-25">
                <a href="<?= \Yii::$app->homeUrl ?>" class="text-white text-decoration-none fs-5 fw-bold font-outfit uppercase letter-spacing-1">
                    COURTSIDE <span class="text-orange">ELITE</span>
                </a>
                <!-- Close button for mobile sidebar -->
                <button class="btn btn-link text-white-50 p-0 d-md-none" id="sidebar-close" style="font-size: 1.4rem; line-height: 1;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Logged user profile preview in sidebar -->
            <div class="px-3 py-3 d-flex align-items-center border-bottom border-secondary border-opacity-25" style="background: rgba(0,0,0,0.15);">
                <div class="me-3" style="flex-shrink: 0;">
                    <?php if (Yii::$app->user->identity->foto_perfil): ?>
                        <?= Html::img(['site/view-avatar', 'id' => Yii::$app->user->identity->id], [
                            'class' => 'rounded-circle border border-2 border-orange',
                            'style' => 'width: 42px; height: 42px; object-fit: cover;'
                        ]) ?>
                    <?php else: ?>
                        <div class="rounded-circle bg-orange d-flex align-items-center justify-content-center fw-bold text-white text-uppercase" style="width: 42px; height: 42px; font-size: 1rem;">
                            <?= substr(Yii::$app->user->identity->username, 0, 2) ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="min-width-0">
                    <h6 class="mb-0 text-white font-outfit fw-semibold text-truncate" style="font-size: 0.88rem;"><?= Html::encode(Yii::$app->user->identity->nombre . ' ' . Yii::$app->user->identity->apellido) ?></h6>
                    <span class="badge bg-orange text-uppercase font-outfit" style="font-size: 0.6rem; padding: 0.15rem 0.45rem;">
                        <?= Html::encode(Yii::$app->user->identity->role) ?>
                    </span>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="list-group list-group-flush px-2 py-3 flex-grow-1 overflow-auto">
                <a href="<?= \yii\helpers\Url::to(['/site/index']) ?>" class="list-group-item list-group-item-action bg-transparent text-white border-0 rounded-3 mb-1 <?= Yii::$app->controller->id == 'site' && Yii::$app->controller->action->id == 'index' ? 'active' : '' ?>">
                    <i class="bi bi-grid-1x2-fill me-3"></i> Inicio
                </a>
                <a href="<?= \yii\helpers\Url::to(['/productos/index']) ?>" class="list-group-item list-group-item-action bg-transparent text-white border-0 rounded-3 mb-1 <?= Yii::$app->controller->id == 'productos' ? 'active' : '' ?>">
                    <i class="bi bi-tag-fill me-3"></i> Productos
                </a>
                <a href="<?= \yii\helpers\Url::to(['/clientes/index']) ?>" class="list-group-item list-group-item-action bg-transparent text-white border-0 rounded-3 mb-1 <?= Yii::$app->controller->id == 'clientes' ? 'active' : '' ?>">
                    <i class="bi bi-people-fill me-3"></i> Clientes
                </a>
                <a href="<?= \yii\helpers\Url::to(['/pedidos/index']) ?>" class="list-group-item list-group-item-action bg-transparent text-white border-0 rounded-3 mb-1 <?= Yii::$app->controller->id == 'pedidos' ? 'active' : '' ?>">
                    <i class="bi bi-receipt-cutoff me-3"></i> Pedidos
                </a>
                <a href="<?= \yii\helpers\Url::to(['/site/perfil']) ?>" class="list-group-item list-group-item-action bg-transparent text-white border-0 rounded-3 mb-1 <?= Yii::$app->controller->id == 'site' && Yii::$app->controller->action->id == 'perfil' ? 'active' : '' ?>">
                    <i class="bi bi-person-fill me-3"></i> Mi Perfil
                </a>

                <?php if (Yii::$app->user->identity->role === 'admin'): ?>
                    <div class="text-muted small uppercase tracking-wider px-3 mt-4 mb-2 font-outfit" style="font-size: 0.6rem; opacity: 0.5;">Administración</div>
                    <a href="<?= \yii\helpers\Url::to(['/user/index']) ?>" class="list-group-item list-group-item-action bg-transparent text-white border-0 rounded-3 mb-1 <?= Yii::$app->controller->id == 'user' ? 'active' : '' ?>">
                        <i class="bi bi-shield-lock-fill me-3"></i> Usuarios
                    </a>
                <?php endif; ?>
            </div>

            <!-- Sidebar Logout Button -->
            <div class="mt-auto px-3 py-3 border-top border-secondary border-opacity-25" style="background: rgba(0,0,0,0.15);">
                <?= Html::beginForm(['/site/logout'], 'post', ['id' => 'sidebar-logout-form']) ?>
                <?= Html::submitButton('<i class="bi bi-box-arrow-right me-2 text-danger"></i> Cerrar Sesión', ['class' => 'btn btn-link w-100 p-0 text-decoration-none font-outfit uppercase small fw-bold text-start text-white-50']) ?>
                <?= Html::endForm() ?>
            </div>
        </aside>

        <!-- Sidebar backdrop for mobile -->
        <div id="sidebar-backdrop" class="d-md-none" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:1059;"></div>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Navbar -->
            <nav class="navbar border-bottom px-3 py-2 sticky-top shadow-sm custom-navbar">
                <div class="d-flex align-items-center w-100">
                    <!-- Mobile: hamburger -->
                    <button class="btn p-0 d-md-none me-3" id="menu-toggle" type="button" aria-label="Toggle sidebar">
                        <i class="bi bi-list fs-5 text-white"></i>
                    </button>

                    <!-- Mobile: centered brand -->
                    <div class="d-flex d-md-none align-items-center flex-grow-1 justify-content-center">
                        <span class="font-outfit fw-bold uppercase text-white" style="font-size: 0.85rem; letter-spacing: 0.06em;">COURTSIDE <span class="text-orange">ELITE</span></span>
                    </div>

                    <!-- Desktop: page title -->
                    <h5 class="mb-0 font-outfit fw-bold text-dark d-none d-md-block">
                        <?= Html::encode($this->title) ?>
                    </h5>

                    <!-- Right: User Dropdown -->
                    <div class="ms-auto d-flex align-items-center" style="flex-shrink: 0;">
                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle dropdown-toggle-custom" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="me-2" style="flex-shrink: 0;">
                                    <?php if (Yii::$app->user->identity->foto_perfil): ?>
                                        <?= Html::img(['site/view-avatar', 'id' => Yii::$app->user->identity->id], [
                                            'class' => 'rounded-circle',
                                            'style' => 'width: 30px; height: 30px; object-fit: cover;'
                                        ]) ?>
                                    <?php else: ?>
                                        <div class="rounded-circle bg-orange d-flex align-items-center justify-content-center fw-bold text-white text-uppercase" style="width: 30px; height: 30px; font-size: 0.75rem;">
                                            <?= substr(Yii::$app->user->identity->username, 0, 2) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <span class="font-outfit fw-semibold d-none d-md-inline" style="font-size: 0.9rem;">
                                    <?= Html::encode(Yii::$app->user->identity->nombre) ?>
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2" aria-labelledby="dropdownUser">
                                <li>
                                    <a class="dropdown-item py-2 font-outfit" href="<?= \yii\helpers\Url::to(['/site/perfil']) ?>">
                                        <i class="bi bi-person me-2"></i> Mi Perfil
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider bg-light opacity-50"></li>
                                <li>
                                    <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'd-inline']) ?>
                                    <?= Html::submitButton(
                                        '<i class="bi bi-box-arrow-right me-2"></i> Cerrar Sesión',
                                        ['class' => 'dropdown-item py-2 text-danger font-outfit border-0 bg-transparent w-100 text-start']
                                    ) ?>
                                    <?= Html::endForm() ?>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <main id="main-content" class="flex-grow-1">
                <div class="container-fluid p-0">
                    <?= Alert::widget() ?>
                    <?= $content ?>
                </div>
            </main>

            <!-- Footer -->
            <footer class="footer mt-auto py-2 bg-white border-top">
                <div class="container-fluid px-3">
                    <div class="row text-muted align-items-center">
                        <div class="col-md-6 text-center text-md-start font-outfit small">
                            &copy; COURTSIDE ELITE <?= date('Y') ?> | Todos los derechos reservados.
                        </div>
                        <div class="col-md-6 text-center text-md-end font-outfit small">
                            Desarrollado con <i class="bi bi-heart-fill text-orange"></i> para el Deporte.
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Toggle Sidebar JS -->
    <?php
    $this->registerJs("
        var wrapper = document.getElementById('wrapper');
        var backdrop = document.getElementById('sidebar-backdrop');

        document.getElementById('menu-toggle').addEventListener('click', function(e) {
            e.preventDefault();
            wrapper.classList.toggle('toggled');
            backdrop.style.display = wrapper.classList.contains('toggled') ? 'block' : 'none';
        });

        function closeSidebar() {
            wrapper.classList.remove('toggled');
            backdrop.style.display = 'none';
        }

        document.getElementById('sidebar-close').addEventListener('click', function(e) {
            e.preventDefault();
            closeSidebar();
        });
        backdrop.addEventListener('click', closeSidebar);

        // Close sidebar when clicking a nav link (mobile UX)
        document.querySelectorAll('#sidebar-wrapper .list-group-item').forEach(function(link) {
            link.addEventListener('click', function() {
                if (window.innerWidth < 768) { closeSidebar(); }
            });
        });
    ");
    ?>
<?php endif; ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
