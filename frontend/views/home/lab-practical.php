<?php

use yii\helpers\Html;
use common\models\Course;
use common\models\Medium;
use common\models\Subject;

$courses = Course::getCourseDropdown();
$mediums = Medium::getStudyMediumDropdown();
$subject = Subject::getSubjectDropdown(null, [
            'tradeIsNull' => true,
            'isSecSrSecOnly'=>TRUE,
            'isPractical'=> 1
        ]);

$this->registerJs("RegistrationController.getLabSubject()");

$this->title = 'Lab Practical';
?>
<?= $this->render('@common/views/google-re-captcha/google-re-captcha.php') ?>
<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'LabPracticalForm',
            'action' => \yii\helpers\Url::toRoute(['home/lab-practical']),
            'method' => 'GET',
            'class' => 'js-google-re-captcha'
        ]);
?>
<div class="page-bodySection">
    <div class="student-dashboard">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="student-dashboard__content">
                        <div class="inner__wrapper static__inner">
                            <div class="row">
                                <div class="col-12">
                                    <div class="inner__wrapper__head text-center"> Lab Practical </div>
                                    <div class="inner__wrapper__main">
                                        <div class="row">
                                            <div class="col-12 col-md-3">
                                                <?=
                                                        $form->field($model, 'course_code', [
                                                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                            'options' => ['class' => 'form-group'],
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList(\common\models\Course::getCourseDropdown(), ['class' => 'chzn-search course_code chznSearchSingle', 'prompt' => 'Select Course'])
                                                        ->label('<span class="is__form__label--title">Course</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <?=
                                                        $form->field($model, 'medium_code', [
                                                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                            'options' => ['class' => 'form-group'],
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList($mediums, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Medium'])
                                                        ->label('<span class="is__form__label--title">Medium</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <?=
                                                        $form->field($model, 'subject_code', [
                                                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                            'options' => ['class' => 'form-group'],
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList($subject, ['class' => 'chzn-search chznSearchSingle subject_code', 'prompt' => 'Select Subject'])
                                                        ->label('<span class="is__form__label--title">Subject</span>');
                                                ?>
                                            </div>
                                           <!-- <div class="col-12 col-md-3">
                                                <?php 
//                                                        $form->field($model, 'is_chapter', [
//                                                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
//                                                            'options' => ['class' => 'form-group'],
//                                                            'labelOptions' => ['class' => 'is__form__label']])
//                                                        ->dropDownList($model->getChapters(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Chapter'])
//                                                        ->label('<span class="is__form__label--title">Is Chapter</span>');
                                                ?>
                                            </div>-->
                                        
                                        
                                            
                                               <div class="col-12 col-md-3"> 
                                                <?=
                                                        $form->field($model, 'title', [
                                                            'template' => "{label}\n {input}\n {hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Search By Title'])
                                                        ->label('<span class="is__form__label--title">Title</span>');
                                                ?>
                                            
                                        </div>
                                           <!-- recaptcha-token -->
                                            <?php echo Html::activeHiddenInput($model, 'google_recapcha_response',['id' => 'google_recapcha_response']) ?>

                                            <div class="col-12 col-md-6 mt-lg-4">
                                                <div class="is__button__container is__button__container--right">
                                                    <?= Html::submitButton('Submit', ['class' => 'button button--right-res-full button--small button--radius blue']) ?>
                                                    <?= Html::a('Reset', ['home/lab-practical'], ['class' => 'button button--right-res-full button--small button--radius blue']) ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="stream__data mt-lg-4"> 
                                                    <h4 class="text-center"><strong style="color:#fb4d66;">Course:</strong> <?= !empty($courses[$model->course_code]) ? $courses[$model->course_code] : 'All' ?> /  
                                                        <strong style="color:#fb4d66;">Medium:</strong> <?= !empty($mediums[$model->medium_code]) ? $mediums[$model->medium_code] : 'All' ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="galleryWrap videogallery">
                                                    <?php $records = $dataProvider->getModels(); ?>
                                                    <?php if (!empty($records)): ?>
                                                        <?php foreach ($records as $record): 
                                                            if($record->is_active == \common\models\caching\ModelCache::IS_ACTIVE_YES){
                                                            ?>
                                                            <section class="categoriesBox">
                                                                <h2 class="text-center"><span><?= $record->title; ?></span></h2>
                                                                <figure> 
                                                                    <a <?php if($record->type==1): ?> data-fancybox="" <?php endif; ?> href="<?= $record->url; ?>">
                                                                        <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($record->media->cdn_path) ?>">
                                                                    </a>
                                                                </figure>
                                                                <div class="galleryPostWrap"> <i class="fa fa-calendar"></i> <span class="marqq">Posted Date :</span> <?= date('d-M-Y', $record->created_on); ?> </div>
                                                            </section>
                                                        <?php 
                                                            }
                                                        endforeach; ?>
                                                    <?php endif; ?>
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
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
