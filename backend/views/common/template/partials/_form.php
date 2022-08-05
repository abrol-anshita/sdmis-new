<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>
<?php
$form = ActiveForm::begin([
            'id' => 'MessageTemplateForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>


<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">      
                    <?=
                    $form->field($model, 'title')->textInput([
                        'autofocus' => true,
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => ($source == 'email' ? 'Subject' : 'Title')
                    ])->label(($source == 'email' ? 'Subject' : 'Title'))
                    ?>
                </div>
            </div>
        </div>  
      

         <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">      
                    <?=
                    $form->field($model, 'is_active', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
                    )->label('Status')
                     ?>
                </div>
            </div>
        </div>   

       
       
    <?php if($source == 'email'):?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">      
                <?=
                $form->field($model, 'bcc_email')->textInput([
                    'autofocus' => true,
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Bcc Email'
                ])->label('Bcc Email')
                ?>
                </div>
            </div>
        </div>   
     <?php endif;?>


     <?php if($model->type == \common\models\MessageTemplate::TEMPLATE_DOC_REASON):?>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">      
                <?=
                $form->field($model, 'service', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                \common\models\MessageTemplate::getServiceName(), ['class' => 'chzn-select', 'prompt' => 'Select Service Type']
                )->label('Service Type')
             ?>
                </div>
            </div>
        </div> 

<?php endif;?>
</div>



<div class="row hide">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <span>Tags : <?= implode(' || ',array_values(\Yii::$app->params['template']['keywords'])); ?></span>   
    </div>
</div>



<div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">      
                <?=
                    $form->field($model, 'template')->textarea([
                        'id' => 'editor',
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'rows' => 10,
                        'style' => 'height:auto !important;' 
                    ])->label(false);
                    ?> 
                </div>
            </div>
        </div>  

<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((!isset($model->id) || $model->id <= 0) ? 'Create' : 'Update', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['index']) ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary ">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>