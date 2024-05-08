<?php
$genderList = common\models\StudyCenter::getGenderForList();
?>
<div class="is__preference__list">
    <div class="is__preference__list-view head">
        <div class="is__preference__list-view--ls">
            <ul>
                <li>Name</li>
                <li>Seat</li>
                <li>Availability</li>
            </ul>
        </div>
        <div class="is__preference__list-view--rs">
            <ul>
                <li>Preference</li>
            </ul>
        </div>
    </div>
    <?php $totalAI = 0; foreach($studyCenters as $key => $value) { ?>
        <div class="is__preference__list-view">
            <div class="is__preference__list-view--ls">
                <ul>
                    <li><?= ++$key. '. '.$value['name'] ?><span class="code"><?= $value['code'] ?>, Gender: <?= !empty($genderList[$value['gender_for']]) ? $genderList[$value['gender_for']] : 'BOTH' ?>, Science Available: <?= $value['is_science'] == 'N' ? 'No' : 'Yes' ?></span></li>
                    <li><?= $value['seats_available'] ?></li>
                    <?php $vacantSeats = $value['seats_available'] -  ($value['seats_consumed'] + $value['preference1']); ?>
                    <li><?= $vacantSeats > 0 ? $vacantSeats : 0 ?></li>
                    <li class="multi">
                        <span class="label">Address</span>
                        <?php $address=[];  ?>
                        <?php if(!empty($value['address1'])) { array_push($address,$value['address1']);} ?>
                        <?php if(!empty($value['address2'])) { array_push($address,$value['address2']);} ?>
                        <?php if(!empty($value['address3'])) { array_push($address,$value['address3']);} ?>
                        <span><?= !empty($address) ? implode(', ',$address).'.' : ''  ?></span>
                    </li>
                </ul>
            </div>
            <div class="is__preference__list-view--rs">
                <ul>
                    <li class="label">Preference</li>
                    <?php if($vacantSeats > 0){  $totalAI++;?>
                        <li id="<?= $value['id']. '_1_'. $key ?>" class="select_center_preference <?php if($value['perference'] == 1) {echo 'active';} ?>" data-code="<?= $value['id'] ?>" data-pref="1">
                            <a href="javascript:;">1</a>
                        </li>
                        <li id="<?= $value['id']. '_2_'. $key ?>" class="select_center_preference <?php if($value['perference'] == 2) {echo 'active';} ?>" data-code="<?= $value['id'] ?>" data-pref="2">
                            <a href="javascript:;">2</a>
                        </li>
                        <li id="<?= $value['id']. '_3_'. $key ?>" class="select_center_preference <?php if($value['perference'] == 3) {echo 'active';} ?>" data-code="<?= $value['id'] ?>" data-pref="3">
                            <a href="javascript:;">3</a>
                        </li>
                    <?php }elseif(!empty ($value['perference'])){ ?>
                        <li id="<?= $value['id']. '_'.$value['perference'].'_'. $key ?>" class="select_center_preference active" data-code="<?= $value['id'] ?>" data-pref="<?= $value['perference']; ?>">
                            <a href="javascript:;"><?= $value['perference']; ?></a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    <?php } ?>
    <span id="ai-counter" data-totalAiCount="<?= $totalAI; ?>"></span>
</div>

