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
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['userId'])) {
            $modelAQ->andWhere($tableName . '.user_id =:userId', [':userId' => $params['userId']]);
        }

        if (isset($params['regionalCode'])) {
            $modelAQ->andWhere($tableName . '.regional_code =:regionalCode', [':regionalCode' => $params['regionalCode']]);
        }

        if (isset($params['examCenterCode'])) {
            $modelAQ->andWhere($tableName . '.exam_center_code =:examCenterCode', [':examCenterCode' => $params['examCenterCode']]);
        }
        
        if (isset($params['publicExamCenterCode'])) {
            $modelAQ->andWhere($tableName . '.public_exam_center_code =:publicExamCenterCode', [':publicExamCenterCode' => $params['publicExamCenterCode']]);
        }
        
        if (isset($params['notNullExamCenterCode'])) {
            $modelAQ->andWhere($tableName . '.exam_center_code IS NOT NULL');
        }

        if (isset($params['notNullRegionalCode'])) {
            $modelAQ->andWhere($tableName . '.regional_code IS NOT NULL');
        }
        
        if (isset($params['nullExamCenterCode'])) {
            $modelAQ->andWhere($tableName . '.exam_center_code IS NULL');
        }

        if (isset($params['studyCenterId'])) {
            $modelAQ->andWhere($tableName . '.study_center_id =:studyCenterId', [':studyCenterId' => $params['studyCenterId']]);
        }
        
        if (isset($params['notNullstudyCenterId'])) {
            $modelAQ->andWhere($tableName . '.study_center_id IS NOT NULL');
        }

        $rawSQL = $modelAQ->createCommand()->getRawSql();

        if ($rawSQL == 'SELECT `user_connection`.* FROM `user_connection`') {
            throw new \components\exceptions\AppException('UserConnection Model parameter empty case.');
        }

        
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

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

    public static function findByUserId($userId, $params=[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['userId' => $userId], $params));
    }
    
    public static function findByStudyCenterId($studyCenterId, $params=[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCenterId' => $studyCenterId], $params));
    }
}
