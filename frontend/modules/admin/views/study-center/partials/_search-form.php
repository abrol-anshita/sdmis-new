<?php
$countryDropDownList = common\models\location\Country::getCountryDropdown();
$stateDropDownList = common\models\location\State::getStateDropdown();
$districtList = \common\models\location\District::getDistrictDropdown();
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudyCenterSearchForm',
            'action' => \yii\helpers\Url::toRoute(['study-center/index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper">
    <ul>
        <li>

            <?=
                    $form->field($model, 'country', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($countryDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select Country']
                    )->label(false)
            ?>

        </li>
        <li>

            <?=
                    $form->field($model, 'state', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($stateDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select State']
                    )->label(false)
            ?>

        </li>
        <li>

            <?=
                    $form->field($model, 'district', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($districtList, ['class' => 'chzn-select', 'prompt' => 'Select District']
                    )->label(false)
            ?>

        </li>
        <li>
            <?=
            $form->field($model, 'name')->textInput([
                'placeholder' => 'Search'
            ])->label(false)
            ?>
        </li>
        <li>

            <?=
                    $form->field($model, 'regionalCenter', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                    )->label(false)
            ?>

        </li>
        <li>

            <?=
                    $form->field($model, 'studyMedium', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($stateDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select Study Medium']
                    )->label(false)
            ?>

        </li>
        <li>

            <?=
                    $form->field($model, 'gender', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(['BOTH' => 'BOTH', 'BOY' => 'BOY', 'GIRL' => 'GIRL'], ['class' => 'chzn-select', 'prompt' => 'Select Gender']
                    )->label(false)
            ?>

        </li>
        <li>

            <?=
                    $form->field($model, 'isArmy', [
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
                    $form->field($model, 'physically_disabled', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($stateDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select Physically Disabled']
                    )->label(false)
            ?>

        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>