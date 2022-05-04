<?php
$this->title = 'Unallocated and Evaluation Pending TMA List';
?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <?=
                    $this->render('/common/student/allocated_and_unevaluated_tma.php', [
                        'searchModel' => $searchModel,
                        'dataProvider' => $dataProvider,
                        'regionalCenterCode' => $regionalCenterCode
                        
                    ]);
                    ?>
                </div>
            </div>
        </div>
    </section>
</div>
