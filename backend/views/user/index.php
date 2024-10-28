<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;

$this->title = 'User Manager / Summary';
$url =  Url::toRoute(['/user/create']);
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];
$this->registerJs('UserController.delinkGoogleAuthenticator();');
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
                <div class="adm-c-tableGrid__container adm-c-tableGrid__container--scrolling">
                <div class="table__structure table__structure-scrollable">
                  <?php
                     $gridView = GridView::begin([
                         'tableOptions' => [
                             'class' => 'table'
                         ],
                             'dataProvider' => $dataProvider,
                             'summary' => "<div class=''>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                            'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
                             'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                             'emptyTextOptions' => ['class' => 'empty text-center'],
                                 'pager' => [
                                     'options' => ['class' =>  'pagination  cmr-10'],
                                     'prevPageLabel' => 'Previous',
                                     'nextPageLabel' => 'Next',
                                     'linkOptions' => ['class' => 'page-link'],
                                     'linkContainerOptions' => ['class' => 'page-item']
                                 ],
                                        'columns' => [
                                            ['class' => 'yii\grid\SerialColumn'],
                                            [
                                                'attribute' => 'firstname',
                                                'label' => 'Name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                   return $model->firstname.' '.$model->lastname;
                                                },
                                            ],
                                            [
                                                'attribute' => 'username',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            [
                                                'attribute' => 'email',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return \components\Helper::emailMasking($model->email);
                                                }
                                            ],
                                            [
                                                'attribute' => 'mobile',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if(empty($model->mobile)){
                                                        return '-';
                                                    }
                                                    return $model->mobile;
                                                }
                                            ],
                                            [
                                                'attribute' => 'roles',
                                                'label' => 'Role',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if (!empty($model->authAssignments)) {
                                                        $roles = '';
                                                        foreach($model->authAssignments as $authAssignment) {
                                                            $roles .= $authAssignment->item_name . ', ';
                                                        }
                                                        $roles = rtrim($roles, ', ');
                                                        return $roles;
                                                    }
                                                    return '';    
                                                },
                                            ],
                                            [
                                                'attribute' => 'status',
                                                'label' => 'Status',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if ($model->status) {
                                                        return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['user/status', 'guid' => $model->guid])]);
                                                    }
                                                    else {
                                                        return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['user/status', 'guid' => $model->guid])]);
                                                    }
                                                },
                                            ],
                                            [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'visibleButtons'=>[
                                                    'changePassword' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasNepiaMakerRole()),
                                                    'autoLogin' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
                                                    'delinkGoogleAuthenticator' =>  function ($model) { 
                                                        return Yii::$app->user->hasSuperAdminRole() && !empty($model->google_secret_key);
                                                    }
                                                ],
//                                              
                                                'template' => '<div class="action-bars dropdown show">'
                                                .'<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><div class="action-bars__label"> <span class="icon fa fa-cog"></span> Action</div></a>'
                                                . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                                . '{update} {autoLogin} {delete} {changePassword} {delinkGoogleAuthenticator}'
                                                . '</ul>'
                                                . '</div>',
                                                'buttons' => [
                                                    'update' => function ($url, $model, $key) {
                                                        return '<li>'.Html::a( '<i class="fa fa-edit"></i> update', yii\helpers\Url::toRoute(['user/edit', 'guid' => $model->guid]), [
                                                                    'title' => Yii::t('yii', 'Update'),
                                                        
                                                                    'class' => 'dropdown-item'
//                                                                  
                                                        ]).'</li>';
                                                    },
                                                    'changePassword' => function ($url, $model, $key) {
                                                        return '<li>'.Html::a('<i class="fa fa-key"></i> Change Password', yii\helpers\Url::toRoute(['user/change-password', 'guid' => $model->guid]), [
                                                                    'title' => Yii::t('yii', 'Change Password'),
                                                                   'class' => 'dropdown-item'
                                                        ]).'</li>';
                                                    },
                                                    'autoLogin' => function ($url, $model, $key) {
                                                        return '<li>'.Html::a('<i class="fa fa-key"></i> Auto Login', yii\helpers\Url::toRoute(['user/auto-login', 'guid' => $model->guid]), [
                                                                    'title' => Yii::t('yii', 'Auto Login'),
                                                                   'class' => 'dropdown-item'
                                                        ]).'</li>';
                                                    },
                                                    'delete' => function ($url, $model, $key) {
                                                        return '<li class="red"><a  class="dropdown-item deleteConfirmation" href="' . yii\helpers\Url::toRoute(['delete', 'guid' => $model->guid]) . '"><i class="icon fa fa-trash"></i> Delete</a></li>';
                                                    },
                                                    'delinkGoogleAuthenticator' => function ($url, $model, $key) {
                                                        return '<li>'.Html::a('<i class="fa fa-unlink"></i> Delink Google Authenticator', yii\helpers\Url::toRoute(['user/dlink-google-authenticator', 'guid' => $model->guid]), [
                                                            'title' => Yii::t('yii', 'Delink Google Authenticator'),
                                                            'class' => 'dropdown-item delinkGoogleAuthKeyConfirmation'
                                                        ]).'</li>';
                                                    }
                                                ],
                                                'headerOptions' => [
                                                    'width' => '15%',
                                                    'class' => 'action__column'
                                                ],
                                                'contentOptions' => [
                                                    'class' => 'action__column'
                                                ]
                                            ],
                                        ],
                            ]);

                            $gridView->end();
                            ?>
                        </div>
                    </section>
                </div> 
            </div>
        </div>
                       
</div>