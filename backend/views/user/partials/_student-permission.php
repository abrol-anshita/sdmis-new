<?php
$corePermission = \common\models\Permission::extendedPermission();
$userPermissions = isset($userPermissions) ? $userPermissions : \common\models\UserPermission::findByUserId($model->id, ['resultCount' => common\models\caching\ModelCache::RETURN_ALL]);
$assignedPermission =yii\helpers\ArrayHelper::getColumn($userPermissions, 'permission_name');
?>
<div class="permission-section__managers-list--category">
    <form method="post" action="<?= yii\helpers\Url::toRoute(['user/permission']) ?>">
        <input type="hidden" name="<?= Yii::$app->request->csrfParam; ?>" value="<?= Yii::$app->request->csrfToken; ?>" />
        <input type="hidden" name="PermissionForm[guid]" value="<?= $model->guid ?>" />
        <div class="table__structure">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Modules</th>
                            <th>View</th>
                            <th>Add/Edit</th>
                            <th>Delete</th>
                            <th>Import</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($corePermission as $permissionKey => $permissionName): ?>
                            <tr class="permission__block">
                                <td><span><i class="text"><?= $permissionName ?></i></span></td>
                                <td><input type="checkbox" class="permission" name="PermissionForm[permission][]" value="<?= $permissionKey ?>" <?= (yii\helpers\ArrayHelper::isIn($permissionKey, $assignedPermission)) ? 'checked="checked"' : '' ?>/></td>
                                <td><input type="checkbox" class="permission" name="PermissionForm[permission][]" value="<?= 'ADD_EDIT_' . $permissionKey ?>" <?= (yii\helpers\ArrayHelper::isIn('ADD_EDIT_'.$permissionKey, $assignedPermission)) ? 'checked="checked"' : '' ?>/></td>
                                <td><input type="checkbox" class="permission" name="PermissionForm[permission][]" value="<?= 'DELETE_' . $permissionKey ?>" <?= (yii\helpers\ArrayHelper::isIn('DELETE_'.$permissionKey, $assignedPermission)) ? 'checked="checked"' : '' ?>/></td>
                                <td><i class="fa fa-close"></i></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <button class="btn theme-button adm-u-pad15_22 text-light mb-1" type="submit">Save</button>
             </div>
        </div>
    </form>
</div>