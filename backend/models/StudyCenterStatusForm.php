<?php

namespace backend\models;

use common\models\caching\ModelCache;
use common\models\StudyCenterStatus;
use common\models\User;
use Yii;
use yii\base\Model;

/**
 * Description of StudyCenterStatusForm
 *
 * @author Jasbeer Singh
 */
class StudyCenterStatusForm extends Model
{
    public $supporting_document;

    public function rules()
    {
        return [
            [['supporting_document'], 'file', 'skipOnEmpty' => true, 'extensions' => ['png', 'jpg', 'jpeg', 'pdf', 'docx']],
        ];
    }

    public function uploadFile($file)
    {
        $uploadDir = \Yii::$app->params['upload.dir.back'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
        $fileName = time() . '_' . $file->name;
        $filePath = $uploadDir . '/' . $fileName;

        //saving the file to temporary folder
        if ($file->saveAs($filePath)) {

            $options = [
                'ProcessLocalFile' => true,
                'RenameFile' => true,
            ];
            $filePath = \Yii::getAlias('@webroot') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;

            $model = new \common\models\Media;
            return $model->processLocalFileAndCreateNewMedia($filePath, $options);
        }

        return false;
    }

    public function saveAddress($subjectExpertId = null)
    {
        if (empty($subjectExpertId)) {
            throw new \components\exceptions\AppException("Some thing went wrong while saving member!");
        }

        $permanentAddressModel = SubjectExpertAddress::findBySubjectExpertId($subjectExpertId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT, 'type' => SubjectExpertAddress::ADDRESS_TYPE_PERMANENT]);
        if (empty($permanentAddressModel)) {
            $permanentAddressModel = new SubjectExpertAddress;
            $permanentAddressModel->loadDefaultValues(true);
            $permanentAddressModel->subject_expert_id = $subjectExpertId;
            $permanentAddressModel->address_type = SubjectExpertAddress::ADDRESS_TYPE_PERMANENT;
        }

        $permanentAddressModel->address1 = $this->address1;
        $permanentAddressModel->address2 = $this->address2;
        $permanentAddressModel->address3 = $this->address3;
        $permanentAddressModel->country_code = $this->country_code;
        $permanentAddressModel->state_code = $this->state_code;
        $permanentAddressModel->district_code = $this->district_code;
        $permanentAddressModel->pincode = $this->pincode;
        $permanentAddressModel->save();

        $coresspondAddressModel = $permanentAddressModel = SubjectExpertAddress::findBySubjectExpertId($subjectExpertId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT, 'type' => SubjectExpertAddress::ADDRESS_TYPE_CORRESPONDENCE]);
        if (empty($coresspondAddressModel)) {
            $coresspondAddressModel = new SubjectExpertAddress;
            $coresspondAddressModel->loadDefaultValues(true);
            $coresspondAddressModel->subject_expert_id = $subjectExpertId;
            $coresspondAddressModel->address_type = SubjectExpertAddress::ADDRESS_TYPE_CORRESPONDENCE;
        }
        if ($this->same_as_permanent == true) {

            $coresspondAddressModel->address1 = $this->address1;
            $coresspondAddressModel->address2 = $this->address2;
            $coresspondAddressModel->address3 = $this->address3;
            $coresspondAddressModel->country_code = $this->country_code;
            $coresspondAddressModel->state_code = $this->state_code;
            $coresspondAddressModel->district_code = $this->district_code;
            $coresspondAddressModel->pincode = $this->pincode;

        } else {
            $coresspondAddressModel->address1 = $this->cores_address1;
            $coresspondAddressModel->address2 = $this->cores_address2;
            $coresspondAddressModel->address3 = $this->cores_address3;
            $coresspondAddressModel->country_code = $this->cores_country_code;
            $coresspondAddressModel->state_code = $this->cores_state_code;
            $coresspondAddressModel->district_code = $this->cores_district_code;
            $coresspondAddressModel->pincode = $this->cores_pincode;
        }
        $coresspondAddressModel->save();

    }

    public static function getFormStepsArr($key = null)
    {
        $list = [
            self::FORM_STEP_1 => self::SCENARIO_BASIC_DETAILS,
            self::FORM_STEP_2 => self::SCENARIO_OTHER_DETAILS,
            self::FORM_STEP_3 => self::SCENARIO_UPLOAD_DOCUMENT,
            self::FORM_STEP_4 => self::SCENARIO_REVIEW,
        ];
        if (!empty($key)) {
            return $list[$key];
        }
        return $list;
    }
}
