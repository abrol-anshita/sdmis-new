<?php

namespace common\models;

use Yii;
use common\models\base\DownloadExaminationPaper as BaseDownloadExaminationPaper;

/**
 * Description of DownloadExaminationPaper
 *
 * @author Pawan Kumar
 */
class DownloadExaminationPaper extends BaseDownloadExaminationPaper
{

    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['ipaddress', 'useragent', 'origin']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'ipaddress' => 'cleanEncodeUTF8',
                        'useragent' => 'cleanEncodeUTF8',
                        'origin' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'ipaddress' => 'cleanEncodeUTF8',
                        'useragent' => 'cleanEncodeUTF8',
                        'origin' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }
    
    public function saveDownloadLogs($data)
    {
        try {
            $model = new DownloadExaminationPaper;
            $model->isNewRecord = TRUE;
            $model->setAttributes($data);
            if ($model->save()) {
                return TRUE;
            }
        }
        catch (Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return FALSE;
    }

}
