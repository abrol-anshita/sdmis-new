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
<!-- <style>
.SumoSelect>.optWrapper{
    display:none;
    z-index:1000;
    top:30px;
    width:500px;
    position:absolute;
    left:0;
    -webkit-box-sizing:border-box;
    -moz-box-sizing:border-box;
    box-sizing:border-box;
    background:#fff;
    border:1px solid #ddd;
    box-shadow:2px 3px 3px rgba(0,0,0,.11);
    border-radius:3px;overflow:hidden}    
</style> -->
<section class="widget__wrapper">
    <div class="is__review-container">
           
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

        <div class="is__review-section has-margin-top-20">        
            <div class="is__review-section--title has-margin-top-10">
                <span class="text">Select Allocation Option </span>
            </div> 
            <ul class="is__review-section__list">
                <li>
                    <span class="is__review-section__list--field " style = "max-width: 300px;"><input type="radio" name="radio1" value="rc" id="rcLevel" class="js-tmaLevel"> Allocate to Subject Expert at RC level</span>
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
                <div class="col-md-12 col-sm-12 regionalDiv">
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

                        <p class="help-block help-block-error"></p>
                </div>    
                   
                <div class="col-md-12 col-sm-12 js-allocateToAi hide">
                    <div class="form-group  required">
                        <label class="is__form__label is__form__label__required" ><span class="is__form__label--title"></span></label>
                        <div class="chsn-noSearch">
                            <select class="chzn-select chznSearchSingle dropdownStudyCenter" name="studyCenterCode" aria-required="true" style="display: none;">
                                <option value="">Study Center</option>
                                <?php foreach ($studyCenterList as $code => $studyCenterName): ?>
                                    <option value="<?= $code ?>" <?= (isset($queryParams['studyCenterCode']) && $queryParams['studyCenterCode'] == $code) ? 'selected' : '' ?>><?= $studyCenterName ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div> 

                        <p class="help-block help-block-error"></p>
                </div>    
                            
            </div>           
            
            
        </div>
        <div class="is__review-section has-margin-top-20">
            <div class="row">
                <div class="col-md-12 has-padding-top-15 has-padding-bottom-20 subjectExpertBlock d-none">
                    <div class="sumoselectbox">
                        <label>Select Subject Expert</label>
                        <div>  <select class="js-subjectExpert sumo-select" name="subjectExpert" multiple="multiple" >
            
                        </select></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="col-md-12 col-sm-12 subjectExpertBlock d-none">
            <div class="form-group">
                <label class="is__form__label is__form__label__required" ><span class="is__form__label--title">Select Subject Expert</span></label>
                <div class="chsn-noSearch">
                    <select class="js-subjectExpert sumo-select" name="subjectExpert" multiple="multiple" style="width: 500px;">
                        
                    </select>
                </div>
            </div> 

                <p class="help-block help-block-error"></p>
        </div> -->

        
        <!-- <div class="col-md-12">
            <div class="col-md-12 subjectExpertBlock d-none">
                <div class="form-group">
                    <label>Select Subject Expert</label>
                    <select name="subjectExpert[]" id="subjectExpert" class = "js-subjectExpert sumo-select" multiple >

                    </select>
                </div>
            </div>
        </div>  -->
        <!-- <div class="is__review-section js-tmaListContainer hide">
            <div class="is__review-section--title"><span class="text">Select Subject Expert</span></div>
                <div class="table__structure">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Subject</th>
                                    <th>Medium</th>
                                    <th>Please Select</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Jaspreet</td>
                                    <td>English</td>
                                    <td>English</td>
                                    <td><input id="subjectExpert" name="checkbox" value="1" type="checkbox"></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Demo</td>
                                    <td>Maths</td>
                                    <td>Hindi</td>
                                    <td><input id="subjectExpert" name="checkbox" value="1" type="checkbox"></td>
                                </tr>
                                
                            </tbody>
                    </table>
                </div>
            </div>   
        </div> -->
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="form-group">
                    <div class="grouping equal-button grouping__leftAligned">
                    <a href="" class="button grey small">Cancel</a>
                    <?php $Url = Url::toRoute(['re-allocate-tma']); ?>
                    <a href=" <?= $Url ?>" class="button blue small pull-right js-reallocateTma" data-medium-code="<?=$mediumCode?>" data-subject-code="<?=$subjectCode?>" data-study-centre="<?=$studyCentre?>" data-regional-code="<?=$regionalCode?>">Re-Allocate</a>
                                      
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>






