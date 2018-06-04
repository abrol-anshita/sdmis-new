<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
$filled_basic = Yii::$app->session->get('filled_basic');
$filled_state = Yii::$app->session->get('filled_state');
$filled_optional = Yii::$app->session->get('filled_optional');
$filled_subject = Yii::$app->session->get('filled_subject');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'BasicDetailForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    <div class="col-12">
        <?= $this->render('partials/_tabs.php', [
            'filled_state' => $filled_state,
            'filled_optional' => $filled_optional,
            'filled_basic' => $filled_basic,
            'filled_subject' => NULL
        ]) ?>
        <div class="is__list-section">
            <div class="is__section-head d2"><span class="fa fa-eye"></span>Review</div>
            <div class="is__review-container">
                <div class="is__review-section">
                    <div class="is__review-section--title">Optional Details</div>
                    <ul class="is__review-section__list">
                        <li>
                            <span class="is__review-section__list--field">Name of Candidate</span>
                            <span class="is__review-section__list--detail">Vivek Kumar Thakur</span>
                        </li>
                        <li>
                            <span class="is__review-section__list--field">Name of Candidate</span>
                            <span class="is__review-section__list--detail">Vivek Kumar Thakur</span>
                        </li>
                    </ul>
                    <ul class="is__review-section__list">
                        <li class="single">
                            <span class="is__review-section__list--field">Name of Candidate</span>
                            <span class="is__review-section__list--detail">Vivek Kumar Thakur</span>
                        </li>
                        <li class="third">
                            <span class="is__review-section__list--field">Name of Candidate</span>
                            <span class="is__review-section__list--detail">Vivek Kumar Thakur</span>
                        </li>
                        <li class="third">
                            <span class="is__review-section__list--field">Name of Candidate</span>
                            <span class="is__review-section__list--detail">Vivek Kumar Thakur</span>
                        </li>
                        <li class="third">
                            <span class="is__review-section__list--field">sdsdde</span>
                            <span class="is__review-section__list--detail">Vivek Kumar Thakur</span>
                        </li>
                    </ul>
                </div>
                </div>
            </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
