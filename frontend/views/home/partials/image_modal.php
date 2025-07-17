<!-- Modal -->
<div class="modal fade " id="dashboardImageModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg ">
    <div class="modal-content">              
      <div class="modal-body">
      	<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            <a href="" target="_blank">
                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/WelcomeLetterNew.jpg" class="imagepreview" style="width: 100%;" > 
            </a>
      </div>
    </div>
  </div>
</div>


<!-- Modal -->
<div class="modal fade " id="dashboardImageModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg ">
    <div class="modal-content">              
      <div class="modal-body">
      	<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            <a href="" target="_blank">
                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/Manodarpan_popup.JPG" class="imagepreview" style="width: 100%;" > 
            </a>
      </div>
    </div>
  </div>
</div>

<!-- Modal to show popup to all students-->
<div class="modal fade " id="dashboardImageModalForAll" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg ">
    <div class="modal-content">              
      <div class="modal-body">
      	<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            <a href="" target="_blank">
                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pariksah_pe_charcha.jpg" class="imagepreview" style="width: 100%;" > 
            </a>
      </div>
    </div>
  </div>
</div>

<!-- Modal to show popup to all students-->
<!-- <div class="modal fade" id="ApaarRegistrationModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg ">
    <div class="modal-content">              
      <div class="modal-body">
      	<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h3 style="font-size: 30px;width:100%; border-bottom: 1px solid #dee2e6;">Create your APAAR/ABC ID</h3>
        <a href="</?= yii\helpers\Url::toRoute(['/home/create-abc-apar-id', 'guid' => $studentModel->guid])?>" target="_blank">
            <img src="</?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/apaar-img.png" class="imagepreview"> 
        </a>
      </div>
      <div class="modal-footer" style="justify-content: left;">
          <button type="button" class="button button--small grey" data-dismiss="modal">Skip</button>
          <a style="margin-left: 5%" href="</?= yii\helpers\Url::toRoute(['/home/create-abc-apar-id', 'guid' => $studentModel->guid])?>" type="button" class="button button--small blue">Proceed</a>
      </div>
    </div>
  </div>
</div> -->
<!-- Modal Leaflet to show popup to all students-->
<div id="LeafletModalForAll"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel" style="z-index: 1060;">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="width: 580px;">
            <div class="modal-header" style="padding: 27px;"> 
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                
            </div>
            <div class="modal-body">
              <a href="javascript:;">
                <iframe src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/pdf/CS_Leaflet.pdf" title="" style="width: 550px;height: 400px;" ></iframe>
              </a>
            </div>
            <div class="modal-footer">
                <button type="button" class="button grey small" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>