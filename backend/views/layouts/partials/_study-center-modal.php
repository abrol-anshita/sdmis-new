<?php

//$studentAddress = \common\models\StudentAddress::getStudentAddress($student->id);
//
//
//$states = \common\models\location\State::getStateDropdown();
//
//
//$districts = [];
//if (isset($studentAddress['correspondenceAddress']['state_code'])) {
//    $districts = \common\models\location\District::getDistrictDropdown(['stateCode' => $studentAddress['correspondenceAddress']['state_code']]);
//}

//$studyCenters = [];
//if (isset($studentAddress['correspondenceAddress']['district_code'])) {
//    $studyCenters = common\models\StudyCenter::getStudyCenterDropdown([
//                'districtCode' => $student->district_code
//    ]);
//}
//
?>

<div class="modal-dialog">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
      <h4 class="modal-title">Student AI Center(s)</h4>
    </div>
    <div class="modal-body">
      <div class="row">
        <div class="col-12">
          <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
            <div class="form-grider design1">
              <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <select class="chzn-select state">
                  <option value="">Select State</option>
                  <?php foreach ($states as $id => $state): ?>
                  <?php
                                        $selected = '';
                                        if (isset($studentAddress['correspondenceAddress']['state_code']) && $id == $studentAddress['correspondenceAddress']['state_code']) {
                                            $selected = 'selected="selected"';
                                        }
                                        ?>
                  <option value="<?= $id ?>" <?= $selected ?>>
                  <?= $state ?>
                  </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="form-grider design1">
              <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <select class="chzn-select district">
                  <option value="">Select District</option>
                  <?php foreach ($districts as $id => $district): ?>
                  <?php
                                    $selected = '';
                                    if (isset($studentAddress['correspondenceAddress']['district_code']) && $id == $studentAddress['correspondenceAddress']['district_code']) {
                                        $selected = 'selected="selected"';
                                    }
                                    ?>
                  <option value="<?= $id ?>" <?= $selected ?>>
                  <?= $district ?>
                  </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            
            <div class="form-grider design1">
              <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <select class="chzn-select firstStudyCenter">
              <option value="">Select AI Center</option>
              <?php foreach ($studyCenters as $id => $center): ?>
              <?php
//                                if (!\yii\helpers\ArrayHelper::isIn($id, $availableStudyCenters)) {
//                                    continue;
//                                }
                                ?>
              <option value="<?= $id ?>">
              <?= $center ?>
              </option>
              <?php endforeach; ?>
            </select>
              </div>
            </div>
            
            
            <div class="form-grider design1">
              <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
               <select class="chzn-select secondStudyCenter">

              <option value="">Select AI Center</option>
              <?php foreach ($studyCenters as $id => $center): ?>
              <?php
//                                if (!\yii\helpers\ArrayHelper::isIn($id, $availableStudyCenters)) {
//                                    continue;
//                                }
                                ?>
              <option value="<?= $id ?>">
              <?= $center ?>
              </option>
              <?php endforeach; ?>
            </select>
              </div>
            </div>
             </div>
            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2">
            <div class="form-grider design1">
              <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
               <select class="chzn-select thirdStudyCenter">
              <option value="">Select AI Center</option>
              <?php foreach ($studyCenters as $id => $center): ?>
              <?php
//                                if (!\yii\helpers\ArrayHelper::isIn($id, $availableStudyCenters)) {
//                                    continue;
//                                }
                                ?>
              <option value="<?= $id ?>">
              <?= $center ?>
              </option>
              <?php endforeach; ?>
            </select>
              </div>
            </div>
            </div>
         
        </div>
      </div>
     
      
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      <button type="button" class="btn btn-primary updateStudyCenter">Update</button>
    </div>
  </div>
</div>
