<?php
/**
 * @var array $allowed_modules
 * @var object $user_info
 * @var array $config
 */
?>

<?= view('partial/header') ?>

<style>
    /* Hide the default navigation bars on home page */
    .topbar,
    .navbar {
        display: none !important;
    }

    body {
        padding-top: 0 !important;
    }

    .wrapper {
        padding: 0;
    }

    .wrapper > .container {
        padding: 0;
        width: 100%;
        max-width: 100%;
    }

    .wrapper > .container > .row {
        margin: 0;
    }
</style>

<script type="text/javascript">
    dialog_support.init("a.modal-dlg");
</script>

<!-- Clean Modern Dashboard -->
<div class="modern-dashboard">
    <!-- Minimal Top Info Bar -->
    <div class="dashboard-info-bar">
        <div class="container">
            <div class="info-bar-content">
                <div class="company-info">
                    <h2 class="company-name"><?= esc($config['company']) ?></h2>
                    <span class="current-datetime">
                        <i class="glyphicon glyphicon-time"></i>
                        <?= date('l, F j, Y - g:i A') ?>
                    </span>
                </div>
                <div class="user-info">
                    <span class="username">
                        <i class="glyphicon glyphicon-user"></i>
                        <?= esc($user_info->first_name . ' ' . $user_info->last_name) ?>
                    </span>
                    <a href="<?= base_url('home/logout') ?>" class="btn-logout">
                        <i class="glyphicon glyphicon-log-out"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Clean Module Grid -->
    <div class="container">
        <div class="modules-grid">
            <?php foreach($allowed_modules as $module) { ?>
                <a href="<?= base_url($module->module_id) ?>" class="module-box" title="<?= lang("Module.$module->module_id" . '_desc') ?>">
                    <div class="module-icon-wrapper">
                        <img src="<?= base_url("images/menubar/$module->module_id.svg") ?>" alt="<?= lang("Module.$module->module_id") ?>" class="module-icon">
                    </div>
                    <h3 class="module-name"><?= lang("Module.$module->module_id") ?></h3>
                </a>
            <?php } ?>
        </div>
    </div>
</div>


