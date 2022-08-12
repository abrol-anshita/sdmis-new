<?php
$this->title = "Student Document Archive";

$this->registerJs('VerifierController.summary();');
?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
                <div class="adm-c-tableGrid__container">
                    
                    <?=
                    $this->render('/common/student/document-archive.php', [
                        'model' => $model
                    ]);
                    ?>
                </div>
            </div>
        </div>
    </section>
</div>
