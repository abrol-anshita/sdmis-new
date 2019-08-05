<?php
use yii\helpers\Url;
use common\models\CenterRegistration;

$registrationUrl = '/registration/accreditation-form';
?>
<nav class="navigation__wrapper">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12 p-0">
                <div class="navigation__wrapper-main">
                    <div class="navigation__wrapper-menu">
                        <div class="navigation__wrapper-menu-icon">Menu <i class="fa fa-bars"></i></div>
                        <ul class="menu-section">
                            <li class="dropdown">
                                <a href="javascript:;">Academic Courses(AI) </a>
                                <ul class="sub-menu">
                                    <li class="">
                                        <a href="javascript:;"data-toggle="modal" data-target="#ACModal">
                                            Norms and Procedures 
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="javascript:;" data-toggle="modal" data-target="#PFAModal">
                                            Processing Fee
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="javascript:;">
                                            Apply Online
                                        </a>
                                        <ul class="sub-sub-menu">
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_ACADEMIC, 'type' => CenterRegistration::TYPE_IS_GENERAL]) ?>">
                                                    General School
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_ACADEMIC, 'type' => CenterRegistration::TYPE_IS_SAIED]) ?>">
                                                    SAIED
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_ACADEMIC, 'type' => CenterRegistration::TYPE_IS_JAIL]) ?>">
                                                    Jail
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_ACADEMIC, 'type' => CenterRegistration::TYPE_IS_NEPIA]) ?>">
                                                    NEPIA / Army Schools
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_ACADEMIC, 'type' => CenterRegistration::TYPE_IS_MINORITY]) ?>">
                                                    Bhartiya Gyan Parampra (IKT) 
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_ACADEMIC, 'type' => CenterRegistration::TYPE_IS_SPQEM]) ?>">
                                                    SPQEM / Madarsa 
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="">
                                        <a href="javascript:;">
                                            Renewal Process 
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="dropdown">
                                <a href="javascript:;">Voactional Courses(AVI)</a>
                                <ul class="sub-menu">
                                    <li class="">
                                        <a href="javascript:;" data-toggle="modal" data-target="#VCNModal">
                                            Norms and Procedures 
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="javascript:;" data-toggle="modal" data-target="#PFAModal">
                                            Processing Fee
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="javascript:;">
                                            Apply Online
                                        </a>
                                        <ul class="sub-sub-menu">
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_VOCATIONAL, 'type' => CenterRegistration::TYPE_IS_GENERAL]) ?>">
                                                    General School
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_VOCATIONAL, 'type' => CenterRegistration::TYPE_IS_SAIED]) ?>">
                                                    SAIED
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_VOCATIONAL, 'type' => CenterRegistration::TYPE_IS_JAIL]) ?>">
                                                    Jail
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_VOCATIONAL, 'type' => CenterRegistration::TYPE_IS_NEPIA]) ?>">
                                                    NEPIA / Army Schools
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_VOCATIONAL, 'type' => CenterRegistration::TYPE_IS_MINORITY]) ?>">
                                                    Bhartiya Gyan Parampra (IKT) 
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_VOCATIONAL, 'type' => CenterRegistration::TYPE_IS_SPQEM]) ?>">
                                                    SPQEM / Madarsa 
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="">
                                        <a href="javascript:;">
                                            Renewal Process
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="dropdown">
                                <a href="javascript:;">Open Basic Education (AA)</a>
                                <ul class="sub-menu">
                                    <li class="">
                                        <a href="javascript:;" data-toggle="modal" data-target="#OBEModal">
                                            Norms and Procedures 
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="javascript:;" data-toggle="modal" data-target="#PFAModal">
                                            Processing Fee
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="javascript:;">
                                            Apply Online
                                        </a>
                                        <ul class="sub-sub-menu">
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_OBE, 'type' => CenterRegistration::TYPE_IS_GENERAL]) ?>">
                                                    General School
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_OBE, 'type' => CenterRegistration::TYPE_IS_SAIED]) ?>">
                                                    SAIED
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_OBE, 'type' => CenterRegistration::TYPE_IS_JAIL]) ?>">
                                                    Jail
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_OBE, 'type' => CenterRegistration::TYPE_IS_MINORITY]) ?>">
                                                    Bhartiya Gyan Parampra (IKT) 
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?= Url::toRoute([$registrationUrl, 'category' => CenterRegistration::CATEGORY_OBE, 'type' => CenterRegistration::TYPE_IS_SPQEM]) ?>">
                                                    SPQEM / Madarsa 
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="">
                                        <a href="javascript:;">
                                            Renewal Process 
                                        </a>
                                    </li>
                                </ul>
                            </li> 
                            
                            
                              <li class="dropdown">
                                        <a href="javascript:;">
                                            Notifications
                                        </a>
                                        
                                        <ul class="sub-menu">
                                    <li class="">
                                        <a href="javascript:;" data-toggle="modal" data-target="#AVBModal">
                                            AI, AVI, AA Notifications
                                        </a>
                                    <li> 
                                </ul>
                                        
                                    </li>
                            
                            <li class="dropdown">
                             <a href="javascript:;">
                                   Miscellaneous
                                </a>
                                 <ul class="sub-menu">
                                  
                                    
                                    <li class="dropdown">
                                <a href="javascript:;">Contact Us</a>
                                <ul class="sub-sub-menu"> 
                                    <li class="">
                                        <a href="https://sdmis.nios.ac.in/home/headquarter" target="_blank"> 
                                            Headquarter
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="https://sdmis.nios.ac.in/home/regional-center" target="_blank">Regional Centres</a> 
                                    </li>
                                    <li class="">
                                        <a href="https://sdmis.nios.ac.in/home/query-related" target="_blank"> 
                                            For Books / Study Material
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="Javascript:;"> 
                                            Learner Support Centre
                                        </a> 
                                    </li>
                                </ul>
                            </li>
                            
                            <li class="dropdown">
                                        <a href="javascript:;">Academic Prospectus</a>
                                        <ul class="sub-sub-menu"> 
                                            <li class="">
                                                <a href="https://d39vpsp5tn2021.cloudfront.net/static/dist/images/pdf/academic_prospectus/AcademicProspectus-2019_2020.pdf" target="_blank"> 
                                                    2019-20
                                                </a> 
                                            </li>
                                            <li class="">
                                                <a href="https://d39vpsp5tn2021.cloudfront.net/static/dist/images/pdf/academic_prospectus/AcademicProspectus-2018_2019.pdf" target="_blank"> 
                                                    2018-19
                                                </a> 
                                            </li>
                                            <li class="">
                                                <a href="https://d39vpsp5tn2021.cloudfront.net/static/dist/images/pdf/academic_prospectus/AcademicProspectus-2017_2018.pdf" target="_blank"> 
                                                    2017-18
                                                </a> 
                                            </li>
                                            <li class="">
                                                <a href="https://d39vpsp5tn2021.cloudfront.net/static/dist/images/pdf/academic_prospectus/AcademicProspectus-2016_2017.pdf" target="_blank"> 
                                                    2016-17
                                                </a> 
                                            </li>
                                            <li class="">
                                                <a href="https://d39vpsp5tn2021.cloudfront.net/static/dist/images/pdf/academic_prospectus/AcademicProspectus-2015_2016.pdf" target="_blank"> 
                                                    2015-16
                                                </a> 
                                            </li>
                                        </ul>
                                    </li>
                                    
                                    <li class="">
                                        <a href="https://sdmis.nios.ac.in/home/fee-related-queries" target="_blank"> 
                                            Fee Related Queries
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="Javascript:;"> 
                                            Student Support Services
                                        </a> 
                                    </li> 
                                    <li class="">
                                        <a href="https://sdmis.nios.ac.in/home/technical-support" target="_blank"> 
                                            Technical Support
                                        </a> 
                                    </li>
                                    <li class="">
                                        <a href="https://sdmis.nios.ac.in/home/faqs" target="_blank"> 
                                            FAQ's
                                        </a> 
                                    </li>
                                     
                                </ul>
                            </li>
                            
                            
                            
                         
                             
                            
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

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