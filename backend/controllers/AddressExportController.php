<?php

namespace backend\controllers;

use Yii;
use common\models\search\AddressExportSearch;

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
       $searchModel = new AddressExportSearch;
        try {          
            $dataProvider = $searchModel->search(\Yii::$app->request->queryParams,TRUE);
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
            $addressData = $dataProvider;         
            if (!empty($addressData)) {
                foreach ($addressData as $address) {

                    $district = \common\models\location\District::getName($address['district_code']);
                    $state = \common\models\location\State::getName($address['state_code']);
                    $studentAddress = $address['house_number'].' '.$address['street'].' '.$address['village'].', '.$district.', '.$state.', '.$address['pincode'];

                    $output .= '"' . $address['reference_no'] . '",';
                    $output .= '"' . $address['enrollment_no'] . '",';
                    $output .= '"' . $address['name'] . '",';
                    $output .= '"' . $studentAddress . '",';
                    $output .= "\r\n";
                }
            }
            header('Content0-type: text/csv');
            header('Content-Disposition: attachment; filename='.$filename);
            echo $output;
            Yii::$app->end();
        }
        catch (\Exception $ex) { 
           throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
}
