<?php

use common\models\User;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\widgets\LinkPager;
$requiredClass = (!empty($model->guiid)) ? "label-required" : "";

$roles = [];
$params = [];


$this->registerJs('UserController.permission();');
$queryParams = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParams as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);
if(empty($GET['guid'])){
    $GET['guid'] = '';
}

//echo "<pre>";print_r($model);exit;
?>

<div class="adm-basicBlock white adm-u-pad20_25">
    <?php
    $form = ActiveForm::begin([
        'id' => 'roleForm',
        'options' => [
            'autocomplete' => 'off',
            'data-type' => 'normal',
        ],
    ]);
    ?>
    <?= Html::activeHiddenInput($model, 'guid') ?>
    <?= Html::activeHiddenInput($model, 'type') ?>
    <div class="filters-wrapper  adm-u-pad7_10">
        <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
            <?=
            $form->field($model, 'name', [
                'options' => ['class' => 'form-grider cop-form design1 col-fullwidth'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title  label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
            ])->textInput([
                'autofocus' => true,
                'maxlength' => true,
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'autocomplete' => 'off',
                'placeholder' => 'Name'
            ])->label('Name');
            ?>
            <?=
            $form->field($model, 'description', [
                'options' => ['class' => 'form-grider cop-form design1 col-fullwidth'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
            ])->textarea([
                'autofocus' => true,
                'maxlength' => true,
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'autocomplete' => 'off',
                'placeholder' => 'Description'
            ])->label('Description');
            ?>
        </div>
        <div class="adm-u-flexed adm-u-justify-start cmt-20">
            <?= Html::submitButton(empty($model->guid) ? 'Create' : 'Update', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'user-button']) ?>
            <a href="<?= Url::toRoute(['/auth-item/index']) ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary ">Cancel</a>
        </div>
    </div>
    <?php ActiveForm::end(); ?>

    <?php if (!empty($model->name)) : ?>
        <?php
    //        $roleUsers = User::find()
    //        ->innerJoin("auth_assignment", 'auth_assignment.user_id = user.id')
    //        ->where('auth_assignment.item_name =:itemName', [':itemName' => $model->name])
    //        ->asArray()
    //        ->all();
        ?>

    <div class="adm-basicBlock white">
        <div class="adm-c-sectionHeader design1 adm-u-link greyBg adm-u-pad15_22 cmb-20 cmt-35">
            <div class="adm-c-sectionHeader__container p-0 no-border">
                <div class="adm-c-sectionHeader__label">
                    <div class="adm-c-sectionHeader__label__title fs16__medium">Role User(s)</div>
                </div>
            </div>
        </div>
        <form action="<?= \yii\helpers\Url::toRoute(['/auth-item/update']) ?>" method="get" id="">
            <input type="hidden" value="<?= $model->guid ?>" name="guid" />
            <div class="filters-wrapper  adm-u-pad7_10">
                <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton"> 
                    <div class="form-grider design1">
                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                        <div class="form-group">
                            <input type="text" value="<?=!empty($queryParams['username']) ? $queryParams['username']:''?>" name="username" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" style="width: 100%;" placeholder="Username">
                        </div>
                    </div>
                </div>
                <div class="form-grider design1">
                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                        <div class="form-group">
                            <input type="text" value="<?=!empty($queryParams['email']) ? $queryParams['email']:''?>" name="email" class="cop-form--container-field fs14__regular adm-u-fieldHeight48"  style="width: 100%;" placeholder="Email">
                        </div>
                    </div>
                </div>
            
                <div class="filters-wrapper__action">
                    <div class="adm-c-button cml-10">    
                        <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>
                        <a href="<?= \yii\helpers\Url::toRoute((['auth-item/update', 'guid' => $model->guid])) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1" style="color: #fff;">Reset</a></li>
                    </div>
                </div>

            </div>
        </form>
        <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__container">
                    <div class="adm-c-tableGrid__box table-responsive withScroll" style="min-height: auto;">
                        <table class="table">
                            <thead>
                                <tr class="">
                                    <th>User</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($records)) : ?>
                                    <?php foreach ($records as $user) : ?>
                                        <tr>
                                            <td><?= $user['username'];?></td>
                                            <td><?= $user['email'];?></td>
                                            <td><?= $user['status']  == "10"? "<span class='badge badge-success'>Active</span>" : "<span class='badge badge-danger'>Inactive</span>"?> </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else:?>
                                    <tr><td colspan="3"><p class="empty text-center">No users attached in this role.</p></td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15 cmt-15">
                            <div class="grid__results-summary">
                                
                            </div>
                            <div class="summary-actions">
                                
                                <?= LinkPager::widget(['pagination' => $pages, 'linkContainerOptions' => ['class' => 'page-item'], 'linkOptions' => ['class' => 'page-link'], 'prevPageLabel' => 'Previous', 'nextPageLabel' => 'Next']) ?>
                            </div>
                        </div> 
                </div>
            </div>
        </section>
    </div>

    <?php
        $selectedPermission = [];
      
        $auth = Yii::$app->authManager;
        //echo "<pre>";
        
        $permissions = $auth->getPermissionsByRole($model->name);
         //print_r($permissions);exit;
        if (!empty($permissions)) {
            $selectedPermission = array_keys($permissions);
        }
    ?>
    <div class="adm-c-sectionHeader design1 adm-u-link greyBg adm-u-pad15_22 cmb-20 cmt-35">
        <div class="adm-c-sectionHeader__container p-0 no-border">
            <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Permission(s)</div>
            </div>
        </div>
    </div>
            
    <div class="filters-wrapper  adm-u-pad7_10">
        <div class="adm-c-sectionHeader design1 adm-u-link greyBg adm-u-pad15_22 cmb-10 cmt-10">
        <div class="adm-c-sectionHeader__container p-0 no-border">
            <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Master(s)</div>
            </div>
        </div>
        </div>
        <?= $this->render('_master-permission.php', ['selectedPermission' => $selectedPermission]) ?>
        <div class="adm-c-sectionHeader design1 adm-u-link greyBg adm-u-pad15_22 cmb-10 cmt-10">
        <div class="adm-c-sectionHeader__container p-0 no-border">
            <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Managers(s)</div>
            </div>
        </div>
        </div>
        <?= $this->render('_award-entry-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_bulk-transaction-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_centre-registration-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_dashboard-notification-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_exam-centre-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_exam-centre-practical-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_exam-on-demand-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_log-student-delete-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_log-student-result-correction-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_otp-log-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_other-transaction-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_refund-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_result-correction-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_regional-centre-permission.php', ['selectedPermission' => $selectedPermission]) ?>
        <?= $this->render('_sub-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_student-eservice-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_student-result-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_student-result-correction-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_student-subject-tma-log-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_study-centre-permission.php', ['selectedPermission' => $selectedPermission]) ?>
        <?= $this->render('_study-centre-datesheet-permission.php', ['selectedPermission' => $selectedPermission]) ?>
        <?= $this->render('_study-centre-seat-permission.php', ['selectedPermission' => $selectedPermission]) ?>
        <?= $this->render('_study-centre-refund-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_study-centre-subject-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>        
        <?= $this->render('_subject-expert-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_summative-assessment-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_tejasvini-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_common-permission.php', [
            'title' => 'Student Api Data',
            'Permissions' => \common\models\AuthItem::getStudentApiDataPermissionArr(),
            'selectedPermission' =>  $selectedPermission
        ])?>
        <?= $this->render('_template-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_tma-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_toc-manager-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_transaction-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <?= $this->render('_user-permission.php', ['selectedPermission' => $selectedPermission]) ?>
        <?= $this->render('_user-activity-permission.php', ['selectedPermission' => $selectedPermission]) ?>
        <?= $this->render('_video-gallery-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
        <div class="adm-c-sectionHeader design1 adm-u-link greyBg adm-u-pad15_22 cmb-10 cmt-10">
        <div class="adm-c-sectionHeader__container p-0 no-border">
            <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Report(s)</div>
            </div>
        </div>
        </div>
            <?= $this->render('_report-permission.php', ['selectedPermission' => $selectedPermission]) ?>
        <div class="adm-c-sectionHeader design1 adm-u-link greyBg adm-u-pad15_22 cmb-10 cmt-10">
        <div class="adm-c-sectionHeader__container p-0 no-border">
            <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Other(s)</div>
            </div>
        </div>
        </div>
        <?= $this->render('_module-permission.php', ['selectedPermission' =>  $selectedPermission]) ?>
    </div>
    <?php endif; ?>
</div>