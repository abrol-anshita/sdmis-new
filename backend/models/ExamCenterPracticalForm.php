<?php

namespace backend\models;

use Yii;
use common\models\caching\ModelCache;
use common\models\ExamCentrePractical;
use common\models\ExamCentrePracticalSubject;
use yii\base\Model;

class ExamCenterPracticalForm extends Model
{
    public $code;
    public $guid;
    public $name;
    public $regional_code;
    public $address;
    public $address1;
    public $address2;
    public $country_code;
    public $state_code;
    public $district_code;
    public $pincode;
    public $subject;
    // public $seats_available;
    public $is_active;
    public $modified_by;
    public $created_by;

    public function rules()
    {
        return [
            [['name', 'code', 'address', 'regional_code', 'country_code', 'state_code', 'district_code', 'pincode', 'subject'], 'required'],
            [['regional_code', 'country_code', 'state_code', 'district_code', 'pincode', 'is_active', 'modified_by', 'created_by'], 'integer'],
            [['name', 'address', 'address1', 'address2'], 'string'],
            [['guid'], 'string', 'max' => 36],
            [['subject'], 'safe'],
         ];
    }

    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            if (!empty($this->guid)) {
               
                $model = ExamCentrePractical::findByGuid($this->guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                if ($model === NULL) {
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }
            }
            else {
                $model = new ExamCentrePractical;
                $model->loadDefaultValues(TRUE);
            }

            $model->setAttributes($this->attributes);
            if (empty($model->created_by)) {
                $model->setAttribute('created_by', Yii::$app->user->id);
            }

            if (!empty($this->name)) {
                $model->setAttribute('name', preg_replace("/\s+/", " ", $this->name));
            }

            if (!$model->save()) {
                $this->addErrors($model->getErrors());
                $transaction->rollBack();
                return FALSE;
            }else{
                if(!empty($this->subject)){
                    $oldSubjectRecords = ExamCentrePracticalSubject::findByExamCenterCode($model->code);
                    if(!empty($oldSubjectRecords)){
                        foreach($oldSubjectRecords as $oldSubject){
                            $oldSubject->delete();
                        }
                    }

                    $subjectList = $this->subject;
                    foreach($subjectList as $subject){
                        $examCenterPracticalModel = new ExamCentrePracticalSubject;
                        $examCenterPracticalModel->exam_centre_code = $model->code;
                        $examCenterPracticalModel->subject_code = $subject;
                        $examCenterPracticalModel->created_by = Yii::$app->user->id;
                        if (!$examCenterPracticalModel->save()) {
                            $this->addErrors($examCenterPracticalModel->getErrors());
                            $transaction->rollBack();
                            return FALSE;
                        }

                    }
                }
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