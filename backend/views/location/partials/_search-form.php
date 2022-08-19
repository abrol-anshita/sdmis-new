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
<div class="filters-wrapper hide adm-u-pad7_10" <?= (isset($searchParams['CountrySearch']) || isset($searchParams['DistrictSearch']) || isset($searchParams['StateSearch'])) ? "style='display:block'" : "" ?>>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
   <?php if (isset($showCountry)): ?>     
   <div class="form-grider cop-form design1">
      <div class="cop-form--container">
         <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
               $form->field($model, 'country', [
                   'template' => "{label}\n{input}\n{hint}\n{error}",
               ])
               ->dropDownList($countryDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select Country']
               )->label(false)
               ?>
         </div>
      </div>
   </div>
   <?php endif; ?>
   <?php if (isset($showState)): ?>
   <div class="form-grider cop-form design1">
      <div class="cop-form--container">
         <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
               $form->field($model, 'state', [
                   'template' => "{label}\n{input}\n{hint}\n{error}",
               ])
               ->dropDownList($stateDropDownList, ['class' => 'chzn-select']
               )->label(false)
               ?>
         </div>
      </div>
   </div>
   <?php endif; ?>    
   <div class="form-grider cop-form design1">
      <div class="cop-form--container">
         <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
               $form->field($model, 'name')->textInput([
                   'placeholder' => 'Search',
                   'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
               
               ])->label(false)
               ?>            
         </div>
      </div>
   </div>
   <div class="form-grider cop-form design1">
      <div class="cop-form--container">
         <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
               $form->field($model, 'status', [
                   'template' => "{label}\n{input}\n{hint}\n{error}",
               ])
               ->dropDownList(['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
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
<?php \yii\bootstrap\ActiveForm::end(); ?>