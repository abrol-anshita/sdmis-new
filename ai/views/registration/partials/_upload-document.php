<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\CenterRegistration;

$documents = [];
if (!empty($model->id)) {
    $enterRegistrationDocument = \common\models\CenterRegistrationDocument::findByCenterRegistrationId($model->id, [
                'selectCols' => [
                    'media.id AS mediaId', 'media.filename', 'media.cdn_path', 'center_registration_document.*'
                ],
                'joinMedia' => 'innerJoin',
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL]);
    if (!empty($enterRegistrationDocument)) {
        foreach ($enterRegistrationDocument as $docs) {
            $documents[] = [
                'id' => $docs['id'],
                'type' => $docs['type'],
                'mediaId' => $docs['mediaId'],
                'fileName' => $docs['filename'],
                'cdnPath' => $docs['cdn_path']
            ];
        }
    }
}
?>
<?php
$form = ActiveForm::begin([
    'id' => 'AccreditationForm',
    'options' => [
        'class' => 'widget__wrapper-searchFilter',
        'autocomplete' => 'off',
        'enctype' => 'multipart/form-data'
    ],
]);
?>
    <div class="is__form white--bg is__form-designTwo">
        <div class="row">
            <div class="col-12">
                <div id="" class="is__section-head d2">
                    Upload Documents
                </div>
            </div>
        </div>
        <div class="document--section" data-center-registration-guid="<?= $model->guid ?>">
            <div class="row">
                <div class="col-md-4 col-12">
                    <div class="form-group">
                        <label>Document Type</label>
                        <select class="chzn-search chznSearchSingle document-type">
                            <option value=""> Select Document Type </option>
                            <?php 
                            $i = 1;
                            foreach (\common\models\CenterRegistrationDocument::getTypeDropdown() as $id => $name): ?>
                                <option value="<?= $id ?>"> <?= $i . '. '. $name ?> </option>
                            <?php $i++; endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="form-group field-registrationform- required">
                        <label>&nbsp;&nbsp;</label>
                        <div class="custom-upload">
                            <input type="text" class="form-control is__form__field inputUploadDoc" placeholder="Upload your file (type: jpg,pdf)" name="Upload your file"><label>
                                <span class="custom-upload--button" data-cls="regDynamicDocs">
                                    <i class="fa fa-upload"></i> Browse…<input type="hidden" name="file" value="">
                                    <input type="file"  class="d-none upload docFileUpload" accept="image/x-png,image/jpeg,application/pdf" name="file" >
                                </span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <button type="submit" class="button button--small button--radius blue uploadFile" style="margin-top:20px;">Upload</button>
                </div>
                <div class="col-12">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Preview Document</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="addedDocuments">
                            <?php if (!empty($documents)): ?>
                                <?php foreach ($documents as $uploadedDocument): ?>
                                    <tr>
                                        <td><?= \common\models\CenterRegistrationDocument::getDropdownTypeName($uploadedDocument['type']) ?></td>
                                        <td><a href="<?= Yii::$app->amazons3->getPrivateMediaUrl($uploadedDocument['cdnPath']) ?>" target="_blank"><img height="50" width="50" class="img-doc" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($uploadedDocument['cdnPath']) ?>"/></a></td>
                                        <td><a href="javascript:;" class="deleteDocs" data-id="<?= $uploadedDocument['id'] ?>" style="color:red;" title="Remove Document"><i class="fa fa-close"></i></a></td>
                                    </tr> 
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <tr class="noDocData" style="<?= count($documents) > 0 ? 'display:none;' : '' ?>">
                                <td colspan="3"><p class="text-center">No documents uploaded yet.</p></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="next-section">
            <div class="row">
                <div class="col-12">
                    <div class="is__button__container is__button__container--right">
                        <a id="state-reset" href="<?= yii\helpers\Url::toRoute(['registration/bank-details']) ?>" class="button button--right-res-full button--small button--radius blue" name="button">Back</a>
                        <?= Html::submitButton('Next', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'submitButton']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php ActiveForm::end(); ?>