<?php
$this->title = 'Role Manager';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <?php // $this->render('partials/_form.php',['model' => $model]) ?>
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title ?></div>
                                </div>
                            </div>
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
    </section>
</div>