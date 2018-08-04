
<?php
$this->title = "Registration Dashboard";

//echo '<pre>'; print_r($counters);die;
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container">
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <div class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable table__structure__additioanl-design">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title has-padding-bottom-10 has-padding-top-10">Regional Center</div>
                                </div>
                            </div>
                            <div class="grid-view">
                                <div class="table-responsive scrolling noFix">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Course</th>
                                                <th>Total</th>
                                                <th>Unpaid</th>
                                                <th>Paid</th>
                                                <th>Approved</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="5" class="highlight highlight--tc">Stream 1</td>
                                            </tr>
                                            <tr>
                                                <td>Secondary</td>
                                                <td class="total">373</td>
                                                <td>75</td>
                                                <td>298</td>
                                                <td class="approve"><span class="fa fa-check-circle"></span>1</td>
                                            </tr>
                                            <tr>
                                                <td>Senior Secondary</td>
                                                <td class="total">284</td>
                                                <td>111</td>
                                                <td>173</td>
                                                <td class="approve"><span class="fa fa-check-circle"></span>1</td>
                                            </tr>
                                            <tr>
                                                <td class="total-count">Total</td>
                                                <td class="total-count">657</td>
                                                <td class="total-count">186</td>
                                                <td class="total-count">471</td>
                                                <td class="total-count approve"><span class="fa fa-check-circle"></span>2</td>
                                            </tr>
                                            <tr>
                                                <td colspan="5" class="highlight highlight--tc">Stream 2</td>
                                            </tr>
                                            <tr>
                                                <td>Secondary</td>
                                                <td class="total">373</td>
                                                <td>75</td>
                                                <td>298</td>
                                                <td class="approve"><span class="fa fa-check-circle"></span>1</td>
                                            </tr>
                                            <tr>
                                                <td>Senior Secondary</td>
                                                <td class="total">284</td>
                                                <td>111</td>
                                                <td>173</td>
                                                <td class="approve"><span class="fa fa-check-circle"></span>1</td>
                                            </tr>
                                            <tr>
                                                <td class="total-count">Total</td>
                                                <td class="total-count">657</td>
                                                <td class="total-count">186</td>
                                                <td class="total-count">471</td>
                                                <td class="total-count approve"><span class="fa fa-check-circle"></span>2</td>
                                            </tr>
                                            <tr>
                                                <td colspan="5" class="highlight highlight--tc">On Demeand</td>
                                            </tr>
                                            <tr>
                                                <td>Secondary</td>
                                                <td class="total">373</td>
                                                <td>75</td>
                                                <td>298</td>
                                                <td class="approve"><span class="fa fa-check-circle"></span>1</td>
                                            </tr>
                                            <tr>
                                                <td>Senior Secondary</td>
                                                <td class="total">284</td>
                                                <td>111</td>
                                                <td>173</td>
                                                <td class="approve"><span class="fa fa-check-circle"></span>1</td>
                                            </tr>
                                            <tr>
                                                <td class="total-count">Total</td>
                                                <td class="total-count">657</td>
                                                <td class="total-count">186</td>
                                                <td class="total-count">471</td>
                                                <td class="total-count approve"><span class="fa fa-check-circle"></span>2</td>
                                            </tr>
                                            <tr>
                                                <td class="total-count d2">Total</td>
                                                <td class="total-count d2">373</td>
                                                <td class="total-count d2">75</td>
                                                <td class="total-count d2">298</td>
                                                <td class="total-count d2 approve"><span class="fa fa-check-circle"></span>1</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
