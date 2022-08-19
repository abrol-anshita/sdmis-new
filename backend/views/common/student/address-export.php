
<?php
$this->title = ' Address Export';
$this->registerJs('AdminExamCenterController.calendar();');

$this->params['breadcrumb'][] = ['label' => 'Dashboard  / Student Manager'];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>                
                <div class="tabbable__custom">
                    <ul class="nav nav-tabs">                        
                            <li class="<?= (isset($tab) && $tab === 'form') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['address-export/index']) ?>">Form</a></li>
                            <li class="<?= (isset($tab) && $tab === 'uploadCSV') ? 'active' : '' ?>"><a  href="<?= \yii\helpers\Url::toRoute(['address-export/upload-csv']) ?>">Upload CSV</a></li>                            
                    </ul>
                    <div class="tab-content">
                        <?php if (isset($tab) && $tab == 'form'): ?>
                            <div id="form" class="tab-pane fade active in">
                                <?= $this->render('partials/export/address-form.php',[
                                    'model' => $model
                                ]) ?>
                            </div>
                        <?php endif; ?>
                        <?php if (isset($tab) && $tab == 'uploadCSV'): ?>
                            <div id="uploadCSV" class="tab-pane fade active in">
                                <?= $this->render('partials/export/address-upload-csv.php',[
                                    'model' => $model
                                ]) ?>
                            </div>
                        <?php endif; ?>                        
                    </div>
                </div>   
            </div>
        </div>
    </div>
</div>