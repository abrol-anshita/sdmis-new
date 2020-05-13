<?php
$this->title = 'Student Export';

$this->registerJs('AdminExamCenterController.calendar();');
?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <!-- Begin tabbing section -->
                <div class="tabbable__custom">
                    <ul class="nav nav-tabs">
                        <?php if(Yii::$app->user->hasAdminRole() ||  Yii::$app->user->hasSubAdminRole()):?> 
                            <li class="<?= (isset($tab) && $tab === 'admissionTab') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['student/admission-export']) ?>">ADMISSION</a></li>
                            <li class="<?= (isset($tab) && $tab === 'secrecyTab') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['student/secrecy']) ?>">SECRECY</a></li>
                            <li class="<?= (isset($tab) && $tab === 'tocTab') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['toc-manager/export-raw']) ?>">TOC</a></li>
                            <li class="<?= (isset($tab) && $tab === 'studentPhotoTab') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['student/photo-export']) ?>">STUDENT PHOTO</a></li>
                        <?php endif; ?>
                        <?php if (Yii::$app->user->hasMakerRole()): ?> 
                            <li class="<?= (isset($tab) && $tab === 'admissionTab') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['modules/maker/admission-export']) ?>">ADMISSION</a></li>
                            <li class="<?= (isset($tab) && $tab === 'tocTab') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['toc-manager/export-raw']) ?>">TOC</a></li>
                        <?php endif; ?>
                        <?php if (Yii::$app->user->hasVerifierRole()): ?> 
                            <li class="<?= (isset($tab) && $tab === 'admissionTab') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['modules/verifier/admission-export']) ?>">ADMISSION</a></li>
                            <li class="<?= (isset($tab) && $tab === 'tocTab') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['toc-manager/export-raw']) ?>">TOC</a></li>
                        <?php endif; ?>
                    </ul>
                    <div class="tab-content">
                        <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?> 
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
                            <?php if (isset($tab) && $tab == 'studentPhotoTab'): ?>
                                <div id="stdPhotoExport" class="tab-pane fade active in">
                                    <?= $this->render('partials/export/_student-photo-form.php') ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        <?php if (isset($tab) && $tab == 'admissionTab'): ?>
                            <div id="admExport" class="tab-pane fade active in">
                                <?= $this->render('partials/export/_admission-form.php') ?>
                            </div>
                        <?php endif; ?>
                        <?php if (Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasMakerRole()): ?> 
                            <?php if (isset($tab) && $tab == 'tocTab'): ?>
                                <div id="tocExport" class="tab-pane fade active in">
                                    <?= $this->render('partials/export/_toc-form.php') ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- End tabbing section -->
            </div>
        </div>
    </div>
</div>