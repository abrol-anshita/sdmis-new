<?php

use yii\helpers\Html;
use yii\helpers\Url;
$genderList = common\models\StudyCenter::getGenderForList();
$printUrl = '/student-eservice/print-form';
?>
<div class="studycenter__main-content fullwidth">
<?php if(!empty($studentEservices)){ ?>
<?php foreach($studentEservices as $eservice): 
    $prevDetails = ''; $newDetails = ''; 
    ?>
 <?php if(isset($eservice->previous_details) || isset($eservice->updated_details)) : ?>
        <?php   if(in_array($eservice->eservice_id, array(
                                  \common\models\Eservice::RELIGION_CHANGE
                                      , common\models\Eservice::PREV_QUALIFICATION_CHANGE, common\models\Eservice::SOCIAL_CATEGORY_CHANGE, common\models\Eservice::DISABILITY_CHANGE))) : 
                                  $prevDetails =  \common\models\ListType::getListTypeName($eservice->previous_details);
                                  elseif($eservice->eservice_id == common\models\Eservice::STUDY_MEDIUM_CHANGE):
                                      $prevDetails =  \common\models\Medium::getName($eservice->previous_details);
                                  elseif($eservice->eservice_id == common\models\Eservice::STUDY_CENTER_CHANGE):
                                     $prevDetails =  \common\models\StudyCenter::getCode($eservice->previous_details);
                                  elseif($eservice->eservice_id == common\models\Eservice::CHANGE_BOARD):
                                     $prevDetails =  \common\models\Board::getName($eservice->previous_details);
                                  elseif($eservice->eservice_id == common\models\Eservice::CHANGE_PERMANENT_ADDRESS): 
                                    $prevDetails = '' ;
                                  else :
                                      $prevDetails =   $eservice->previous_details;
                                  endif;
                          ?>     
                     
                          <?php   if( in_array($eservice->eservice_id, array(
                                  \common\models\Eservice::RELIGION_CHANGE
                                  , common\models\Eservice::PREV_QUALIFICATION_CHANGE
                                  ,  common\models\Eservice::DISABILITY_CHANGE
                                  ,  common\models\Eservice::SOCIAL_CATEGORY_CHANGE))) : echo \common\models\ListType::getListTypeName($eservice->updated_details);
                                  elseif($eservice->eservice_id == common\models\Eservice::STUDY_MEDIUM_CHANGE):
                                      $newDetails =  \common\models\Medium::getName($eservice->updated_details);
                                  elseif($eservice->eservice_id == common\models\Eservice::STUDY_CENTER_CHANGE):
                                     $newDetails =  \common\models\StudyCenter::getCode($eservice->updated_details);
                                  elseif($eservice->eservice_id == common\models\Eservice::CHANGE_BOARD):
                                     $newDetails = \common\models\Board::getName($eservice->updated_details);
                                  elseif($eservice->eservice_id == common\models\Eservice::CHANGE_PERMANENT_ADDRESS): 
                                    $newDetails = '' ;
                                  else :
                                      $newDetails =   $eservice->updated_details;
                                  endif;
                          ?>
                      
                  <?php if($eservice->eservice_id == common\models\Eservice::PREV_QUALIFICATION_CHANGE): $comments = json_decode($eservice->comments); $prevStatusList = common\models\Student::getPrevQualificationStatus();
                    $prevDetails =  isset($prevStatusList[$comments->previous_status])  ? $prevStatusList[$comments->previous_status] : '' ;
                    $newDetails =  isset($prevStatusList[$comments->new_status]) ? $prevStatusList[$comments->new_status] : '' ;
                  endif; ?>
             
 
<?php endif; ?>
    <div class="studycenter__main-content--tile">
        <div class="ai-data">
            Eservice - <?php echo $eservice->eservice['title'];?>
            <span class="ai-code"></span>
        </div>
        <div class="ai-address">
           
        </div>
        <div class="ai-otherinfo">
            <span><strong>Request ID</strong><?= $eservice->request_id; ?></span>
            <span><strong>Request Status</strong>
             <?php   if ($eservice->status === common\models\StudentEservice::STATUS_APPROVED) {
                    echo 'Approved';
                }
                elseif ($eservice->status === common\models\StudentEService::STATUS_REJECTED) {
                    echo 'Rejected';
                }
                elseif ($eservice->status === common\models\StudentEService::STATUS_VERIFIED) {
                    echo 'Verified';
                }
                else {
                    echo 'Pending';
                }?>
            </span>
            <span><strong>Request Date</strong>
                <?php echo \components\Helper::convertNetworkTimeZone($eservice->created_on, 'd-m-Y', Yii::$app->timeZone, 'UTC'); ?>
            </span>
            <span><strong>Academic Year</strong>
                <?php echo isset($eservice->student->academic_year_code) ? $eservice->student->academic_year_code : ''; ?>
            </span>
<!--             <span><strong>Previous Details</strong>
                <?php //echo isset($prevDetails) ? $prevDetails : ''; ?>
            </span>-->
<!--             <span><strong>Updated Details</strong>
                <?php //echo isset($newDetails) ? $newDetails : ''; ?>
            </span>-->
            <span><strong>Print</strong>
              <?php echo   Html::a('<i class="fa fa-print"></i>', (isset($printUrl)? yii\helpers\Url::toRoute(['print-eservice-receipt', 'guid' => $eservice->guid]): 'javascript:void(0);' ), [
                    'title' => Yii::t('yii', 'Print'),
                    'target' => '_blank',
                    'class' => 'icons__edit'
             ]);?>
            </span> 
        </div>
    </div>                   
<?php endforeach;?>
<?php }else{ ?>
   
        <p class="text-center"><?= $msgtext ; ?></p>
   
    
<?php } ?>
    
</div>