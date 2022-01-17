<?php
use yii\helpers\Url;
use frontend\models\SubjectExpertForm;
use common\models\SubjectExpert;

$model = SubjectExpert::findByUserId(Yii::$app->user->id, [
    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
]);

$applicationStatus = $model->application_status ?? 0;
$applicationStatusArr = SubjectExpert::getApplicationStatus();

$this->registerJs('HomeController.createUpdate();');

$pageTitle = 'Dashboard';

$url = '/subject-expert/review';
$formStep = $model->form_step;
$formStep = ($formStep == SubjectExpertForm::FORM_STEP_4 || $formStep > SubjectExpertForm::FORM_STEP_4) ? SubjectExpertForm::FORM_STEP_4 : $formStep + 1;
$action = \frontend\models\SubjectExpertForm::getFormStepsArr(($formStep));
if (!empty($action)) {
    $url = '/subject-expert/' . $action;
}
?>
<div class="student-dashboard">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="student-dashboard__content">
                    <div class="counters__wrapper">
                        <div class="row">  
                            <div class="col-12">
                                <?= $this->render('/layouts/partials/flash-message.php') ?>                                
                                <div class="counters__wrapper__main">
                                    <div class="counters__wrapper__main--tile clr1"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-sticky-note"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Application Status
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li>Status : <?=$applicationStatusArr[$applicationStatus]?></li>
                                            </ul>
                                                <a class="counters__wrapper__main--tile__action--item" href="<?= \yii\helpers\Url::toRoute(['/subject-expert/review']) ?>"><span class="fa fa-eye"></span>Review Form</a>                                           
                                        </div>
                                    </div>                                   
                                </div>
                            </div> 
                        </div> 
                    </div>
                </div>   
            </div>
        </div>
    </div>
</div>
