<?php
   use yii\helpers\Html;
   use yii\grid\GridView;
   
   $noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

   $coursesData = components\Helper::buildModelData(\common\models\Course::getAll(['selectCols' => ['code','name']]),'code');
   $streamData = components\Helper::buildModelData(\common\models\Stream::getAll(['selectCols' => ['code','name']]),'code');
   $mediumData = components\Helper::buildModelData(\common\models\Medium::getAll(['selectCols' => ['code','name']]),'code');
   ?>
<div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
   <div class="adm-c-tableGrid__wrapper">
      <div class="adm-c-tableGrid__wrapper__head">
         <?= $this->render('/common/student/partials/_search-form.php', ['model' => $searchModel]) ?>
      </div>
      <div class="adm-c-tableGrid__container">
         <div class="table__structure table__structure-scrollable">
            <?php
               $gridView = GridView::begin([
                           'tableOptions' => [
                               'class' => 'table'
                           ],
                           'dataProvider' => $dataProvider,
                            'summary' => "<div class=''>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                            'layout' => "<div class='adm-u-flexed adm-u-align-center flex-column flex-md-row adm-u-justify-btw'><div class='w100p col-12 col-md-5'></div><div class='badges w100p adm-u-flexed flex-column flex-md-row adm-u-justify-end'><span class='bg__grey badge_color__element'>Missing AI Center</span><span class='bg__green badge_color__element'>Verified</span><span class='bg__red badge_color__element'>Rejected</span><span class='bg__yellow badge_color__element'>Doc Required</span><span class='bg__orange badge_color__element'>Doc Reuploaded</span></div></div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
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
                               ['class' => 'yii\grid\SerialColumn'],
               //                                [
               //                                    'attribute' => 'registration_date',
               //                                    'label' => 'Date',
               //                                    'filter' => false,
               //                                    'sortLinkOptions' => ['class' => 'sort'],
               //                                    'value' => function ($model) {
               //                                        return isset(json_decode($model->data)->studentData->registration_date) ? json_decode($model->data)->studentData->registration_date : '';
               //                                    }
               //                                ],
                               [
                                   'attribute' => 'reference_no',
                                   'label' => 'Reference No',
                                   'filter' => false,
                                   'sortLinkOptions' => ['class' => 'sort'],
                               ],
                               [
                                   'attribute' => 'name',
                                   'filter' => false,
                                   'sortLinkOptions' => ['class' => 'sort'],
                               ],
                               // [
                               //     'attribute' => 'state_code',
                               //     'label' => 'State',
                               //     'filter' => false,
                               //     'sortLinkOptions' => ['class' => 'sort'],
                               //     'value' => function ($model) {
                               //     	$stateCode = json_decode($model->data)->studentData->state_code;
                               //     	$state = common\models\location\State::findByCode($stateCode);
                               //        	return isset($state['name']) ? $state['name'] : '';
                               //     }
                               // ],
                               [
                                   'attribute' => 'stream_code',
                                   'label' => 'Stream',
                                   'filter' => false,
                                   'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) use($streamData) {
                                        return isset( $streamData[$model->stream_code]['name'] ) ? $streamData[$model->stream_code]['name'] : '';
                                    }
                               ],
                               [
                                   'attribute' => 'course_code',
                                   'label' => 'Course',
                                   'filter' => false,
                                   'sortLinkOptions' => ['class' => 'sort'],
                                   'value' => function ($model) use($coursesData) {
                                        return isset( $coursesData[$model->course_code]['name'] ) ? $coursesData[$model->course_code]['name'] : '';
                                    }
                               ],
                               [
                                   'attribute' => 'medium_code',
                                   'label' => 'Medium',
                                   'filter' => false,
                                   'sortLinkOptions' => ['class' => 'sort'],
                                   'value' => function ($model) use($mediumData) {
                                        $mediumCode = json_decode($model->data)->studentData->medium_code;
                                        return isset( $mediumData[$mediumCode]['name'] ) ? $mediumData[$mediumCode]['name'] : '';
                                    }
                               ],
                               [
                                   'attribute' => 'enrollment_no',
                                   'label' => 'Enrollment',
                                   'filter' => false,
                                   'sortLinkOptions' => ['class' => 'sort'],
                                   'value' => function ($model) {
                                        try {
                                            return json_decode($model->data)->studentData->enrollment_no;
                                        } catch (\Exception $th) {}
                                        return '';
                                   }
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
                                   'attribute' => 'mobile_no',
                                   'filter' => false,
                                   'sortLinkOptions' => ['class' => 'sort'],
                               ],
                               [
                                   'header' => 'Action',
                                   'class' => 'yii\grid\ActionColumn',
                                   'template' => '{restore}',
                                   'buttons' => [
                                       'restore' => function ($url, $model, $key) {
                                           return Html::a('<i class="fa fa-undo"></i>', yii\helpers\Url::toRoute(['student/restore-deleted-student', 'id' => $model->id]), [
                                                       'title' => Yii::t('yii', 'Restore'),
                                                       'data-method' => 'post',
                                                       'data-pjax' => '0',
                                                       'data-confirm' => 'Are you sure you want to Restore this student ?'
                                           ]);
                                       },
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
</div>