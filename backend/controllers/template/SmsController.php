<?php

namespace backend\controllers\template;

/**
 * Description of SmsController
 *
 * @author Pawan Kumar
 */
class SmsController extends \backend\controllers\common\TemplateController
{
    public $type = \common\models\MessageTemplate::TEMPLATE_SMS;
}
