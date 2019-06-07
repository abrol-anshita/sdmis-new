<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;
use common\models\Student;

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
                    if (Student::isOndemandEligible(Yii::$app->student->identity->id)) { ?>
                        <div class="is__review-section highlighted--link">
                            <?php 
                            if(!empty($studentExamCentes)):
                                echo $this->render('partials/_exam-rebook-list.php', ['studentExamCentes' => $studentExamCentes, 'studentSubjectsResult' => $studentSubjectsResult]);
                            endif;
                            if (!empty($existingSubject)): 
//                                echo $this->render('partials/_exam-existing-subject-list.php', ['existingSubject' => $existingSubject, 'studentSubjectsResult' => $studentSubjectsResult]);
                            endif;
                            if(!empty($studentSubject)):
                                echo $this->render('partials/_exam-book-list.php', ['studentSubject' => $studentSubject, 'studentSubjectsResult' => $studentSubjectsResult]);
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
