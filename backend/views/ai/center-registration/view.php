<?php
use common\models\CenterRegistration;
use yii\helpers\Url;

$this->title = 'View Center Registration';

$this->registerJs('CenterRegistrationController.view();');
$centerMedium = \common\models\CenterRegistrationCourseTradeMedium::findByCenterRegistrationId($model->id);
$centerLab = \common\models\CenterRegistrationLab::findByCenterRegistrationId($model->id, [
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
]);

$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="clearfix"></div>
    <div class="fullwidth"> 
        <a class="btn btn-info pull-right small text-white" href="/ai/center-registration/index"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a> 
    </div>

    <div class="clearfix"></div>
    <div class="has-margin-top-20">
        
        
        <div class="u-generic__box design2">
            <div class="adm-c-readOnly__screen design1">
                <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                            <div class="adm-c-sectionHeader__label__title fs16__medium">Basic Details</div>
                        
                        </div>
                        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
                            <a class="icon has-margin-right-20" href="<?= \yii\helpers\Url::toRoute(['change-password', 'guid' => $model->guid]) ?>" ><span class="fa fa-key"></span></a>
                        <?php endif; ?>
                    </div>
                </div>
                
                    
                <div class="adm-c-readOnly__screen__container">
                    <ul class="adm-c-readOnly__screen__container__grid col2">
                        
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Category</div>
                        
                            <div class="field-value"><?= CenterRegistration::getCategoryName($model->category); ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Type</div>
                        
                            <div class="field-value"><?= CenterRegistration::getTypeName($model->special_category) ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Level of school</div>
                        
                            <div class="field-value"><?= CenterRegistration::getLevelOfSchoolName($model->school_level) ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Study Medium</div>
                        
                            <div class="field-value"><?= isset($centerMedium['medium_code']) ? \common\models\Medium::getName($centerMedium['medium_code']) : '-' ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Gender</div>
                        
                            <div class="field-value"><?= CenterRegistration::getGenderName($model->gender) ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">With Science</div>
                        
                            <div class="field-value"><?= empty($model->is_science) ? 'No' : 'Yes' ?></div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="adm-c-readOnly__screen design1">
                <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                            <div class="adm-c-sectionHeader__label__title fs16__medium">Address</div>
                        
                        </div>
                        
                    </div>
                </div>
                
                    
                <div class="adm-c-readOnly__screen__container">
                    <ul class="adm-c-readOnly__screen__container__grid col2">
                        
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">House / Flat No</div>
                        
                            <div class="field-value"><?= $model->address1 ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Village / City / Town</div>
                        
                            <div class="field-value"><?= $model->address2 ?></div>
                        </li>
                        
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
