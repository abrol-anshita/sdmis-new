<?php

namespace backend\controllers\traits;

use common\models\Student;
use ModelCache;
use common\models\AuthItem;

use Yii;

/**
 *
 * @author Anshita
 */
trait StudentDeleteTrait
{

    public function actionUnpaidDelete()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        if (!Yii::$app->user->can(AuthItem::STUDENT_UNPAID_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $query = \common\models\Student::find()->where(['pay_status' => 0]);

        $subQuery = \common\models\Transaction::find()->select(new \yii\db\Expression('1'));

        $subQuery->andWhere("transaction.student_id = student.id");

        $subQuery2 = \common\models\BleapStudentLog::find()->select(new \yii\db\Expression('1'));

        $subQuery2->andWhere("bleap_student_log.student_id = student.id");

        $query->select(['id']);
        $query->andWhere(['NOT EXISTS', $subQuery]);
        $query->andWhere(['NOT EXISTS', $subQuery2]);
        $query->andWhere('enrollment_no IS  NULL');
        $query->andWhere('reference_no IS NULL');
        $query->andWhere(['application_status' => 0]);
        //$query ->andWhere(['is_processed' => Student::IS_NOT_PROCESS]);
        $query->andWhere(new \yii\db\Expression("from_unixtime(student.created_on) < (now() - INTERVAL 600 DAY)"));
        $query->limit(50);
        $students =  $query->asArray()->all();

        if (empty($students)) {
            return FALSE;
        }

        $studentData = \yii\helpers\ArrayHelper::getColumn($students, 'id');
        foreach ($studentData as $id) {
            Student::deleteSingle($id);
        }
    }

    //    public static function deleteSingle($id)
    //    {
    //        $model = \common\models\Student::findById($id,
    //                ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
    //        if ($model->pay_status == \common\models\Student::PAY_STATUS_UNPAID) {
    //            $transaction = \Yii::$app->db->beginTransaction();
    //            try {
    ////                $childStudentModel = Student::findByParentChildId($model->id, [
    ////                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
    ////                ]);
    ////                if(!empty($childStudentModel)){
    ////                    $childStudentModel->parent_child_id = NULL;
    ////                    $childStudentModel->save(true, ['parent_child_id']);
    ////                }
    //                $dummyData = $model->getAllStudentChildData($model);
    //                $modified = max($dummyData['studentModified']);
    //                echo $modified;exit;
    //                // save data in deleted_paid_student table
    //                $deletedStudent = new \common\models\LogStudentDelete;
    //                $deletedStudent->name = $model->name;
    //                $deletedStudent->email = $model->email;
    //                $deletedStudent->mobile_no = $model->mobile_no;
    //                $deletedStudent->stream_code = $model->stream_code;
    //                $deletedStudent->block_code =$model->block_code;
    //                $deletedStudent->course_code = $model->course_code;
    //                $deletedStudent->master_name = $model->master_name;
    //                $deletedStudent->data = \yii\helpers\Json::encode($dummyData); // json encode them
    //                $deletedStudent->created_by = Yii::$app->user->identity->id; // json encode them
    //                $deletedStudent->registration_date = date('Y-m-d',$model->created_on);
    //                $deletedStudent->last_modified_date = $modified;
    //                if(!$deletedStudent->save()){
    //                    print_r($deletedStudent->errors) ;exit;
    //                }
    //               // $model->delete();
    //                $transaction->commit();exit;
    //                
    //            } catch (Exception $ex) {
    //                $transaction->rollBack();
    //                throw new \components\exceptions\AppException($ex->getMessage());
    //            }
    //            return $this->redirect(\yii\helpers\Url::toRoute(['student/index']));
    //        }

    //}




}
