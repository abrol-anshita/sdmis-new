<?php
use backend\models\TocForm;
use common\models\StudentSubject;
use yii\helpers\Url;

$this->title = "Export Toc";

$statusList = StudentSubject::getTocStatus();
$this->params['breadcrumb'][] = ['label' => 'Dashboard / TOC Manager ', 'url' => Url::toRoute(['toc-manager/export'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
    <div class="adm-c-mainContainer">
        <div class="adm-c-alert__customized">
            <?= $this->render('/layouts/partials/flash-message.php') ?>
        </div>
        <div class="filters-wrapper adm-u-pad7_10 ">
            <?php
            $form = yii\bootstrap\ActiveForm::begin([
                        'method' => 'POST',
                        'options' => [
                            'autocomplete' => 'off',
                            'id' => 'StudentSearchForm',
                        ]
            ]);
            ?>
                <?php if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
                        <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">   
                            <div class="form-grider design1">
                                <div class="cop-form--container">
                                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                        <?=
                                            $form->field($model, 'regional_code')
                                            ->dropDownList(\common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'All RC']
                                            )->label();
                                        ?>
                                    </div>
                                </div>
                            </div>
                <?php endif;?>
                        <div class="form-grider design1">
                            <div class="cop-form--container">
                                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                            <?=
                                    $form->field($model, 'academic_year_code')
                                    ->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown([
                                                'disallowStatus' => true,
                                                'isAllowFilter' => 1]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                                    )->label();
                            ?>
                                </div>
                            </div>
                        </div>
                        <div class="form-grider design1">
                            <div class="cop-form--container">
                                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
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
                            </div>
                        </div>
                        <div class="form-grider design1">
                            <div class="cop-form--container">
                                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">

                            <?=
                                    $form->field($model, 'course_code')
                                    ->dropDownList(
                                            common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                                    )->label();
                            ?>
                                </div>
                            </div>
                        </div>
                        <div class="form-grider design1">
                                <div class="cop-form--container">
                                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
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
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="cop-form--container">
                                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">

                                <?=
                                $form->field($model, 'enrollment_no')->textInput([
                                    'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                    'placeholder' => 'Enrollment Number',
                                    'autocomplete' => 'off'
                                ])->label();
                                ?>
                                    </div>
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="cop-form--container">
                                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">

                                <?=
                                        $form->field($model, 'toc_status')
                                        ->dropDownList($statusList, ['class' => 'chzn-select', 'prompt' => 'Select TOC Status']
                                        )->label();
                                ?>
                                    </div>
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="cop-form--container">
                                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">

                                <?=
                                        $form->field($model, 'type')
                                        ->dropDownList([TocForm::TYPE_CSV => 'CSV', TocForm::TYPE_TXT => 'TXT'], ['class' => 'chzn-select']
                                        )->label();
                                ?>
                                    </div>
                                </div>
                            </div>
                            <div class="filters-wrapper__action">
                                <div class="adm-c-button cml-10">
                                    <?= \yii\helpers\Html::submitButton('Export', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>            
                                </div>
                            </div>
    </div>
    <?php \yii\bootstrap\ActiveForm::end(); ?>
</div>
