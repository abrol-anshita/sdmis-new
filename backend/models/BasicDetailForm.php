<?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\models;

use Yii;

/**
 * Description of BasicDetailForm
 *
 * @author Nitish Mallick
 */
class BasicDetailForm extends \yii\base\Model
{
    public $guid;
    public $name;
    public $course_code;
    public $father_name;
    public $mother_name;
    public $date_of_birth;
    public $gender;
    public $guardian_name;
    public $social_class_id;
    public $disadvantage_group_id;
    public $part_admission;
    public $master_name;
    public $previous_qualification_status;
    public $previous_qualification_id;
    public $persuing_pilot_licence;
    public $aadhaar_number;
    public $post_office_selected;

    const SCENARIO_UPDATE_UNPAID = 'updateUnPaid';
    const SCENARIO_UPDATE_PAID = 'updatePaid';
    const SCENARIO_UPDATE_QUALIFICATION = 'updateQualification';

    private $studentProfileModelAttributes = [];

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['guid', 'name', 'father_name', 'mother_name', 'date_of_birth', 'gender', 'social_class_id', 'disadvantage_group_id'], 'required'],
            [['social_class_id', 'disadvantage_group_id'], 'required', 'on' => self::SCENARIO_UPDATE_PAID],
            [['name', 'father_name', 'mother_name', 'guardian_name', 'date_of_birth', 'gender', 'aadhaar_number'], 'string'],
            [['social_class_id', 'disadvantage_group_id', 'course_code', 'part_admission', 'previous_qualification_id', 'persuing_pilot_licence', 'previous_qualification_status'], 'integer'],
            [['name'], 'compare', 'compareAttribute' => 'father_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Father\'s Name.'],
            [['name'], 'compare', 'compareAttribute' => 'mother_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Mother\'s Name.'],
            [['name'], 'compare', 'compareAttribute' => 'guardian_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Guardian\'s Name.'],
            [['father_name'], 'compare', 'compareAttribute' => 'mother_name', 'operator' => '!=', 'message' => 'Father\'s name should not exactly match with Mother\'s Name.'],
            [['master_name'], 'string'],
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_UPDATE_PAID] = ['guid', 'name', 'father_name', 'mother_name', 'date_of_birth', 'gender', 'social_class_id', 'disadvantage_group_id', 'part_admission', 'guardian_name', 'persuing_pilot_licence', 'previous_qualification_id', 'previous_qualification_status', 'master_name'];
        $scenarios[self::SCENARIO_UPDATE_UNPAID] = ['guid', 'name', 'father_name', 'mother_name', 'date_of_birth', 'gender', 'aadhaar_number'];
        $scenarios[self::SCENARIO_UPDATE_QUALIFICATION] = ['guid', 'part_admission', 'previous_qualification_id', 'previous_qualification_status'];
        return $scenarios;
    }

    public function studentProfileAttributes()
    {
        $this->studentProfileModelAttributes = [
            'disadvantage_group_id',
            'guardian_name'
        ];
        return $this->studentProfileModelAttributes;
    }

    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $model = \common\models\Student::findByGuid($this->guid, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
            ]);

            if ($model === null) {
                throw new \components\exceptions\AppException("Oops! You are trying to access this student doesn't exist or deleted.");
            }

            $model->attributes = $this->attributes;
            $model->date_of_birth = date('Y-m-d', strtotime($this->date_of_birth));

            $attributes = $this->getAttributes();

            unset($attributes['guid']);
            $updateAttrs = array_keys($attributes);
            if (!$model->save(true, $updateAttrs)) {
                return false;
            }

            $studentProfileModel = \common\models\StudentProfile::findByStudentId($model->id, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
            ]);
            if ($studentProfileModel === null) {
                throw new \components\exceptions\AppException("Oops! You are trying to access data of this student doesn't exist or deleted.");
            }
            
            foreach ($this->studentProfileAttributes() as $attr) {
                $studentProfileModel->{$attr} = $this->{$attr};
            }

            if (!$studentProfileModel->save(true, $this->studentProfileAttributes())) {
                $this->addErrors($studentProfileModel->getErrors());
                return false;
            }

            $transaction->commit();
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }

        return true;
    }

    public function saveStudentActivityLog($studentModel, $params = [])
    {
        if (empty($params)) {
            return false;
        }
        $logParams = [];
        $oldValues = [];
        $newValues = [];

        foreach ($params as $key => $value) {
            if ($studentModel->$key != $value) {
                $oldValues[$key] = $studentModel->$key;
                $newValues[$key] = $value;
            }
        }
        $logParams = [
            'student_id' => $studentModel->id,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($newValues),
            'application_status' => $studentModel->application_status,
            'application_type' => \common\models\StudentActivity::APPLICATION_TYPE_UPDATE,
            'user_by' => Yii::$app->user->id,
        ];

        (new \common\models\StudentActivity)->saveLog($logParams);
    }

}
