<?php

namespace backend\controllers;

use Yii;
use common\models\search\AddressExportSearch;
use common\models\Block;
use common\models\StudentExamSubject;
use common\models\StudentAddress;
use common\models\Stream;

class AddressExportController extends AdminController
{

    public function actionIndex()
    {
        $searchModel = new AddressExportSearch;
        return $this->render('address-export', [
                    'model' => $searchModel,
        ]);
    }

    public function actionExport()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $searchModel = new AddressExportSearch;
        try {
            $records = $searchModel->search(\Yii::$app->request->queryParams, TRUE);
            if (empty($records)) {
                throw new \components\exceptions\AppException(Yii::t('app', 'No students to export address'));
            }
            $filename = "Address_Details" . time() . '.csv';
            $headerFields = [
                0 => 'Reference No',
                1 => 'Enrollment No',
                2 => 'Student Name',
                3 => 'Address',
            ];

            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }

            $output .= "\r\n";
            if (!empty($records)) {
                foreach ($records as $data) {
                    $output .= '"' . $data['reference_no'] . '",';
                    $output .= '"' . $data['enrollment_no'] . '",';
                    $output .= '"' . $data['name'] . '",';
                    
                    if(isset($data['studentAddresses']) && !empty($data['studentAddresses'])){
                        $data['permanent_address'] = $data['correspondance_address'] = [];
                        foreach ($data['studentAddresses'] as $address){
                            if($address['address_type'] == 0){
                                $data['permanent_address'] = $address;
                            }
                            else{
                                 $data['correspondance_address'] = $address;
                            }
                        }
                        $addressData = ($data['same_as_permanent_address'] == 1) ? $data['permanent_address'] : $data['correspondance_address'];
                        if (!empty($addressData)) {
                            $district = \common\models\location\District::getName($addressData['district_code']);
                            $state = \common\models\location\State::getName($addressData['state_code']);
                            $studentAddress = $addressData['house_number'] . ' ' . $addressData['street'] . ' ' . $addressData['village'] . ', ' . $district . ', ' . $state . ', ' . $addressData['pincode'];
                            $output .= '"' . $studentAddress . '",';
                        }
                    }
                    $output .= "\r\n";
                }
            }
            header('Content0-type: text/csv');
            header('Content-Disposition: attachment; filename=' . $filename);
            echo $output;
            Yii::$app->end();
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionGetBlockCodeArr()
    {
        $type = Yii::$app->request->post('type');

        if (empty($type)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        $params = [];
        if ($type == AddressExportSearch::TYPE_REGISTRATION) {
            $params['inStreamCode'] = [Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_3CODE, Stream::STREAM_4CODE, Stream::STREAM_5CODE];
            $params['streamName'] = true;
        }
        $defaultArr = Block::getBlockStreamDropdown($params);
        if ($type == AddressExportSearch::TYPE_ON_DEMAND) {
            $defaultArr = [Block::STREAM_3BLOCK_1_CODE => 'Block 1', Block::STREAM_3BLOCK_2_CODE => 'Block 2'];
        }
        if ($type == AddressExportSearch::TYPE_PUBLIC_EXAM) {
            $defaultArr = StudentExamSubject::getExamMonthArr();
        }
        $template = $this->renderPartial('/common/api/_dropdown.php', ['dropdownArr' => $defaultArr, 'prompt' => 'Select Block']);

        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

}
