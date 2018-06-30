<div class="page__bar">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="section">
                    <h2 class="section__heading"><?= $this->title ?></h2>
                    <?php if (isset($backUrl)): ?>
                        <a href="<?= $backUrl ?>" class="button blue small"><i class="fa fa-caret-left"></i>Back</a>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>