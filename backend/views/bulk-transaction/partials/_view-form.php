<?php $status = false; ?>
<div class="modal-dialog content__preview modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <h4 class="modal-title"><i class="fa fa-edit"> </i> Transaction Details</h4>
        </div>
        <div class="modal-body">
            <ul class="c-review-section__list">
                <?php foreach ($payu['transaction_details'] as $transactionData): ?>
                    <?php foreach ($transactionData as $transKey => $transaction): ?>
                        <?php
                            if ($transKey === "status" && $transaction === "success") {
                                $status = true;
                            }
                        ?>
                        <li>
                            <span class="is__review-section__list--field"><?= $transKey ?> </span> &nbsp;:&nbsp; 
                            <span class="is__review-section__list--detail"><?= $transaction ?></span>
                        </li>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="modal-footer">
            <?php if($status):?>
                <!--<button class="c-button c-button-rounded c-button-success updateTransaction" data-id="">Update Transaction</button>-->
            <?php endif;?>
        </div>
    </div>
</div>