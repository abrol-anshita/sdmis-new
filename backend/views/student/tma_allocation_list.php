<?php
$this->title = 'TMA Listing';
?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
            <div class="adm-c-tableGrid__wrapper">  
                <div class="adm-c-tableGrid__wrapper__head">
                    <?=
                    $this->render('/common/student/tma_allocation_list.php', [
                        'searchModel' => $searchModel,
                        'dataProvider' => $dataProvider,
                        
                    ]);
                    ?>
                </div>
            </div>
    </section>
</div>
