<?php

namespace frontend\modules\admin\controllers\template;

/**
 * Description of SmsController
 *
 * @author Pawan Kumar
 */
class SmsController extends \frontend\modules\admin\controllers\common\TemplateController
{
    public $type = \common\models\MessageTemplate::TEMPLATE_SMS;
}
