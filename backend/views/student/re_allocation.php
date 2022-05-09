<?php

use common\models\Regional;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;


$queryParams = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParams as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);
$rcList = \common\models\Regional::getRegionalCenterDropdown();
   
$this->registerJs('TmaAllocationController.createUpdate();');
?>
<section class="widget__wrapper">
    <div class="is__review-container">
        <div class="is__review-section has-margin-top-20">        
            <div class="is__review-section--title has-margin-top-10">
                <span class="text">Details </span>
            </div> 
            <ul class="is__review-section__list">
                <li>
                    <?php 
                        $mediumName = \common\models\Medium::getName($mediumCode);
                        $subjectName = \common\models\Subject::getName($subjectCode); 
                    ?>
                    <span class="is__review-section__list--field">Subject</span>
                    <span class="is__review-section__list--detail "> <?=$subjectCode.'-'.$subjectName?></span>
                    
                </li> 
                <li>
                    <span class="is__review-section__list--field">Medium</span>
                    <span class="is__review-section__list--detail "> <?=$mediumName?></span>
                    
                </li> 
                <li>
                    <span class="is__review-section__list--field">Un-Allocated Students</span>
                    <span class="is__review-section__list--detail "> <?=$unAllocatedStudents?></span>
                    
                </li>                
            </ul>           
        </div>
        <?php if (Yii::$app->user->hasAdminRole()): ?> 
            <div class="is__review-section has-margin-top-20">        
                <div class="is__review-section--title has-margin-top-10">
                    <span class="text">Select RC Level </span>
                </div> 
                <ul class="is__review-section__list">
                    <li>
                        <span class="is__review-section__list--field "><input type="radio" name="radio" value="self" id="selfRC" class="js-tmaChecked" checked = "true"> Self RC</span>
                        
                    </li>            
                    <li>
                        <span class="is__review-section__list--field "><input type="radio" name="radio" value="other" id="otherRC" class="js-tmaChecked"  data-medium-code="<?=$mediumCode?>" data-subject-code="<?=$subjectCode?>" > Other RC</span>
                        
                    </li>                
                </ul>           
            </div>
        <?php endif; ?>
        <div class="is__review-section has-margin-top-20 js-tmaListContainer hide">        
            <div class="is__review-section--title has-margin-top-10">
                <span class="text">Select Regional Center</span>
            </div> 
            <div class="row">
                <div class="col-md-12 col-sm-12 regionalDiv hide">
                    <div class="form-group required ">
                        <label class="is__form__label is__form__label__required" ><span class="is__form__label--title"></span></label>
                        <div class="chsn-noSearch">
                            <select class="chzn-select chznSearchSingle regionalCenter js-regionalCenterSelect" name="regionalCode" aria-required="true" style="display: none;">
                                <option value="">Select Regional</option>
                                <?php foreach ($rcList as $code => $rcName): ?>
                                    <option class="<?= (isset($queryParams['regionalCode']) && $queryParams['regionalCode'] == $code) ? 'js-self' : 'js-rcOthers hide' ?>" value="<?= $code ?>" <?= (isset($queryParams['regionalCode']) && $queryParams['regionalCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$rcName ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div> 
                </div>    
            </div>           
            
            
        </div>
        <div class="is__review-section has-margin-top-20">        
            <div class="is__review-section--title has-margin-top-10">
                <span class="text">Select Allocation Option </span>
            </div> 
            <ul class="is__review-section__list">
                <li>
                    <span class="is__review-section__list--field " style = "max-width: 300px;"><input type="radio" name="radio1" value="rc" id="rcLevel" class="js-tmaLevel" data-medium-code="<?=$mediumCode?>" data-subject-code="<?=$subjectCode?>"  checked = "true"> Allocate to Subject Expert at RC level</span>
                </li> 
                <li>
                    <span class="is__review-section__list--field "><input type="radio" name="radio1" value="ai" id="aiLevel" class="js-tmaLevel"> Allocate to AI</span>
                </li>            
            </ul>           
            
        </div>
        <div class="is__review-section has-margin-top-20 js-tmaListContainer hide">        
            <div class="is__review-section--title has-margin-top-10">
                <span class="text">Details</span>
            </div> 
            <div class="row">
                <!-- <div class="col-md-12 col-sm-12 regionalDiv hide">
                    <div class="form-group required ">
                        <label class="is__form__label is__form__label__required" ><span class="is__form__label--title"></span></label>
                        <div class="chsn-noSearch">
                            <select class="chzn-select chznSearchSingle regionalCenter js-regionalCenterSelect" name="regionalCode" aria-required="true" style="display: none;">
                                <option value="">Select Regional</option>
                                </?php foreach ($rcList as $code => $rcName): ?>
                                    <option class="</?= (isset($queryParams['regionalCode']) && $queryParams['regionalCode'] == $code) ? 'js-self' : 'js-rcOthers hide' ?>" value="</?= $code ?>" </?= (isset($queryParams['regionalCode']) && $queryParams['regionalCode'] == $code) ? 'selected' : '' ?>></?= $code.'-'.$rcName ?></option>
                                </?php endforeach; ?>
                            </select>
                        </div>
                    </div> 
                </div>     -->
                   
                <div class="col-md-12 col-sm-12 js-allocateToAi hide">
                    <div class="form-group  required">
                    <label class="is__form__label is__form__label__required" ><span class="is__form__label--title"></span></label>
                        <div class="sumoselectbox">
                            <select class="sumo-select dropdownStudyCenter" multiple="multiple" name="studyCenterCode" placeholder = "Select Study Centre">
                                
                                <?php foreach ($studyCenterList as $code => $studyCenterName): ?>
                                    <option value="<?= $code ?>" <?= (isset($queryParams['studyCenterCode']) && $queryParams['studyCenterCode'] == $code) ? 'selected' : '' ?>><?= $studyCenterName ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div> 
                </div>    
                            
            </div>           
            
            
        </div>
        <div class="is__review-section has-margin-top-20">
            <div class="row">
                <div class="col-md-12 has-padding-top-15 has-padding-bottom-20 subjectExpertBlock d-none">
                    <div class="sumoselectbox">
                        <div>  <select class="js-subjectExpert sumo-select" name="subjectExpert" multiple="multiple" placeholder = "Select Subject Expert">
            
                        </select></div>
                    </div>
                </div>
            </div>
        </div>
       
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="form-group">
                    <div class="grouping equal-button grouping__leftAligned">
                    <a href="" class="button grey small">Cancel</a>
                    <?php $url = Url::toRoute(['re-allocate-tma']); ?>
                    <a href=" <?= $url ?>" class="button blue small pull-right js-reallocateTma" data-url = "<?=$url?>" data-medium-code="<?=$mediumCode?>" data-subject-code="<?=$subjectCode?>" data-study-centre="<?=$studyCentre?>" data-regional-code="<?=$regionalCode?>">Re-Allocate</a>
                                      
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>






