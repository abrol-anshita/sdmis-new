<div class="page__sidebar-standaloneNav">
    <ul class="page__sidebar-standaloneNav-listing">
        <?php foreach ($menu as $item): ?>
            <?php
            $active = '';
            $url = \yii\helpers\Url::to([Yii::$app->controller->id . '/' . Yii::$app->controller->action->id]);
            if ($url == $item['url']) {
                $active = 'active';
            }
            ?>
            <li class=" <?= $active ?> <?= (isset($item['children'])) ? 'sub-children' : '' ?>">
                <a href="<?= $item['url'] ?>" target="<?= (isset($item['target'])) ? $item['target'] : '_self'?>">
                    <i class="<?= $item['icon'] ?>"></i>
                    <span class="title"><?= $item['name'] ?></span>
                </a>
                <?php if (isset($item['children'])): ?>
                    <ul class="sub-nav">
                        <?php foreach ($item['children'] as $child): ?>

                            <li>
                                <a href="<?= $child['url'] ?>" target="<?= (isset($child['target'])) ? $child['target'] : '_self'?>">
                                    <i class="<?= $child['icon'] ?>"></i>
                                    <span class="title"><?= $child['name'] ?></span>
                                </a>
                            </li>

                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>