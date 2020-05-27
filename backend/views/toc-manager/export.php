<?php
use backend\models\TocForm;

$this->title = "Export Toc";
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <div class="container">
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <div class="clearfix"></div>
                    <div class="tabbable__custom">
                        <div class="tab-content">
                            <?php
                            $form = yii\bootstrap\ActiveForm::begin([
                                        'method' => 'POST',
                                        'options' => [
                                            'autocomplete' => 'off',
                                            'id' => 'StudentSearchForm',
                                        ]
                            ]);
                            ?>

                            <div class="row">
                                <?php if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
                                    <div class="col-md-3 col-sm-6 col-xs-12">
                                        <?=
                                                $form->field($model, 'regional_code')
                                                ->dropDownList(\common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Centre']
                                                )->label();
                                        ?>
                                    </div>
                                <?php endif;?>
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <?=
                                            $form->field($model, 'academic_year_code')
                                            ->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown([
                                                        'disallowStatus' => true,
                                                        'isAllowFilter' => 1]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                                            )->label();
                                    ?>
                                </div>
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <?=
                                            $form->field($model, 'block_code')
                                            ->dropDownList(
                                                    common\models\Block::getBlockStreamDropdown([
                                                        'streamName' => TRUE,
                                                        'forceCache' => TRUE,
                                                        'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                                                    ]), ['class' => 'chzn-select', 'prompt' => 'Select Block']
                                            )->label();
                                    ?>
                                </div>
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <?=
                                            $form->field($model, 'course_code')
                                            ->dropDownList(
                                                    common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                                            )->label();
                                    ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <?=
                                            $form->field($model, 'stream_code')
                                            ->dropDownList(
                                                    common\models\Stream::getStreamDropdown([
                                                        'forceCache' => TRUE,
                                                        'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                                                    ]), ['class' => 'chzn-select', 'prompt' => 'Select Stream']
                                            )->label();
                                    ?>
                                </div>
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <?=
                                    $form->field($model, 'enrollment_no')->textInput([
                                        'class' => 'c9n-ippt',
                                        'placeholder' => 'Enrollment Number',
                                        'autocomplete' => 'off'
                                    ])->label();
                                    ?>
                                </div>
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <?=
                                            $form->field($model, 'toc_status')
                                            ->dropDownList([common\models\StudentPreviousSubject::TOC_STATUS_APPROVED => 'Approved', common\models\StudentPreviousSubject::TOC_STATUS_REJECTED => 'Rejetced'], ['class' => 'chzn-select', 'prompt' => 'Select TOC Status']
                                            )->label();
                                    ?>
                                </div>
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <?=
                                            $form->field($model, 'type')
                                            ->dropDownList([TocForm::TYPE_CSV => 'CSV', TocForm::TYPE_TXT => 'TXT'], ['class' => 'chzn-select']
                                            )->label();
                                    ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-xs-12">
                                    <div class="form-group">
                                        <div class="grouping equal-button grouping__leftAligned">
                                            <?= \yii\helpers\Html::submitButton('Export', ['class' => 'button blue small', 'type' => 'submit']) ?>            
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php yii\bootstrap\ActiveForm::end(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
