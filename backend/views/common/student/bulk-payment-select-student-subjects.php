<?php

use yii\helpers\Html;
use yii\helpers\Url;
use common\models\Student;
use yii\bootstrap\ActiveForm;
use common\models\StudentFee;
use common\models\AccountHead;
use common\models\caching\ModelCache;

$studentModels = Student::findByKeys(['inIds' => $students, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT, 'resultCount' => ModelCache::RETURN_ALL]);

$form = ActiveForm::begin([
            'id' => 'BulkPaymentExamFeeForm',
            'action' => Url::toRoute(Yii::$app->controller->id . '/bulk-payment-exam-fee'),
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<?php if (count($studentModels) > 0): ?>
    <section class="widget__wrapper">
        <div class="is__review-container">
            <div class="fullwidth">
                <a class="button blue pull-right small" href="<?= Yii::$app->request->referrer; ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            </div>
            <div class="is__review-section has-margin-top-20">
                <div class="is__review-section--title"><span class="text">Student Details</span></div>
                <div class="table__structure">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student Name</th>
                                    <th>Course</th>
                                    <th>Subjects</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $totalFee = 0;
                                foreach ($studentModels as $key => $studentModel):
                                    $examSubjects = $studentAllEligibleSubjectsArr[$studentModel->id];
                                    ?>
                                    <tr>
                                        <td><?= ++$key; ?></td>
                                        <td><?= $studentModel->name; ?></td>
                                        <td><?= $studentModel->courseCode->name; ?></td>
                                        <td>
                                            <?php if (!empty($examSubjects)): ?>
                                                <?php $i=0; foreach ($examSubjects as $subjectCode => $subjectName): ?>
                                                    <div class="checkbox pull-left">
                                                        <label>
                                                            <input class="checkbox__subject" name="students[<?=$studentModel->id?>][<?=$i++?>]" id="<?= 'checkBoxSubject-' . $subjectCode; ?>" value="<?= $subjectCode; ?>" type="checkbox" <?= in_array($key, $examSubjects) ? 'checked' : '' ?>>
                                                            <span for="subject"><?= $subjectName ?></span>
                                                        </label>&emsp;
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="is__review-section">
                <div class="row">
                    <div class="col-md-12 col-xs-12">
                        <div class="form-group">
                            <div class="grouping equal-button grouping__leftAligned">
                                <?= Html::submitButton('Submit', ['class' => 'button button--right-res-full small button--radius blue duplicate-document-submit', 'id' => 'payNow', 'confirm' => 'Are you Sure']) ?>
                                <a href="<?= Yii::$app->request->referrer; ?>" class="button grey small">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php else: throw new \components\exceptions\AppException('No Exam fee pending found for these students');  endif; ?>
<?php ActiveForm::end(); ?>