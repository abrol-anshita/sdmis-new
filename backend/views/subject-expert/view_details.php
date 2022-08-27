<?php

use common\models\SubjectExpert;
use backend\models\SubjectExpertForm;
use common\models\SubjectExpertApplication;
use common\models\caching\ModelCache;
use common\models\Course;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;

$genderArr = SubjectExpert::getGenderDropdown();
$memberTypes = SubjectExpertApplication::findBySubjectExpertId($model->id, ['resultCount' => ModelCache::RETURN_ALL]);
$isActionReview = false;
// echo $this->context->action->id ;die;
// print_r($model->form_step);die;
if ($this->context->action->id == SubjectExpertForm::SCENARIO_REVIEW && $model->form_step != SubjectExpertForm::FORM_STEP_4) {
    $isActionReview = true;
    $form = ActiveForm::begin([
        'id' => 'SubjectExpertForm',
        'action' => Url::toRoute(['subject-expert/review', 'guid' => $model->guid]),
        'options' => [
            'class' => 'widget__wrapper-searchFilter',
            'autocomplete' => 'off',
            'enctype' => 'multipart/form-data'
        ],
    ]);
    echo Html::activeHiddenInput($model, 'id');
    echo Html::activeHiddenInput($model, 'guid');
}
?>
<section class="adm-c-mainContainer">
        <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?>        
            <div class="fullwidth">
                <a class=" btn theme-button adm-u-pad15_10 text-light mb-2 pull-right " href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            </div> 
        <?php endif; ?>       
  <div class="clearfix"></div>   
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
        <div class="adm-c-sectionHeader__container">
            <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Basic Details</div>
            </div>
        </div>
    </div>
     <div class="adm-c-readOnly__screen__container">
                <ul class="adm-c-readOnly__screen__container__grid col2">
                    <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Applying For</div>
                    <div class="field-value">
                                <?php     
                                        $i = 1;             
                                        foreach($memberTypes as $memberType) { 
                                            echo SubjectExpert::getTypeDrodown()[$memberType['type']]; 
                                            if($i < count($memberTypes)){
                                                echo ", ";
                                            } 
                                            $i++;
                                        } 
                                    ?>      
                    </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Name</div>
                    <div class="field-value">
                    <?= strtoupper($model->name) ?> 
                    </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Application No</div>
                    <div class="field-value">
                    <?= !empty($model->application_no) ? $model->application_no : "-"; ?>    
                    </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Date Of Birth</div>
                    <div class="field-value">
                    <?= date('d-m-Y', strtotime($model->date_of_birth)) ?>      
                    </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Gender</div>
                    <div class="field-value">
                    <?= $genderArr[$model->gender]; ?>
                    </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Mobile</div>
                    <div class="field-value">
                    <?= $model->user->mobile; ?>
                    </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Email</div>
                    <div class="field-value">
                    <?= \components\Helper::emailMasking($model->user->email); ?>     
                    </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Designation</div>
                    <div class="field-value">
                    <?= !empty($model->designation) ? $model->designation : "-"; ?>    
                    </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Level</div>
                    <div class="field-value">
                    <?= !empty($model->level) ? Course::getSubjectExpertCourseDropDown()[$model->level] : '' ?>      
                    </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Years Of Experience</div>
                    <div class="field-value">
                    <?= $model->experience_year; ?>
                    </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Aadhaar No</div>
                    <div class="field-value">
                    <?= \components\Helper::mask($model->aadhaar_no); ?>
                    </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Retirement Date</div>
                    <div class="field-value">
                    <?= !empty($model->retirement_date) ? date('d-m-Y', strtotime($model->retirement_date)) : "-"; ?>
                    </div>
                    </li>
                
                </ul>
    
            <?= $this->render('partials/_parmanent_address.php', ['model' => $model]) ?>
            <?= $this->render('partials/_cross_address.php', ['model' => $model]) ?>
            <?= $this->render('partials/_subject_details.php', ['model' => $model]) ?>  
            <?= $this->render('partials/_qualification_details.php', ['model' => $model]) ?>
            <?= $this->render('partials/_employment_details.php', ['model' => $model]) ?>
            <?= $this->render('partials/_document_details.php', ['model' => $model]) ?>
            <?php if ($isActionReview && $model->form_step != SubjectExpertForm::FORM_STEP_4 ): ?>
                <div class="is__review-section">
                    <div class="row mt-2">
                        <div class="col-12">
                            <div class="is__form__sub-head bg-warning">
                                <div class="is__form__sub-head--title">
                                <div class="form-group">
                                                <div class="checkbox pull-left">
                                                    <label>
                                                        <input id="accept" name="accept" value="1" type="checkbox" required>
                                                        <span for="">I hereby declare that the details furnished above are true and correct to the best of my knowledge</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>    
                    <button type="submit" class='button button--right-res-full button--small button--radius blue'>Final Submit</button>                    
                </div>
            <?php endif;?>
        </div>
    </div>
   
</section>
<?php if ($isActionReview && $model->form_step != SubjectExpertForm::FORM_STEP_4): ?>
<?php ActiveForm::end(); ?>
<?php endif;?>



