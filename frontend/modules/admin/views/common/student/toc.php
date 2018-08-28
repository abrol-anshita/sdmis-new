<?php
$this->title = 'TOC Student Export';

$this->registerJs('ExamCenterController.calendar();');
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
                                        'id' => 'StudentTocForm',
                                        'options' => [
                                            'class' => 'widget__wrapper-searchFilter',
                                            'autocomplete' => 'off'
                                        ],
                            ]);
                            ?>

                            <div class="row">
                                <div class="col-md-4 col-sm-12 col-xs-12">
                                    <div class="form-group cog-select">
                                        <?=
                                        yii\bootstrap\Html::dropDownList('stream_code', NULL,
                                        \common\models\Stream::getStreamDropdown(), [
                                           'prompt' => 'Select Stream',
                                           'class' => 'chzn-select',
                                           //'required' => TRUE 
                                        ]);
                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <?=
                                        yii\bootstrap\Html::textInput('from_date', '', [
                                            'autofocus' => false,
                                            'class' => 'c9n-ippt start__date',
                                            'placeholder' => 'From Date',
                                            'required' => TRUE
                                        ]);
                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <?=
                                        yii\bootstrap\Html::textInput('to_date', '', [
                                            'autofocus' => false,
                                            'class' => 'c9n-ippt end__date',
                                            'placeholder' => 'To Date',
                                            'required' => TRUE
                                        ]);
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-xs-12">
                                    <div class="form-group">
                                        <div class="grouping equal-button grouping__leftAligned">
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