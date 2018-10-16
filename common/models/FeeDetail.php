<?php

namespace common\models;

use Yii;
use common\models\base\FeeDetail as BaseFeeDetail;

/**
 * This is the model class for table "fee_detail".
 *
 * @property int $id
 * @property int $fee_id
 * @property string $fee_type_id
 * @property double $amount
 * @property int $is_active
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property Fees $fee
 */
class FeeDetail extends BaseFeeDetail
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
            $modelAQ->select($tableName.'.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['feeId'])) {
            $modelAQ->andWhere($tableName.'.fee_id =:feeId', [':feeId' => $params['feeId']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByFeeId($feeId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['feeId' => $feeId], $params));
    }
    
    public static function getFeeType()
    {
        return [ 
            'gen_category_male_fee' => 'Registration Fee', 
            'gen_category_female_fee' => 'Registration Fee', 
            'exempted_category_fee' => 'Registration Fee', 
            'gen_category_male_fee_additional_subject' => 'Additional Subject Fee', 
            'gen_category_female_fee_addtional_subject' => 'Additional Subject Fee', 
            'extemped_category_fee_additional_subject' => 'Additional Subject Fee', 
            'toc_fee_per_subject' => 'TOC fee ', 
            'part_admission_registration_fee_per_subject' => 'Part admission registration fees ', 
            'cost_of_course_material_per_subject' => 'Cost of course material ', 
            'application_form_fee' => 'Application form fees', 
            'late_fee' => 'Late fees',
            'registration_fee_per_subject' => 'Registration fees ',
            'exam_fee_per_subject' => 'Exam fees ',
            'additional_fee_per_subject' => 'Additional/Change of subject fees',
            'practical_fee_per_subject' => 'Practical fees '
        ];
    }
    
    public static function getEServiceFeeType()
    {
        return [ 
            'add_subject' => 'Add Subject', 
            'change_subject' => 'Change Subject', 
            'add_toc' => 'Add TOC', 
            'application_form_fee' => 'Application form fees',
            'postal_fee' => 'Postal fees',
            'duplicate_document' => 'Duplicate Document',
            'correction_fee' => 'Correction'
        ];
    }
}
