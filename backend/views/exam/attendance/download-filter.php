<?php

use yii\bootstrap\ActiveForm;

$this->title = 'User Manager';
$this->params['breadcrumbs'][] = ['label' => 'Download Sheet'];
$roleId = Yii::$app->user->identity->role_id;
$this->registerJs("AttendanceController.getSubExamCenter()");

$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="page__bar">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="section">
                    <h2 class="section__heading"><?= $this->title ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="clearfix"></div>
                    <!-- Begin calendar view -->
                    <div class="is__calendar examcenter">
                        <div class="row has-margin-bottom-20">
                            <?php
                            $form = ActiveForm::begin([
                                        'id' => 'download-attendance-form',
                                        'options' => [
                                            'autocomplete' => 'off'
                            ]]);
                            ?>
                            <?php if ($roleId == common\models\Role::ROLE_SUPERADMIN): ?>
                                <div class="col-md-4 col-sm-6 ">
                                    <select class="chzn-select regional-center" name="regionalCenter" required="required">
                                        <option value="">Select Regional Center</option>
                                        <?php foreach (\common\models\Regional::getRegionalCenterDropdown() as $key => $value): ?>
                                            <option value="<?= $key ?>"><?= $value ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            
                                <div class="col-md-4 col-sm-6 ">
                                    <select class="chzn-select sub-exam-center" name="subExamCenterCode" required="required">
                                        <option value="">Select Sub Exam Center</option>
                                    </select>
                                </div>
                            <?php else: ?>
                                <div class="col-md-4 col-sm-6 ">
                                    <select class="chzn-select" name="subExamCenterCode" required="required">
                                        <option value="">Select Sub Exam Center</option>
                                        <?php foreach ($subExamCenterList as $key => $value): ?>
                                            <option value="<?= $key ?>"><?= $value ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endif; ?>
                            <?php if(isset($publicExamCenterModel['public_exam_center_type']) && !empty($publicExamCenterModel['public_exam_center_type'])): ?>
                            <div class="col-md-4 col-sm-6 ">
                                <select class="chzn-select gender" name="gender" required="required">
                                    <option value="<?= common\models\Student::GENDER_MALE ?>">Male</option>
                                    <option value="<?= common\models\Student::GENDER_FEMALE ?>">Female</option>
                                </select>
                            </div>
                            <?php endif; ?>
                            <div class="col-md-4 col-sm-6 ">
                                <button type="submit" class="button blue small">Download</button>
                            </div>
                            <?php ActiveForm::end(); ?>
							
                        </div>
                    </div>
                    <!-- End calendar view -->
				
                </div> 
				
            </div>
			
        </div>
    </section>
</div>