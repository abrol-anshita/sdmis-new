<?php
$this->title = ' Photo  Subject Export';
$this->registerJs('AdminExamCenterController.calendar();');

$this->params['breadcrumb'][] = ['label' => 'Dashboard  / Student Manager'];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>

<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
      <?= $this->render('/layouts/partials/flash-message.php') ?>
        </div>
                <!-- Begin tabbing section -->
                <div class="adm-c-tabbing adm-c-tabbing-xs design5 withBorder">
                    <ul class="adm-c-tabbing__nav js-navTabs nav-tabs nav u-flexed">
                        <li class="active"><a  href="#transactionTab" class="adm-c-tabbing__nav__link  active">Search Transaction</a></li>
                    </ul>
                    <div class="adm-basicBlock white adm-u-pad20_25">
                        <div id="transactionTab" class="tab-pan">
                            <?= $this->render('_form.php', ['model'=> $model]) ?>
                        </div>
                    </div>
                </div>
                <!-- End tabbing section -->
            </div>
        </div>
    </div>
