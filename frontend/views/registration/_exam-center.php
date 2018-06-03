<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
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
        <?= $this->render('partials/_tabs.php') ?>
        <div class="is__calendar">
            <div class="row">
                <div class="col-12">
                    <div class="is__calendar-view">
                        <div class="is__calendar-view--head">January, 2018</div>
                        <div class="is__calendar-view__list">
                            <div class="is__calendar-view__list--days">
                                <ul>
                                    <li>Mon</li>
                                    <li>Tue</li>
                                    <li>Wed</li>
                                    <li>Thur</li>
                                    <li>Fri</li>
                                    <li>Sat</li>
                                    <li>Sun</li>
                                </ul>
                            </div>
                            <div class="is__calendar-view__list--days-count">
                                <ul>
                                    <li class="blank"></li>
                                    <li class="blank"></li>
                                    <li class="blank"></li>
                                    <li class="blank"></li>
                                    <li><a href="javascript:;">1</a></li>
                                    <li><a href="javascript:;">2</a></li>
                                    <li><a href="javascript:;">3</a></li>
                                    <li><a href="javascript:;">4</a></li>
                                    <li><a href="javascript:;">5</a></li>
                                    <li><a href="javascript:;">6</a></li>
                                    <li><a href="javascript:;">7</a></li>
                                    <li><a href="javascript:;">8</a></li>
                                    <li><a href="javascript:;">9</a></li>
                                    <li><a href="javascript:;">10</a></li>
                                    <li><a href="javascript:;">11</a></li>
                                    <li><a href="javascript:;">12</a></li>
                                    <li><a href="javascript:;">13</a></li>
                                    <li><a href="javascript:;">14</a></li>
                                    <li><a href="javascript:;">15</a></li>
                                    <li><a href="javascript:;">16</a></li>
                                    <li><a href="javascript:;">17</a></li>
                                    <li><a href="javascript:;">18</a></li>
                                    <li><a href="javascript:;">19</a></li>
                                    <li><a href="javascript:;">20</a></li>
                                    <li><a href="javascript:;">21</a></li>
                                    <li><a href="javascript:;">22</a></li>
                                    <li><a href="javascript:;">23</a></li>
                                    <li><a href="javascript:;">24</a></li>
                                    <li><a href="javascript:;">25</a></li>
                                    <li><a href="javascript:;">26</a></li>
                                    <li><a href="javascript:;">27</a></li>
                                    <li><a href="javascript:;">28</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
