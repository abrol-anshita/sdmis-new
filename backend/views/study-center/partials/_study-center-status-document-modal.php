
<!-- Modal -->
<div class="modal fade" id="viewDocumentModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="viewDocumentModal" aria-hidden="true" data-keyboard="false" style="z-index:1051">
    <div class="modal-dialog" role="document" style="max-width: 90% !important; scroll-y:auto">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Supporting Document</h5>
                <div class="pull-right" id="clockdiv"></div>
            </div>
            <div class="modal-body">
                <div class="is__form">
                    <div class="row">
                        <div class="col-12">
                            <object id="pdf-viewer" data="" type="application/pdf" width="100%" height="500px">
                                <p>Unable to display PDF file. <a id="pdf-link" href="">Download</a> instead.</p>
                            </object>
                            <img id="image-viewer" src="" width="100%">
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
    function viewDocument(url, type) {
        $('#pdf-viewer').attr('data', '');
        $('#pdf-link').attr('href', '');
        $('#image-viewer').attr('src', '');
        if (type == 'attachment') {
            $('#viewDocumentModal').modal('show');
            $('#pdf-viewer').attr('data', url);
            $('#pdf-link').attr('href', url);
        } else if (type == 'image') {
            $('#viewDocumentModal').modal('show');
            $('#image-viewer').attr('src', url);
        }
        
    }
</script>