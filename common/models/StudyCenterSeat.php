<?php

namespace common\models;

use Yii;
use common\models\AcademicYear;
use common\models\base\StudyCenterSeat as BaseStudyCenterSeat;
use common\models\Stream;
use common\models\Block;
use common\models\caching\ModelCache;

/**
 * Description of StudyCenterSeat
 *
 * @author Ravi Sikarwar
 */
class StudyCenterSeat extends BaseStudyCenterSeat
{
    const TYPE_A_SEATS = 500;
    const TYPE_B_SEATS = 300;
    const TYPE_C_SEATS = 150;
//    public function afterSave($insert, $changedAttributes)
//    {
//        Yii::$app->cache->removeModelCache(self::className());
//        return parent::afterSave($insert, $changedAttributes);
//    }

    private static function findByParams($params = []) 
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['streamCode'])) {
            $modelAQ->andWhere($tableName . '.stream_code =:streamCode', [':streamCode' => $params['streamCode']]);
        }

        if (isset($params['blockCode'])) {
            $modelAQ->andWhere($tableName . '.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }

        if (isset($params['studyCenterCode'])) {
            $modelAQ->andWhere($tableName . '.study_center_id =:studyCenterCode', [':studyCenterCode' => $params['studyCenterCode']]);
        }

        if (isset($params['studyCenterId'])) {
            $modelAQ->andWhere($tableName . '.study_center_id =:studyCenterId', [':studyCenterId' => $params['studyCenterId']]);
        }
        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }
        if (isset($params['notBlockCode'])) {
            $modelAQ->andWhere($tableName . '.block_code !=:notBlockCode', [':notBlockCode' => $params['notBlockCode']]);
            $modelAQ->orWhere($tableName . '.academic_year_code !=:notAcademicYear', [':notAcademicYear' => $params['notAcademicYear']]);
            //var_dump($modelAQ->createCommand()->getRawSql());die;
        }
        
        if (isset($params['isActive'])) {
            $modelAQ->andWhere(self::tableName() . '.is_active =:isActive', [':isActive' => $params['isActive']]);
        }
        
       //var_dump($modelAQ->createCommand()->getRawSql());die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudyCenterId($studyCenterId, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCenterId' => $studyCenterId], $params));
    }
    
    /**
     * Add Study Center Seats While importing Study Centers.
     * @param type $studyCenterId
     * @param type $seats
     * @return boolean
     * @throws \Exception
     */
    public function saveStudyCenterSeat($studyCenterId, $type, $seats, $category)
    {
        try {
            $studyCenterseatExist = \common\models\StudyCenterSeat::findByStudyCenterId($studyCenterId, [
                'academicYearCode' => AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE),
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
            ]);
            if(!empty($studyCenterseatExist)){
                return false;
            }
            
            if(empty($seats)){
                $seats = self::getStudyCenterSeats($type);
            }
            
            $seatArr = self::getSeatsArray($seats, $category);
            
            if(empty($seatArr)){
                return false;
            }
            
            foreach($seatArr as $value){
                $model = new StudyCenterSeat;
                $model->isNewRecord = TRUE;
                $model->study_center_id = $studyCenterId;
                $model->stream_code = $value['streamCode'];
                $model->block_code = $value['blockCode'];
                $model->seats_available = $value['seatsAvailable'];
                $model->seats_consumed = $value['seatsConsumed'];
                $model->academic_year_code = $value['academicYearCode'];
                $model->save();
            }
            return true;
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return FALSE;
    }
    
    public static function calculateSeats($studentId, $streamCode, $blockCode, $academicYearCode)
    {
        try {
            $studyCenterId = \common\models\StudentStudyCenter::getStudentStudyCenter($studentId);
            if (empty($studyCenterId)) {
                return FALSE;
            }
            
            $seatModel = self::findByStudyCenterId($studyCenterId, [
                        'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT,
                        'streamCode' => $streamCode,
                        'blockCode' => $blockCode,
                        'academicYearCode' => $academicYearCode
            ]);

            if (empty($seatModel)) {
                return FALSE;
            }

            $seatModel->preference1 += 1;
            $seatModel->save(TRUE, ['preference1']);
        }
        catch (\Exception $ex) {
            \Yii::error('Student Model calculateSeats-' . $ex->getMessage());
        }
        return TRUE;
    }
    
    public static function getSeatsArray($seats, $category)
    {
        if($category == StudyCenter::CATEGORY_OBE){
            return [
            
                [
                    'streamCode' => Stream::STREAM_5CODE,
                    'blockCode' => Block::STREAM_5BLOCK_1_CODE,
                    'seatsAvailable' => $seats,
                    'seatsConsumed' => 0,
                    'academicYearCode' => AcademicYear::getActiveAcademicYearCode(Stream::STREAM_5CODE),
                ],
               
            ];
        }
        return [
            
            [
                'streamCode' => Stream::STREAM_1CODE,
                'blockCode' => Block::STREAM_1BLOCK_1_CODE,
                'seatsAvailable' => $seats,
                'seatsConsumed' => 0,
                'academicYearCode' => AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE),
            ],
            [
                'streamCode' => Stream::STREAM_1CODE,
                'blockCode' => Block::STREAM_1BLOCK_2_CODE,
                'seatsAvailable' => $seats,
                'seatsConsumed' => 0,
                'academicYearCode' => AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE),
            ],
            [
                'streamCode' => Stream::STREAM_2CODE,
                'blockCode' => Block::STREAM_2BLOCK_1_CODE,
                'seatsAvailable' => $seats,
                'seatsConsumed' => 0,
                'academicYearCode' => AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE),
            ],
        ];
    }
    
     public static function calculateScSeats($studyCenterId, $studentId)
    {
        try {
            $studentModel = Student::findById($studentId);
            if(empty($studentModel)){
                return false;
            }
            
            $streamCode = $studentModel['stream_code'];
            $blockCode = $studentModel['block_code'];
            $academicYear = $studentModel['academic_year_code'];
            $activeBlock = Block::getActiveBlock(Stream::STREAM_1CODE);
            $activeAcademicYear = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
            $increasePreference1 = false;
            
            if($activeBlock == \common\models\Block::STREAM_1BLOCK_1_CODE){
                if(($blockCode == \common\models\Block::STREAM_1BLOCK_1_CODE && $academicYear == $activeAcademicYear)
                        || ($blockCode == \common\models\Block::STREAM_1BLOCK_2_CODE && $academicYear == ($activeAcademicYear - 1))){
                    $increasePreference1 = true;
                }
            }
            
            if($activeBlock == \common\models\Block::STREAM_1BLOCK_2_CODE){
                if(($blockCode == \common\models\Block::STREAM_1BLOCK_1_CODE && $academicYear == $activeAcademicYear)
                        || ($blockCode == \common\models\Block::STREAM_1BLOCK_2_CODE && $academicYear == $activeAcademicYear)){
                    $increasePreference1 = true;
                }
            }
            if($studentModel['stream_code'] == Stream::STREAM_1CODE && $increasePreference1 == true){
                $blockCode = $studentModel['block_code'];
                $seatModel = self::findByStudyCenterId($studyCenterId, [
                            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT,
                            'streamCode' => $streamCode,
                            'blockCode' => $blockCode,
                            'academicYearCode' => $academicYear
                ]);

                if (empty($seatModel)) {
                    return FALSE;
                }

                $seatModel->preference1 += 1;
                $seatModel->save(TRUE, ['preference1']);
            }
            
        }
        catch (\Exception $ex) {
            \Yii::error('Student Model calculateSeats-' . $ex->getMessage());
        }
        return TRUE;
    }
    
    public static function findAvailableStudyCenter($stream, $block, $academicYear)
    {
        $studentStudyCenters = self::findByParams([
                    'streamCode' => $stream,
                    'blockCode' => $block,
                    'academicYearCode' => $academicYear,
                    'resultCount' => caching\ModelCache::RETURN_ALL
        ]);
   
        $studyCenterArr = [];
        if ($studentStudyCenters !== NULL) {
            foreach ($studentStudyCenters as $studyCenter) {
                if ($studyCenter['seats_available'] > ($studyCenter['seats_consumed'] + $studyCenter['preference1'])) {
                    $studyCenterArr[] = $studyCenter['study_center_id'];
                }
            }
        }
        return $studyCenterArr;
    }
    
    
     public static function findAvailableStudyCenters($districtCode, $guid)
    {
       $studentStudyCenters = StudyCenter::getRelatedStudyCenters($districtCode, $guid);
        $studyCenterArr = [];
        if ($studentStudyCenters !== NULL) {
            foreach ($studentStudyCenters as $studyCenter) {
                if ($studyCenter['seats_available'] > ($studyCenter['seats_consumed'] + $studyCenter['preference1'])) {
                    //$studyCenterArr[] = $studyCenter['id'];
                    $studyCenterArr[$studyCenter['id']] = $studyCenter['code'].'-'.$studyCenter['name'];
                }
            }
        }
        return $studyCenterArr;
    }
    
    public static function changeStatus($studyCenterId, $streamCode, $status, $newStatus){
       $activeBlock = Block::getActiveBlock($streamCode);
       $activeAcademicYear = AcademicYear::getActiveAcademicYearCode($streamCode);
       if(isset($activeBlock) && !empty($activeBlock)){
            $params['blockCode'] = $activeBlock;
            $params['academicYearCode'] = $activeAcademicYear;
            $params['resultFormat'] = caching\ModelCache::RETURN_TYPE_OBJECT;
            $studyCenterSeat = StudyCenterSeat::findByStudyCenterId($studyCenterId, $params);
            if ($studyCenterSeat !== null) {
                $temp['streamCode'] = $streamCode;
                $temp['studyCenterId'] = $studyCenterId;
                $temp['activeBlock'] = $activeBlock;
                $temp['activeAcademicYear'] = $activeAcademicYear;
                // StudyCenterSeat::changeAllStatus($studyCenterId, $streamCode, $changeStatus);
                if($status == ModelCache::IS_ACTIVE_YES){
                    if($studyCenterSeat->seats_consumed > 0 || $studyCenterSeat->preference1 > 0){
                        return false;
                    }else{
                        $temp['status'] = $newStatus;
                        StudyCenterSeat::changeAllStatus($temp);
                        return true;
                    } 
                }else{
                    $temp['status'] = $newStatus;
                    StudyCenterSeat::changeAllStatus($temp);
                    return true;
                }
            }
       }
        return true;
    }
    
    public static function changeAllStatus($studyCenter, $current = true){
        $params['resultCount']= \common\models\caching\ModelCache::RETURN_ALL;
        $params['resultFormat'] = caching\ModelCache::RETURN_TYPE_OBJECT;
        $params['streamCode'] = $studyCenter['streamCode'];
        $studyCenterId = $studyCenter['studyCenterId'];
        
        if(!$current){
            $params['notBlockCode'] = $studyCenter['activeBlock'];
            $params['notAcademicYear'] = $studyCenter['activeAcademicYear'];
        }
        $studyCenterSeats = StudyCenterSeat::findByStudyCenterId($studyCenterId, $params);
        //print_r($studyCenterSeats);exit;
        foreach($studyCenterSeats as $studyCenterSeat){
            $studyCenterSeat->is_active = $studyCenter['status'];
            $studyCenterSeat->save(TRUE, ['is_active']);
        }
    }
    
    public static function checkStudyCenterDeleteEligibility($studyCenterId, $streamCode){
       $activeBlock = Block::getActiveBlock($streamCode);
       $activeAcademicYear = AcademicYear::getActiveAcademicYearCode($streamCode);
       if(isset($activeBlock) && !empty($activeBlock)){
            $params['blockCode'] = $activeBlock;
            $params['academicYearCode'] = $activeAcademicYear;
            $params['resultFormat'] = caching\ModelCache::RETURN_TYPE_OBJECT;
            $studyCenterSeat = StudyCenterSeat::findByStudyCenterId($studyCenterId, $params);
            if($studyCenterSeat->seats_consumed > 0 || $studyCenterSeat->preference1 > 0){
                return false;
            }else{
                return true;
            } 
       }
        return true;
    }
    
    public function getStudyCenterSeats($type){
        $seats = 0;
        if($type == StudyCenter::TYPE_1){
            $seats = self::TYPE_A_SEATS;
        }
        if($type == StudyCenter::TYPE_2){
            $seats = self::TYPE_B_SEATS;
        }
        if($type == StudyCenter::TYPE_3){
            $seats = self::TYPE_C_SEATS;
        }
        return $seats;
    }

}
