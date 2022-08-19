<?php

use common\models\StudyCenterSearch;

$searchParams = Yii::$app->request->queryParams;
$countryDropDownList = common\models\location\Country::getCountryDropdown();
$stateDropDownList = common\models\location\State::getStateDropdown();
$districtList = \common\models\location\District::getDistrictDropdown(['stateCode' => $model->state_code]);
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
                $form->field($model, 'category', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\StudyCenter::getStudyCenterCategories(), ['class' => 'chzn-select', 'prompt' => 'Select Category']
                )->label(false)
            ?>

        </li>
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
         <?php if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) : ?>
        <li>

            <?=
                    $form->field($model, 'regional_center_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                    )->label(false)
            ?>

        </li>
        <?php endif; ?>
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
                $form->field($model, 'study_center_type', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\StudyCenter::getStudyCenterType(), ['class' => 'chzn-select', 'prompt' => 'Select Study Center Type']
                )->label(false)
            ?>

        </li>
        <li>

            <?=
                $form->field($model, 'is_science', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(['1' => 'Yes', '0' => 'No'], ['class' => 'chzn-select', 'prompt' => 'Select Science']
                )->label(false)
            ?>

        </li>
        <li>

            <?=
                $form->field($model, 'status', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\StudyCenter::getStatusDropDown(), ['class' => 'chzn-select', 'prompt' => 'Select Status']
                )->label(false)
            ?>

        </li>
        <li>
            <?=
            $form->field($model, 'code')->textInput([
                'placeholder' => 'Study Center Code',
                'autocomplete' => 'off'
            ])->label(false)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'search')->textInput([
                'placeholder' => 'Search Name & address',
                'autocomplete' => 'off'
            ])->label(false)
            ?>
        </li>
        <li>

            <?=
                $form->field($model, 'short_fee', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList([StudyCenterSearch::SHORT_FEE_PAID => 'Paid', StudyCenterSearch::SHORT_FEE_UNPAID => 'Unpaid'], ['class' => 'chzn-select', 'prompt' => 'Short Fee Status']
                )->label(false)
            ?>

        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
<?php
$this->registerJs('
            $("#studycentersearch-state_code").on("change", function(){
                if(!$(this).val()){
                    return;
                }
                $.post( "' . Yii::$app->urlManager->createUrl('common/location/get-district') . '",{ statecode: $(this).val() } , function( data ) {  
                    if(data.success == 1){
                        $("#studycentersearch-district_code").html(data.template);
                        $("#studycentersearch-district_code").trigger("chosen:updated");
                    }
                });
            });   
');