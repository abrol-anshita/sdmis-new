<?php

namespace backend\models;

use common\models\caching\ModelCache;
use common\models\SubjectExpert;
use common\models\SubjectExpertAddress;
use common\models\SubjectExpertApplication;
use common\models\SubjectExpertDocument;
use common\models\SubjectExpertEmployment;
use common\models\SubjectExpertQualification;
use common\models\SubjectExpertDetail;
use common\models\User;
use components\Helper;
use Yii;
use yii\base\Model;

/**
 * Description of SubjectExpertForm
 *
 * @author Jasbeer Singh
 */
class SubjectExpertForm extends Model
{
    public $id;
    public $guid;
    public $name;
    public $type;
    public $application_status;
    public $designation;
    public $date_of_birth;
    public $address1;
    public $address2;
    public $address3;
    public $country_code;
    public $state_code;
    public $district_code;
    public $pincode;
    public $same_as_permanent = 0;
    public $cores_address1;
    public $cores_address2;
    public $cores_address3;
    public $cores_country_code;
    public $cores_state_code;
    public $cores_district_code;
    public $cores_pincode;
    public $mobile;
    public $email;
    public $profile_media_id;
    public $aadhaar_media_id;
    public $document_media_id;
    public $employment_media_id;
    public $profile_media;
    public $aadhaar_media;
    public $document_media;
    public $employment_media;
    public $gender;
    public $experience_year;
    public $retirement_date;
    public $status;
    public $qualifications;
    public $employments;
    public $aadhaar_no;
    public $form_step;
    public $email_verified;
    public $mobile_verified;
    public $subject_code;
    public $subjects;
    public $level;
    public $password;
    public $verifypassword;

    const FORM_STEP_1 = 1;
    const FORM_STEP_2 = 2;
    const FORM_STEP_3 = 3;
    const FORM_STEP_4 = 4;    
    const SCENARIO_UPDATE = 'update';

    public function rules()
    {
        return [
            [['type', 'name', 'date_of_birth', 'gender', 'mobile', 'email', 'designation', 'experience_year', 'aadhaar_no', 'address1', 'address2', 'address3', 'country_code', 'state_code', 'district_code', 'cores_address1', 'cores_address2', 'cores_address3', 'cores_country_code', 'cores_state_code', 'cores_district_code', 'cores_pincode', 'level'], 'required'],
            [['password', 'verifypassword'], 'required', 'except' => self::SCENARIO_UPDATE],
            [['subjects', 'qualifications', 'employments'], 'required'],
            [['profile_media', 'aadhaar_media', 'document_media', 'employment_media'], 'file', 'skipOnEmpty' => true, 'extensions' => ['png', 'jpg', 'jpeg']],
            [['mobile'], 'match', 'pattern' => '/[6789][0-9]{9}/'],
            // [['aadhaar_no'], 'match', 'pattern' => '/^[2-9]\d{11}$/'],
            [['guid'], 'string', 'max' => 40],
            [['id', 'profile_media_id', 'aadhaar_media_id', 'gender', 'experience_year', 'status', 'pincode', 'country_code', 'district_code', 'state_code', 'document_media_id', 'form_step', 'application_status', 'same_as_permanent', 'level'], 'integer'],
            [['name', 'designation', 'date_of_birth', 'address1', 'address2', 'address3', 'retirement_date', 'aadhaar_no', 'cores_address1', 'cores_address2', 'cores_address3', 'cores_country_code', 'cores_state_code', 'cores_district_code', 'cores_pincode'], 'string'],
            [['email'], 'email'],
            [['mobile'], 'string', 'max' => 10],
            [['subjects'], 'safe'],
            [['qualifications'], 'safe'],
            [['employments', 'type'], 'safe'],
            [['date_of_birth', 'retirement_date'], 'date', 'format' => 'php:Y-m-d'],
            [['date_of_birth', 'retirement_date'], 'compare', 'compareValue' => date("Y-m-d"), 'operator' => '<', 'message' => 'Date cannot be greater then today'],
            [['date_of_birth'], 'compare', 'compareValue' => date('Y-m-d', strtotime(' -65 year')), 'operator' => '>', 'message' => 'Age cannot be greater then 65'],
            ['password', 'match', 'pattern' => Helper::passwordRegex(), 'message' => 'Password must be 8 chanacter long, contain at least one lower and upper case chanacter, one special character and a digit.'],
            [['verifypassword'], 'compare', 'compareAttribute' => 'password', 'skipOnEmpty' => false, 'message' => 'Verify Password should exactly match Password'],

        ];
    }

    public function save($guid = null)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            // echo '<pre>'; print_r($this);die;
            $subjectExpertModel = null;
            $userModel = null;
            if (!empty($guid)) {
                $subjectExpertModel = SubjectExpert::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
            }

