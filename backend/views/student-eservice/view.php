<?php
$docParams = [
    'selectCols' => ['student_eservice.media_id', 'media.cdn_path'],
    'joinMedia' => TRUE,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$requestDocuments = '';
$deliveryTypeArr = \common\models\Eservice::getDeliveryType();
$this->registerJs('StudentEserviceController.verifyEservice();');
$this->registerJs('StudentEserviceController.rejectEservice();');
$this->registerJs('StudentEserviceController.confirmEservice();');
?>
<section class="widget__wrapper">
    <div class="is__review-container">
        <?php if(!empty(\Yii::$app->session->has('backUrl'))): ?> 
            <div class="fullwidth">
                <a class="button blue pull-right small" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            </div> 
        <?php endif;?>
       <?php $studentFee = common\models\StudentFee::findById($model->student_fees_id); ?>
        <div class="is__review-section has-margin-top-20">
          
            <?php if(isset($model->media->cdn_path) && !empty($model->media->cdn_path)): ?>
            <div class="is__review-section--title"><span class="text">DOCUMENTS</span></div>
                <ul class="is__review-section__img-wrap">
                    <li class="danger">
                        <figure  data-fancybox="gallery" href="<?= $model->media->cdn_path ?>">
                            <img src="<?= $model->media->cdn_path ?>" alt="image">
                            <figcaption>Supporting Document</figcaption>
                        </figure>
                    </li>
                    <?php if(isset($model->previousMedia->cdn_path) && !empty($model->previousMedia->cdn_path)): ?>
                    <li class="danger">
                        <figure  data-fancybox="gallery" href="<?= $model->previousMedia->cdn_path ?>">
                            <img src="<?= $model->previousMedia->cdn_path ?>" alt="image">
                             <figcaption>Document</figcaption>
                        </figure>
                    </li>
                    <?php endif; ?>
                </ul>
            <?php endif; ?>
            
            <?= $this->render('partials/_action-btn.php', ['model' => $model, 'actionUrl' => $actionUrl]) ?>
            <?php if ($model->status != common\models\StudentEservice::IS_NOT_PROCESS): ?>
            <div class="fullwidth">
                <a class="button blue pull-left small" href="<?= \yii\helpers\Url::toRoute(['comment', 'guid' => $model->guid]) ?>" target="_blank"> <i class="fa fa-list" aria-hidden="true"></i> Admin Comments </a>
            </div>
            <?php endif; ?>
            <div class="clearfix"></div>
            <ul class="is__review-section__list">
                <li>
                    <span class="is__review-section__list--field">Request ID</span>
                    <span class="is__review-section__list--detail"><?= $model->request_id ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Enrollment No</span>
                    <span class="is__review-section__list--detail"><?= $model->student->enrollment_no ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Request Date</span>
                    <span class="is__review-section__list--detail"><?= \components\Helper::convertNetworkTimeZone($model->created_on, 'd-m-Y', Yii::$app->timeZone, 'UTC'); ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Reference No</span>
                    <span class="is__review-section__list--detail"><?= $model->student->reference_no ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">E-Service</span>
                    <span class="is__review-section__list--detail"><?= $model->eservice->title ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Name Of Candidate</span>
                    <span class="is__review-section__list--detail"><?= $model->student->name ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Delivery Mode</span>
                    <span class="is__review-section__list--detail"><?= isset($model->delivery_mode) ? $deliveryTypeArr[$model->delivery_mode]: '' ?></span>
                </li>
               
                
                <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
                    <li>
                        <span class="is__review-section__list--field">Email</span>
                        <span class="is__review-section__list--detail">
                            <?= $model->student->email ?>
                        </span>
                    </li>
                <?php else: ?>
                    <li>
                        <span class="is__review-section__list--field">Email</span>
                        <span class="is__review-section__list--detail">
                            <?php
                            if (!empty($model->student->email)) {
                                $emailArr = explode('@', $model->student->email);
                                $maskData = \components\Helper::mask($emailArr[0], 0, (strlen($emailArr[0]) - 3));
                                echo $maskData . '@' . $emailArr[1];
                            }
                            ?>
                        </span>
                    </li>
                <?php endif; ?>
                    <li>
                        <span class="is__review-section__list--field">Fees</span>
                        <span class="is__review-section__list--detail"><?= $studentFee['total_fee']; ?></span>
                    </li>
                <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
                    <li>
                        <span class="is__review-section__list--field">Mobile</span>
                        <span class="is__review-section__list--detail"><?= $model->student->mobile_no ?></span>
                    </li>
                <?php else: ?>
                    <li>
                        <span class="is__review-section__list--field">Mobile</span>
                        <span class="is__review-section__list--detail"><?= \components\Helper::mask($model->student->mobile_no, 0, 7) ?></span>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="clearfix"></div>
        <div class="is__review-section has-margin-top-20">
            <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Other Information</td>
                </tr>
            </table>
            <?php if(isset($model->previous_details) || isset($model->updated_details)) : ?>
           
            <?php if(in_array($model->eservice_id ,array(common\models\Eservice::CHANGE_PERMANENT_ADDRESS, common\models\Eservice::CHANGE_CORRESPONDENCE_ADDRESS)) ): ?>
             <table class="table">
                <tr>
                    <th>Previous Details</th>
                    <th>Updated Details</th>
                </tr>
            
                <tbody>
                
                    <tr>
                       
                       
                        
                    </tr>
                </tbody>
            </table>
             <?php $prev_details = json_decode($model->previous_details) ;
                   $new_details = json_decode($model->updated_details) ; ?>
            <ul class="is__review-section__list">
                <li><span class="is__review-section__list--field">House No: </span>
                    <span class="is__review-section__list--detail"><?= isset($prev_details->house_no) ? $prev_details->house_no : ''; ?></span>
                </li>
                <li><span class="is__review-section__list--field">House No: </span>
                    <span class="is__review-section__list--detail"><?= isset($new_details->house_no) ? $new_details->house_no : ''; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Street:</span>
                    <span class="is__review-section__list--detail"><?= isset($prev_details->street)? $prev_details->street: ''; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Street:</span>
                    <span class="is__review-section__list--detail"><?= isset($new_details->street)? $new_details->street: ''; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Village:</span>
                    <span class="is__review-section__list--detail"> <?= isset($prev_details->village)? $prev_details->village: ''; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Village:</span>
                    <span class="is__review-section__list--detail"> <?= isset($new_details->village)? $new_details->village: ''; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">State:</span>
                    <span class="is__review-section__list--detail"> <?= isset($prev_details->state)? common\models\location\State::getName($prev_details->state) : ''?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">State:</span>
                    <span class="is__review-section__list--detail"> <?= isset($new_details->state)? common\models\location\State::getName($new_details->state) : ''?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">District: </span>
                    <span class="is__review-section__list--detail"><?= isset($prev_details->district) ? common\models\location\District::getName($prev_details->district):''; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">District: </span>
                    <span class="is__review-section__list--detail"><?= isset($new_details->district) ? common\models\location\District::getName($new_details->district):''; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Pincode:</span>
                    <span class="is__review-section__list--detail"> <?= isset($prev_details->pincode) ? $prev_details->pincode : ''; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Pincode:</span>
                    <span class="is__review-section__list--detail"> <?= isset($new_details->pincode) ? $new_details->pincode : ''; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Stdcode:</span>
                    <span class="is__review-section__list--detail">   <?= isset($prev_details->std_code) ? $prev_details->std_code: ''; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Stdcode:</span>
                    <span class="is__review-section__list--detail">   <?= isset($new_details->std_code) ? $new_details->std_code : ''; ?></span>
                </li>
                <li> 
                    <span class="is__review-section__list--field">Telephone:</span>
                    <span class="is__review-section__list--detail"> <?= isset($prev_details->telephone) ? $prev_details->telephone : ''; ?></span>
                </li>
                <li> 
                    <span class="is__review-section__list--field">Telephone:</span>
                    <span class="is__review-section__list--detail"> <?= isset($new_details->telephone) ? $new_details->telephone : ''; ?></span>
                </li>
            </ul>
            <?php else: ?>
              <table class="table">
                <tr>
                    <th>Previous Details</th>
                    <th>Updated Details</th>
                </tr>
                <tbody>
                    <tr>
                        
                        <td>
                            <?php   if(in_array($model->eservice_id, array(
                                    \common\models\Eservice::RELIGION_CHANGE
                                        , common\models\Eservice::PREV_QUALIFICATION_CHANGE, common\models\Eservice::SOCIAL_CATEGORY_CHANGE, common\models\Eservice::DISABILITY_CHANGE))) : 
                                    echo \common\models\ListType::getListTypeName($model->previous_details);
                                    elseif($model->eservice_id == common\models\Eservice::STUDY_MEDIUM_CHANGE):
                                        echo \common\models\Medium::getName($model->previous_details);
                                    elseif($model->eservice_id == common\models\Eservice::STUDY_CENTER_CHANGE):
                                        echo \common\models\StudyCenter::getCode($model->previous_details);
                                    elseif($model->eservice_id == common\models\Eservice::CHANGE_PERMANENT_ADDRESS): ?>
                            <?php $prev_details = json_decode($model->previous_details) ; ?>
                            
                                    <?php
                                    else :
                                        echo  $model->previous_details; 
                                    endif;
                            ?>     
                        </td>
                        <td>
                            <?php   if( in_array($model->eservice_id, array(
                                    \common\models\Eservice::RELIGION_CHANGE
                                    , common\models\Eservice::PREV_QUALIFICATION_CHANGE
                                    ,  common\models\Eservice::DISABILITY_CHANGE
                                    ,  common\models\Eservice::SOCIAL_CATEGORY_CHANGE))) : echo \common\models\ListType::getListTypeName($model->updated_details);
                                    elseif($model->eservice_id == common\models\Eservice::STUDY_MEDIUM_CHANGE):
                                        echo \common\models\Medium::getName($model->updated_details);
                                    elseif($model->eservice_id == common\models\Eservice::STUDY_CENTER_CHANGE):
                                       echo \common\models\StudyCenter::getCode($model->updated_details);
                                    elseif($model->eservice_id == common\models\Eservice::CHANGE_PERMANENT_ADDRESS): ?>
                            
                                    <?php
                                    else :
                                        echo  $model->updated_details; 
                                    endif;
                            ?>
                        </td>
                    </tr>
                </tbody>
            </table>
            <?php endif; ?>
          
            <?php endif; ?>
            <?php if(in_array($model->eservice_id, array(common\models\Eservice::ADD_TOC) )): ?>
                <?php $metadata = json_decode($model->comments); ?>
             <div class="clearfix"></div>
            <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">TOC Details</td>
                </tr>
            </table>
            <ul class="is__review-section__list">
                <?php if (isset($metadata->previous_board) && !empty($metadata->previous_board)): ?>
                <li>
                    <span class="is__review-section__list--field">Previous Board</span>
                    <span class="is__review-section__list--detail"><?php echo common\models\Board::getName($metadata->previous_board); ?></span>
                </li>
                <?php endif; ?>
                <?php if (isset($metadata->previous_passing_year) && !empty($metadata->previous_passing_year)): ?>
                <li>
                    <span class="is__review-section__list--field">Previous Passing Year</span>
                    <span class="is__review-section__list--detail"><?= $metadata->previous_passing_year ?></span>
                </li>
                <?php endif; ?>
                <?php if (isset($metadata->previous_roll_number) && !empty($metadata->previous_roll_number)): ?>
                <li>
                    <span class="is__review-section__list--field">Previous Roll No</span>
                    <span class="is__review-section__list--detail"><?= $metadata->previous_roll_number ?></span>
                </li>
                <?php endif; ?>
                 <?php if (isset($metadata->previous_subject) && !empty($metadata->previous_subject)): ?>
                <li>
                    <span class="is__review-section__list--field">Subject</span>
                    <span class="is__review-section__list--detail"><?= common\models\Subject::getName($metadata->previous_subject) ?></span>
                </li>
                <?php endif; ?>
                 <?php if (isset($metadata->previous_theory) && !empty($metadata->previous_theory)): ?>
                <li>
                    <span class="is__review-section__list--field">Theory Marks</span>
                    <span class="is__review-section__list--detail"><?= $metadata->previous_theory ?></span>
                </li>
                <?php endif; ?>
                 <?php if (isset($metadata->previous_practical) && !empty($metadata->previous_practical)): ?>
                <li>
                    <span class="is__review-section__list--field">Practical Marks</span>
                    <span class="is__review-section__list--detail"><?= $metadata->previous_practical; ?></span>
                </li>
                <?php endif; ?>
            </ul>
          <?php endif ; ?>
          
            <?php if(!empty($studentDocuments[\common\models\StudentDocument::PHOTO]) && $model->eservice_id == \common\models\Eservice::PHOTOGRAPH_CHANGE): ?>
            <div class="is__review-section--title"><span class="text">Student Photograph</span></div>
                <ul class="is__review-section__img-wrap">
                     <li>
                        <a href="javascript:;">
                            <figure data-fancybox="gallery" href="<?= $studentDocuments[\common\models\StudentDocument::PHOTO] ?>">
                                <img src="<?= $studentDocuments[\common\models\StudentDocument::PHOTO] ?>" alt="image" />
                            </figure>
                        </a>
                    </li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</section>

<div id="eserviceModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><i class="fa fa-bell"></i>Message</h4>
            </div>
            <div class="modal-body">
                <p class="notyMessage">Choose a reason for disapprove this document.</p>
                <div class="form-group">
                    <textarea class="form-conrol comments" placeholder="Comments..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="button grey small" data-dismiss="modal">Cancel</button>
                <button type="button" class="button blue small confirmMessage">Confirm</button>
            </div>
        </div>
    </div>
</div>