<header class="header">
    <!-- Begin Bottom header section -->
    <div class="mainHead hidden-print">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <div class="mainHead__wrapper">
                        <div class="mainHead__wrapper-logo">
                            <figure>
                                <img src="<?= Yii::$app->params['staticHttpPath']?>/dist/images/logo-2024.png" alt="National Institute of Open Learning" class="img-responsive">
                            </figure>
                        </div>
                        <div class="mainHead__wrapper-navigation hidden-print"> 
                            <div class="row">
                                <div class="col-md-12 col-xs-12">
                                    <ul class="navigation__menu">
                                        <li class="information">
                                            For any technical query contact on  <br>
                                            <span class="fa fa-envelope"></span><a class="email_link" href="mailto:lsc@nios.ac.in"><?= \components\Helper::emailMasking('lsc@nios.ac.in'); ?></a><br/>
                                            <span class="fa fa-phone"></span><a class="email_link" >Toll Free:1800-180-9393</a>
                                        </li>
                                    </ul>
                                </div>
                            </div> 
                        </div>
                        <div class="mainHead__wrapper-toggle">
                            <a href="javascript:;" class="open-menu">
                                <i class="fa fa-bars"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Bottom header section -->
</header>
