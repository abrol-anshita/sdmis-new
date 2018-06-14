<?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
?>

<div class="modal fade" id="subjectModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Select Subject</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="col-12">
                    <div class="form-group">
                        <label class="is__form__label is__form__label__required">
                            <span class="is__form__label--title">Subject</span>
                        </label>
                        <div class="chsn-noSearch">
                            <select id="studentMainSubject" class="chzn-search chznSearchSingle">
                                <option value="">Select Subject</option>
                                <?php foreach ($list as $key => $value) { ?>
                                    <option value="<?= $key; ?>"><?= $value; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="button button--small grey" data-dismiss="modal">Close</button>
                <button id="submitSubjectModal" type="button" class="button button--small blue">Submit</button>
            </div>
        </div>
    </div>
</div>