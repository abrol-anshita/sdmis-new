<?php

use result\models\LogPlaResultApi;

?>
<div id="statusUpdateResultPlaActionModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><i class="fa fa-bell"></i>Do you want to <strong id="modalTitleMsg"></strong> this Pla Result</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="is__form__label is__form__label__required is__form__label__with-info" for="">
                        <span class="is__form__label--title">New Status of Study Center: </span><strong id="scStatusNew"></strong>
                    </label>
                </div>
                <div class="form-group">
                    <label class="is__form__label is__form__label__required is__form__label__with-info" for="">
                        <span class="is__form__label--title">Reason for status update: </span><strong ></strong>
                    </label>
                    <select id="rejectReason" class="chzn-select">
                        <option value="">Select Reject Reason</option>
                        <?php foreach(LogPlaResultApi::getLogResultPlaRejectReasonArr() as $rkey => $rejectReason): ?>
                            <option value="<?=$rkey?>"><?=$rejectReason?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <p class="notyMessage">Comments</p>
                <div class="form-group">
                    <textarea class="form-conrol comments" placeholder="Comments..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="button grey small" data-dismiss="modal">Cancel</button>
                <button type="button" class="button blue small confirmStatusUpdateRequest">Confirm</button>
            </div>
        </div>
    </div>
</div>
