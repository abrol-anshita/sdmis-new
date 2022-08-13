<div class="clearfix"></div>
<div class="u-generic__box design2">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Student Details </div>
         
        </div>
                 
      </div>
    </div>
    <div class="adm-c-readOnly__screen__container">
              <ul class="adm-c-readOnly__screen__container__grid col2">
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Enrollment No</div>
                  <div class="field-value"><?= $model->student->enrollment_no ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Reference No</div>
                  <div class="field-value"><?= $model->student->reference_no ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Name Of Candidate</div>
                  <div class="field-value"><?= $model->student->name ?></div>
                </li>
             

                <li class="adm-c-readOnly__screen__container__list">
                                <div class="field-label">Academic year</div>
                                <div class="field-value"><?= $model->student->academic_year_code ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                                <div class="field-label">Course</div>
                                <div class="field-value"><?= $model->student->courseCode->name ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                                <div class="field-label">Block</div>
                                <div class="field-value"><?= $model->student->blockCode->name ?></div>
                </li>
      
                
                
                    <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
                        <li  class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Email</div>
                                <div class="field-label">
                                        <?= \components\Helper::emailMasking($model->student->email); ?>
                                </div>
                        </li>
                        <?php else: ?>

                        <li  class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Email</div>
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
                    
                <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
                    <li  class="adm-c-readOnly__screen__container__list">
                      <div class="field-label">Mobile</div>
                      <div class="field-label"><?= $model->student->mobile_no ?></div>
                </li> 
                  
                <?php else: ?>
                    <li  class="adm-c-readOnly__screen__container__list">
                       <div class="field-label">Mobile</div>
                       <div class="field-label"><?= \components\Helper::mask($model->student->mobile_no, 0, 7) ?></div>
                        
                    </li>
                <?php endif; ?>
                </ul>
            </div>
  </div> 
  


