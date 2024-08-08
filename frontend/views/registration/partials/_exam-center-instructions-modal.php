<?php

use yii\helpers\Url;
?>
<div id="examCenterInstructions" class="modal modal__wrapper fade" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel" style="z-index: 1060;">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/exam-center-instructions.jpg" target="_blank" rel="noopener noreferrer">
                    <img class="imagepreview" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/exam-center-instructions.jpg" title="" style="display: block; max-width: 100%; max-height: 100%">
                </a>
            </div>
            <div class="modal-footer center">
                <button type="button" class="button grey small" data-dismiss="modal">Okay</button>
            </div>
        </div>
    </div>
</div>