
<?php

$this->title = ' Export';
$this->registerJs('AdminExamCenterController.calendar();');

$this->params['breadcrumb'][] = ['label' => 'Dashboard  / Student Manager'];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<?php
$this->title = 'Student Export';

$this->registerJs('AdminExamCenterController.calendar();');
?>
<div class="adm-c-mainContainer">
<div class="adm-c-alert__customized">  <?= $this->render('/layouts/partials/flash-message.php') ?> </div>

              
                <!-- Begin tabbing section -->
                <div class="adm-c-tabbing adm-c-tabbing-xs design5 withBorder">
                <ul class="adm-c-tabbing__nav js-navTabs nav-tabs nav u-flexed">
                        <?php if(Yii::$app->user->hasAdminRole() ||  Yii::$app->user->hasSubAdminRole()):?> 
                            <li><a class="adm-c-tabbing__nav__link  <?= (isset($tab) && $tab === 'admissionTab') ? 'active' : '' ?>"  href="<?= \yii\helpers\Url::toRoute(['student/admission-export']) ?>">ADMISSION</a></li>
                            <li><a class="adm-c-tabbing__nav__link  <?= (isset($tab) && $tab === 'secrecyTab') ? 'active' : '' ?>"   href="<?= \yii\helpers\Url::toRoute(['student/secrecy']) ?>">SECRECY</a></li>
                            <li><a class="adm-c-tabbing__nav__link  <?= (isset($tab) && $tab === 'tocTab') ? 'active' : '' ?>" href="<?= \yii\helpers\Url::toRoute(['student/toc']) ?>">TOC</a></li>
                            <li><a class="adm-c-tabbing__nav__link  <?= (isset($tab) && $tab === 'studentPhotoTab') ? 'active' : '' ?>"  href="<?= \yii\helpers\Url::toRoute(['student/photo-export']) ?>">STUDENT PHOTO</a></li>
                        <?php endif; ?>
                        <?php if (Yii::$app->user->hasMakerRole()): ?> 
                            <li class="adm-c-tabbing__nav__link <?= (isset($tab) && $tab === 'admissionTab') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['modules/maker/admission-export']) ?>">ADMISSION</a></li>
                            <li class="adm-c-tabbing__nav__link <?= (isset($tab) && $tab === 'tocTab') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['modules/maker/toc']) ?>">TOC</a></li>
                        <?php endif; ?>
                        <?php if (Yii::$app->user->hasVerifierRole()): ?> 
                            <li class="adm-c-tabbing__nav__link <?= (isset($tab) && $tab === 'admissionTab') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['modules/verifier/admission-export']) ?>">ADMISSION</a></li>
                            <li class="adm-c-tabbing__nav__link <?= (isset($tab) && $tab === 'tocTab') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['modules/verifier/toc']) ?>">TOC</a></li>
                        <?php endif; ?>
                    </ul>
                    <div class="adm-basicBlock white adm-u-pad20_25">
                        <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?> 
                            <?php if (isset($tab) && $tab == 'secrecyTab'): ?>
                                <div id="secrecyExport" class="tab-pane fade active show">
                                    <?= $this->render('partials/export/_secrecy-form.php') ?>
                                </div>
                            <?php endif; ?>
                            <?php if (isset($tab) && $tab == 'tocTab'): ?>
                                <div id="tocExport" class="tab-pane fade active show">
                                    <?= $this->render('partials/export/_toc-form.php') ?>
                                </div>
                            <?php endif; ?>
                            <?php if (isset($tab) && $tab == 'studentPhotoTab'): ?>
                                <div id="stdPhotoExport" class="tab-pane fade active show">
                                    <?= $this->render('partials/export/_student-photo-form.php') ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        <?php if (isset($tab) && $tab == 'admissionTab'): ?>
                            <div id="admExport" class="tab-pane fade active show">
                                <?= $this->render('partials/export/_admission-form.php') ?>
                            </div>
                        <?php endif; ?>
                        <?php if (Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasMakerRole()): ?> 
                            <?php if (isset($tab) && $tab == 'tocTab'): ?>
                                <div id="tocExport" class="tab-pane fade active show">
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