
<?php
$searchParams = Yii::$app->request->queryParams;

$showSearchCls = (isset($searchParams['EventSearch']) && array_filter($searchParams['EventSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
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
    <div class="filters-wrapper hide adm-u-pad7_10" <?= (isset($searchParams['EventSearch']) && !empty($searchParams['EventSearch'])) ? "style='display:block;'": "" ?>>
        <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            
                        <?=
                            $form->field($model, 'name')->textInput([
                                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                    'placeholder' => 'Title',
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
                            ->dropDownList($notificationType, ['class' => 'chzn-select', 'prompt' => 'Select Type'])->label(FALSE)
                        ?>
                    </div>
                </div>
            </div>

            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                        $form->field($model, 'start_date')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date js-datetimepicker',
                            'placeholder' => 'Request From Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>

                
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                            $form->field($model, 'end_date')->textInput([
                                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date js-datetimepicker',
                                'placeholder' => 'Request To Date',
                                'autocomplete' => 'off'
                            ])->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
        
            <div class="filters-wrapper__action">
                <div class="adm-c-button cml-10">
                    <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                    <a href="/event/index" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
                </div>
            </diV>
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
                