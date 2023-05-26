<?php
   use yii\helpers\Html;
   use yii\grid\GridView;
   use \yii\helpers\Url;
   use common\models\OtpLogs;
   use common\models\Permission;
   
   $this->title = 'Otp Log Manager';
   $noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
   $listTypeArr = \common\models\ListType::getTypeList();
   $this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
   $this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
   $this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
   
   ?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
    <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>

        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
                    <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
                </div>
                <div class="adm-c-tableGrid__container">
                    <div class="adm-c-tableGrid__box table-responsive">
                        <?php
                        $gridView = GridView::begin([
                            'tableOptions' => [
                                'class' => 'table'
                            ],
                            'dataProvider' => $dataProvider,
                            'summary' => "<div class=''>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                            'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
                            'emptyTextOptions' => ['class' => 'empty text-center'],
                            'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                            'pager' => [
                                'options' => ['class' =>  'pagination  cmr-10'],
                                'prevPageLabel' => 'Previous',
                                'nextPageLabel' => 'Next',
                                'linkOptions' => ['class' => 'page-link'],
                                'linkContainerOptions' => ['class' => 'page-item']
                            ],
                                                'columns' => [
                                    //'code',
                                    [
                                        'attribute' => 'otp_type',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                        return ($model->otp_type == OtpLogs::EMAIL_OTP) ?  'Email' : 'Mobile';
                                        },
                                    ],
                                    [
                                        'attribute' => 'otp',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'sent_to',
                                        'label' => 'Sent To',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            $value = $model->sent_to;
                                            if(strstr($value,'@')){
                                                $value=$model->sent_to;
                                                 return \components\Helper::emailMasking($value);
                                            }else{
                                                $value=$model->sent_to;
                                                return $value;
                                            }
                                       
                                    },
                                    ],
                                    [
                                        'attribute' => 'created_on',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return \components\Helper::convertNetworkTimeZone($model->created_on, 'd F Y', Yii::$app->timeZone, 'UTC');
                                        }
                                    ],
                                    
                                
                                ],
                            ]);
                        
                            $gridView->end();
                            ?> 
                    </div>
                </div>
            </div>
        </div>
</div>