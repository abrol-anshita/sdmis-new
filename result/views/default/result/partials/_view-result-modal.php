<div class="modal-dialog" style="max-width:850px;width:100%">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            <h4 class="modal-title">View Result</h4>
        </div>
        <div class="modal-body widget__wrapper">
            <?= $this->render('_result.php', ['result' => $result]) ?>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn  button grey" data-dismiss="modal">Close</button>
        </div>
    </div>
</div>