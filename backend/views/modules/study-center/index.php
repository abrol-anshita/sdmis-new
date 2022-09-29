<?php

use yii\helpers\Url;
use Yii;

$this->title = 'Student Manager';
$this->registerJs('MpddController.summary();');
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Study Center Manager', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

$searchUrl = Yii::$app->controller->id . '/' . Yii::$app->controller->action->id;

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="page-main-content">
    <section class="container">
        <div class="content-wrap">
            <?=
            $this->render('/common/student/index.php', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'title' => $this->title,
                'url' => 'modules/mpdd',
                'actionUrl' => 'modules/study-center/view-details',
                // 'searchUrl' => 'modules/study-center/study-material-dispatch',
                'searchUrl' => $searchUrl,
                'isNodal' => TRUE
            ]);
            ?>
        </div>
    </section>
</div>
<div id="ShowModal" class="modal modal__wrapper fade" tabindex="-1" role="dialog" aria-labelledby="ShowModal"></div>