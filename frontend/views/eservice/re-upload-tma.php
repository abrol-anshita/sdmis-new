<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->registerJs('EserviceController.createUpdate();');
$this->title = $title;
?>

<?= $this->render('/layouts/partials/flash-message.php') ?>
<?php
$form = ActiveForm::begin([
            'id' => 'TmaCorrectionForm',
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
            <div class="is__section-head"><?php echo $title ?> Screen for Stream <?= Yii::$app->student->identity->stream_code ?> | 
                <?= \common\models\Course::getNameByCode(Yii::$app->student->identity->course_code) ?></div>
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
                                        
                                        <div class="col-6">
                                            <?=
                                                    $form->field($model, 'correction_type', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\Eservice::getCorrectionType($guid), ['class' => 'chzn-search chznSearchSingle'])
                                                    ->label('<span class="is__form__label--title">E-Service Type</span>');
                                            ?>
                                        </div>
                                        <div class="col-6">
                                            <?=
                                                $form->field($model, 'subject_code', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(\common\models\Subject::getSubjectDropdown(Yii::$app->student->identity->course_code,[
                                                    'tradeIsNull' => TRUE,
                                                    'code' => $subjectData
                                                ]), ['class' => 'chzn-search chznSearchSingle js-tmaSubject', 'prompt' => 'Select Subject'])
                                                ->label('<span class="is__form__label--title">Select Subject</span>');
                                            ?>
                                        </div>
                                        <div class="col-6">
                                            <?=
                                                $form->field($model, 'tma_medium_code', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(\common\models\Medium::getStudyMediumDropdown(), ['class' => 'chzn-search chznSearchSingle ', 'prompt' => 'Select Medium'])
                                                ->label('<span class="is__form__label--title">Select Medium</span>');
                                            ?>
                                        </div>
                                       <div class="col-12 js-previousTmaDiv hide">                 
                                            
                                            <div class="is__review-section--title"><span class="text">Previous TMA</span></div>
                                            <ul class="is__review-section__img-wrap">
                                                <li>
                                                    <iframe src="" class="js-prevTmaFrame" title=""  style="width: 500px;height: 300px;" ></iframe>
                                                </li>
                                            </ul>
                                            
                                        </div>
                                         
                                       <div class="col-12">
                                            <?=
                                                $form->field($model, 'new_tma', [
                                                'template' => "{label}\n <div class='custom-upload'><input id='newPhotograph' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: PDF, Max Size : 5MB)</span> \n{hint}\n{error}",
                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                )
                                                ->fileInput(['class' => 'd-none photoUpload', 'accept'=>"application/pdf"])
                                                ->label('<span class="is__form__label--title">Upload New TMA</span>')
                                            ?>
                                        </div>

                                        <div class="col-12 js-tmaPreviewDiv hide">                 
                                            
                                            <div class="is__review-section--title"><span class="text">Preview TMA</span></div>
                                            
                                            <ul class="is__review-section__img-wrap">
                                                
                                                <li>
                                                    <iframe src="" title="" class="js-tmaPreview" style="width: 500px;height: 300px;" ></iframe>
                                                </li>
                                            </ul>
                                            
                                        </div>
                                        
                                    </div>  
                                </div>
                            </div>
                        </div>
                        <?= $this->render('partials/_payment-gateway'); ?>
                    </div>

                    <div class="is__accordion__paging white--bg">
                        <input type="hidden" class="js-prevTmaId" name='previousTmaId'>
                        <input type="hidden" class="js-prevTmaMediumCode" name='previousTmaMediumCode'>
                        <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue duplicate-document-submit', 'id' => 'payNow', 'confirm'=> 'Are you Sure']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
