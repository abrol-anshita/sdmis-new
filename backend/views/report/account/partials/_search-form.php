<?php
$searchParams = Yii::$app->request->queryParams;

$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'accountSearchForm',
            'action' => \yii\helpers\Url::toRoute(['report/account/index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['AccountSearchForm']) && !empty($searchParams['AccountSearchForm'])) ? "style='display:block;'" : "" ?>>
    <ul>
        <li>
            <?=
            $form->field($model, 'from_date')->textInput([
                'placeholder' => 'From Date',
                'class' => 'from_date',
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'to_date')->textInput([
                'placeholder' => 'To Date',
                'class' => 'to_date',
            ])->label(FALSE)
            ?>
        </li>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()):?>
            <li>
                <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                    )->label(FALSE);
                ?>
            </li>
        <?php endif;?>
        <li>
            <?=
                $form->field($model, 'course_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?php
            $streamParams =[];
            if(\Yii::$app->user->hasMakerRole()) {
                $streamParams['excludeOnDemand'] = TRUE;
            }
            ?>
            <?=
                $form->field($model, 'stream_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        common\models\Stream::getStreamDropdown($streamParams), ['class' => 'chzn-select', 'prompt' => 'Select Stream']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'block_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Block::getBlockDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Block']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'module', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                common\models\StudentFee::getPaymentModules(), ['class' => 'chzn-select']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'type', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            [
                        common\models\Transaction::PAYMENT_TYPE_UBI => 'UBI',
                        common\models\Transaction::PAYMENT_TYPE_IDBI => 'IDBI',
                        common\models\Transaction::PAYMENT_TYPE_HDFC => 'HDFC'
                            ], ['class' => 'chzn-select']
                    )->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>

