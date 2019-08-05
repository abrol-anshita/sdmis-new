 <?php 
 use \common\models\Eservice;
 $studentFee = common\models\StudentFee::findById($model->student_fees_id);
 $deliveryTypeArr = \common\models\Eservice::getDeliveryType();
 ?>
<div class="clearfix"></div>
<div class="is__review-section--title has-margin-top-10"><span class="text">Eservice Details </span></div> 
<ul class="is__review-section__list">
    <li>
        <span class="is__review-section__list--field">Request ID</span>
        <span class="is__review-section__list--detail"><?= $model->request_id ?></span>
    </li>

    <li>
        <span class="is__review-section__list--field">Request Date</span>
        <span class="is__review-section__list--detail"><?= \components\Helper::convertNetworkTimeZone($model->created_on, 'd-m-Y', Yii::$app->timeZone, 'UTC'); ?></span>
    </li>

    <li>
        <span class="is__review-section__list--field">E-Service</span>
        <span class="is__review-section__list--detail"><?= $model->eservice->title ?></span>
    </li>

   
    <?php if(in_array($model->eservice_id, array(
                                    Eservice::PASS_CERTIFICATE,
                                    Eservice::MIGRATION_CERTIFICATE,
                                    Eservice::MARK_SHEET,
                                    Eservice::PROVISIONAL_CERTIFICATE,
                                    Eservice::ORIGINAL_MARKSHEET_PART_ADMISSION)) && isset($model->comments)):?>
     <li>
        <span class="is__review-section__list--field">Delivery Mode</span>
        <span class="is__review-section__list--detail"><?= isset($model->delivery_mode) ? $deliveryTypeArr[$model->delivery_mode]: '' ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Postal Address</span>
        <span class="is__review-section__list--detail"><?= isset($model->comments) ? $model->comments: '' ?></span>
    </li>
    <?php endif; ?>
                     
</ul>