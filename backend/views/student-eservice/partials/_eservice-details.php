 <?php 
 use \common\models\Eservice;
 $deliveryTypeArr = \common\models\Eservice::getDeliveryType();
 ?>
<div class="clearfix"></div>
<div class="u-generic__box design2">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Eservice Details</div>
         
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
                  <div class="field-label">E-Service</div>
                  <div class="field-value"><?= $model->eservice->title ?></div>
                </li>
                <?php if(in_array($model->eservice_id, array(
                                    Eservice::PASS_CERTIFICATE,
                                    Eservice::MIGRATION_CERTIFICATE,
                                    Eservice::MARK_SHEET,
                                    Eservice::PROVISIONAL_CERTIFICATE,
                                    Eservice::ORIGINAL_MARKSHEET_PART_ADMISSION)) && isset($model->comments)):?>


                <li class="adm-c-readOnly__screen__container__list">
                                <div class="field-label">Delivery Mode</div>
                                <div class="field-value"><?= isset($model->delivery_mode) ? $deliveryTypeArr[$model->delivery_mode]: '' ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                                <div class="field-label">Postal Address</div>
                                <div class="field-value"><?= isset($model->comments) ? $model->comments: '' ?></div>
                </li>
                <?php endif; ?>
              </ul>
            </div>
  </div> 
