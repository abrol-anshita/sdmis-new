<?php
use \yii\helpers\Url;

$this->title = 'Role Manager';
$this->params['breadcrumb'][] = ['label' => 'Dashboard / User Manager ', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>

<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
    <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head flash_message-ajax">
                  
                    <section class="adm-c-tableGrid__container">
                        <?php // $this->render('partials/_form.php',['model' => $model]) ?>
                        <div class="table__structure table__structure-scrollable">
                           
                            <!-- start -->
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Role Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($roleList)): ?>
                                            <?php $i = 1; foreach ($roleList as $role): ?>
                                                <tr>
                                                    <td><?= $i ?></td>
                                                    <td><?= $role['name'] ?></td>
                                                </tr>
                                            <?php $i++; endforeach; ?>
                                        <?php else: ?>
                                                <tr>
                                                    <td class="text-center" colspan="3" >No Role(s) found.</td>
                                                </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- end -->
                        </div>
                    </section>
                </div> 
            </div>
        </div>
    
</div>