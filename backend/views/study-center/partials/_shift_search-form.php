<?php
$searchParams = Yii::$app->request->queryParams;
$countryDropDownList = common\models\location\Country::getCountryDropdown();
$stateDropDownList = common\models\location\State::getStateDropdown();
$districtList = \common\models\location\District::getDistrictDropdown();
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudyCenterSearchForm',
            'action' => \yii\helpers\Url::toRoute(['study-center/shift-students']),
            'method' => 'GET',
    'options' => [
        'autocomplete' => 'off'
    ]
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['StudyCenterSearch']) && !empty($searchParams['StudyCenterSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
            $form->field($model, 'study_center_id')->textInput([
                'placeholder' => 'Study Center Code',
                'autocomplete' => 'off'
            ])->label(false)
            ?>
        </li>
       
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>