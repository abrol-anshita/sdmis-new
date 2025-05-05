<?php

namespace common\models;

use Yii;
use common\models\base\AccountHead as BaseAccountHead;

/**
 * Description of AccountHead
 *
 * @author Azam
 */
class AccountHead extends BaseAccountHead
{

    const TYPE_REGISTRATION = 11;
    const TYPE_ON_DEMAND = 12;
    const TYPE_PUBLIC_EXAMINATION = 13;
    const TYPE_RESULT = 14;
    const TYPE_E_SERVICES = 15;
    const TYPE_VIRTUAL_REGISTRATION = 16;
    const SUB_REGISTRATION = 1;
    const DOMESTIC_SHORT_FEE = 1;
    const FOREIGN_SHORT_FEE = 3;
    const FOREIGN_REGISTRATION = 3;
    const OCTOBER_PUBLIC_EXAM = '10';
    const APRIL_PUBLIC_EXAM = '04';
    const PUBLIC_EXAM_ACCOUNT_HEAD_OCTOBER = 131101; 
    const PUBLIC_EXAM_ACCOUNT_HEAD_APRIL = 131041; 
    //SubAccountHead For Result
    const RECHECK_ON_DEMAND_JAN_A_SHORT_FEE = 141012;
    const RECHECK_ON_DEMAND_FEB_A_SHORT_FEE = 141022;
    const RECHECK_ON_DEMAND_MAR_A_SHORT_FEE = 141032;
    const RECHECK_PUBLIC_APRIL_SHORT_FEE = 141042;
    const RECHECK_PUBLIC_APRIL_FOREIGN_SHORT_FEE = 141044;
    const RECHECK_ON_DEMAND_JUN_A_SHORT_FEE = 141062;
    const RECHECK_ON_DEMAND_JUL_A_SHORT_FEE = 141072;
    const RECHECK_ON_DEMAND_AUG_A_SHORT_FEE = 141082;
    const RECHECK_ON_DEMAND_SEP_A_SHORT_FEE = 141092;
    const RECHECK_PUBLIC_OCTOBER_SHORT_FEE = 141102;
    const RECHECK_PUBLIC_OCTOBER_FOREIGN_SHORT_FEE = 141104;
    const RECHECK_ON_DEMAND_DEC_A_SHORT_FEE = 141122;
    const RECHECK_ON_DEMAND_JAN_B_SHORT_FEE = 142012;
    const RECHECK_ON_DEMAND_FEB_B_SHORT_FEE = 142022;
    const RECHECK_ON_DEMAND_MAR_B_SHORT_FEE = 142032;
    const RECHECK_ON_DEMAND_JUN_B_SHORT_FEE = 142062;
    const RECHECK_ON_DEMAND_JUL_B_SHORT_FEE = 142072;
    const RECHECK_ON_DEMAND_AUG_B_SHORT_FEE = 142082;
    const RECHECK_ON_DEMAND_SEP_B_SHORT_FEE = 142092;
    const RECHECK_ON_DEMAND_DEC_B_SHORT_FEE = 142122;
    const VIRTUAL_REGISTRATION_STREAM1_BLOCK1 = 161111;
    const VIRTUAL_REGISTRATION_STREAM1_BLOCK2 = 161211;

    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on']
                   
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['title','code','parent_code','is_active','is_deleted']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'title' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
                        'parent_code' => 'cleanEncodeUTF8',
                        'is_active' => 'cleanEncodeUTF8',
                        'is_deleted' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'title' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
                        'parent_code' => 'cleanEncodeUTF8',
                        'is_active' => 'cleanEncodeUTF8',
                        'is_deleted' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        (new caching\ModelCache(self::className(), ['forceCache' => true]))->removeModelCache();
        return parent::afterSave($insert, $changedAttributes);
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
        
