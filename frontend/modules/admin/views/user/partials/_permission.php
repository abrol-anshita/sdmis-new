<?php

$permissionList = [
    [
        'icon' => 'fa fa-folder-open-o',
        'name' => 'Courses',
        'value' => 'COURSE'
    ],
    [
        'icon' => 'fa fa-caret-square-o-right',
        'name' => 'Course Groups',
        'value' => 'COURSE_GROUP'
    ],
    [
        'icon' => 'fa fa-exchange',
        'name' => 'Course Group Subjects',
        'value' => 'COURSE_GROUP_SUBJECT'
    ],
    [
        'icon' => 'fa fa-clipboard',
        'name' => 'Subjects',
        'value' => 'SUBJECT'
    ],
    [
        'icon' => 'fa fa-user-plus',
        'name' => 'Users',
        'value' => 'USER'
    ],
    [
        'icon' => 'fa fa-calendar-o',
        'name' => 'Mediums',
        'value' => 'MEDIUM'
    ],
    [
        'icon' => 'fa fa-money',
        'name' => 'Fees',
        'value' => 'FEES'
    ],
    [
        'icon' => 'fa fa-money',
        'name' => 'Fee Details',
        'value' => 'FEE_DETAIL'
    ],
    [
        'icon' => 'fa fa-window-restore',
        'name' => 'Boards',
        'value' => 'BOARD'
    ],
    [
        'icon' => 'fa fa-id-card-o',
        'name' => 'Streams',
        'value' => 'STREAM'
    ],
    [
        'icon' => 'fa fa-envelope-open-o',
        'name' => 'Blocks',
        'value' => 'BLOCK'
    ],
    [
        'icon' => 'fa fa-envelope-open-o',
        'name' => 'Block Dates',
        'value' => 'BLOCK_DATE'
    ],
    [
        'icon' => 'fa fa-cogs',
        'name' => 'Permissions',
        'value' => 'PERMISSION'
    ],
    [
        'icon' => 'fa fa-cogs',
        'name' => 'Academic Year',
        'value' => 'ACADEMIC_YEAR'
    ],
];
$userPermissions = \common\models\UserPermission::findByUserId($model->id, ['resultCount' => common\models\caching\ModelCache::RETURN_ALL]);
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
                            <th>Create</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($permissionList as $permission): ?>
                        <tr class="permission__block">
                            <td><span><i class="icon <?= $permission['icon'] ?>"></i> <i class="text"><?= $permission['name'] ?></i></span></td>
                            <td><input type="checkbox" class="permission view" name="PermissionForm[permission][]" value="<?= $permission['value'] ?>" <?= (yii\helpers\ArrayHelper::isIn($permission['value'], $assignedPermission)) ? 'checked="checked"' : '' ?>/></td>
                            <td><input type="checkbox" class="permission" name="PermissionForm[permission][]" value="ADD_<?= $permission['value'] ?>" <?= (yii\helpers\ArrayHelper::isIn('ADD_'.$permission['value'], $assignedPermission)) ? 'checked="checked"' : '' ?>/></td>
                            <td><input type="checkbox" class="permission" name="PermissionForm[permission][]" value="EDIT_<?= $permission['value'] ?>" <?= (yii\helpers\ArrayHelper::isIn('EDIT_'.$permission['value'], $assignedPermission)) ? 'checked="checked"' : '' ?>/></td>
                            <td><input type="checkbox" class="permission" name="PermissionForm[permission][]" value="DELETE_<?= $permission['value'] ?>" <?= (yii\helpers\ArrayHelper::isIn('DELETE_'.$permission['value'], $assignedPermission)) ? 'checked="checked"' : '' ?>/></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <button class="button blue small" type="submit">Save</button>
             </div>
        </div>
    </form>
</div>