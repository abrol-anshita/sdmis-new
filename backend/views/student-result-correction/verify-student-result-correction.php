<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->registerJs('StudentResultCorrectionController.createUpdate();');
$this->title = $title;
?>
<?php
$form = ActiveForm::begin([
            'id' => 'VerifyStudentResultCorrectionForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off',
                'enctype' => 'multipart/form-data'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                       
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                    <span class="is__accordion__header--title"> Details</span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">     
                                        <div class="col-12">
                                            <?=
                                                    $form->field($model, 'supporting_document', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='supportDocument1' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label("<span class='is__form__label--title'>$documentLabel1</span>")
                                            ?>
                                        </div>
                                        
                                        <div class="col-12">
                                                    <?=
                                                    $form->field($model, 'comments')->textArea([
                                                        'id' => 'comments',
                                                        'class' => 'form-control',
                                                        'rows' => 10,
                                                        'style' => 'height:auto !important;',
                                                        'placeholder' => 'Student Result Verified',
                                                        'value' => 'Student Result Verified Submitted'
                                                    ])->label('<span class="is__form__label--title">Comments (If any)</span>');
                                                    ?>
                                                </div>
                                        <div class="col-3">
                                            <div class="form-actions buttons-multiple  cmt-20">
                                                <?= Html::submitButton('Submit', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button ml-3 mb-3', 'name' => 'button']) ?>
                                            </div>
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                   
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
