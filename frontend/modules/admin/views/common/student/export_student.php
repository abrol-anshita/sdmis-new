<?php
$this->title = 'Student Export';
?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <div class="table__structure table__structure-scrollable">
                        <div class="table__structure__head">
                            <div class="section-head">
                                <div class="section-head--title"><?= $this->title ?></div>
                                <div class="section-head__optionSets">
                                    <div class="section-head__optionSets--filter" style="flex: none;">&nbsp;</div>

                                </div>
                            </div>
                            <?php
                            $form = \yii\bootstrap\ActiveForm::begin([
                                        'id' => 'StudentExportForm',
                                        'options' => [
                                            'class' => 'widget__wrapper-searchFilter',
                                            'autocomplete' => 'off'
                                        ],
                            ]);
                            ?>

                            <div class="row">
                                <?php $student_fields = Yii::$app->params['student_fields'];
                                      if(Yii::$app->user->hasSubAdminRole()){
                                          unset($student_fields['mobile_no']);
                                          unset($student_fields['email']);
                                          unset($student_fields['aadhaar_number']);
                                      }
                                ?>
                            </div>
                            <div class="row">
                                <?php foreach ($student_fields as $key => $val): ?>
                                    <div class="col-md-3 col-xs-12">
                                        <div class="form-group">
                                            <div class="is__form__sub-head--optionSet">
                                                <div class="checkbox pull-left field-RememberMe">
                                                    <label>
                                                        <input id="<?php echo $key; ?>" name="<?php echo $key; ?>" value="<?php echo $val; ?>" type="checkbox" checked >
                                                        <span for="<?php Echo $key ;?>"><?php echo $val; ?></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-xs-12">
                                    <div class="form-group">
                                        <div class="grouping equal-button grouping__leftAligned">
                                            <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?> 
                                                <a class="button grey pull-right small has-margin-left-10" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
                                            <?php endif; ?>
                                            <?= \yii\helpers\Html::submitButton('Export', ['class' => 'button blue small pull-right', 'name' => 'button']) ?>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php \yii\bootstrap\ActiveForm::end(); ?>

                        </div>

                </section>
            </div>
        </div>
    </div>
</div>