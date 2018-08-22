<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace frontend\modules\admin\controllers\common;

use Yii;
use common\models\caching\ModelCache;
use common\models\MessageTemplate;
/**
 * Description of MessageController
 *
 * @author Pawan Kumar
 */
class MessageController extends \frontend\modules\admin\controllers\AdminController
{
    public function actionLoadTemplate()
    {
        $params = [
            'selectCols' => 'id, template',
            'resultCount' => ModelCache::RETURN_ALL
        ];
        $success = 0;
        $messageModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_DOC_REASON, $params);
        if ($messageModel !== NULL) {
            $success = 1;
        }

        $template = $this->renderPartial('/common/message/partials/_message-template.php', ['messages' => $messageModel]);
        return \components\Helper::outputJsonResponse(['success' => $success, 'template' => $template]);
    }

}
