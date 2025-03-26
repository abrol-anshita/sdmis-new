<?php

use yii\helpers\Html;
use yii\helpers\Url;
use common\models\StudyCenter;
use common\models\location\State;
use common\models\location\District;
use common\models\OtherFee;

$genderList = StudyCenter::getGenderForList();
?>
<div class="studycenter__main-content fullwidth">
<?php if(!empty($studyCenterData)){ $key = 1; ?>
<?php foreach($studyCenterData as $value): ?>
    <?php //echo "<pre>";print_r($value);exit; ?>
    <div class="studycenter__main-content--tile">
        <div class="ai-data">
            <?= $key++.". ". $value['name']?>
            <span class="ai-code"><?= $value['code']?>
                <?php
                    if($value['is_active'] == StudyCenter::STATUS_ACTIVE){
                        echo ' <span class="text-primary">(Active)</span>';
                    }elseif($value['is_active'] == StudyCenter::STATUS_DISACCREDITED){
                        echo ' <span class="text-danger">(Disaccredited)</span>';
                    }else{
                        echo ' <span class="text-danger">(Inactive)</span>';
                    }
                ?>
        </div>
        <div class="ai-address">
            <p><?= $value['address1']?> <?= !empty($value['address2']) ? ' '.$value['address2'] : ''?>  <?= !empty($value['address3']) ? ' '. $value['address3'] : '' ?></p>
            <p><?= !empty($value['district_code']) ? ' '. District::getName($value['district_code']) : '' ?> <?= !empty($value['state_code']) ? ', '. State::getName($value['state_code']) : '' ?></p>
            <p> Regional Centre : <?php echo $value['regional_center_code'].' - ' .\common\models\Regional::getName($value['regional_center_code']); ?></p>
            <p><?= !empty($value['mobile_no']) ? ' Mobile No: '.$value['mobile_no']: ''?> <?= !empty($value['phone_no']) ? ' Phone No: '.$value['phone_no'] : ''?> <?= !empty($value['email']) ? ' Email: '. $value['email'] : ''?></p>
            <p>Accreditation Date - <?= !empty($value['accreditation_date']) ? date('d-m-Y',strtotime($value['accreditation_date'])) : ''?> </p>
            <p>Renewal Date - <?= !empty($value['accreditation_expiry_date']) ? date('d-m-Y',strtotime($value['accreditation_expiry_date'])) : ''?>
                <?php
                    $currentDate = date('d-m-Y'); 
                    $expiryDate = !empty($value['accreditation_expiry_date']) ? date('d-m-Y', strtotime($value['accreditation_expiry_date'])) : null;
                    
                        if($value['renewal_required'] == 1 && $currentDate > $expiryDate){
                        ?>
                        <a href="<?= Yii::$app->params['adminDomain'] ."/auth/non-functional-renewal?code=" . $value['code'] ?>" class="ai-code button  button--small blue">Pay Now</a>
                <?php } ?>
            </p>
        </div>
        <div class="ai-otherinfo">
            <span class="ai-pincode"><strong>Pincode</strong> <?= $value['pincode']?></span>
            <span class="ai-total-seats"><strong>Total Seats</strong> <?= $value['seat']['total']?></span>
            <?php $balanceSeats = ($value['seat']['total'] - $value['seat']['consumed']); ?>
            <span class="ai-balancs-seats"><strong>Balance Seats</strong> <?=  $balanceSeats < 0 ? 0 : $balanceSeats ?></span>
            <span class="ai-course"><strong>Course</strong> <?= $value['course'] ?></span>
            <span class="ai-gender"><strong>Study Medium</strong> <?= $value['medium'] ?></span> 
            <span class="ai-gender"><strong>Gender</strong> <?= isset($genderList[$value['gender_for']])? $genderList[$value['gender_for']]: '-' ?></span> 
            <span class="ai-science-only"><strong>Science Available</strong> <?= $value['is_science'] == 1 ? 'Yes' : 'No' ?></span> 
        </div>
    </div>                   
<?php endforeach;?>
<?php }else{ ?>
    <?php if(!empty($model->country_code)){ ?>
        <p class="text-center">No study centers found</p>
    <?php } ?>
    
<?php } ?>
    
</div>