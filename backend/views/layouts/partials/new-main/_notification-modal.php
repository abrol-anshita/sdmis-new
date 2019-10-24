<?php
use common\models\MessageTemplate;
$params = [
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$docReasonList = MessageTemplate::findByType(MessageTemplate::TEMPLATE_DOC_REASON, $params);
?>
<div id="notificationModal"  class="modal c-modal designone size-600 fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><i class="fa fa-bell"></i>Message</h4>
            </div>
            <div class="modal-body">
                <p class="notyMessage">Choose a reason for disapprove this document.</p>
                <div class="form-group">
                    <select class="chzn-select document--reason">
                        <option value="">Select template</option>
                        <?php if(!empty($docReasonList)): ?>
                            <?php foreach ($docReasonList as $doc): ?>
                                <option value="<?= $doc['guid'] ?>"><?= $doc['template'] ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <textarea class="form-control reason" placeholder="Write a reason..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="c-button c-button-rounded c-button-inverse" data-dismiss="modal">Cancel</button>
                <button type="button" class="c-button c-button-rounded c-button-info confirmMessage">Confirm</button>
            </div>
        </div>
    </div>
</div>