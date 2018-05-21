<?php
$countryDropDownList = common\models\location\Country::getCountryDropdown();
$stateDropDownList = common\models\location\State::getStateDropdown();
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudyCenterSearchForm',
            'action' => \yii\helpers\Url::toRoute(['study-center/index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper">
    <ul>
        <li>
            <div class="cog-select">
                <?=
                        $form->field($model, 'country', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($countryDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select Country']
                        )->label(false)
                ?>
            </div>
        </li>
        <li>
            <div class="cog-select">
                <?=
                        $form->field($model, 'state', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($stateDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select State']
                        )->label(false)
                ?>
            </div>
        </li>
        <li>
            <div class="cog-select">
                <?=
                        $form->field($model, 'district', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($stateDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select District']
                        )->label(false)
                ?>
            </div>
        </li>
        <li>
            <?=
            $form->field($model, 'name')->textInput([
                'placeholder' => 'Search'
            ])->label(false)
            ?>
        </li>
        <li>
            <div class="cog-select">
                <?=
                        $form->field($model, 'regionalCenter', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($stateDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                        )->label(false)
                ?>
            </div>
        </li>
        <li>
            <div class="cog-select">
                <?=
                        $form->field($model, 'studyMedium', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($stateDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select Study Medium']
                        )->label(false)
                ?>
            </div>
        </li>
        <li>
            <div class="cog-select">
                <?=
                        $form->field($model, 'gender', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($stateDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select Gender']
                        )->label(false)
                ?>
            </div>
        </li>
        <li>
            <div class="cog-select">
                <?=
                        $form->field($model, 'isArmy', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($stateDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select Army']
                        )->label(false)
                ?>
            </div>
        </li>
        <li>
            <div class="cog-select">
                <?=
                        $form->field($model, 'jail', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($stateDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select Jail']
                        )->label(false)
                ?>
            </div>
        </li>
        <li>
            <div class="cog-select">
                <?=
                        $form->field($model, 'is_science', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($stateDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select Science']
                        )->label(false)
                ?>
            </div>
        </li>
        <li>
            <div class="cog-select">
                <?=
                        $form->field($model, 'physically_disabled', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($stateDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select Physically Disabled'  ]
                        )->label(false)
                ?>
            </div>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>