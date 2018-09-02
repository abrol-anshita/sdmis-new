<?php
$this->title = 'Student Export';

$this->registerJs('ExamCenterController.calendar();');
?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <!-- Begin tabbing section -->
                <div class="tabbable__custom">
                    <ul class="nav nav-tabs">
                        <li class="<?= (isset($tab) && $tab === 'secrecyTab') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['student/secrecy']) ?>">SECRECY</a></li>
                        <li class="<?= (isset($tab) && $tab === 'tocTab') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['student/toc']) ?>">TOC</a></li>
                        <li class="<?= (isset($tab) && $tab === 'admissionTab') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['student/admission-export']) ?>">ADMISSION</a></li>
                    </ul>
                    <div class="tab-content">
                        <?php if (isset($tab) && $tab == 'secrecyTab'): ?>
                            <div id="secrecyExport" class="tab-pane fade active in">
                                <?= $this->render('partials/export/_secrecy-form.php') ?>
                            </div>
                        <?php endif; ?>
                        <?php if (isset($tab) && $tab == 'tocTab'): ?>
                            <div id="tocExport" class="tab-pane fade active in">
                                <?= $this->render('partials/export/_toc-form.php') ?>
                            </div>
                        <?php endif; ?>
                        <?php if (isset($tab) && $tab == 'admissionTab'): ?>
                            <div id="admExport" class="tab-pane fade active in">
                                <?= $this->render('partials/export/_admission-form.php') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- End tabbing section -->
            </div>
        </div>
    </div>
</div>