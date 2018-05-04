<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\models;

use Yii;
use common\models\base\Cms as BaseCms;
/**
 * Description of Cms
 *
 * @author Pawan Kumar
 */
class Cms extends BaseCms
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select('cms.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere('cms.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere('cms.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['status'])) {
            $modelAQ->andWhere('cms.is_active = :status', [':status' => $params['status']]);
        }

        if (isset($params['isDeleted'])) {
            $modelAQ->andWhere('cms.is_deleted = :isDeleted', [':isDeleted' => $params['isDeleted']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }

}
