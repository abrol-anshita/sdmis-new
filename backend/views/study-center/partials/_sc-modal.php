<?php 
$studyCenters = \common\models\StudyCenter::getStudyCenterDropdown();
?>
<div id="scModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel">
    <div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            <h4 class="modal-title">Choose New Study Center</h4>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <div class="form-group">
                        <select class="chzn-select new-sc">
                            <option value="">Select Study Center</option>
                            <?php foreach ($studyCenters as $id => $sc): ?>
                                <option value="<?= $id ?>"><?= $sc ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary updateStudyCenter">Update</button>
        </div>
    </div>
</div>
</div>
