<?php
$this->title = 'Accreditation System';

use yii\helpers\Url;
use common\models\CenterRegistration;
?>
<div class="page-bodySection">
    <div class="student-dashboard">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="student-dashboard__content">
                        <div class="inner__wrapper">
                            <div class="row">
                                <div class="col-12">
                                    <div class="inner__wrapper__head">Accreditation System</div>
                                    <div class="inner__wrapper__main">
                                        <h4 class="margin-bottom-20">Notifications</h4>
                                        <div class="is__button--left">
                                            <a href="javascript:;" data-toggle="modal" data-target="#AVBModal" class="button orange">Academic, Vocational & Open Basic Programmes</a>

                                            <!-- Modal -->
                                            <div id="AVBModal" class="modal fade big-modal" role="dialog">
                                                <div class="modal-dialog">

                                                    <!-- Modal content-->
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Academic, Vocational & Open Basic Programmes Notifications</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="notification__wrapper pdf--icon">
                                                                <ul>
                                                                    <li><a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/accreditation-system/notification_16_2019.pdf" target="_blank">Notification No 16/2019 dt. 22.02.2019 regarding accredition for Academic course to State and Central Board</a></li>
                                                                    <li><a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/accreditation-system/notification235_accrfees.pdf" target="_blank">Notification No 235 dated 01.10.2015 regarding the rates of Accreditation Fee and introduction of reserve fund for Study Centre (AI/AVI/AA) (3.9 MB)</a></li>
                                                                    <li><a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/accreditation-system/F.23-5-42015NIOSSSSAccr_21052015.PDF" target="_blank">Notification in respect of grant of Accreditation for Academic Study Centre (404 KB)</a></li>
                                                                    <li><a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/accreditation-system/notificationforparamedical.PDF" target="_blank">Notification in respect of grant of Accreditation for Paramedical and similar courses (424 KB)</a></li>

                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <a href="javascript:;" data-toggle="modal" data-target="#PFAModal" class="button blue">Processing Fees for Accreditation</a>
                                            <!-- Modal -->
                                            <div id="PFAModal" class="modal fade big-modal" role="dialog">
                                                <div class="modal-dialog">

                                                    <!-- Modal content-->
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Processing Fees for Accreditation</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="notification__wrapper pdf--icon">
                                                                <ul>
                                                                    <li><a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/accreditation-system/pfa-notification235_accrfees.pdf" target="_blank">Notification No 235 dated 01.10.2015 regarding the rates of Accreditation Fee and introduction of reserve fund for Study Centre (AI/AVI/AA) (3.9 MB)</a></li>

                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="is__accordion v2">
                                        <div id="accordion">
                                            <div class="card">
                                                <div class="card-header">
                                                    <a class="card-link" data-toggle="collapse" href="#collapseOne">
                                                        For Academic Courses (AI)
                                                    </a>
                                                </div>
                                                <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                                    <div class="card-body">
                                                        <div class="inner__wrapper__main">
                                                            <div class="is__button--left">
                                                                <a href="javascript:;" data-toggle="modal" data-target="#ACModal" class="button orange">Academic Courses Notification</a>

                                                                <!-- Modal -->
                                                                <div id="ACModal" class="modal fade big-modal" role="dialog">
                                                                    <div class="modal-dialog">

                                                                        <!-- Modal content-->
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h4 class="modal-title">Academic Courses Notification</h4>
                                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <div class="notification__wrapper pdf--icon">
                                                                                    <ul>
                                                                                        <li><a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/accreditation-system/normsai2015.pdf" target="_blank">Norms and Procedure for Grant of Accreditation (1.68 MB)</a></li>
                                                                                        <li><a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/accreditation-system/AI-norms-IKT2019.pdf" target="_blank">Norms and Procedure for Grant of Accreditation for becoming AI for 'BHARATIYA GYAN PARAMPARA /INDIAN KNOWLEDGE TRADITION' COURSES</a></li>
                                                                                        <li><a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/accreditation-system/AInormsarmy.pdf" target="_blank">Norms and Procedure for Grant of Accreditation for becoming AI for 'Army Publlic Schools' (1.13 MB)</a></li>

                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="tile__view">
                                                                <h4>Apply Online for Accreditation</h4>
                                                                <ul>
                                                                    <li class="clr-1">
                                                                        <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_ACADEMIC, 'type' => CenterRegistration::TYPE_IS_GENERAL]) ?>">
                                                                            General School
                                                                        </a>
                                                                    </li>
                                                                    <li class="clr-2">
                                                                        <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_ACADEMIC, 'type' => CenterRegistration::TYPE_IS_SAIED]) ?>">
                                                                            SAIED Institution
                                                                        </a>
                                                                    </li>
                                                                    <li class="clr-3">
                                                                        <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_ACADEMIC, 'type' => CenterRegistration::TYPE_IS_JAIL]) ?>">
                                                                            Jail
                                                                        </a>
                                                                    </li>
                                                                    <li class="clr-4">
                                                                        <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_ACADEMIC, 'type' => CenterRegistration::TYPE_IS_NEPIA]) ?>">
                                                                            NEPIA
                                                                        </a>
                                                                    </li>
                                                                    <li class="clr-5">
                                                                        <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_ACADEMIC, 'type' => CenterRegistration::TYPE_IS_SPQEM]) ?>">
                                                                            ITI
                                                                        </a>
                                                                    </li>
                                                                    <li class="clr-6">
                                                                        <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_ACADEMIC, 'type' => CenterRegistration::TYPE_IS_MINORITY]) ?>">
                                                                            BHARATIYA GYAN PARAMPARA
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card">
                                                <div class="card-header">
                                                    <a class="collapsed card-link" data-toggle="collapse" href="#collapseTwo">
                                                        For Vocational Courses (AVI)
                                                    </a>
                                                </div>
                                                <div id="collapseTwo" class="collapse" data-parent="#accordion">
                                                    <div class="card-body">
                                                        <div class="inner__wrapper__main">
                                                            <div class="is__button--left">
                                                                <a href="javascript:;" data-toggle="modal" data-target="#VCNModal" class="button orange">Vocational Courses Notification</a>

                                                                <!-- Modal -->
                                                                <div id="VCNModal" class="modal fade big-modal" role="dialog">
                                                                    <div class="modal-dialog">

                                                                        <!-- Modal content-->
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h4 class="modal-title">Vocational Courses Notification</h4>
                                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <div class="notification__wrapper pdf--icon">
                                                                                    <ul>
                                                                                        <li><a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/accreditation-system/guideavi.pdf" target="_blank">Guidelines for Accreditation (134 KB)</a></li>
                                                                                        <li><a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/accreditation-system/normsavicourse.pdf" target="_blank">Norms for Accreditation of different Vocational Courses (1.98 MB)</a></li>

                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="tile__view">
                                                                <h4>Apply Online for Accreditation</h4>
                                                                <ul>
                                                                    <li class="clr-1">
                                                                        <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_VOCATIONAL, 'type' => CenterRegistration::TYPE_IS_GENERAL]) ?>">
                                                                            General Institution
                                                                        </a>
                                                                    </li>
                                                                    <li class="clr-2">
                                                                        <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_VOCATIONAL, 'type' => CenterRegistration::TYPE_IS_MINORITY]) ?>">
                                                                            Minority Institution
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card">
                                                <div class="card-header">
                                                    <a class="collapsed card-link" data-toggle="collapse" href="#collapseThree">
                                                        For Open Basic Education (AAs)
                                                    </a>
                                                </div>
                                                <div id="collapseThree" class="collapse" data-parent="#accordion">
                                                    <div class="card-body">
                                                        <div class="inner__wrapper__main">
                                                            <div class="is__button--left">
                                                                <a href="javascript:;" data-toggle="modal" data-target="#OBEModal" class="button orange">Open Basic Education (AAs) Notification</a>

                                                                <!-- Modal -->
                                                                <div id="OBEModal" class="modal fade big-modal" role="dialog">
                                                                    <div class="modal-dialog">

                                                                        <!-- Modal content-->
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h4 class="modal-title">Open Basic Education (AAs) Notification</h4>
                                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <div class="notification__wrapper pdf--icon">
                                                                                    <ul>
                                                                                        <li><a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/accreditation-system/obeguide.pdf" target="_blank">Guidelines for Accreditation (532 KB)</a></li>

                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="tile__view">
                                                                <h4>Apply Online for Accreditation</h4>
                                                                <ul>
                                                                    <li class="clr-1">
                                                                        <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_OBE, 'type' => CenterRegistration::TYPE_IS_GENERAL]) ?>">
                                                                            General Institution
                                                                        </a>
                                                                    </li>
                                                                    <li class="clr-2">
                                                                        <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_OBE, 'type' => CenterRegistration::TYPE_IS_MINORITY]) ?>">
                                                                            Minority Institution
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>