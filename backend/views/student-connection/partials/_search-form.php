<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'StudentConnectionSearchForm',
    'action' => \yii\helpers\Url::toRoute(['student-connection/index']),
    'method' => 'GET',
]);
$this->registerJs('AcademicYearController.createUpdate();');

$showSearchCls = (isset($searchParams['StudentConnectionSearch']) && array_filter($searchParams['StudentConnectionSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
             <div class="cop-form--container">
                <div class="form-group field-cmspagesearch-search has-success">
                 <?=
                        $form->field($model, 'student_name')->textInput([
                            'class'    =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Student Name',
                            'maxlength' => true,
                        ])->label(FALSE)
                    ?>
                   
                </div>
            </div>
        </div>
        

        <div class="form-grider design1">
          <div class="cop-form--container">
             <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                        $form->field($model, 'type', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                            \common\models\MessageLog::getTypeDropdown(), ['class' => 'chzn-select state', 'prompt' => 'Select Type']
                        )->label(FALSE);
                ?>
            </div>
        </div>
     </div>

        <div class="form-grider design1">
        <div class="cop-form--container">
             <div class="form-group field-cmspagesearch-search has-success">
                <?=
                $form->field($model, 'from_date')->textInput([
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                    'placeholder' => 'From Date',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
            </div>
            </div>
                </div>

         <div class="form-grider design1">
         <div class="cop-form--container">
            <?=
            $form->field($model, 'to_date')->textInput([
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
                'placeholder' => 'To Date',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </div>
            </div>
        <div class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
            </div>
     </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
            </div>