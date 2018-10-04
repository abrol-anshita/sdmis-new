<?php

namespace common\models;

use Yii;
use common\models\base\PublicExamCenterFaculty as BasePublicExamCenterFaculty;

class PublicExamCenterFaculty extends BasePublicExamCenterFaculty
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                ],
            ]
        ];
    }
    
    /** 
     ** @inheritdoc
     */
    public function rules()
    {
        $RequiredRules = [
            [['exam_center_code', 'mobile_no', 'firstname'], 'required']
        ];
        return \yii\helpers\ArrayHelper::merge(parent::rules(), $RequiredRules);
    }
    
    public function beforeSave($insert) {
        
        return parent::beforeSave($insert);
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName.'.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['examCenterCode'])) {
            $modelAQ->andWhere($tableName.'.exam_center_code =:examCenterCode', [':examCenterCode' => $params['examCenterCode']]);
        }
        
        if (isset($params['examCenterCode'])) {
            $modelAQ->andWhere($tableName.'.exam_center_code =:examCenterCode', [':examCenterCode' => $params['examCenterCode']]);
        }
        
        if (isset($params['mobileNo'])) {
            $modelAQ->andWhere($tableName.'.mobile_no =:mobileNo', [':mobileNo' => $params['mobileNo']]);
        }
        
        if (isset($params['authToken'])) {
            $modelAQ->andWhere($tableName.'.auth_token =:authToken', [':authToken' => $params['authToken']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByExamCenterCode($examCenterCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['examCenterCode' => $examCenterCode], $params));
    }
    
    public static function findByMobileNo($mobileNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['mobileNo' => $mobileNo], $params));
    }
    
    public static function findByAuthToken($authToken, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['authToken' => $authToken], $params));
    }
    
    public function saveData($data)
    {
        try {
            
            $model = new PublicExamCenterFaculty;
            $model->isNewRecord = TRUE;
            $model->setAttributes($data);
            $model->auth_token_expiry_at = time() + Yii::$app->params['exam.center.login.time'];
            $model->auth_token = Yii::$app->security->generateRandomString() . '_' . $model->auth_token_expiry_at;
            $model->login_time = time();
            if ($model->save()) {
                return $model;
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return FALSE;
    }

    /**
     * Finds out if token is valid
     *
     * @param string $token login token
     * @return bool
     */
    public static function isTokenValid($token)
    {
        if (empty($token)) {
            return false;
        }

        $timestamp = (int) substr($token, strrpos($token, '_') + 1);
        return $timestamp >= time();
    }
    
    
}
