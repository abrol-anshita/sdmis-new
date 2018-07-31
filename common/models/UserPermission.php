<?php
namespace common\models;

use Yii;
use common\models\base\UserPermission as BaseUserPermission;
/**
 * Description of UserPermission
 *
 * @author Pawan Kumar
 */
class UserPermission extends BaseUserPermission
{
    public static function primaryKey()
    {
        return ['user_id', 'permission_name'];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select(self::tableName() . '.*');
        }

        if (isset($params['userId'])) {
            $modelAQ->andWhere(self::tableName() . '.user_id =:userId', [':userId' => $params['userId']]);
        }
        
        if (isset($params['permissionName'])) {
            $modelAQ->andWhere(self::tableName() . '.permission_name =:permissionName', [':permissionName' => $params['permissionName']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByUserId($userId, $params =[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['userId' => $userId], $params));
    }
    
    public function saveUserPermission($userId, $permissionId)
    {
        try {
            $model = new UserPermission;
            $model->isNewRecord = TRUE;
            $model->user_id = $userId;
            $model->permission_name = $permissionId;
            $model->save();
        }
        catch (Exception $ex) {
            throw $ex;
        }
        return $model;
    }

}
