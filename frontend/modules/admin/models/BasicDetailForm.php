<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace frontend\modules\admin\models;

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

    private $studentProfileModelAttributes = [];
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['guid', 'name', 'father_name', 'mother_name', 'date_of_birth', 'gender', 'social_class_id', 'disadvantage_group_id'], 'required'],
            [['name', 'father_name', 'mother_name', 'guardian_name', 'date_of_birth', 'gender'], 'string'],
            [['social_class_id', 'disadvantage_group_id', 'course_code'], 'integer'],
            [['name'], 'compare', 'compareAttribute' => 'father_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Father\'s Name.'],
            [['name'], 'compare', 'compareAttribute' => 'mother_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Mother\'s Name.'],
            [['name'], 'compare', 'compareAttribute' => 'guardian_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Guardian\'s Name.'],
            [['father_name'], 'compare', 'compareAttribute' => 'mother_name', 'operator' => '!=', 'message' => 'Father\'s name should not exactly match with Mother\'s Name.'],
            
        ];
    }

    public function studentProfileAttributes($studentModelAttributes = [])
    {
        $this->studentProfileModelAttributes = [
            'disadvantage_group_id',
            'guardian_name',
        ];
        $this->studentProfileModelAttributes =  array_unique(\yii\helpers\ArrayHelper::merge($this->studentProfileModelAttributes, $studentModelAttributes));
        return $this->studentProfileModelAttributes;
    }

    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $model = \common\models\Student::findByGuid($this->guid, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($model === NULL) {
                throw new \components\exceptions\AppException("Oops! You are trying to access this student doesn't exist or deleted.");
            }

            $model->attributes = $this->attributes;
            $model->date_of_birth = date('Y-m-d', strtotime($this->date_of_birth));

            $attributes = $this->getAttributes();
            unset($attributes['guid']);
            $updateAttrs = array_keys($attributes);
            if (!$model->save(TRUE, $updateAttrs)) {
                return FALSE;
            }

             $studentProfileModel = \common\models\StudentProfile::findByStudentId($model->id, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
            ]);
            if ($studentProfileModel === null) {
                throw new \components\exceptions\AppException("Oops! You are trying to access data of this student doesn't exist or deleted.");
            }

            if (!$studentProfileModel->save(true, $this->studentProfileAttributes())) {
                $this->addErrors($studentProfileModel->getErrors());
                return false;
            }

            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }

        return TRUE;
    }

}
