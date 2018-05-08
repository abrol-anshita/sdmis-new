<?php

namespace common\models;

use Yii;
use common\models\base\ListType as BaseListType;

/**
 * Description of ListType
 *
 * @author Pawan Kumar
 */
class ListType extends BaseListType
{
    CONST ANNUAL_FAMILY_INCOME = 'ANNUAL_FAMILY_INCOME';
    CONST CATEGORY = 'CATEGORY';
    CONST DISABILITY = 'DISABILITY';
    CONST DISADVANTAGED_GROUP = 'DISADVANTAGED_GROUP';
    CONST ECONOMICALLY_BACKWORDS = 'ECONOMICALLY_BACKWORD';
    CONST EDUCATIONAL_QUALIFICATION = 'EDUCATIONAL_QUALIFICATION';
    CONST EMPLOYMENT = 'EMPLOYMENT';
    CONST CURRICULAR = 'CURRICULAR';
    CONST GEOGRAPHICAL_AREA = 'GEOGRAPHICAL_AREA';
    CONST MOTHER_TONUGE = 'MOTHER_TONUGE';
    CONST NATIONALITY = 'NATIONALITY';
    CONST RELIGION = 'RELIGION';
    CONST RESIDENCE_PLACE = 'RESIDENCE_PLACE';
    CONST PASSING_YEAR = 'PASSING_YEAR';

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
            $modelAQ->select('list_type.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere('list_type.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere('list_type.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['type'])) {
            $modelAQ->andWhere('list_type.type =:type', [':type' => $params['type']]);
        }

        if (isset($params['status'])) {
            $modelAQ->andWhere('list_type.is_active = :status', [':status' => $params['status']]);
        }

        if (isset($params['isDeleted'])) {
            $modelAQ->andWhere('list_type.is_deleted = :isDeleted', [':isDeleted' => $params['isDeleted']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByListType($type, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['type' => $type], $params));
    }
    
    public static function getTypeList()
    {
        return [
            self::ANNUAL_FAMILY_INCOME => 'Annual Family Income',
            self::CATEGORY => 'Category',
            self::DISABILITY => 'Disability',
            self::DISADVANTAGED_GROUP => 'Disadvantaged Group',
            self::ECONOMICALLY_BACKWORDS => 'Economically Backwords',
            self::EDUCATIONAL_QUALIFICATION => 'Educational Qualification',
            self::EMPLOYMENT => 'Employment',
            self::GEOGRAPHICAL_AREA => 'Geographical Area',
            self::MOTHER_TONUGE => 'Mother Tonuge',
            self::NATIONALITY => 'Nationality',
            self::RELIGION => 'Religion',
            self::RESIDENCE_PLACE => 'Residence Place',
            self::PASSING_YEAR => 'Passing Year'
        ];
    }

}
