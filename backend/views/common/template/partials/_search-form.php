<?php
$countryDropDownList = common\models\location\Country::getCountryDropdown();
$stateDropDownList = common\models\location\State::getStateDropdown();
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'SearchForm',
            'action' => \yii\helpers\Url::toRoute(['template/index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper">
    <ul>
        <li>
            <?=
            $form->field($model, 'name')->textInput([
                'placeholder' => 'Search',
                'maxlength' => true,
            ])->label(false)
            ?>
        </li>
        <li>
            <div class="cog-select">
                <?=
                        $form->field($model, 'status', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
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