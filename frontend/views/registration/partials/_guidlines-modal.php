<!-- Modal -->
<div class="modal fade" id="guidlinesModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="guidlinesModal" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?= $guidlines['title']; ?></h5>
                <button type="button" class="close" data-dismiss="modal">×</button>
            </div>
            <div class="modal-body">
                <div class="is__form">
                    <div class="row">
                        <?= $guidlines['template']; ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>