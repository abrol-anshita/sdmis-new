
<?php
$this->title = "Stream wise counters";

//echo '<pre>'; print_r($counters);die;
?>



<div class="adm-c-pageHeader design1 cmt-15">
      <div class="adm-c-pageHeader__item">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb adm-c-pageHeader__breadcrumb">
             <li class="breadcrumb-item "><a href="javascript:void()"><?= $this->title ?></a></li>
      </ol>
      </nav>
    </div>
</div>

<div class="page-main-content">
    <section class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
    </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__container">
                    <div class="adm-c-tableGrid__box table-responsive withScroll">
                      
                           <!-- <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title has-padding-bottom-10 has-padding-top-10">Stream Wise Counters</div>
                                </div>
                            </div>-->
                            <div class="grid-view">
                                <div class="c-table__elements c-table__elements--withborder">
                                <div class="c-table__elements-gridinfo">
                                    <div class="c-table__elements-gridinfo">
                                    <div class="grid__results">
                                        <div class="grid__results-summary">
                                            <div class="summary">
                                            <div class="summary">Showing <strong>1 - 5</strong> of <strong>5</strong> items.</div>
                                        </div>             
                                    </div>    
                                    <div class="grid__results-pagination">
                                        <div class="c-pagination"></div>
                                    </div>
                                 </div>
                                    </div>
                                </div>
                                <div class="table-responsive table-responsive-xl js-table-scrolling ">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Course</th>
                                                <th>Total</th>
                                                <th>Unpaid</th>
                                                <th>Paid</th>
                                                <th>Approved</th>
                                                <th>Verified</th>
                                                <th>Approved(%)</th>
                                                <th>Verified(%)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($counters as $key => $classWise): ?>
                                                <?php if($key  != 'grand-total'): ?>
                                                    <tr>
                                                        <td colspan="8" class="title_center table-secondary"><?= strtoupper($key) ?></td>
                                                    </tr>
                                                    <?php foreach ($classWise as $class => $count): ?>
                                                        <tr>
                                                            <td class="<?= ($class == 'total ') ? 'total-count' : '' ?>"><?= strtoupper($class) ?></td>
                                                            <td class="total <?= ($class == 'total') ? 'total-count' : '' ?>"><?= $count['total']; ?></td>
                                                            <td class="<?= ($class == 'total') ? 'total-count' : '' ?>"><?= $count['unpaid']; ?></td>
                                                            <td class="<?= ($class == 'total') ? 'total-count' : '' ?>"><?= $count['paid']; ?></td>
                                                            <td class="approve <?= ($class == 'total') ? 'total-count' : '' ?>"><span class="fa fa-check-circle check_box"></span><?= $count['approved']; ?></td>
                                                            <td class="approve <?= ($class == 'total') ? 'total-count' : '' ?>"><span class="fa fa-check-circle check_box"></span><?= $count['verified']; ?></td>
                                                            <td class="<?= ($class == 'total') ? 'total-count' : '' ?>">
                                                                <?= (!empty($count['paid'])) ? round(sprintf('%0.2f', (($count['approved']/$count['paid'])*100))) .'%' : 0 . '%'; ?>
                                                            </td>
                                                            <td class="<?= ($class == 'total' ) ? 'total-count' : '' ?>">
                                                                <?= (!empty($count['paid'])) ? round(sprintf('%0.2f', (($count['verified']/$count['paid'])*100))) .'%' : 0 . '%'; ?>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr class="info"> 
                                                        <td class="total-count d2 table-bottom">Grand Total</td>
                                                        <td class="total-count d2"><?= $classWise['total']; ?></td>
                                                        <td class="total-count d2"><?= $classWise['unpaid']; ?></td>
                                                        <td class="total-count d2"><?= $classWise['paid']; ?></td>
                                                        <td class="total-count d2 approve"><span class="fa fa-check-circle check_box"></span><?= $classWise['approved']; ?></td>
                                                        <td class="total-count d2 approve"><span class="fa fa-check-circle check_box"></span><?= $classWise['verified']; ?></td>
                                                        <td class="total-count d2">
                                                            <?= (!empty($classWise['paid'])) ? round(sprintf('%0.2f', (($classWise['approved']/$classWise['paid'])*100))) . '%' : 0 . '%'; ?>
                                                        </td>
                                                        <td class="total-count d2">
                                                            <?= (!empty($classWise['paid'])) ? round(sprintf('%0.2f', (($classWise['verified']/$classWise['paid'])*100))) . '%' : 0 . '%'; ?>
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                             </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
