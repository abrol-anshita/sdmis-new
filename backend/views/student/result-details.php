<?php
$this->title = 'View Student Result Details';

?>
<div class="adm-c-mainContainer">
<div class="adm-c-alert__customized">
    <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
                <div class="adm-basicBlock white adm-u-pad20_25">
                    <?=
                    $this->render('/common/student/result-details.php', [
                        'model' => $model
                    ]);
                    ?>
                    
                </div>
            </div>
        </div>
     </div>
</div>
