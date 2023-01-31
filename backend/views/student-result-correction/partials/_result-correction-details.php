 <?php 
 use common\models\ResultCorrection;

 ?>
<div class="clearfix"></div>
<div class="u-generic__box design2">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Result Correction Details</div>
         
        </div>
                 
      </div>
    </div>
    <div class="adm-c-readOnly__screen__container">
              <ul class="adm-c-readOnly__screen__container__grid col2">
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Request ID</div>
                  <div class="field-value"><?= $model->request_id ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Request Date</div>
                  <div class="field-value"><?= \components\Helper::convertNetworkTimeZone($model->created_on, 'd-m-Y', Yii::$app->timeZone, 'UTC'); ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Correction Type</div>
                  <div class="field-value"><?= $model->resultCorrection->title ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Status</div>
                  <div class="field-value">
                      <?php if ($model->status === common\models\StudentResultCorrection::STATUS_VERIFIED) {
                        echo "Verified";
                        }else if($model->status === common\models\StudentResultCorrection::STATUS_VERIFIED_BY_SE){
                        echo "Verified by SE"; 
                        }else if($model->status === common\models\StudentResultCorrection::STATUS_FORWARDED){
                        echo "Forward To SE";    
                        }else if($model->status === common\models\StudentResultCorrection::STATUS_ASSIGNED){
                        echo "Assigned";    
                        }else if($model->status === common\models\StudentResultCorrection::STATUS_CLOSED){
                        echo "Approved";    
                        }else if($model->status === common\models\StudentResultCorrection::STATUS_REJECTED){
                        echo "Rejected";    
                        }else if($model->status === common\models\StudentResultCorrection::IS_NOT_PROCESS){
                        echo "Pending";    
                        }else if($model->status === common\models\StudentResultCorrection::DOC_REQUIRED){
                        echo "Doc Required";    
                        }
                      ?>
                   </div>
                </li>
              </ul>
            </div>
  </div> 
