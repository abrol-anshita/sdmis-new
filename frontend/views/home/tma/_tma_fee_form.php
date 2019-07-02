<?php

use yii\bootstrap\ActiveForm;
use yii\helpers\Html;

$this->title = 'Apply for TMA';
$this->registerJs('ExamFeeController.selectSubject();');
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
                                    <div class="inner__wrapper__head text-center"><?= $this->title; ?></div>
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
                                                    <?php if (!empty($tmaSubjects)): ?>
                                                        <tr>
                                                            <td><strong>Selected TMA Subjects</strong></td>  
                                                            <td>
                                                                <?php
                                                                foreach ($tmaSubjects as $subject) {
                                                                    echo common\models\Subject::getName($subject)."-".$subject . "<br/> ";
                                                                }
                                                                ?>
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?>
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
                                                                        Choose Subjects (Please click against the checkbox for the subject you want to apply for TMA)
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
                                                                                            <th>TMA</th>
                                                                                            
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        <?php if ($result['OLSUB1'] > 0 && !in_array($result['OLSUB1'], $tmaSubjects)): ?>
                                                                                            <tr>
                                                                                                <td><?= Html::encode($result['OLSUB1']) ?></td>
                                                                                                <td><?= Html::encode($result['SUBNAME1']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TH1']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['PR1']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TMA1']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['OLTOT1']) ?></td>
                                                                                                <td><?= Html::encode($result['OLRES1']) ?></td>
                                                                                                <td>
                                                                                                    <?php $tma1 = trim($result['TMA1']); ?>
                                                                                                    <?php if(!empty($result['TH1']) && (empty($tma1) || $tma1 == 'AB')): ?>
                                                                                                        <div class="form-group section__inline">
                                                                                                            <div class="checkbox pull-left">
                                                                                                                <label>
                                                                                                                    <input class="checkbox__subject" name="TmaFeeForm[subject][]" id="<?= 'checkBoxSubject-' . $result['OLSUB1']; ?>" value="<?= $result['OLSUB1']; ?>" type="checkbox" <?= in_array($result['OLSUB1'], $tmaSubjects) ? 'checked' : '' ?>>
                                                                                                                    <span for="subject"></span>
                                                                                                                </label>
                                                                                                            </div>  
                                                                                                        </div>
                                                                                                    <?php endif;?>
                                                                                                </td>
                                                                                            </tr>
                                                                                        <?php endif; ?>
                                                                                        <?php if ($result['OLSUB2'] > 0 && !in_array($result['OLSUB2'], $tmaSubjects)): ?>
                                                                                            <tr>
                                                                                                <td><?= Html::encode($result['OLSUB2']) ?></td>
                                                                                                <td><?= Html::encode($result['SUBNAME2']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TH2']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['PR2']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TMA2']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['OLTOT2']) ?></td>
                                                                                                <td><?= Html::encode($result['OLRES2']) ?></td>
                                                                                                <td>
                                                                                                    <?php $tma2 = trim($result['TMA2']); ?>
                                                                                                    <?php if(!empty($result['TH2']) && (empty($tma2) || $tma2 == 'AB')): ?>
                                                                                                        <div class="form-group section__inline">
                                                                                                            <div class="checkbox pull-left">
                                                                                                                <label>
                                                                                                                    <input class="checkbox__subject" name="TmaFeeForm[subject][]" id="<?= 'checkBoxSubject-' . $result['OLSUB2']; ?>" value="<?= $result['OLSUB2']; ?>" type="checkbox" <?= in_array($result['OLSUB2'], $tmaSubjects) ? 'checked' : '' ?>>
                                                                                                                    <span for="subject"></span>
                                                                                                                </label>
                                                                                                            </div>  
                                                                                                        </div>
                                                                                                    <?php endif;?>
                                                                                                </td>
                                                                                            </tr>
                                                                                        <?php endif; ?>
                                                                                        <?php if ($result['OLSUB3'] > 0 && !in_array($result['OLSUB3'], $tmaSubjects)): ?>
                                                                                            <tr>
                                                                                                <td><?= Html::encode($result['OLSUB3']) ?></td>
                                                                                                <td><?= Html::encode($result['SUBNAME3']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TH3']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['PR3']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TMA3']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['OLTOT3']) ?></td>
                                                                                                <td><?= Html::encode($result['OLRES3']) ?></td>
                                                                                                <td>
                                                                                                    <?php $tma3 = trim($result['TMA3']); ?>
                                                                                                    <?php if(!empty($result['TH3']) && (empty($tma3) || $tma3 == 'AB')): ?>
                                                                                                        <div class="form-group section__inline">
                                                                                                            <div class="checkbox pull-left">
                                                                                                                <label>
                                                                                                                    <input class="checkbox__subject" name="TmaFeeForm[subject][]" id="<?= 'checkBoxSubject-' . $result['OLSUB3']; ?>" value="<?= $result['OLSUB3']; ?>" type="checkbox" <?= in_array($result['OLSUB3'], $tmaSubjects) ? 'checked' : '' ?>>
                                                                                                                    <span for="subject"></span>
                                                                                                                </label>
                                                                                                            </div>  
                                                                                                        </div>
                                                                                                    <?php endif;?>
                                                                                                </td>
                                                                                            </tr>
                                                                                        <?php endif; ?>
                                                                                        <?php if ($result['OLSUB4'] > 0 && !in_array($result['OLSUB4'], $tmaSubjects)): ?>
                                                                                            <tr>
                                                                                                <td><?= Html::encode($result['OLSUB4']) ?></td>
                                                                                                <td><?= Html::encode($result['SUBNAME4']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TH4']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['PR4']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TMA4']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['OLTOT4']) ?></td>
                                                                                                <td><?= Html::encode($result['OLRES4']) ?></td>
                                                                                                <td>
                                                                                                    <?php $tma4 = trim($result['TMA4']); ?>
                                                                                                    <?php if(!empty($result['TH4']) && (empty($tma4) || $tma4 == 'AB')): ?>
                                                                                                        <div class="form-group section__inline">
                                                                                                            <div class="checkbox pull-left">
                                                                                                                <label>
                                                                                                                    <input class="checkbox__subject" name="TmaFeeForm[subject][]" id="<?= 'checkBoxSubject-' . $result['OLSUB4']; ?>" value="<?= $result['OLSUB4']; ?>" type="checkbox" <?= in_array($result['OLSUB4'], $tmaSubjects) ? 'checked' : '' ?>>
                                                                                                                    <span for="subject"></span>
                                                                                                                </label>
                                                                                                            </div>  
                                                                                                        </div>
                                                                                                    <?php endif;?>
                                                                                                </td>
                                                                                            </tr>
                                                                                        <?php endif; ?>
                                                                                        <?php if ($result['OLSUB5'] > 0 && !in_array($result['OLSUB5'], $tmaSubjects)): ?>
                                                                                            <tr>
                                                                                                <td><?= Html::encode($result['OLSUB5']) ?></td>
                                                                                                <td><?= Html::encode($result['SUBNAME5']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TH5']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['PR5']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TMA5']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['OLTOT5']) ?></td>
                                                                                                <td><?= Html::encode($result['OLRES5']) ?></td>
                                                                                                <td>
                                                                                                    <?php $tma5 = trim($result['TMA5']); ?>
                                                                                                    <?php if(!empty($result['TH5']) && (empty($tma5) || $tma5 == 'AB')): ?>
                                                                                                        <div class="form-group section__inline">
                                                                                                            <div class="checkbox pull-left">
                                                                                                                <label>
                                                                                                                    <input class="checkbox__subject" name="TmaFeeForm[subject][]" id="<?= 'checkBoxSubject-' . $result['OLSUB5']; ?>" value="<?= $result['OLSUB5']; ?>" type="checkbox" <?= in_array($result['OLSUB5'], $tmaSubjects) ? 'checked' : '' ?>>
                                                                                                                    <span for="subject"></span>
                                                                                                                </label>
                                                                                                            </div>  
                                                                                                        </div>
                                                                                                    <?php endif;?>
                                                                                                </td>
                                                                                            </tr>
                                                                                        <?php endif; ?>
                                                                                        <?php if ($result['OLSUB6'] > 0 && !in_array($result['OLSUB6'], $tmaSubjects)): ?>
                                                                                            <tr>
                                                                                                <td><?= Html::encode($result['OLSUB6']) ?></td>
                                                                                                <td><?= Html::encode($result['SUBNAME6']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TH6']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['PR6']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TMA6']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['OLTOT6']) ?></td>
                                                                                                <td><?= Html::encode($result['OLRES6']) ?></td>
                                                                                                <td>
                                                                                                    <?php $tma6 = trim($result['TMA6']); ?>
                                                                                                    <?php if(!empty($result['TH6']) && (empty($tma6) || $tma6 == 'AB')): ?>
                                                                                                        <div class="form-group section__inline">
                                                                                                            <div class="checkbox pull-left">
                                                                                                                <label>
                                                                                                                    <input class="checkbox__subject" name="TmaFeeForm[subject][]" id="<?= 'checkBoxSubject-' . $result['OLSUB6']; ?>" value="<?= $result['OLSUB6']; ?>" type="checkbox" <?= in_array($result['OLSUB6'], $tmaSubjects) ? 'checked' : '' ?>>
                                                                                                                    <span for="subject"></span>
                                                                                                                </label>
                                                                                                            </div>  
                                                                                                        </div>
                                                                                                    <?php endif;?>
                                                                                                    
                                                                                                </td>
                                                                                            </tr>
                                                                                        <?php endif; ?>
                                                                                        <?php if ($result['OLSUB7'] > 0 && !in_array($result['OLSUB7'], $tmaSubjects)): ?>
                                                                                            <tr>
                                                                                                <td><?= Html::encode($result['OLSUB7']) ?></td>
                                                                                                <td><?= Html::encode($result['SUBNAME7']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TH7']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['PR7']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['TMA7']) ?></td>
                                                                                                <td align="right" style="text-align: right;"><?= Html::encode($result['OLTOT7']) ?></td>
                                                                                                <td><?= Html::encode($result['OLRES7']) ?></td>
                                                                                                <td>
                                                                                                    <?php $tma7 = trim($result['TMA7']); ?>
                                                                                                    <?php if(!empty($result['TH7']) && (empty($tma7) || $tma7 == 'AB')): ?>
                                                                                                        <div class="form-group section__inline">
                                                                                                            <div class="checkbox pull-left">
                                                                                                                <label>
                                                                                                                    <input class="checkbox__subject" name="TmaFeeForm[subject][]" id="<?= 'checkBoxSubject-' . $result['OLSUB7']; ?>" value="<?= $result['OLSUB7']; ?>" type="checkbox" <?= in_array($result['OLSUB7'], $tmaSubjects) ? 'checked' : '' ?>>
                                                                                                                    <span for="subject"></span>
                                                                                                                </label>
                                                                                                            </div>  
                                                                                                        </div>
                                                                                                    <?php endif;?>
                                                                                                </td>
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