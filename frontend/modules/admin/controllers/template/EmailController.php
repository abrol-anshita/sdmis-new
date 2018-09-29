<?php

namespace frontend\modules\admin\controllers\template;

/**
 * Description of EmailController
 *
 * @author Pawan Kumar
 */
class EmailController extends \frontend\modules\admin\controllers\common\TemplateController
{
    public $type = \common\models\MessageTemplate::TEMPLATE_EMAIL;
}
