
<?php
$studyCenters = common\models\StudyCenter::getStudyCenterDropdown();
?>
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            <h4 class="modal-title">Student AI Center(s)</h4>
        </div>
        <div class="modal-body">
            <p>Incase Allocate AI Center want to change enrollment number  </p>
            <div class="form-group">
                <div class='cog-select'>
                    <select class="chzn-select firstStudyCenter">
                        <option value="">Select AI Center</option>
                        <?php foreach ($studyCenters as $id => $center): ?>
                            <?php
                            if (!\yii\helpers\ArrayHelper::isIn($id, $availableStudyCenters)) {
                                continue;
                            }
                            ?>
                            <option value="<?= $id ?>"><?= $center ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <div class='cog-select'>
                    <select class="chzn-select secondStudyCenter">
                        <option value="">Select AI Center</option>
                        <?php foreach ($studyCenters as $id => $center): ?>
                            <?php
                            if (!\yii\helpers\ArrayHelper::isIn($id, $availableStudyCenters)) {
                                continue;
                            }
                            ?>
                            <option value="<?= $id ?>"><?= $center ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <div class='cog-select'>
                    <select class="chzn-select thirdStudyCenter">
                        <option value="">Select AI Center</option>
                        <?php foreach ($studyCenters as $id => $center): ?>
                            <?php
                            if (!\yii\helpers\ArrayHelper::isIn($id, $availableStudyCenters)) {
                                continue;
                            }
                            ?>
                            <option value="<?= $id ?>"><?= $center ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary updateStudyCenter">Update</button>
        </div>
    </div>
</div>
