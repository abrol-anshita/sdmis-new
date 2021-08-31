<?php

$searchParams = Yii::$app->request->queryParams;

$this->registerJs("ExamCenterController.getState()");
$this->registerJs("ExamCenterController.getDistrict()");
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'ExamCenterSearchForm',
            'action' => \yii\helpers\Url::toRoute(['exam-center-practical/index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['ExamCenterSearch']) && !empty($searchParams['ExamCenterSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
         <li>
            <?=
                    $form->field($model, 'state_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\location\State::getStateDropdown(), ['class' => 'chzn-select state', 'prompt' => 'Select State']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'district_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-select district', 'prompt' => 'Select District']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'name')->textInput([
                'placeholder' => 'Search'
            ])->label(FALSE)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>