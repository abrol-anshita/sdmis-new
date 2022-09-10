<?php

use common\models\ExamCentrePracticalSubject;
use common\models\Subject;
use yii\helpers\Url;

$this->title = 'View Exam Center';
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

$subjectsList = ExamCentrePracticalSubject::getSubjectList($model->code);
$subjectsDropdown = Subject::getSubjectDropdown(NULL, ['isPractical' => 1, 'onDemand' => 1]);
?>
<div class="adm-c-mainContainer">
    <div class="clearfix"></div>
        <div class="fullwidth"> 
            <a class="btn btn-info pull-right small text-white" href="/exam-center-practical/index"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a> 
        </div>
    <div class="clearfix"></div>
    <div class="has-margin-top-20">
        <div class="adm-c-readOnly__screen design1">
            <div class="adm-c-sectionHeader design4">
                <div class="adm-c-sectionHeader__container">
                    <div class="adm-c-sectionHeader__label">
                        <div class="adm-c-sectionHeader__label__title fs16__medium"><span class="text">Basic Details</span> <a class="icon" href="<?= \yii\helpers\Url::toRoute(['exam-center/edit', 'guid' => $model->guid]) ?>"><span class="fa fa-edit"></span></a></div>

                    </div>

                </div>
            </div>
            <div class="adm-c-readOnly__screen__container">
                <ul class="adm-c-readOnly__screen__container__grid col2">
                     <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Exam Center Name</div>
                        <div class="field-value"><?= $model->name ?></div>
                    </li>
                     <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Exam Center Code</div>
                        <div class="field-value"><?= $model->code ?></div>
                    </li>
                     <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Regional Code</div>
                        <div class="field-value"><?= $model->regional_code ?></div>
                     </li>
                </ul>
            </div>
        </div>    
        <div class="adm-c-readOnly__screen design1">
            <div class="adm-c-sectionHeader design4">
                <div class="adm-c-sectionHeader__container">
                    <div class="adm-c-sectionHeader__label">
                        <div class="adm-c-sectionHeader__label__title fs16__medium">Address</div>

                    </div>

                </div>
            </div>     
            <div class="adm-c-readOnly__screen__container">
                <ul class="adm-c-readOnly__screen__container__grid col2">
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Steets/Landmark</div>
                        <div class="field-value"><?= $model->address ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Country</div>
                        <div class="field-value"><?= $model->country_code ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">State</div>
                        <div class="field-value"><?= $model->state_code ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">District</div>
                        <div class="field-value"><?= $model->district_code ?></div>
                    </li>
                </ul> 
            </div>
            <div class="adm-c-readOnly__screen design1">
            <div class="adm-c-sectionHeader design4">
                <div class="adm-c-sectionHeader__container">
                    <div class="adm-c-sectionHeader__label">
                        <div class="adm-c-sectionHeader__label__title fs16__medium">Subjects</div>

                    </div>

                </div>
            </div>  
            <?php
                if(!empty($subjectsList)) :
            ?>
            <div class="adm-c-readOnly__screen__container">
                <ul class="adm-c-readOnly__screen__container__grid col2">    
                    <?php
                        foreach($subjectsList as $subject): 
                    ?>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-value"><?= $subjectsDropdown[$subject] ?></div>
                        </li>
                <?php
                    endforeach;
                ?>
            </ul>  
            <?php
                endif;
            ?>
        </div>
    </div>
</div>
</div>
</div>