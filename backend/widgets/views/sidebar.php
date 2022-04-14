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
            <li class=" <?= $active ?> <?= (isset($item['children']) && !empty($item['children'])) ? 'adm-c-sideBar__navigation__list dropdown js-sidebarList' : 'adm-c-sideBar__navigation__list' ?>">
                <a href="<?= $item['url'] ?>" target="<?= (isset($item['target'])) ? $item['target'] : '_self'?>" class="adm-c-sideBar__navigation__item <?= (isset($item['children']) && !empty($item['children'])) ? 'js-sidebarItem' : '' ?>">
                    <i class="<?= $item['icon'] ?>"></i>
                    <span class="adm-c-sideBar__navigation__item-text"><?= $item['name'] ?></span>
                </a>
                <?php if (isset($item['children'])): ?>
                    <ul class="sub-dropdown">
                        <?php foreach ($item['children'] as $child): ?>

                            <li class="sub-dropdown__list  ">
                                <a href="<?= $child['url'] ?>" target="<?= (isset($child['target'])) ? $child['target'] : '_self'?>" class="sub-dropdown__item">
                                  
                                    <span class="adm-c-sideBar__navigation__item-icon"><?= $child['name'] ?></span>
                                </a>
                            </li>

                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>