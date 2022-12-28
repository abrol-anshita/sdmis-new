<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;
use common\models\StudentResultCorrectionDocument;

$this->registerJs('StudentResultCorrectionController.createUpdate();');
$this->title = $title;
$studentDocStatus = [
    StudentResultCorrectionDocument::IS_APPROVED_NO,
    StudentResultCorrectionDocument::IS_REJECTED_YES
];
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
                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">     
                                        <div class="col-6 document__withdata">
                                            <?php
                                            if (in_array($studentDocStatus[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT], $studentDocStatus)) {
                                             
                                                ?>
                                            <?=
                                                    $form->field($model, 'supporting_document', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='supportDocument1' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label("<span class='is__form__label--title'>$documentLabel1</span>")
                                            ?>
                                            <?php
                                            }
                                            else {
                                                echo '<span class="is__form__label--title">Supporting Document</span>';
                                            }
                                            ?> 
                                            <?php if (!empty($studentDocuments[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT])) { ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Document</h4>
                                                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentResultCorrectonDocument::SUPPORTING_DOCUMENT]) ?>">
                                                            <img  src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentResultCorrectonDocument::SUPPORTING_DOCUMENT]) ?>">
                                                        </figure>
                                                    </div>
                                       
                                                </div>
                                                <?php
                                            }
                                            else {
                                                ?>
                                             </div>
                                                <div class="col-6 document__withdata"">
                                                    <div class="document__data--image">
                                                        <h4>Preview</h4>
                                                        <figure>
                                                            <img height="100px" width="100px" id="support-document-image1" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                                                        </figure>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        <div class="col-6 document__withdata">
                                            <?php
                                            if (in_array($studentDocStatus[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT], $studentDocStatus)) {
                                             
                                                ?>
                                            <?=
                                                    $form->field($model, 'supporting_document_2', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='supportDocument2' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload2',])
                                                    ->label("<span class='is__form__label--title'>$documentLabel2</span>")
                                            ?>
                                            <?php
                                            }
                                            else {
                                                echo '<span class="is__form__label--title">Supporting Document</span>';
                                            }
                                            ?> 
                                            <?php if (!empty($studentDocuments[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT])) { ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Document</h4>
                                                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentResultCorrectonDocument::SUPPORTING_DOCUMENT]) ?>">
                                                            <img  src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentResultCorrectonDocument::SUPPORTING_DOCUMENT]) ?>">
                                                        </figure>
                                                    </div>
                                       
                                                </div>
                                                <?php
                                            }
                                            else {
                                                ?>
                                             </div>
                                                <div class="col-6 document__withdata"">
                                                    <div class="document__data--image">
                                                        <h4>Preview</h4>
                                                        <figure>
                                                            <img height="100px" width="100px" id="support-document-image2" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                                                        </figure>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        <div class="col-6 document__withdata">
                                            <?php
                                            if (in_array($studentDocStatus[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT], $studentDocStatus)) {
                                             
                                                ?>
                                            <?=
                                                    $form->field($model, 'supporting_document_3', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='supportDocument3' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload3',])
                                                    ->label("<span class='is__form__label--title'>$documentLabel3</span>")
                                            ?>
                                            <?php
                                            }
                                            else {
                                                echo '<span class="is__form__label--title">Supporting Document</span>';
                                            }
                                            ?> 
                                            <?php if (!empty($studentDocuments[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT])) { ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Document</h4>
                                                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentResultCorrectonDocument::SUPPORTING_DOCUMENT]) ?>">
                                                            <img  src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentResultCorrectonDocument::SUPPORTING_DOCUMENT]) ?>">
                                                        </figure>
                                                    </div>
                                       
                                                </div>
                                                <?php
                                            }
                                            else {
                                                ?>
                                             </div>
                                                <div class="col-6 document__withdata"">
                                                    <div class="document__data--image">
                                                        <h4>Preview</h4>
                                                        <figure>
                                                            <img height="100px" width="100px" id="support-document-image3" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                                                        </figure>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        <div class="col-6 document__withdata">
                                            <?php
                                            if (in_array($studentDocStatus[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT], $studentDocStatus)) {
                                             
                                                ?>
                                            <?=
                                                    $form->field($model, 'supporting_document_4', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='supportDocument4' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload4',])
                                                    ->label("<span class='is__form__label--title'>$documentLabel4</span>")
                                            ?>
                                            <?php
                                            }
                                            else {
                                                echo '<span class="is__form__label--title">Supporting Document</span>';
                                            }
                                            ?> 
                                            <?php if (!empty($studentDocuments[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT])) { ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Document</h4>
                                                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentResultCorrectonDocument::SUPPORTING_DOCUMENT]) ?>">
                                                            <img  src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentResultCorrectonDocument::SUPPORTING_DOCUMENT]) ?>">
                                                        </figure>
                                                    </div>
                                       
                                                </div>
                                                <?php
                                            }
                                            else {
                                                ?>
                                             </div>
                                                <div class="col-6 document__withdata"">
                                                    <div class="document__data--image">
                                                        <h4>Preview</h4>
                                                        <figure>
                                                            <img height="100px" width="100px" id="support-document-image4" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                                                        </figure>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        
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
