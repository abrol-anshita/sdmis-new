<?php
use common\models\MstEvent;

$this->title = 'Notifications';
?>
<div class="page-bodySection">
    <div class="student-dashboard">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="student-dashboard__content">
                        <div class="inner__wrapper static__inner">
                            <div class="row">
                                <div class="col-12">
                                    <div class="inner__wrapper__head text-center">
                                        Notifications                   
                                    </div> 
									<ul class="c-natification">
										<li class="c-natification__item"><a href="javascript:;" target="_blank" class="link">
										<div class="icon">Icon</div>
										<div class="date">03-01-2021</div>
										Content One
										</a></li>
										<li class="c-natification__item"><a href="javascript:;" target="_blank" class="link">
										<div class="icon">Icon</div>
										<div class="date">03-01-2021</div>
										Content Two
										</a></li>
										<li class="c-natification__item"><a href="javascript:;" target="_blank" class="link">
										<div class="icon">Icon</div>
										<div class="date">03-01-2021</div>
										Content Three
										</a></li>
									</ul>
                                    <div class="inner__wrapper__main">

                                    <?php 
                                        $newsEvent = MstEvent::findCurrentNews(\common\models\MstEvent::CMS_NOTIFICATION); 
                                        //print_r($newsEvent); die();
                                        foreach($newsEvent as $news):
                                                                
                                    ?>
									
                                        <div class="stream__data"> 
                                        <?php 
                                            if(!empty($news['cdn_path'])):
                                                $mediaUrl = Yii::$app->amazons3->getPrivateMediaUrl($news['cdn_path']);
                                                ?>
                                            <h4><?= date('d-m-Y', $news['created_on']); ?></h4> 
                                            <div class="otherlinks__wrapper">
                                                <a class="w-100 text-left" href="<?=$mediaUrl?>" target="_blank"><?=$news['name']?></a> 
                                            </div>
                                        <?php endif; ?>
                                        </div>
                                    <?php endforeach;?>    
                                        
                                        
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