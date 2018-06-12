<div class="is__steps">
    <ul>
        <?php if(empty(Yii::$app->student->identity->guid)) { ?>
            <li class="<?= !empty($filled_state) ? 'completed' : 'selected' ?>">
                <a href="index">
                    <span class="is__steps--icon"><i class="fa fa-map-marker"></i></span>
                    <span class="is__steps--title">Choose State/UT</span>
                    <span class="is__steps--abbr">CS</span>
                </a>
            </li>
        <?php } ?>
        <li class="<?= !empty($filled_basic) ? 'completed' : 'selected' ?>">
            <a href="basic-detail">
                <span class="is__steps--icon"><i class="fa fa-files-o"></i></span>
                <span class="is__steps--title">Basic Details</span>
                <span class="is__steps--abbr">BD</span>
            </a>
        </li>
        <li class="<?= !empty($filled_optional) ? 'completed' : 'selected' ?>">
            <a href="optional-detail">
                <span class="is__steps--icon"><i class="fa fa-columns"></i></span>
                <span class="is__steps--title">Optional Details</span>
                <span class="is__steps--abbr">OD</span>
            </a>
        </li>
        <li class="<?= !empty($filled_subject) ? 'completed' : 'selected' ?>">
            <a href="subject">
                <span class="is__steps--icon"><i class="fa fa-book"></i></span>
                <span class="is__steps--title">Subjects</span>
                <span class="is__steps--abbr">SUB</span>
            </a>
        </li>
        <li class="">
            <a href="exam-center">
                <span class="is__steps--icon"><i class="fa fa-bank"></i></span>
                <span class="is__steps--title">Exam Centers</span>
                <span class="is__steps--abbr">EC</span>
            </a>
        </li>
        <li class="">
            <a href="review">
                <span class="is__steps--icon"><i class="fa fa-eye"></i></span>
                <span class="is__steps--title">Review</span>
                <span class="is__steps--abbr">RV</span>
            </a>
        </li>
    </ul>
</div>
