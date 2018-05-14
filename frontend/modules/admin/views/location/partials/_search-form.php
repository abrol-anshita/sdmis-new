<?php
$countryDropDownList = common\models\location\Country::getCountryDropdown();
$stateDropDownList = common\models\location\State::getStateDropdown();
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'SearchForm',
            'action' => $url,
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper">
    <ul>
        <?php if (isset($showCountry)): ?>
            <li>
                <div class="cog-select">
                <?=
                        $form->field($model, 'id', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($countryDropDownList, ['class' => 'chzn-select']
                        )->label('Country')
                ?>
                </div>
            </li>
        <?php endif; ?>
        <?php if (isset($showState)): ?>
            <li>
                <div class="cog-select">
                <?=
                        $form->field($model, 'id', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($stateDropDownList, ['class' => 'chzn-select']
                        )->label('State')
                ?>
                </div>
            </li>
        <?php endif; ?>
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