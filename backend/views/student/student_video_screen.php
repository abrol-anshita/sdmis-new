<?php
   use yii\helpers\Html;
   use yii\grid\GridView;
   use common\models\StudentDocument;
   use \yii\helpers\Url;
   
   $this->title = 'Student Video Manager';
   $noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
   
   $this->registerJs('CommonStudentController.createUpdate();');
   $this->params['breadcrumb'][] = ['label' => 'Dashboard / Student', 'url' => Url::toRoute(['home/index'])];
   $this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
   $this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
   
   ?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
   <div class="adm-c-alert__customized" > <?= $this->render('/layouts/partials/flash-message.php') ?></div>
   <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
      <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
                <?= $this->render('partials/_video-search-form.php', ['model' => $model]) ?>
            </div>
         <section class="adm-c-tableGrid__container adm-c-tableGrid__container--scrolling">
            <div class="table__structure table__structure-scrollable">
               <div class="table__structure__head">
               </div>
               <?php
                  $gridView = GridView::begin([ 'tableOptions' => [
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
                          [
                              'class' => 'yii\grid\SerialColumn'
                          ],
                          [
                              'attribute' => 'name',
                              'label' => 'Student Name', 
                              'filter' => false,
                              'format' => 'raw', 
                              'sortLinkOptions' => ['class' => 'sort'],
                              'value' => function ($model) {
                                  return (isset($model->student->name)) ? $model->student->name : '';
                              }
                          ],
                          [
                              'attribute' => 'course_code',
                              'label' => 'Course Code', 
                              'filter' => false,
                              'sortLinkOptions' => ['class' => 'sort'],
                              'value' => function ($model) {
                                  return (isset($model->student->courseCode->name)) ? $model->student->courseCode->name : '';
                              }
                          ],
                          [
                              'attribute' => 'reference_no',
                              'label' => 'Reference No', 
                              'filter' => false,
                              'sortLinkOptions' => ['class' => 'sort'],
                              'value' => function ($model) {
                                  return (isset($model->student->reference_no)) ? $model->student->reference_no : '';
                              }
                          ], 
                          [
                              'attribute' => 'enrollment_no',
                              'label' => 'Enrollment No', 
                              'filter' => false,
                              'sortLinkOptions' => ['class' => 'sort'],
                              'value' => function ($model) {
                                  return (isset($model->student->enrollment_no)) ? $model->student->enrollment_no : '';
                              }
                          ], 
                          [
                              'attribute' => 'media_id',
                              'label' => 'Video',
                              'format' => 'raw',
                              'filter' => false,
                              'sortLinkOptions' => ['class' => 'sort'],
                              'value' => function ($model) {
                                  if ($model->media_id && !empty($model->media)) {
                                      return Html::a("<span class='fa fa-file-video-o'><span class='title'></span>", Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path), ['class' => 'media', 'title' => $model->media->filename, 'data-fancybox' => '']);
                                  }
                              },
                          ],
                          [
                              'attribute' => 'filename',
                              'label' => 'Video Name', 
                              'filter' => false,
                              'sortLinkOptions' => ['class' => 'sort'],
                              'value' => function ($model) {
                                  return (isset($model->media->filename)) ? $model->media->filename : '-';
                              }
                          ],
                          [
                              'attribute' => 'created_on',
                              'label' => 'Uploaded Date & Time',
                              'filter' => false,
                              'sortLinkOptions' => ['class' => 'sort'],
                              'value' => function ($model) {
                                  return \components\Helper::convertNetworkTimeZone($model->media->created_on, 'd-m-Y H:i:s', Yii::$app->timeZone, 'UTC');
                              }
                          ],
                          [
                              'attribute' => 'is_approved',
                              'label' => 'Status',
                              'format' => 'raw',
                              'filter' => false,
                              'sortLinkOptions' => ['class' => 'sort'],
                              'value' => function ($model) {
                                 if ($model->is_approved === common\models\StudentDocument::IS_APPROVED_YES) {
                                      return '<div class="check-status green__color">Approved</div>';
                                  }
                                  elseif ($model->is_approved === common\models\StudentDocument::IS_REJECTED_YES) {
                                      return '<div class="check-status red__color">Rejected</div>';
                                  }
                                  elseif ($model->is_approved === common\models\StudentDocument::IS_APPROVED_NO) {
                                      return '<div class="check-status red__color">Pending</div>';
                                  }
                                  return '-';
                              },
                          ], 
                          [
                              'header' => 'Action',
                              'class' => 'yii\grid\ActionColumn',
                              'visibleButtons'=>[
                                  'approveRequest' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMediaUserRole()  ),
                                  'rejectRequest' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMediaUserRole()),
                              ],
                              'template' => '<div class="action-bars dropdown show">'
                              . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><div class="action-bars__label"> <span class="icon fa fa-cog"></span> Action</div></a>'
                              . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                              . '{view}{bookStatus}{pcp-hall-ticket}{hall-ticket}{id-card}{transaction}{print}{login}{call}{processPayment}{processReference}{delete}{result_entry}'
                              . '</ul>'
                              . '</div>',
                              'buttons' => [
                                  
                                  'approveRequest' => function ($url, $model, $key) {
                                      if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): 
                                      if ($model->is_approved != StudentDocument::IS_APPROVED_YES && $model->is_approved != StudentDocument::IS_REJECTED_YES):
                                          return '<li><a href="javascript:;" class=" confirmVideo" data-guid="'.$model->student->guid.'" data-mediaid="'.$model->media_id.'"><i class="fa fa fa-diamond"></i>Approve Video</a></li>';
                                   endif; endif;  return ''; } ,
                                  'rejectRequest' => function ($url, $model, $key) {
                                      if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): 
                                      if ($model->is_approved != StudentDocument::IS_APPROVED_YES && $model->is_approved != StudentDocument::IS_REJECTED_YES):
                                          return '<li><a href="javascript:;" class=" rejectVideo" data-guid="'.$model->student->guid.'" data-mediaid="'.$model->media_id.'"><i class="icon fa fa-eye"></i>Reject Video</a></li>';
                                   endif; endif;   return ''; } ,
                                     // return '';
                                     
                                     'view' => function ($url, $model, $key)  {
                                        return '<li><a  class="dropdown-item" href="'.Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path).'" data-fancybox><i class="icon fa fa-eye"></i> View Details</a></li>';
                                    },
                                    'download' => function ($url, $model, $key)  {
                                        return '<li><a  class="dropdown-item" href="'.Yii::$app->amazons3->getDownloadMediaUrl($model->media->cdn_path, $model->media->filename).'" data-fancybox><i class="icon fa fa-eye"></i> Download Video</a></li>';
                                    },
                                  
  
                                  // 'delete' => function ($url, $model, $key) {
                                  //     return '<li class="red"><a href="' . yii\helpers\Url::toRoute(['student/delete-student-video-screen', 'studentId' => $model->student_id, 'mediaId' => $model->media_id]) . '" class ="deleteRecord"><i class="icon fa fa-trash"></i> Delete</a></li>';
                                  // },
                                
                              ],
                              'headerOptions' => [
                                  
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
<?= $this->render('partials/_video-modal') ?>