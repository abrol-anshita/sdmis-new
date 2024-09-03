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

    const TYPE_REGISTRATION_CETIFICATE = 1;
    const TYPE_ASSOCIATION_RULES_REGULATION = 2;
    const TYPE_LIST_MEMBERS_GOVERNING_BODY = 3;
    CONST TYPE_RESOLUITION_OF_MANAGEMENT = 4;
    CONST TYPE_AFFILIATION_LETTER = 5;
    CONST TYPE_AUDITED_STATEMENT = 6;
    CONST TYPE_TEACHERS_INDICATING = 7;
    CONST TYPE_LABORATORIES_PHOTOGRAPHS = 8;
    CONST TYPE_LAND_PERTAINING = 9;
    CONST TYPE_APPLICANT_PRINCIPAL = 10;
    CONST TYPE_COORDINATOR_PROFORMA = 11;
    CONST TYPE_MOU = 12;
    CONST TYPE_REHABILITATION_RECOGNITION_APPROVAL = 13;
    CONST TYPE_SPECIAL_TEACHER_LIST = 14;
    CONST TYPE_REGIONAL_MEDIUM_COPY = 15;
    const TYPE_CENTER_COORDINATOR_PHOTO = 16;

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
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['center_registration_id','media_id','type','is_approved']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'center_registration_id' => 'cleanEncodeUTF8',
                        'media_id' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'is_approved' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'center_registration_id' => 'cleanEncodeUTF8',
                        'media_id' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'is_approved' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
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
            self::TYPE_REGISTRATION_CETIFICATE => 'Ceritificate of Registration',
            self::TYPE_ASSOCIATION_RULES_REGULATION => 'Memorandum of Association and Rules and Regulation',
            self::TYPE_LIST_MEMBERS_GOVERNING_BODY => 'List of Members of the Governing Body',
            self::TYPE_RESOLUITION_OF_MANAGEMENT => 'Resolution of the Management',
            self::TYPE_AFFILIATION_LETTER => 'Letter of Affiliation from recognized board',
            self::TYPE_AUDITED_STATEMENT => 'Audited Statement of income',
            self::TYPE_TEACHERS_INDICATING => 'Teachers List',
            self::TYPE_LABORATORIES_PHOTOGRAPHS => 'Phorographs of the laboratories',
            self::TYPE_LAND_PERTAINING => 'Documents pertaining to the Land',
            self::TYPE_APPLICANT_PRINCIPAL => 'Affidavit filled by the principal',
            self::TYPE_COORDINATOR_PROFORMA => 'Proforma for appointment',
            self::TYPE_MOU => 'MOU duly filled',
            self::TYPE_REHABILITATION_RECOGNITION_APPROVAL => 'Recognition/Approval from Rehabilitation',
            self::TYPE_SPECIAL_TEACHER_LIST => 'List of special teacher/instructors',
            self::TYPE_REGIONAL_MEDIUM_COPY => 'English translated copy of documents attested by Notary',
            self::TYPE_CENTER_COORDINATOR_PHOTO => 'Center Coordinator Photo',
        ];
    }

    public static function getTypeDropdown()
    {
        return [
            self::TYPE_CENTER_COORDINATOR_PHOTO => 'Center Coordinator Photo',
            self::TYPE_REGISTRATION_CETIFICATE => 'Copy of the Certificate of Registration of the Society',
            self::TYPE_REGISTRATION_CETIFICATE => 'Copy of the Certificate of Registration of the Society',
            self::TYPE_ASSOCIATION_RULES_REGULATION => 'Copy of the Memorandum of Association and Rules and Regulation.',
            self::TYPE_LIST_MEMBERS_GOVERNING_BODY => 'List of Members of the Governing Body of the Society with their occupations and addresses',
            self::TYPE_RESOLUITION_OF_MANAGEMENT => 'Resolution of the Management for taking up Open Schooling courses with Signature',
            self::TYPE_AFFILIATION_LETTER => 'Letter of affiliation from a recognized board(not applicable for SAIED)',
            self::TYPE_AUDITED_STATEMENT => 'Audited Statement of income and expenditure of the Society for the past three years.',
            self::TYPE_TEACHERS_INDICATING => 'List of teachers indicating their qualifications,designations,experience,lengthofservice in the institution.',
            self::TYPE_LABORATORIES_PHOTOGRAPHS => 'Four photographs of the laboratories and the building of the school',
            self::TYPE_LAND_PERTAINING => 'Copy of Documents pertaining to the Land of the school(lease/ownership)',
            self::TYPE_APPLICANT_PRINCIPAL => 'Affidavit duly filled by the Principal of the applicant',
            self::TYPE_COORDINATOR_PROFORMA => 'Proforma for appointment of co-ordinator',
            self::TYPE_MOU => 'MOU duly filled in',
            self::TYPE_REHABILITATION_RECOGNITION_APPROVAL => 'Copy of recognition/approval from Rehabilitation  Council Of India/or having certificate of Registration under persons with Disability(PWD)Act,1995(For SAIED Institution) ',
            self::TYPE_SPECIAL_TEACHER_LIST => 'List of special teacher/instructors(if applicable)',
            self::TYPE_REGIONAL_MEDIUM_COPY => 'English translated copy of the documents duly at tested by Notary Public along with copy in Regional Medium.',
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
