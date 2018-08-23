<?php
$searchParams = Yii::$app->request->queryParams;
$countryDropDownList = common\models\location\Country::getCountryDropdown();
$stateDropDownList = common\models\location\State::getStateDropdown();
$districtList = \common\models\location\District::getDistrictDropdown();
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudyCenterSearchForm',
            'action' => \yii\helpers\Url::toRoute(['study-center/index']),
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
                    $form->field($model, 'country_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($countryDropDownList, ['class' => 'chzn-select country', 'prompt' => 'Select Country']
                    )->label(false)
            ?>

        </li>
        <li>

            <?=
                    $form->field($model, 'state_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($stateDropDownList, ['class' => 'chzn-select state', 'prompt' => 'Select State']
                    )->label(false)
            ?>

        </li>
        <li>

            <?=
                    $form->field($model, 'district_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($districtList, ['class' => 'chzn-select district', 'prompt' => 'Select District']
                    )->label(false)
            ?>

        </li>
       
         <li>
            <?=
            $form->field($model, 'town_name')->textInput([
                'placeholder' => 'Town Name',
                'autocomplete' => 'off'
            ])->label(false)
            ?>
        </li>
        <li>

            <?=
                    $form->field($model, 'regional_center_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                    )->label(false)
            ?>

        </li>
        <li>

            <?=
                $form->field($model, 'is_army', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList($stateDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select Army']
                )->label(false)
            ?>

        </li>
        <li>

            <?=
                $form->field($model, 'jail', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(['Y' => 'Yes', 'N' => 'No'], ['class' => 'chzn-select', 'prompt' => 'Select Jail']
                )->label(false)
            ?>

        </li>
        <li>

            <?=
                $form->field($model, 'is_science', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(['Y' => 'Yes', 'N' => 'No'], ['class' => 'chzn-select', 'prompt' => 'Select Science']
                )->label(false)
            ?>

        </li>
         <li>
            <?=
            $form->field($model, 'name')->textInput([
                'placeholder' => 'Search Name & address',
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