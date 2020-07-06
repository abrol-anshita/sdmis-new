<?php

namespace common\models;

use Yii;
use common\models\base\PublicSubExamCenter as BasePublicSubExamCenter;

/**
 * Description of PublicSubExamCenter
 *
 * @author Pawan Kumar
 */
class PublicSubExamCenter extends BasePublicSubExamCenter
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['code']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'code' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'code' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }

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

        if (isset($params['code'])) {
            $modelAQ->andWhere($tableName . '.code =:code', [':code' => $params['code']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['publicExamCenterId'])) {
            $modelAQ->andWhere($tableName . '.public_exam_center_id =:publicExamCenterId', [':publicExamCenterId' => $params['publicExamCenterId']]);
        }
        
        if (isset($params['joinPublicExamCenter'])) {
            $modelAQ->{$params['joinPublicExamCenter']}('public_exam_center', 'public_exam_center.id = public_sub_exam_center.public_exam_center_id');
            
            if (isset($params['regionalCode'])) {
                $modelAQ->andWhere('public_exam_center.regional_code =:regionalCode', [':regionalCode' => $params['regionalCode']]);
            }
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByPublicExamCenterCode($publicExamCenterId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['publicExamCenterId' => $publicExamCenterId], $params));
    }
    
    public static function getCountByPublicExamCenterId($publicExamCenterId, $params = [])
    {
        $queryParams['countOnly'] = true;
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['publicExamCenterId' => $publicExamCenterId], $params, $queryParams));
    }
    
    /**
     * get sub exam-center drop-down
     * @param type $params
     * @return type
     */
    public static function getExamCenterCodeDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'public_sub_exam_center.code', 'public_exam_center.name'
            ],
            'joinPublicExamCenter' => 'innerJoin',
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ];

        $examCenterModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($examCenterModel !== NULL) {
            foreach ($examCenterModel as $examCenter) {
                $list[$examCenter['code']] = $examCenter['code'] . ' - ' . $examCenter['name'];
            }
        }
        
        return $list;
    }

}
