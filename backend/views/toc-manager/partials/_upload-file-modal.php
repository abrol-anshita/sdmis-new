<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;
?>
<div id="prevSubjectsModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Upload Failed Marksheet </h4>
            </div>
            <div class="modal-body">
                <?php
                    $form = ActiveForm::begin([
                        'id' => 'UploadFile',
                        'action' => Url::toRoute(['/toc-manager/upload-file']),
                        'method' => 'post',
                        'options' => ['enctype' => 'multipart/form-data']
                    ]);
                ?>
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <?=
                                $form->field($model, "file", [
                                    'template' => "{label}\n<div class='custom-upload'><input  type='text' class='showFile' placeholder='Upload only image file...' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i>Browse… 
                                                {input}</span></label></div>\n{error}",
                                ])->fileInput(['class' => 'hide filepicker'])->label('Select File')
                                ?>
                            </div>
                        </div>
                        <div class="hide">
                            <?= $form->field($model, 'student_id')->hiddenInput(['class' => 'student']); ?>
                        </div>
                    </div>
                </div>
                <div class="row has-margin-top-20">
                    <div class="col-md-12 col-xs-12">
                        <div class="form-group">
                            <div class="grouping equal-button grouping__leftAligned">
                                <?= yii\bootstrap\Html::submitButton("Upload", ['class' => 'button blue small', 'name' => 'button']) ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php \yii\bootstrap\ActiveForm::end(); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>