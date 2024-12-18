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
<div class="adm-c-mainContainer">
    <div class="u-generic__box design2">
        <div class="adm-c-readOnly__screen design1">
            <div class="adm-c-sectionHeader design4">
                <div class="adm-c-sectionHeader__container">
                    <div class="adm-c-sectionHeader__label">
                    <div class="adm-c-sectionHeader__label__title fs16__medium">Details</div>
                </div>
            </div>
        </div>
        <div class="adm-c-readOnly__screen__container">
            <?php 
                $mediumName = \common\models\Medium::getName($mediumCode);
                $subjectName = \common\models\Subject::getName($subjectCode); 
            ?>
            <ul class="adm-c-readOnly__screen__container__grid col2">
                <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Subject</div>
                    <div class="field-value"><?=$subjectCode.'-'.$subjectName?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Medium</div>
                    <div class="field-value"><?=$mediumName?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Un-Allocated Students</div>
                    <div class="field-value"><?=$unAllocatedStudents?> </div>
                </li>   
                <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Allocated But Un-Evaluated</div>
                    <div class="field-value"><?=$unAllocatedbutUnEvaluatedStudents?> </div>
                </li>   
            </ul>
        </div> 
        <div class="adm-c-sectionHeader design4">
            <div class="adm-c-sectionHeader__container">
                <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Select Allocation Level</div>
            </div>
        </div>
    
        <div class="adm-c-readOnly__screen__container">
                
            <ul class="is__review-section__list">
                
                <li>
                    <span class="is__review-section__list--field "><input type="radio" name="allocation" value="unAlloc" id="unAlloc"> UnAllocated Students</span>
                    
                </li> 
                            
                <li>
                    <span class="is__review-section__list--field "><input type="radio" name="allocation" value="AllocUnEval" id="AllocUnEval" checked = "true"> Allocated But Un-Evaluated Students</span>
                    
                </li>  
                <li>
                    <span class="is__review-section__list--field "><input type="radio" name="allocation" value="Both" id="Both" >Both</span>
                    
                </li>              
            </ul>     
        </div> 
        <?php if (!empty($regionalCode)): ?>
        <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()): ?> 
            <div class="adm-c-sectionHeader design4">
                <div class="adm-c-sectionHeader__container">
                    <div class="adm-c-sectionHeader__label">
                    <div class="adm-c-sectionHeader__label__title fs16__medium">Select RC Level</div>
                </div>
            </div>
    
            <div class="adm-c-readOnly__screen__container">
                    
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
        <div class="adm-c-sectionHeader design4 js-tmaListContainer hide"> 
            <div class="adm-c-sectionHeader__container">
                <div class="adm-c-sectionHeader__label">
                    <div class="adm-c-sectionHeader__label__title fs16__medium">Select Regional Center</div>
                </div>
            </div>
            <div class="adm-c-readOnly__screen__container regionalDiv hide">
                <div class="col-md-12 has-padding-bottom-20 ">
                    <div class="sumoselectbox">
                        <select class="sumo-select regionalCenter js-regionalCenterSelect" name="regionalCode" multiple="multiple" placeholder = "Select Regional">
                            <?php foreach ($rcList as $code => $rcName): ?>
                                <option class="<?= (isset($queryParams['regionalCode']) && $queryParams['regionalCode'] == $code) ? 'js-self' : 'js-rcOthers hide' ?>" value="<?= $code ?>" <?= (isset($queryParams['regionalCode']) && $queryParams['regionalCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$rcName ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if (empty($regionalCode)): ?>
        <div class="adm-c-sectionHeader design3 js-tmaListContainer "> 
            <div class="adm-c-sectionHeader__container">
                <div class="adm-c-sectionHeader__label">
                    <div class="adm-c-sectionHeader__label__title fs16__medium">Select Regional Center</div>
                </div>
            </div>
            <div class="adm-c-readOnly__screen__container regionalDiv">
                <div class="col-md-12 has-padding-bottom-20 ">
                    <div class="sumoselectbox">
                        <select class="sumo-select regionalCenter js-regionalCenterSelect" multiple="multiple" name="regionalCode" placeholder = "Select Regional">
                            <?php foreach ($rcList as $code => $rcName): ?>
                                <option class="<?= (isset($queryParams['regionalCode']) && $queryParams['regionalCode'] == $code) ? 'selected' : ' ' ?>" value="<?= $code ?>" <?= (isset($queryParams['regionalCode']) && $queryParams['regionalCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$rcName ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <div class="adm-c-sectionHeader design4">
            <div class="adm-c-sectionHeader__container">
                <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Select Allocation Option</div>
                </div>
            </div>
            <div class="adm-c-readOnly__screen__container">
                <ul class="is__review-section__list">
                    <li>
                        <span class="is__review-section__list--field " style = "max-width: 300px;"><input type="radio" name="radio1" value="rc" id="rcLevel" class="js-tmaLevel" data-medium-code="<?=$mediumCode?>" data-subject-code="<?=$subjectCode?>"  checked = "true"> Allocate to Subject Expert at RC level</span>
                    </li> 
                    <li>
                        <span class="is__review-section__list--field "><input type="radio" name="radio1" value="ai" id="aiLevel" class="js-tmaLevel"> Allocate to AI</span>
                    </li>            
                </ul> 
            </div>
        </div>
        <div class="adm-c-sectionHeader design4 js-tmaListContainer hide">
            <div class="adm-c-sectionHeader__container">
                <div class="adm-c-sectionHeader__label">
                    <div class="adm-c-sectionHeader__label__title fs16__medium">Select Details</div>
                </div>
            </div>
            <div class="adm-c-readOnly__screen__container  has-margin-top-20 js-allocateToAi hide">
                <div class="col-md-12 has-padding-bottom-20 ">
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
        <div class="adm-c-sectionHeader design4">
            <div class="adm-c-readOnly__screen__container has-margin-top-20 subjectExpertBlock"> 
                <div class="col-md-12 has-padding-top-15 has-padding-bottom-20 ">
                    <div class="sumoselectbox">
                        <div>  
                            <select class="js-subjectExpert sumo-select" name="subjectExpert" multiple="multiple" placeholder = "Select Subject Expert">
                            
                            </select>
                        </div>
                    </div>
                </div>    
            </div>
        </div>
        <div class="adm-c-readOnly__screen__container">
            <a href="" class="btn btn-dark  adm-u-pad15_22 mb-1">Cancel</a>
                <?php $url = Url::toRoute(['re-allocate-tma']); ?>
            <a href=" <?= $url ?>" class="btn theme-button adm-u-pad15_22 text-light mb-1 js-reallocateTma" data-url = "<?=$url?>" data-medium-code="<?=$mediumCode?>" data-subject-code="<?=$subjectCode?>" data-study-centre="<?=$studyCentre?>" data-regional-code="<?=$regionalCode?>">Re-Allocate</a>
        </div>
    </div>
</div>
