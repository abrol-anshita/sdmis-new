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
                <div class="tabbable__custom">
                    <ul class="nav nav-tabs">
                        <li class="active"><a  href="#transactionTab">Search Transaction</a></li>
                    </ul>
                    <div class="tab-content">
                        <div id="transactionTab" class="tab-pane fade active in">
                            <?= $this->render('_form.php', ['model'=> $model]) ?>
                        </div>
                    </div>
                </div>
                <!-- End tabbing section -->
            </div>
        </div>
    </div>
