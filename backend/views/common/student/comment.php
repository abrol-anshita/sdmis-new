<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
$this->title = 'Admin Comments';
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
 <div class="adm-basicBlock white adm-u-pad20_25">
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__container adm-c-tableGrid__container--scrolling">
                <div class="">
                 <table class="table">
                                                <thead>
                                                <tr>
                                                <th>#</th>
                                                <th>Comment</th>
                                                <th>Date</th>
                                                <th>Role</th>
                                                <th>User</th>
                                            </tr>
                                                </thead>
                                                <tbody>
                                            <?php $i = 0; foreach($comments as $key => $value): ?>
                                                <?php
                                                    $class = '';
                                                    if($value['type'] == 'DOC_REQUIRED'){
                                                        $class = 'bg__red';
                                                    }elseif($value['type'] == 'CONFIRM'){
                                                        $class = 'bg__green';
                                                    }elseif($value['type'] == 'PROVISIONAL_CONFIRM'){
                                                        $class = 'bg__green';
                                                    }elseif($value['type'] == 'REJECT'){
                                                        $class = 'bg__red';
                                                    }elseif($value['type'] == 'SHORT_FEE'){
                                                        $class = 'bg__orange';
                                                    }
                                                ?>
                                                <tr class="table-success">
                                                    <td class="<?= $class ?>"><?= ++$key; ?></td>
                                                    <td class="<?= $class ?>"><?= !empty($value['message']) ? $value['message']: $value['type'] ; ?></td>
                                                    <td class="<?= $class ?>"><?= date('d-m-Y', $value['created_on']); ?></td>
                                                    <td class="<?= $class ?>"><?= \common\models\Role::getRoleNameByUserId($value['user_created_by']) ?></td>
                                                    <td class="<?= $class ?>"><?= \common\models\User::getUserNameById($value['user_created_by']); ?></td>
                                                    
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>
              
