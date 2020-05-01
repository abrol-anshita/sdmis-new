<?php

namespace common\models;

use Yii;

use common\models\base\OndemandAward as BaseOndemandAward;

class OndemandAward extends BaseOndemandAward
{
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
        $model->exam_date = $data['exam_date'];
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
        $model = self::findById($params['guid'], [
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
}


