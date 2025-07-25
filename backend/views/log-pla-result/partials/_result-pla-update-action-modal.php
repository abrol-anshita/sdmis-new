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
                <h4 class="modal-title"><i class="fa fa-bell"></i>Do you want to <strong id="modalTitleMsg"></strong> this ULLAS Result</h4>
            </div>
            <div class="modal-body">
                <div id="rejectReasonDetails" class="form-grider cop-form design1 required">
                    <div class="head-wrapper">
                        <div class="head-wrapper__title label-required">
                            <label class="head-wrapper__title-label fs14__medium" for="rejectReason"><span class="is__form__label--title">Reason for status update: </span><strong ></strong></label>
                        </div>
                    </div>
                    <div class="cop-form--container">
                        <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                            <select id="rejectReason" class="chzn-select">
                                <option value="">Select Reject Reason</option>
                                <?php foreach(LogPlaResultApi::getLogResultPlaRejectReasonArr() as $rkey => $rejectReason): ?>
                                    <option value="<?=$rkey?>"><?=$rejectReason?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <p class=" cop-form--help-block"></p>
                </div>
                <div id="resultDateDetails" class="form-grider cop-form design1 required" style="width: auto;">
                    <div class="head-wrapper">
                        <div class="head-wrapper__title label-required">
                            <label class="head-wrapper__title-label fs14__medium" for="resultDate">Result Date</label>
                        </div>
                    </div>
                    <div class="cop-form--container">
                        <input type="text" id="resultDate" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" autocomplete="off" placeholder="Result Date" aria-required="true" aria-invalid="false">
                    </div>
                    <p class=" cop-form--help-block"></p>
                </div>
                <div id="commentSection">
                    <p class="notyMessage">Comments</p>
                    <div class="form-group">
                        <textarea class="form-conrol comments" placeholder="Comments..."></textarea>
                    </div>
                </div>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="button grey small" data-dismiss="modal">Cancel</button>
                <button type="button" class="button blue small confirmStatusUpdateRequest">Confirm</button>
            </div>
        </div>
    </div>
</div>
