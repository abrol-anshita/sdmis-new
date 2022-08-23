<?php
   use yii\helpers\Html;
   use yii\grid\GridView;
   use yii\helpers\Url;
   
  
$this->title = ' Address-Export';


$this->params['breadcrumb'][] = ['label' => 'Dashboard / Student Manager', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
?>
   <?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
   <div class="adm-c-alert__customized">
      <?= $this->render('/layouts/partials/flash-message.php') ?>  
   </div>
   <div class="adm-c-tabbing adm-c-tabbing-xs design5 withBorder">
      <ul class="adm-c-tabbing__nav js-navTabs nav-tabs nav u-flexed">
      <li><a class="adm-c-tabbing__nav__link  <?= (isset($tab) && $tab === 'form')  ? 'active' : '' ?>"  href="<?= \yii\helpers\Url::toRoute(['address-export/index']) ?>">Form</a></li>
      <li><a class="adm-c-tabbing__nav__link  <?= (isset($tab) && $tab === 'uploadCSV')  ? 'active' : '' ?>"  href="<?= \yii\helpers\Url::toRoute(['address-export/upload-csv']) ?>">Upload CSV</a></li>
      
      </ul>
      <div class="adm-basicBlock white adm-u-pad20_25">
         <?php if (isset($tab) && $tab == 'form'): ?>
            <div id="form" class="tab-pane fade active show">
                <?= $this->render('partials/export/address-form.php',[
                'model' => $model
                ]) ?>
            </div>
         <?php endif; ?>
         <?php if (isset($tab) && $tab == 'uploadCSV'): ?>
         <div id="uploadCSV" class="tab-pane fade active show">
            <?= $this->render('partials/export/address-upload-csv.php',[
               'model' => $model
               ]) ?>
         </div>
         <?php endif; ?>                        
      </div>
   </div>
</div>