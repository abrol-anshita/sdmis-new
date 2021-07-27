<?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
?>
<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Select nearest post office</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <div class="col-12">
                <div class="form-group">
                    <!-- <label class="is__form__label is__form__label__required">
                        <span class="is__form__label--title">Post Office</span>
                    </label> -->
                    <div class="chsn-noSearch">
                        <?php foreach($postOfficeDetails as $postOfficeDetail):
                            // print_r($postOfficeDetail);die;
                            ?>
                        <input name="postoffice" type="radio" id="<?=preg_replace("/\s+/", "", $postOfficeDetail['Name']);?>" value="<?=$postOfficeDetail['Name']?>">
                        <label for="<?=preg_replace("/\s+/", "", $postOfficeDetail['Name']);?>" class="is__form__label">
                            <span class="is__form__label--title"><?=$postOfficeDetail['Name']?>, <?=$postOfficeDetail['District']?></span>
                        </label><br>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="button button--small grey" data-dismiss="modal" onclick="$('#postOfficeModal').modal('hide')">Close</button>
            <button id="submitPostOfficeModal" type="button" class="button button--small blue">Submit</button>
        </div>
    </div>
</div>