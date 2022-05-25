<?php
$this->title = 'TMA Listing';
?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <?=
                    $this->render('/common/student/tma_list.php', [
                        'searchModel' => $searchModel,
                        'dataProvider' => $dataProvider,
                        'entryOpen' => '1',
                        'type' =>''
                    ]);
                    ?>
                </div>
            </div>
        </div>
    </section>
</div>
