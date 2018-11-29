<?php

namespace common\models;

use Yii;
use common\models\AcademicYear;
use common\models\base\StudyCenterSeat as BaseStudyCenterSeat;
use common\models\Stream;
use common\models\Block;

/**
 * Description of StudyCenterSeat
 *
 * @author Ravi Sikarwar
 */
class StudyCenterSeat extends BaseStudyCenterSeat
{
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
//        var_dump($modelAQ->createCommand()->getRawSql());die;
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
    public function saveStudyCenterSeat($studyCenterId, $seats)
    {
        
        try {
            $studyCenterseatExist = \common\models\StudyCenterSeat::findByStudyCenterId($studyCenterId, [
                'academicYearCode' => AcademicYear::getActiveAcademicYearCode(),
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
            ]);
            if(!empty($studyCenterseatExist)){
                return false;
            }
            
            $seatArr = self::getSeatsArray($seats);
            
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
    
    public static function calculateSeats($studentId, $streamCode, $blockCode)
    {
        try {
            $studyCenterId = \common\models\StudentStudyCenter::getStudentStudyCenter($studentId);
            if (empty($studyCenterId)) {
                return FALSE;
            }
            
            $seatModel = self::findByStudyCenterId($studyCenterId, [
                        'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT,
                        'streamCode' => $streamCode,
                        'blockCode' => $blockCode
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
    
    public static function getSeatsArray($seats)
    {
        return [
            
            [
                'streamCode' => Stream::STREAM_1CODE,
                'blockCode' => Block::STREAM_1BLOCK_1_CODE,
                'seatsAvailable' => $seats,
                'seatsConsumed' => 0,
                'academicYearCode' => AcademicYear::getActiveAcademicYearCode(),
            ],
            [
                'streamCode' => Stream::STREAM_1CODE,
                'blockCode' => Block::STREAM_1BLOCK_2_CODE,
                'seatsAvailable' => $seats,
                'seatsConsumed' => 0,
                'academicYearCode' => AcademicYear::getActiveAcademicYearCode(),
            ],
            [
                'streamCode' => Stream::STREAM_2CODE,
                'blockCode' => Block::STREAM_2BLOCK_1_CODE,
                'seatsAvailable' => $seats,
                'seatsConsumed' => 0,
                'academicYearCode' => AcademicYear::getActiveAcademicYearCode(),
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
            if($streamCode == Stream::STREAM_1CODE){
                $blockCode = $studentModel['block_code'];
                $seatModel = self::findByStudyCenterId($studyCenterId, [
                            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT,
                            'streamCode' => $streamCode,
                            'blockCode' => $blockCode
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

}
