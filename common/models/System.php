<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\models;

use Yii;
use common\models\base\System as BaseSystem;
/**
 * Description of System
 *
 * @author Pawan
 */
class System extends BaseSystem
{

    const TYPE = 'MAINTENANCE';

    public static function checkSystemSutdown()
    {
        $systemData = System::find()
                ->where('type=:type', [':type' => self::TYPE])
                ->asArray()
                ->one();

        if (!empty($systemData)) {
            $dataArr = json_decode($systemData['json_data'], true);
            if (isset($dataArr) && $dataArr['status']) {
                return [
                    'status' => 1,
                    'message' => $dataArr['message']
                ];
            }
        }

        return [];
    }

}
