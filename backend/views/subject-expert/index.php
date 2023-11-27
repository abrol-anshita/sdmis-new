<?php
   use yii\helpers\Html;
   use yii\grid\GridView;
   use common\models\Course;
   use \yii\helpers\Url;
   
   $this->title = 'Summary';
   $url =  Url::toRoute(['/subject-expert/basic-details']);
   $noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
   
   $this->params['breadcrumb'][] = ['label' => 'Dashboard / Subject Expert', 'url' => Url::toRoute(['home/index'])];
   $this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
   $this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
   $this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];
   ?>
<?php
   Yii::$app->session->set('backUrl', Url::current([], TRUE));

   // echo '<pre>'; print_r($dataProvider);die;
   
   $this->registerJs("SubjectExpertController.createUpdate()");
   ?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">  
            <div class="adm-c-tableGrid__wrapper__head">
                
                <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
            </div>
                
            <div class="adm-c-tableGrid__container">
                <div class="adm-c-tableGrid__box table-responsive">
                <div class="table__structure table__structure-scrollable">
                    <div class="table__structure__head"></div>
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
                                            return $model->name;
                                         },
                                     ],
                                     
                                     [
                                         'attribute' => 'application_no',
                                         'label' => 'Application No',
                                         'filter' => false,
                                         'sortLinkOptions' => ['class' => 'sort'],
                                         'value' => function ($model) {
                                            return !empty($model->application_no) ? $model->application_no : '-';
                                         },
                                     ],
                                     [
                                         'attribute' => 'regional_code',
                                         'label' => 'Regional Center',
                                         'filter' => false,
                                         'sortLinkOptions' => ['class' => 'sort'],
                                         'value' => function ($model) {
                                            return !empty($model->regional_code) ? $model->regionalCode->name : '-';
                                         },
                                     ],
                                     [
                                         'attribute' => 'study_center_id',
                                         'label' => 'Study Center',
                                         'filter' => false,
                                         'sortLinkOptions' => ['class' => 'sort'],
                                         'value' => function ($model) {
                                            return !empty($model->study_center_id) ? $model->studyCenter->code.'-'.$model->studyCenter->name : '-';
                                         },
                                     ],
                                     [
                                         'attribute' => 'email',
                                         'filter' => false,
                                         'sortLinkOptions' => ['class' => 'sort'],
                                         'value' => function ($model) {
                                             return \components\Helper::emailMasking($model->user->email);
                                         }
                                     ],
                                     [
                                         'attribute' => 'mobile',
                                         'filter' => false,
                                         'sortLinkOptions' => ['class' => 'sort'],
                                         'value' => function ($model) {
                                             if(empty($model->user->mobile)){
                                                 return '-';
                                             }
                                             return  \components\Helper::mask($model->user->mobile, 0, 7) ;
                                         }
                                     ],
                                     [
                                         'attribute' => 'experience_year',
                                         'label' => 'Years Of Experience',
                                         'filter' => false,
                                         'sortLinkOptions' => ['class' => 'sort'],
                                         'value' => function ($model) {
                                             return $model->experience_year;
                                          },
                                     ],
                                     [
                                         'attribute' => 'level',
                                         'filter' => false,
                                         'sortLinkOptions' => ['class' => 'sort'],
                                         'value' => function ($model) {
                                             return !empty($model->level) ? Course::getSubjectExpertCourseDropDown()[$model->level] : '';
                                          },
                                     ],
                                     [
                                         'attribute' => 'designation',
                                         'filter' => false,
                                         'sortLinkOptions' => ['class' => 'sort'],
                                         'value' => function ($model) {
                                             return $model->designation;
                                          },
                                     ],
                     
                                     // [
                                     //     'attribute' => 'subject_code',
                                     //     'label' => 'Subject',
                                     //     'filter' => false,
                                     //     'sortLinkOptions' => ['class' => 'sort'],
                                     //     'value' => function ($model) {
                                     //        return $model->subjectExpertDetails->subjectCode->name;
                                     //     },
                                     // ],
                                     [
                                         'attribute' => 'status',
                                         'label' => 'Status',
                                         'format' => 'raw',
                                         'filter' => false,
                                         'sortLinkOptions' => ['class' => 'sort'],
                                         'value' => function ($model) {
                                             if ($model->status) {
                                                 return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['subject-expert/status', 'guid' => $model->guid])]);
                                             }
                                             else {
                                                 return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['subject-expert/status', 'guid' => $model->guid])]);
                                             }
                                         },
                                     ],
                                     [
                                         'header' => 'Action',
                                         'class' => 'yii\grid\ActionColumn',
                                         'visibleButtons'=>[
                                             'changePassword' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasNepiaMakerRole() || Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasStudyCenterRole()),
                                             'autoLogin' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole())
                                         ],
                     //                                                'template' => '{update} {delete} {changePassword}',
                                         'template' => '<div class="action-bars dropdown show">'
                                         .'<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><div class="action-bars__label"> <span class="icon fa fa-cog"></span> Action</div></a>'
                                         . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                         . '{view}{update} {autoLogin} {delete}{changePassword}'
                                         . '</ul>'
                                         . '</div>',
                                         'buttons' => [                                                    
                                       
                                             
                     
                                             'view' => function ($url, $model, $key) {
                                                 return '<li><a  class="dropdown-item" href="' .yii\helpers\Url::toRoute(['subject-expert/view-details', 'guid' => $model->guid]). '" target ="_blank"><i class="icon far fa-eye"></i> View </a></li>';
                                             },
                                         
                                             'update' => function ($url, $model, $key) {
                                                 return '<li><a  class="dropdown-item" href="' .yii\helpers\Url::toRoute(['subject-expert/basic-details', 'guid' => $model->guid]). '" target ="_blank"><i class="icon far fa-edit"></i> Update </a></li>';
                                             },
                                         
                     
                                             'autoLogin' => function ($url, $model, $key) {
                                                 return '<li><a  class="dropdown-item" href="' .yii\helpers\Url::toRoute(['user/auto-login', 'guid' => $model->user->guid]). '" target ="_blank"><i class="icon fas fa-key"></i> Auto Login </a></li>';
                                             },
                                             
     
                                          

                                             'delete' => function ($url, $model, $key) {
                                                return Html::a('<i class="icon far fa-trash-alt"> Delete </i>', yii\helpers\Url::toRoute(['subject-expert/delete', 'guid' => $model->guid]), [

                                                    'title' => Yii::t('yii', 'Delete'),
                                                    'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
                                                    'data-method' => 'post',
                                                    'data-pjax' => '0',
                                                    'class' => 'dropdown-item delete action-bars__link deleteConfirmation',
                                                ]);
                                            },
                     
                     
                                                 
                     
                                             'changePassword' => function ($url, $model, $key) {
                                                 return '<li><a  class="dropdown-item" href="' .yii\helpers\Url::toRoute(['user/reset-subject-expert-password', 'guid' => $model->user->guid]). '" target ="_blank"><i class="icon fas fa-key"></i> Change Password</a></li>';
                                             },
                                         
                                          
                                             // 'resetPassword' => function ($url, $model, $key) {
                                             //     $resetUrl = Url::toRoute(['user/reset-password' ]);
                                             //     return '<li><a data-url='.$resetUrl.' href="javascript:;" class="js-resetPassword" data-guid='.$model->user->guid.'><i class="icon fa fa-key"></i>Reset Password</a></li>';
                                                
                                             // },
                                         ],
                                         'headerOptions' => [
                                        'width' => '15%',
                                        'class' => 'scrolling__element head'
                                    ],
                                    'contentOptions' => [
                                        'class' => 'scrolling__element'
                                         ]
                                     ],
                                 ],
                     ]);
                     
                     $gridView->end();
                     ?>
               </div>
            </div>   
        </div>
    </section>
</div>