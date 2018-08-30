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

    public $name;
    public $course_code;
    public $father_name;
    public $mother_name;
    public $date_of_birth;
    public $gender;
    public $guardian_name;
    public $social_class_id;
    public $disadvantage_group_id;
    public $isNewRecord;
    public $guid;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'father_name', 'mother_name', 'date_of_birth', 'gender', 'social_class_id', 'disadvantage_group_id'], 'required'],
            [['name', 'father_name', 'mother_name', 'guardian_name', 'date_of_birth', 'gender'], 'string'],
            [['social_class_id', 'disadvantage_group_id'], 'integer'],
            [['name'], 'compare', 'compareAttribute' => 'father_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Father\'s Name.'],
            [['name'], 'compare', 'compareAttribute' => 'mother_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Mother\'s Name.'],
            [['name'], 'compare', 'compareAttribute' => 'guardian_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Guardian\'s Name.'],
            [['father_name'], 'compare', 'compareAttribute' => 'mother_name', 'operator' => '!=', 'message' => 'Father\'s name should not exactly match with Mother\'s Name.'],
            
        ];
    }

    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $studentModel = \common\models\Student::findByGuid($this->guid, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($studentModel === NULL) {
                throw new \components\exceptions\AppException("Invalid Guid !!");
            }

            $studentModel->name = $this->name;
            $studentModel->father_name = $this->father_name;
            $studentModel->mother_name = $this->mother_name;
            $studentModel->date_of_birth = date('Y-m-d', strtotime($this->date_of_birth));;
            $studentModel->gender = $this->gender;;
            $studentModel->guardian_name = $this->guardian_name;;
            $studentModel->social_class_id = $this->social_class_id;;
            $studentModel->disadvantage_group_id = $this->disadvantage_group_id;
            $studentModel->save();
            
            $transaction->commit();
            return TRUE;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
    }

}
