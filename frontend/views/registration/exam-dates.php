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
                            <?php 
                            if(!empty($studentExamCentes)):
                                echo $this->render('partials/_exam-rebook-list.php', ['studentExamCentes' => $studentExamCentes]);
                            endif;
                            if (!empty($existingSubject)): 
                                echo $this->render('partials/_exam-existing-subject-list.php', ['existingSubject' => $existingSubject]);
                            endif;
                            if(!empty($studentSubject)):
                                echo $this->render('partials/_exam-book-list.php', ['studentSubject' => $studentSubject]);
                            endif;
                            ?>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
