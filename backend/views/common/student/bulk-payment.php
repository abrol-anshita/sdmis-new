<?php

use yii\helpers\Html;
use yii\helpers\Url;
use common\models\Student;
use yii\bootstrap\ActiveForm;
use common\models\StudentFee;
use common\models\AccountHead;
use common\models\caching\ModelCache;

$currencySign = Yii::$app->user->isForeignStudyCenter() ? Student::currencySign(Student::ADMISSION_TYPE_FOREIGN) : Student::currencySign(Student::ADMISSION_TYPE_DOMESTIC);
?>

<?php
$studentFeeModels = StudentFee::findByAccountHeadCode(AccountHead::TYPE_REGISTRATION, [
            'studentId' => $students,
            'payStatus' => StudentFee::STATUS_UNPAID,
            'resultCount' => ModelCache::RETURN_ALL,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
?>
<?php
$form = ActiveForm::begin([
            'id' => 'ReviewDetailForm',
            'action' => Url::toRoute('payment/payu/bulk-payment'),
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<?php if (!empty($studentFeeModels)): ?>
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
                                    <th class="text-right">Registration Fee</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $totalFee = 0;
                                foreach ($studentFeeModels as $key => $studentFeeModel):
                                    $totalFee += $studentFeeModel->total_fee;
                                    ?>
                                    <tr>
                                        <td><?= ++$key; ?></td>
                                        <td><?= $studentFeeModel->student->name; ?></td>
                                        <td><?= $studentFeeModel->student->courseCode->name; ?></td>
                                        <td class="text-right"><?= $currencySign . $studentFeeModel->total_fee; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <td><?= ++$key; ?></td>
                                    <td colspan="2"><strong>Total Fees</strong></td>
                                    <td class="text-right">
                                        <?= $currencySign . number_format((float) $totalFee, 2, '.', ''); ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="is__review-section">
                <div>
                    <div class=" bg-warning">
                        <div class="is__form__sub-head--title has-margin-bottom-10 has-margin-top-30">
                            Note: These are payment gateways, you can select from multiple banks and multiple mode of payments(Debit Card, Credit Card, Net Banking etc) after selecting one from these payment gateways.
                        </div>
                    </div>
                </div>
                <?php if(Yii::$app->user->isForeignStudyCenter()): ?>
                    <?= $this->render('@backend/views/common/student/partials/payment/_foreign-gateway');?>
                
                <?php else:?>
                    <?= $this->render('@backend/views/common/student/partials/payment/_domestic-gateway');?>
                
                <?php endif;?>
                
                <div class="row">
                    <div class="col-md-12 col-xs-12">
                        <div class="form-group">
                            <div class="grouping equal-button grouping__leftAligned">
                                <?= Html::hiddenInput('students', implode(',', $students), []) ?>
                                <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full small button--radius blue duplicate-document-submit', 'id' => 'payNow', 'confirm' => 'Are you Sure']) ?>
                                <a href="<?= Yii::$app->request->referrer; ?>" class="button grey small">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php ActiveForm::end(); ?>




