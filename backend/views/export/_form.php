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

<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group">
            <?= $form->field($model, 'csvFile')->fileInput(['class' => 'form-control']) ?>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group">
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
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= \yii\helpers\Html::submitButton('Export', ['class' => 'button blue small pull-right', 'name' => 'button']) ?>

            </div>
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>