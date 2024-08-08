<?php

use yii\bootstrap\ActiveForm;
use yii\helpers\Html;
use common\models\Student;
use yii\helpers\Url;

$this->title = 'Recheck/Re-evaluation Submission';
$this->registerJs('ExamFeeController.resetRecheckSubject();');

if(!empty($type) && $type == Student::PE_RECHECK_REGISRTATION){
    $resetUrl = Url::toRoute(['/home/reset-public-exam-recheck', 'guid' => $studentModel->guid]);
}else{
    $resetUrl = Url::toRoute(['/home/reset-recheck', 'guid' => $studentModel->guid]);
}
?>
<?php
$form = ActiveForm::begin([
            'id' => 'recheckSubjectForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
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
                                    <div class="inner__wrapper__head text-center">Recheck/Re-evaluation Submission</div>
                                    <div class="inner__wrapper__main">
                                        <div class="page__head m-0 mb-4">
                                            <div class="page__head-detail">
                                                <span>Enrollment No: <strong><?= !empty($studentModel->enrollment_no) ? $studentModel->enrollment_no : '' ?></strong></span> 
                                            </div>
                                        </div> 
                                        <div class="data--table">
                                            <table class="table table-bordered table-responsive"> 
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 30%;"><strong>Name of Candidate</strong></td>  
                                                        <td style="width: 70%;"><?= $studentModel->name; ?></td>  
                                                    </tr> 
                                                    <tr>
                                                        <td><strong>Father's Name</strong></td>  
                                                        <td><?= $studentModel->father_name; ?></td>  
                                                    </tr> 
                                                    <tr>
                                                        <td><strong>Mother's Name</strong></td>  
                                                        <td><?= $studentModel->mother_name; ?></td>  
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="is__accordion">
                                            <div id="accordion">
                                                <div class="card">
                                                    <div class="card-header is__accordion__header is__accordion__header--noIcon">
                                                        <h5 class="mb-0">
                                                            <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"> 
                                                                <span class="is__accordion__header--title">Fill below details</span>
                                                            </button>
                                                        </h5>
                                                    </div>
                                                    <div class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                                                        <div class="card-body">
                                                            <div class="is__form white--bg">
                                                                <div class="row mt-3">
                                                                    <div class="is__form--head">
                                                                        Choose Subjects (Please click against the radio button for the subject you want to apply for recheck or re-evaluation)
                                                                    </div>
                                                                </div>
                                                                <div class="row"> 
                                                                    <div class="col-12 col-md-12"> 
                                                                        <div class="exam-wrapper__details--result">
                                                                            <div class="table-responsive">
                                                                                <table class="table table-bordered table-striped">
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th>Subject Code</th>
                                                                                            <th>Subject Name</th>
                                                                                            <th>Theory</th>
                                                                                            <th>Practical</th>
                                                                                            <th>TMA</th>
                                                                                            <th>Total</th>
                                                                                            <th>Result</th>
                                                                                            <th>Recheck</th>
                                                                                            <!-- </?php if ($studentModel->course_code == common\models\Course::SENIOR_SECONDARY): ?> -->
                                                                                                <th>Re-evaluation</th>
                                                                                            <!-- </?php endif; ?> -->
                                                                                            
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        <?php if ($result['OLSUB1'] > 0 && $result['stat_sub1'] == 1): ?>
                                                                                            <tr>
                                                                                                <td><?= Html::encode($result['OLSUB1']) ?></td>
                                                                                                <td><?= Html::encode($result['SUBNAME1']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TH1']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['PR1']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TMA1']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['OLTOT1']) ?></td>
                                                                                                <td><?= Html::encode($result['OLRES1']) ?></td>
                                                                                                <?php if(!in_array($result['OLSUB1'], $paidSubjects)):  ?>
                                                                                                    <td>
                                                                                                        <label class="custom-radio pull-left">
                                                                                                            <input class="recheck" id="<?= "recheck{$result['OLSUB1']}" ?>" name="<?= "type[{$result['OLSUB1']}]" ?>" value="<?= common\models\StudentRecheckSubject::TYPE_RECHECK ?>" type="radio" 
                                                                                                                   <?= !empty($recheckSubjects[$result['OLSUB1']]) && $recheckSubjects[$result['OLSUB1']] == common\models\StudentRecheckSubject::TYPE_RECHECK ? 'checked ="checked"' : '' ?>>
                                                                                                            <span for="<?= "recheck{$result['OLSUB1']}" ?>"></span>
                                                                                                        </label>
                                                                                                    </td>
                                                                                                    <!-- </?php if ($studentModel->course_code == common\models\Course::SENIOR_SECONDARY): ?> -->
                                                                                                        <td>
                                                                                                            <label class="custom-radio pull-left">
                                                                                                                <input class="reval" id="<?= "reval{$result['OLSUB1']}" ?>" name="<?= "type[{$result['OLSUB1']}]" ?>" value="<?= common\models\StudentRecheckSubject::TYPE_REVALUATE ?>" type="radio" 
                                                                                                                       <?= !empty($recheckSubjects[$result['OLSUB1']]) && $recheckSubjects[$result['OLSUB1']] == common\models\StudentRecheckSubject::TYPE_REVALUATE ? 'checked ="checked"' : '' ?>>
                                                                                                                <span for="<?= "reval{$result['OLSUB1']}" ?>"></span>
                                                                                                            </label>
                                                                                                        </td>
                                                                                                    <!-- </?php endif; ?> -->
                                                                                                <?php endif; ?>    
                                                                                            </tr>
                                                                                        <?php endif; ?>
                                                                                        <?php if ($result['OLSUB2'] > 0 && $result['stat_sub2'] == 1): ?>
                                                                                            <tr>
                                                                                                <td><?= Html::encode($result['OLSUB2']) ?></td>
                                                                                                <td><?= Html::encode($result['SUBNAME2']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TH2']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['PR2']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TMA2']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['OLTOT2']) ?></td>
                                                                                                <td><?= Html::encode($result['OLRES2']) ?></td>
                                                                                                <?php if(!in_array($result['OLSUB2'], $paidSubjects)):  ?>
                                                                                                    <td>
                                                                                                        <label class="custom-radio pull-left">
                                                                                                            <input class="recheck" id="<?= "recheck{$result['OLSUB2']}" ?>" name="<?= "type[{$result['OLSUB2']}]" ?>" value="<?= common\models\StudentRecheckSubject::TYPE_RECHECK ?>" type="radio" 
                                                                                                                   <?= !empty($recheckSubjects[$result['OLSUB2']]) && $recheckSubjects[$result['OLSUB2']] == common\models\StudentRecheckSubject::TYPE_RECHECK ? 'checked ="checked"' : '' ?>>
                                                                                                            <span for="<?= "recheck{$result['OLSUB2']}" ?>"></span>
                                                                                                        </label>
                                                                                                    </td>
                                                                                                    <!-- </?php if ($studentModel->course_code == common\models\Course::SENIOR_SECONDARY): ?> -->
                                                                                                        <td>
                                                                                                            <label class="custom-radio pull-left">
                                                                                                                <input class="reval" id="<?= "reval{$result['OLSUB2']}" ?>" name="<?= "type[{$result['OLSUB2']}]" ?>" value="<?= common\models\StudentRecheckSubject::TYPE_REVALUATE ?>" type="radio" 
                                                                                                                       <?= !empty($recheckSubjects[$result['OLSUB2']]) && $recheckSubjects[$result['OLSUB2']] == common\models\StudentRecheckSubject::TYPE_REVALUATE ? 'checked ="checked"' : '' ?>>
                                                                                                                <span for="<?= "reval{$result['OLSUB2']}" ?>"></span>
                                                                                                            </label>
                                                                                                        </td>
                                                                                                    <!-- </?php endif; ?> -->
                                                                                                <?php endif; ?>

                                                                                            </tr>
                                                                                        <?php endif; ?>
                                                                                        <?php if ($result['OLSUB3'] > 0 && $result['stat_sub3'] == 1): ?>
                                                                                            <tr>
                                                                                                <td><?= Html::encode($result['OLSUB3']) ?></td>
                                                                                                <td><?= Html::encode($result['SUBNAME3']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TH3']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['PR3']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TMA3']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['OLTOT3']) ?></td>
                                                                                                <td><?= Html::encode($result['OLRES3']) ?></td>
                                                                                                <?php if(!in_array($result['OLSUB3'], $paidSubjects)):  ?>
                                                                                                    <td>
                                                                                                        <label class="custom-radio pull-left">
                                                                                                            <input class="recheck" id="<?= "recheck{$result['OLSUB3']}" ?>" name="<?= "type[{$result['OLSUB3']}]" ?>" value="<?= common\models\StudentRecheckSubject::TYPE_RECHECK ?>" type="radio" 
                                                                                                                   <?= !empty($recheckSubjects[$result['OLSUB3']]) && $recheckSubjects[$result['OLSUB3']] == common\models\StudentRecheckSubject::TYPE_RECHECK ? 'checked ="checked"' : '' ?>>
                                                                                                            <span for="<?= "recheck{$result['OLSUB3']}" ?>"></span>
                                                                                                        </label>
                                                                                                    </td>
                                                                                                    <!-- </?php if ($studentModel->course_code == common\models\Course::SENIOR_SECONDARY): ?> -->
                                                                                                        <td>
                                                                                                            <label class="custom-radio pull-left">
                                                                                                                <input class="reval" id="<?= "reval{$result['OLSUB3']}" ?>" name="<?= "type[{$result['OLSUB3']}]" ?>" value="<?= common\models\StudentRecheckSubject::TYPE_REVALUATE ?>" type="radio" 
                                                                                                                       <?= !empty($recheckSubjects[$result['OLSUB3']]) && $recheckSubjects[$result['OLSUB3']] == common\models\StudentRecheckSubject::TYPE_REVALUATE ? 'checked ="checked"' : '' ?>>
                                                                                                                <span for="<?= "reval{$result['OLSUB3']}" ?>"></span>
                                                                                                            </label>
                                                                                                        </td>
                                                                                                    <!-- </?php endif; ?> -->
                                                                                                <?php endif; ?>

                                                                                            </tr>
                                                                                        <?php endif; ?>
                                                                                        <?php if ($result['OLSUB4'] > 0 && $result['stat_sub4'] == 1): ?>
                                                                                            <tr>
                                                                                                <td><?= Html::encode($result['OLSUB4']) ?></td>
                                                                                                <td><?= Html::encode($result['SUBNAME4']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TH4']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['PR4']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TMA4']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['OLTOT4']) ?></td>
                                                                                                <td><?= Html::encode($result['OLRES4']) ?></td>
                                                                                                <?php if(!in_array($result['OLSUB4'], $paidSubjects)):  ?>
                                                                                                    <td>
                                                                                                        <label class="custom-radio pull-left">
                                                                                                            <input class="recheck" id="<?= "recheck{$result['OLSUB4']}" ?>" name="<?= "type[{$result['OLSUB4']}]" ?>" value="<?= common\models\StudentRecheckSubject::TYPE_RECHECK ?>" type="radio" 
                                                                                                                   <?= !empty($recheckSubjects[$result['OLSUB4']]) && $recheckSubjects[$result['OLSUB4']] == common\models\StudentRecheckSubject::TYPE_RECHECK ? 'checked ="checked"' : '' ?>>
                                                                                                            <span for="<?= "recheck{$result['OLSUB4']}" ?>"></span>
                                                                                                        </label>
                                                                                                    </td>
                                                                                                    <!-- </?php if ($studentModel->course_code == common\models\Course::SENIOR_SECONDARY): ?> -->
                                                                                                        <td>
                                                                                                            <label class="custom-radio pull-left">
                                                                                                                <input class="reval" id="<?= "reval{$result['OLSUB4']}" ?>" name="<?= "type[{$result['OLSUB4']}]" ?>" value="<?= common\models\StudentRecheckSubject::TYPE_REVALUATE ?>" type="radio" 
                                                                                                                       <?= !empty($recheckSubjects[$result['OLSUB4']]) && $recheckSubjects[$result['OLSUB4']] == common\models\StudentRecheckSubject::TYPE_REVALUATE ? 'checked ="checked"' : '' ?>>
                                                                                                                <span for="<?= "reval{$result['OLSUB4']}" ?>"></span>
                                                                                                            </label>
                                                                                                        </td>
                                                                                                    <!-- </?php endif; ?> -->
                                                                                                <?php endif; ?>

                                                                                            </tr>
                                                                                        <?php endif; ?>
                                                                                        <?php if ($result['OLSUB5'] > 0 && $result['stat_sub5'] == 1): ?>
                                                                                            <tr>
                                                                                                <td><?= Html::encode($result['OLSUB5']) ?></td>
                                                                                                <td><?= Html::encode($result['SUBNAME5']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TH5']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['PR5']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TMA5']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['OLTOT5']) ?></td>
                                                                                                <td><?= Html::encode($result['OLRES5']) ?></td>
                                                                                                <?php if(!in_array($result['OLSUB5'], $paidSubjects)):  ?>
                                                                                                    <td>
                                                                                                        <label class="custom-radio pull-left">
                                                                                                            <input class="recheck" id="<?= "recheck{$result['OLSUB5']}" ?>" name="<?= "type[{$result['OLSUB5']}]" ?>" value="<?= common\models\StudentRecheckSubject::TYPE_RECHECK ?>" type="radio" 
                                                                                                                   <?= !empty($recheckSubjects[$result['OLSUB5']]) && $recheckSubjects[$result['OLSUB5']] == common\models\StudentRecheckSubject::TYPE_RECHECK ? 'checked ="checked"' : '' ?>>
                                                                                                            <span for="<?= "recheck{$result['OLSUB5']}" ?>"></span>
                                                                                                        </label>
                                                                                                    </td>
                                                                                                    <!-- </?php if ($studentModel->course_code == common\models\Course::SENIOR_SECONDARY): ?> -->
                                                                                                        <td>
                                                                                                            <label class="custom-radio pull-left">
                                                                                                                <input class="reval" id="<?= "reval{$result['OLSUB5']}" ?>" name="<?= "type[{$result['OLSUB5']}]" ?>" value="<?= common\models\StudentRecheckSubject::TYPE_REVALUATE ?>" type="radio" 
                                                                                                                       <?= !empty($recheckSubjects[$result['OLSUB5']]) && $recheckSubjects[$result['OLSUB5']] == common\models\StudentRecheckSubject::TYPE_REVALUATE ? 'checked ="checked"' : '' ?>>
                                                                                                                <span for="<?= "reval{$result['OLSUB5']}" ?>"></span>
                                                                                                            </label>
                                                                                                        </td>
                                                                                                    <!-- </?php endif; ?> -->
                                                                                                <?php endif; ?>

                                                                                            </tr>
                                                                                        <?php endif; ?>
                                                                                        <?php if ($result['OLSUB6'] > 0 && $result['stat_sub6'] == 1): ?>
                                                                                            <tr>
                                                                                                <td><?= Html::encode($result['OLSUB6']) ?></td>
                                                                                                <td><?= Html::encode($result['SUBNAME6']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TH6']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['PR6']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TMA6']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['OLTOT6']) ?></td>
                                                                                                <td><?= Html::encode($result['OLRES6']) ?></td>
                                                                                                <?php if(!in_array($result['OLSUB6'], $paidSubjects)):  ?>
                                                                                                    <td>
                                                                                                        <label class="custom-radio pull-left">
                                                                                                            <input class="recheck" id="<?= "recheck{$result['OLSUB6']}" ?>" name="<?= "type[{$result['OLSUB6']}]" ?>" value="<?= common\models\StudentRecheckSubject::TYPE_RECHECK ?>" type="radio" 
                                                                                                                   <?= !empty($recheckSubjects[$result['OLSUB6']]) && $recheckSubjects[$result['OLSUB6']] == common\models\StudentRecheckSubject::TYPE_RECHECK ? 'checked ="checked"' : '' ?>>
                                                                                                            <span for="<?= "recheck{$result['OLSUB6']}" ?>"></span>
                                                                                                        </label>
                                                                                                    </td>
                                                                                                    <!-- </?php if ($studentModel->course_code == common\models\Course::SENIOR_SECONDARY): ?> -->
                                                                                                        <td>
                                                                                                            <label class="custom-radio pull-left">
                                                                                                                <input class="reval" id="<?= "reval{$result['OLSUB6']}" ?>" name="<?= "type[{$result['OLSUB6']}]" ?>" value="<?= common\models\StudentRecheckSubject::TYPE_REVALUATE ?>" type="radio" 
                                                                                                                       <?= !empty($recheckSubjects[$result['OLSUB6']]) && $recheckSubjects[$result['OLSUB6']] == common\models\StudentRecheckSubject::TYPE_REVALUATE ? 'checked ="checked"' : '' ?>>
                                                                                                                <span for="<?= "reval{$result['OLSUB6']}" ?>"></span>
                                                                                                            </label>
                                                                                                        </td>
                                                                                                    <!-- </?php endif; ?> -->
                                                                                                <?php endif; ?>

                                                                                            </tr>
                                                                                        <?php endif; ?>
                                                                                        <?php if ($result['OLSUB7'] > 0 && $result['stat_sub7'] == 1): ?>
                                                                                            <tr>
                                                                                                <td><?= Html::encode($result['OLSUB7']) ?></td>
                                                                                                <td><?= Html::encode($result['SUBNAME7']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TH7']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['PR7']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TMA7']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['OLTOT7']) ?></td>
                                                                                                <td><?= Html::encode($result['OLRES7']) ?></td>
                                                                                                <?php if(!in_array($result['OLSUB7'], $paidSubjects)):  ?>
                                                                                                    <td>
                                                                                                        <label class="custom-radio pull-left">
                                                                                                            <input class="recheck" id="<?= "recheck{$result['OLSUB7']}" ?>" name="<?= "type[{$result['OLSUB7']}]" ?>" value="<?= common\models\StudentRecheckSubject::TYPE_RECHECK ?>" type="radio" 
                                                                                                                   <?= !empty($recheckSubjects[$result['OLSUB7']]) && $recheckSubjects[$result['OLSUB7']] == common\models\StudentRecheckSubject::TYPE_RECHECK ? 'checked ="checked"' : '' ?>>
                                                                                                            <span for="<?= "recheck{$result['OLSUB7']}" ?>"></span>
                                                                                                        </label>
                                                                                                    </td>
                                                                                                    <!-- </?php if ($studentModel->course_code == common\models\Course::SENIOR_SECONDARY): ?> -->
                                                                                                        <td>
                                                                                                            <label class="custom-radio pull-left">
                                                                                                                <input class="reval" id="<?= "reval{$result['OLSUB7']}" ?>" name="<?= "type[{$result['OLSUB7']}]" ?>" value="<?= common\models\StudentRecheckSubject::TYPE_REVALUATE ?>" type="radio" 
                                                                                                                       <?= !empty($recheckSubjects[$result['OLSUB7']]) && $recheckSubjects[$result['OLSUB7']] == common\models\StudentRecheckSubject::TYPE_REVALUATE ? 'checked ="checked"' : '' ?>>
                                                                                                                <span for="<?= "reval{$result['OLSUB7']}" ?>"></span>
                                                                                                            </label>
                                                                                                        </td>
                                                                                                    <!-- </?php endif; ?> -->
                                                                                                <?php endif; ?>

                                                                                            </tr>
                                                                                        <?php endif; ?>
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                        </div>                                     
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-12"> 
                                                                        <div class="is__button__container is__button__container--right">
                                                                            <a id="recheck-reset" class="button button--right-res-full button--small button--radius blue" name="button" href="javascript:;" data-url ="<?= $resetUrl; ?>" data-guid="<?= $studentModel['guid']; ?>">Reset</a>                                                
                                                                            <button type="submit" class="button button--right-res-full button--small button--radius blue" name="button">Submit</button>                                            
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
                    </div> 
                </div>   
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>