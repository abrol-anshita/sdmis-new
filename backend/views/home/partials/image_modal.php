<div id="dashboardImageModalForAllAI"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel" style="z-index: 1060;">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="width: 580px;">
            <div class="modal-header" style="padding: 27px;"> 
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                
            </div>
            <div class="modal-body">
              <a href="javascript:;">
                <iframe src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/pdf/conduct-of-pcp.pdf" title="" style="width: 550px;height: 400px;" ></iframe>
              </a>
            </div>
            <div class="modal-footer">
                <button type="button" class="button grey small" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<div id="AIRenewalModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel" style="z-index: 1060;">
    <div class="modal-dialog" role="document" style="max-width: 75% !important;">
        <div class="modal-content" >
            <div class="modal-header" style="padding: 27px;"> 
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                
            </div>
            <div class="modal-body">
              <a href="javascript:;">
                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/ai-renewal-late-fee.jpeg" title="" style="width: 100%" >
              </a>
            </div>
            <div class="modal-footer">
                <button type="button" class="button grey small" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>