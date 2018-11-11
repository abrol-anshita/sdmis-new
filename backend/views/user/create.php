<?php

$this->title = (isset($model->id) && $model->id > 0) ? "Edit User" : "Create User";
$this->registerJs("UserController.permission()");
$this->registerJs("UserController.getRole()");
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <!-- Begin tabbing section -->
                <?php if ((isset($model->id) && $model->id > 0)): ?>
                    <div class="tabbable__custom">

                        <ul class="nav nav-tabs">
                            <li class="<?= (isset($tab) && $tab === 'user') ? 'active' : ((!isset($tab)) ? 'active' : '') ?>"><a data-toggle="tab" href="#addUpdateUser"><?= (isset($model->id) && $model->id > 0) ? "Edit" : "Create" ?> User</a></li>
                            <?php if (\Yii::$app->user->hasAdminRole()): ?>
                                <li class="<?= (isset($tab) && $tab === 'permission') ? 'active' : '' ?>"><a data-toggle="tab" href="#userPermission">Core Module</a></li>
                                <li class="<?= (isset($tab) && $tab === 'permission') ? 'active' : '' ?>"><a data-toggle="tab" href="#studentPermission">Student Permission</a></li>
                            <?php endif;?>
                        </ul>

                        <div class="tab-content">
                            <div id="addUpdateUser" class="tab-pane fade <?= (isset($tab) && $tab === 'user') ? 'active in' : (!isset($tab)) ? 'active in' : '' ?>">
                                <?= $this->render('partials/_form.php', ['model' => $model, 'profile' => (isset($profile) ? $profile : FALSE)]) ?> 
                            </div>
                            <?php if (\Yii::$app->user->hasAdminRole() && (isset($model->id) && $model->id > 0)): ?>
                                <div id="userPermission" class="tab-pane fade <?= (isset($tab) && $tab === 'permission') ? 'active in' : '' ?>">
                                    <?= $this->render('partials/_permission.php', ['model' => $model]) ?>
                                </div>
                                <div id="studentPermission" class="tab-pane fade">
                                    <?= $this->render('partials/_student-permission.php', ['model' => $model]) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else : ?>
                    <section class="widget__wrapper">
                        <?= $this->render('partials/_form.php', ['model' => $model, 'profile' => (isset($profile) ? $profile : FALSE)]) ?>
                    </section>  
                <?php endif; ?>
                <!-- End tabbing section -->
            </div>
        </div>
    </div>
</div>