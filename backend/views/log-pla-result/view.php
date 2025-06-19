<?php

use common\models\location\District;
use common\models\location\State;
use result\models\LogPlaResultApi;
use yii\helpers\Url;
$this->title = 'View Log PLA Result';
// die('ss');
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['log-pla-result/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="clearfix"></div>
        <div class="fullwidth"> 
            <a class="btn btn-info pull-right small text-white" href="/log-pla-result/index"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a> 
        </div>
    <div class="clearfix"></div>
    <div class="has-margin-top-20">
        <div class="adm-c-readOnly__screen design1" style="background: white;">
            <div class="adm-c-sectionHeader design4">
                <div class="adm-c-sectionHeader__container">
                    <div class="adm-c-sectionHeader__label">
                        <div class="adm-c-sectionHeader__label__title fs16__medium"><span class="text"> Details</span> 
                        <!-- <a class="icon" href="<?= \yii\helpers\Url::toRoute(['log-pla-result/edit', 'guid' => $model->learner_id]) ?>"><span class="fa fa-edit"></span></a> -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="adm-c-readOnly__screen__container">
                <ul class="adm-c-readOnly__screen__container__grid col2">
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Mht No</div>
                        <div class="field-value"><?= $model->mhtno ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Enrollment No</div>
                        <div class="field-value"><?= $model->enrollment_no ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Name</div>
                        <div class="field-value"><?= $model->first_name . ' ' . $model->last_name ?></div>
                    </li>
                     <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Father Name</div>
                        <div class="field-value"><?= $model->father_name ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Mother Name</div>
                        <div class="field-value"><?= $model->mother_name ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Age</div>
                        <div class="field-value"><?= $model->age ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Gender</div>
                        <div class="field-value"><?= $model->gender ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Social Category</div>
                        <div class="field-value"><?= $model->social_category ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">profession</div>
                        <div class="field-value"><?= $model->profession ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">UDISE Code</div>
                        <div class="field-value"><?= $model->udise_code ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">State</div>
                        <div class="field-value"><?= State::getNameByNilpCode($model->state) ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">District</div>
                        <div class="field-value"><?= District::getNameByNilpCode($model->district) ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Mobile</div>
                        <div class="field-value"><?= $model->mobile ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Exam Title</div>
                        <div class="field-value"><?= $model->exam_title ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Exam Date</div>
                        <div class="field-value"><?= date('d-m-Y', strtotime($model->exam_date)) ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Financial Year</div>
                        <div class="field-value"><?= $model->financial_year ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Exam Year</div>
                        <div class="field-value"><?= $model->exam_year ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Exam Month</div>
                        <div class="field-value"><?= LogPlaResultApi::getMonthNameArr(str_pad($model->exam_month, 2, '0', STR_PAD_LEFT)) ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Total Marks</div>
                        <div class="field-value"><?= $model->total_marks ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Marks Status</div>
                        <div class="field-value"><?= $model->marks_status ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Status Key</div>
                        <div class="field-value"><?= $model->status_key ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Reading</div>
                        <div class="field-value"><?= $model->reading ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Reading Grace Mark</div>
                        <div class="field-value"><?= $model->reading_grace_mark ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Writing</div>
                        <div class="field-value"><?= $model->writing ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Writing Grace Mark</div>
                        <div class="field-value"><?= $model->writing_grace_mark ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Numeracy</div>
                        <div class="field-value"><?= $model->numeracy ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Numeracy Grace Mark</div>
                        <div class="field-value"><?= $model->numeracy_grace_mark ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Result Date</div>
                        <div class="field-value"><?= $model->result_date ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Status</div>
                        <div class="field-value"><?= LogPlaResultApi::getLogResultPlaStatusTitle($model->status) ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Discrepancy Details</div>
                        <div class="field-value"><?= $model->discrepancy_details ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">NIC Api Error</div>
                        <div class="field-value"><?= $model->nic_api_error ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Created On</div>
                        <div class="field-value"><?= date('d-m-Y H:i:s', $model->created_on) ?></div>
                    </li>
                </ul>
            </div>
        </div>                
    </div>
</div>
