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
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => [ 'auth_token', 'imei', 'email', 'firstname', 'lastname']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'auth_token' => 'cleanEncodeUTF8',
                        'imei' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'firstname' => 'cleanEncodeUTF8',
                        'lastname' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'auth_token' => 'cleanEncodeUTF8',
                        'imei' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'firstname' => 'cleanEncodeUTF8',
                        'lastname' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }
    
    /** 
     ** @inheritdoc
     */
    public function rules()
    {
        $RequiredRules = [
            [['public_exam_center_code', 'imei', 'firstname'], 'required']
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
            $modelAQ->andWhere($tableName.'.public_exam_center_code =:examCenterCode', [':examCenterCode' => $params['examCenterCode']]);
        }
        
        if (isset($params['imeiNo'])) {
            $modelAQ->andWhere($tableName.'.imei =:imeiNo', [':imeiNo' => $params['imeiNo']]);
        }
        
        if (isset($params['authToken'])) {
            $modelAQ->andWhere($tableName.'.auth_token =:authToken', [':authToken' => $params['authToken']]);
        }
        
        if (isset($params['email'])) {
            $modelAQ->andWhere($tableName.'.email =:email', [':email' => $params['email']]);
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
    
    public static function findByImeiNo($imeiNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['imeiNo' => $imeiNo], $params));
    }
    
    public static function findByAuthToken($authToken, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['authToken' => $authToken], $params));
    }
    
    public function saveData($data)
    {
        try {
            $this->setAttributes($data);
            $this->auth_token_expiry_at = time() + Yii::$app->params['exam.center.login.time'];
            $this->auth_token = Yii::$app->security->generateRandomString() . '_' . $this->auth_token_expiry_at;
            $this->login_time = time();
            $this->exam_year = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_3CODE);
            $this->exam_month = Block::getActiveBlock(Stream::STREAM_3CODE);
            if ($this->save()) {
                return $this;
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
    public static function isTokenValid($tokenTimestamp)
    {
        if (empty($tokenTimestamp)) {
            return false;
        }
        
        return ((int)$tokenTimestamp >= time()) ? TRUE : FALSE;
    }
    
    
}
