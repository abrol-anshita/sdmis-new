<?php
use yii\helpers\Html;

$geoBlockList = \common\models\MstGeoBlock::getGeoBlockDropdown(['districtCode' => $districtCode]);
?>
<div id="geoBlockEnterForAllAI"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel" style="z-index: 1060;">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="width: 580px;">
            <div class="modal-header" style="padding: 27px;"> 
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Update Block / Mandal / Taluk</h4>
            </div>
            <div class="modal-body">
                <form action="<?= \yii\helpers\Url::toRoute(['/study-center/save-geo-block', 'guid' => $guid]) ?>" method="POST" id="study-center-geo-block-modal">
                <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->getCsrfToken() ?>">

                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <div class="form-group">
                                <select name= "geo_block_code" class="chzn-select">
                                    <option value="">Select Geo Block</option>
                                    <?php foreach ($geoBlockList as $code => $name): ?>
                                        <option value="<?= $code ?>"><?= $name ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                
                    <div class="adm-u-flexed adm-u-justify-start cmt-20">
                        <?= Html::submitButton('Update', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="button grey small" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>