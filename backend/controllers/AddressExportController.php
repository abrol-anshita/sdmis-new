<?php

namespace backend\controllers;

use Yii;
use common\models\search\AddressExportSearch;
use common\models\Block;
use common\models\StudentExamSubject;
use common\models\StudentAddress;
use common\models\Stream;
use common\models\AuthItem;
use yii\web\UploadedFile;

class AddressExportController extends AdminController
{

    private $stateData;
    private $districtData;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::ADDRESS_EXPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::ADDRESS_EXPORT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new AddressExportSearch;
        $searchModel->scenario = AddressExportSearch::SCENARIO_FORM;
        return $this->render('address-export', [
            'model' => $searchModel,
            'tab' => 'form'
        ]);
    }

    public function actionUploadCsv()
    {
        if (!Yii::$app->user->can(AuthItem::ADDRESS_EXPORT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new AddressExportSearch;
        $searchModel->scenario = AddressExportSearch::SCENARIO_UPLOAD_CSV;
        return $this->render('address-export', [
            'model' => $searchModel,
            'tab' => 'uploadCSV'
        ]);
    }

    public function actionExport()
    {
        if (!Yii::$app->user->can(AuthItem::ADDRESS_EXPORT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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

                    if (isset($data['studentAddresses']) && !empty($data['studentAddresses'])) {
                        $data['permanent_address'] = $data['correspondance_address'] = [];
                        foreach ($data['studentAddresses'] as $address) {
                            if ($address['address_type'] == 0) {
                                $data['permanent_address'] = $address;
                            } else {
                                $data['correspondance_address'] = $address;
                            }
                        }
                        $addressData = ($data['same_as_permanent_address'] == 1) ? $data['permanent_address'] : $data['correspondance_address'];
                        if (!empty($addressData)) {
                            $district = $this->getDistrictName($addressData['district_code']);
                            $state = $this->getStateName($addressData['state_code']);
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
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionExportFromCsv()
    {
        if (!Yii::$app->user->can(AuthItem::ADDRESS_EXPORT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $searchModel = new AddressExportSearch;

        try {

            $postParams = \Yii::$app->request->post();
            if (!isset($postParams['submit']) || ($postParams['submit'] != 'csvFormat' && $postParams['submit'] != 'export')) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Not a valid action'));
            }

            if (!isset($postParams['submit']) || ($postParams['submit'] != 'csvFormat' && $postParams['submit'] != 'export')) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Not a valid action'));
            }

            $searchModel->load($postParams);
            // print_r($postParams);
            if (empty($searchModel->identity_type)) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Not a valid student identity type'));
            }

            if ($postParams['submit'] == 'csvFormat') {
                $filename = "Student_Details" . time() . '.csv';
                $headerFields = [
                    0 => $searchModel->identity_type,
                ];

                $output = "";
                for ($f = 0; $f < count($headerFields); $f++) {
                    $output .= '"' . $headerFields[$f] . '",';
                }
                $output .= "\r\n";

                header('Content0-type: text/csv');
                header('Content-Disposition: attachment; filename=' . $filename);
                echo $output;
                Yii::$app->end();
            }

            $uploadedCSVFile = UploadedFile::getInstance($searchModel, 'csv_file');

            if (!$uploadedCSVFile) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Please upload a valid CSV file'));
            }

            $fh = fopen($uploadedCSVFile->tempName, 'r');

            $headerRow = fgetcsv($fh);
            if (!isset($headerRow[0]) || ($headerRow[0] != AddressExportSearch::IDENTITY_TYPE_REFERENCE_NO && $headerRow[0] != AddressExportSearch::IDENTITY_TYPE_ENROLLMENT_NO)) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Not a valid identity header'));
            }

            $identityArr = [];
            while ($line = fgetcsv($fh)) {
                $identityArr[] = $line[0];
            }

            if (count($identityArr) == 0) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Please provide ' . $headerRow[0]));
            }
            $postParams = \Yii::$app->request->post();
            $postParams['AddressExportSearch']['identity_type'] = $headerRow[0];
            $postParams['identityArr'] = $identityArr;
            $searchModel->scenario = AddressExportSearch::SCENARIO_UPLOAD_CSV;

            $records = $searchModel->search($postParams, TRUE);
            // echo '<pre>'; print_r($records);die;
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

                    if (isset($data['studentAddresses']) && !empty($data['studentAddresses'])) {
                        $data['permanent_address'] = $data['correspondance_address'] = [];
                        foreach ($data['studentAddresses'] as $address) {
                            if ($address['address_type'] == 0) {
                                $data['permanent_address'] = $address;
                            } else {
                                $data['correspondance_address'] = $address;
                            }
                        }
                        $addressData = ($data['same_as_permanent_address'] == 1) ? $data['permanent_address'] : ((count($data['correspondance_address']) > 0 && $searchModel->address_type == AddressExportSearch::ADDRESS_TYPE_CORR) ? $data['correspondance_address'] : $data['permanent_address']);
                        if (!empty($addressData)) {
                            $district = $this->getDistrictName($addressData['district_code']);
                            $state = $this->getStateName($addressData['state_code']);
                            $studentAddress = $addressData['house_number'] . ' ' . $addressData['street'] . ' ' . $addressData['village'] . ', ' . $district . ', ' . $state . ', ' . $addressData['pincode'];
                            $output .= '"' . $studentAddress . '",';
                        }
                    }
                    $output .= "\r\n";
                }
            }
            header('Content-type: text/csv');
            header('Content-Disposition: attachment; filename=' . $filename);
            echo $output;
            Yii::$app->end();
        } catch (\Exception $ex) {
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

    private function getDistrictName($districtCode)
    {
        if(empty($this->districtData[ $districtCode ])){
            $district = \common\models\location\District::getName($districtCode,['selectCols' => 'name']);
            $this->districtData[ $districtCode ] = $district;
        }
        return $this->districtData[ $districtCode ];
    }

    private function getStateName($stateCode)
    {
        if(empty($this->stateData[ $stateCode ])){
            $state = \common\models\location\State::getName($stateCode,['selectCols' => 'name']);
            $this->stateData[ $stateCode ] = $state;
        }
        return $this->stateData[ $stateCode ];
    }
}
