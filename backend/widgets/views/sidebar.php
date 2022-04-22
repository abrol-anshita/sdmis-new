<div class="adm-c-sideBar__navigation withScroll">
    <ul class="adm-c-sideBar__navigation__grid">
        <?php foreach ($menu as $item): ?>
            <?php
            $active = '';
            $url = \yii\helpers\Url::to([Yii::$app->controller->id . '/' . Yii::$app->controller->action->id]);
            if ($url == $item['url']) {
                $active = 'active';
            }
            ?>
            <li class="adm-c-sideBar__navigation__list <?= $active ?> <?= (isset($item['children'])) ? 'dropdown js-sidebarList' : '' ?>">
                <a class="adm-c-sideBar__navigation__item <?= (isset($item['children'])) ? 'js-sidebarItem' : '' ?>" href="<?= $item['url'] ?>" target="<?= (isset($item['target'])) ? $item['target'] : '_self'?>">
                    <span class="adm-c-sideBar__navigation__item-icon">
                        <i class="<?= $item['icon'] ?>"></i>
                    </span>
                    <span class="adm-c-sideBar__navigation__item-text"><?= $item['name'] ?></span>
                </a>
                <?php if (isset($item['children'])): ?>
                    <ul class="sub-dropdown">
                        <?php foreach ($item['children'] as $child): ?>

                            <li class="sub-dropdown__list">
                                <a class="sub-dropdown__item" href="<?= $child['url'] ?>" target="<?= (isset($child['target'])) ? $child['target'] : '_self'?>">
                                    <?= $child['name'] ?>
                                </a>
                            </li>

                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>