            // echo '<pre>'; print_r($subjectExpertModel);die;
            if (empty($subjectExpertModel)) {
                $subjectExpertModel = new SubjectExpert();
                $subjectExpertModel->isNewRecord = true;
                $userModel = new User();
                $userCreated = $userModel->saveUser([
                    'role_id' => \common\models\Role::ROLE_TMA_EVALUATOR,
                    'firstname' => $this->name,
                    'lastname' => '',
                    'email' => $this->email,
                    'mobile' => $this->mobile,
                    'password' => $this->password ?? $this->mobile,
                ]);
                if (!$userCreated) {
                    throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($userModel->getErrors()));
                }
            } else {
                $subjectExpertModel->isNewRecord = false;
                $userModel = User::findById($subjectExpertModel->user_id, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                $userModel->firstname = $this->name;
                $userModel->mobile = $this->mobile;
                $userModel->password = $this->password;
                $userModel->save(true, ['firstname', 'email', 'mobile', 'password']);
            }
            $subjectExpertModel->attributes = $this->attributes;
            $subjectExpertModel->guid = $this->guid;
            $subjectExpertModel->user_id = $userModel->id;
            $subjectExpertModel->application_status = SubjectExpert::STATUS_APPROVED;
            $subjectExpertModel->status = SubjectExpert::STATUS_APPROVED;
            $subjectExpertModel->form_step = SubjectExpertForm::FORM_STEP_4;
            $subjectExpertModel->created_by = Yii::$app->user->id;
            if ($subjectExpertModel->isNewRecord) {
                if (Yii::$app->user->hasRegionalCenterRole()) {
                    $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
                    $subjectExpertModel->regional_code = $userConnectionModel['regional_code'];
                }
                if (Yii::$app->user->hasStudyCenterRole()) {
                    $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
                    $subjectExpertModel->study_center_id = $userConnectionModel['study_center_id'];
                }
                $subjectExpertModel->is_mobile_verified = 1;
                $subjectExpertModel->is_email_verified = 1;
                $subjectExpertModel->created_by = Yii::$app->user->id;
            }
            // echo '<pre>'; print_r($subjectExpertModel);die;
            if ($subjectExpertModel->save()) {
                $subjectExpertId = $subjectExpertModel->id;
                if(!empty($this->profile_media_id)){
                    $this->saveDocument(SubjectExpertDocument::TYPE_PHOTO, $subjectExpertId, $this->profile_media_id);
                }    
                if(!empty($this->aadhaar_media_id)){
                    $this->saveDocument(SubjectExpertDocument::TYPE_AADHAAR, $subjectExpertId, $this->aadhaar_media_id);
                }    
                if(!empty($this->document_media_id)){
                    $this->saveDocument(SubjectExpertDocument::TYPE_DOCUMENT, $subjectExpertId, $this->document_media_id);
                }    
                if(!empty($this->employment_media_id)){
                    $this->saveDocument(SubjectExpertDocument::TYPE_EMPLOYMENT, $subjectExpertId, $this->employment_media_id);
                }
                if (!empty($this->type)) {
                    $subjectExpertTypeModel = SubjectExpertApplication::findBySubjectExpertId($subjectExpertId, ['resultCount' => ModelCache::RETURN_ALL, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                    if (!empty($subjectExpertTypeModel)) {
                        foreach ($subjectExpertTypeModel as $subjectExpertType) {
                            $subjectExpertType->delete();
                        }
                    }

                    $subjectExpertTypes = $this->type;
                    foreach ($subjectExpertTypes as $subjectExpertType) {
                        $subjectExpertTypeModel = new SubjectExpertApplication;
                        $subjectExpertTypeModel->subject_expert_id = $subjectExpertId;
                        $subjectExpertTypeModel->type = $subjectExpertType;
                        if (!$subjectExpertTypeModel->save()) {
                            throw new \components\exceptions\AppException("Sorry, SubjectExpert cannot be save -");
                        }
                    }
                }                
                $this->saveAddress($subjectExpertId);
                if (!empty($this->subjects)) {
                    $prevSubjectModel = SubjectExpertDetail::findBySubjectExpertId($subjectExpertModel->id, ['resultCount' => ModelCache::RETURN_ALL, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                    if (!empty($prevSubjectModel)) {
                        foreach ($prevSubjectModel as $prevSubject) {
                            $prevSubject->delete();
                        }
                    }
                    $subjects = $this->subjects;
                    foreach ($subjects as $subject) {
                        $subjectsModel = new SubjectExpertDetail;
                        $subjectsModel->subject_expert_id = $subjectExpertModel->id;
                        $subjectsModel->subject_code = $subject["subject_code"];
                        $subjectsModel->medium_code = $subject["medium_code"];
                        if (!$subjectsModel->save(false)) {
                            throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($subjectsModel->getErrors()));
                        }
                    }
                }
                if (!empty($this->qualifications)) {
                    $prevQualificationModel = SubjectExpertQualification::findBySubjectExpertId($subjectExpertModel->id, ['resultCount' => ModelCache::RETURN_ALL, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                    if (!empty($prevQualificationModel)) {
                        foreach ($prevQualificationModel as $prevQualification) {
                            $prevQualification->delete();
                        }
                    }
                    $qualifications = $this->qualifications;
                    foreach ($qualifications as $qualification) {
                        $qualificationModel = new SubjectExpertQualification;
                        $qualificationModel->subject_expert_id = $subjectExpertModel->id;
                        $qualificationModel->qualification_degree_id = $qualification["qualification_degree_id"];
                        $qualificationModel->board_university_id = $qualification['board_university_id'];
                        $qualificationModel->division = $qualification['division'];
                        $qualificationModel->subject = $qualification['subject'];

                        if (!$qualificationModel->save(false)) {
                            throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($qualificationModel->getErrors()));
                        }
                    }
                }                
                if (!empty($this->employments)) {
                    $prevEmploymentModel = SubjectExpertEmployment::findBySubjectExpertId($subjectExpertModel->id, ['resultCount' => ModelCache::RETURN_ALL, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                    if (!empty($prevEmploymentModel)) {
                        foreach ($prevEmploymentModel as $prevEmployment) {
                            $prevEmployment->delete();
                        }
                    }

                    $employments = $this->employments;
                    foreach ($employments as $employment) {
                        $employmentModel = new SubjectExpertEmployment;
                        $employmentModel->subject_expert_id = $subjectExpertModel->id;
                        $employmentModel->office_name = $employment['office_name'];
                        $employmentModel->designation = $employment['designation'];
                        $employmentModel->start_date = $employment['start_date'];
                        $employmentModel->end_date = $employment['end_date'];

                        if (!$employmentModel->save()) {
                            throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($employmentModel->getErrors()));
                        }
                    }
                }
                if ($subjectExpertModel->isNewRecord) {            
                    $subjectExpertModel->application_no = $subjectExpertModel->createApplicationNo();
                    $subjectExpertModel->saveSubjectExpertYear();
                    $subjectExpertModel->save(true, ['application_no']);
                }
            } else {
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($subjectExpertModel->getErrors()));
            }
            $transaction->commit();

        } catch (\Exception$ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return true;
    }

    public function uploadDocuments($subjectExpertId)
    {
        if (!empty($this->profile_media)) {
            $this->profile_media_id = $this->uploadFile($this->profile_media)['orig'];
        }
        if (!empty($this->aadhaar_media)) {
            $this->aadhaar_media_id = $this->uploadFile($this->aadhaar_media)['orig'];
        }
        if (!empty($this->document_media)) {
            $this->document_media_id = $this->uploadFile($this->document_media)['orig'];
        }
        if (!empty($this->employment_media)) {
            $this->employment_media_id = $this->uploadFile($this->employment_media)['orig'];
        }

        $documents = [];
        $uploadedDocuments = SubjectExpertDocument::findBySubjectExpertId($subjectExpertId, [
            'resultCount' => ModelCache::RETURN_ALL]);
        if (!empty($uploadedDocuments)) {
            foreach ($uploadedDocuments as $document) {
                $documents[$document['type']] = $document['id'];
            }
        }

        if (!empty($this->profile_media_id)) {
            if (!$this->saveDocument(SubjectExpertDocument::TYPE_PHOTO, $subjectExpertId, $this->profile_media_id)) {
                return false;
            }
        } else {
            if (empty($documents[SubjectExpertDocument::TYPE_PHOTO])) {
                $this->addError('photo_media', 'Please upload principal photo.');
                return false;
            }
        }

        if (!empty($this->aadhaar_media_id)) {
            if (!$this->saveDocument(SubjectExpertDocument::TYPE_AADHAAR, $subjectExpertId, $this->aadhaar_media_id)) {
                return false;
            }
        } else {
            if (empty($documents[SubjectExpertDocument::TYPE_AADHAAR])) {
                $this->addError('aadhaar_media', 'Please upload aadhaar.');
                return false;
            }
        }

        if (!empty($this->document_media_id)) {
            if (!$this->saveDocument(SubjectExpertDocument::TYPE_DOCUMENT, $subjectExpertId, $this->document_media_id)) {
                return false;
            }
        } else {
            if (empty($documents[SubjectExpertDocument::TYPE_DOCUMENT])) {
                $this->addError('document_media', 'Please upload Highest Qualification Certificate.');
                return false;
            }
        }

        if (!empty($this->employment_media_id)) {
            if (!$this->saveDocument(SubjectExpertDocument::TYPE_EMPLOYMENT, $subjectExpertId, $this->employment_media_id)) {
                return false;
            }
        } else {
            if (empty($documents[SubjectExpertDocument::TYPE_EMPLOYMENT])) {
                $this->addError('employment_media', 'Please upload Last Employment media.');
                return false;
            }
        }

        return true;

    }

    public function saveDocument($type, $subjectExpertId, $mediaId)
    {
        $profileModel = SubjectExpertDocument::findBySubjectExpertId($subjectExpertId, ['type' => $type, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);

        if (empty($profileModel)) {
            $profileModel = new SubjectExpertDocument;
            $profileModel->loadDefaultValues(true);
            $profileModel->subject_expert_id = $subjectExpertId;
            $profileModel->media_id = $mediaId;
            $profileModel->type = $type;
        } else {
            $profileModel->media_id = $mediaId;
        }
        // echo "<pre>"; print_r($profileModel); die;
        if ($profileModel->save()) {
            return true;
        }
        return false;
    }

    public function loadSubjectExpertDetail($subjectExpertId)
    {
        if (empty($subjectExpertId)) {
            throw new \components\exceptions\AppException('Invalid id');
        }
        $subjectExpertData = SubjectExpert::findById($subjectExpertId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if (empty($subjectExpertData)) {
            throw new \components\exceptions\AppException('Invalid id');
        }
        
        $this->id = $subjectExpertData->id;
        $this->guid = $subjectExpertData->guid;
        $this->name = $subjectExpertData->name;
        $this->designation = $subjectExpertData->designation;
        $this->date_of_birth = $subjectExpertData->date_of_birth;
        $this->gender = $subjectExpertData->gender;
        $this->email = $subjectExpertData->user->email;
        $this->mobile = $subjectExpertData->user->mobile;
        $this->retirement_date = $subjectExpertData->retirement_date;
        $this->experience_year = $subjectExpertData->experience_year;
        $this->aadhaar_no = $subjectExpertData->aadhaar_no;
        $this->level = $subjectExpertData->level;
        $this->status = $subjectExpertData->status;
        $this->same_as_permanent = $subjectExpertData->same_as_permanent;
        $this->form_step = $subjectExpertData->form_step;
        $this->application_status = $subjectExpertData->application_status;
        $this->loadAddressData();
        $this->loadSubjectExpertType();

        $qualifications = SubjectExpertQualification::findBySubjectExpertId($subjectExpertData['id'], ['resultCount' => ModelCache::RETURN_ALL]);
        if (!empty($qualifications)) {
            $this->qualifications = $qualifications;
        }

        $employments = SubjectExpertEmployment::findBySubjectExpertId($subjectExpertData['id'], ['resultCount' => ModelCache::RETURN_ALL]);
        if (!empty($employments)) {
            $this->employments = $employments;
        }

        $subjects = SubjectExpertDetail::findBySubjectExpertId($subjectExpertData['id'], ['resultCount' => ModelCache::RETURN_ALL]);
        if (!empty($subjects)) {
            $this->subjects = $subjects;
        }
    }

    public function loadAddressData()
    {
        $addressData = SubjectExpertAddress::findBySubjectExpertId($this->id, ['resultCount' => ModelCache::RETURN_ALL]);
        if (empty($addressData)) {
            return false;
        }

        foreach ($addressData as $address) {
            if ($address['address_type'] == SubjectExpertAddress::ADDRESS_TYPE_PERMANENT) {
                $this->address1 = $address['address1'];
                $this->address2 = $address['address2'];
                $this->address3 = $address['address3'];
                $this->country_code = $address['country_code'];
                $this->state_code = $address['state_code'];
                $this->district_code = $address['district_code'];
                $this->pincode = $address['pincode'];
            }

            if ($address['address_type'] == SubjectExpertAddress::ADDRESS_TYPE_CORRESPONDENCE) {
                $this->cores_address1 = $address['address1'];
                $this->cores_address2 = $address['address2'];
                $this->cores_address3 = $address['address3'];
                $this->cores_country_code = $address['country_code'];
                $this->cores_state_code = $address['state_code'];
                $this->cores_district_code = $address['district_code'];
                $this->cores_pincode = $address['pincode'];
            }

        }
    }

    public function loadSubjectExpertType()
    {
        $subjectExpertTypes = SubjectExpertApplication::findBySubjectExpertId($this->id, ['resultCount' => ModelCache::RETURN_ALL]);
        if (empty($subjectExpertTypes)) {
            return false;
        }

        if (!empty($subjectExpertTypes)) {
            $i = 0;
            foreach ($subjectExpertTypes as $subjectExpertType) {
                $this->type[$i] = $subjectExpertType['type'];
                $i++;
            }
        }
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
