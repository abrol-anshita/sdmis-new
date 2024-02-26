<?php

use common\models\AuthItem;

$masterPermissions = AuthItem::getModulePermissionArr();
?>
<div class="col-12">
    <div class="adm-basicBlock white">
        <div class="adm-c-accordion withIcon withArrow IconSize20 infoBg colorLight">
            <div id="accordion29" class="according">
                <?php
                $i = 1;
                foreach($masterPermissions as $master => $permissions): ?>
                <div class="card">
                    <div class="card-header">
                    <a class="card-link" data-toggle="collapse" href="#accordionV29<?=$i?>"><strong><?=ucwords(strtolower(str_replace('_', ' ', $master)))?>(s)</strong>
                        </a>
                    </div>                        
                    <div id="accordionV29<?=$i?>" class="collapse" data-parent="#accordion29<?=$i?>">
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
                <?php 
                $i++;
                endforeach; ?>
            </div>                     
        </div>
    </div>
</div>
