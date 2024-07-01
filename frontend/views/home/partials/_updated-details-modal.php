<?php
use yii\helpers\Url;
use frontend\models\RegistrationForm;
use \common\models\Board;

$grtYear = RegistrationForm::getYear();
$getMonth = RegistrationForm::getExamMonth();
$getBoard = Board::getBoardDropdown(Board::NIOS_BOARD_CODE);
$getPrevQual = \common\models\ListType::getListTypeDropdown(\common\models\ListType::PREVIOUS_QUAL, ['courseCode' => $nextCourse]);
?>
<div id="updatedDetailsModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel" style="z-index: 1060;">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="width: 800px;">
            <div class="modal-header" style="padding: 27px;"> 
               <h1> Update Your Details </h1>
            </div>
            <form action="<?= \yii\helpers\Url::toRoute(['/home/migrate-student']) ?>" method="get" id="">
                <div class="modal-body">
                    <div class="col-md-12">
                        <div class=" mt-4">
                            <div class="page__head-detail">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group required">
                                            <label class="is__form__label is__form__label__required">
                                                <span class="is__form__label--title">X Passing Year</span></label>
                                            <div>
                                            <select class="chzn-search chznSearchSingle" name="xPassingYear" aria-required="true">
                                                <option value="">Select X Passing Year</option>
                                                <?php foreach ($grtYear as $year): ?>
                                                    <option value="<?= $year ?>"><?=$year ?></option>
                                                <?php endforeach; ?>
                                                
                                            </select>
                                            </div>

                                            <p class="help-block help-block-error"></p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group required">
                                            <label class="is__form__label is__form__label__required">
                                                <span class="is__form__label--title">X Passing Month</span></label>
                                            <div>
                                            <select class="chzn-search chznSearchSingle" name="xPassingMonth" aria-required="true">
                                                <option value="">Select X Passing Month</option>
                                                <?php foreach ($getMonth as $code => $month): ?>
                                                    <option value="<?= $code ?>"><?=$month ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            </div>

                                            <p class="help-block help-block-error"></p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group required">
                                            <label class="is__form__label is__form__label__required">
                                                <span class="is__form__label--title">Previous Qualification</span></label>
                                            <div>
                                            <select class="chzn-search chznSearchSingle" name="prevQual" aria-required="true">
                                                <option value="">Select Previous Qualification</option>
                                                <?php foreach ($getPrevQual as $code => $qual): ?>
                                                    <option value="<?= $code ?>"><?=$qual ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            </div>

                                            <p class="help-block help-block-error"></p>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-6">
                                        <div class="form-group required">
                                            <label class="is__form__label is__form__label__required">
                                                <span class="is__form__label--title">X Board</span></label>
                                            <div>
                                            <select class="chzn-search chznSearchSingle" name="xBoard" aria-required="true">
                                                </?php foreach ($getBoard as $code => $board): ?>
                                                    <option value="</?= $code ?>"></?=$board ?></option>
                                                </?php endforeach; ?>
                                            </select>
                                            </div>
                                            <p class="help-block help-block-error"></p>
                                        </div>
                                    </div> -->
                                    <!-- <div class="col-md-6">
                                        <div class="form-group required">
                                            <label class="is__form__label is__form__label__required">
                                                <span class="is__form__label--title">X Roll Number</span></label>
                                            <div>
                                            <input type="text" class="form-control is__form__field" name="xRollNumber">
                                            </div>
                                            <p class="help-block help-block-error"></p>
                                        </div>
                                    </div> -->
                                </div>
                            </div> 
                        </div> 
                    </div>
                
                </div>
                <div class="modal-footer">
                    <?php Yii::$app->session->set('exam_fee_notification', true); ?>
                    <button type="button" class="btn btn-dark  adm-u-pad15_22 mb-1" data-dismiss="modal">Cancel</button>
                    <?= \yii\helpers\Html::submitButton('Proceed', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>
                    
                </div>
            </form>
        </div>
    </div>
</div>
