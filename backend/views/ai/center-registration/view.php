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
            
            <div class="adm-c-readOnly__screen design1">
                <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                            <div class="adm-c-sectionHeader__label__title fs16__medium">School Details</div>
                        
                        </div>
                        
                    </div>
                </div>
                <div class="adm-c-readOnly__screen__container">
                    <ul class="adm-c-readOnly__screen__container__grid col2">
                        
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Name of the School</div>
                        
                            <div class="field-value"><?= $model->name ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Name of the Principal (as coordinator)</div>
                        
                            <div class="field-value"><?= $model->principal_name ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Name of the Vice Principal (as coordinator)</div>
                        
                            <div class="field-value"><?= $model->viceprincipal_name ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Name of the Second signatory (Vice Principal/PGT)</div>
                        
                            <div class="field-value"><?= $model->coordinator_name ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Email</div>
                        
                            <div class="field-value"><?= \components\Helper::emailMasking($model->email); ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Mobile</div>
                        
                            <div class="field-value"><?= \components\Helper::mask($model->mobile_no, 0, 7) ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">STD Code</div>
                        
                            <div class="field-value"><?= $model->std_code ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Phone Number (School)</div>
                        
                            <div class="field-value"><?= \components\Helper::mask($model->phone_no,0,3) ?></div>
                        </li>
                    </ul>
                </div>
            </div>
                <div class="adm-c-readOnly__screen design1">
                <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                            <div class="adm-c-sectionHeader__label__title fs16__medium">No. of students in the school</div>
                        
                        </div>
                        
                    </div>
                </div>
                <div class="adm-c-readOnly__screen__container">
                    <ul class="adm-c-readOnly__screen__container__grid col2">
                        
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Boys (Secondary)</div>
                        
                            <div class="field-value"><?= $model->sec_boys ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Girls (Secondary)</div>
                        
                            <div class="field-value"><?= $model->sec_girls ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Boys (Senior Secondary)</div>
                        
                            <div class="field-value"><?= $model->srsec_boys ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Girls (Senior Secondary)</div>
                        
                            <div class="field-value"><?= $model->srsec_girls ?></div>
                        </li>
                    </ul>
                </div>
                </div>    
                <div class="adm-c-readOnly__screen design1">
                    <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                            <div class="adm-c-sectionHeader__label__title fs16__medium">No. of classrooms in the school</div>
                        
                        </div>
                        
                    </div>
                    </div>
                <div class="adm-c-readOnly__screen__container">
                    <ul class="adm-c-readOnly__screen__container__grid col2">
                        
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">No. of Classrooms</div>
                        
                            <div class="field-value"><?= $model->classroom ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">No. of Halls</div>
                        
                            <div class="field-value"><?= $model->hall ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">No. of Computers</div>
                        
                            <div class="field-value"><?= $model->computers ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Library</div>
                        
                            <div class="field-value"><?= $model->is_library ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">No. of Teachers (PGT)</div>
                        
                            <div class="field-value"><?= $model->pgt_tch ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">No. of Teachers (TGT)</div>
                        
                            <div class="field-value"><?= $model->tgt_tch ?></div>
                        </li>
                    </ul>
                </div>    
            </div>
            <?php if(!empty($centerLab)): ?>
            <div class="adm-c-readOnly__screen design1">
                <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                            <div class="adm-c-sectionHeader__label__title fs16__medium">Details of Laboratories</div>
                        
                        </div>
                        
                    </div>
                </div>
                <div class="adm-c-readOnly__screen__container">
                    <ul class="adm-c-readOnly__screen__container__grid col2">
                        <?php foreach ($centerLab as $lab): ?>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label"><?= \common\models\CenterRegistrationLab::getLabName($lab['lab_type']) ?></div>
                        <div class="field-value"><?= empty($lab['is_available']) ? 'No' : 'Yes' ?></div>
                    </li>
                    <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="adm-c-readOnly__screen design1">
                    <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                            <div class="adm-c-sectionHeader__label__title fs16__medium">Trust/Society Details</div>
                        
                        </div>
                        
                    </div>
                    </div>
                <div class="adm-c-readOnly__screen__container">
                    <ul class="adm-c-readOnly__screen__container__grid col2">
                        
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Name of Trust/Society</div>
                        
                            <div class="field-value"><?= $model->management_name ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Address of Trust/Society</div>
                        
                            <div class="field-value"><?= $model->management_address ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Year of Registration</div>
                        
                            <div class="field-value"><?= $model->registration_year ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Registration No.</div>
                        
                            <div class="field-value"><?= $model->registration_no ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Period of Registration</div>
                        
                            <div class="field-value"><?= $model->registration_period ?></div>
                        </li>
                    </ul>
                </div>    
            </div>
            
            <div class="adm-c-readOnly__screen design1">
                    <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                            <div class="adm-c-sectionHeader__label__title fs16__medium">Affiliation Details</div>
                        
                        </div>
                        
                    </div>
                    </div>
                <div class="adm-c-readOnly__screen__container">
                    <ul class="adm-c-readOnly__screen__container__grid col2">
                        
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Name of the Board with which affiliated</div>
                        
                            <div class="field-value"><?= $model->affiliation_board_code ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Affiliation No</div>
                        
                            <div class="field-value"><?= $model->management_address ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Year of Affiliation</div>
                        
                            <div class="field-value"><?= $model->affiliation_year ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Level up to which Affiliated</div>
                        
                            <div class="field-value"><?= $model->affiliation_level ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Is the affiliation permanent or temporary?</div>
                        
                            <div class="field-value"><?= $model->affiliation_type ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">If the affiliation is temporary, up to what period?</div>
                        
                            <div class="field-value"><?= $model->affiliation_period ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Certificate to be Enclosed</div>
                        
                            <div class="field-value"><?= $model->certificate_enclosed ?></div>
                        </li>
                    </ul>
                </div>    
            </div>
        
            <div class="adm-c-readOnly__screen design1">
                <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                            <div class="adm-c-sectionHeader__label__title fs16__medium">Bank Details</div>
                        
                        </div>
                        
                    </div>
                </div>
                <div class="adm-c-readOnly__screen__container">
                    <ul class="adm-c-readOnly__screen__container__grid col2">
                        
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Bank Account Holder Name</div>
                            <?php \ai\models\form\RegistrationForm::decrypt($model->bank_account_holder_name); ?>
                            <div class="field-value"><?= \ai\models\form\RegistrationForm::mask($model->bank_account_holder_name) ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Bank Name</div>
                            <?php \ai\models\form\RegistrationForm::decrypt($model->bank_name); ?>
                            <div class="field-value"><?= \ai\models\form\RegistrationForm::mask($model->bank_name) ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Bank Account Number</div>
                            <?php \ai\models\form\RegistrationForm::decrypt($model->bank_account_number); ?>
                            <div class="field-value"><?= \ai\models\form\RegistrationForm::mask($model->bank_account_number) ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">IFSC Code</div>
                            <?php \ai\models\form\RegistrationForm::decrypt($model->ifsc_code); ?>
                            <div class="field-value"><?= \ai\models\form\RegistrationForm::mask($model->ifsc_code) ?></div>
                        </li>
                    </ul>
                </div>
            </div>
            <?= $this->render('partials/_fee-details', ['model' => $model]) ?>
            <?= $this->render('partials/_transaction-details', ['model' => $model]) ?>
    </div>
</div>
