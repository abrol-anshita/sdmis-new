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
                                    <?php 
                                        $newsEvent = MstEvent::findCurrentNews(\common\models\MstEvent::CMS_NOTIFICATION); 
                                        //print_r($newsEvent); die();
                                        foreach($newsEvent as $news):
                                                                
                                    ?>
                                    <?php 
                                        if(!empty($news['external_link'])):
                                    ?>
                                        <li class="c-natification__item"><a href="<?=$news['external_link']?>" target="_blank" rel="noopener noreferrer" class="link">
										<div class="icon">Icon</div>
										<div class="date"><?= date('d-m-Y', $news['created_on']); ?></div>
										<?=$news['name']?>
										</a></li>
                                    <?php 
                                            elseif(!empty($news['cdn_path'])):
                                                $mediaUrl = Yii::$app->amazons3->getPrivateMediaUrl($news['cdn_path']);
                                                ?>
										<li class="c-natification__item"><a href="<?=$mediaUrl?>" target="_blank" rel="noopener noreferrer" class="link">
										<div class="icon">Icon</div>
										<div class="date"><?= date('d-m-Y', $news['created_on']); ?></div>
										<?=$news['name']?>
										</a></li>
                                        <?php endif; ?>
                                    <?php endforeach;?>	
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