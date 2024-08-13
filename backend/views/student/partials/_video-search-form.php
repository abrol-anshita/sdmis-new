<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudentSearchForm',
            //'action' => \yii\helpers\Url::toRoute(['student/student-video-screen']),
            'method' => 'GET',
        ]);

$searchParams = Yii::$app->request->queryParams;
$showSearchCls = (isset($searchParams['VideoSearch']) && array_filter($searchParams['VideoSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>" >
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col3">
    <div class="form-grider design1">
        <div class="cop-form--container">
         <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
            $form->field($model, 'reference_no')->textInput([
                'placeholder' => 'Reference No',
                'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48',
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
            $form->field($model, 'enrollment_no')->textInput([
                'placeholder' => 'Enrollment No',
                'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48',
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
            $form->field($model, 'from_date')->textInput([
                'placeholder' => 'From Date',
                'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datetimepicker from__date'
            ])->label(FALSE)
            ?>
    </div>
  </div>
 </div>
 <div class="form-grider design1">
         <div class="cop-form--container">
         <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
            $form->field($model, 'to_date')->textInput([
                'placeholder' => 'To Date',
                'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datetimepicker to__date'
            ])->label(FALSE)
            ?>
            </div>
        </div>
    </div>

        <div class="form-grider design1">
         <div class="cop-form--container">
         <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
            $form->field($model, 'name')->textInput([
                'placeholder' => 'Student Name',
                'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'maxlength' => true,
            ])->label(FALSE)
            ?>
            </div>
         </div>
     </div>
        
        <div class="filters-wrapper__action">
        <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 js-formSearchBtn', 'type' => 'submit']) ?>
            </div>
            </div>
        </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>