<?php
use common\models\Stream;
use common\models\Block;
use common\models\AcademicYear;

$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudyCenterSeatForm',
            'action' => \yii\helpers\Url::toRoute(['study-center-seat/index']),
            'method' => 'GET',
            'options' => [
                'autocomplete' => 'off'
            ]
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['StudyCenterSearch']) && !empty($searchParams['StudyCenterSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>

            <?=
                    $form->field($model, 'stream_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(Stream::getStreamDropdown(), ['class' => 'chzn-select country', 'prompt' => 'Select Stream']
                    )->label(false)
            ?>

        </li>
        <li>
            <?=
                    $form->field($model, 'block_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(Block::getBlockDropdown(), ['class' => 'chzn-select state', 'prompt' => 'Select Block']
                    )->label(false)
            ?>

        </li>
        <li>
            <?=
                    $form->field($model, 'academic_year_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(AcademicYear::getAcademicYearDropdown(), ['class' => 'chzn-select state', 'prompt' => 'Select Academic Year']
                    )->label(false)
            ?>

        </li>
        <li>

            <?=
                    $form->field($model, 'seats_available', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->textInput(['placeholder' => 'Seats Available', 'maxlength' => true,]
                    )->label(false)
            ?>

        </li>
        <li>
            <?=
                    $form->field($model, 'seats_consumed', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->textInput(['placeholder' => 'Seats Consumed', 'maxlength' => true,]
                    )->label(false)
            ?>

        </li>
        <li>
            <?=
                $form->field($model, 'preference1', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->textInput(['placeholder' => 'Preference 1', 'maxlength' => true,]
                )->label(false)
            ?>

        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>