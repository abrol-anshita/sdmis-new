<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Course;
use common\models\location\District;
use common\models\location\State;
use common\models\PcpStudyCentreAllocation;

$this->title = 'Select PCP Centre';
$this->registerJs("PcpAllocationController.createUpdate()");
?>
<?php
$form = ActiveForm::begin([
            'id' => 'mediumForm',
            'options' => [
                'autocomplete' => 'off'
            ],
        ]);
?>
<style>
.panel-heading .accordion-toggle:after {
	/* symbol for "opening" panels */
	font-family: 'Glyphicons Halflings';  /* essential for enabling glyphicon */
	content: "\e114";    /* adjust as needed, taken from bootstrap.css */
	float: right;        /* adjust as needed */
	color: grey;         /* adjust as needed */
}
.panel-heading .accordion-toggle.collapsed:after {
	/* symbol for "collapsed" panels */
	content: "\e080";    /* adjust as needed, taken from bootstrap.css */
}
</style>

<div class="adm-c-mainContainer">
  <div class="row">
    <div class="col-12">
      <div class="adm-basicBlock white p-2">
        <div class="adm-c-readOnly__screen design1">
          <div class="adm-c-sectionHeader design4">
            <div class="adm-c-sectionHeader__container">
              <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Select PCP Centre</div>
              </div>
            </div>
          </div>
          <div class="adm-c-readOnly__screen__container">
            <ul  class="adm-c-readOnly__screen__container__grid col2">
              <li class="adm-c-readOnly__screen__container__list">
                <div class="field-label">Name</div>
                <div class="field-value">
                  <?= $studyCentre['code'] . '-' . $studyCentre['name']; ?>
                </div>
              </li>
              <li class="adm-c-readOnly__screen__container__list">
                <div class="field-label">Address</div>
                <div class="field-value">
                  <?=
                                                                $studyCentre['address1'] .
                                                                ' ' . $studyCentre['address2'] .
                                                                ' ' . $studyCentre['address3'] .
                                                                ' ' . State::getName($studyCentre['state_code']) .
                                                                ' ' . District::getName($studyCentre['district_code']);
                                                                ?>
                </div>
              </li>
              <li class="adm-c-readOnly__screen__container__list">
                <div class="field-label">Is Active</div>
                <div class="field-value">
                  <?= ($studyCentre['is_active'] == 1) ? "<div class='check-status'><span class='badge badge-success'>Active</span></div>" : "<div class='check-status'><span class='badge badge-danger'>Inactive</span></div>" ?>
                </div>
              </li>
              <li class="adm-c-readOnly__screen__container__list">
                <div class="field-label">Is Science</div>
                <div class="field-value">
                  <?= ($studyCentre['is_science'] == 1) ? "<div class='check-status'><span class='badge badge-success'>Yes</span></div>" : "<div class='check-status'><span class='badge badge-danger'>No</span></div>" ?>
                </div>
              </li>
              <li class="adm-c-readOnly__screen__container__list">
                <div class="field-label">Is Disabled</div>
                <div class="field-value">
                  <?= ($studyCentre['is_disabled'] == 1) ? "<div class='check-status'><span class='badge badge-success'>Yes</span></div>" : "<div class='check-status'><span class='badge badge-danger'>No</span></div>" ?>
                </div>
              </li>
              <li class="adm-c-readOnly__screen__container__list">
                <div class="field-label">Is Jail</div>
                <div class="field-value">
                  <?= ($studyCentre['jail'] == 1) ? "<div class='check-status'><span class='badge badge-success'>Yes</span></div>" : "<div class='check-status'><span class='badge badge-danger'>No</span></div>" ?>
                </div>
              </li>
            </ul>
          </div>
          <div class="clearfix"></div>
          <div class="adm-c-accordion withIcon withArrow IconSize20 infoBg colorLight mt-3">
            <div id="accordion8" class="according">
              <div class="card">
                <div class="card-header"> <a class="card-link" data-toggle="collapse" href="#accordionV811">10th (Secondary) </a> </div>
                <div id="accordionV811" class="collapse show" data-parent="#accordion8">
                  <div class="card-body"> 

                  <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2">
                    <div class="form-grider design1">
                    <div class="adm-c-buttonset md">
                        <div class="c-buttonset xsm radio-design2 cmb-5">
                          <label class="adm-u-flexed adm-u-align-center">
                            <input type="radio" name="Radio[]" value="task">
                            <span></span>
                            <span class="text-md small ml-2">Tasks</span>
                          </label>
                        </div>
                    </div>
                    </div>
                    </div>

                  </div>
                </div>
              </div>
              <div class="card">
                <div class="card-header"> <a class="collapsed card-link" data-toggle="collapse" href="#accordionV812">Collapsible
                  Group Item #2</a> </div>
                <div id="accordionV812" class="collapse" data-parent="#accordion8">
                  <div class="card-body"> Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nemo eaque porro alias assumenda accusamus incidunt odio molestiae maxime quo atque in et quaerat, vel unde aliquam aperiam quidem consectetur omnis dicta officiis? Dolorum, error dolorem! </div>
                </div>
              </div>
              
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="page-main-content">
<section class="container">
<div class="content-wrap">
<div class="row">
<div class="col-md-12 col-xs-12">
  <div class="widget__wrapper">
    <div class="table__structure table__structure-scrollable table__structure__additioanl-design">
      <div class="table__structure__head">
        <div class="section-head">
          <div class="section-head--title has-padding-bottom-10 has-padding-top-10">Select PCP Centre</div>
        </div>
      </div>
      <div class="panel-group" id="accordion">
        <div class="panel panel-default">
          <div class="panel-heading">
            <h4 class="panel-title"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseOne"> 10th (Secondary) </a> </h4>
          </div>
          <div id="collapseOne" class="panel-collapse collapse in">
            <div class="panel-body">
              <div class="row">
                <div class="col-sm-12 col-md-4">
                  <?=
                                            $form->field($model, 'sec_type')
                                            ->radioList([
                                                1 => 'Self',
                                                2 => 'External'], [
                                                'value' => !empty($model->sec_type) ? $model->sec_type : 1,
                                                'class' => 'center__type'
                                            ])->label('Type');
                                    ?>
                </div>
                <div class="col-md-8">
                  <div id="sec" class="hide row">
                    <div class="col-sm-12 col-md-6">
                      <?=
                                                    $form->field($model, 'sec_district', [
                                                        'template' => "{label}\n{input}\n{hint}\n{error}",
                                                    ])
                                                    ->dropDownList(District::getDistrictDropdown(['regionalCentreCode' => $studyCentre['regional_center_code']]), [
                                                        'class' => 'chosen-select ai_district',
                                                        'prompt' => 'Select District',
                                                        'data' => [
                                                            'guid' => $studyCentre['guid'],
                                                            'updateid' => 'pcpcentreallocation-sec_ai',
                                                            'assessmentcenter' => 'sec_ac',
                                                            'coursecode' => Course::SECONDARY
                                                        ]
                                                    ])->label('Select District')
                                            ?>
                    </div>
                    <div class="col-sm-12 col-md-6 sec_ac" data-assessment="<?= $model->sec_ai; ?>">
                      <?=
                                                    $form->field($model, 'sec_ai', [
                                                        'template' => "{label}\n{input}\n{hint}\n{error}",
                                                    ])
                                                    ->dropDownList([], ['class' => 'chosen-select', 'prompt' => 'Select PCP Centre']
                                                    )->label('Select Pcp centre')
                                            ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="panel panel-default">
          <div class="panel-heading">
            <h4 class="panel-title"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo"> 12th (Sr. Secondary) </a> </h4>
          </div>
          <div id="collapseTwo" class="panel-collapse collapse">
            <div class="panel-body">
              <div class="row">
                <div class="col-sm-12 col-md-2">
                  <?=
                                            $form->field($model, 'same_as_sec')
                                            ->checkbox(['class' => 'same_as_sec'])
                                            ->label('Same as secondary');
                                    ?>
                </div>
                <div class="sr_sec_type">
                  <div class="col-sm-12 col-md-2">
                    <?=
                                                $form->field($model, 'sr_sec_type')
                                                ->radioList([
                                                    1 => 'Self', 
                                                    2 => 'External'], [
                                                        'value' => !empty($model->sr_sec_type) ? $model->sr_sec_type : 1, 
                                                        'class' => 'center__type'
                                                        ])
                                                ->label('Type');
                                        ?>
                  </div>
                  <div class="col-md-8">
                    <div id="sr_sec" class="hide row">
                      <div class="col-sm-12 col-md-6">
                        <?=
                                                    $form->field($model, 'sr_sec_district', [
                                                        'template' => "{label}\n{input}\n{hint}\n{error}",
                                                    ])
                                                    ->dropDownList(District::getDistrictDropdown(['regionalCentreCode' => $studyCentre['regional_center_code']]), [
                                                        'class' => 'chosen-select ai_district',
                                                        'prompt' => 'Select District',
                                                        'data' => [
                                                            'guid' => $studyCentre['guid'],
                                                            'updateid' => 'pcpcentreallocation-sr_sec_ai',
                                                            'assessmentcenter' => 'sr_sec_ac',
                                                            'coursecode' => Course::SENIOR_SECONDARY
                                                        ]
                                                    ])->label('Select District')
                                            ?>
                      </div>
                      <div class="col-sm-12 col-md-6 sr_sec_ac" data-assessment="<?= $model->sr_sec_ai; ?>">
                        <?=
                                                    $form->field($model, 'sr_sec_ai', [
                                                        'template' => "{label}\n{input}\n{hint}\n{error}",
                                                    ])
                                                    ->dropDownList([], ['class' => 'chosen-select', 'prompt' => 'Select PCP Centre']
                                                    )->label('Select Pcp centre')
                                            ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-sm-12">
          <?= Html::activeHiddenInput($model, 'url', ['value' => Yii::$app->request->referrer]); ?>
          <?= Html::submitButton('Save', ['class' => 'button blue small', 'name' => 'regional-centre-button']) ?>
          <a href="<?= Yii::$app->request->referrer; ?>" class="button grey small has-margin-left-10">Cancel</a> </div>
      </div>
    </div>
  </div>
  <!--Page content end-->
  <div class="clearfix"></div>
</div>
<?php ActiveForm::end(); ?>
