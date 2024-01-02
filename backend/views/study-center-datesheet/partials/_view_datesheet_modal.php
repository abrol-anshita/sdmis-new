
<!-- Modal -->
<div class="modal fade" id="viewPdfModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="viewPdfModal" aria-hidden="true" data-keyboard="false" style="z-index:1051">
    <div class="modal-dialog" role="document" style="max-width: 90% !important; scroll-y:auto">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Datesheet</h5>
                <div class="pull-right" id="clockdiv"></div>
            </div>
            <div class="modal-body">
                <div class="is__form">
                    <div class="row">
                        <div class="col-12">
                            <object id="datesheet-viewer" data="" type="application/pdf" width="100%" height="500px">
                                <p>Unable to display PDF file. <a id="datesheet-link" href="">Download</a> instead.</p>
                            </object>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="button blue" data-dismiss="modal" aria-label="Close">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>
<script>
    function viwePdfFile(url) {
        $('#viewPdfModal').modal('show');
        $('#datesheet-viewer').attr('data', url);
        $('#datesheet-link').attr('href', url);
    }
</script>