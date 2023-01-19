<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->registerJs('StudentResultCorrectionController.createUpdate();');
$label = "Student Result Correction";
$url =  Url::toRoute(['/student-result-correction/index']);
$this->title = $title;

$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['/home/index'])];
$this->params['breadcrumb'][] = ['label' => $label, 'url' =>$url];
$this->params['breadcrumb'][] = ['label' => $title, 'class' => 'active'];

$docStatus = common\models\StudentResultCorrection::DOC_REQUIRED;
$appStatus = [
    common\models\StudentResultCorrection::STATUS_APPROVED,
    common\models\StudentResultCorrection::STATUS_VERIFIED,
    common\models\StudentResultCorrection::STATUS_REJECTED
];
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">   
    <div class="col-md-12 col-sm-12 col-xs12 cmt-20">
        <div class="adm-basicBlock white adm-u-pad20_25">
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
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    <div class="row">
        <?php if(common\models\StudentResultCorrection::DOC_REQUIRED || common\models\StudentResultCorrection::IS_NOT_PROCESS): ?>
        <div class="col-6 document__withdata">           
            <?=
                    $form->field($model, 'supporting_document', [
                    'template' => "{label}\n <div class='custom-upload'><input id='supportDocument1' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF/PDF, Max Size : 5MB)</span> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                    )
                    ->fileInput(['class' => 'd-none upload',])
                    ->label("<span class='is__form__label--title'>Supporting Document 1</span>")
            ?>           
        </div>
        <?php endif; ?>
        <?php if (!empty($documents[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT])) { ?>
                <div class="document__data">
                    <div class="document__data--image">
                        <h4>Document</h4>
                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($documents[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT]) ?>">
                            <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($documents[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT]) ?>">
                        </figure>
                    </div>
                </div>
                <?php
            }
            else {
                ?>
        <div class="col-6 document__withdata"">
            <div class="document__data--image">
                <h4>Preview</h4>
                <figure>
                    <img height="100px" width="100px" id="support-document-image1" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                </figure>
            </div>
            <div class="document__data--content">
                    <h4>Comment</h4>
                    <?= !empty($documentComments[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT]) && $docStatus[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT] == 1 ? $documentComments[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT] : '' ?>
                    </div>
        </div> 
        <?php } ?>
        <?= $form->field($model, 'supporting_document')->hiddenInput()->label(false); ?>
        <?php if(common\models\StudentResultCorrection::DOC_REQUIRED || common\models\StudentResultCorrection::IS_NOT_PROCESS): ?>
        <div class="col-6 document__withdata">             
            <?=
                    $form->field($model, 'supporting_document_2', [
                    'template' => "{label}\n <div class='custom-upload'><input id='supportDocument2' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF/PDF, Max Size : 5MB)</span> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                    )
                    ->fileInput(['class' => 'd-none upload2',])
                    ->label("<span class='is__form__label--title'>Supporting Document 2</span>")
            ?>            
        </div>
        <?php endif; ?>
        <?php if (!empty($documents[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT2])) { ?>
                <div class="document__data">
                    <div class="document__data--image">
                        <h4>Document</h4>
                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($documents[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT2]) ?>">
                            <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($documents[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT2]) ?>">
                        </figure>
                    </div>
                </div>
                <?php
            }
            else {
                ?>
        <div class="col-6 document__withdata"">
            <div class="document__data--image">
                <h4>Preview</h4>
                <figure>
                    <img height="100px" width="100px" id="support-document-image2" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                </figure>
            </div>
            <div class="document__data--content">
            <h4>Comment</h4>
            <?= !empty($documentComments[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT2]) && $docStatus[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT2] == 2 ? $documentComments[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT2] : '' ?>
            </div>
        </div> 
        <?php } ?>
        <?= $form->field($model, 'supporting_document_2')->hiddenInput()->label(false); ?>
        <?php if(common\models\StudentResultCorrection::DOC_REQUIRED || common\models\StudentResultCorrection::IS_NOT_PROCESS): ?>
        <div class="col-6 document__withdata">           
            <?=
                    $form->field($model, 'supporting_document_3', [
                    'template' => "{label}\n <div class='custom-upload'><input id='supportDocument3' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF/PDF, Max Size : 5MB)</span> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                    )
                    ->fileInput(['class' => 'd-none upload3',])
                    ->label("<span class='is__form__label--title'>Supporting Document 3</span>")
            ?>            
        </div>
        <?php endif; ?>
         <?php if (!empty($documents[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT3])) { ?>
                <div class="document__data">
                    <div class="document__data--image">
                        <h4>Document</h4>
                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($documents[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT3]) ?>">
                            <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($documents[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT3]) ?>">
                        </figure>
                    </div>
                </div>
                <?php
            }
            else {
                ?>
        <div class="col-6 document__withdata"">
            <div class="document__data--image">
                <h4>Preview</h4>
                <figure>
                    <img height="100px" width="100px" id="support-document-image3" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                </figure>
            </div>
            <div class="document__data--content">
                    <h4>Comment</h4>
                    <?= !empty($documentComments[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT3]) && $docStatus[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT3] == 3 ? $documentComments[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT3] : '' ?>
                    </div>
        </div>
         <?php } ?>
        <?= $form->field($model, 'supporting_document_3')->hiddenInput()->label(false); ?>
        <?php if(common\models\StudentResultCorrection::DOC_REQUIRED || common\models\StudentResultCorrection::IS_NOT_PROCESS): ?>
        <div class="col-6 document__withdata">             
            <?=
                    $form->field($model, 'supporting_document_4', [
                    'template' => "{label}\n <div class='custom-upload'><input id='supportDocument4' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF/PDF, Max Size : 5MB)</span> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                    )
                    ->fileInput(['class' => 'd-none upload4',])
                    ->label("<span class='is__form__label--title'>Supporting Document 4</span>")
            ?>           
        </div>
         <?php endif; ?>
        <?php if (!empty($documents[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT4])) { ?>
                <div class="document__data">
                    <div class="document__data--image">
                        <h4>Document</h4>
                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($documents[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT4]) ?>">
                            <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($documents[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT4]) ?>">
                        </figure>
                    </div>
                </div>
                <?php
            }
            else {
                ?>
           <div class="col-6 document__withdata"">
               <div class="document__data--image">
                   <h4>Preview</h4>
                   <figure>
                       <img height="100px" width="100px" id="support-document-image4" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                   </figure>
               </div>
               <div class="document__data--content">
                    <h4>Comment</h4>
                    <?= !empty($documentComments[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT4]) && $docStatus[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT4] == 4 ? $documentComments[\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT4] : '' ?>
                    </div>
           </div>
        <?php } ?>
        <?= $form->field($model, 'supporting_document_4')->hiddenInput()->label(false); ?>
        <?php if(common\models\StudentResultCorrection::DOC_REQUIRED || common\models\StudentResultCorrection::IS_NOT_PROCESS): ?>
            <div class="col-12">               
                <?=
                $form->field($model, 'comments')->textArea([
                    'id' => 'comments',
                    'class' => 'form-control',
                    'rows' => 10,
                    'style' => 'height:auto !important;',
                    'placeholder' => 'Student Result Correction Verified !',
                    'value' => 'Student Result Correction Verified !'
                ])->label('<span class="is__form__label--title">Comments (If any)</span>');
                ?>               
            </div>  
            <?php endif; ?>
            <div class="col-3">
                <div class="form-actions buttons-multiple  cmt-20">
                    <?= Html::submitButton('Submit', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button ml-3 mb-3', 'name' => 'button']) ?>
                </div>
            </div>
        </div>
    </div>  
        <?php ActiveForm::end(); ?>
        </div>
    </div> 
</div>