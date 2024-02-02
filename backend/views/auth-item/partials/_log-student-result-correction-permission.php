<?php

use common\models\AuthItem;

$permissions = AuthItem::getLogStudentResultCorrectionPermissionArr();
?>
<div class="col-12">
    <div class="adm-basicBlock white">
        <div class="adm-c-accordion withIcon withArrow IconSize20 infoBg colorLight">
            <div id="accordion30" class="according">
                
                <div class="card">
                    <div class="card-header">
                    <a class="card-link" data-toggle="collapse" href="#accordionV30"><strong>Log Student Result Correction(s)</strong>
                        </a>
                    </div>                        
                    <div id="accordionV30" class="collapse" data-parent="#accordion30">
                        <div class="card-body">
                            <div class="adm-c-form adm-c-form-xs">
                                <div class="adm-u-flexed adm-u-justify-btw cmb-20">
                                    <div class="adm-c-buttonset md">
                                        <?php foreach ($permissions as $key => $permission) : ?>
                                                <div class="adm-c-formSelectors design1 design1--blackCLr cmb-10">
                                                    <input id="<?= $key ?>" type="checkbox" class="permission-checkbox" name="permissions[]" value="<?= $key ?>" <?= \yii\helpers\ArrayHelper::isIn($key, $selectedPermission) ? "checked='checked'" : '' ?>>
                                                    <label for="<?= $key ?>"><?= $permission ?></label>
                                                </div>
                                        <?php endforeach; ?>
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