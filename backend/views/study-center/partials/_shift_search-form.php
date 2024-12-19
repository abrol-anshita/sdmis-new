<?php
$searchParams = Yii::$app->request->queryParams;
$studyCenters = \common\models\StudyCenter::getStudyCenterDropdown();
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudyCenterSearchForm',
            'action' => \yii\helpers\Url::toRoute(['study-center/shift-students']),
            'method' => 'GET',
    'options' => [
        'autocomplete' => 'off'
    ]
        ]);
$showSearchCls = (isset($searchParams['StudyCenterSearch']) && array_filter($searchParams['StudyCenterSearch'])) ? "" : "hide";
?>



<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">      
                   <?=
                        $form->field($model, 'study_center_id', [
                            'template' => "{input}",
                        ])
                        ->dropDownList($studyCenters, ['class' => 'chzn-select country', 'prompt' => 'Select Study Center']
                        )->label(false)
                   ?>
                </div>
            </div>
        </div> 
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">      
                   <?=
                        $form->field($model, 'academic_year_code', [
                            'template' => "{input}",
                        ])
                        ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown([
                            'disallowStatus' =>true,'isAllowFilter' => 1,
                            'forceCache' => TRUE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                        ]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                        )->label(false)
                   ?>
                </div>
            </div>
        </div> 
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">      
                   <?=
                        $form->field($model, 'stream_code', [
                            'template' => "{input}",
                        ])
                        ->dropDownList(
                            common\models\Stream::getStreamDropdown([
                                'showBlock' => TRUE,
                                'forceCache' => TRUE,
                                'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                            ]), ['class' => 'chzn-select', 'prompt' => 'Select Stream']
                            )->label(FALSE);
                   ?>
                </div>
            </div>
        </div> 
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
            </div>
        </div>
    </div>
</div>
 
<?php \yii\bootstrap\ActiveForm::end(); ?>
 <?= $this->render('_sc-modal.php') ?>