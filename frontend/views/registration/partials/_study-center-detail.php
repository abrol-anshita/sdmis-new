<?php

use yii\helpers\Html;
use yii\helpers\Url;
$genderList = common\models\StudyCenter::getGenderForList();
?>
<div class="studycenter__main-content fullwidth">
<?php if(!empty($studyCenterData)){ ?>
<?php foreach($studyCenterData as $value): ?>
    <div class="studycenter__main-content--tile">
        <div class="ai-data">
            <?= $value['name']?>
            <span class="ai-code"><?= $value['code']?></span>
        </div>
        <div class="ai-address">
            <?= $value['address1']?> <?= !empty($value['address2']) ? ' '.$value['address2'] : ''?>  <?= !empty($value['address3']) ? ' '. $value['address3'] : '' ?>
            <?= !empty($value['mobile_no']) ? ' Mobile No: '.$value['mobile_no'] : ''?> <?= !empty($value['phone_no']) ? ' Phone No: '.$value['phone_no'] : ''?> <?= !empty($value['email']) ? ' Email: '.$value['email'] : ''?>
        </div>
        <div class="ai-otherinfo">
            <span class="ai-pincode"><strong>Pincode</strong> <?= $value['pincode']?></span>
            <span class="ai-total-seats"><strong>Total Seats</strong> <?= $value['seat']['total']?></span>
            <?php $balanceSeats = ($value['seat']['total'] - $value['seat']['consumed']); ?>
            <span class="ai-balancs-seats"><strong>Balance Seats</strong> <?=  $balanceSeats < 0 ? 0 : $balanceSeats ?></span>
            <span class="ai-course"><strong>Course</strong> <?= $value['course'] ?></span>
            <span class="ai-gender"><strong>Study Medium</strong> <?= $value['medium'] ?></span> 
            <span class="ai-gender"><strong>Gender</strong> <?= isset($genderList[$value['gender_for']])? $genderList[$value['gender_for']]: '-' ?></span> 
            <span class="ai-science-only"><strong>Science Available</strong> <?= $value['is_science'] == 'N' ? 'No' : 'Yes' ?></span> 
        </div>
    </div>                   
<?php endforeach;?>
<?php }else{ ?>
    <?php if(!empty($model->country_code)){ ?>
        <p class="text-center">No study centers found</p>
    <?php } ?>
    
<?php } ?>
    
</div>