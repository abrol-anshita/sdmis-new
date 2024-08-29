<?php

namespace common\models;

use Yii;

use common\models\base\OndemandAward as BaseOndemandAward;

class OndemandAward extends BaseOndemandAward
{
    const THEORY_MARKS = 'theory';
    const PRACTICAL_MARKS = 'practical';
    const WITH_MARKS = 1;
    const WITHOUT_MARKS = 0;
    
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on', 'modified_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['academic_year_code','block_code','regional_code','subject_code','exam_date','sheet_serial_no','fictitious_rollno','marks','practical_marks']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'regional_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'exam_date' => 'cleanEncodeUTF8',
                        'sheet_serial_no' => 'cleanEncodeUTF8',
                        'fictitious_rollno' => 'cleanEncodeUTF8',
                        'marks' => 'cleanEncodeUTF8',
                        'practical_marks' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'regional_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'exam_date' => 'cleanEncodeUTF8',
                        'sheet_serial_no' => 'cleanEncodeUTF8',
                        'fictitious_rollno' => 'cleanEncodeUTF8',
                        'marks' => 'cleanEncodeUTF8',
                        'practical_marks' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public static function saveRecord($data)
    {
        $model = new OndemandAward;
        $model->academic_year_code = $data['academic_year'];
        $model->block_code = $data['block_code'];
        $model->regional_code = $data['regional_code'];
        $model->subject_code = $data['sub'];
        $model->exam_date = date('Y-m-d', strtotime($data['exam_date']));
        $model->sheet_serial_no = $data['serial'];
        $model->fictitious_rollno = $data['roll'];
        
        if($model->save()){
            return true;
        }else{
            return false;
        } 
    }
    
    private static function findByParams($params = [])
    {

        $modelAQ = OndemandAward::find();
        $tableName  = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        
        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }
        
        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }
        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }
        if (isset($params['regionalCode'])) {
            $modelAQ->andWhere($tableName . '.regional_code =:regionalCode', [':regionalCode' => $params['regionalCode']]);
        }
        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }
        if (isset($params['blockCode'])) {
            $modelAQ->andWhere($tableName . '.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }
        
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);

    }
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function addMarks($params)
    {
        $model = self::findByGuid($params['guid'], [
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        if(empty($model)){ 
            return false;
        }
        
        $model->marks = $params['marks'];
        if($model->save()){
            return true;
        }
        
        return false;
    }
    
    public static function getSerialDropdown($params)
    {
        $queryParam = [
            //'forceCache' => TRUE,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];
        $serials = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParam, $params));
        $serialArr = [];
        if(empty($serials)){
            return $serialArr;
        }
        foreach($serials as $list) {
            $serialArr[$list['sheet_serial_no']] = $list['sheet_serial_no'];
        }
        return array_unique($serialArr);
        
    }
    
    public static function getMarksTypeDropdown()
    {
        return [
            self::THEORY_MARKS => self::THEORY_MARKS,
//            self::PRACTICAL_MARKS => self::PRACTICAL_MARKS,
        ];
    }
    
    public static function getIfMarksDropdown()
    {
        return [
            self::WITH_MARKS => 'With Marks',
            self::WITHOUT_MARKS => 'Without Marks',
        ];
    }
    
    public static function getawardEntryHeader()
    {
        return [
                0 => 'REGION',
                1 => 'FREG',
                2 => 'SERIAL',
                3 => 'SUBJECT',
                4 => 'PAPER',
                5 => 'CENTER',
                6 => 'ROLL01',
                7 => 'MAXMRK',
                8 => 'MINMRK',
                9 => 'MARK',
                10 => 'ROLLF',
                11 => 'KVS',
                12 => 'DateEntry'
            ];
    }
    
    public function getAllSubjectCode($regionalCode)
    {
        $records = self::findByParams(\yii\helpers\ArrayHelper::merge(['regionalCode' => $regionalCode], [
                            'selectCols' => 'subject_code',
                            'resultCount' => caching\ModelCache::RETURN_ALL
            ]));
        if(empty($records)){
            return false;
        }
        $i = 0;
        $subArr = [];
        foreach($records as $info){
            $subArr[$i] = $info['subject_code'];
            $i++;
        }
        
        return array_unique($subArr);
    }
    
    public function getAllSerial($regionalCode, $subjectCode)
    {
        $records = self::findByParams(\yii\helpers\ArrayHelper::merge(['regionalCode' => $regionalCode, 'subjectCode' =>$subjectCode], [
                            'selectCols' => 'sheet_serial_no',
                            'resultCount' => caching\ModelCache::RETURN_ALL
            ]));
        if(empty($records)){
            return false;
        }
        $i = 0;
        
        $serialArr = [];
        foreach($records as $info){
            $serialArr[$i] = $info['sheet_serial_no'];
            $i++;
        }
        
        return array_unique($serialArr);
            
        
    }
}


