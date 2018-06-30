<div class="student-dashboard">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="student-dashboard__content">
                    <div class="student-dashboard__content__header">
                        <ul class="menu-section">
                            <li class="active">
                                <a href="admission"><span class="fa fa-clipboard"></span> Admission</a>
                            </li>
                            <li>
                                <a href="exam-results"><span class="fa fa-bullhorn"></span> Exam &amp; Results</a>
                            </li>
                            <li>
                                <a href="e-services"><span class="fa fa-tasks"></span> E-Services</a>
                            </li>
                            <li class="menu-icon">
                                <a href="javascript:;"><span class="fa fa-bars"></span> Menu</a>
                            </li>
                            <li class="dropdown notify"> 
                                <a class="dropdown-toggle" data-toggle="dropdown">
                                    <div class="icon">
                                        <span class="fa fa-bell"></span>
                                        <span class="notify--counter">99</span>
                                    </div> 
                                    Notifications
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <h5 class="dropdown-header">Notifications</h5>
                                    <a class="dropdown-item" href="notification-detail">Mcleodganj and Triund - Weekend 
                                        Trip(Long Weekend)<span class="date">Thu, 14 Jun , 4:30PM</span></a>
                                    <a class="dropdown-item newnotify" href="notification-detail">Mcleodganj and Triund - Weekend 
                                        Trip(Long Weekend)<span class="date">Thu, 14 Jun , 4:30PM</span></a>
                                    <a class="dropdown-item" href="notification-detail">Mcleodganj and Triund - Weekend 
                                        Trip(Long Weekend)<span class="date">Thu, 14 Jun , 4:30PM</span></a>
                                    <a class="dropdown-item all--notify" href="notification">See all notifications</a>
                                </div> 
                            </li>
                        </ul>
                    </div>
                    <div class="inner__wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="inner__wrapper__head">
                                    My Documents
                                    <a href="admission" class="button--right-res button--small button--radius button--theme">Back</a>
                                </div>
                                <div class="inner__wrapper__main">
                                    <div class="document__wrapper">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="document__wrapper__main">
                                                    <div class="document__wrapper__main--tile approved--doc">
                                                        <div class="document__wrapper__main--tile--data">
                                                            <div class="document__wrapper__main--tile--data--head">
                                                                Photo
                                                            </div>
                                                            <div class="document__wrapper__main--tile--data--main">
                                                                <span class="fa fa-check-circle"></span>
                                                                <span class="approved">Approved</span>
                                                            </div>
                                                        </div>
                                                        <div class="document__wrapper__main--tile--doc">
                                                            <figure>
                                                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/mobileapp-bg.jpg" class="img-fluid">
                                                            </figure>
                                                        </div>
                                                    </div>
                                                    <div class="document__wrapper__main--tile rejected--doc">
                                                        <div class="document__wrapper__main--tile--data">
                                                            <div class="document__wrapper__main--tile--data--head">
                                                                Ex-Serviceman Certificate
                                                            </div>
                                                            <div class="document__wrapper__main--tile--data--main"> 
                                                                <span class="rejected">Rejected</span>
                                                                <span class="msg">Photo not clear, cant be able to see the pict</span>
                                                                <span class="upload-msg">Re-upload the photo</span>
                                                                <div class="form-group">
                                                                    <input type="file" class="form-control-file border" name="file">
                                                                </div>
                                                                 
                                                            </div>
                                                        </div>
                                                        <div class="document__wrapper__main--tile--doc">
                                                            <figure>
                                                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/mobileapp-bg.jpg" class="img-fluid">
                                                            </figure>
                                                        </div>
                                                    </div>
                                                    <div class="document__wrapper__main--tile rejected--doc">
                                                        <div class="document__wrapper__main--tile--data">
                                                            <div class="document__wrapper__main--tile--data--head">
                                                                Identify Document
                                                            </div>
                                                            <div class="document__wrapper__main--tile--data--main"> 
                                                                <span class="rejected">Rejected</span>
                                                                <span class="msg">Photo not clear, cant be able to see the pict</span>
                                                                <span class="upload-msg">Re-upload the photo</span>
                                                                <div class="form-group">
                                                                    <input type="file" class="form-control-file border" name="file">
                                                                </div>
                                                                 
                                                            </div>
                                                        </div>
                                                        <div class="document__wrapper__main--tile--doc">
                                                            <figure>
                                                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/mobileapp-bg.jpg" class="img-fluid">
                                                            </figure>
                                                        </div>
                                                    </div>
                                                    <div class="document__wrapper__main--tile pending--doc">
                                                        <div class="document__wrapper__main--tile--data">
                                                            <div class="document__wrapper__main--tile--data--head">
                                                               Signature Document
                                                            </div>
                                                            <div class="document__wrapper__main--tile--data--main"> 
                                                                <span class="rejected">Pending</span>
                                                                <span class="msg">Photo not uploaded</span>
                                                                <span class="upload-msg">Upload the photo</span>
                                                                <div class="form-group">
                                                                    <input type="file" class="form-control-file border" name="file">
                                                                </div>
                                                                 
                                                            </div>
                                                        </div>
                                                        <div class="document__wrapper__main--tile--doc">
                                                            <figure>
                                                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/mobileapp-bg.jpg" class="img-fluid">
                                                            </figure>
                                                        </div>
                                                    </div>
                                                    <div class="document__wrapper__main--tile pending--doc">
                                                        <div class="document__wrapper__main--tile--data">
                                                            <div class="document__wrapper__main--tile--data--head">
                                                               Other Document
                                                            </div>
                                                            <div class="document__wrapper__main--tile--data--main"> 
                                                                <span class="rejected">Pending</span>
                                                                <span class="msg">Photo not uploaded</span>
                                                                <span class="upload-msg">Upload the photo</span>
                                                                <div class="form-group">
                                                                    <input type="file" class="form-control-file border" name="file">
                                                                </div>
                                                                 
                                                            </div>
                                                        </div>
                                                        <div class="document__wrapper__main--tile--doc">
                                                            <figure>
                                                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/mobileapp-bg.jpg" class="img-fluid">
                                                            </figure>
                                                        </div>
                                                    </div>
                                                    <div class="document__wrapper__main--tile pending--doc">
                                                        <div class="document__wrapper__main--tile--data">
                                                            <div class="document__wrapper__main--tile--data--head">
                                                               Disability Document
                                                            </div>
                                                            <div class="document__wrapper__main--tile--data--main"> 
                                                                <span class="rejected">Pending</span>
                                                                <span class="msg">Photo not uploaded</span>
                                                                <span class="upload-msg">Upload the photo</span>
                                                                <div class="form-group">
                                                                    <input type="file" class="form-control-file border" name="file">
                                                                </div>
                                                                 
                                                            </div>
                                                        </div>
                                                        <div class="document__wrapper__main--tile--doc">
                                                            <figure>
                                                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/mobileapp-bg.jpg" class="img-fluid">
                                                            </figure>
                                                        </div>
                                                    </div>
                                                    <div class="document__wrapper__main--tile pending--doc">
                                                        <div class="document__wrapper__main--tile--data">
                                                            <div class="document__wrapper__main--tile--data--head">
                                                              Other Document
                                                            </div>
                                                            <div class="document__wrapper__main--tile--data--main"> 
                                                                <span class="rejected">Pending</span>
                                                                <span class="msg">Photo not uploaded</span>
                                                                <span class="upload-msg">Upload the photo</span>
                                                                <div class="form-group">
                                                                    <input type="file" class="form-control-file border" name="file">
                                                                </div>
                                                                 
                                                            </div>
                                                        </div>
                                                        <div class="document__wrapper__main--tile--doc">
                                                            <figure>
                                                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/mobileapp-bg.jpg" class="img-fluid">
                                                            </figure>
                                                        </div>
                                                    </div>
                                                    <div class="document__wrapper__main--tile rejected--doc">
                                                        <div class="document__wrapper__main--tile--data">
                                                            <div class="document__wrapper__main--tile--data--head">
                                                              Other Document
                                                            </div>
                                                            <div class="document__wrapper__main--tile--data--main"> 
                                                                <span class="rejected">Pending</span>
                                                                <span class="msg">Photo in not clear and also photo is blur, Blur images are not allowed to upload, use clear photo to get approved</span>
                                                                <span class="upload-msg">Upload the photo</span>
                                                                <div class="form-group">
                                                                    <input type="file" class="form-control-file border" name="file">
                                                                </div>
                                                                 
                                                            </div>
                                                        </div>
                                                        <div class="document__wrapper__main--tile--doc">
                                                            <figure>
                                                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/mobileapp-bg.jpg" class="img-fluid">
                                                            </figure>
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
                </div>   
            </div>
        </div>
    </div>
</div> 