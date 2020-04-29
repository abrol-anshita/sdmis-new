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
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on']
                ]
            ],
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
            return 1;
        }else{
            return 2;
        }
        
    }
}


