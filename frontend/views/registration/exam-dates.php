<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'ReviewDetailForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="is__list-section">
                <div class="is__section-head d2"><span class="fa fa-eye"></span>Exam Dates</div>
                <div class="is__review-container">

                    <?php 
                    if (\yii\helpers\ArrayHelper::isIn(Yii::$app->student->identity->stream_code, [\common\models\Stream::STREAM_3CODE, \common\models\Stream::STREAM_4CODE])) { ?>
                        <div class="is__review-section highlighted--link">
                            <?php if (!empty($studentExamCentes)) { 
                                
                                $rebook = [];
                            ?>
                                <?php foreach ($studentExamCentes as $examCenter): ?>
                                    <div class="is__review-section--title"><span class="text">Exam Center: <?= $examCenter['name'] ?></span> 
                                        
                                        <?php
                                            $rebookFlag = TRUE;
                                            foreach ($studentExamCentes as $checkRebook){
                                                if($examCenter['subject_code'] == $checkRebook['subject_code'] && strtotime($checkRebook['proposed_date']) > strtotime($examCenter['proposed_date'])) {
                                                    $rebookFlag = FALSE;
                                                }
                                            }
                                        ?>
                                        <?php if(empty($examCenter['confirm_date']) || ($rebookFlag && strtotime($examCenter['confirm_date']) < strtotime(date('Y-m-d')))): ?>
                                            <a class="icon" title="<?= (!empty($examCenter['confirm_date'])) ? 'Re-Book this subject' : 'Confirm Date' ?>" href="<?= Url::toRoute(['book-exam-date', 'subjectCode' => $examCenter['subject_code']]) ?>"><?= (!empty($examCenter['confirm_date'])) ? 'Re-Book Subject' : 'Confirm Date' ?></a>
                                        <?php endif; 
                                        
                                            $rebookText = (in_array($examCenter['subject_code'], $rebook)) ? ' (Re-appear)' : '';

                                            if((!empty($examCenter['confirm_date']))) {
                                                $rebook[$examCenter['subject_code']] = $examCenter['subject_code'];
                                            }
                                        ?>
                                    </div>
                                    <ul class="is__review-section__list">  
                                        <li class="third">
                                            <span class="is__review-section__list--field">Subject</span>
                                            <span class="is__review-section__list--detail"><?= $examCenter['subject_code'] ?> - <?= $examCenter['subjectName'] ?></span>
                                        </li>
                                        <li class="third">
                                            <span class="is__review-section__list--field">Proposed Date</span>
                                            <span class="is__review-section__list--detail"><?= date('d-M-Y', strtotime($examCenter['proposed_date'])) ?></span>
                                        </li>
                                        <li class="third">
                                            <span class="is__review-section__list--field">Confirmed Date</span>
                                            <span class="is__review-section__list--detail"><?= (!empty($examCenter['confirm_date'])) ?  date('d-M-Y', strtotime($examCenter['confirm_date'])).$rebookText : 'Not-Confirmed' ?></span>
                                        </li>
                                    </ul>
                                <?php endforeach; ?>
                                <?php foreach ($existingSubject as $subjectCode => $subjectName): ?>
                                    <div class="is__review-section--title"><span class="text">Exam Center: </span> 
                                        <a class="icon" title="Re-Book this subject" href="<?= Url::toRoute(['book-exam-date', 'subjectCode' =>  $subjectCode]) ?>">Re-Book Subject</a>
                                    </div>
                                    <ul class="is__review-section__list">  
                                        <li class="third">
                                            <span class="is__review-section__list--field">Subject</span>
                                            <span class="is__review-section__list--detail"><?= $subjectName ?></span>
                                        </li>
                                        <li class="third">
                                            <span class="is__review-section__list--field">Proposed Date</span>
                                            <span class="is__review-section__list--detail">Not-Confirmed</span>
                                        </li>
                                        <li class="third">
                                            <span class="is__review-section__list--field">Confirmed Date</span>
                                            <span class="is__review-section__list--detail">Not-Confirmed</span>
                                        </li>
                                    </ul>
                                <?php endforeach; ?>
                            <?php } 
                                else {
                                    echo 'There is not exam available';
                                }
                            ?>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
