<?php
  use yii\helpers\Html;
  use yii\bootstrap\ActiveForm;  
?>
<?php if($model->x_board == \common\models\Board::CBSE_BOARD_CODE || $model->previous_board == \common\models\Board::CBSE_BOARD_CODE):?>

<div id="studentDigiLockerModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
  <div class="modal-dialog" role="document" style="max-width:60%">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span> </button>
        <h4 class="modal-title"><i class="fa fa-check"></i> Verify student from DigiLocker</h4>
      </div>
      <div class="modal-body">
        <div class="adm-c-tabbing adm-c-tabbing-xs design5 withBorder">
          <ul class="adm-c-tabbing__nav js-navTabs nav-tabs nav u-flexed" role="tablist">
            <li role="presentation"><a class="adm-c-tabbing__nav__link  active" href="#xthclass-tab" aria-controls="xthclass" role="tab" data-toggle="tab">Xth Class</a></li>
            <li role="presentation"><a class="adm-c-tabbing__nav__link" href="#xiithclass-tab" aria-controls="xiithclass" role="tab" data-toggle="tab">XIIth Class</a></li>
          </ul>
          <!-- Tab panes -->
          <div class="tab-content widget__wrapper" style="padding:10px">
            <div role="tabpanel" class="tab-pane active" id="xthclass-tab">
              <?php
              $form = ActiveForm::begin([
                          'id' => 'studentDigiLocker10thForm',
                          'action' => yii\helpers\Url::toRoute(['student/verify-student-digi-locker']),
                          // 'enableAjaxValidation' => false,
                          // 'enableClientValidation' => true,
                          'options' => [                            
                            'class' => 'horizontal-form',
                            'autocomplete' => 'off'
                          ],
              ]);
            ?>
              <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2">
                <div class="form-grider cop-form design1">
                  <div class="head-wrapper">
                    <div class="head-wrapper__title">
                      <label class="head-wrapper__title-label fs14__medium"  for="student-x_passing_year">X Passing Year</label>
                    </div>
                  </div>
                  <div class="cop-form--container">
                    <input type="text" id="student-x_passing_year" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" name="x_passing_year" value="<?=$model->x_passing_year?>" placeholder="X Passing Year">
                  </div>
                  <p class="help-block help-block-error"></p>
                </div>
                <div class="form-grider cop-form design1">
                  <div class="head-wrapper">
                    <div class="head-wrapper__title">
                      <label class="head-wrapper__title-label fs14__medium"  for="student-x_roll_number">X Roll No</label>
                    </div>
                  </div>
                  <div class="cop-form--container">
                    <input type="text" id="student-x_roll_number" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" name="x_roll_number" value="<?=$model->x_roll_number?>" placeholder="X Roll No">
                  </div>
                  <p class="help-block help-block-error"></p>
                </div>
                <div class="form-grider cop-form design1">
                  <div class="head-wrapper">
                    <div class="head-wrapper__title">
                      <label class="head-wrapper__title-label fs14__medium"  for="student-x_name">Name</label>
                    </div>
                  </div>
                  <div class="cop-form--container">
                    <input type="text" id="student-x_name" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" name="x_name" value="<?=$model->name?>" placeholder="Name">
                  </div>
                  <p class="help-block help-block-error"></p>
                </div>
                <input type="hidden" name="board" value="cbse">
                <input type="hidden" name="api" value="sscer">
                <input type="hidden" name="format" value="pdf">
                <input type="hidden" name="guid" value="<?=$model->guid?>">
                <button type="button" class="button blue submitStudentFromDigiLocker classSubmitBtn" data-format="xml">Compare Data</button>
                <button type="button" class="button blue submitStudentFromDigiLocker classSubmitBtn"  data-format="pdf">Download Marksheet</button>
                <button type="button" class="button blue submitStudentFromDigiLocker classSubmitBtn"  data-format="result">Result Details</Details></button>
              </div>
              <?php ActiveForm::end(); ?>
            </div>
            <div role="tabpanel" class="tab-pane" id="xiithclass-tab">
              <?php
              $form = ActiveForm::begin([
                          'id' => 'studentDigiLocker12thForm',
                          'action' => yii\helpers\Url::toRoute(['student/verify-student-digi-locker']),
                          // 'enableAjaxValidation' => false,
                          // 'enableClientValidation' => true,
                          'options' => [                            
                            'class' => 'horizontal-form',
                            'autocomplete' => 'off'
                          ],
              ]);
            ?>
              <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2">
                <div class="form-grider cop-form design1">
                  <div class="head-wrapper">
                    <div class="head-wrapper__title">
                      <label class="head-wrapper__title-label fs14__medium"  for="student-previous_year_of_passing">XII Passing Year</label>
                    </div>
                  </div>
                  <div class="cop-form--container">
                    <input type="text" id="student-previous_year_of_passing"  class="cop-form--container-field fs14__regular adm-u-fieldHeight48" name="previous_year_of_passing" value="<?=$model->previous_year_of_passing?>" placeholder="XII Passing Year">
                  </div>
                  <p class="help-block help-block-error"></p>
                </div>
                <div class="form-grider cop-form design1">
                  <div class="head-wrapper">
                    <div class="head-wrapper__title">
                      <label class="head-wrapper__title-label fs14__medium"   for="student-previous_roll_number">XII Roll No</label>
                    </div>
                  </div>
                  <div class="cop-form--container">
                    <input type="text" id="student-previous_roll_number" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" name="previous_roll_number" value="<?=$model->previous_roll_number?>" placeholder="XII Roll No">
                  </div>
                  <p class="help-block help-block-error"></p>
                </div>
                <div class="form-grider cop-form design1">
                  <div class="head-wrapper">
                    <div class="head-wrapper__title">
                      <label class="head-wrapper__title-label fs14__medium"    for="student-xii_name">Name</label>
                    </div>
                  </div>
                  <div class="cop-form--container">
                    <input type="text" id="student-xii_name" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" name="xii_name" value="<?=$model->name?>" placeholder="Name">
                  </div>
                  <p class="help-block help-block-error"></p>
                </div>
                <input type="hidden" name="board" value="cbse">
                <input type="hidden" name="api" value="hscer">
                <input type="hidden" name="guid" value="<?=$model->guid?>">
                <input type="hidden" name="format" value="pdf">
                <button type="button" class="button blue submitStudentFromDigiLocker classSubmitBtn" data-format="xml">Compare Data</button>
                <button type="button" class="button blue submitStudentFromDigiLocker classSubmitBtn" data-format="pdf">Download Marksheet</button>
                <button type="button" class="button blue submitStudentFromDigiLocker classSubmitBtn" data-format="result">Result Details</Details></button>
              </div>
              <?php ActiveForm::end(); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- /.modal-content --> 
  </div>
  <!-- /.modal-dialog --> 
</div>
<?php endif;?>
<div id="studentDigiLockerComparisonModel" class="modal modal__wrapper fade" tabindex="2" role="dialog" aria-labelledby="gridSystemModalLabel"> </div>
