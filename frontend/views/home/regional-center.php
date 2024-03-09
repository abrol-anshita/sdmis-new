<?php
$this->title = 'Regional Centers';
?>
<div class="page-bodySection">
    <div class="student-dashboard">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="student-dashboard__content">
                        <div class="inner__wrapper">
                            <div class="row">
                                <div class="col-12">
                                    <div class="inner__wrapper__head">Regional Centres</div>
                                    <div class="inner__wrapper__main">
                                        <div class="center__view"> 
                                            <ul>
                                                <?php if(!empty($regionalCenters)): ?>
                                                    <?php foreach($regionalCenters as $regionalCenter): ?>
                                                        <li>
                                                            <div class="center__content">
                                                                <div class="center__content--leftblock">
                                                                    <h2><?= !empty($regionalCenter['head_name']) ? $regionalCenter['head_name'].',' : ''  ?><span><?= !empty($regionalCenter['designation']) ? $regionalCenter['designation'].',' : '' ?> <?= !empty($regionalCenter['area']) ? $regionalCenter['area'] : '' ?></span></h2>
                                                                    <p><?= !empty($regionalCenter['address']) ? $regionalCenter['address'] : '' ?></p>
                                                                    <p><strong>Tel:M</strong> <?= \components\Helper::mask($regionalCenter['mobile_no'],0,7). '/'. \components\Helper::mask($regionalCenter['phone_no'],0,7) ?></p>
                                                                    <p><strong>Fax:</strong> <?= $regionalCenter['fax_no'] ?></p>
                                                                    <p><strong>Email:</strong> <?= \components\Helper::emailMasking($regionalCenter['email']) ?> <?= !empty($regionalCenter['alternet_email']) ? '/'. \components\Helper::emailMasking($regionalCenter['alternet_email']) : ''?></p>
                                                                </div>
                                                                <div class="center__content--rightblock">
                                                                    <?= !empty($regionalCenter['states_covered']) ? $regionalCenter['states_covered'] : '' ?>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </ul> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>   
            </div>
        </div>
    </div>
</div>