<?php
$this->title = "Admin Comments";
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <?php if (!empty($comments)) { ?>
                            <div class="is__review-section--title"><span class="text">Admin Comments</span></div>
                            <div class="table__structure">
                                <div class="table-responsive">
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
                                                    if($value['type'] == \common\models\Notification::TYPE_CONFIRM_ESERVICE){
                                                        $class = 'bg__green';
                                                    }elseif($value['type'] == \common\models\Notification::TYPE_REJECT_ESERVICE){
                                                        $class = 'bg__red';
                                                    }elseif($value['type'] == \common\models\Notification::TYPE_VERIFIED_ESERVICE){
                                                        $class = 'bg__orange';
                                                    }
                                                ?>
                                                <tr>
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
                    <?php } ?>
                </section>
            </div>
        </div>
    </div>
</div>