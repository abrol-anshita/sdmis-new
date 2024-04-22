<?php

use common\models\AuthItem;
use common\models\Media;
use common\models\StudyCenterStatus;
use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;
use yii\helpers\ArrayHelper;


$genderList = \common\models\StudyCenter::getGenderForList();
$studyCenterTypes = common\models\StudyCenter::getStudyCenterType();
$studyCenterCategories = common\models\StudyCenter::getStudyCenterCategories();
$noDataClass = '';
$this->registerJs('StudyCenterController.inactiveSC();');
Yii::$app->session->set('backUrl', Url::current([], TRUE));
$statusList = ['1' => 'Active', '0' =>'Inactive', '2' => 'Disaccrediated'];
$aiReasonDropdown = common\models\ListType::getAiStatusReasonDropdown();
$actions = '';
if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()){
    $actions = '{approve}{reject}{{view}';
}
if(Yii::$app->user->hasMakerRole() || Yii::$app->user->hasStudyCenterAccrediationRole()){
    $actions = '{view}';
}

$url =  Url::toRoute(['study-center/save']);

$this->title = 'Summary';

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Study Center / Status Update Request Summary', 'url' => Url::toRoute(['study-center/status-update-request-summary'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasStudyCenterAccrediationRole()){
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];
}
?>

<div class="adm-c-mainContainer text-white">
    <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?>
        <div class="fullwidth"> 
            <a class="btn btn-info pull-right small text-white" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a> 
        </div>
    <?php endif; ?>
    <div class="clearfix"></div>
    <div class="has-margin-top-20" style="background-color: white">
        <div class="clearfix"></div>
        <div class="u-generic__box design2">
            <div class="adm-c-readOnly__screen design1">
                <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                            <div class="adm-c-sectionHeader__label__title fs16__medium">Basic Details</div>
                        </div>
                    </div>
                </div>
                <div class="action-btn has-margin-top-20">
                    <?php if ($model->is_approved == StudyCenterStatus::REQUEST_APPROVED): ?>
                        <button href="javascript:void(0);" class="btn btn-success small pull-right">Request Approved</button>
                    <?php elseif ($model->is_approved == StudyCenterStatus::REQUEST_REJECTED): ?>
                        <button href="javascript:void(0);" class="btn btn-danger small pull-right">Request Rejected</button>
                    <?php else: ?>
                        <button href="javascript:void(0);" class="btn btn-danger small pull-right updateStatusRequestAction has-margin-right-10" data-action="2" data-guid="<?=$model->guid?>" data-newstatus="<?=StudyCenterStatus::getStudyCenterStatusTitle($model->status)?>" data-statusreason="<?=$model->statusReason->name?>"> Reject Request</button>
                        <button href="javascript:void(0);" class="btn btn-success small pull-right updateStatusRequestAction has-margin-right-10" data-action="1" data-guid="<?=$model->guid?>" data-newstatus="<?=StudyCenterStatus::getStudyCenterStatusTitle($model->status)?>" data-statusreason="<?=$model->statusReason->name?>"> Approve Request</button>
                    <?php endif; ?>
                </div>
                <div class="clearfix"></div>
                <div class="adm-c-readOnly__screen__container has-margin-top-20">
                    <ul class="adm-c-readOnly__screen__container__grid col2">
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Study Center Code</div>
                            <div class="field-value"><?= !empty($model->studyCenter) ? $model->studyCenter->code : '' ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Study Center Name</div>
                            <div class="field-value"><?= !empty($model->studyCenter) ? $model->studyCenter->name : '' ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Request Status</div>
                            <div  class="field-value">
                                <?php 
                                    if ($model->is_approved == 1) {
                                        echo "<span class='badge badge-success' ><span class='title'>Approved</span></span>";
                                    } elseif($model->is_approved == 2) {
                                        echo "<span class='badge badge-danger'><span class='title'>Rejected</span></span>";
                                    } else{
                                        echo "<span class='badge badge-danger'><span class='title'>Pending</span> <i class='fa fa-spin fa-spinner spinner'></i></span>";
                                    }
                                ?>
                            </div>
                        </li>
                        <li  class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">New Study Center Status</div>
                            <div class="field-value">
                                <?php 
                                    if ($model->status == StudyCenterStatus::STATUS_ACTIVE) {
                                        echo "<span class='badge badge-success' ><span class='title'>Active</span></span>";
                                    } elseif($model->status == StudyCenterStatus::STATUS_INACTIVE) {
                                        echo "<span class='badge badge-warning'><span class='title'>Inactive</span></span>";
                                    } elseif($model->status == StudyCenterStatus::STATUS_DISACCREDIATED) {
                                        echo "<span class='badge badge-danger'><span class='title'>DisAccrediated</span></span>";
                                    }
                                ?>
                            </div>
                        </li>
                        <li  class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Status Update Reason</div>
                            <div class="field-value">
                                <?= isset($model->statusReason) ? $model->statusReason->name : '-'?>
                            </div>
                        </li>
                        <li  class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Created By</div>
                            <div class="field-value">
                                <?= (isset($model->createdBy)  && !empty($model->createdBy->firstname)) ? $model->createdBy->firstname . ' ' .  $model->createdBy->lastname : '-'?>
                            </div>
                        </li>
                        <li  class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Created On</div>
                            <div class="field-value">
                                <?= isset($model->created_on) ? date('d-M-Y h:i A', $model->created_on) : '-'?>
                            </div>
                        </li>
                        <li  class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Modified By</div>
                            <div class="field-value">
                                <?= (!empty($model->modifiedBy)  && !empty($model->modifiedBy->firstname)) ? $model->modifiedBy->firstname . ' ' .  $model->modifiedBy->lastname : '-'?>
                            </div>
                        </li>
                        <li  class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Modified On</div>
                            <div class="field-value">
                                <?= !empty($model->modified_on) ? date('d-M-Y h:i A', $model->modified_on) : '-'?>
                            </div>
                        </li>
                        <li  class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Comments</div>
                            <div class="field-value">
                                <?=$model->comments?>
                            </div>
                        </li>
                    </ul>
                        <?php if (!empty($model->media)): 
                        $fileUrl = Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path);
                        ?>
                        <div>
                            <?php if ($model->media->media_type == Media::TYPE_ATTACHMENT): ?>
                            <object id="pdf-viewer" data="<?=$fileUrl?>" type="application/pdf" width="100%" height="500px">
                                <p>Unable to display PDF file. <a id="pdf-link" href="<?=$fileUrl?>">Download</a> instead.</p>
                            </object>
                            <?php elseif ($model->media->media_type == Media::TYPE_IMAGE): ?>
                            <img id="image-viewer" src="<?=$fileUrl?>" width="100%">
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                </div>
                
            </div>
        </div>
    </div>
</div>
<?= $this->render('partials/_sc-status-update-request-action-modal.php') ?>
