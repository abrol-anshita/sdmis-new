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

                    <?php if (Yii::$app->student->identity->stream_code >= 3) { ?>
                        <div class="is__review-section">
                            <?php if (!empty($studentExamCentes)) { 
                                
                                $rebook = [];
                            ?>
                                <?php foreach ($studentExamCentes as $examCenter): ?>
                                    <div class="is__review-section--title"><span class="text">Exam Center: <?= $examCenter['name'] ?></span> 

                                        <?php if(empty($examCenter['confirm_date']) || (!ArrayHelper::isIn($examCenter['subject_code'], $rebook) && strtotime($examCenter['confirm_date']) < strtotime(date('Y-m-d')))): ?>
                                            <a class="icon" title="<?= (!empty($examCenter['confirm_date'])) ? 'Re-appear' : 'Confirm' ?>" href="<?= Url::toRoute(['book-exam-date', 'subjectCode' => $examCenter['subject_code']]) ?>"><span class="fa fa-<?= (!empty($examCenter['confirm_date'])) ? 'refresh' : 'check-circle' ?>"></span></a>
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
                            <?php } ?>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
