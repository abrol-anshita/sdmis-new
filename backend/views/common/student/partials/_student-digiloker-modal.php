<?php
  use yii\helpers\Html;
  use yii\bootstrap\ActiveForm;  
?>
<?php if($model->x_board == \common\models\Board::CBSE_BOARD_CODE || $model->previous_board == \common\models\Board::CBSE_BOARD_CODE):?>
<div id="studentDigiLockerModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
  <div class="modal-dialog" role="document">    
    <div class="modal-content">    
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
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
              <div class="col-md-12 col-xs-12">
                <div class="form-group field-student-x_passing_year">
                  <label class="control-label" for="student-x_passing_year">X Passing Year</label>
                  <input type="text" id="student-x_passing_year" class="form-control " name="x_passing_year" value="<?=$model->x_passing_year?>" placeholder="X Passing Year">
                  <p class="help-block help-block-error"></p>
                </div>
              </div>
              <div class="col-md-12 col-xs-12">
                <div class="form-group field-student-x_roll_number">
                  <label class="control-label" for="student-x_roll_number">X Roll No</label>
                  <input type="text" id="student-x_roll_number" class="form-control " name="x_roll_number" value="<?=$model->x_roll_number?>" placeholder="X Roll No">
                  <p class="help-block help-block-error"></p>
                </div>
              </div>
              <div class="col-md-12 col-xs-12">
                <div class="form-group field-student-x_name">
                  <label class="control-label" for="student-x_name">Name</label>
                  <input type="text" id="student-x_name" class="form-control " name="x_name" value="<?=$model->name?>" placeholder="Name">
                  <p class="help-block help-block-error"></p>
                </div>
              </div>
              <div class="col-md-12 col-xs-12">
                <input type="hidden" name="board" value="cbse">
                <input type="hidden" name="api" value="sscer">
                <input type="hidden" name="format" value="pdf">
                <input type="hidden" name="guid" value="<?=$model->guid?>">
                <button type="button" class="button blue submitStudentFromDigiLocker classSubmitBtn" data-format="xml">Compare Data</button>                
                <button type="button" class="button blue submitStudentFromDigiLocker classSubmitBtn"  data-format="pdf">Download Marksheet</button> 
              </div>
            </div>
            <?php ActiveForm::end(); ?>
          </div>
          <div role="tabpanel" class="tab-pane" id="xiithclass-tab">
          <div role="tabpanel" class="tab-pane active" id="xthclass-tab">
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
            <div class="row">
              <div class="col-md-12 col-xs-12">
                <div class="form-group field-student-previous_year_of_passing">
                  <label class="control-label" for="student-previous_year_of_passing">XII Passing Year</label>
                  <input type="text" id="student-previous_year_of_passing" class="form-control " name="previous_year_of_passing" value="<?=$model->previous_year_of_passing?>" placeholder="XII Passing Year">
                  <p class="help-block help-block-error"></p>
                </div>
              </div>
              <div class="col-md-12 col-xs-12">
                <div class="form-group field-student-previous_roll_number">
                  <label class="control-label" for="student-previous_roll_number">XII Roll No</label>
                  <input type="text" id="student-previous_roll_number" class="form-control " name="previous_roll_number" value="<?=$model->previous_roll_number?>" placeholder="XII Roll No">
                  <p class="help-block help-block-error"></p>
                </div>
              </div>
              <div class="col-md-12 col-xs-12">
                <div class="form-group field-student-xii_name">
                  <label class="control-label" for="student-xii_name">Name</label>
                  <input type="text" id="student-xii_name" class="form-control " name="xii_name" value="<?=$model->name?>" placeholder="Name">
                  <p class="help-block help-block-error"></p>
                </div>
              </div>
              <div class="col-md-12 col-xs-12">
                <input type="hidden" name="board" value="cbse">
                <input type="hidden" name="api" value="hscer">
                <input type="hidden" name="guid" value="<?=$model->guid?>">
                <input type="hidden" name="format" value="pdf">
                <button type="button" class="button blue submitStudentFromDigiLocker classSubmitBtn" data-format="xml">Compare Data</button>                
                <button type="button" class="button blue submitStudentFromDigiLocker classSubmitBtn" data-format="pdf">Download Marksheet</button>             
              </div>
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
<div id="studentDigiLockerComparisonModel" class="modal modal__wrapper fade" tabindex="2" role="dialog" aria-labelledby="gridSystemModalLabel">
</div>
  