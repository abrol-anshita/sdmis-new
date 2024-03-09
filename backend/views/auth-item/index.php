<?php

use common\models\AuthAssignment;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'User Role Manager';

$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => 'User Roles',  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
$this->params['breadcrumbMenu'][] = ['label' => 'Create', 'icon' => 'fa fa-plus', 'url' => Url::toRoute(['/auth-item/create'])];

?>

<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
<?= \backend\widgets\alert\AlertWidget::widget() ?>

  <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
    <div class="adm-c-tableGrid__wrapper">
      <div class="adm-c-tableGrid__wrapper__head">
        <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
      </div>
      <!-- <div class="adm-c-sectionHeader adm-c-sectionHeader-xs design3">
        <div class="adm-c-sectionHeader__container">
          <div class="adm-c-sectionHeader__label">
            <div class="adm-c-sectionHeader__label__title fs16__medium"></?= $this->title ?></div>
          </div>
        </div>
      </div> -->
      <div class="adm-c-tableGrid__container">
        <div class="adm-c-tableGrid__box table-responsive withScroll">
          <?php
            $gridView = GridView::begin([
              'tableOptions' => [
                'class' => 'table'
              ],
              'dataProvider' => $dataProvider,
              'summary' => "<div class='summary'>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
              'layout' => "<div class='c-table__elements c-table__elements--withborder'><div class='c-table__elements-gridinfo'><div class='grid__results'><div class='grid__results-summary'>{summary}</div><div class='grid__results-pagination'><div class='c-pagination'>{pager}</div></div></div></div></div><div class='table-responsive table-responsive-xl js-table-scrolling $noDataClass'>{items}</div>",
              'emptyTextOptions' => ['class' => 'empty text-center'],
              'pager' => [
                'prevPageLabel' => 'Previous',
                'nextPageLabel' => 'Next',
                'linkOptions' => ['class' => 'page-link'],
                'linkContainerOptions' => ['class' => 'page-item']
              ],
              'columns' => [
                  ['class' => 'yii\grid\SerialColumn'],
                  'name',
                  'description',
                  [
                    'label' => 'Total users',
                    'format' => 'raw',
                    'filter' => false,
                    'sortLinkOptions' => ['class' => 'sort'],
                    'value' => function ($model) {
                       return  "<a href='/user/index?UserSearch[role_id]=$model->name' target='_blank'>".AuthAssignment::findByRoleId($model->name, ['countOnly' => true])."</a>";
                    }
                  ],
                  [
                    'header' => 'Action',
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '<div class="action-bars">{update} {delete}</div>',
                    'visibleButtons' => [
                      'update' => function($model) {
                        return $model->is_system ? false : true;
                      },
                        'delete' =>function($model) {
                          return ($model->is_system || $model->is_end_user_role) ? false : true;
                        }
                ],
                    'buttons' => [
                      'update' => function ($url, $model, $key) {
                        return Html::a('<em class="far fa-edit"></em>', Url::toRoute(['auth-item/update','guid' => $model->guid]), [
                          'title' => Yii::t('yii', 'Update'),
                          'data-pjax' => '0',
                          'class' => 'update action-bars__link'
                        ]);
                      },
                      'delete' => function ($url, $model, $key) {
                        return Html::a('<em class="far fa-trash-alt"></em>', Url::toRoute(['auth-item/delete', 'guid' => $model->guid]), [
                          'title' => Yii::t('yii', 'Delete'),
                          'data-url' => Url::toRoute(['auth-item/delete', 'guid' => $model->guid]),
                          'class' => 'delete action-bars__link deleteConfirmation'
                        ]);
                      },
                    ],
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
