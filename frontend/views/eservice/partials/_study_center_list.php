<?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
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
                <li>Choose</li>
            </ul>
        </div>
    </div>
    <?php foreach($studyCenters as $key => $value) { ?>
        <div class="is__preference__list-view">
            <div class="is__preference__list-view--ls">
                <ul>
                    <li><?= $value['name'] ?><span class="code"><?= $value['code'] ?></span></li>
                    <li><?= isset($value['seats_available'])? $value['seats_available'] : '-' ?></li>
                    <li><?= isset($value['seats_available']) && $value['seats_available'] -($value['seats_consumed'] + $value['preference1']) > 0 ?  $value['seats_available'] -($value['seats_consumed'] + $value['preference1']) : '-'?></li>
                    <li class="multi">
                        <span class="label">Address</span>
                        <span><?= $value['address1'] ?>, <?= $value['address2'] ?>, <?= $value['address3'] ?>.</span>
                    </li>
                </ul>
            </div>
            <div class="is__preference__list-view--rs">
                <ul>
                     <li class="label">Preference</li>
                    <?php if(isset($value['seats_available'])) : ?>
                   
                    <?php if($value['seats_available'] -  ($value['seats_consumed'] + $value['preference1']) > 0){ ?>
<!--                        <li id="<?= $value['id']. '_1_'. $key ?>" class="select_center_preference <?php if($value['perference'] == 1) {echo 'active';} ?>" data-code="<?= $value['id'] ?>" data-pref="1">
                            <a href="javascript:;">Choose</a>
                        </li>-->
                         <li class="is__form is__form__check-inc">
                            <div class="radio pull-left">
                                <label>
                                   <input name="study_center_id" id="exampleRadios1" value="<?= $value['id'] ?>" type="radio" checked>
                                   <span for="exampleRadios2"></span>
                               </label>
                            </div>
                        </li>
                    <?php }?>
                        <?php else: ?>
                        <li class="is__form is__form__check-inc">
                            <div class="radio pull-left">
                                <label>
                                   <input name="study_center_id" id="exampleRadios1" value="<?= $value['id'] ?>" type="radio" checked>
                                   <span for="exampleRadios2"></span>
                               </label>
                            </div>
                        </li>
                       <?php endif; ?>
                </ul>
            </div>
        </div>
    <?php } ?>
</div>

