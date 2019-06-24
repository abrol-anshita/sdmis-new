<?php

namespace common\models;

use Yii;
use common\models\base\CenterRegistrationDocument as BaseCenterRegistrationDocument;

/**
 * Description of CenterRegistrationDocument
 *
 * @author Amit Handa
 */
class CenterRegistrationDocument extends BaseCenterRegistrationDocument
{

    const TYPE_ADHAR_CARD = 1;
    const TYPE_CASTE_CERTIFICATE = 2;
    const TYPE_DISABLITY_CERTIFICATE = 3;
    CONST TYPE_EX_SERVICEMAN_CERTIFICATE = 4;
    CONST TYPE_EDUCATIONAL_CERTIFICATE = 5;
    CONST TYPE_PROFESSIONAL_CERTIFICATE = 6;
    CONST TYPE_ADDRESS_PROFF = 7;
    CONST TYPE_EXPERIENCE_CERTIFICATE = 8;
    CONST TYPE_REGULAR_EMPLOYMENT_DETAILS = 9;
    CONST TYPE_ADDITIONAL_DOCUMENTS = 10;
    CONST TYPE_EXPLOYER_DOCUMENTS = 11;
    CONST TYPE_PHOTO = 12;
    CONST TYPE_SIGNATURE = 13;

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ]
        ];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['centerRegistrationId'])) {
            $modelAQ->andWhere($tableName . '.center_registration_id =:centerRegistrationId', [':centerRegistrationId' => $params['centerRegistrationId']]);
        }
        
        if (isset($params['mediaId'])) {
            $modelAQ->andWhere($tableName . '.media_id =:mediaId', [':mediaId' => $params['mediaId']]);
        }
        
        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['joinMedia'])) {
            $modelAQ->{$params['joinMedia']}('media', 'media.id = center_registration_document.media_id');
        }
        
        if (isset($params['type'])) {
            if(is_array($params['type'])){
                $modelAQ->andWhere(['IN', $tableName . '.type', $params['type']]);
            }else{
                $modelAQ->andWhere($tableName . '.type =:type', [':type' => $params['type']]);
            }
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByCenterRegistrationId($centerRegistrationId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['centerRegistrationId' => $centerRegistrationId], $params));
    }

    public function saveDocument($centerRegistrationId, $mediaId, $params = [])
    {
        $centerRegistrationDocs = self::findByParams([
                    'centerRegistrationId' => $centerRegistrationId,
                    'mediaId' => $mediaId,
                    'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (!empty($centerRegistrationDocs)) {
            $centerRegistrationDocs->delete();
        }

        try {
            $this->isNewRecord = true;
            $this->center_registration_id = $centerRegistrationId;
            $this->media_id = $mediaId;
            $this->setAttributes($params);
            $this->save();
        }
        catch (\Exception $ex) {
            throw $ex;
        }

        return $this;
    }

    public static function getType()
    {
        return [
            self::TYPE_ADHAR_CARD => 'AADHAAR CARD',
            self::TYPE_CASTE_CERTIFICATE => 'CASTE CERTIFICATE',
            self::TYPE_DISABLITY_CERTIFICATE => 'DISABLITY CERTIFICATE',
            self::TYPE_EX_SERVICEMAN_CERTIFICATE => 'EX SERVICEMAN CERTIFICATE',
            self::TYPE_EDUCATIONAL_CERTIFICATE => 'EDUCATIONAL CERTIFICATE',
            self::TYPE_PROFESSIONAL_CERTIFICATE => 'PROFESSIONAL CERTIFICATE',
            self::TYPE_ADDRESS_PROFF => 'ADDRESS PROOF',
            self::TYPE_EXPERIENCE_CERTIFICATE => 'EXPERIENCE CERTIFICATE',
            self::TYPE_REGULAR_EMPLOYMENT_DETAILS => 'REGULAR EMPLOYMENT DETAILS',
            self::TYPE_ADDITIONAL_DOCUMENTS => 'ADDITIONAL DOCUMENTS',
            self::TYPE_EXPLOYER_DOCUMENTS => 'EMPLOYER DOCUMENT',
            self::TYPE_PHOTO => 'PHOTO',
            self::TYPE_SIGNATURE => 'SIGNATURE'
        ];
    }

    public static function getTypeDropdown()
    {
        return [
            self::TYPE_PHOTO => 'Passport photo',
            self::TYPE_SIGNATURE => 'Signature',
            self::TYPE_ADHAR_CARD => 'Aadhar card',
            self::TYPE_CASTE_CERTIFICATE => 'Caste Certificate',
            self::TYPE_ADDRESS_PROFF => 'Address Proof Document',
            self::TYPE_DISABLITY_CERTIFICATE => 'Disablity Certificate (if Applicable)',
            self::TYPE_EX_SERVICEMAN_CERTIFICATE => 'Ex-serviceman Certificate (if Applicable)',
            self::TYPE_EDUCATIONAL_CERTIFICATE => 'Educational Certificate',
            self::TYPE_PROFESSIONAL_CERTIFICATE => 'Professional Certificate',
            self::TYPE_EXPERIENCE_CERTIFICATE => 'Experience Certificate',
            // self::TYPE_REGULAR_EMPLOYMENT_DETAILS => 'Regular Employment Certificate',
            self::TYPE_EXPLOYER_DOCUMENTS => 'Employer Certificate',
            self::TYPE_ADDITIONAL_DOCUMENTS => 'Additional Certificate',
        ];
    }

    public static function getDropdownTypeName($id)
    {
        $data = self::getTypeDropdown();
        if (array_key_exists($id, $data)) {
            return $data[$id];
        }
        return '';
    }

    public static function getTypeName($id)
    {
        $data = self::getType();
        if (array_key_exists($id, $data)) {
            return $data[$id];
        }
        return 'Invalid Value';
    }

    public static function getApplicantDocuments($centerRegistrationId, $params = [])
    {
        $queryParams = [
            'selectCols' => [
                'media.id AS mediaId', 'center_registration_document.id', 'center_registration_document.type', 'media.cdn_path',
            ],
            'joinMedia' => 'innerJoin',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ];
        $queryParams = \yii\helpers\ArrayHelper::merge($queryParams, $params);

        $applicantDocuments = \common\models\ApplicantDocument::findByApplicantId($centerRegistrationId, $queryParams);
        if (empty($applicantDocuments)) {
            return [];
        }
        return \yii\helpers\ArrayHelper::map($applicantDocuments, 'type', 'cdn_path');
    }

}
