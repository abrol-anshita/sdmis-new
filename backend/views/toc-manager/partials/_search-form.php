<?php
use yii\bootstrap\ActiveForm;
use common\models\Regional;
use common\models\StudentSubject;
use common\models\Student;
use common\models\Eservice;

$regionalArr = Regional::getRegionalCenterDropdown();

if(!empty($regionalCode)){
    if($regionalCode == Regional::REGION_CODE_RANCHI){
        unset($regionalArr[$regionalCode]);
    }elseif ($regionalCode == Regional::REGION_CODE_GANDHINAGAR) {
       $regionalArr = [
           Regional::REGION_CODE_RANCHI => $regionalArr[Regional::REGION_CODE_RANCHI]
       ];
    }
}
$showSearchCls = (isset($searchParams['TocSearch']) && array_filter($searchParams['TocSearch'])) ? "" : "hide";

?>

<?php
$form = ActiveForm::begin([
            'id' => 'OndemandSearchForm',
            'action' => \yii\helpers\Url::toRoute(['toc-manager/index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                    <?=
                        $form->field($model, 'academic_year_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' => true]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                        )->label(FALSE);
                    ?>               
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                    <?=
                            $form->field($model, 'block_code', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(common\models\Block::getBlockStreamDropdown([ 'streamName' => true ]), ['class' => 'chzn-select', 'prompt' => 'Select Block ']
                            )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
                <?php if(!Yii::$app->user->hasMakerRole()): ?>
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">            
                        <?=
                                $form->field($model, 'regional_code', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList($regionalArr, ['class' => 'chzn-select regional_code', 'prompt' => 'Select Regional code']
                                )->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
                <?php endif; ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                    <?=
                        $form->field($model, 'enrollment_no')->textInput([
                            'autofocus' => false,
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'autocomplete' => 'off',
                            'placeholder' => 'Enrollment No',
                            'maxlength' => true,
                        ])->label(FALSE);;
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                    <?=
                        $form->field($model, 'reference_no')->textInput([
                            'autofocus' => false,
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'autocomplete' => 'off',
                            'placeholder' => 'Reference No',
                            'maxlength' => true,
                        ])->label(FALSE);;
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                    <?=
                            $form->field($model, 'course_code', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(\common\models\Course::getCourseDropdown(), ['class' => 'chzn-select course_code', 'prompt' => 'Select Course']
                            )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                    <?=
                            $form->field($model, 'subject_code', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(\common\models\Subject::getSubjectDropdown(NULL, [
                                'tradeIsNull' => true
                            ]), ['class' => 'chzn-select subject_code', 'prompt' => 'Select Subject']
                            )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                    <?=
                            $form->field($model, 'eservice_id', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(
                                    Eservice::getEserviceDropdown(['id' => Eservice::ADD_TOC]), ['class' => 'chzn-select', 'prompt' => 'Select E-service']
                            )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                    <?=
                            $form->field($model, 'status', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList($statusList, ['class' => 'chzn-select subject_code', 'prompt' => 'Select TOC Status']
                            )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                    <?=
                            $form->field($model, 'marksheet_status', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList([Student::MARSHEET_RECEIVED_YES => 'Received', Student::MARSHEET_RECEIVED_NO => 'Not Received'], ['class' => 'chzn-select subject_code', 'prompt' => 'Select Marksheet Status']
                            )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">            
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
        
            <a href="<?= yii\helpers\Url::toRoute(['/toc-manager/index']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
        
            <a href="javascript:;" class="btn theme-button adm-u-pad15_22 text-light mb-1 export">Export</a>
        
        </div>
            
        </div>
        
    </div>
    <?php \yii\bootstrap\ActiveForm::end(); ?>
	
</div>