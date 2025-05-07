<div class="clearfix"></div>

<div class="u-generic__box design2">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Eservice Additional Details</div>
         
        </div>
                 
      </div>
    </div>


<?php if (isset($model->previous_details) || isset($model->updated_details)) : ?>
    <?php if (in_array($model->eservice_id, array(common\models\Eservice::CHANGE_PERMANENT_ADDRESS, common\models\Eservice::CHANGE_CORRESPONDENCE_ADDRESS))): ?>
        <?php
        $prev_details = json_decode($model->previous_details);
        $new_details = json_decode($model->updated_details);
        ?>

        <div class="adm-c-readOnly__screen__container">
            <ul class="adm-c-readOnly__screen__container__grid col2">
             
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Previous Details</div>
                  <div class="field-value"></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Updated Details</div>
                  <div class="field-value"></div>
                </li>
                 <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">House No</div>
                  <div class="field-value"><?= isset($prev_details->house_no) ? $prev_details->house_no : ''; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">House No</div>
                  <div class="field-value"><?= isset($new_details->house_no) ? $new_details->house_no : ''; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Street</div>
                  <div class="field-value"><?= isset($prev_details->street) ? $prev_details->street : ''; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Street</div>
                  <div class="field-value"><?= isset($new_details->street) ? $new_details->street : ''; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Village</div>
                  <div class="field-value"><?= isset($prev_details->village) ? $prev_details->village : ''; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Village</div>
                  <div class="field-value"><?= isset($new_details->village) ? $new_details->village : ''; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">State</div>
                  <div class="field-value"><?= isset($prev_details->state) ? common\models\location\State::getName($prev_details->state) : '' ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">State</div>
                  <div class="field-value"><?= isset($new_details->state) ? common\models\location\State::getName($new_details->state) : '' ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">District</div>
                  <div class="field-value"><?= isset($prev_details->district) ? common\models\location\District::getName($prev_details->district) : ''; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">District</div>
                  <div class="field-value"><?= isset($new_details->district) ? common\models\location\District::getName($new_details->district) : ''; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Pincode</div>
                  <div class="field-value"><?= isset($prev_details->pincode) ? $prev_details->pincode : ''; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Pincode</div>
                  <div class="field-value"><?= isset($new_details->pincode) ? $new_details->pincode : ''; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Stdcode</div>
                  <div class="field-value"><?= isset($prev_details->std_code) ? $prev_details->std_code : ''; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Stdcode</div>
                  <div class="field-value"><?= isset($new_details->std_code) ? $new_details->std_code : ''; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Telephone</div>
                  <div class="field-value"><?= isset($prev_details->telephone) ? $prev_details->telephone : ''; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Telephone</div>
                  <div class="field-value"><?= isset($new_details->telephone) ? $new_details->telephone : ''; ?></div>
                </li>
           
            </ul>
        </div>

    <?php else: ?>

        <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__container">
                 <div class="adm-c-tableGrid__box table-responsive withScroll">
                    <table class="table">
                        <thead>
                          <?php if (in_array($model->eservice_id,\common\models\Eservice::byPostAddressRequiredServicesList())):?>
                            <tr>
                                <th>Address</th> 
                            </tr>
                            <tr>
                                <td><?php echo $model->updated_details; ?></td>
                            </tr>                               
                          <?php else: ?>                          
                                <tr>
                                    <?php if(in_array($model->eservice_id, array( \common\models\Eservice::REMOVE_TOC, 
                                    \common\models\Eservice::REMOVE_SUBJECT))): ?>
                                        <th>Previous Subjects</th>
                                        <th>Subjects to Remove</th>
                                    <?php else: ?>
                                        <th>Previous Details</th>
                                        <th>Updated Details</th>
                                    <?php endif; ?>
                                </tr>
                          </thead>
                            <tbody>
                              <tr>

                                  <td>
                                      <?php
                                      if (in_array($model->eservice_id, array(
                                                  \common\models\Eservice::RELIGION_CHANGE
                                                  , common\models\Eservice::PREV_QUALIFICATION_CHANGE, common\models\Eservice::SOCIAL_CATEGORY_CHANGE, common\models\Eservice::DISABILITY_CHANGE))) :
                                          echo \common\models\ListType::getListTypeName($model->previous_details);
                                      elseif ($model->eservice_id == common\models\Eservice::STUDY_MEDIUM_CHANGE):
                                          echo \common\models\Medium::getName($model->previous_details);
                                      elseif ($model->eservice_id == common\models\Eservice::STUDY_CENTER_CHANGE):
                                          echo \common\models\StudyCenter::getCode($model->previous_details);
                                      elseif ($model->eservice_id == common\models\Eservice::CHANGE_BOARD):
                                          echo \common\models\Board::getName($model->previous_details);
                                      elseif ($model->eservice_id == common\models\Eservice::CHANGE_PERMANENT_ADDRESS):
                                          ?>
                                          <?php $prev_details = json_decode($model->previous_details); ?>

                                          <?php
                                      elseif ($model->eservice_id == \common\models\Eservice::CHANGE_EXAM_CENTER) :
                                          $examCenter = \common\models\StudentEservice::getExamCenterName($model->previous_details); ?>
                                          <p>Name: <?= $examCenter['name']; ?></p>
                                          <p>Code: <?= !empty($examCenter['codes']) ? implode(' / ', $examCenter['codes']) : ''; ?></p>
                                          <p>Address: <?= $examCenter['address1'].', '; ?><?= $examCenter['address2'].', '; ?><?= $examCenter['districtName'].', '; ?> <?= $examCenter['stateName'].', '; ?><?= $examCenter['pincode']; ?></p>
                                          <?php elseif($model->eservice_id == \common\models\Eservice::X_PASSING_MONTH_CHANGE): 
                                              echo $model->previous_details == \common\models\Block::STREAM_1BLOCK_1_CODE ? 'April' : 'October';
                                          ?>
                                      <?php
                                      elseif (in_array($model->eservice_id, array(
                                    \common\models\Eservice::REMOVE_TOC, 
                                    \common\models\Eservice::REMOVE_SUBJECT  
                                        ))):
                                      $previousDetails = json_decode($model->previous_details, true);
                                          foreach($previousDetails as $code => $value ){
                                            // print_r($previousDetails);
                                              echo $value."<br>";
                                          }
                                      ?>
                                      <?php else: ?>
                                        <?php echo $model->previous_details; ?>
                                      <?php endif;?>     
                                    </td>
                                  <td>
                                    <?php
                                        if (in_array($model->eservice_id, array(
                                                    \common\models\Eservice::RELIGION_CHANGE
                                                    , common\models\Eservice::PREV_QUALIFICATION_CHANGE
                                                    , common\models\Eservice::DISABILITY_CHANGE
                                                    , common\models\Eservice::SOCIAL_CATEGORY_CHANGE))) : echo \common\models\ListType::getListTypeName($model->updated_details);
                                        elseif ($model->eservice_id == common\models\Eservice::STUDY_MEDIUM_CHANGE):
                                            echo \common\models\Medium::getName($model->updated_details);
                                        elseif ($model->eservice_id == common\models\Eservice::STUDY_CENTER_CHANGE):
                                            echo \common\models\StudyCenter::getCode($model->updated_details);
                                        elseif ($model->eservice_id == common\models\Eservice::CHANGE_BOARD):
                                            echo \common\models\Board::getName($model->updated_details);
                                        elseif ($model->eservice_id == common\models\Eservice::CHANGE_PERMANENT_ADDRESS):
                                    ?>

                                    <?php
                                      elseif ($model->eservice_id == \common\models\Eservice::CHANGE_EXAM_CENTER) :
                                      $examCenter = \common\models\StudentEservice::getExamCenterName($model->updated_details); ?>
                                          <p>Name: <?= $examCenter['name']; ?></p>
                                          <p>Code: <?= !empty($examCenter['codes']) ? implode(' / ', $examCenter['codes']) : ''; ?></p>
                                          <p>Address: <?= $examCenter['address1'].', '; ?><?= $examCenter['address2'].', '; ?><?= $examCenter['districtName'].', '; ?> <?= $examCenter['stateName'].', '; ?><?= $examCenter['pincode']; ?></p>
                                      <?php
                                      elseif ($model->eservice_id == \common\models\Eservice::REMOVE_SUBJECT):         
                                        $details =  \common\models\Subject::findByCode($model->updated_details);
                                            echo $details['name'].'-'.$details['code'];                         
                                        ?>
                                        <?php elseif($model->eservice_id == \common\models\Eservice::X_PASSING_MONTH_CHANGE): 
                                          echo $model->updated_details == \common\models\Block::STREAM_1BLOCK_1_CODE ? 'April' : 'October';
                                        ?>
                                        
                                        <?php
                                      else :
                                          echo $model->updated_details;
                                      endif;
                                    ?>
                                  </td>
                              </tr>
                          <?php endif; ?>
                            <?php
                            if ($model->eservice_id == common\models\Eservice::PREV_QUALIFICATION_CHANGE): $comments = json_decode($model->comments);
                                $prevStatusList = common\models\Student::getPrevQualificationStatus();
                                ?>
                                <tr>
                                    <td><?= isset($prevStatusList[$comments->previous_status]) ? $prevStatusList[$comments->previous_status] : '' ?></td>
                                    <td><?= isset($prevStatusList[$comments->new_status]) ? $prevStatusList[$comments->new_status] : '' ?></td>
                                </tr>
                            <?php endif; ?>
                          </tbody>
                    </table>
        </div>
     </div>
    </div>
 </section>
    <?php endif; ?>
<?php endif; ?>
