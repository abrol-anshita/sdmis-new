<?php

namespace backend\controllers;

use Yii;
use common\models\LogStudentDelete;
use common\models\search\LogStudentDeleteSearch;
use common\models\AuthItem;


/**
 * Description of LogStudentDeleteController
 *
 * @author Jaspreet Kaur
 */
class LogStudentDeleteController extends AdminController
{
    public function beforeAction($action)
    {

        if (!Yii::$app->user->hasModulePermission(AuthItem::LOG_STUDENT_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::LOG_STUDENT_DELETE_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new LogStudentDeleteSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionExport()
    {
        // Checking if the user has permission to export
        if (!Yii::$app->user->can(AuthItem::LOG_STUDENT_EXPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = new \common\models\search\LogStudentDeleteSearch;
            $searchParams = \Yii::$app->request->queryParams;
            $records = $model->search($searchParams, TRUE);
            if (empty($records)) {
                throw new \components\exceptions\AppException(Yii::t('app', 'No Records found for export'));
            }

            $filename = "Log_Student_Delete_" . time() . '.csv';

            // Set the header for the CSV file
            $headerFields = [
                0 => 'Sr.No',
                1 => 'Stream Code',
                2 => 'Block Code',
                3 => 'Course Name',
                4 => 'Student Name',
                5 => 'Master Name',
                6 => 'Email',
                7 => 'Mobile',
                8 => 'Registration Date',
                9 => 'Last Modified Date',
            ];

            $output = "";

            // Add the header to the output
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }

            $output .= "\r\n";

            // Get the stream, block and course data for the export
            $streamData = \components\Helper::buildModelData(\common\models\Stream::getAll(['selectCols' => ['code','name']]),'code');
            $blockData = \components\Helper::buildModelData(\common\models\Block::getAll(['selectCols' => ['code','name']]),'code');
            $courseData = \components\Helper::buildModelData(\common\models\Course::getAll(['selectCols' => ['code','name']]),'code');
            if (!empty($records)) {
                $count = 1;
                foreach ($records as $data) {
                    $output .= ('"' . $count++ . '",');
                    $output .= '"' . $streamData[$data['stream_code']] . '",';
                    $output .= '"' . $blockData[$data['block_code']] . '",';
                    $output .= '"' . $courseData[$data['course_code']] . '",';
                    $output .= ('"' . $data['name'] . '",');
                    $output .= ('"' . $data['master_name'] . '",');
                    $output .= ('"' . \components\Helper::emailMasking($data['email']) . '",');
                    $output .= ('"' . \components\Helper::mobileMasking($data['mobile_no']) . '",');
                    $output .= ('"' . $data['registration_date'] . '",');
                    $output .= ('"' . $data['last_modified_date'] . '",');

                    $output .= "\r\n";
                }
            }

            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename=' . $filename);
            echo $output;
            exit;
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
}
