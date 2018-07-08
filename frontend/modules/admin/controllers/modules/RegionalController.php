<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;
/**
 * Description of RegionalController
 *
 * @author Pawan Kumar
 */
class RegionalController extends \frontend\modules\admin\controllers\AdminController
{

    private $regionalCenterCode = 1;

    public function beforeAction($action)
    {
//        if (!Yii::$app->user->hasRegionalCenterUser()) {
//            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
//        }

//        $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
//        if ($userConnection == NULL && empty($userConnection['regional_code'])) {
//            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
//        }

        //$this->regionalCenterCode = $userConnection['regional_code'];


        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        //Total Student In 
        $params = [
            'selectCols' => [new \yii\db\Expression('COUNT(student.id) AS total, course_code, pay_status')],
            'resultCount' => 'all'
        ];

        $totalStudents = \common\models\Student::findByRegionalCode($this->regionalCenterCode, $params);

        $params['groupBy'] = 'course_code,pay_status';
        $params['streamCode'] = \common\models\Stream::STREAM_1ID;
        $paidUnpaidFirstStreamStudents = \common\models\Student::findByRegionalCode($this->regionalCenterCode, $params);

        $params['streamCode'] = \common\models\Stream::STREAM_2ID;
        $paidUnpaidSecondStreamStudents = \common\models\Student::findByRegionalCode($this->regionalCenterCode, $params);

        return $this->render('index', [
                    'totalStudents' => $totalStudents,
                    'firstStream' => $paidUnpaidFirstStreamStudents,
                    'secondStream' => $paidUnpaidSecondStreamStudents
        ]);
    }

}
