<?php
   use yii\helpers\Html;
   use yii\bootstrap\ActiveForm;
   use yii\helpers\Url;
   
   $this->registerJs('BlockDateController.createUpdate();');
   ?>
<?php
   $form = ActiveForm::begin([
               'id' => 'BulktransactionSearchForm',
               'method' => 'GET',
               'options' => [
                   'autocomplete' => 'off'
               ],
           ]);
$showSearchCls = (isset($searchParams['BulkTransactionSearch']) && array_filter($searchParams['BulkTransactionSearch'])) ? "" : "hide";
?>

<div class="clearfix"></div>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
   <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
      <div class="form-grider cop-form design1">
         <div class="cop-form--container">
            <?=
               $form->field($searchModel, 'transaction_id')->textInput([
                   'autofocus' => true,
                   'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                   'placeholder' => 'Transaction Id',
                   'maxlength' => true,
               ])->label(False)
               ?>
         </div>
      </div>
      <div class="form-grider cop-form design1">
         <div class="cop-form--container">
            <?=
               $form->field($searchModel, 'gateway_id')->textInput([
                   'autofocus' => true,
                   'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                   'placeholder' => 'Gateway Id',
                   'maxlength' => true,
               ])->label(False)
               ?>
         </div>
      </div>
      <div class="form-grider cop-form design1">
         <div class="cop-form--container">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
               <?=
                  $form->field($searchModel, 'type', [
                      'template' => "{label}\n{input}\n{hint}\n{error}",
                  ])
                  ->dropDownList(\common\models\Transaction::getTypeDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Type']
                  )->label(False)
                  ?>
            </div>
         </div>
      </div>
      <div class="form-grider cop-form design1">
         <div class="cop-form--container">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
               <?=
                  $form->field($searchModel, 'status', [
                      'template' => "{label}\n{input}\n{hint}\n{error}",
                  ])
                  ->dropDownList(\common\models\Transaction::getStatusDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Status']
                  )->label(False)
                  ?>
            </div>
         </div>
      </div>
      <div class="form-grider cop-form design1">
         <div class="cop-form--container">
            <?=
               $form->field($searchModel, 'from_date')->textInput([
                   'autofocus' => true,
                   'class' => ' cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                   'placeholder' => 'From Date'
               ])->label(False)
               ?>
         </div>
      </div>
      <div class="form-grider cop-form design1">
         <div class="cop-form--container">
            <?=
               $form->field($searchModel, 'to_date')->textInput([
                   'autofocus' => true,
                   'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
                   'placeholder' => 'To Date'
               ])->label(False)
               ?>
         </div>
      </div>
      <div class="filters-wrapper__action">
         <div class="adm-c-button cml-10">
            <?= Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'name' => 'transaction-button']) ?>
            <a href="<?= yii\helpers\Url::toRoute(['bulk-transaction/index']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
            <input type="submit" class="btn theme-button adm-u-pad15_22 text-light mb-1" value="Export" formaction="<?= Url::to([$export]); ?>">           
            <!--            <a href="<?= yii\helpers\Url::toRoute(['bulk-transaction/update-payment']) ?>" class="c-button c-button-outline c-button-outline-inverse small">Update Payment</a>-->
         </div>
      </diV>
   </div>
</div>
</div>
<?php ActiveForm::end(); ?>