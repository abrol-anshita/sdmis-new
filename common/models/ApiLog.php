<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\models;

use Yii;
use common\models\base\ApiLog as BaseApiLog;
/**
 * Description of ApiLog
 *
 * @author Jasbeer Singh
 */
class ApiLog extends BaseApiLog
{
    const TYPE_ABC = 'ABC';
    const TYPE_ULLAS = 'ULLAS';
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
                'attributes' => ['id','student_id','type','endpoint','request','response']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'id' => 'cleanEncodeUTF8',
                        'student_id' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'endpoint' => 'cleanEncodeUTF8',
                        'request' => 'cleanEncodeUTF8',
                        'response' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'id' => 'cleanEncodeUTF8',
                        'student_id' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'endpoint' => 'cleanEncodeUTF8',
                        'request' => 'cleanEncodeUTF8',
                        'response' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }
//    public function rules()
//    {
//        $parentRules = parent::rules();
//        
//        $parentRules[] = ['code', 'string', 'max' => 9];
//        
//        return $parentRules;
//    }
      
    public function attributeLabels()
    {
        $baseAttr = parent::attributeLabels();
        $myArrs = [
            'country_code' => 'Country',
            'name' => 'State Name',
            'code' => 'State Code',
        ];
        return \yii\helpers\ArrayHelper::merge($baseAttr, $myArrs);
    }
    
    public function beforeSave($insert)
    {
        return parent::beforeSave($insert);
    }
    
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select('api_log.*');
        }

         if (isset($params['studentId'])) {
            $modelAQ->andWhere('api_log.student_id = :studentId', [':studentId' => $params['studentId']]);
        }
        
        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
}
