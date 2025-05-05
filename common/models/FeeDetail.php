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
    const GEN_CATEGORY_MALE_FEE = 1;
    const GEN_CATEGORY_FEMALE_FEE = 2;
    const EXEMPTED_CATEGORY_FEE = 3;
    const GEN_CATEGORY_MALE_FEE_ADDITIONAL_SUBJECT = 4;
    const GEN_CATEGORY_FEMALE_FEE_ADDITIONAL_SUBJECT = 5;
    const EXEMPTED_CATEGORY_FEE_ADDITIONAL_SUBJECT = 6;
    const TOC_FEE_PER_SUBJECT = 7;
    const PART_ADMISSION_REGISTRATION_FEE_PER_SUBJECT = 8;
    const COST_OF_COURSE_MATERIAL_PER_SUBJECT = 9;
    const APPLICATION_FORM_FEE = 10;
    const LATE_FEE = 11;
    const REGISTRATION_FEE_PER_SUBJECT = 12;
    const EXAM_FEE_PER_SUBJECT = 13;
    const ADDITIONAL_FEE_PER_SUBJECT = 14;
    const PRACTICAL_FEE_PER_SUBJECT = 15;
    const POSTAL_FEE = 16;
    const DUPLICATE_DOCUMENT = 17;
    const CORRECTION_FEE = 18;
    const CHANGE_FEE = 19;
    const ADD_SUBJECT = 20;
    const CHANGE_SUBJECT = 21;
    const ADD_TOC = 22;
    const CHANGE_PHOTOGRAPH = 23;
    const CHANGE_EXAMC_ENTER = 24;
    const CHANGE_CATEGORY_FEE = 25;
    const CHANGE_DISABILITY_FEE = 26;
    const CHANGE_GENDER_FEE = 27;
    const CHANGE_STUDY_CENTER = 28;
    const PUBLIC_EXAM_FEE_PER_SUBJECT = 29;
    const PUBLIC_EXAM_PRACTICAL_FEE_PER_SUBJECT = 30;
    const PUBLIC_EXAM_LATE_FEE = 31;
    const TMA_FEE_PER_SUBJECT = 32;
    
    const DUPLICATE_IDCARD = 32;
    const CHANGE_PERMANENT_ADDRESS = 33;
    const CHANGE_CORRESPONDENCE_ADDRESS = 34;
    const DIVYANG_FEE = 35;
    const CHANGE_DETAIL_FEE = 37;
    const CHANGE_BOARD_FEE = 38;
    const TRANSCRIPT_FEE = 39;
    const CHANGE_MOBILE_NUMBER = 40;
    const TOC_LATE_FEE = 41;
     
    const PUBLIC_EXAM_LATE_FEE_PER_SUBJECT = 150;
    const PUBLIC_EXAM_LATE_FEE_PER_SUBJECT_FOREIGN = 10;
    const PUBLIC_EXAM_LATE_FEE_CONSOLIDATED = 1600;
    const PUBLIC_EXAM_LATE_FEE_CONSOLIDATED_FOREIGN = 250;
    const PUBLIC_EXAM_LATE_FEE_DAYS = 10;
    
    const PUBLIC_EXAM_RECHECK_FEE_PER_SUBJECT = 400;
    const PUBLIC_EXAM_REVAL_FEE_PER_SUBJECT = 1000;
    
    const PUBLIC_EXAM_RECHECK_FEE_FOREIGN = 40;
    const PUBLIC_EXAM_REVAL_FEE_FOREIGN = 80;
    const ONLINE_PROCESSING_FEE_FOREIGN = 5;
    
    const ONDEMAND_RECHECK_FEE_PER_SUBJECT = 400;
    const ONDEMAND_EXAM_REVAL_FEE_PER_SUBJECT = 1200;
    
    const TMA_FEE_AMOUNT_PER_SUBJECT = 1500;
    const ONLINE_PROCESSING_FEE = 70;
    
    const CHANGE_DETAIL_FEE_AMOUNT = 700;
    const LEVEL_A_FEE_AMOUNT = 300;
    const LEVEL_B_FEE_AMOUNT = 500;
    const LEVEL_C_FEE_AMOUNT = 800;
    const CHANGE_EXAM_CENTER_FEE = 1500;
    
    const PUBLIC_EXAM_FEE = 250;
    const PUBLIC_EXAM_PRACTICAL_FEE = 120;
    const CHANGE_SIGNATURE = 42;

    const TYPE_VIRTUAL_GEN_MALE = 43;
    const TYPE_VIRTUAL_ALL = 44;
    
    const AMOUNT_VIRTUAL_GEN_MALE = 1500;
    const AMOUNT_VIRTUAL_ALL = 500;

    const TYPE_OOSC_REGISTRATION_FEE = 45;

    const RE_UPLOAD_TMA = 46;
    const REMOVE_TOC = 48;
    const CHANGE_COURSE = 49;
    const CHANGE_PART_ADMISSION = 51;
    const RESULT_CORRECTION_FEE = 52;
    const TYPE_AGNIVEER_REGISTRATION_FEE = 53;
    const REMOVE_SUBJECT = 54;
    //recheck : 300 : reval - 800
    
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
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['fee_type_id','fee_id','amount','no_of_days','display_order']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'fee_type_id' => 'cleanEncodeUTF8',
                        'fee_id' => 'cleanEncodeUTF8',
                        'amount' => 'cleanEncodeUTF8',
                        'no_of_days' => 'cleanEncodeUTF8',
                        'display_order' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'fee_type_id' => 'cleanEncodeUTF8',
                        'fee_id' => 'cleanEncodeUTF8',
                        'amount' => 'cleanEncodeUTF8',
                        'no_of_days' => 'cleanEncodeUTF8',
                        'display_order' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }
    
    public function rules()
    {
        $parentRules = parent::rules();
        
        $rules = [
            ['no_of_days', 'required', 'when' => function ($model) {
                return $model->fee_type == self::LATE_FEE;
            }, 'whenClient' => "function (attribute, value) {
                return $('#feedetail-fee_type').val() == '11';
                }"
            ],

            ['amount', 'validateAmount', 'when' => function ($model) {
                return $model->fee_type == self::LATE_FEE;
            }, 'whenClient' => "function (attribute, value) {
                return $('#feedetail-fee_type').val() == '11';
                }"
            ],

            [['fee_type', 'fee_id'], 'unique', 
                'targetAttribute' => ['fee_type', 'fee_id'], 
                'comboNotUnique' => 'You have already entered this fee type',
                'when' => function($model){
                    return $model->fee_type != self::LATE_FEE;
                }, 'whenClient' => "function (attribute, value) {
                    return $('#feedetail-fee_type').val() != '11';
                }"
            ],
        ];
        return \yii\helpers\ArrayHelper::merge($parentRules, $rules);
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
        
        if (isset($params['feeTypeId'])) {
            $modelAQ->andWhere($tableName.'.fee_type_id =:feeTypeId', [':feeTypeId' => $params['feeTypeId']]);
        }
        
        if (isset($params['joinFee'])) {
            $modelAQ->innerJoin('fee', 'fee_detail.fee_id = fee.id');
            $modelAQ->andWhere('fee_detail.with_effect_date <=:withEffectDate', [':withEffectDate' => date('Y-m-d')]);
            $modelAQ->orderBy('fee_detail.with_effect_date desc');
        }

        // echo $modelAQ->createCommand()->getRawSql();die;

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public function validateAmount()
    {
        $feeDetails = self::find()
                ->where('fee_id =:feeId',[':feeId' => $this->fee_id])
                ->andWhere('fee_type_id =:feeTypeId',[':feeTypeId' => $this->fee_type_id])
                ->all();
        foreach ($feeDetails as $key => $value) {
            if($this->no_of_days >= $value->no_of_days){
                if($this->amount <=  $value->amount){
                    $this->addError('amount','Please enter correct amount');
                }
            }
            if($this->no_of_days <= $value->no_of_days){
                if($this->amount >=  $value->amount){
                    $this->addError('amount','Please enter correct amount');
                }
            }
        }
        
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
            self::GEN_CATEGORY_MALE_FEE => 'Registration Fee', 
            self::GEN_CATEGORY_FEMALE_FEE => 'Registration Fee', 
            self::EXEMPTED_CATEGORY_FEE => 'Registration Fee', 
            self::GEN_CATEGORY_MALE_FEE_ADDITIONAL_SUBJECT => 'Additional Subject Fee', 
            self::GEN_CATEGORY_FEMALE_FEE_ADDITIONAL_SUBJECT => 'Additional Subject Fee', 
            self::EXEMPTED_CATEGORY_FEE_ADDITIONAL_SUBJECT => 'Additional Subject Fee', 
            self::TOC_FEE_PER_SUBJECT => 'TOC fee', 
            self::PART_ADMISSION_REGISTRATION_FEE_PER_SUBJECT => 'Part admission registration fees', 
            self::COST_OF_COURSE_MATERIAL_PER_SUBJECT => 'Cost of course material', 
            self::APPLICATION_FORM_FEE => 'Application form fees', 
            self::LATE_FEE => 'Late fees',
            self::REGISTRATION_FEE_PER_SUBJECT => 'Registration fees',
            self::EXAM_FEE_PER_SUBJECT => 'Exam fees',
            self::ADDITIONAL_FEE_PER_SUBJECT => 'Additional/Change of subject fees',
            self::PRACTICAL_FEE_PER_SUBJECT => 'Practical fees',
            self::CHANGE_EXAMC_ENTER => 'Change of exam center',
            self::PUBLIC_EXAM_FEE_PER_SUBJECT => 'Public Exam fees',
            self::PUBLIC_EXAM_PRACTICAL_FEE_PER_SUBJECT => 'Public Exam Practical fees',
            self::PUBLIC_EXAM_LATE_FEE => 'Public Exam Late Fees',
            self::TMA_FEE_PER_SUBJECT => 'TMA Fee Per SUbject',
            self::CHANGE_DETAIL_FEE => 'Change Detail Fee',
            self::CHANGE_BOARD_FEE => 'Change Board Fee',
            self::TRANSCRIPT_FEE => 'Transript Fee',
            self::TOC_LATE_FEE => 'TOC Late Fee',
            self::TYPE_VIRTUAL_GEN_MALE => 'Type Virtual General Male',
            self::TYPE_VIRTUAL_ALL => 'Type Virtual All',
            self::TYPE_OOSC_REGISTRATION_FEE => 'Type OOSC Registration Fee',
            self::TYPE_AGNIVEER_REGISTRATION_FEE => 'Type Agniveer Registration Fee'               
        ];
    }
    
    public static function getEServiceFeeType()
    {
        return [ 
            self::ADD_SUBJECT => 'Add Subject', 
            self::CHANGE_SUBJECT => 'Change Subject', 
            self::ADD_TOC => 'Add TOC', 
            self::APPLICATION_FORM_FEE => 'Application form fees',
            self::POSTAL_FEE => 'Postal fees',
            self::DUPLICATE_DOCUMENT => 'Duplicate Document',
            self::CORRECTION_FEE => 'Correction Fee',
            self::CHANGE_FEE => 'Change Fee',
            self::CHANGE_PHOTOGRAPH => 'Change Photograph',
            self::CHANGE_CATEGORY_FEE => 'Change Category Fee',
            self::CHANGE_DISABILITY_FEE=>'Change Disability Fee',
            self::CHANGE_GENDER_FEE => 'Change Gender Fee',
            self::CHANGE_STUDY_CENTER => 'Change Study Center Fee',
            self::CHANGE_SUBJECT => 'Change Subject',
            self::ADD_TOC => 'Add TOC',
            self::DUPLICATE_IDCARD => 'Duplicate ID Card',
            self::CHANGE_PERMANENT_ADDRESS => 'Change Permanent Address',
            self::CHANGE_CORRESPONDENCE_ADDRESS => 'Change Correspondence Address',
            self::DIVYANG_FEE => 'Divyang Fee'  ,
            self::CHANGE_BOARD_FEE => 'Change Board Fee',
            self::TRANSCRIPT_FEE => 'Apply Trascript Fee',
            self::TOC_LATE_FEE => 'TOC Late Fee',
            self::CHANGE_SIGNATURE => 'Change Student Signature',
            self::REMOVE_TOC => 'Remove TOC',
            self::CHANGE_COURSE => 'Change Course',
            self::REMOVE_SUBJECT => 'Remove Subject'
        ];
    }
}
