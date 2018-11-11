<?php
$searchParams = Yii::$app->request->queryParams;
 
$countryDropDownList = common\models\location\Country::getCountryDropdown();
$stateDropDownList = common\models\location\State::getStateDropdown();
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'SearchForm',
            'action' => $url,
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['CountrySearch']) || isset($searchParams['DistrictSearch']) || isset($searchParams['StateSearch'])) ? "style='display:block'" : "" ?>>
    <ul>
        <?php if (isset($showCountry)): ?>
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
        <?php endif; ?>
        <?php if (isset($showState)): ?>
            <li>
                <div class="cog-select">
                    <?=
                            $form->field($model, 'state', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList($stateDropDownList, ['class' => 'chzn-select']
                            )->label(false)
                    ?>
                </div>
            </li>
        <?php endif; ?>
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