<?php

namespace api\controllers\service\v1;

use Yii;
use common\models\Student;

/**
 * Description of ScriptController
 *
 * @author Nitish Mallick
 */
class ScriptController extends \api\controllers\service\base\BaseApiController
{
    protected $authentication = FALSE;
    
    public function actionGenerateReferenceNo()
    {
        $students = Student::find()
                        ->select('id')
                        ->where(['pay_status' => 1, 'existing_learner' => 0])
                        ->andWhere('reference_no IS NULL')
                        ->andWhere('regional_code is NOT NULL')
                        ->asArray()->all();
        foreach ($students as $value) {
            Student::generateReferenceNumber($value['id']);
        }
        
        return $this->outputResponse($this->statusCode, $model->errors, [
                        'message' => 'Student Reference No generated successfully.'
        ]);
    }

}
