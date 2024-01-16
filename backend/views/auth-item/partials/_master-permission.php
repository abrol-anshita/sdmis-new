<?php

use common\models\AuthItem;

$masterPermissions = AuthItem::getMasterPermissionArr();
?>
<?php foreach($masterPermissions as $master => $permissions): ?>
<div class="col-md-4 col-sm-4">
    <div class="adm-basicBlock white adm-u-pad5_10">
        <div class="adm-c-sectionHeader design3">
            <div class="adm-c-sectionHeader__container p-0">
                <div class="adm-c-sectionHeader__label">
                    <div class="adm-c-sectionHeader__label__title fs16__medium"> <?=ucwords(strtolower(str_replace('_', ' ', $master)))?>(s)</div>
                </div>
            </div>
        </div>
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
<?php endforeach; ?>