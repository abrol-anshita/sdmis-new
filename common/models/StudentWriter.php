<?php

namespace common\models;

use Yii;
use common\models\base\StudentWriter as BaseStudentWriter;

/**
 * Description of StudentWriter
 *
 * @author Anshita
 */
class StudentWriter extends BaseStudentWriter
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
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['name', 'father_name', 'mother_name']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'father_name' => 'cleanEncodeUTF8',
                        'mother_name' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'father_name' => 'cleanEncodeUTF8',
                        'mother_name' => 'cleanEncodeUTF8',
                    ]
                ]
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

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName.'.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    
    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    
    public function saveRecord($data) {
        
        try {
            $params['selectCols'] = array('id', 'stream_code', 'block_code');
            $studentModel = Student::findById($data['studentId'], $params);
           
            $streamCode = $studentModel['stream_code'];
            $model = new StudentWriter;
            $model->student_id = $data['studentId'];
            $model->student_eservice_id = $data['studentEserviceId'];
            $model->name = $data['name'];
            $model->father_name = $data['fatherName'];
            $model->mother_name = $data['motherName'];
            $model->date_of_birth = date('Y-m-d', strtotime($data['dob']));;
            $model->gender = $data['gender'];
            $model->academic_qualification = $data['academicQualification'];
            $model->photo = $data['photo'];
            $model->aadhar_document = $data['aadharDocument'];
            $model->academic_year_code = \common\models\AcademicYear::getActiveAcademicYearCode($streamCode);
            //$model->block_code = \common\models\Block::getActiveBlock($streamCode);
            $model->block_code = 11;
            $model->stream_code = $streamCode;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
            if(!$model->save()) {
                throw new \components\exceptions\AppException(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return TRUE;
    }
}
