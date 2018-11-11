<?php

namespace backend\controllers\template;

/**
 * Description of EmailController
 *
 * @author Pawan Kumar
 */
class EmailController extends \backend\controllers\common\TemplateController
{
    public $type = \common\models\MessageTemplate::TEMPLATE_EMAIL;
}
