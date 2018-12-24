<div class="page__bar">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <a href="javascript:;" class="uploadFileBtn button blue">Upload</a>
                <div class="dropdown"> 
                    <a class="button blue small dropdown-toggle" href="javascript:;" data-toggle="dropdown">Dropdown <i class="fa fa-angle-down" aria-hidden="true"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="#">HTML</a></li>
                        <li><a href="#">CSS</a></li>
                        <li><a href="#">JavaScript</a></li>
                    </ul>
                </div> 
                <div class="section">
                    <h2 class="section__heading">Tutorials Manager</h2>
                    <a href="javascript:;" class="section__sub-link">Sub Nav<span class="icon fa fa-angle-down"></span></a>
                </div>
                <div class="sub-linking navigation-toggled">
                    <ul class="sub-linking__navs">
                        <li class="sub-linking__navs--items">
                            <a href="javascript:;">
                                <span class="sub-linking__navs--items--image">
                                    <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/portal/calculator.svg" alt="image" class="img-responsive" />
                                </span>
                                <span class="sub-linking__navs--items--label">Registration</span>
                            </a>
                        </li>
                        <li class="sub-linking__navs--items">
                            <a href="javascript:;">
                                <span class="sub-linking__navs--items--image">
                                    <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/portal/calculator.svg" alt="image" class="img-responsive" />
                                </span>
                                <span class="sub-linking__navs--items--label">Registration</span>
                            </a>
                        </li>
                        <li class="sub-linking__navs--items">
                            <a href="javascript:;">
                                <span class="sub-linking__navs--items--image">
                                    <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/portal/calculator.svg" alt="image" class="img-responsive" />
                                </span>
                                <span class="sub-linking__navs--items--label">Registration</span>
                            </a>
                        </li>
                        <li class="sub-linking__navs--items">
                            <a href="javascript:;">
                                <span class="sub-linking__navs--items--image">
                                    <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/portal/calculator.svg" alt="image" class="img-responsive" />
                                </span>
                                <span class="sub-linking__navs--items--label">Registration</span>
                            </a>
                        </li>
                        <li class="sub-linking__navs--items">
                            <a href="javascript:;">
                                <span class="sub-linking__navs--items--image">
                                    <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/portal/calculator.svg" alt="image" class="img-responsive" />
                                </span>
                                <span class="sub-linking__navs--items--label">Registration</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="clearfix"></div>
                <div class="form-group">
                    <label>Test</label>
                    <div class='cog-select'>
                        <select class="chzn-multi" multiple="multiple">
                            <option>First</option>
                            <option>Second</option>
                            <option>Third</option>
                            <option>Fourth</option>
                            <option>Fifth</option>
                        </select>
                        <div class="chzn-select--options">
                            <ul class="chosen-choices">
                                
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Category/Caste Certificate</label>
                    <div class="custom-upload">
                        <input id="categoryUpload" type="text" placeholder="Upload you file" />
                        <label>
                            <span class="custom-upload--button"><i class="fa fa-upload"></i>
                                Browse… 
                                <input type="file" class="hide" />
                            </span>
                        </label>
                    </div>
                    <span class="upload-info">(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span>
                    <span class="help-block help-block-error">Here message here</span>
                </div>
                <div class="form-group">
                    <label>Test</label>
                    <div class='cog-select'>
                        <select class="chzn-select chznSearchSingle" name="character">
                            <option>ABC</option>
                            <option>ABC</option>
                            <option>ABC</option>
                            <option>ABC</option>
                            <option>ABC</option>
                            <option>ABC</option>
                        </select>
                        <div class="chzn-select--options"></div>
                    </div>
                </div>
                <!-- Begin tabbing section -->
                <div class="tabbable__custom">
                    <ul class="nav nav-tabs">
                        <li class="active"><a data-toggle="tab" href="#sectionA">Section A</a></li>
                        <li><a data-toggle="tab" href="#sectionB">Section B</a></li>
                        <li class="hide"><a data-toggle="tab" href="#sectionB">Section B</a></li>
                        <li><a data-toggle="tab" href="#sectionB">Section c</a></li>
                    </ul>
                    <div class="tab-content">
                        <div id="sectionA" class="tab-pane fade in active">
                            <h3>Section A</h3>
                            <p>Aliquip placeat salvia cillum iphone. Seitan aliquip quis cardigan american apparel, butcher voluptate nisi qui. Raw denim you probably haven't heard of them jean shorts Austin. Nesciunt tofu stumptown aliqua, retro synth master cleanse. Mustache cliche tempor, williamsburg carles vegan helvetica. Reprehenderit butcher retro keffiyeh dreamcatcher synth.</p>
                        </div>
                        <div id="sectionB" class="tab-pane fade">
                            <h3>Section B</h3>
                            <p>Vestibulum nec erat eu nulla rhoncus fringilla ut non neque. Vivamus nibh urna, ornare id gravida ut, mollis a magna. Aliquam porttitor condimentum nisi, eu viverra ipsum porta ut. Nam hendrerit bibendum turpis, sed molestie mi fermentum id. Aenean volutpat velit sem. Sed consequat ante in rutrum convallis. Nunc facilisis leo at faucibus adipiscing.</p>
                        </div>
                    </div>
                </div>
                <!-- End tabbing section -->
                
                <!-- Begin table section -->
                <div class="table__structure">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Title</th>
                                    <th>Date</th>
                                    <th><i class="fa fa-thumb-tack"></i></th>
                                    <th>Posted Date</th>
                                    <th>Status</th>
                                    <th>Posted By</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>John</td>
                                    <td>28-Jan-2018</td>
                                    <td>johncarter@mail.com</td>
                                    <td>28-Jan-2018</td>
                                    <td>Active</td>
                                    <td>Admin</td>
                                    <td>Admin</td>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>John</td>
                                    <td>28-Jan-2018</td>
                                    <td>johncarter@mail.com</td>
                                    <td>28-Jan-2018</td>
                                    <td>Active</td>
                                    <td>Admin</td>
                                    <td>Admin</td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
                
                <h3>Table with checkbox option</h3>
                <div class="table__structure table__structure-scrollable">
                    <div class="table__structure__head">
                        <div class="section-head res-just-end">
                            <div class="section-head--title section-head--title-only">Title of the table</div>
                            <div class="section-head__optionSets">
                                <div class="section-head__optionSets--filter"><i class="icon right-margin fa fa-search"></i>Filters</div>
                                <div class="section-head__optionSets--dropdown">
                                    <select class="chzn-select">
                                        <option>Export Options</option>
                                        <option>Import CSV</option>
                                        <option>Import CSV</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table__structure__head second">
                        <div class="section-head">
                            <div class="section-head--title">
                                <div class="section-head--title--txt">Show</div>
                                <div class="section-head--title--dropdown">
                                    <select class="chzn-select">
                                        <option>10</option>
                                        <option>20</option>
                                        <option>30</option>
                                        <option>40</option>
                                    </select>
                                </div>
                                <div class="section-head--title--txt section-head--title--res-hide480">entries</div>
                            </div>
                            <div class="section-head__optionSets">
                                <div class="section-head__optionSets--search">
                                    <div class="form-group">
                                        <input type="text" placeholder="Search here..." />
                                        <button type="button" class="search-btn"><i class="fa fa-search"></i></button>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <div class="filters-wrapper">
                            <ul>
                                <li>
                                    <input type="text" placeholder="Enter your name" />
                                </li>
                                <li>
                                    <input type="email" placeholder="Enter your name" />
                                </li>
                                <li>
                                    <div class="cog-select">
                                        <select class="chzn-select">
                                            <option>Select Option</option>
                                            <option class="">Option 1</option>
                                            <option class="">Option 2</option>
                                            <option class="">Option 3</option>
                                            <option class="">Option 4</option>
                                        </select>
                                    </div>
                                </li>
                                <li>
                                    <input type="text" placeholder="Enter your name" />
                                </li>
                                <li>
                                    <input type="text" placeholder="Enter your name" />
                                </li>
                                <li class="action-button">
                                    <a href="javscript:;" class="button small blue">Submit</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="table-responsive scrolling">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th><label class="custom-checkbox"><input type="checkbox" class="select-on-check-all" name="id_all" value="1"> <span></span></label></th>
                                    <th>
                                        <a href="javascript:;" class="sort">Title</a></th>
                                    <th>Date</th>
                                    <th><i class="fa fa-thumb-tack"></i></th>
                                    <th>Posted Date</th>
                                    <th>Status</th>
                                    <th>Posted By</th>
                                    <th class="scrolling__element head">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><label class="custom-checkbox"><input type="checkbox" class="select-on-check-all" name="id_all" value="1"> <span></span></label></td>
                                    <td>Test Practical Schedule for Final Exam 2017-18</td>
                                    <td>28-Jan-2018</td>
                                    <td>Birla Vidya Niketan School</td>
                                    <td>Birla Vidya Niketan School</td>
                                    <td>
                                        <div class="check-status">
                                            <i class="fa fa-spin fa-spinner "></i>
                                            <span class="badge badge-success hide">Active</span>
                                        </div>
                                    </td>
                                    <td>Birla Vidya Niketan School</td>
                                    <td class="scrolling__element no-padding">
                                        <div class="dropdown scrolling__element--dropdown">
                                            <a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><span class="icon fa fa-cog"></span>
                                                Action</a>
                                            <ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">
                                                <li><a href="javascript:void(0);" class="updatePlannerBoard"><i class="icon fa fa-pencil"></i>Edit</a></li>
                                                <li><a href="javascript:void(0);" class="copyPlannerBoard"><i class="icon fa fa-copy"></i>Duplicate</a></li>
                                                <li><a href="javascript:void(0);" class="deletePlannerBoard"><i class="icon fa fa-trash"></i>Delete</a></li>
                                            </ul>
                                        </div>
                                        <!-- <a href="javascript:;" class="external"><i class="fa fa-external-link"></i></a>
                                        <a href="javascript:;" class="view"><i class="fa fa-eye"></i></a>
                                        <a href="javascript:;" class="update"><i class="fa fa-pencil"></i></a>
                                        <a href="javascript:;" class="delete"><i class="fa fa-trash"></i></a> -->
                                    </td>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>John</td>
                                    <td>28-Jan-2018</td>
                                    <td>johncarter@mail.com</td>
                                    <td>28-Jan-2018</td>
                                    <td>
                                        <div class="check-status">
                                            <i class="fa fa-close red__color"></i>
                                        </div>
                                    </td>
                                    <td>Admin</td>
                                    <td class="scrolling__element">Admin</td>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>John</td>
                                    <td>28-Jan-2018</td>
                                    <td>johncarter@mail.com</td>
                                    <td>28-Jan-2018</td>
                                    <td>
                                        <div class="check-status">
                                            <i class="fa fa-check green__color"></i>
                                        </div>
                                    </td>
                                    <td>Admin</td>
                                    <td class="scrolling__element">Admin</td>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>John</td>
                                    <td>28-Jan-2018</td>
                                    <td>johncarter@mail.com</td>
                                    <td>28-Jan-2018</td>
                                    <td>
                                        <div class="check-status">
                                            <span class="badge badge--spins badge-success">
                                                <span class="title">Active</span> 
                                                <i class="fa fa-spin fa-spinner spinner"></i>
                                            </span>
                                        </div>
                                    </td>
                                    <td>Admin</td>
                                    <td class="scrolling__element no-padding">
                                        <div class="dropdown scrolling__element--dropdown">
                                            <a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><span class="icon fa fa-cog"></span>
                                                Action</a>
                                            <ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">
                                                <li><a href="javascript:void(0);" class="updatePlannerBoard"><i class="icon fa fa-pencil"></i>Edit</a></li>
                                                <li><a href="javascript:void(0);" class="copyPlannerBoard"><i class="icon fa fa-copy"></i>Duplicate</a></li>
                                                <li><a href="javascript:void(0);" class="deletePlannerBoard"><i class="icon fa fa-trash"></i>Delete</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- End table section -->
                
                <!-- Begin modal section -->
                <a href="#myModal" class="btn btn-lg btn-primary" data-toggle="modal">Launch Demo Modal</a>
                <div id="myModal" class="modal modal__wrapper fade">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                <h4 class="modal-title">Confirmation</h4>
                            </div>
                            <div class="modal-body">
                                <p>Do you want to save changes you made to document before closing?</p>
                                <p class="text-warning"><small>If you don't save, your changes will be lost.</small></p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary">Save changes</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End modal section -->
                <div class="clearfix"></div>
                <!-- Begin calendar view -->
                <div class="is__calendar">
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <div class="is__calendar-view">
                                <div class="is__calendar-view__header">
                                    <div class="is__calendar-view__header--ls">January, 2018</div>
                                    <div class="is__calendar-view__header--rs">
                                        <div class="is__calendar-view__header--rs--arrows">
                                            <span class="arrow-prev prev__month"><i class="fa fa-angle-left"></i></span>
                                            <span class="arrow-next next__month"><i class="fa fa-angle-right"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="is__calendar-view__scrollable">
                                    <div class="is__calendar-view__list">
                                        <div class="is__calendar-view__list--days">
                                            <ul>
                                                <li>Mon</li>
                                                <li>Tue</li>
                                                <li>Wed</li>
                                                <li>Thur</li>
                                                <li>Fri</li>
                                                <li>Sat</li>
                                                <li>Sun</li>
                                            </ul>
                                        </div>
                                        <div class="is__calendar-view__list--days-count">
                                            <ul>
                                                <li class="disabled"><a href="javascript:;"></a></li>
                                                <li class="disabled"><a href="javascript:;"></a></li>
                                                <li class="disabled"><a href="javascript:;"></a></li>
                                                <li class="disabled"><a href="javascript:;"></a></li>
                                                <li><a href="javascript:;">1</a></li>
                                                <li><a href="javascript:;">2</a></li>
                                                <li class="disabled"><a href="javascript:;">3</a></li>
                                                <li><a href="javascript:;">4</a></li>
                                                <li><a href="javascript:;">5 <span class="badge-area">Science</span></a></li>
                                                <li><a href="javascript:;">6</a></li>
                                                <li><a href="javascript:;">7</a></li>
                                                <li><a href="javascript:;">8 <span class="badge-area">Mathematics</span></a></li>
                                                <li><a href="javascript:;">9</a></li>
                                                <li class="disabled"><a href="javascript:;">10</a></li>
                                                <li><a href="javascript:;">11</a></li>
                                                <li><a href="javascript:;">12</a></li>
                                                <li><a href="javascript:;">13</a></li>
                                                <li><a href="javascript:;">14</a></li>
                                                <li><a href="javascript:;">15</a></li>
                                                <li><a href="javascript:;">16</a></li>
                                                <li class="disabled"><a href="javascript:;">17</a></li>
                                                <li><a href="javascript:;">18</a></li>
                                                <li><a href="javascript:;">19</a></li>
                                                <li><a href="javascript:;">20</a></li>
                                                <li><a href="javascript:;">21</a></li>
                                                <li><a href="javascript:;">22</a></li>
                                                <li><a href="javascript:;">23</a></li>
                                                <li class="disabled"><a href="javascript:;">24</a></li>
                                                <li><a href="javascript:;">25</a></li>
                                                <li><a href="javascript:;">26</a></li>
                                                <li><a href="javascript:;">27</a></li>
                                                <li><a href="javascript:;">28</a></li>
                                                <li><a href="javascript:;">29</a></li>
                                                <li><a href="javascript:;">30</a></li>
                                                <li class="disabled"><a href="javascript:;"></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="is__calendar-view">
                                <div class="is__calendar-view__header">
                                    <div class="is__calendar-view__header--ls">January, 2018</div>
                                    <div class="is__calendar-view__header--rs">
                                        <div class="is__calendar-view__header--rs--arrows">
                                            <span class="arrow-prev prev__month"><i class="fa fa-angle-left"></i></span>
                                            <span class="arrow-next next__month"><i class="fa fa-angle-right"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="is__calendar-view__scrollable">
                                    <div class="is__calendar-view__list">
                                        <div class="is__calendar-view__list--days">
                                            <ul>
                                                <li>Mon</li>
                                                <li>Tue</li>
                                                <li>Wed</li>
                                                <li>Thur</li>
                                                <li>Fri</li>
                                                <li>Sat</li>
                                                <li>Sun</li>
                                            </ul>
                                        </div>
                                        <div class="is__calendar-view__list--days-count">
                                            <ul>
                                                <li class="disabled"><a href="javascript:;"></a></li>
                                                <li class="disabled"><a href="javascript:;"></a></li>
                                                <li class="disabled"><a href="javascript:;"></a></li>
                                                <li class="disabled"><a href="javascript:;"></a></li>
                                                <li><a href="javascript:;">1</a></li>
                                                <li><a href="javascript:;">2</a></li>
                                                <li class="disabled"><a href="javascript:;">3</a></li>
                                                <li><a href="javascript:;">4</a></li>
                                                <li><a href="javascript:;">5 <span class="badge-area">Science</span></a></li>
                                                <li><a href="javascript:;">6</a></li>
                                                <li><a href="javascript:;">7</a></li>
                                                <li><a href="javascript:;">8 <span class="badge-area">Mathematics</span></a></li>
                                                <li><a href="javascript:;">9</a></li>
                                                <li class="disabled"><a href="javascript:;">10</a></li>
                                                <li><a href="javascript:;">11</a></li>
                                                <li><a href="javascript:;">12</a></li>
                                                <li><a href="javascript:;">13</a></li>
                                                <li><a href="javascript:;">14</a></li>
                                                <li><a href="javascript:;">15</a></li>
                                                <li><a href="javascript:;">16</a></li>
                                                <li class="disabled"><a href="javascript:;">17</a></li>
                                                <li><a href="javascript:;">18</a></li>
                                                <li><a href="javascript:;">19</a></li>
                                                <li><a href="javascript:;">20</a></li>
                                                <li><a href="javascript:;">21</a></li>
                                                <li><a href="javascript:;">22</a></li>
                                                <li><a href="javascript:;">23</a></li>
                                                <li class="disabled"><a href="javascript:;">24</a></li>
                                                <li><a href="javascript:;">25</a></li>
                                                <li><a href="javascript:;">26</a></li>
                                                <li><a href="javascript:;">27</a></li>
                                                <li><a href="javascript:;">28</a></li>
                                                <li><a href="javascript:;">29</a></li>
                                                <li><a href="javascript:;">30</a></li>
                                                <li class="disabled"><a href="javascript:;"></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End calendar view -->
                
                <!-- Begin review section -->
                <div class="is__review-container">
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Please Confirm The Details Entered By You: (Basic Details)</span> <a class="icon" href="javascript:;"><span class="fa fa-pencil"></span></a></div> 
                        <ul class="is__review-section__list">
                            <li>
                                <span class="is__review-section__list--field">Name of Candidate</span>
                                <span class="is__review-section__list--detail">Vivek Kumar Thakur</span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Father's Name</span>
                                <span class="is__review-section__list--detail">Sh. Kusheshwar Thakur</span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Mother's Name</span>
                                <span class="is__review-section__list--detail">Smt. Manju Devi</span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Guardian's / Institution's Name</span>
                                <span class="is__review-section__list--detail">Mongia Computer Institute</span>
                            </li>
                        </ul>
                        <div class="is__review-section--title"><span class="text">Four grid and vertical</span></div> 
                        <ul class="is__review-section__list">
                            <li class="fourth vertical">
                                <span class="is__review-section__list--field">Name of Candidate</span>
                                <span class="is__review-section__list--detail">Vivek Kumar Thakur</span>
                            </li>
                            <li class="fourth vertical">
                                <span class="is__review-section__list--field">Name of Candidate</span>
                                <span class="is__review-section__list--detail">Vivek Kumar Thakur</span>
                            </li>
                            <li class="fourth vertical">
                                <span class="is__review-section__list--field">Name of Candidate</span>
                                <span class="is__review-section__list--detail">Vivek Kumar Thakur</span>
                            </li>
                            <li class="fourth vertical">
                                <span class="is__review-section__list--field">Name of Candidate</span>
                                <span class="is__review-section__list--detail">Vivek Kumar Thakur</span>
                            </li>
                        </ul>
                        <div class="is__review-section--title"><span class="text">Review Image grid</span></div>
                        <ul class="is__review-section__img-wrap">
                            <li>
                                <figure>
                                    <img src="https://elevenews.com/wp-content/uploads/2018/03/jbareham_170504_1691_0020.0.0.jpg" alt="image">
                                </figure>
                                <div class="content-section">
                                    <div class="content-section--title">Identity Document</div>
                                    <div class="content-section--action">
                                        <a class="approve" href="javascript:;"><i class="fa fa-check"></i>Approve</a>
                                        <a class="reject" href="javascript:;"><i class="fa fa-close"></i>Reject</a>
                                    </div>
                                </div>
                            </li>
                            <li class="approved">
                                <figure>
                                    <img src="https://elevenews.com/wp-content/uploads/2018/03/jbareham_170504_1691_0020.0.0.jpg" alt="image">
                                </figure>
                                <div class="content-section">
                                    <div class="content-section--title">Identity Document</div>
                                    <div class="content-section--action">
                                        <a class="approve" href="javascript:;"><i class="fa fa-check"></i>Approved</a>
                                    </div>
                                </div>
                            </li>
                            <li class="re-approved">
                                <figure>
                                    <img src="https://elevenews.com/wp-content/uploads/2018/03/jbareham_170504_1691_0020.0.0.jpg" alt="image">
                                </figure>
                                <div class="content-section">
                                    <div class="content-section--title">Identity Document</div>
                                    <div class="content-section--action">
                                        <a class="approve" href="javascript:;"><i class="fa fa-check"></i>Approve</a>
                                        <a class="reject" href="javascript:;"><i class="fa fa-close"></i>Reject</a>
                                    </div>
                                </div>
                            </li>
                            <li class="rejected">
                                <figure>
                                    <img src="https://elevenews.com/wp-content/uploads/2018/03/jbareham_170504_1691_0020.0.0.jpg" alt="image">
                                </figure>
                                <div class="content-section">
                                    <div class="content-section--title">Identity Document</div>
                                    <div class="content-section--action">
                                        <a class="approve" href="javascript:;"><i class="fa fa-check"></i>Approved</a>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <figure>
                                    <img src="https://elevenews.com/wp-content/uploads/2018/03/jbareham_170504_1691_0020.0.0.jpg" alt="image">
                                </figure>
                                <div class="content-section">
                                    <div class="content-section--title">Identity Document</div>
                                    <div class="content-section--action">
                                        <a class="approve" href="javascript:;"><i class="fa fa-check"></i>Approve</a>
                                        <a class="reject" href="javascript:;"><i class="fa fa-close"></i>Reject</a>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <figure>
                                    <img src="https://elevenews.com/wp-content/uploads/2018/03/jbareham_170504_1691_0020.0.0.jpg" alt="image">
                                </figure>
                                <div class="content-section">
                                    <div class="content-section--title">Identity Document</div>
                                    <div class="content-section--action">
                                        <a class="approve" href="javascript:;"><i class="fa fa-check"></i>Approved</a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- End review section -->
            </div>
        </div>
    </div>
</div>