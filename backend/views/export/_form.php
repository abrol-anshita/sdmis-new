<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'ExportData',
            'action' => 'export-data',
            'options' => [
                'autocomplete' => 'off',
                'enctype' => 'multipart/form-data',
                'method' => 'post',
                
            ],
        ]);
?>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr col">
    <div class="form-grider design1">
        <!-- <div class="head-wrapper">
            <div class="head-wrapper__title label-required">
                <div class="head-wrapper__title-label fs14__medium">Method</div>
                <span class="is__form__label--title"> </span>
            </div>
        </div> -->
        <div class="cop-form--container">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
                    $form->field($model, 'method', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            [\backend\models\ExportForm::METHOD_PHOTO => 'Photo',
                            \backend\models\ExportForm::METHOD_SUBJECT => 'Subject',], ['class' => 'chzn-select']
                    )->label('Method');
                ?>  
            </div>
        </div>
    </div>   



        <div class="form-grider design1">
            <?=
            $form->field($model, 'csvFile', [
                'template' => "{label}\n <div class='form-group'>
                                <div class='cop-form--container'><div class='cop-form__uploader design2 design2--auto'id='supportDocument'><span class='cop-form__uploader--btn'><i class='fa fa-arrow-up' ></i></span><p class='cop-form__uploader--text'><span>Upload images, pdf &amp; doc extra</span></p> {input} \n{error}</div></div> </div> \n{hint}",
                'options' => ['class' => 'adm-c-sectionHeader__label__title fs16__medium'],
                'labelOptions' => ['class' => 'head-wrapper ']])
            ->fileInput(['class' => 'd-none upload',])
            
            ->label('Select File (Click here to upload)');
            ?>
    
        </div>
        <?= \yii\helpers\Html::submitButton('Export', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3 ', 'name' => 'button']) ?>
 </div>



</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
              

            </div>
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>