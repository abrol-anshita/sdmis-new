<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\models;
use common\models\PcpBatch;

/**
 * Description of BasicDetailForm
 *
 * @author Amit Handa
 */
class PcpBatchForm extends \yii\base\Model
{
    public $guid;
    public $study_center_id;
    public $academic_year_code;
    public $course_code;
    public $block_code;
    public $subject_code;
    public $medium_code;
    public $name;
    public $no_of_batches;
    public $created_by;
    public $modified_by;
    public $created_on;
    public $modified_on;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['study_center_id', 'academic_year_code', 'block_code', 'subject_code', 'no_of_batches'], 'required'],
            [['study_center_id', 'academic_year_code', 'block_code', 'course_code', 'medium_code', 'subject_code', 'name', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer']
        ];
    }

    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
                        
            for($i = 0; $i < $this->no_of_batches; $i++) {
                
                $model = new PcpBatch;
                $model->loadDefaultValues(TRUE);            

                $model->setAttributes($this->attributes);
                $attributes = $this->getAttributes();
                
                $name = self::generateNameNumber($attributes);
                if (empty($model->name)) {
                    $model->setAttribute('name', $name);
                }

                unset($attributes['no_of_batches']);
                $updateAttrs = array_keys($attributes);
                if (!$model->save(TRUE, $updateAttrs)) {
                    return FALSE;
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
    
    /**
     * generate name
     * @param type $attributes
     * @param type $nameLastValue
     * @return type
     * @throws \components\exceptions\AppException
     */
    public static function generateNameNumber($attributes)
    {
        $academicYearCode = substr($attributes['academic_year_code'], -2);
        if (empty($academicYearCode)) {
            throw new \components\exceptions\AppException('Sorry, You are unable to generate name due to invalid or missing academic year.');
        }

        $blockCode = $attributes['block_code'];
        if (empty($blockCode)) {
            throw new \components\exceptions\AppException('Sorry, You are unable to generate name number due to invalid or missing block code.');
        }
        
        $mediumCode = str_pad($attributes['medium_code'],2,"0",STR_PAD_LEFT);
        if (empty($mediumCode)) {
            throw new \components\exceptions\AppException('Sorry, You are unable to generate name number due to invalid or missing medium code.');
        }
        
        $subjectCode = $attributes['subject_code'];
        if (empty($subjectCode)) {
            throw new \components\exceptions\AppException('Sorry, You are unable to generate name number due to invalid or missing subject code.');
        }
        
        $namePrefix = $academicYearCode . '' . $blockCode . '' . $mediumCode . '' . $subjectCode;
        $nameLastStr = 1;
        if ($attributes['study_center_id'] > 0) {
            $params = [];
            $params['academicYearCode'] = $attributes['academic_year_code'];
            $params['blockCode'] = $attributes['block_code'];
            $params['courseCode'] = $attributes['course_code'];
            $params['mediumCode'] = $attributes['medium_code'];
            $params['subjectCode'] = $attributes['subject_code'];
            $params['resultFormat'] = \common\models\caching\ModelCache::RETURN_TYPE_OBJECT;
            $params['resultCount'] = \common\models\caching\ModelCache::RETURN_ONE;
            $params['orderBy'] = ['pcp_batch.id' => SORT_DESC];

            $model = PcpBatch::findByStudyCenterId($attributes['study_center_id'], $params);
            if ($model !== NULL) {
                $nameLastStr = (int) substr($model->name, strlen($namePrefix));
                $nameLastStr = $nameLastStr+1;
            }
        }

        return  $namePrefix.''.str_pad($nameLastStr,2,"0",STR_PAD_LEFT);
    }
}
