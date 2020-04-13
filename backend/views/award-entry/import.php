<?php
$this->title = 'Upload Award Entries';

$this->registerJs('AwardEntryController.uploadEntries();');
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <div class="container">
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <div class="tabbable__custom">
                            <ul class="nav nav-tabs">
                                <li class="active"><a href="javascript:void(0);">UPLOAD AWARD ENTRIES</a></li>
                            </ul>
                            <div class="tab-content">
                                <div id="awardEntries" class="tab-pane fade in active">
                                    <form action="javascript:void(0);" id="uploadAwardEntries"  class="dropzone">
                                        <input type="hidden" name="_csrf" value="<?= \Yii::$app->request->getCsrfToken() ?>" />
                                    </form>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>