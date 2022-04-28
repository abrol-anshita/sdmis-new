
<?php
$searchParams = Yii::$app->request->queryParams;

$showSearchCls = (isset($searchParams['CourseSearch']) && array_filter($searchParams['CourseSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper hide adm-u-pad7_10 " <?= $showSearchCls ?>>
    <?php
        $form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'EventForm',
            'action' => \yii\helpers\Url::toRoute(['event/index']),
            'method' => 'GET',
        ]);
?>

<?php
$this->registerJs('StudentEserviceController.fromDatePicker();');
$this->registerJs('StudentEserviceController.toDatePicker();');
?>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton" <?= (isset($searchParams['EventSearch']) && !empty($searchParams['EventSearch'])) ? "style='display:block;'": "" ?>>
    <div class="form-grider cop-form design1 field-formSearch-media_directory_id">
        <div class="cop-form--container">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
                $form->field($model, 'start_date')->textInput([
                    'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Request From Date'
                    
                ])->label(FALSE)
            ?>
             
             
             
             
             
             
             
             
             <?=
                    $form->field($model, 'name')->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => 'Title'
                    ])->label(FALSE)
                ?>
            </div>
         </div>
  

            <div class="form-grider design1">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div class="form-group field-cmspagesearch-is_active">
                        <?=
                                $form->field($model, 'type', [
                                    'template' => "{input}",
                                ])
                                ->dropDownList($notificationType, ['class' => 'chzn-select', 'prompt' => 'Select Type'])->label(FALSE)
                        ?>
                     </div>
                </div>
            </div>
      
            <div class="form-grider design1">
                <?=
                $form->field($model, 'start_date')->textInput([
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                    'placeholder' => 'Request From Date',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
             </div>
         <div class="form-grider design1">
                <?=
                $form->field($model, 'end_date')->textInput([
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
                    'placeholder' => 'Request To Date',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
        </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
            </div>
         </div>
      </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>