        if (isset($params['parentCode'])) {
            $modelAQ->andWhere($tableName . '.parent_code =:parentCode', [':parentCode' => $params['parentCode']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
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

    public static function getAccountHeadDropdown($params = [])
    {
        $accountHeads = self::findByParams([
                    'isDeleted' => caching\ModelCache::IS_DELETED_NO,
                    'status' => caching\ModelCache::IS_ACTIVE_YES,
                    'resultCount' => caching\ModelCache::RETURN_ALL,
                    'forceCache' => true
        ]);

        $list = [];
        foreach ($accountHeads as $accountHead) {
            $list[$accountHead['code']] = $accountHead['title'];
        }

        return $list;
    }

    public static function getRegistrationAccountHeadData($studentModel, $params = [])
    {
        $list = [];
        if (in_array($studentModel->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE])) {
            $list['accountHead'] = self::TYPE_REGISTRATION;
        }
        elseif (in_array($studentModel->stream_code, [Stream::STREAM_3CODE, Stream::STREAM_4CODE])) {
            $list['accountHead'] = self::TYPE_ON_DEMAND;
        }

        $accountSubHeadCode = $list['accountHead'] . $studentModel->block_code . 1 . self::SUB_REGISTRATION;
        $isSubHeadExist = AccountHead::findByCode($accountSubHeadCode, [
                    'existOnly' => TRUE
        ]);
        if (!$isSubHeadExist) {
            throw new \components\exceptions\AppException('Oops !! No Sub heads found.');
        }
        $list['accountSubHead'] = $accountSubHeadCode;

        return $list;
    }

    public static function getShortFeeAccountHeadData($studentModel, $params = [])
    {
        $accountSubHead = NULL;
        if(isset($params['accountHead'])) {
            $shortFeeType = (isset($params['shortFeeType']) && !empty($params['shortFeeType'])) ? $params['shortFeeType'] : self::DOMESTIC_SHORT_FEE ;
            if($params['accountHead'] == self::TYPE_REGISTRATION || $params['accountHead'] == self::TYPE_ON_DEMAND){
                $accountSubHead = $params['accountHead'] . $studentModel->block_code . 1 . $shortFeeType;
            }
            if($params['accountHead'] == self::TYPE_PUBLIC_EXAMINATION){
                $publicExamMonth = (isset($params['publicExamMonth'])) ? $params['publicExamMonth'] : self::APRIL_PUBLIC_EXAM;
                $accountSubHead = $params['accountHead'] .  1 . $publicExamMonth . $shortFeeType;
            }
            if($params['accountHead'] == self::TYPE_E_SERVICES){
                $eserviceCode = str_pad($params['eservice'], 3, '0', STR_PAD_LEFT);
                $accountSubHead = $params['accountHead'] . $eserviceCode . $shortFeeType;
            }
            if($params['accountHead'] == self::TYPE_RESULT){
                $subAccountHeadCode = (isset($params['result_account_sub_head'])) ? $params['result_account_sub_head'] : '';
                $accountSubHead = $subAccountHeadCode;
            }
        }
        $isSubHeadExist = AccountHead::findByCode($accountSubHead, [
                    'existOnly' => TRUE
        ]);
        if (!$isSubHeadExist) {
            throw new \components\exceptions\AppException('Oops !! No Sub heads found.');
        }
        return $accountSubHead;
    }

    public static function getOnDemandBookAccountHeadData($studentModel, $params = [])
    {
        $list = [];
        $list['accountHead'] = self::TYPE_ON_DEMAND;
        $blockCode = Block::getActiveBlock($params['streamCode']);
        
        // Only for NTA ODE Book
//        if($studentModel->is_nta){
//            $blockCode = $params['streamCode'] == Stream::STREAM_3CODE ? Block::STREAM_3BLOCK_1_CODE : Block::STREAM_4BLOCK_1_CODE;
//        }
        // Only for NTA ODE Book
        
        if(empty($blockCode)){
            throw new \components\exceptions\AppException('Oops !! No on demand active block found.');
        }
        $accountSubHeadCode = $list['accountHead'] . $blockCode . 1. . self::SUB_REGISTRATION;
        $isSubHeadExist = AccountHead::findByCode($accountSubHeadCode, [
                    'existOnly' => TRUE
        ]);
        if (!$isSubHeadExist) {
            throw new \components\exceptions\AppException('Oops !! No Sub heads found.');
        }
        $list['accountSubHead'] = $accountSubHeadCode;
        return $list;
    }
    
    public static function getPublicExamAccountHeadData($studentModel, $params = [])
    {
        $list = [];
        $list['accountHead'] = self::TYPE_PUBLIC_EXAMINATION;
        
        if(!isset($params['publicBlock'])) {
            $publicBlock = Block::getActiveBlock(Stream::STREAM_1CODE);
            if(empty($publicBlock)){
                throw new \components\exceptions\AppException('Oops !! No public exam active block found.');
            }
        }
        else {
            $publicBlock = $params['publicBlock'];
        }
        
        $examFor = NULL;
        if($publicBlock == Block::BLOCK_1CODE){
            $examFor = self::OCTOBER_PUBLIC_EXAM;
        }else{
            $examFor = self::APRIL_PUBLIC_EXAM;
        }
        $accountSubHeadCode = $list['accountHead'] . 1. . $examFor. self::SUB_REGISTRATION;
        $isSubHeadExist = AccountHead::findByCode($accountSubHeadCode, [
                    'existOnly' => TRUE
        ]);
        if (!$isSubHeadExist) {
            throw new \components\exceptions\AppException('Oops !! No Sub heads found.');
        }
        $list['accountSubHead'] = $accountSubHeadCode;
        return $list;
    }

    public static function getVirtualAccountHeadData($studentModel, $params = [])
    {
        $list = [];
        $list['accountHead'] = self::TYPE_VIRTUAL_REGISTRATION;
        
        // if(!isset($params['publicBlock'])) {
        //     $publicBlock = Block::getActiveBlock(Stream::STREAM_1CODE);
        //     if(empty($publicBlock)){
        //         throw new \components\exceptions\AppException('Oops !! No public exam active block found.');
        //     }
        // }
        // else {
        //     $publicBlock = $params['publicBlock'];
        // }
        
        // $examFor = NULL;
        // if($publicBlock == Block::BLOCK_1CODE){
        //     $examFor = self::OCTOBER_PUBLIC_EXAM;
        // }else{
        //     $examFor = self::APRIL_PUBLIC_EXAM;
        // }
        // $accountSubHeadCode = $list['accountHead'] . 1. . $examFor. self::SUB_REGISTRATION;
        $accountSubHeadCode = 161111;
        $isSubHeadExist = AccountHead::findByCode($accountSubHeadCode, [
                    'existOnly' => TRUE
        ]);
        
        if (!$isSubHeadExist) {
            throw new \components\exceptions\AppException('Oops !! No Sub heads found.');
        }
        $list['accountSubHead'] = $accountSubHeadCode;
        return $list;
    }
    
    public static function getEserviceAccountHeadData($studentModel, $params = [])
    {
        $list = [];
        $list['accountHead'] = self::TYPE_E_SERVICES;
        
        if(strlen($params['eserviceId']) < 2){
            $params['eserviceId'] = '0'.$params['eserviceId'];
        }
        $accountSubHeadCode = $list['accountHead'] . 0. . $params['eserviceId']. self::SUB_REGISTRATION;
        $isSubHeadExist = AccountHead::findByCode($accountSubHeadCode, [
                    'existOnly' => TRUE
        ]);
        // die($accountSubHeadCode);
        if (!$isSubHeadExist) {
            throw new \components\exceptions\AppException('Oops !! No Sub heads found.');
        }
        $list['accountSubHead'] = $accountSubHeadCode;
        return $list;
    }


     public static function getResultCorrectionAccountHeadData($studentModel, $params = [])
    {
        $list = [];
        $list['accountHead'] = self::TYPE_RESULT;
        
        if(strlen($params['resultCorrectionId']) < 2){
            $params['resultCorrectionId'] = '0'.$params['resultCorrectionId'];
        }
        $accountSubHeadCode = $list['accountHead'] . 0. . $params['resultCorrectionId']. self::SUB_REGISTRATION;
        $isSubHeadExist = AccountHead::findByCode($accountSubHeadCode, [
                    'existOnly' => TRUE
        ]);
        //die($accountSubHeadCode);
        if (!$isSubHeadExist) {
            throw new \components\exceptions\AppException('Oops !! No Sub heads found.');
        }
        $list['accountSubHead'] = $accountSubHeadCode;
        return $list;
    }
    
    public static function getAccountHeadTitleDropdown($params = [])
    {  
       $queryParams = [
            'selectCols' => [
                'account_head.code', 'account_head.title'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'orderBy' => [
                'account_head.code' => SORT_ASC
            ],
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ];
        $params['forceCache'] = true;
        $accountHeadModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($accountHeadModel !== NULL) {
            foreach ($accountHeadModel as $accountHead) {
                $list[$accountHead['code']] = ''.$accountHead['title'].'';
            }
        }
        return $list;
    }
    
    public static function getParentCodes($getKeys = [])
    {
        $list = [
            self::TYPE_REGISTRATION => 'Registrations',
            self::TYPE_ON_DEMAND => 'On Demand',
            self::TYPE_PUBLIC_EXAMINATION => 'Public Examination',
            self::TYPE_RESULT => 'Result',
            self::TYPE_E_SERVICES => 'E-Services',
        ];

        if(!empty($getKeys)){
            $returnList = [];
            foreach($list as $key => $item){
                if(in_array($key, $getKeys)){
                    $returnList[$key] = $item; 
                }
            }
            return $returnList;
        }
        return $list;
    }
    
    public static function getResultSubAccountHead()
    {
        return [
            self::RECHECK_ON_DEMAND_JAN_A_SHORT_FEE => 'RECHEK/REVAL ODE JAN A',
            self::RECHECK_ON_DEMAND_FEB_A_SHORT_FEE => 'RECHEK/REVAL ODE FEB A',
            self::RECHECK_ON_DEMAND_MAR_A_SHORT_FEE => 'RECHEK/REVAL ODE MAR A',
            self::RECHECK_PUBLIC_APRIL_SHORT_FEE => 'RECHEK/REVAL PUBLIC APR',
            self::RECHECK_PUBLIC_APRIL_FOREIGN_SHORT_FEE => 'RECHEK/REVAL PUBLIC APR FOREIGN',
            self::RECHECK_ON_DEMAND_JUN_A_SHORT_FEE => 'RECHEK/REVAL ODE JUN A',
            self::RECHECK_ON_DEMAND_JUL_A_SHORT_FEE => 'RECHEK/REVAL ODE JUL A',
            self::RECHECK_ON_DEMAND_AUG_A_SHORT_FEE => 'RECHEK/REVAL ODE AUG A',
            self::RECHECK_ON_DEMAND_SEP_A_SHORT_FEE => 'RECHEK/REVAL ODE SEP A',
            self::RECHECK_PUBLIC_OCTOBER_SHORT_FEE => 'RECHEK/REVAL PUBLIC OCT',
            self::RECHECK_PUBLIC_OCTOBER_FOREIGN_SHORT_FEE => 'RECHEK/REVAL PUBLIC OCT FOREIGN',
            self::RECHECK_ON_DEMAND_DEC_A_SHORT_FEE => 'RECHEK/REVAL ODE DEC A',
            self::RECHECK_ON_DEMAND_JAN_B_SHORT_FEE => 'RECHEK/REVAL ODE JAN B',
            self::RECHECK_ON_DEMAND_FEB_B_SHORT_FEE => 'RECHEK/REVAL ODE FEB B',
            self::RECHECK_ON_DEMAND_MAR_B_SHORT_FEE => 'RECHEK/REVAL ODE MAR B',
            self::RECHECK_ON_DEMAND_JUN_B_SHORT_FEE => 'RECHEK/REVAL ODE JUN B',
            self::RECHECK_ON_DEMAND_JUL_B_SHORT_FEE => 'RECHEK/REVAL ODE JUL B',
            self::RECHECK_ON_DEMAND_AUG_B_SHORT_FEE => 'RECHEK/REVAL ODE AUG B',
            self::RECHECK_ON_DEMAND_SEP_B_SHORT_FEE => 'RECHEK/REVAL ODE SEP B',
            self::RECHECK_ON_DEMAND_DEC_B_SHORT_FEE => 'RECHEK/REVAL ODE DEC B',
        ];
    }
     

}
