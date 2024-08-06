<!-- Modal -->
<div class="modal fade " id="dashboardImageModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg ">
    <div class="modal-content">              
      <div class="modal-body">
      	<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            <a href="" target="_blank" rel="noopener noreferrer">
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
            <a href="" target="_blank" rel="noopener noreferrer">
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
            <a href="" target="_blank" rel="noopener noreferrer">
                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pariksah_pe_charcha.jpg" class="imagepreview" style="width: 100%;" > 
            </a>
      </div>
    </div>
  </div>
</div>

<!-- Modal to show popup to all students-->
<div class="modal fade" id="ApaarRegistrationModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg ">
    <div class="modal-content">              
      <div class="modal-body">
      	<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h3 style="font-size: 30px;width:100%; border-bottom: 1px solid #dee2e6;">Create your APAAR/ABC ID</h3>
        <a href="<?= yii\helpers\Url::toRoute(['/home/create-abc-apar-id', 'guid' => $studentModel->guid])?>" target="_blank" rel="noopener noreferrer">
            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/apaar-img.png" class="imagepreview"> 
        </a>
      </div>
      <div class="modal-footer" style="justify-content: left;">
          <button type="button" class="button button--small grey" data-dismiss="modal">Skip</button>
          <a style="margin-left: 5%" href="<?= yii\helpers\Url::toRoute(['/home/create-abc-apar-id', 'guid' => $studentModel->guid])?>" type="button" class="button button--small blue">Proceed</a>
      </div>
    </div>
  </div>
</div>