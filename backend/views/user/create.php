<?php
use \yii\helpers\Url;
$this->title = (isset($model->id) && $model->id > 0) ? "Edit User" : "Create User";
$this->registerJs("UserController.permission()");
$this->registerJs("UserController.getRole()");
$this->params['breadcrumb'][] = ['label' => 'Dashboard / User Manager ', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

$userPermissions =  isset($userPermissions) ? $userPermissions : \common\models\UserPermission::findByUserId($model->id, ['resultCount' => common\models\caching\ModelCache::RETURN_ALL]);
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <div class="adm-c-tabbing adm-c-tabbing-xs design5 withBorder">
        <ul class="adm-c-tabbing__nav js-navTabs nav-tabs nav u-flexed">
        <ul class="nav nav-tabs">
                            <li class="<?= (isset($tab) && $tab === 'user') ? 'active' : ((!isset($tab)) ? 'active' : '') ?>"><a class="adm-c-tabbing__nav__link  active" data-toggle="tab" href="#addUpdateUser"><?= (isset($model->id) && $model->id > 0) ? "Edit" : "Create" ?> User</a></li>
                            <?php if (\Yii::$app->user->hasAdminRole()): ?>
                                <li class="<?= (isset($tab) && $tab === 'permission') ? 'active' : '' ?>"><a class="adm-c-tabbing__nav__link" data-toggle="tab" href="#userPermission">Core Module</a></li>
                                <li class="<?= (isset($tab) && $tab === 'permission') ? 'active' : '' ?>"><a class="adm-c-tabbing__nav__link"data-toggle="tab" href="#studentPermission">Student Permission</a></li>
                            <?php endif;?>
                        </ul>
          
                    <div class="adm-basicBlock white adm-u-pad20_25">
                    <?php if ((isset($model->id) && $model->id > 0)): ?>
                     

                        <div class="tab-content">
                            <div id="addUpdateUser" class="tab-pane fade <?= (isset($tab) && $tab === 'user') ? 'active in' : (!isset($tab) ? 'active show' : '') ?>">
                                <?= $this->render('partials/_form.php', ['model' => $model, 'profile' => (isset($profile) ? $profile : FALSE)]) ?> 
                            </div>
                            <?php if (\Yii::$app->user->hasAdminRole() && (isset($model->id) && $model->id > 0)): ?>
                                <div id="userPermission" class="tab-pane fade <?= (isset($tab) && $tab === 'permission') ? 'active in' : '' ?>">
                                    <?= $this->render('partials/_permission.php', ['model' => $model, 'userPermissions' => $userPermissions]) ?>
                                </div>
                                <div id="studentPermission" class="tab-pane fade">
                                    <?= $this->render('partials/_student-permission.php', ['model' => $model, 'userPermissions' => $userPermissions]) ?>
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