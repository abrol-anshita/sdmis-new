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

}
