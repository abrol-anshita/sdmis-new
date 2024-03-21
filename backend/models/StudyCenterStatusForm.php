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

    const FORM_STEP_1 = 1;
    const FORM_STEP_2 = 2;
    const FORM_STEP_3 = 3;
    const FORM_STEP_4 = 4;
    const SCENARIO_BASIC_DETAILS = 'basic-details';
    const SCENARIO_OTHER_DETAILS = 'other-details';
    const SCENARIO_UPLOAD_DOCUMENT = 'upload-document';
    const SCENARIO_REVIEW = 'review';

    public function rules()
    {
        return [
            [['supporting_document'], 'file', 'skipOnEmpty' => true, 'extensions' => ['png', 'jpg', 'jpeg', 'pdf', 'docx'], 'on' => [self::SCENARIO_UPLOAD_DOCUMENT, self::SCENARIO_REVIEW]],
            

        ];
    }

    public function saveBasicDetails($guid = null)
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
                $emailExistsAlready = User::find()
                        ->where('email=:email', [':email' => $this->email])
                        ->exists();
                if ($emailExistsAlready) {
                    $this->addError('email', 'Email already exists. Please provide another email.');
                    return FALSE;
                }
                $subjectExpertModel = new SubjectExpert();
                $subjectExpertModel->isNewRecord = true;
                $subjectExpertModel->form_step = self::FORM_STEP_1;
                $userModel = new User();
                $userCreated = $userModel->saveUser([
                    'role_id' => \common\models\Role::ROLE_SUBJECT_EXPERT,
                    'firstname' => $this->name,
                    'lastname' => '',
                    // 'username' => $this->email,
                    'email' => $this->email,
                    'mobile' => $this->mobile,
                    'password' => $this->mobile,
                ]);
                if (!$userCreated) {
                    $this->addError('name', \components\Helper::convertModelErrorsToString($userModel->getErrors()));
                    return FALSE;
                    // throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($userModel->getErrors()));
                }
            } else {
                $subjectExpertModel->isNewRecord = false;
                $userModel = User::findById($subjectExpertModel->user_id, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                $userModel->firstname = $this->name;
                $userModel->mobile = $this->mobile;
                $userModel->password = $this->mobile;
                $userModel->save(true, ['firstname', 'email', 'mobile', 'password']);
            }
            $subjectExpertModel->attributes = $this->attributes;
            $subjectExpertModel->guid = $this->guid;
            $subjectExpertModel->user_id = $userModel->id;
            $subjectExpertModel->application_status = SubjectExpert::STATUS_PENDING;
            $subjectExpertModel->status = SubjectExpert::STATUS_PENDING;            
            $subjectExpertModel->created_by = Yii::$app->user->id;
            $subjectExpertModel->date_of_birth = date('Y-m-d', strtotime($this->date_of_birth));
            if (!empty($this->retirement_date)) {
                $subjectExpertModel->retirement_date = date('Y-m-d', strtotime($this->retirement_date));
            }
            if ($subjectExpertModel->isNewRecord) {
                if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole()) {
                    $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
                    $subjectExpertModel->regional_code = $userConnectionModel['regional_code'];
                }
                if (Yii::$app->user->hasStudyCenterRole()) {
                    $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
                    $subjectExpertModel->study_center_id = $userConnectionModel['study_center_id'];
                    if ($userConnectionModel['study_center_id']) {
                        $studyCenterModel = \common\models\StudyCenter::findById($userConnectionModel['study_center_id']);
                        if ($studyCenterModel) {
                            $subjectExpertModel->regional_code = $studyCenterModel['regional_center_code'];
                        }
                    }
                }
                $subjectExpertModel->is_mobile_verified = 1;
                $subjectExpertModel->is_email_verified = 1;
                $subjectExpertModel->created_by = Yii::$app->user->id;
            }
            // echo '<pre>'; print_r($subjectExpertModel);die;
            if ($subjectExpertModel->save()) {
                $subjectExpertId = $subjectExpertModel->id;
                $this->id = $subjectExpertModel->id;
                $this->guid = $subjectExpertModel->guid;
                if (\yii\helpers\ArrayHelper::isIn($this->getScenario(), [self::SCENARIO_BASIC_DETAILS])) {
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
                                $this->addError('name', \components\Helper::convertModelErrorsToString($subjectExpertTypeModel->getErrors()));
                                return FALSE;
                                // throw new \components\exceptions\AppException("Sorry, SubjectExpert cannot be save -");
                            }
                        }
                    }
                    $this->saveAddress($subjectExpertId);
                }
            } else {
                $this->addError('name', \components\Helper::convertModelErrorsToString($subjectExpertModel->getErrors()));
                return FALSE;
                // throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($subjectExpertModel->getErrors()));
            }
            $transaction->commit();

        } catch (\Exception$ex) {
            $transaction->rollBack();
            $this->addError('name', $ex->getMessage());
            return FALSE;
            // throw new \components\exceptions\AppException($ex->getMessage());
        }
        return true;
    }

    public function saveOtherDetails($guid)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $subjectExpertModel = SubjectExpert::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
            if (!$subjectExpertModel) {
                $this->addError('name', 'Not a valid guid');
                return FALSE;
                // throw new \components\exceptions\AppException('Not a valid guid');
            }

            if (\yii\helpers\ArrayHelper::isIn($this->getScenario(), [self::SCENARIO_OTHER_DETAILS])) {
                if (!empty($this->subjects) && !empty($this->subjects[0]['subject_code'])) {
                    $prevSubjectModel = SubjectExpertDetail::findBySubjectExpertId($subjectExpertModel->id, ['resultCount' => ModelCache::RETURN_ALL, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                    if (!empty($prevSubjectModel)) {
                        foreach ($prevSubjectModel as $prevSubject) {
                            $makeInactive = true;
                            foreach ($this->subjects as $subject) {
                                foreach($subject['subject_code'] as $subjectCode) {
                                    foreach($subject['medium_code'] as $mediumCode) {
                                        if ($prevSubject->subject_code == $subjectCode && $prevSubject->medium_code == $mediumCode) {
                                            $makeInactive = false;
                                            break;
                                        }
                                    }
                                }
                            }
                            if ($makeInactive) {
                                $prevSubject->status = SubjectExpertDetail::STATUS_INACTIVE;
                                $prevSubject->save();
                            }                            
                        }
                    }
                    $subjects = $this->subjects;
                    $subjectAdded = [];
                    foreach ($subjects as $subject) {
                        if (in_array($subject['subject_name'], $subjectAdded)) {
                            $this->addError('name', 'Same subject can not be added at the same time');
                            return FALSE;
                            // throw new \components\exceptions\AppException('Same subject can not be added at the same time');
                        }
                        $subjectAdded[] = $subject['subject_name'];
                        foreach($subject['subject_code'] as $subjectCode) {
                            if (is_numeric($subjectCode)) {
                                foreach($subject['medium_code'] as $mediumCode) {
                                    if (is_numeric($mediumCode)) {
                                        $subjectsModel = null;
                                        foreach ($prevSubjectModel as $prevSubject) {
                                            if ($prevSubject->subject_code == $subjectCode && $prevSubject->medium_code == $mediumCode) {
                                                $subjectsModel = $prevSubject;
                                            }
                                        }
                                        if (!$subjectsModel) {
                                            $subjectsModel = new SubjectExpertDetail;
                                        }
                                            
                                        $subjectsModel->subject_expert_id = $subjectExpertModel->id;
                                        $subjectsModel->subject_code = $subjectCode;
                                        $subjectsModel->medium_code = $mediumCode;
                                        $subjectsModel->status = SubjectExpertDetail::STATUS_ACTIVE;
                                        if (!$subjectsModel->save(false)) {
                                            $this->addError('name', \components\Helper::convertModelErrorsToString($subjectsModel->getErrors()));
                                            return false;
                                            // throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($subjectsModel->getErrors()));
                                        }
                                    }                                    
                                }
                            }                            
                        }                        
                    }
                } else {
                    $this->addError('subjects', 'Subject/Course/Medium is required.');
                    return false;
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
                        $qualificationModel->qualification_degree = $qualification["qualification_degree"];
                        $qualificationModel->board_university = $qualification['board_university'];
                        $qualificationModel->division = $qualification['division'];
                        $qualificationModel->subject = $qualification['subject'];

                        if (!$qualificationModel->save(false)) {
                            $this->addError('name', \components\Helper::convertModelErrorsToString($qualificationModel->getErrors()));
                            return false;
                            // throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($qualificationModel->getErrors()));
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
                        $employmentModel->start_date = date('Y-m-d', strtotime($employment['start_date']));
                        $employmentModel->end_date = date('Y-m-d', strtotime($employment['end_date']));

                        if (!$employmentModel->save()) {
                            $this->addError('name', \components\Helper::convertModelErrorsToString($employmentModel->getErrors()));
                            return false;
                            // throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($employmentModel->getErrors()));
                        }
                    }
                }
            }


            if ($subjectExpertModel->form_step < self::FORM_STEP_2) {
                $subjectExpertModel->form_step = self::FORM_STEP_2;                
                $subjectExpertModel->save(true, ['form_step']);
            }
            
            $transaction->commit();

        } catch (\Exception $ex) {
            $transaction->rollBack();
            $this->addError('name', $ex->getMessage());
            return false;
            // throw new \components\exceptions\AppException($ex->getMessage());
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

    public function loadSubjectExpertDetail($subjectExpertModel)
    {
        if (empty($subjectExpertModel)) {
            throw new \components\exceptions\AppException('Invalid id');
        }
        // print_r($subjectExpertModel->user);die;
        $this->id = $subjectExpertModel->id;
        $this->guid = $subjectExpertModel->guid;
        $this->name = $subjectExpertModel->name;
        $this->designation = $subjectExpertModel->designation;
        // $this->date_of_birth = $subjectExpertModel->date_of_birth;
        $this->date_of_birth = date('d-m-Y', strtotime($subjectExpertModel->date_of_birth));
        if (!empty($subjectExpertModel->retirement_date)) {
            $this->retirement_date = date('d-m-Y', strtotime($subjectExpertModel->retirement_date));
        }        
        $this->gender = $subjectExpertModel->gender;
        $this->email = $subjectExpertModel->user->email;
        $this->mobile = (string) $subjectExpertModel->user->mobile;
        // $this->retirement_date = $subjectExpertModel->retirement_date;
        $this->experience_year = $subjectExpertModel->experience_year;
        $this->aadhaar_no = (string) $subjectExpertModel->aadhaar_no;
        $this->level = $subjectExpertModel->level;
        $this->status = $subjectExpertModel->status;
        $this->same_as_permanent = $subjectExpertModel->same_as_permanent;
        $this->form_step = $subjectExpertModel->form_step;
        $this->application_status = $subjectExpertModel->application_status;
        $this->loadAddressData();
        $this->loadSubjectExpertType();

        $qualifications = SubjectExpertQualification::findBySubjectExpertId($subjectExpertModel->id, ['resultCount' => ModelCache::RETURN_ALL]);
        if (!empty($qualifications)) {
            $this->qualifications = $qualifications;
        }

        $employments = SubjectExpertEmployment::findBySubjectExpertId($subjectExpertModel->id, ['resultCount' => ModelCache::RETURN_ALL]);
        if (!empty($employments)) {
            $this->employments = $employments;
        }

        $subjects = SubjectExpertDetail::findBySubjectExpertId($subjectExpertModel->id, ['resultCount' => ModelCache::RETURN_ALL, 'isActive' => true]);
        if (!empty($subjects)) {
            $subjectCodes = array_column($subjects, 'subject_code');
            // print_r($subjects);die;
            $subjectCodeStrArr = \common\models\Subject::getSubjectExpertDropdown(null, ['code' => $subjectCodes]);
            $this->subjects = [];
            foreach($subjectCodeStrArr as $subjectCodeStr => $subjectName) {
                $subjectMediums = [];
                foreach($subjects as $subject) {
                    if (strpos($subjectCodeStr, $subject['subject_code']) !== false) {
                        $subjectMediums[] = $subject['medium_code'];
                    }
                }
                $subjectCodeArr = explode('|', $subjectCodeStr);
                $subjectCodes = [];
                foreach($subjectCodeArr as $subjectCode) {
                    $subjectCodeCourseArr = explode('-', $subjectCode);
                    $subjectCodes[$subjectCodeCourseArr[0]] = $subjectCodeCourseArr[1];
                }
                $subjectMediums = array_unique($subjectMediums);
                $this->subjects[] = [
                    'subject_name' => $subjectName,
                    'subject_code' => $subjectCodes,
                    'medium_code' => $subjectMediums,
                ];
            }            
            // die;
            // $this->subjects = $subjects;
        }
        // echo '<pre>'; print_r($subjects);die;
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
