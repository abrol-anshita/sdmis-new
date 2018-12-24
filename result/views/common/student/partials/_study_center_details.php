<?php
$params = [
    'orderBy' => 'perference',
    'resultCount' => common\models\caching\ModelCache::RETURN_ALL,
    'resultFormat' => common\models\caching\ModelCache::RETURN_TYPE_OBJECT
];
$studentStudyCenters = \common\models\StudentStudyCenter::findByStudentId($model->id, $params);

$updateOrDelete = (!empty($model->enrollment_no)) ? FALSE : TRUE;
$url = 'student';
if (!Yii::$app->user->hasAdminRole() 
                && !Yii::$app->user->hasSubAdminRole()
                && !Yii::$app->user->hasMakerRole()
                && !Yii::$app->user->hasVerifierRole()) {
  $updateOrDelete = FALSE;  
}
if (Yii::$app->user->hasMakerRole()) {
    $url = 'modules/maker';
}
if (Yii::$app->user->hasVerifierRole()) {
    $url = 'modules/verifier';
}
?>
<div class="clearfix"></div>
<div class="is__review-section--title has-margin-top-10"><span class="text">Study Center Details
    <?php if ($updateOrDelete): ?>
        <a href="javascript:;" class="link-blue loadStudyCenter pull-right" data-guid="<?= $model->guid ?>" data-url="<?= $url ?>"><i class="fa fa-edit"></i></a>
    <?php endif; ?>
</span>
</div> 
<div class="table__structure">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Al Code</th>
                    <th>State</th>
                    <th>District</th>
                    <th>Center Name</th>
                    <th>Address</th>
                    <?php if ($updateOrDelete): ?><th></th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if ($studentStudyCenters !== NULL): ?>
                    <?php
                    $i = 1;
                    foreach ($studentStudyCenters as $center):
                        ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= $center->studyCenter->code ?></td>
                            <td><?= $center->studyCenter->stateCode->name ?></td>
                            <td><?= $center->studyCenter->districtCode->name ?></td>
                            <td><?= $center->studyCenter->name ?></td>
                            <td><?= $center->studyCenter->address1 ?></td>
                            <?php if ($updateOrDelete && $center->perference !== 1): ?>
                                <td><a href="javascript:;" class="deleteStudyCenter" style="color:#e73c51" data-url="<?= $url ?>" data-guid="<?= $model->guid ?>" data-id="<?= $center['study_center_id'] ?>"><i class="fa fa-trash"></i></a></td>
                            <?php endif; ?>
                            <?php if ($updateOrDelete && $center->perference == 1): ?>
                                <td>&nbsp;</td>
                            <?php endif; ?>
                        </tr>
                        <?php
                        $i++;
                    endforeach;
                    ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">No Study Center Found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>