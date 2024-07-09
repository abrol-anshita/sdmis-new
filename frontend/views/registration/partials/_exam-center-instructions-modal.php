<?php

use yii\helpers\Url;
?>
<div id="examCenterInstructions" class="modal modal__wrapper fade" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel" style="z-index: 1060;">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="width: 1000px;">
            <div class="modal-body">
                <a href="javascript:;" class="js-view-english-file">
                    <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/exam-center-instructions.jpg" title="" style=" height:1300px;width: 1000px;">
                </a>
            </div>
            <div class="modal-footer center">
                <button type="button" class="button grey small" data-dismiss="modal">Okay</button>
            </div>
        </div>
    </div>
</div>