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
$showSearchCls = (isset($searchParams['StudyCenterSearch']) && array_filter($searchParams['StudyCenterSearch'])) ? "" : "hide";
?>


<div class="filters-wrapper adm-u-pad7_10  <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">      
                   <?=
                        $form->field($model, 'category', [
                            'template' => "{input}",
                        ])
                        ->dropDownList(common\models\StudyCenter::getStudyCenterCategories(), ['class' => 'chzn-select', 'prompt' => 'Select Category']
                        )->label(false)
                   ?>
                </div>
            </div>
        </div> 
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">      
                   <?=
                        $form->field($model, 'country_code', [
                            'template' => "{input}",
                        ])
                        ->dropDownList($countryDropDownList, ['class' => 'chzn-select country', 'prompt' => 'Select Country']
                        )->label(false)
                   ?>
                </div>
            </div>
        </div> 
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">      
                   <?=
                        $form->field($model, 'state_code', [
                            'template' => "{input}",
                        ])
                        ->dropDownList($stateDropDownList, ['class' => 'chzn-select state', 'prompt' => 'Select State']
                        )->label(false)
                   ?>
                </div>
            </div>
        </div> 
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">      
                   <?=
                        $form->field($model, 'district_code', [
                            'template' => "{input}",
                        ])
                        ->dropDownList($districtList, ['class' => 'chzn-select district', 'prompt' => 'Select District']
                    )->label(false)
                   ?>
                </div>
            </div>
        </div> 
        <?php if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) : ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                    
                   <?=
                        $form->field($model, 'regional_center_code', [
                            'template' => "{input}",
                        ])
                        ->dropDownList(\common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                        )->label(false)
                   ?>
                
                </div>
            </div>
        </div> 
        <?php endif; ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  

                   <?=
                        $form->field($model, 'is_army', [
                            'template' => "{input}",
                        ])
                        ->dropDownList($stateDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select Army']
                        )->label(false)
                   ?>
             
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  

                   <?=
                        $form->field($model, 'study_center_type', [
                            'template' => "{input}",
                        ])
                        ->dropDownList(common\models\StudyCenter::getStudyCenterType(), ['class' => 'chzn-select', 'prompt' => 'Select Study Center Type']
                        )->label(false)
                   ?>
             
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  

                   <?=
                        $form->field($model, 'is_science', [
                            'template' => "{input}",
                        ])
                        ->dropDownList(['1' => 'Yes', '0' => 'No'], ['class' => 'chzn-select', 'prompt' => 'Select Science']
                        )->label(false)
                   ?>
             
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  

                   <?=
                        $form->field($model, 'status', [
                            'template' => "{input}",
                        ])
                        ->dropDownList(common\models\StudyCenter::getStatusDropDown(), ['class' => 'chzn-select', 'prompt' => 'Select Status']
                        )->label(false)
                   ?>
             
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                        <?=
                        $form->field($model, 'code')->textInput([
                            'placeholder' => 'Study Center Code',
                            'class'    => 'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                        ])->label(FALSE)
                    ?>
             
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                        <?=
                        $form->field($model, 'search')->textInput([
                            'placeholder' => 'Search Name & address',
                            'class'    => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'autocomplete' => 'off'
                        ])->label(FALSE)
                    ?>
             
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                <?=
                        $form->field($model, 'short_fee', [
                            'template' => "{input}",
                            ])
                            ->dropDownList([StudyCenterSearch::SHORT_FEE_PAID => 'Paid', StudyCenterSearch::SHORT_FEE_UNPAID => 'Unpaid'], ['class' => 'chzn-select', 'prompt' => 'Short Fee Status']
                            )->label(false)
                   ?>
             
                </div>
            </div>
        </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
            </div>
        </div>
    </div>
</div>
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