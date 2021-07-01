<?php
  use yii\helpers\Html;
  use yii\bootstrap\ActiveForm;  
?>
<?php if($model->x_board):?>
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
        <ul class="nav nav-tabs" role="tablist">
          <li role="presentation" class="active"><a href="#xthclass-tab" aria-controls="xthclass" role="tab" data-toggle="tab">Xth Class</a></li>
          <li role="presentation"><a href="#xiithclass-tab" aria-controls="xiithclass" role="tab" data-toggle="tab">XIIth Class</a></li>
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
            <div class="row">
              <div class="col-md-12 col-xs-12">
                <?=
                  $form->field($model, 'x_passing_year')->textInput([
                      'template' => "{label}\n{input}\n{hint}\n{error}",
                      'required' => true,
                      'autofocus' => false,
                      'class' => 'form-control ',
                      'placeholder' => 'X Passing Year',
                  ])->label(true)
                  ?>
              </div>
              <div class="col-md-12 col-xs-12">
                <?=
                  $form->field($model, 'x_roll_number')->textInput([
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                      'required' => true,
                      'autofocus' => false,
                      'class' => 'form-control ',
                      'placeholder' => 'X Roll Number',
                  ])->label(true)
                  ?>
              </div>
              <div class="col-md-12 col-xs-12">
                <?=
                  $form->field($model, 'name')->textInput([
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                      'required' => true,
                      'autofocus' => false,
                      'class' => 'form-control ',
                      'placeholder' => 'X Student Full Name',
                  ])->label(true)
                  ?>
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
                <?=
                  $form->field($model, 'previous_year_of_passing')->textInput([
                      'template' => "{label}\n{input}\n{hint}\n{error}",
                      'required' => true,
                      'autofocus' => false,
                      'class' => 'form-control ',
                      'placeholder' => 'XII Passing Year',
                  ])->label('XIIth Passing year')
                  ?>
              </div>
              <div class="col-md-12 col-xs-12">
                <?=
                  $form->field($model, 'previous_roll_number')->textInput([
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                      'required' => true,
                      'autofocus' => false,
                      'class' => 'form-control ',
                      'placeholder' => 'XII Roll Number',
                  ])->label('XIIth Roll Number')
                  ?>
              </div>
              <div class="col-md-12 col-xs-12">
                <?=
                  $form->field($model, 'name')->textInput([
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                      'required' => true,
                      'autofocus' => false,
                      'class' => 'form-control ',
                      'placeholder' => 'X Student Full Name',
                  ])->label(true)
                  ?>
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
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<?php endif;?>
<div id="studentDigiLockerComparisonModel" class="modal modal__wrapper fade" tabindex="2" role="dialog" aria-labelledby="gridSystemModalLabel">
</div>
  