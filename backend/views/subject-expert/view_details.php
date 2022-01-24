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
<section class="widget__wrapper">
    <div class="is__review-container">
        <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?>        
            <div class="fullwidth">
                <a class="button blue pull-right small" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            </div> 
        <?php endif; ?>       
        <div class="is__review-section has-margin-top-20">        
            <div class="is__review-section--title has-margin-top-10">
                <span class="text">Basic Details </span>
                <a class="icon" href="<?=Url::toRoute(['subject-expert/basic-details', 'guid' => $model->guid])?>"><span class="fa fa-pencil"></span></a>
            </div> 
            <ul class="is__review-section__list">
                <li>
                    <span class="is__review-section__list--field">Applying For</span>
                    <span class="is__review-section__list--detail">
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
                    </span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Name</span>
                    <span class="is__review-section__list--detail"><?= strtoupper($model->name) ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Application No</span>
                    <span class="is__review-section__list--detail"><?= !empty($model->application_no) ? $model->application_no : "-"; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Date Of Birth</span>
                    <span class="is__review-section__list--detail"><?= date('d-m-Y', strtotime($model->date_of_birth)) ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Gender</span>
                    <span class="is__review-section__list--detail"><?= $genderArr[$model->gender]; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Mobile</span>
                    <span class="is__review-section__list--detail"> <?= $model->user->mobile; ?></span>
                </li>                
                <li>
                    <span class="is__review-section__list--field">Email</span>
                    <span class="is__review-section__list--detail">
                        <?= \components\Helper::emailMasking($model->user->email); ?>
                    </span>
                </li>                
                <li>
                    <span class="is__review-section__list--field">Designation</span>
                    <span class="is__review-section__list--detail"><?= !empty($model->designation) ? $model->designation : "-"; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Level</span>
                    <span class="is__review-section__list--detail"><?= !empty($model->level) ? Course::getSubjectExpertCourseDropDown()[$model->level] : '' ?></span>
                </li>            
                <li>
                    <span class="is__review-section__list--field">Years Of Experience</span>
                    <span class="is__review-section__list--detail"><?= $model->experience_year; ?></span>
                </li>                
                <li>
                    <span class="is__review-section__list--field">Aadhaar No</span>
                    <span class="is__review-section__list--detail"><?= \components\Helper::mask($model->aadhaar_no); ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Retirement Date</span>
                    <span class="is__review-section__list--detail"><?= !empty($model->retirement_date) ? date('d-m-Y', strtotime($model->retirement_date)) : "-"; ?></span>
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



