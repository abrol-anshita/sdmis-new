<?php

use result\models\LogPlaResultApi;
use yii\helpers\Html;

$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'LogPlaResultApiSearchForm',
    'action' => \yii\helpers\Url::toRoute(['log-pla-result/index']),
    'method' => 'GET',
]);
$showSearchCls = (isset($searchParams['LogPlaResultApiSearch']) && array_filter($searchParams['LogPlaResultApiSearch'])) ? "" : "hide";
?>

<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider cop-form design1">
             <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                     <?=
                        $form->field($model, 'exam_year', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(\common\models\AcademicYear::getYear(true), ['class' => 'chzn-select', 'prompt' => 'Select Exam Year']
                        )->label(FALSE)
                     ?>
                  </div>
             </div>
        </div>
        <div class="form-grider cop-form design1">
             <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                     <?=
                        $form->field($model, 'exam_month', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(result\models\LogPlaResultApi::getMonthNameArr(), ['class' => 'chzn-select', 'prompt' => 'Select Exam Month']
                        )->label(FALSE)
                     ?>
                  </div>
             </div>
        </div>
        <div class="form-grider cop-form design1">
             <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                     <?=
                        $form->field($model, 'exam_date', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(LogPlaResultApi::getExamDateDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Exam Date']
                        )->label(FALSE)
                     ?>
                  </div>
             </div>
        </div>
        <div class="form-grider cop-form design1">
             <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                     <?=
                        $form->field($model, 'state', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\location\State::getNilpStateDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select State']
                        )->label(FALSE)
                     ?>
                  </div>
             </div>
        </div>
        <div class="form-grider cop-form design1">
             <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                     <?=
                        $form->field($model, 'district', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\location\District::getNilpDistrictDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select District']
                        )->label(FALSE)
                     ?>
                  </div>
             </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                $form->field($model, 'search')->textInput([
                    'placeholder' => 'search',
                    'class'    => 'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                ])->label(FALSE)
            ?>
                </div>
            </div>
        </div>
        
        <div class="form-grider cop-form design1">
             <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                     <?=
                        $form->field($model, 'status', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(result\models\LogPlaResultApi::getLogResultPlaStatusArr(), ['class' => 'chzn-select', 'prompt' => 'Select Status']
                        )->label(FALSE)
                     ?>
                  </div>
             </div>
        </div>
        <div class="action-button">
            <div class="adm-c-button cml-10">
                <!-- <input type="submit" class="btn btn-primary adm-u-pad15_22 mb-1" value="Export" onclick="document.getElementById('exportFlag').value = 1;"> -->
                 <?= Html::a('Export CSV', array_merge(['log-pla-result/index'], Yii::$app->request->get(), ['export' => '1']), ['class' => 'btn btn-primary adm-u-pad15_22 mb-1']) ?>
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                <a href="/log-pla-result/index" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
            </div>
        </diV>
     
    </div>
</div>

          
       
<?php \yii\bootstrap\ActiveForm::end(); ?>