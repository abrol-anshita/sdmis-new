<?php

namespace backend\controllers\report;

use Yii;

/**
 * Description of AccountController
 *
 * @author Pawan
 */
class AccountController extends \backend\controllers\AdminController
{

    public $regionalCode = NULL;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasMakerRole() && !Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAccountantRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        if (Yii::$app->user->hasMakerRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $this->regionalCode = $userConnectionModel['regional_code'];
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $model = new \common\models\report\AccountSearchForm;
        if ($this->regionalCode !== NULL) {
            $model->regional_code = $this->regionalCode;
        }
        $dataProvider = $model->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'model' => $model,
                    'accounts' => $dataProvider]);
    }

    public function actionRegistration()
    {
        $selectParams = [
            'student.stream_code', 'student.block_code',
            new \yii\db\Expression("(CASE WHEN student_fee.module = 'REGISTRATION' THEN 'ACADEMIC_FEE' END) feeType"),
            new \yii\db\Expression("COUNT(CASE WHEN student_fee.module = 'REGISTRATION' THEN student_id END) totalStudent"),
            new \yii\db\Expression("SUM(CASE WHEN student_fee.module = 'REGISTRATION' THEN total_fee END) amount"),
        ];

        $report = \common\models\Student::find()
                ->select($selectParams)
                ->innerJoin('student_fee', 'student_fee.student_id = student.id')
                ->where('student.pay_status = :payStatus', [':payStatus' => \common\models\Student::PAY_STATUS_PAID])
                ->andWhere(['IN', 'student.application_status', [\common\models\Student::APPLICATION_STATUS_APPROVED, \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]])
                ->groupBy(['student.stream_code', 'student.block_code'])
                ->asArray()
                ->all();
        
        return $this->render('registration', ['reports' => $report]);
    }

    public function actionExamFee()
    {
        $selectParams = [
            'student.stream_code', 'student.block_code',
            new \yii\db\Expression("(CASE WHEN student_fee.module = 'EXAM_FEE' THEN 'EXAM_FEES' END) feeType"),
            new \yii\db\Expression("COUNT(CASE WHEN student_fee.module = 'EXAM_FEE' THEN student_id END) totalStudent"),
            new \yii\db\Expression("SUM(CASE WHEN student_fee.module = 'EXAM_FEE' THEN total_fee END) amount"),
        ];

        $report = \common\models\Student::find()
                ->select($selectParams)
                ->innerJoin('student_fee', 'student_fee.student_id = student.id')
                ->where('student.pay_status = :payStatus', [':payStatus' => \common\models\Student::PAY_STATUS_PAID])
                ->andWhere(['IN', 'student.application_status', [\common\models\Student::APPLICATION_STATUS_APPROVED, \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]])
                ->groupBy(['student.stream_code', 'student.block_code'])
                ->asArray()
                ->all();
        
        return $this->render('exam-fee', ['reports' => $report]);
    }

    public function actionEservice()
    {
        $selectParams = [
            'eservice.id As eservice_id', 'eservice.title As eservice_name',
            new \yii\db\Expression("COUNT(se.student_id) totalStudent"),
            new \yii\db\Expression("SUM(CASE WHEN sf.module = 'E_SERVICES' THEN sf.total_fee END) amount"),
        ];

        $report = \common\models\Eservice::find()
                ->select($selectParams)
                ->innerJoin('student_eservice se', 'se.eservice_id = eservice.id')
                ->innerJoin('student_fee sf', 'se.student_fees_id = sf.id')
                ->groupBy("eservice.id, eservice.title")
                ->asArray()
                ->all();

        return $this->render('eservice', ['reports' => $report]);
    }

    public function actionRecheck()
    {
        $selectParams = [
            'student.stream_code', 'student.block_code',
            new \yii\db\Expression("(CASE WHEN student_fee.module = 'RECHECK_FEE' THEN 'RECHECK_FEE' END) feeType"),
            new \yii\db\Expression("COUNT(CASE WHEN student_fee.module = 'RECHECK_FEE' THEN student_id END) totalStudent"),
            new \yii\db\Expression("SUM(CASE WHEN student_fee.module = 'RECHECK_FEE' THEN total_fee END) amount"),
        ];

        $report = \common\models\Student::find()
                ->select($selectParams)
                ->innerJoin('student_fee', 'student.id = student_fee.student_id')
                ->where('student.pay_status = :payStatus', [':payStatus' => \common\models\Student::PAY_STATUS_PAID])
                ->andWhere(['IN', 'application_status', [\common\models\Student::APPLICATION_STATUS_APPROVED, \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]])
                ->groupBy(['student.stream_code', 'student.block_code'])
                ->asArray()
                ->all();
        
        return $this->render('recheck', ['reports' => $report]);
        
    }
    
    public function actionTmaFee()
    {
        $selectParams = [
            'student.stream_code', 'student.block_code',
            new \yii\db\Expression("(CASE WHEN student_fee.module = 'TMA_FEE' THEN 'TMA_FEE' END) feeType"),
            new \yii\db\Expression("COUNT(CASE WHEN student_fee.module = 'TMA_FEE' THEN student_id END) totalStudent"),
            new \yii\db\Expression("SUM(CASE WHEN student_fee.module = 'TMA_FEE' THEN total_fee END) amount"),
        ];
        

        $report = \common\models\Student::find()
                ->select($selectParams)
                ->innerJoin('student_fee', 'student.id = student_fee.student_id')
                ->where('student.pay_status = :payStatus', [':payStatus' => \common\models\Student::PAY_STATUS_PAID])
                ->andWhere(['IN', 'application_status', [\common\models\Student::APPLICATION_STATUS_APPROVED, \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]])
                ->groupBy(['student.stream_code', 'student.block_code'])
                ->asArray()
                ->all();
        
        return $this->render('tma-fee', ['reports' => $report]);
    }

}
