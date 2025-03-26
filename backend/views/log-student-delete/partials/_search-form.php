<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>

<?php
$form = ActiveForm::begin([
            'id' => 'searchForm',
            'method' => 'GET',
            'options' => [
                'autocomplete' => 'off'
            ],
        ]);

$searchParams = Yii::$app->request->queryParams;
$showSearchCls = (isset($searchParams['LogStudentDeleteSearch']) && array_filter($searchParams['LogStudentDeleteSearch'])) ? "" : "hide";

$streamCodes = isset($streamCodes) ? $streamCodes : common\models\Stream::getStreamDropdown();
$blockCodes = isset($blockCodes) ? $blockCodes : common\models\Block::getBlockDropdown();
$courseCodes = isset($courseCodes) ? $courseCodes : common\models\Course::getCourseDropdown();

$this->registerJs('CommonStudentController.createUpdate();');
?>
<div class="clearfix"></div>


<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?> ">
  <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
    <div class="form-grider design1">
      <div class="cop-form--container">
        <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
          <?=
              $form->field($model, 'name')->textInput([
                  'placeholder' => 'Student Name',
                  'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48'
              ])->label(FALSE)
          ?>
        </div>
      </div>
    </div>
    <div class="form-grider design1">
      <div class="cop-form--container">
        <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
          <div class="chosen-container chosen-container-single">
            <?=
              $form->field($model, 'stream_code', [
                  'template' => "{label}\n{input}\n{hint}\n{error}",
              ])
              ->dropDownList(
                  $streamCodes,  ['class' => 'chzn-select', 'prompt' => 'Select stream']
              )->label(FALSE);
            ?>
          </div>
        </div>
      </div>
    </div>
    <div class="form-grider design1">
        <div class="cop-form--container">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'block_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($blockCodes, ['class' => 'chzn-select', 'prompt' => 'Select Block']
                    )->label(FALSE);
                ?>
            </div>
        </div>
    </div>
    <div class="form-grider design1">
      <div class="cop-form--container">
          <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
              <div class="chosen-container chosen-container-single">

                  <?=
                  $form->field($model, 'course_code', [
                      'template' => "{label}\n{input}\n{hint}\n{error}",
                  ])
                  ->dropDownList(
                      $courseCodes, ['class' => 'chzn-select', 'prompt' => 'Select Course']
                  )->label(FALSE);
                  ?>
              </div>
          </div>
      </div>
    </div>
    <div class="form-grider design1">
      <div class="cop-form--container">
          <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
              <?=
                  $form->field($model, 'mobile_no')->textInput([
                      'placeholder' => 'Mobile Number',
                      'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                  ])->label(FALSE)
              ?>
          </div>
      </div>
    </div>
    <div class="form-grider design1" data-index='14'>
      <div class="cop-form--container">
          <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">

              <?=
                  $form->field($model, 'email')->textInput([
                      'placeholder' => 'Email',
                      'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                  ])->label(FALSE)
              ?>
          </div>
      </div>
    </div>
    <div class="form-grider design1">
      <div class="cop-form--container">
          <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">

              <?=
                  $form->field($model, 'from_date')->textInput([
                      'placeholder' => 'Registration From Date',
                      'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date'
                  ])->label(FALSE)
              ?>
          </div>
      </div>
  </div>

  <div class="form-grider design1">
      <div class="cop-form--container">
          <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">

              <?=
                  $form->field($model, 'to_date')->textInput([
                      'placeholder' => 'Registration To Date',
                      'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date'
                  ])->label(FALSE)
              ?>
          </div>
      </div>
  </div>
    <div class="filters-wrapper__action">
      <div class="adm-c-button cml-10">
        <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
        <a href="/log-student-delete/index" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
        <input type="submit" class="btn btn-success adm-u-pad15_22 text-light mb-1" value="Export" formaction="/log-student-delete/export" />
      </div>
    </diV>
  </div>
</div>



<?php ActiveForm::end(); ?>