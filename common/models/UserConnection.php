<?php

namespace common\models;

use Yii;
use common\models\base\UserConnection as BaseUserConnection;
/**
 * Description of UserConnection
 *
 * @author Pawan Kumar
 */
class UserConnection extends BaseUserConnection
{
    public function saveConnection($data)
    {
        try {

            $model = new UserConnection;
            $model->isNewRecord = TRUE;
            $model->setAttributes($data);
            if ($model->save()) {
                return TRUE;
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return FALSE;
    }
}
