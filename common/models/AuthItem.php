<?php

namespace common\models;

use Yii;
use common\models\base\AuthItem As BaseAuthItem;

/**
 * This is the model class for table "AuthItem".
 * 
 *@author Anshita
 */
class AuthItem extends BaseAuthItem
{

    const TYPE_ROLE = 1;
    const TYPE_PERMISSION = 2;

    const ROLE_SUPERADMIN = 'SUPERADMIN';
    const ROLE_ADMIN = 'ADMIN';
    const ROLE_EXAMCENTER = 'EXAMCENTER';
    const ROLE_REGIONALCENTER = 'REGIONALCENTER';
    const ROLE_SUBADMIN = 'SUBADMIN';
    const ROLE_EXAMINER = 'EXAMINER';
    const ROLE_ACCOUNTANT = 'ACCOUNTANT';
    const ROLE_MPDD = 'MPDD';
    const ROLE_VERIFIER = 'VERIFIER';
    const ROLE_MAKER = 'MAKER';
    const ROLE_CSCWALLETMIS = 'CSCWALLETMIS';
    const ROLE_STUDYCENTER = 'STUDYCENTER';
    const ROLE_ONDEMAND_MAKER = 'ONDEMAND_MAKER';
    const ROLE_ONDEMAND_CHECKER = 'ONDEMAND_CHECKER';
    const ROLE_NEPIA_MAKER = 'NEPIA_MAKER';
    const ROLE_NEPIA_CHECKER = 'NEPIA_CHECKER';
    const ROLE_PUBLIC_EXAM_CENTER = 'PUBLIC_EXAM_CENTER';
    const ROLE_STUDY_CENTER_ACCREDIATION = 'STUDY_CENTER_ACCREDIATION';
    const ROLE_RC_EXAM_CENTER = 'RC_EXAM_CENTER';
    const ROLE_EDP_VIEW = 'EDP_VIEW';
    const ROLE_STUDENT_ESERVICE_MAKER = 'STUDENT_ESERVICE_MAKER';
    const ROLE_STUDENT_ESERVICE_VERIFIER = 'STUDENT_ESERVICE_VERIFIER';
    const ROLE_RC_EXAMINATION = 'RC_EXAMINATION';
    const ROLE_NODAL_CENTER = 'NODAL_CENTER';
    const ROLE_TOC_MANAGER = 'TOC_MANAGER';
    const ROLE_STUDENT_ESERVICE_VIEWER = 'STUDENT_ESERVICE_VIEWER';
    const ROLE_STUDENT_ESERVICE_APPROVER = 'STUDENT_ESERVICE_APPROVER';
    const ROLE_ALL_RC_EXAMINATION = 'ALL_RC_EXAMINATION';
    const ROLE_ASST_SSS = 'ASST_SSS';
    const ROLE_SO_SSS = 'SO_SSS';
    const ROLE_JD_SSS = 'JD_SSS';
    const ROLE_ESVerifier_Eval = 'ESVerifier_Eval';
    const ROLE_ESApprover_Eval = 'ESApprover_Eval';
    const ROLE_ADMISSION_VERIFIER = 'ADMISSION_VERIFIER';
    const ROLE_ADMISSION_APPROVER = 'ADMISSION_APPROVER';
    const ROLE_COORDINATOR = 'COORDINATOR';
    const ROLE_ACCOUNTS_MAKER = 'ACCOUNTS_MAKER';
    const ROLE_PROJECT_MANAGER = 'PROJECT_MANAGER';
    const ROLE_SUBJECT_EXPERT = 'SUBJECT_EXPERT';
    const ROLE_MEDIA_USER = 'MEDIA_USER';
    const ROLE_OOSC_PROJECT_MANAGER = 'OOSC_PROJECT_MANAGER';
    const ROLE_PROJECT_MANAGER_JEU = 'PROJECT_MANAGER_JEU';
    const ROLE_RESULT_CORRECTION_VE = 'RESULT_CORRECTION_VE';
    const ROLE_DD_EVALUATION = 'DD_EVALUATION';
    const ROLE_RCELL_STAFF = 'RCELL_STAFF';
    const ROLE_SPOT_EVALUATION_CENTRE = 'SPOT_EVALUATION_CENTRE';
    const ROLE_DEV = 'DEV';

    const IS_SYSTEM_NO = 0;
    const IS_SYSTEM_YES = 1;

    const IS_END_USER_ROLE_YES = 1;
    const IS_END_USER_ROLE_NO = 0;

    const ACADEMIC_YEAR = 'ACADEMIC_YEAR';
    const ACADEMIC_YEAR_VIEW = 'ACADEMIC_YEAR_VIEW';
    const ACADEMIC_YEAR_ADD = 'ACADEMIC_YEAR_ADD';
    const ACADEMIC_YEAR_EDIT = 'ACADEMIC_YEAR_EDIT';
    const ACADEMIC_YEAR_DELETE = 'ACADEMIC_YEAR_DELETE';
    const ACCOUNT_HEAD = 'ACCOUNT_HEAD';
    const ACCOUNT_HEAD_VIEW = 'ACCOUNT_HEAD_VIEW';
    const ACCOUNT_HEAD_ADD = 'ACCOUNT_HEAD_ADD';
    const ACCOUNT_HEAD_EDIT = 'ACCOUNT_HEAD_EDIT';
    const ACCOUNT_HEAD_DELETE = 'ACCOUNT_HEAD_DELETE';
    const BLOCK = 'BLOCK';
    const BLOCK_VIEW = 'BLOCK_VIEW';
    const BLOCK_ADD = 'BLOCK_ADD';
    const BLOCK_EDIT = 'BLOCK_EDIT';
    const BLOCK_DELETE = 'BLOCK_DELETE';
    const BLOCK_DATE = 'BLOCK_DATE';
    const BLOCK_DATE_VIEW = 'BLOCK_DATE_VIEW';
    const BLOCK_DATE_ADD = '_ADD';
    const BLOCK_DATE_EDIT = 'BLOCK_DATE_EDIT';
    const BLOCK_DATE_DELETE = 'BLOCK_DATE_DELETE';
    const BOARD = 'BOARD';
    const BOARD_VIEW = 'BOARD_VIEW';
    const BOARD_ADD = 'BOARD_ADD';
    const BOARD_EDIT = 'BOARD_EDIT';
    const BOARD_DELETE = 'BOARD_DELETE';
    const CALENDAR = 'CALENDAR';
    const CALENDAR_VIEW = 'CALENDAR_VIEW';
    const CALENDAR_ADD = 'CALENDAR_ADD';
    const CALENDAR_EDIT = 'CALENDAR_EDIT';
    const CALENDAR_DELETE = 'CALENDAR_DELETE';
    const COURSE = 'COURSE';
    const COURSE_VIEW = 'COURSE_VIEW';
    const COURSE_ADD = 'COURSE_ADD';
    const COURSE_EDIT = 'COURSE_EDIT';
    const COURSE_DELETE = 'COURSE_DELETE';
    const COURSE_GROUP = 'COURSE_GROUP';
    const COURSE_GROUP_VIEW = 'COURSE_GROUP_VIEW';
    const COURSE_GROUP_ADD = 'COURSE_GROUP_ADD';
    const COURSE_GROUP_EDIT = 'COURSE_GROUP_EDIT';
    const COURSE_GROUP_DELETE = 'COURSE_GROUP_DELETE';
    const COURSE_GROUP_SUBJECT = 'COURSE_GROUP_SUBJECT';
    const COURSE_GROUP_SUBJECT_VIEW = 'COURSE_GROUP_SUBJECT_VIEW';
    const COURSE_GROUP_SUBJECT_ADD = 'COURSE_GROUP_SUBJECT_ADD';
    const COURSE_GROUP_SUBJECT_EDIT = 'COURSE_GROUP_SUBJECT_EDIT';
    const COURSE_GROUP_SUBJECT_DELETE = 'COURSE_GROUP_SUBJECT_DELETE';
    const COURSE_MEDIUM = 'COURSE_MEDIUM';
    const COURSE_MEDIUM_VIEW = 'COURSE_MEDIUM_VIEW';
    const COURSE_MEDIUM_ADD = 'COURSE_MEDIUM_ADD';
    const COURSE_MEDIUM_EDIT = 'COURSE_MEDIUM_EDIT';
    const COURSE_MEDIUM_DELETE = 'COURSE_MEDIUM_DELETE';
    const LOCATION = 'LOCATION';
    const LOCATION_VIEW = 'LOCATION_VIEW';
    const LOCATION_ADD = 'LOCATION_ADD';
    const LOCATION_EDIT = 'LOCATION_EDIT';
    const LOCATION_DELETE = 'LOCATION_DELETE';
    const ROLE = 'ROLE';
    const ROLE_VIEW = 'ROLE_VIEW';
    const ROLE_ADD = 'ROLE_ADD';
    const ROLE_EDIT = 'ROLE_EDIT';
    const ROLE_DELETE = 'ROLE_DELETE';
    const BANNER = 'BANNER';
    const BANNER_VIEW = 'BANNER_VIEW';
    const BANNER_ADD = 'BANNER_ADD';
    const BANNER_EDIT = 'BANNER_EDIT';
    const BANNER_DELETE = 'BANNER_DELETE';
    const STREAM = 'STREAM';
    const STREAM_VIEW = 'STREAM_VIEW';
    const STREAM_ADD = 'STREAM_ADD';
    const STREAM_EDIT = 'STREAM_EDIT';
    const STREAM_DELETE = 'STREAM_DELETE';
    const MEDIUM = 'MEDIUM';
    const MEDIUM_VIEW = 'MEDIUM_VIEW';
    const MEDIUM_ADD = 'MEDIUM_ADD';
    const MEDIUM_EDIT = 'MEDIUM_EDIT';
    const MEDIUM_DELETE = 'MEDIUM_DELETE';
    const SUBJECT = 'SUBJECT';
    const SUBJECT_VIEW = 'SUBJECT_VIEW';
    const SUBJECT_ADD = 'SUBJECT_ADD';
    const SUBJECT_EDIT = 'SUBJECT_EDIT';
    const SUBJECT_DELETE = 'SUBJECT_DELETE';
    const PERMISSION = 'PERMISSION';
    const PERMISSION_VIEW = '_VIEW';
    const PERMISSION_ADD = 'PERMISSION_ADD';
    const PERMISSION_EDIT = 'PERMISSION_EDIT';
    const PERMISSION_DELETE = 'PERMISSION_DELETE';
    const LISTTYPE = 'LISTTYPE';
    const LISTTYPE_VIEW = 'LISTTYPE_VIEW';
    const LISTTYPE_ADD = 'LISTTYPE_ADD';
    const LISTTYPE_EDIT = 'LISTTYPE_EDIT';
    const LISTTYPE_DELETE = 'LISTTYPE_DELETE';
    const EXISTING_STUDENT = 'EXISTING_STUDENT';
    const EXISTING_STUDENT_VIEW = 'EXISTING_STUDENT_VIEW';
    const EXISTING_STUDENT_ADD = 'EXISTING_STUDENT_ADD';
    const EXISTING_STUDENT_EDIT = 'EXISTING_STUDENT_EDIT';
    const EXISTING_STUDENT_DELETE = 'EXISTING_STUDENT_DELETE';
    const MEDIA = 'MEDIA';
    const MEDIA_VIEW = 'MEDIA_VIEW';
    const MEDIA_ADD = 'MEDIA_ADD';
    const MEDIA_EDIT = 'MEDIA_EDIT';
    const MEDIA_DELETE = 'MEDIA_DELETE';
    const REPORT = 'REPORT';
    const REPORT_VIEW = 'REPORT_VIEW';
    const REPORT_ADD = 'REPORT_ADD';
    const REPORT_EDIT = 'REPORT_EDIT';
    const REPORT_DELETE = 'REPORT_DELETE';
    const FEES = 'FEES';
    const FEES_VIEW = 'FEES_VIEW';
    const FEES_ADD = 'FEES_ADD';
    const FEES_EDIT = 'FEES_EDIT';
    const FEES_DELETE = 'FEES_DELETE';
    const FEE_DETAIL = 'FEE_DETAIL';
    const FEE_DETAIL_VIEW = 'FEE_DETAIL_VIEW';
    const FEE_DETAIL_ADD = 'FEE_DETAIL_ADD';
    const FEE_DETAIL_EDIT = 'FEE_DETAIL_EDIT';
    const FEE_DETAIL_DELETE = 'FEE_DETAIL_DELETE';

    const USER = 'USER';
    const USER_ADD_EDIT = 'USER_ADD_EDIT';
    const USER_DELETE = 'USER_DELETE';
    const USER_PERMISSION = 'USER_PERMISSION';
    const USER_AUTO_LOGIN = 'USER_AUTO_LOGIN';

    const STUDY_CENTRE = 'STUDY_CENTRE';
    const CREATE_UPDATE_STUDY_CENTRE = 'CREATE_UPDATE_STUDY_CENTRE';
    const DELETE_STUDY_CENTRE = 'DELETE_STUDY_CENTRE';
    const STUDY_CENTRE_SEAT = 'STUDY_CENTRE_SEAT';
    const STUDY_CENTRE_SEAT_VIEW = 'STUDY_CENTRE_SEAT_VIEW';
    const STUDY_CENTRE_SEAT_UPDATE = 'STUDY_CENTRE_SEAT_UPDATE';
    const STUDY_CENTRE_SEAT_DELETE = 'STUDY_CENTRE_SEAT_DELETE';
    
    const STUDENT = 'STUDENT';
    const VIEW_STUDENT_DETAILS = 'VIEW_STUDENT_DETAILS';
    const VIEW_STUDENT_DOCUMENTS = 'VIEW_STUDENT_DOCUMENTS';
    const VIEW_DOCUMENT_ARCHIVE = 'VIEW_DOCUMENT_ARCHIVE';
    const ADD_EDIT_STUDENT = 'ADD_EDIT_STUDENT';
    const DELETE_STUDENT = 'DELETE_STUDENT';
    const VIEW_DELETE_STUDENT = 'VIEW_DELETE_STUDENT';
    const RESTORE_STUDENT = 'RESTORE_STUDENT';
    const PAID_STUDENT = 'PAID_STUDENT';
    const UNPAID_STUDENT = 'UNPAID_STUDENT';
    const OOSC_UNPAID = 'OOSC_UNPAID';
    const EXAM_FEE_PAID = 'EXAM_FEE_PAID';
    const RECHECK_FEE_PAID = 'RECHECK_FEE_PAID';
    const EXPORT_DATA = 'EXPORT_DATA';
    const APPROVED_STUDENT = 'APPROVED_STUDENT';
    const ADDRESS_EXPORT = 'ADDRESS_EXPORT';
    const ADDRESS_EXPORT_VIEW = 'ADDRESS_EXPORT_VIEW';
    const STUDENT_ACTIVITY = 'STUDENT_ACTIVITY';
    const STUDENT_ACTIVITY_VIEW = 'STUDENT_ACTIVITY_VIEW';
    const ADD_SHORT_FEE = 'ADD_SHORT_FEE';
    const DELETE_SHORT_FEE = 'DELETE_SHORT_FEE';
    const VIEW_HALL_TICKET = 'VIEW_HALL_TICKET';
    const VIEW_ID_CARD = 'VIEW_ID_CARD';
    const PRINT_FORM = 'PRINT_FORM';
    const DELETE_SUBJECTS = 'DELETE_SUBJECTS';
    const ASSIGN_USER = 'ASSIGN_USER';
    const CALL_STUDENT = 'CALL_STUDENT';
    const VERIFY_STUDENT_FROM_DIGILOCKER = 'VERIFY_STUDENT_FROM_DIGILOCKER';
    const VIEW_STUDENT_VIDEO_SCREEN = 'VIEW_STUDENT_VIDEO_SCREEN';
    const APPROVE_REJECT_VIDEO = 'APPROVE_REJECT_VIDEO';
    const RE_REGISTER_STUDENT = 'RE_REGISTER_STUDENT';

    const STUDENT_CONNECTION = 'STUDENT_CONNECTION';
    const STUDENT_CONNECTION_VIEW = 'STUDENT_CONNECTION_VIEW';
    
    const LOG_STUDENT_DELETE = 'LOG_STUDENT_DELETE';
    const LOG_STUDENT_DELETE_VIEW = 'LOG_STUDENT_DELETE_VIEW';
    const LOG_STUDENT_EXPORT = 'LOG_STUDENT_EXPORT';

    const LOG_STUDENT_RESULT_CORRECTION_VIEW = 'LOG_STUDENT_RESULT_CORRECTION_VIEW';

    const OTHER_TRANSACTION = 'OTHER_TRANSACTION';
    const OTHER_TRANSACTION_VIEW = 'OTHER_TRANSACTION_VIEW';

    const OTP_LOG = 'OTP_LOG';
    const OTP_LOG_VIEW = 'OTP_LOG_VIEW';
    
    const EXAM_CENTER = 'EXAM_CENTR';
    const EXAM_CENTER_VIEW = 'EXAM_CENTR_VIEW';
    const ADD_EDIT_EXAM_CENTER = 'ADD_EDIT_EXAM_CENTER';
    const DELETE_EXAM_CENTER = 'DELETE_EXAM_CENTER';
    const VIEW_DETAIL_EXAM_CENTER = 'VIEW_DETAIL_EXAM_CENTER';
    const VIEW_CALENDER_EXAM_CENTER = 'VIEW_CALENDER_EXAM_CENTER';
    const CREATE_CALENDER_EXAM_CENTER = 'CREATE_CALENDER_EXAM_CENTER';
    const TODAY_EXAM = 'TODAY_EXAM';
    const EXAM_SEATS = 'EXAM_SEATS';

    const EXAM_CENTER_PRACTICAL = 'EXAM_CENTER_PRACTICAL';
    const EXAM_CENTER_PRACTICAL_CREATE_EDIT = 'EXAM_CENTER_PRACTICAL_CREATE_EDIT';
    const EXAM_CENTER_PRACTICAL_VIEW = 'EXAM_CENTER_PRACTICAL_VIEW';
    const EXAM_CENTER_PRACTICAL_DELETE = 'EXAM_CENTER_PRACTICAL_DELETE';
    const EXAM_CENTER_PRACTICAL_EXAM_SEATS = 'EXAM_CENTER_PRACTICAL_EXAM_SEATS';
    const EXAM_CENTER_PRACTICAL_CREATE_CALENDER = 'EXAM_CENTER_PRACTICAL_CREATE_CALENDER';
    const EXAM_CENTER_PRACTICAL_VIEW_CALENDER = 'EXAM_CENTER_PRACTICAL_VIEW_CALENDER';
    
    CONST REGIONAL_CENTER = 'REGIONAL_CENTER';
    CONST REGIONAL_CENTER_VIEW = 'REGIONAL_CENTER_VIEW';
    CONST ADD_EDIT_REGIONAL_CENTER = 'ADD_EDIT_REGIONAL_CENTER';
    CONST DELETE_REGIONAL_CENTER = 'DELETE_REGIONAL_CENTER';
    
    const STUDY_CENTER = 'STUDY_CENTER';
    const ADD_EDIT_STUDY_CENTER = 'ADD_EDIT_STUDY_CENTER';
    const IMPORT_STUDY_CENTER = 'IMPORT_STUDY_CENTER';
    
    const SUBJECT_EXPERT = 'SUBJECT_EXPERT';
    const ADD_EDIT_SUBJECT_EXPERT = 'ADD_EDIT_SUBJECT_EXPERT';
    const DELETE_SUBJECT_EXPERT = 'DELETE_SUBJECT_EXPERT';
    
    const VERIFY_ADM = 'VERIFY_ADM';
    const CONFIRM_ADM = 'CONFIRM_ADM';
    const REJECT_ADM = 'REJECT_ADM';
    const UNREJECT_ADM = 'UNREJECT_ADM';
    const SEND_EMAIL = 'SEND_EMAIL';
    const SEND_MESSAGE = 'SEND_MESSAGE';
    const UPDATE_STUDENT = 'UPDATE_STUDENT';
    const UPDATE_STUDENT_BASIC_DETAIL = 'UPDATE_STUDENT_BASIC_DETAIL';
    const EXPORT_STUDENT = 'EXPORT_STUDENT';
    const EXPORT_STUDENT_VIEW = 'EXPORT_STUDENT_VIEW';
    const BULK_CONFIRMATION_ADMISSION = 'BULK_CONFIRMATION_ADMISSION';
    const BULK_ID_CARD = 'BULK_ID_CARD';
    const BULK_SEND_EMAIL = 'BULK_SEND_EMAIL';
    const BULK_SEND_SMS = 'BULK_SEND_SMS';
    const ALLOW_UPDATE_PAYMENT = 'ALLOW_UPDATE_PAYMENT';
    const AUTO_LOGIN_STUDENT = 'AUTO_LOGIN_STUDENT';
    const ALLOCATE_CENTRE = 'ALLOCATE_CENTRE';
    const VIEW_TRANSACTION_DETAIL = 'VIEW_TRANSACTION_DETAIL';
    const COMMENT_STUDENT = 'COMMENT_STUDENT';
    const CANCEL_VERIFICATION = 'CANCEL_VERIFICATION';
    const BULK_PAYMENT = 'BULK_PAYMENT';
    const BULK_PAYMENT_EXAM_FEE = 'BULK_PAYMENT_EXAM_FEE';
    
    const CHANGE_PASSWORD_STUDENT = 'CHANGE_PASSWORD_STUDENT';
    const TRANSACTION = 'TRANSACTION';

    const ESERVICE = 'ESERVICE';
    const ESERVICE_VIEW = 'ESERVICE_VIEW';
    const ESERVICE_CREATE_UPDATE = 'ESERVICE_CREATE_UPDATE';
    const ESERVICE_DELETE = 'ESERVICE_DELETE';
    const ESERVICE_DETAIL = 'ESERVICE_DETAIL';
    const ESERVICE_DETAIL_VIEW = 'ESERVICE_DETAIL_VIEW';
    const STUDENT_ESERVICE = 'STUDENT_ESERVICE';
    const STUDENT_ESERVICE_VIEW = 'STUDENT_ESERVICE_VIEW';
    const VERIFY_ESERVICE = 'VERIFY_ESERVICE';
    const CONFIRM_ESERVICE = 'CONFIRM_ESERVICE';
    const REJECT_ESERVICE = 'REJECT_ESERVICE';
    const BULK_CONFIRM_ESERVICE = 'BULK_CONFIRM_ESERVICE';
    const BULK_REJECT_ESERVICE = 'BULK_REJECT_ESERVICE';
    const BULK_SMS_ESERVICE = 'BULK_SMS_ESERVICE';
    const BULK_EMAIL_ESERVICE = 'BULK_EMAIL_ESERVICE';
    const STUDENT_ESERVICE_COMMENT = 'STUDENT_ESERVICE_COMMENT';
    const STUDENT_ESERVICE_ACTIVITY = 'STUDENT_ESERVICE_ACTIVITY';
    const STUDENT_ESERVICE_HISTORY = 'STUDENT_ESERVICE_HISTORY';
    
    
    const EVENT = 'EVENT';
    const EVENT_VIEW = 'EVENT_VIEW';
    const EVENT_ADD = 'EVENT_ADD';
    const EVENT_EDIT = 'EVENT_EDIT';
    const EVENT_DELETE = 'EVENT_DELETE';

    const AWARD_ENTRY = 'AWARD_ENTRY';
    const AWARD_ENTRY_VIEW = 'AWARD_ENTRY_VIEW';
    const IMPORT_AWARD_ENTRY = 'IMPORT_AWARD_ENTRY';
    const AWARD_ENTRY_EDIT = 'AWARD_ENTRY_EDIT';
    const AWARD_ENTRY_DELETE = 'AWARD_ENTRY_DELETE';
    const AWARD_ENTRY_STATUS = 'AWARD_ENTRY_STATUS';
    const AWARD_ENTRY_PRINT = 'AWARD_ENTRY_PRINT';

    const DASHBOARD_NOTIFICATION = 'DASHBOARD_NOTIFICATION';
    const DASHBOARD_NOTIFICATION_VIEW = 'DASHBOARD_NOTIFICATION_VIEW';
    const DASHBOARD_NOTIFICATION_ADD = 'DASHBOARD_NOTIFICATION_ADD';
    const DASHBOARD_NOTIFICATION_DELETE = 'DASHBOARD_NOTIFICATION_DELETE';
    const DASHBOARD_NOTIFICATION_EDIT = 'DASHBOARD_NOTIFICATION_EDIT';

    const EXAM_ON_DEMAND = 'EXAM_ON_DEMAND';
    const EXAM_ON_DEMAND_ADD = 'EXAM_ON_DEMAND_ADD';

    const LAB_PRACTICAL = 'LAB_PRACTICAL';
    const LAB_PRACTICAL_VIEW = 'LAB_PRACTICAL_VIEW';
    const LAB_PRACTICAL_EDIT = 'LAB_PRACTICAL_EDIT';
    const LAB_PRACTICAL_DELETE = 'LAB_PRACTICAL_DELETE';

    const REFUND = 'REFUND';
    const REFUND_VIEW = 'REFUND_VIEW';
    const EXPORT_REFUND_TRANSACTIONS = 'EXPORT_REFUND_TRANSACTIONS';
    const INITIATE_REFUND = 'INITIATE_REFUND';
    const REFUND_SUMMARY = 'REFUND_SUMMARY';
    const SCHEDULE_TRANSACTIONS = 'SCHEDULE_TRANSACTIONS';

    const RESULT_CORRECTION = 'RESULT_CORRECTION';
    const RESULT_CORRECTION_VIEW = 'RESULT_CORRECTION_VIEW';
    const RESULT_CORRECTION_EDIT = 'RESULT_CORRECTION_EDIT';
    const RESULT_CORRECTION_DELETE = 'RESULT_CORRECTION_DELETE';

    const STUDENT_RESULT = 'STUDENT_RESULT';
    const STUDENT_RESULT_VIEW = 'STUDENT_RESULT_VIEW';
    const STUDENT_RESULT_EXPORT = 'STUDENT_RESULT_EXPORT';

    const STUDENT_RESULT_CORRECTION = 'STUDENT_RESULT_CORRECTION';
    const STUDENT_RESULT_CORRECTION_VIEW = 'STUDENT_RESULT_CORRECTION_VIEW';
    const STUDENT_RESULT_CORRECTION_EDIT = 'STUDENT_RESULT_CORRECTION_EDIT';
    const STUDENT_RESULT_CORRECTION_SEND_MESSAGE = 'STUDENT_RESULT_CORRECTION_SEND_MESSAGE';
    const STUDENT_RESULT_CORRECTION_CALL_STUDENT = 'STUDENT_RESULT_CORRECTION_CALL_STUDENT';
    const STUDENT_RESULT_CORRECTION_SEND_EMAIL = 'STUDENT_RESULT_CORRECTION_SEND_EMAIL';
    const STUDENT_RESULT_CORRECTION_VERIFY = 'STUDENT_RESULT_CORRECTION_VERIFY';
    const STUDENT_RESULT_CORRECTION_ASSIGN_TO_USER = 'STUDENT_RESULT_CORRECTION_ASSIGN_TO_USER';
    const STUDENT_RESULT_CORRECTION_BULK_ASSIGN_TO_USER = 'STUDENT_RESULT_CORRECTION_BULK_ASSIGN_TO_USER';
    const STUDENT_RESULT_CORRECTION_REJECT = 'STUDENT_RESULT_CORRECTION_REJECT';
    const STUDENT_RESULT_CORRECTION_FORWARD_TO_SPOT_EVALUATION = 'STUDENT_RESULT_CORRECTION_FORWARD_TO_SPOT_EVALUATION';
    const STUDENT_RESULT_CORRECTION_FINAL_COMMENTS = 'STUDENT_RESULT_CORRECTION_FINAL_COMMENTS';
    const STUDENT_RESULT_CORRECTION_PRINT = 'STUDENT_RESULT_CORRECTION_PRINT';
    const STUDENT_RESULT_CORRECTION_HISTORY = 'STUDENT_RESULT_CORRECTION_HISTORY';
    const LOG_STUDENT_RESULT_CORRECTION = 'LOG_STUDENT_RESULT_CORRECTION';

    const STUDENT_SUBJECT_TMA_LOG = 'STUDENT_SUBJECT_TMA_LOG';
    const STUDENT_SUBJECT_TMA_LOG_VIEW = 'STUDENT_SUBJECT_TMA_LOG_VIEW';
    const TMA_LIST = 'TMA_LIST';
   
    const STUDENT_ALL_ACTIVITY = 'STUDENT_ALL_ACTIVITY';
    const STUDENT_ATTENDANCE = 'STUDENT_ATTENDANCE';
    const STUDENT_EXPORT = 'STUDENT_EXPORT';
    const STUDENT_PHOTO = 'STUDENT_PHOTO';
    const STUDENT_RESULT_ENTRY = 'STUDENT_RESULT_ENTRY';
    const STUDENT_RESULT_SUMMARY = 'STUDENT_RESULT_SUMMARY';
    const STUDENT_ACTIVITY_REPORT = 'STUDENT_ACTIVITY_REPORT';
    const STUDENT_SEND_MESSAGE = 'STUDENT_SEND_MESSAGE';
    const STUDENT_SEND_EMAIL = 'STUDENT_SEND_EMAIL';
    const STUDENT_SECRECY = 'STUDENT_SECRECY';
    const STUDENT_TOC = 'STUDENT_TOC';
    const STUDENT_ADMISSION_EXPORT = 'STUDENT_ADMISSION_EXPORT';
    const STUDENT_TMA_ARCHIEVED_LIST = 'STUDENT_TMA_ARCHIEVED_LIST';
    const STUDENT_TRAIT_TMA_MARKS = 'STUDENT_TRAIT_TMA_MARKS';
    const STUDENT_TMA_MARKS = 'STUDENT_TRAIT_TMA_MARKS';
    const STUDENT_TMA_LATE_FEE_LIST = 'STUDENT_TMA_LATE_FEE_LIST';
    const STUDENT_TMA_RECIEVED_LIST = 'STUDENT_TMA_RECIEVED_LIST';
    const STUDENT_TMA_ARCHIVED_RECIEVED_LIST = 'STUDENT_TMA_ARCHIVED_RECIEVED_LIST';
    const STUDENT_TMA_REPORT = 'STUDENT_TMA_REPORT';
    const STUDENT_TMA_PREVIOUS_REPORT = 'STUDENT_TMA_PREVIOUS_REPORT';
    const STUDENT_TMA_LATE_FEE_REPORT = 'STUDENT_TMA_LATE_FEE_REPORT';
    const STUDENT_TMA_SUBJECT_LIST = 'STUDENT_TMA_SUBJECT_LIST';
    const STUDENT_TMA_MAPPED_SUBJECT_LIST = 'STUDENT_TMA_MAPPED_SUBJECT_LIST';
    const RC_AND_AI_WISE_RE_ALLOCATE_TMA = 'RC_AND_AI_WISE_RE_ALLOCATE_TMA';
    const TMA_STUDENT_RE_ALLOCATION_SUBJECT_LIST = 'TMA_STUDENT_RE_ALLOCATION_SUBJECT_LIST';
    const STUDENT_TMA_LATE_FEE_RECIEVED_LIST = 'STUDENT_TMA_LATE_FEE_RECIEVED_LIST';
    
    const VIDEO_GALLERY = 'VIDEO_GALLERY';
    const VIDEO_GALLERY_VIEW = 'VIDEO_GALLERY_VIEW';
    const VIDEO_GALLERY_EDIT = 'VIDEO_GALLERY_EDIT';
    const VIDEO_GALLERY_DELETE = 'VIDEO_GALLERY_DELETE';

    const STUDY_CENTRE_VIEW = 'STUDY_CENTRE_VIEW';
    const IMPORT = 'IMPORT';
    const STUDY_CENTRE_EDIT = 'STUDY_CENTRE_EDIT';
    const STUDY_CENTRE_DELETE = 'STUDY_CENTRE_DELETE';
    const FUTURE_STATUS = 'FUTURE_STATUS';
    const SHIFT_STUDENTS = 'SHIFT_STUDENTS';
    const UPDATE_STUDY_CENTRE = 'UPDATE_STUDY_CENTRE';
    const CHANGE_PASSWORD_STUDY_CENTRE = 'CHANGE_PASSWORD_STUDY_CENTRE';
    const CREATE_USER = 'CREATE_USER';
    const SHORT_FEE = 'SHORT_FEE';
    const UPDATE_TRANSACTION = 'UPDATE_TRANSACTION';
    const PRINT_RECEIPT = 'PRINT_RECEIPT';
    const OTHER_LOGIN = 'OTHER_LOGIN';
    const ADD_REMARK = 'ADD_REMARK';
    const INACTIVE_STUDY_CENTRE = 'INACTIVE_STUDY_CENTRE';

    const STUDY_CENTRE_REFUND = 'STUDY_CENTRE_REFUND';
    const STUDY_CENTRE_REFUND_VIEW = 'STUDY_CENTRE_REFUND_VIEW';
    const STUDY_CENTRE_REFUND_SCHEDULE = 'STUDY_CENTRE_REFUND_SCHEDULE';
    const STUDY_CENTRE_REFUND_INITIATE = 'STUDY_CENTRE_REFUND_INITIATE';
    const STUDY_CENTRE_REFUND_SUMMARY = 'STUDY_CENTRE_REFUND_SUMMARY';
    const STUDY_CENTRE_VIEW_REFUND = 'STUDY_CENTRE_VIEW_REFUND';
    const STUDY_CENTRE_REFUND_PROCESS = 'STUDY_CENTRE_REFUND_PROCESS';

    const STUDY_CENTRE_SUBJECT = 'STUDY_CENTRE_SUBJECT';
    const STUDY_CENTRE_SUBJECT_UPDATE = 'STUDY_CENTRE_SUBJECT_UPDATE'; 

    const SUBJECT_EXPERT_VIEW = 'SUBJECT_EXPERT_VIEW';
    const SUBJECT_EXPERT_ADD = 'SUBJECT_EXPERT_ADD';
    const SUBJECT_EXPERT_BASIC_DETAIL = 'SUBJECT_EXPERT_BASIC_DETAIL';
    const SUBJECT_EXPERT_OTHER_DETAIL = 'SUBJECT_EXPERT_OTHER_DETAIL';   
    const SUBJECT_EXPERT_UPLOAD_DOCUMENTS = 'SUBJECT_EXPERT_UPLOAD_DOCUMENTS';
    const SUBJECT_EXPERT_REVIEW = 'SUBJECT_EXPERT_REVIEW'; 
    const SUBJECT_EXPERT_STATUS = 'SUBJECT_EXPERT_STATUS';
    const SUBJECT_EXPERT_DELETE = 'SUBJECT_EXPERT_DELETE';
    const SUBJECT_EXPERT_AUTO_LOGIN = 'SUBJECT_EXPERT_AUTO_LOGIN';
    const SUBJECT_EXPERT_VIEW_DETAIL = 'SUBJECT_EXPERT_VIEW_DETAIL';

    const SUMMATIVE_ASSESSMENT = 'SUMMATIVE_ASSESSMENT';
    const SUMMATIVE_ASSESSMENT_VIEW = 'SUMMATIVE_ASSESSMENT_VIEW';
    const SUMMATIVE_ASSESSMENT_UPDATE = 'SUMMATIVE_ASSESSMENT_UPDATE';

    const TEJASVINI = 'TEJASVINI';
    const TEJASVINI_VIEW = 'TEJASVINI_VIEW';
    const TEJAVINI_EXPORT = 'TEJAVINI_EXPORT';
    const TEJASVINI_SYNC_DATA = 'TEJASVINI_SYNC_DATA';

    const TEMPLATE = 'TEMPLATE';
    const TEMPLATE_VIEW = 'TEMPLATE_VIEW';
    const TEMPLATE_ADD = 'TEMPLATE_ADD';
    const TEMPLATE_UPDATE = 'TEMPLATE_UPDATE';
    const TEMPLATE_DELETE = 'TEMPLATE_DELETE';
    const TEMPLATE_STATUS = 'TEMPLATE_STATUS';

    const TMA_VIEW = 'TMA_VIEW';
    const TMA_VERIFY = 'TMA_VERIFY';
    const ACTIVE_TMA = 'ACTIVE_TMA';
    const UPLOAD_TMA = 'UPLOAD_TMA';

    const TOC_MANAGER_VIEW = 'TOC_MANAGER_VIEW';
    const TOC_EXPORT_LIST = 'TOC_EXPORT_LIST';
    const TOC_UPLOAD_FILE = 'TOC_UPLOAD_FILE';
    const MARKSHEET_STATUS = 'MARKSHEET_STATUS';
    const ADD_COMMENTS = 'ADD_COMMENTS';
    const ADD_MARKS = 'ADD_MARKS';
    const UPDATE_STATUS = 'UPDATE_STATUS';
    const TOC_UPDATE_DETAILS = 'TOC_UPDATE_DETAILS';
    const TOC_IMPORT =  'TOC_IMPORT';
    const TOC_DOWNLOAD_TEMPLATE = 'TOC_DOWNLOAD_TEMPLATE';
    const TOC_EXPORT_TXT = 'TOC_EXPORT_TXT';
    const TOC_EXPORT_RAW = 'TOC_EXPORT_RAW';

    const TRANSACTION_VIEW = 'TRANSACTION_VIEW';
    const TRANSACTION_UPDATE = 'TRANSACTION_UPDATE';
    const TRANSACTION_UPDATE_ICICI = 'TRANSACTION_UPDATE_ICICI';
    const TRANSACTION_UPDATE_BOI = 'TRANSACTION_UPDATE_BOI';

    const USER_ACTIVITY_VIEW = 'USER_ACTIVITY_VIEW';

    const MODULE_ACCOUNTANT = 'MODULE_ACCOUNTANT';
    const ACCOUNTANT_VIEW_TRANSACTION = 'ACCOUNTANT_VIEW_TRANSACTION';

    const MODULE_ADMISSION_APPROVER = 'MODULE_ADMISSION_APPROVER';
    const VIEW_ADMISSION_APPROVER_APPROVED_STUDENT = 'VIEW_ADMISSION_APPROVER_APPROVED_STUDENT';

    const MODULE_ADMISSION_VERIFIER = 'MODULE_ADMISSION_VERIFIER';
    const VIEW_ADMISSION_VERIFIER_APPROVED_STUDENT = 'VIEW_ADMISSION_VERIFIER_APPROVED_STUDENT';

    const MODULE_CSC_WALLET = 'MODULE_CSC_WALLET';
    const VIEW_CSC_WALLET = 'VIEW_CSC_WALLET';
    const PROCESS_REFUND = 'PROCESS_REFUND';
    const VIEW_REFUND = 'VIEW_REFUND';
    const VIEW_OTHER_REFUND ='VIEW_OTHER_REFUND';
    const MODULE_ESERVICE_MAKER = 'MODULE_ESERVICE_MAKER';
    const ESERVICE_VERIFIER = 'ESERVICE_VERIFIER';

    const MODULE_EXAMINER = 'MODULE_EXAMINER';
    const VIEW_DATA = 'VIEW_DATA';
    const LOAD_EXAM = 'LOAD_EXAM';
    const VIEW_SUMMARY = 'VIEW_SUMMARY';
    const VERIFY_PAPER = 'VERIFY_PAPER';
    const DELETE_PAPER = 'DELETE_PAPER';
    const UPLOAD_SECONDARY_EXAM = 'UPLOAD_SECONDARY_EXAM';
    const UPLOAD_SENIOR_SECONDARY_EXAM = 'UPLOAD_SENIOR_SECONDARY_EXAM';
    const DOWNLOAD_PAPER = 'DOWNLOAD_PAPER';
    const DOWNLOAD_ALL_PAPER = 'DOWNLOAD_ALL_PAPER';
    const VERIFY_ALL_PAPER = 'VERIFY_ALL_PAPER';
    const DELETE_ALL_PAPER = 'DELETE_ALL_PAPER';

    const MODULE_MAKER = 'MODULE_MAKER';
    const APPROVED_STUDENTS = 'APPROVED_STUDENTS';
    const UNPAID_STUDENTS = 'UNPAID_STUDENTS';

    const MODULE_MPDD = 'MODULE_MPDD';
    const EXPORT_CSV = 'EXPORT_CSV';
    const UPDATE_BOOK_STATUS = 'UPDATE_BOOK_STATUS';
    const UPLOAD_BOOK_STATUS = 'UPLOAD_BOOK_STATUS';

    const MODULE_NODAL_CENTRE = 'MODULE_NODAL_CENTRE';
    const VIEW_NODAL_APPROVED_STUDENTS = 'VIEW_NODAL_APPROVED_STUDENTS';

    const MODULE_OBE = 'MODULE_OBE';
    const VIEW_OBE_STUDENTS = 'VIEW_OBE_STUDENTS';
    const VIEW_OBE_BASIC_DETAILS = 'VIEW_OBE_BASIC_DETAILS';

    const MODULE_PROJECT_MANAGER = 'MODULE_PROJECT_MANAGER';
    const VIEW_PM_UNPAID_STUDENT = 'VIEW_PM_UNPAID_STUDENT';
    const VIEW_PM_PAID_STUDENT = 'VIEW_PM_PAID_STUDENT';
    const VIEW_PM_APPROVED_STUDENT = 'VIEW_PM_APPROVED_STUDENT';
    
    const MODULE_SUBJECT_EXPERT = 'MODULE_SUBJECT_EXPERT';
    const VIEW_TMA_LISTING = 'VIEW_TMA_LISTING';
    const UN_ALLOCATE_STUDENT_TMA = 'UN_ALLOCATE_STUDENT_TMA';

    const MODULE_PCP = 'MODULE_PCP';
    const PCP_ALLOCATION_VIEW = 'PCP_ALLOCATION_VIEW';
    const PCP_BULK_ASSIGN = 'PCP_BULK_ASSIGN';
    const PCP_AUTO_ALLOCATE = 'PCP_AUTO_ALLOCATE';
    const PCP_UPDATE_STUDENT = 'PCP_UPDATE_STUDENT';
    const PCP_HALL_TICKET = 'PCP_HALL_TICKET';

    const TMA = 'TMA';
    const TOC_MANAGER = 'TOC_MANAGER';
    const USER_ACTIVITY = 'USER_ACTIVITY';
    
    const MODULE_NEPIA_CHECKER = 'MODULE_NEPIA_CHECKER';
    const NEPIA_CHECKER_APPROVED_STUDENTS = 'NEPIA_CHECKER_APPROVED_STUDENTS';

    const ACCOUNT_REPORT = 'ACCOUNT_REPORT';
    const ACCOUNT_VIEW = 'ACCOUNT_VIEW';
    const ACCOUNT_REGISTRATION = 'ACCOUNT_REGISTRATION';
    const ACCOUNT_EXAM_FEE = 'ACCOUNT_EXAM_FEE';
    const ACCOUNT_ESERVICE = 'ACCOUNT_ESERVICE';
    const ACCOUNT_RECHECK = 'ACCOUNT_RECHECK';
    const ACCOUNT_TMA_FEE = 'ACCOUNT_TMA_FEE';

    const NOTIFACTION_REPORT = 'NOTIFACTION_REPORT';
    const NOTIFICATION_PCP_CENTRE = 'NOTIFICATION_PCP_CENTRE';
    const NOTIFICATION_PCP_CENTRE_PRINT = 'NOTIFICATION_PCP_CENTRE_PRINT';

    const PUBLIC_EXAM_REPORT = 'PUBLIC_EXAM_REPORT';
    const PUBLIC_EXAM_EXAM_FEE_REPORT = 'PUBLIC_EXAM_EXAM_FEE_REPORT';
    const PUBLIC_EXAM_EXAM_FEE_EXPORT_REPORT = 'PUBLIC_EXAM_EXAM_FEE_EXPORT_REPORT';
    const PUBLIC_EXAM_EXAM_FEE_SUBJECT_WISE_REPORT = 'PUBLIC_EXAM_EXAM_FEE_SUBJECT_WISE_REPORT';
    const PUBLIC_EXAM_EXAM_FEE_SUBJECT_WISE_EXPORT_REPORT = 'PUBLIC_EXAM_EXAM_FEE_SUBJECT_WISE_EXPORT_REPORT';
    const PUBLIC_EXAM_RECHECK_REPORT = 'PUBLIC_EXAM_RECHECK_REPORT';
    const PUBLIC_EXAM_RE_EVAL_REPORT = 'PUBLIC_EXAM_RE_EVAL_REPORT';
    const PUBLIC_EXAM_RECHECK_REPORT_ON_DEMAND = 'PUBLIC_EXAM_RECHECK_REPORT_ON_DEMAND';
    const PUBLIC_EXAM_RE_EVAL_REPORT_ON_DEMAND = 'PUBLIC_EXAM_RE_EVAL_REPORT_ON_DEMAND';
    const PUBLIC_EXAM_RECHECK_FEE_EXPORT = 'PUBLIC_EXAM_RECHECK_FEE_EXPORT';
    const PUBLIC_EXAM_RE_EVAL_FEE_EXPORT = 'PUBLIC_EXAM_RE_EVAL_FEE_EXPORT';
    const PUBLIC_EXAM_RECHECK_FEE_EXPORT_ON_DEMOND_REPORT = 'PUBLIC_EXAM_RECHECK_FEE_EXPORT_ON_DEMOND_REPORT';
    const PUBLIC_EXAM_RE_EVAL_FEE_EXPORT_ON_DEMOND_REPORT = 'PUBLIC_EXAM_RE_EVAL_FEE_EXPORT_ON_DEMOND_REPORT';
    const PUBLIC_EXAM_TMA = 'PUBLIC_EXAM_TMA';
    const PUBLIC_EXAM_TMA_EXPORT = 'PUBLIC_EXAM_TMA_EXPORT';
    const PUBLIC_EXAM_TMA_FEE_RECEIPT = 'PUBLIC_EXAM_TMA_FEE_RECEIPT';
    const PUBLIC_EXAM_ADMISSION_COURSE_WISE = 'PUBLIC_EXAM_ADMISSION_COURSE_WISE';
    const PUBLIC_EXAM_ADMISSION_SUBJECT_WISE = 'PUBLIC_EXAM_ADMISSION_SUBJECT_WISE';

    const RECHECK_REVAL_REPORT = 'RECHECK_REVAL_REPORT';
    const RECHECK_REPORT_PUBLIC_EXAM = 'RECHECK_REPORT_PUBLIC_EXAM';
    const REEVAL_REPORT_PUBLIC_EXAM = 'REEVAL_REPORT_PUBLIC_EXAM';
    const RECHECK_REPORT_ONDEMAND = 'RECHECK_REPORT_ONDEMAND';
    const REEVAL_REPORT_ONDEMAND = 'REEVAL_REPORT_ONDEMAND';
    const RECHECK_FEE_EXPORT = 'RECHECK_FEE_EXPORT';
    const RECHECK_FEE_EXPORT_ONDEMAND = 'RECHECK_FEE_EXPORT_ONDEMAND';
    const REEVAL_FEE_EXPORT_ONDEMAND = 'REEVAL_FEE_EXPORT_ONDEMAND';

    const STUDENT_REPORT = 'STUDENT_REPORT';
    const REGIONAL_CENTER_WISE = 'REGIONAL_CENTER_WISE';
    const REGIONAL_CENTER_WISE_EXPORT = 'REGIONAL_CENTER_WISE_EXPORT';
    const RC_WISE_STUDENTS = 'RC_WISE_STUDENTS';
    const RC_WISE_STUDENTS_EXPORT = 'RC_WISE_STUDENTS_EXPORT';
    const SUBJECT_WISE_EXAM_FEE = 'SUBJECT_WISE_EXAM_FEE';
    const SUBJECT_WISE_EXAM_FEE_EXPORT = 'SUBJECT_WISE_EXAM_FEE_EXPORT';
    const ADMISSION = 'ADMISSION';
    const EXPORT_ADMISSION = 'EXPORT_ADMISSION';
    const PRINT_ADMISSION = 'PRINT_ADMISSION';
    
    const TMA_REPORT = 'TMA_REPORT';
    const TMA_RECIEVED_RC_AI = 'TMA_RECIEVED_RC_AI';
    const REGION_WISE_TMA_REPORT = 'REGION_WISE_TMA_REPORT';
    
    const MODULE_NEPIA_MAKER = 'MODULE_NEPIA_MAKER';
    const NEPIA_MAKER_APPROVED_STUDENTS = 'NEPIA_MAKER_APPROVED_STUDENTS';
       
    const MODULE_ONDEMAND_MAKER = 'MODULE_ONDEMAND_MAKER';
    const ONDEMAND_MAKER_APPROVED_STUDENTS = 'ONDEMAND_MAKER_APPROVED_STUDENTS';
    
    const MODULE_ONDEMAND_CHECKER = 'MODULE_ONDEMAND_CHECKER';
    const ONDEMAND_CHECKER_APPROVED_STUDENTS = 'ONDEMAND_CHECKER_APPROVED_STUDENTS';
    
    const MODULE_TOC_MANAGER = 'MODULE_TOC_MANAGER';
    const TOC_MANAGER_APPROVED_STUDENTS = 'TOC_MANAGER_APPROVED_STUDENTS';
    
    const MODULE_VERIFIER = 'MODULE_VERIFIER';
    const VERIFIER_APPROVED_STUDENTS = 'VERIFIER_APPROVED_STUDENTS';
    const VERIFIER_UNPAID_STUDENTS = 'VERIFIER_UNPAID_STUDENTS';
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on', 'modified_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['name','type','description','rule_name']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'description' => 'cleanEncodeUTF8',
                        'rule_name' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'description' => 'cleanEncodeUTF8',
                        'rule_name' => 'cleanEncodeUTF8',
                    ]
                ]
            ],

            \components\behaviors\GuidBehavior::className(),
        ];
    }

    public static function reservedConstants()
    {
        return [
            'afterDelete','afterFind','afterInsert','afterRefresh','afterUpdate','afterValidate','beforeDelete','beforeInsert','beforeUpdate','beforeValidate','EVENT', 'OP', 'init','default','type'
        ];
    }
    

    public static function savePermissions()
    {
        try {
            $class = new \ReflectionClass('common\models\AuthItem');
            $constantList = $class->getConstants();
            foreach ($constantList as $constant) {
                $words = explode('_', $constant);
                if (isset($words[0]) && \yii\helpers\ArrayHelper::isIn($words[0], self::reservedConstants())) {
                    continue;
                }

                $model = self::findByName($constant);
                if ($model == NULL) {
                    $model = new AuthItem;
                    $model->isNewRecord = TRUE;
                    $model->name = $constant;
                    $model->type = AuthItem::TYPE_PERMISSION;
                    $model->save();
                }
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return TRUE;
    }


    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'guid' => 'Guid',
        ];
    }

    private static function findByParams($options = [])
    {
        $tableName = self::tableName();
        
        $modelAQ = static::find();
        
        //Table columns to return in results, string or array
        if(isset($options['selectCols']) && !empty($options['selectCols'])) {
            $modelAQ->select($options['selectCols']);
        }
        else {
            $modelAQ->select($tableName.'.*');
        }        
        // integer only        
        
        if(isset($options['type'])) {
            $modelAQ->andWhere($tableName.'.type = :type', [':type' => (int)$options['type']]);
        }
        // string only
        if(isset($options['guid'])) {
            $modelAQ->andWhere($tableName.'.guid = :guid', [':guid' => $options['guid']]);
        }
        if(isset($options['isSystem'])) {
            $modelAQ->andWhere($tableName.'.is_system = :isSystem', [':isSystem' => $options['isSystem']]);
        }
        if(isset($options['isEndUserRole'])) {
            $modelAQ->andWhere($tableName.'.is_end_user_role = :isEndUserRole', [':isEndUserRole' => $options['isEndUserRole']]);
        }
        
        if(isset($options['name'])) {
            $modelAQ->andWhere($tableName.'.name = :name', [':name' => $options['name']]);
        }
        

        return (new caching\ModelCache(self::className(), $options))->getOrSetByParams($modelAQ, $options);
    }

    public static function findByGuid($guid, $params =[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    public static function findByName($name, $params =[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['name' => $name], $params));
    }

    public static function findEndUserRole($params =[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['isSystem' => 1, 'isEndUserRole' => 1], $params));
    }

    public static function getRoles()
    {
        $rolesArr = [];
        $auth = Yii::$app->authManager;
        $roles = $auth->getRoles();
        if (!empty($roles)) {
            foreach ($roles as $role) {
                $rolesArr[$role->name] = $role->name;
            }
        }
        // print_r($rolesArr);die;
        return $rolesArr;
    }


    public static function getMasterPermissionArr($key = null)
    {
        $permission = [
            self::ACADEMIC_YEAR => [
                self::ACADEMIC_YEAR => ucwords(strtolower(str_replace('_', ' ', self::ACADEMIC_YEAR))),
                self::ACADEMIC_YEAR_VIEW => ucwords(strtolower(str_replace('_', ' ', self::ACADEMIC_YEAR_VIEW))),
                self::ACADEMIC_YEAR_ADD => ucwords(strtolower(str_replace('_', ' ', self::ACADEMIC_YEAR_ADD))),
                self::ACADEMIC_YEAR_EDIT => ucwords(strtolower(str_replace('_', ' ', self::ACADEMIC_YEAR_EDIT))),
                self::ACADEMIC_YEAR_DELETE => ucwords(strtolower(str_replace('_', ' ', self::ACADEMIC_YEAR_DELETE))),
            ],
            self::BLOCK => [
                self::BLOCK => ucwords(strtolower(str_replace('_', ' ', self::BLOCK))),
                self::BLOCK_VIEW => ucwords(strtolower(str_replace('_', ' ', self::BLOCK_VIEW))),
                self::BLOCK_ADD => ucwords(strtolower(str_replace('_', ' ', self::BLOCK_ADD))),
                self::BLOCK_EDIT => ucwords(strtolower(str_replace('_', ' ', self::BLOCK_EDIT))),
                self::BLOCK_DELETE => ucwords(strtolower(str_replace('_', ' ', self::BLOCK_DELETE))),
            ],
            self::STREAM => [
                self::STREAM => ucwords(strtolower(str_replace('_', ' ', self::STREAM))),
                self::STREAM_VIEW => ucwords(strtolower(str_replace('_', ' ', self::STREAM_VIEW))),
                self::STREAM_ADD => ucwords(strtolower(str_replace('_', ' ', self::STREAM_ADD))),
                self::STREAM_EDIT => ucwords(strtolower(str_replace('_', ' ', self::STREAM_EDIT))),
                self::STREAM_DELETE => ucwords(strtolower(str_replace('_', ' ', self::STREAM_DELETE))),
            ],
            self::BLOCK_DATE => [
                self::BLOCK_DATE => ucwords(strtolower(str_replace('_', ' ', self::BLOCK_DATE))),
                self::BLOCK_DATE_VIEW => ucwords(strtolower(str_replace('_', ' ', self::BLOCK_DATE_VIEW))),
                self::BLOCK_DATE_ADD => ucwords(strtolower(str_replace('_', ' ', self::BLOCK_DATE_ADD))),
                self::BLOCK_DATE_EDIT => ucwords(strtolower(str_replace('_', ' ', self::BLOCK_DATE_EDIT))),
                self::BLOCK_DATE_DELETE => ucwords(strtolower(str_replace('_', ' ', self::BLOCK_DATE_DELETE))),
            ],
            self::BOARD => [
                self::BOARD => ucwords(strtolower(str_replace('_', ' ', self::BOARD))),
                self::BOARD_VIEW => ucwords(strtolower(str_replace('_', ' ', self::BOARD_VIEW))),
                self::BOARD_ADD => ucwords(strtolower(str_replace('_', ' ', self::BOARD_ADD))),
                self::BOARD_EDIT => ucwords(strtolower(str_replace('_', ' ', self::BOARD_EDIT))),
                self::BOARD_DELETE => ucwords(strtolower(str_replace('_', ' ', self::BOARD_DELETE))),
            ],
            self::COURSE => [
                self::COURSE => ucwords(strtolower(str_replace('_', ' ', self::COURSE))),
                self::COURSE_VIEW => ucwords(strtolower(str_replace('_', ' ', self::COURSE_VIEW))),
                self::COURSE_ADD => ucwords(strtolower(str_replace('_', ' ', self::COURSE_ADD))),
                self::COURSE_EDIT => ucwords(strtolower(str_replace('_', ' ', self::COURSE_EDIT))),
                self::COURSE_DELETE => ucwords(strtolower(str_replace('_', ' ', self::COURSE_DELETE))),
            ],
            self::COURSE_GROUP => [
                self::COURSE_GROUP => ucwords(strtolower(str_replace('_', ' ', self::COURSE_GROUP))),
                self::COURSE_GROUP_VIEW => ucwords(strtolower(str_replace('_', ' ', self::COURSE_GROUP_VIEW))),
                self::COURSE_GROUP_ADD => ucwords(strtolower(str_replace('_', ' ', self::COURSE_GROUP_ADD))),
                self::COURSE_GROUP_EDIT => ucwords(strtolower(str_replace('_', ' ', self::COURSE_GROUP_EDIT))),
                self::COURSE_GROUP_DELETE => ucwords(strtolower(str_replace('_', ' ', self::COURSE_GROUP_DELETE))),
            ],
            self::COURSE_GROUP_SUBJECT => [
                self::COURSE_GROUP_SUBJECT => ucwords(strtolower(str_replace('_', ' ', self::COURSE_GROUP_SUBJECT))),
                self::COURSE_GROUP_SUBJECT_VIEW => ucwords(strtolower(str_replace('_', ' ', self::COURSE_GROUP_SUBJECT_VIEW))),
                self::COURSE_GROUP_SUBJECT_ADD => ucwords(strtolower(str_replace('_', ' ', self::COURSE_GROUP_SUBJECT_ADD))),
                self::COURSE_GROUP_SUBJECT_EDIT => ucwords(strtolower(str_replace('_', ' ', self::COURSE_GROUP_SUBJECT_EDIT))),
                self::COURSE_GROUP_SUBJECT_DELETE => ucwords(strtolower(str_replace('_', ' ', self::COURSE_GROUP_SUBJECT_DELETE))),
            ],
            self::COURSE_MEDIUM => [
                self::COURSE_MEDIUM => ucwords(strtolower(str_replace('_', ' ', self::COURSE_MEDIUM))),
                self::COURSE_MEDIUM_VIEW => ucwords(strtolower(str_replace('_', ' ', self::COURSE_MEDIUM_VIEW))),
                self::COURSE_MEDIUM_ADD => ucwords(strtolower(str_replace('_', ' ', self::COURSE_MEDIUM_ADD))),
                self::COURSE_MEDIUM_EDIT => ucwords(strtolower(str_replace('_', ' ', self::COURSE_MEDIUM_EDIT))),
                self::COURSE_MEDIUM_DELETE => ucwords(strtolower(str_replace('_', ' ', self::COURSE_MEDIUM_DELETE))),
            ],
            self::EVENT => [
                self::EVENT => ucwords(strtolower(str_replace('_', ' ', self::EVENT))),
                self::EVENT_VIEW => ucwords(strtolower(str_replace('_', ' ', self::EVENT_VIEW))),
                self::EVENT_ADD => ucwords(strtolower(str_replace('_', ' ', self::EVENT_ADD))),
                self::EVENT_EDIT => ucwords(strtolower(str_replace('_', ' ', self::EVENT_EDIT))),
                self::EVENT_DELETE => ucwords(strtolower(str_replace('_', ' ', self::EVENT_DELETE))),
            ],
            self::FEES => [
                self::FEES => ucwords(strtolower(str_replace('_', ' ', self::FEES))),
                self::FEES_VIEW => ucwords(strtolower(str_replace('_', ' ', self::FEES_VIEW))),
                self::FEES_ADD => ucwords(strtolower(str_replace('_', ' ', self::FEES_ADD))),
                self::FEES_EDIT => ucwords(strtolower(str_replace('_', ' ', self::FEES_EDIT))),
                self::FEES_DELETE => ucwords(strtolower(str_replace('_', ' ', self::FEES_DELETE))),
            ],
            self::FEE_DETAIL => [
                self::FEE_DETAIL => ucwords(strtolower(str_replace('_', ' ', self::FEE_DETAIL))),
                self::FEE_DETAIL_VIEW => ucwords(strtolower(str_replace('_', ' ', self::FEE_DETAIL_VIEW))),
                self::FEE_DETAIL_ADD => ucwords(strtolower(str_replace('_', ' ', self::FEE_DETAIL_ADD))),
                self::FEE_DETAIL_EDIT => ucwords(strtolower(str_replace('_', ' ', self::FEE_DETAIL_EDIT))),
                self::FEE_DETAIL_DELETE => ucwords(strtolower(str_replace('_', ' ', self::FEE_DETAIL_DELETE))),
            ],
            self::LOCATION => [
                self::LOCATION => ucwords(strtolower(str_replace('_', ' ', self::LOCATION))),
                self::LOCATION_VIEW => ucwords(strtolower(str_replace('_', ' ', self::LOCATION_VIEW))),
                self::LOCATION_ADD => ucwords(strtolower(str_replace('_', ' ', self::LOCATION_ADD))),
                self::LOCATION_EDIT => ucwords(strtolower(str_replace('_', ' ', self::LOCATION_EDIT))),
                self::LOCATION_DELETE => ucwords(strtolower(str_replace('_', ' ', self::LOCATION_DELETE))),
            ],
            self::ROLE => [
                self::ROLE => ucwords(strtolower(str_replace('_', ' ', self::ROLE))),
                self::ROLE_VIEW => ucwords(strtolower(str_replace('_', ' ', self::ROLE_VIEW))),
                self::ROLE_ADD => ucwords(strtolower(str_replace('_', ' ', self::ROLE_ADD))),
                self::ROLE_EDIT => ucwords(strtolower(str_replace('_', ' ', self::ROLE_EDIT))),
                self::ROLE_DELETE => ucwords(strtolower(str_replace('_', ' ', self::ROLE_DELETE))),
            ],
            self::MEDIUM => [
                self::MEDIUM => ucwords(strtolower(str_replace('_', ' ', self::MEDIUM))),
                self::MEDIUM_VIEW => ucwords(strtolower(str_replace('_', ' ', self::MEDIUM_VIEW))),
                self::MEDIUM_ADD => ucwords(strtolower(str_replace('_', ' ', self::MEDIUM_ADD))),
                self::MEDIUM_EDIT => ucwords(strtolower(str_replace('_', ' ', self::MEDIUM_EDIT))),
                self::MEDIUM_DELETE => ucwords(strtolower(str_replace('_', ' ', self::MEDIUM_DELETE))),
            ],
            self::SUBJECT => [
                self::SUBJECT => ucwords(strtolower(str_replace('_', ' ', self::SUBJECT))),
                self::SUBJECT_VIEW => ucwords(strtolower(str_replace('_', ' ', self::SUBJECT_VIEW))),
                self::SUBJECT_ADD => ucwords(strtolower(str_replace('_', ' ', self::SUBJECT_ADD))),
                self::SUBJECT_EDIT => ucwords(strtolower(str_replace('_', ' ', self::SUBJECT_EDIT))),
                self::SUBJECT_DELETE => ucwords(strtolower(str_replace('_', ' ', self::SUBJECT_DELETE))),
            ],
            self::PERMISSION => [
                self::PERMISSION => ucwords(strtolower(str_replace('_', ' ', self::PERMISSION))),
                self::PERMISSION_VIEW => ucwords(strtolower(str_replace('_', ' ', self::PERMISSION_VIEW))),
                self::PERMISSION_ADD => ucwords(strtolower(str_replace('_', ' ', self::PERMISSION_ADD))),
                self::PERMISSION_EDIT => ucwords(strtolower(str_replace('_', ' ', self::PERMISSION_EDIT))),
                self::PERMISSION_DELETE => ucwords(strtolower(str_replace('_', ' ', self::PERMISSION_DELETE))),
            ],
            self::LISTTYPE => [
                self::LISTTYPE => ucwords(strtolower(str_replace('_', ' ', self::LISTTYPE))),
                self::LISTTYPE_VIEW => ucwords(strtolower(str_replace('_', ' ', self::LISTTYPE_VIEW))),
                self::LISTTYPE_ADD => ucwords(strtolower(str_replace('_', ' ', self::LISTTYPE_ADD))),
                self::LISTTYPE_EDIT => ucwords(strtolower(str_replace('_', ' ', self::LISTTYPE_EDIT))),
                self::LISTTYPE_DELETE => ucwords(strtolower(str_replace('_', ' ', self::LISTTYPE_DELETE))),
            ],
            self::EXISTING_STUDENT => [
                self::EXISTING_STUDENT => ucwords(strtolower(str_replace('_', ' ', self::EXISTING_STUDENT))),
                self::EXISTING_STUDENT_VIEW => ucwords(strtolower(str_replace('_', ' ', self::EXISTING_STUDENT_VIEW))),
                self::EXISTING_STUDENT_ADD => ucwords(strtolower(str_replace('_', ' ', self::EXISTING_STUDENT_ADD))),
                self::EXISTING_STUDENT_EDIT => ucwords(strtolower(str_replace('_', ' ', self::EXISTING_STUDENT_EDIT))),
                self::EXISTING_STUDENT_DELETE => ucwords(strtolower(str_replace('_', ' ', self::EXISTING_STUDENT_DELETE))),
            ],
            self::MEDIA => [
                self::MEDIA => ucwords(strtolower(str_replace('_', ' ', self::MEDIA))),
                self::MEDIA_VIEW => ucwords(strtolower(str_replace('_', ' ', self::MEDIA_VIEW))),
                self::MEDIA_ADD => ucwords(strtolower(str_replace('_', ' ', self::MEDIA_ADD))),
                self::MEDIA_EDIT => ucwords(strtolower(str_replace('_', ' ', self::MEDIA_EDIT))),
                self::MEDIA_DELETE => ucwords(strtolower(str_replace('_', ' ', self::MEDIA_DELETE))),
            ],
            self::REPORT => [
                self::REPORT => ucwords(strtolower(str_replace('_', ' ', self::REPORT))),
                self::REPORT_VIEW => ucwords(strtolower(str_replace('_', ' ', self::REPORT_VIEW))),
                self::REPORT_ADD => ucwords(strtolower(str_replace('_', ' ', self::REPORT_ADD))),
                self::REPORT_EDIT => ucwords(strtolower(str_replace('_', ' ', self::REPORT_EDIT))),
                self::REPORT_DELETE => ucwords(strtolower(str_replace('_', ' ', self::REPORT_DELETE))),
            ],
            self::ACCOUNT_HEAD => [
                self::ACCOUNT_HEAD => ucwords(strtolower(str_replace('_', ' ', self::ACCOUNT_HEAD))),
                self::ACCOUNT_HEAD_VIEW => ucwords(strtolower(str_replace('_', ' ', self::ACCOUNT_HEAD_VIEW))),
                self::ACCOUNT_HEAD_ADD => ucwords(strtolower(str_replace('_', ' ', self::ACCOUNT_HEAD_ADD))),
                self::ACCOUNT_HEAD_EDIT => ucwords(strtolower(str_replace('_', ' ', self::ACCOUNT_HEAD_EDIT))),
                self::ACCOUNT_HEAD_DELETE => ucwords(strtolower(str_replace('_', ' ', self::ACCOUNT_HEAD_DELETE))),
            ],
            self::LAB_PRACTICAL => [
                self::LAB_PRACTICAL => ucwords(strtolower(str_replace('_', ' ', self::LAB_PRACTICAL))),
                self::LAB_PRACTICAL_VIEW => ucwords(strtolower(str_replace('_', ' ', self::LAB_PRACTICAL_VIEW))),
                self::LAB_PRACTICAL_EDIT => ucwords(strtolower(str_replace('_', ' ', self::LAB_PRACTICAL_EDIT))),
                self::LAB_PRACTICAL_DELETE => ucwords(strtolower(str_replace('_', ' ', self::LAB_PRACTICAL_DELETE))),
            ],
            self::CALENDAR => [
                self::CALENDAR => ucwords(strtolower(str_replace('_', ' ', self::CALENDAR))),
                self::CALENDAR_VIEW => ucwords(strtolower(str_replace('_', ' ', self::CALENDAR_VIEW))),
            ],
            self::STUDENT_CONNECTION => [
                self::STUDENT_CONNECTION => ucwords(strtolower(str_replace('_', ' ', self::STUDENT_CONNECTION))),
                self::STUDENT_CONNECTION_VIEW => ucwords(strtolower(str_replace('_', ' ', self::STUDENT_CONNECTION_VIEW))),
            ],
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getUserPermissionArr($key = null)
    {
        $permission = [
            self::USER => 'Access User',
            self::USER_ADD_EDIT => 'Create / Update User',
            self::USER_DELETE => 'Delete User',
            self::USER_PERMISSION => 'Assign / Revoke User Permission',
            self::USER_AUTO_LOGIN => 'Auto login user',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getStudyCentrePremissionArr($key = null)
    {
        $permission = [
            self::STUDY_CENTRE => 'STUDY CENTRE',
            self::STUDY_CENTRE_VIEW => 'STUDY CENTRE VIEW',
            self::IMPORT => 'IMPORT',
            self::STUDY_CENTRE_EDIT => 'STUDY CENTRE EDIT',
            self::STUDY_CENTRE_DELETE => 'STUDY CENTRE DELETE',
            self::FUTURE_STATUS => 'FUTURE STATUS',
            self::SHIFT_STUDENTS => 'SHIFT STUDENTS',
            self::UPDATE_STUDY_CENTRE => 'Upate STUDY CENTRE',
            self::CHANGE_PASSWORD_STUDY_CENTRE => 'CHANGE PASSWORD STUDY CENTRE',
            self::CREATE_USER => 'Create USER',
            self::SHORT_FEE => 'SHORT FEE',
            self::UPDATE_TRANSACTION => 'Update Ttransaction',
            self::PRINT_RECEIPT => 'PRINT RECEIPT',
            self::OTHER_LOGIN => 'OTHER LOGIN',
            self::ADD_REMARK => 'ADD REMARK',
            self::INACTIVE_STUDY_CENTRE => 'INACTIVE STUDY CENTRE',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    } 
    
    public static function getRegionalCentrePermissionArr($key = null)
    {
        $permission = [
            self::REGIONAL_CENTER => 'REGIONAL CENTER',
            self::ADD_EDIT_REGIONAL_CENTER => 'ADD EDIT REGIONAL CENTER',
            self::DELETE_REGIONAL_CENTER => 'Delete REGIONAL CENTER',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    } 

    public static function getReportPermissionArr($key = null)
    {
        $permission = [
            self::REPORT => 'Report',
           
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }
   
    public static function getSubPermissionArr($key = null)
    {
        $permission = [
            self::STUDENT => 'Module Student',
            self::VIEW_STUDENT_DETAILS => 'View Student Details',
            self::VIEW_STUDENT_DOCUMENTS => 'View Documents',
            self::VIEW_DOCUMENT_ARCHIVE => 'View Document Archive',
            self::VIEW_HALL_TICKET => 'View Hall Ticket',
            self::VIEW_ID_CARD => 'View ID-Card',
            self::PRINT_FORM => 'Print Form',
            self::CALL_STUDENT => 'Call Student',
            self::VIEW_TRANSACTION_DETAIL => 'View Transaction',
            self::PAID_STUDENT => 'Paid Student',
            self::UNPAID_STUDENT => 'Unpaid Student',
            self::OOSC_UNPAID => 'OOSC Unpaid Student',
            self::EXAM_FEE_PAID => 'Exam Fee Paid Student',
            self::RECHECK_FEE_PAID => 'Recheck Fee Paid Student',
            self::EXPORT_DATA => 'Export Data',
            self::APPROVED_STUDENT => 'Approved Student',
            self::VERIFY_ADM => 'Verify Admission',
            self::CONFIRM_ADM => 'Confirm Admission',
            self::REJECT_ADM => 'Reject Admission',
            self::UNREJECT_ADM => 'Un-Reject Admission',
            self::CANCEL_VERIFICATION => 'Cancel Verification',
            self::ALLOCATE_CENTRE => 'Allocate Centre',
            self::SEND_EMAIL => 'Send Email',
            self::ADD_SHORT_FEE => 'Add Short Fee',
            self::DELETE_SHORT_FEE => 'Delete Short Fee',
            self::VERIFY_STUDENT_FROM_DIGILOCKER => 'Verify Student From Digilocker',
            self::RE_REGISTER_STUDENT => 'Re-Register Student',
            self::SEND_MESSAGE => 'Send Message',
            self::COMMENT_STUDENT => 'Comment Student',
            self::UPDATE_STUDENT => 'Update Student',
            self::UPDATE_STUDENT_BASIC_DETAIL => 'Update Basic Detail',
            self::EXPORT_STUDENT => 'Export Student',            
            self::BULK_CONFIRMATION_ADMISSION => 'Bulk Confirm Admission',
            self::BULK_ID_CARD => 'Bulk Id Card',
            self::BULK_SEND_EMAIL => 'Bulk Send Email',
            self::BULK_SEND_SMS => 'Bulk Send SMS',
            self::BULK_PAYMENT => 'Bulk Payment',
            self::BULK_PAYMENT_EXAM_FEE => 'Bulk Payment Exam Fee',
            self::ALLOW_UPDATE_PAYMENT => 'Update Payment',
            self::AUTO_LOGIN_STUDENT => 'Auto Login Student',
            self::DELETE_STUDENT => 'Delete Student',
            self::VIEW_DELETE_STUDENT => 'View Deleted Student',
            self::RESTORE_STUDENT => 'Restore Deleted Student',
            self::CHANGE_PASSWORD_STUDENT => 'Change Password Student',
            self::TRANSACTION => 'Access Transaction Module',
            self::ADDRESS_EXPORT => 'Address Export',
            self::STUDENT_ACTIVITY_VIEW => 'Student Activity View',
            self::DELETE_SUBJECTS => 'Delete Subjects',
            self::ASSIGN_USER => 'Assign User',
            self::VIEW_STUDENT_VIDEO_SCREEN => 'View Video Screen',
            self::APPROVE_REJECT_VIDEO => 'Approve Reject Video',
            self::STUDENT_ACTIVITY => 'Student Activity',
            self::STUDENT_ALL_ACTIVITY => 'Student All Activity',
            self::STUDENT_ATTENDANCE => 'Student Attendance',
            self::STUDENT_EXPORT => 'Student Export',
            self::STUDENT_PHOTO => 'Student Photo',
            self::STUDENT_RESULT_ENTRY => 'Student Result Entry',
            self::STUDENT_RESULT_SUMMARY => 'Student Result Summary',
            self::STUDENT_ACTIVITY_REPORT => 'Student Activity Report',
            self::STUDENT_SEND_MESSAGE => 'Student Send Message',
            self::STUDENT_SEND_EMAIL => 'Student Send Email',
            self::STUDENT_SECRECY => 'StudentSecrecy',
            self::STUDENT_TOC => 'Student Toc',
            self::STUDENT_ADMISSION_EXPORT => 'Student Admission Export',
            self::STUDENT_TMA_MARKS => 'Student Tma Marks',
            self::STUDENT_TMA_ARCHIEVED_LIST => 'Student Tma Archieved List',
            self::STUDENT_TMA_LATE_FEE_LIST => 'Student Tma Late Fee List',
            self::STUDENT_TMA_RECIEVED_LIST => 'Student Tma Recieved List',
            self::STUDENT_TMA_ARCHIVED_RECIEVED_LIST => 'Student Tma Archieved Recieved List',
            self::STUDENT_TMA_LATE_FEE_RECIEVED_LIST => 'Student Tma Late Fee Recieved List',
            self::STUDENT_TMA_REPORT => 'Student Tma Report',
            self::STUDENT_TMA_PREVIOUS_REPORT => 'Student Tma Previous Report',
            self::STUDENT_TMA_LATE_FEE_REPORT => 'Student Tma Late Fee Report',
            self::STUDENT_TMA_SUBJECT_LIST => 'Student Tma Subject List',
            self::STUDENT_TMA_MAPPED_SUBJECT_LIST => 'Student Tma Mapped Subject List',
            self::RC_AND_AI_WISE_RE_ALLOCATE_TMA => 'Rc and Ai Wise Reallocate Tma',
            self::TMA_STUDENT_RE_ALLOCATION_SUBJECT_LIST => 'Tma Student Reallocation Subject List'
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }
   
    public static function getStudentEservicePermissionArr($key = null)
    {
        $permission = [
            self::ESERVICE => 'Access Eservice',
            self::ESERVICE_CREATE_UPDATE => 'Eservice Create/Update',
            self::ESERVICE_DELETE => 'Eservice Delete',
            self::ESERVICE_DETAIL => 'Eservice Detail',
            self::STUDENT_ESERVICE => 'Access Student Eservice',
            self::VERIFY_ESERVICE => 'Verify Eservice',
            self::CONFIRM_ESERVICE => 'Confirm eservice',
            self::REJECT_ESERVICE => 'Reject Eservice',
            self::BULK_CONFIRM_ESERVICE => 'Bulk Confirm Eservice',
            self::BULK_REJECT_ESERVICE => 'Bulk Reject Eservice',
            self::BULK_SMS_ESERVICE => 'Bulk SMS Student Eservice',
            self::BULK_EMAIL_ESERVICE => 'Bulk Email Student Eservice',
            self::STUDENT_ESERVICE_COMMENT => 'Student Eservice Comment',
            self::STUDENT_ESERVICE_ACTIVITY => 'Student Eservice Activity',
            self::STUDENT_ESERVICE_HISTORY => 'Student Eservice History',
            self::STUDENT_ESERVICE_VIEW => 'Student Eservice View'
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getAwardEntryPermissionArr($key = null)
    {
        $permission = [
            self::AWARD_ENTRY => 'AWARD ENTRY',
            self::AWARD_ENTRY_VIEW => 'AWARD ENTRY VIEW',
            self::AWARD_ENTRY_EDIT => 'AWARD ENTRY EDIT',
            self::AWARD_ENTRY_DELETE => 'AWARD ENTRY DELETE',
            self::AWARD_ENTRY_STATUS => 'AWARD ENTRY STATUS',
            self::AWARD_ENTRY_PRINT => 'AWARD ENTRY PRINT',
            self::IMPORT_AWARD_ENTRY => 'IMPORT AWARD ENTRY',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getDashboardNotificationPermissionArr($key = null)
    {
        $permission = [
            self::DASHBOARD_NOTIFICATION => 'DASHBOARD NOTIFICATION',
            self::DASHBOARD_NOTIFICATION_VIEW => 'DASHBOARD NOTIFICATION VIEW',
            self::DASHBOARD_NOTIFICATION_ADD => 'DASHBOARD NOTIFICATION ADD',
            self::DASHBOARD_NOTIFICATION_DELETE => 'DASHBOARD NOTIFICATION DELETE',
            self::DASHBOARD_NOTIFICATION_EDIT => 'DASHBOARD NOTIFICATION EDIT',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getExamCentrePermissionArr($key = null)
    {
        $permission = [
            self::EXAM_CENTER => 'EXAM CENTER',
            self::ADD_EDIT_EXAM_CENTER => 'ADD EDIT EXAM CENTER',
            self::DELETE_EXAM_CENTER => 'DELETe EXAM CENTER',
            self::VIEW_DETAIL_EXAM_CENTER => 'VIEW DETAIL EXAM CENTER',
            self::VIEW_CALENDER_EXAM_CENTER => 'VIEW CALENDER EXAM CENTER',
            self::CREATE_CALENDER_EXAM_CENTER => 'CREATe CALENDER EXAM CENTER',
            self::TODAY_EXAM => 'TODAY EXAM',
            self::EXAM_SEATS => 'EXAM SEATS',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getExamCentrePracticalPermissionArr($key = null)
    {
        $permission = [
            self::EXAM_CENTER => 'EXAM CENTER',
            self::EXAM_CENTER_VIEW => 'EXAM CENTER VIEW',
            self::EXAM_CENTER_PRACTICAL => 'EXAM CENTER PRACTICAL',
            self::EXAM_CENTER_PRACTICAL_CREATE_EDIT => 'EXAM CENTER PRACTICAL CREATE',
            self::EXAM_CENTER_PRACTICAL_VIEW => 'EXAM CENTER PRACTICAL VIEW',
            self::EXAM_CENTER_PRACTICAL_DELETE => 'EXAM CENTER PRACTICAL DELETE',
            self::EXAM_CENTER_PRACTICAL_EXAM_SEATS => 'EXAM CENTER PRACTICAL EXAM SEATS',
            self::EXAM_CENTER_PRACTICAL_CREATE_CALENDER => 'EXAM CENTER PRACTICAL CREATE CALENDER',
            self::EXAM_CENTER_PRACTICAL_VIEW_CALENDER => 'EXAM CENTER PRACTICAL VIEW CALENDER',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getExamOnDemandPermissionArr($key = null)
    {
        $permission = [
            self::EXAM_ON_DEMAND => 'EXAM ON DEMAND',
            self::EXAM_ON_DEMAND_ADD => 'EXAM ON DEMAND ADD',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getLogStudentDeletePermissionArr($key = null)
    {
        $permission = [
            self::LOG_STUDENT_DELETE => 'LOG STUDENT DELETE',
            self::LOG_STUDENT_DELETE_VIEW => 'LOG STUDENT DELETE VIEW',
            self::LOG_STUDENT_EXPORT => 'LOG STUDENT EXPORT',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getLogStudentResultCorrectionPermissionArr($key = null)
    {
        $permission = [
            self::LOG_STUDENT_RESULT_CORRECTION => 'LOG STUDENT RESULT CORRECTION',
            self::LOG_STUDENT_RESULT_CORRECTION_VIEW => 'LOG STUDENT RESULT CORRECTION VIEW',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getOtherTransactionsPermissionArr($key = null)
    {
        $permission = [
            self::OTHER_TRANSACTION => 'OTHER TRANSACTION',
            self::OTHER_TRANSACTION_VIEW => 'OTHER TRANSACTION VIEW',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getLogOtpPermissionArr($key = null)
    {
        $permission = [
            self::OTP_LOG => 'OTP LOG',
            self::OTP_LOG_VIEW => 'OTP LOG VIEW',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getRefundPermissionArr($key = null)
    {
        $permission = [
            self::REFUND => 'REFUND',
            self::REFUND_VIEW => 'REFUND VIEW',
            self::EXPORT_REFUND_TRANSACTIONS => 'EXPORT REFUND TRANSACTIONS',
            self::INITIATE_REFUND => 'INITIATE REFUND',
            self::REFUND_SUMMARY => 'REFUND SUMMARY',
            self::SCHEDULE_TRANSACTIONS => 'SCHEDULE TRANSACTIONS',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getResultCorrectionPermissionArr($key = null)
    {
        $permission = [
            self::RESULT_CORRECTION => 'RESULT CORRECTION',
            self::RESULT_CORRECTION_VIEW => 'RESULT CORRECTION VIEW',
            self::RESULT_CORRECTION_EDIT => 'RESULT CORRECTION EDIT',
            self::RESULT_CORRECTION_DELETE => 'RESULT CORRECTION DELETE',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getStudentResultPermissionArr($key = null)
    {
        $permission = [
            self::STUDENT_RESULT => 'STUDENT RESULT',
            self::STUDENT_RESULT_VIEW => 'STUDENT RESULT VIEW',
            self::STUDENT_RESULT_EXPORT => 'STUDENT RESULT EXPORT',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getStudentResultCorrectionPermissionArr($key = null)
    {
        $permission = [
            self::STUDENT_RESULT_CORRECTION => 'STUDENT RESULT CORRECTION',
            self::STUDENT_RESULT_CORRECTION_VIEW => 'STUDENT RESULT CORRECTION VIEW',
            self::STUDENT_RESULT_CORRECTION_EDIT => 'STUDENT RESULT CORRECTION EDIT',
            self::STUDENT_RESULT_CORRECTION_SEND_MESSAGE => 'SEND MESSAGE',
            self::STUDENT_RESULT_CORRECTION_CALL_STUDENT => 'CALL STUDENT',
            self::STUDENT_RESULT_CORRECTION_SEND_EMAIL => 'SEND EMAIL',
            self::STUDENT_RESULT_CORRECTION_VERIFY => 'VERIFY',
            self::STUDENT_RESULT_CORRECTION_ASSIGN_TO_USER => 'ASSIGN TO USER',
            self::STUDENT_RESULT_CORRECTION_BULK_ASSIGN_TO_USER => 'BULK ASSIGN TO USER',
            self::STUDENT_RESULT_CORRECTION_REJECT => 'REJECT',
            self::STUDENT_RESULT_CORRECTION_FORWARD_TO_SPOT_EVALUATION => 'FORWARD TO SPOT EVALUATION',
            self::STUDENT_RESULT_CORRECTION_FINAL_COMMENTS => 'FINAL COMMENTS',
            self::STUDENT_RESULT_CORRECTION_PRINT => 'PRINT',
            self::STUDENT_RESULT_CORRECTION_HISTORY => 'HISTORY VIEW',
            self::LOG_STUDENT_RESULT_CORRECTION => 'LOG STUDENT RESULT CORRECTION',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getStudentSubjectTmaLogPermissionArr($key = null)
    {
        $permission = [
            self::STUDENT_SUBJECT_TMA_LOG => 'STUDENT SUBJECT TMA LOG',
            self::STUDENT_SUBJECT_TMA_LOG_VIEW => 'STUDENT SUBJECT TMA LOG VIEW',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getVideoGalleryPermissionArr($key = null)
    {
        $permission = [
            self::VIDEO_GALLERY => 'VIDEO GALLERY',
            self::VIDEO_GALLERY_VIEW => 'VIDEO GALLERY VIEW',
            self::VIDEO_GALLERY_EDIT => 'VIDEO GALLERY EDIT',
            self::VIDEO_GALLERY_DELETE => 'VIDEO GALLERY DELETE',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getStudyCentreSeatPermissionArr($key = null)
    {
        $permission = [
            self::STUDY_CENTRE_SEAT => 'STUDY CENTRE SEAT',
            self::STUDY_CENTRE_SEAT_VIEW => 'STUDY CENTRE SEAT VIEW',
            self::STUDY_CENTRE_SEAT_UPDATE => 'STUDY CENTRE SEAT UPDATE',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getStudyCentreRefundPermissionArr($key = null)
    {
        $permission = [
            self::STUDY_CENTRE_REFUND => 'STUDY CENTRE REFUND',
            self::STUDY_CENTRE_REFUND_VIEW => 'STUDY CENTRE REFUND VIEW',
            self::STUDY_CENTRE_REFUND_SCHEDULE => 'STUDY CENTRE REFUND SCHEDULE',
            self::STUDY_CENTRE_REFUND_INITIATE => 'STUDY CENTRE REFUND INITIATE',
            self::STUDY_CENTRE_REFUND_SUMMARY => 'STUDY CENTRE REFUND SUMMARY',
            self::STUDY_CENTRE_VIEW_REFUND => 'STUDY CENTRE VIEW REFUND',
            self::STUDY_CENTRE_REFUND_PROCESS => 'STUDY CENTRE REFUND PROCESS',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getStudyCentreSubjectPermissionArr($key = null)
    {
        $permission = [
            self::STUDY_CENTRE_SUBJECT => 'STUDY CENTRE SUBJECT',
            self::STUDY_CENTRE_SUBJECT_UPDATE => 'STUDY CENTRE SUBJECT UPDATE',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getSubjectExpertPermissionArr($key = null)
    {
        $permission = [
            self::SUBJECT_EXPERT => 'SUBJECT EXPERT',
            self::SUBJECT_EXPERT_VIEW => 'SUBJECT EXPERT VIEW',
            self::SUBJECT_EXPERT_ADD => 'SUBJECT EXPERT ADD',
            self::SUBJECT_EXPERT_BASIC_DETAIL => 'SUBJECT EXPERT BASIC DETAIL',
            self::SUBJECT_EXPERT_OTHER_DETAIL => 'SUBJECT EXPERT OTHER DETAIL',   
            self::SUBJECT_EXPERT_UPLOAD_DOCUMENTS => 'SUBJECT EXPERT UPLOAD DOCUMENTS',
            self::SUBJECT_EXPERT_REVIEW => 'SUBJECT EXPERT REVIEW', 
            self::SUBJECT_EXPERT_STATUS => 'SUBJECT EXPERT STATUS',
            self::SUBJECT_EXPERT_DELETE => 'SUBJECT EXPERT DELETE',
            self::SUBJECT_EXPERT_AUTO_LOGIN => 'SUBJECT EXPERT AUTO LOGIN',
            self::SUBJECT_EXPERT_VIEW_DETAIL => 'SUBJECT EXPERT VIEW DETAIL',
            
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getSummativeAssessmentPermissionArr($key = null)
    {
        $permission = [
            self::SUMMATIVE_ASSESSMENT => 'SUMMATIVE ASSESSMENT',
            self::SUMMATIVE_ASSESSMENT_VIEW => 'SUMMATIVE ASSESSMENT VIEW',
            self::SUMMATIVE_ASSESSMENT_UPDATE => 'SUMMATIVE ASSESSMENT UPDATE',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getTejasviniPermissionArr($key = null)
    {
        $permission = [
            self::TEJASVINI => 'TEJASVINI',
            self::TEJASVINI_VIEW => 'TEJASVINI VIEW',
            self::TEJAVINI_EXPORT => 'TEJAVINI EXPORT',
            self::TEJASVINI_SYNC_DATA => 'TEJASVINI SYNC DATA',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getTemplatePermissionArr($key = null)
    {
        $permission = [
            self::TEMPLATE => 'TEMPLATE',
            self::TEMPLATE_VIEW => 'TEMPLATE VIEW',
            self::TEMPLATE_ADD => 'TEMPLATE ADD',
            self::TEMPLATE_UPDATE => 'TEMPLATE UPDATE',
            self::TEMPLATE_DELETE => 'TEMPLATE DELETE',
            self::TEMPLATE_STATUS => 'TEMPLATE STATUS',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getTmaPermissionArr($key = null)
    {
        $permission = [
            self::TMA => 'TMA',
            self::TMA_VIEW => 'TMA VIEW',
            self::TMA_VERIFY => 'TMA VERIFY',
            self::ACTIVE_TMA => 'ACTIVE TMA',
            self::UPLOAD_TMA => 'UPLOAD TMA',
            self::TMA_LIST => 'TMA LIST',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getTocManagerPermissionArr($key = null)
    {
        $permission = [
            self::TOC_MANAGER => 'TOC MANAGER',
            self::TOC_MANAGER_VIEW => 'TOC MANAGER VIEW',
            self::TOC_EXPORT_LIST => 'TOC EXPORT LIST',
            self::TOC_UPLOAD_FILE => 'TOC UPLOAD FILE',
            self::MARKSHEET_STATUS => 'MARKSHEET STATUS',
            self::ADD_COMMENTS => 'ADD COMMENTS',
            self::ADD_MARKS => 'ADD MARKS',
            self::UPDATE_STATUS => 'Update STATUS',
            self::TOC_UPDATE_DETAILS => 'TOC UPDATE DETAILS',
            self::TOC_IMPORT =>  'TOC IMPORT',
            self::TOC_DOWNLOAD_TEMPLATE => 'TOC DOWNLOAD TEMPLATE',
            self::TOC_EXPORT_TXT => 'TOC EXPORT TXT',
            self::TOC_EXPORT_RAW => 'TOC EXPORT RAW',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getTransactionPermissionArr($key = null)
    {
        $permission = [
            self::TRANSACTION => 'TRANSACTION',
            self::TRANSACTION_VIEW => 'TRANSACTION VIEW',
            self::TRANSACTION_UPDATE => 'TRANSACTION UPDATE',
            self::TRANSACTION_UPDATE_ICICI => 'TRANSACTION UPDATE ICICI',
            self::TRANSACTION_UPDATE_BOI => 'TRANSACTION UPDATE BOI',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getUserActivityPermissionArr($key = null)
    {
        $permission = [
            self::USER_ACTIVITY => 'USER ACTIVITY',
            self::USER_ACTIVITY_VIEW => 'USER ACTIVITY VIEW',
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getModulePermissionArr($key = null)
    {
        $permission = [
            self::MODULE_ACCOUNTANT => [
                self::MODULE_ACCOUNTANT => ucwords(strtolower(str_replace('_', ' ', self::MODULE_ACCOUNTANT))),
                self::ACCOUNTANT_VIEW_TRANSACTION => ucwords(strtolower(str_replace('_', ' ', self::ACCOUNTANT_VIEW_TRANSACTION))),
            ],
            self::MODULE_ADMISSION_APPROVER => [
                self::MODULE_ADMISSION_APPROVER => ucwords(strtolower(str_replace('_', ' ', self::MODULE_ADMISSION_APPROVER))),
                self::VIEW_ADMISSION_APPROVER_APPROVED_STUDENT => ucwords(strtolower(str_replace('_', ' ', self::VIEW_ADMISSION_APPROVER_APPROVED_STUDENT))),
            ],
            self::MODULE_ADMISSION_VERIFIER => [
                self::MODULE_ADMISSION_VERIFIER => ucwords(strtolower(str_replace('_', ' ', self::MODULE_ADMISSION_VERIFIER))),
                self::VIEW_ADMISSION_VERIFIER_APPROVED_STUDENT => ucwords(strtolower(str_replace('_', ' ', self::VIEW_ADMISSION_VERIFIER_APPROVED_STUDENT))),
            ],
            self::MODULE_CSC_WALLET => [
                self::MODULE_CSC_WALLET => ucwords(strtolower(str_replace('_', ' ', self::MODULE_CSC_WALLET))),
                self::VIEW_CSC_WALLET => ucwords(strtolower(str_replace('_', ' ', self::VIEW_CSC_WALLET))),
                self::PROCESS_REFUND => ucwords(strtolower(str_replace('_', ' ', self::PROCESS_REFUND))),
                self::VIEW_REFUND => ucwords(strtolower(str_replace('_', ' ', self::VIEW_REFUND))),
                self::VIEW_OTHER_REFUND => ucwords(strtolower(str_replace('_', ' ', self::VIEW_OTHER_REFUND))),

            ],
            self::MODULE_CSC_WALLET => [
                self::MODULE_CSC_WALLET => ucwords(strtolower(str_replace('_', ' ', self::MODULE_CSC_WALLET))),
                self::VIEW_CSC_WALLET => ucwords(strtolower(str_replace('_', ' ', self::VIEW_CSC_WALLET))),
                self::PROCESS_REFUND => ucwords(strtolower(str_replace('_', ' ', self::PROCESS_REFUND))),
                self::VIEW_REFUND => ucwords(strtolower(str_replace('_', ' ', self::VIEW_REFUND))),
                self::VIEW_OTHER_REFUND => ucwords(strtolower(str_replace('_', ' ', self::VIEW_OTHER_REFUND))),

            ],
            self::MODULE_CSC_WALLET => [
                self::MODULE_CSC_WALLET => ucwords(strtolower(str_replace('_', ' ', self::MODULE_CSC_WALLET))),
                self::VIEW_CSC_WALLET => ucwords(strtolower(str_replace('_', ' ', self::VIEW_CSC_WALLET))),
                self::PROCESS_REFUND => ucwords(strtolower(str_replace('_', ' ', self::PROCESS_REFUND))),
                self::VIEW_REFUND => ucwords(strtolower(str_replace('_', ' ', self::VIEW_REFUND))),
                self::VIEW_OTHER_REFUND => ucwords(strtolower(str_replace('_', ' ', self::VIEW_OTHER_REFUND))),

            ],
            self::MODULE_CSC_WALLET => [
                self::MODULE_CSC_WALLET => ucwords(strtolower(str_replace('_', ' ', self::MODULE_CSC_WALLET))),
                self::VIEW_CSC_WALLET => ucwords(strtolower(str_replace('_', ' ', self::VIEW_CSC_WALLET))),
                self::PROCESS_REFUND => ucwords(strtolower(str_replace('_', ' ', self::PROCESS_REFUND))),
                self::VIEW_REFUND => ucwords(strtolower(str_replace('_', ' ', self::VIEW_REFUND))),
                self::VIEW_OTHER_REFUND => ucwords(strtolower(str_replace('_', ' ', self::VIEW_OTHER_REFUND))),

            ],
            self::MODULE_CSC_WALLET => [
                self::MODULE_CSC_WALLET => ucwords(strtolower(str_replace('_', ' ', self::MODULE_CSC_WALLET))),
                self::VIEW_CSC_WALLET => ucwords(strtolower(str_replace('_', ' ', self::VIEW_CSC_WALLET))),
                self::PROCESS_REFUND => ucwords(strtolower(str_replace('_', ' ', self::PROCESS_REFUND))),
                self::VIEW_REFUND => ucwords(strtolower(str_replace('_', ' ', self::VIEW_REFUND))),
                self::VIEW_OTHER_REFUND => ucwords(strtolower(str_replace('_', ' ', self::VIEW_OTHER_REFUND))),

            ],
            self::MODULE_CSC_WALLET => [
                self::MODULE_CSC_WALLET => ucwords(strtolower(str_replace('_', ' ', self::MODULE_CSC_WALLET))),
                self::VIEW_CSC_WALLET => ucwords(strtolower(str_replace('_', ' ', self::VIEW_CSC_WALLET))),
                self::PROCESS_REFUND => ucwords(strtolower(str_replace('_', ' ', self::PROCESS_REFUND))),
                self::VIEW_REFUND => ucwords(strtolower(str_replace('_', ' ', self::VIEW_REFUND))),
                self::VIEW_OTHER_REFUND => ucwords(strtolower(str_replace('_', ' ', self::VIEW_OTHER_REFUND))),

            ],
            self::MODULE_EXAMINER => [
                self::MODULE_EXAMINER => ucwords(strtolower(str_replace('_', ' ', self::MODULE_EXAMINER))),
                self::VIEW_DATA => ucwords(strtolower(str_replace('_', ' ', self::VIEW_DATA))),
                self::LOAD_EXAM => ucwords(strtolower(str_replace('_', ' ', self::LOAD_EXAM))),
                self::VIEW_SUMMARY => ucwords(strtolower(str_replace('_', ' ', self::VIEW_SUMMARY))),
                self::VERIFY_PAPER => ucwords(strtolower(str_replace('_', ' ', self::VERIFY_PAPER))),
                self::DELETE_PAPER => ucwords(strtolower(str_replace('_', ' ', self::DELETE_PAPER))),
                self::UPLOAD_SECONDARY_EXAM => ucwords(strtolower(str_replace('_', ' ', self::UPLOAD_SECONDARY_EXAM))),
                self::UPLOAD_SENIOR_SECONDARY_EXAM => ucwords(strtolower(str_replace('_', ' ', self::UPLOAD_SENIOR_SECONDARY_EXAM))),
                self::DOWNLOAD_PAPER => ucwords(strtolower(str_replace('_', ' ', self::DOWNLOAD_PAPER))),
                self::DOWNLOAD_ALL_PAPER => ucwords(strtolower(str_replace('_', ' ', self::DOWNLOAD_ALL_PAPER))),
                self::VERIFY_ALL_PAPER => ucwords(strtolower(str_replace('_', ' ', self::VERIFY_ALL_PAPER))),
                self::DELETE_ALL_PAPER => ucwords(strtolower(str_replace('_', ' ', self::DELETE_ALL_PAPER))),

            ],
            self::MODULE_MAKER => [
                self::MODULE_MAKER => ucwords(strtolower(str_replace('_', ' ', self::MODULE_MAKER))),
                self::APPROVED_STUDENTS => ucwords(strtolower(str_replace('_', ' ', self::APPROVED_STUDENTS))),
                self::UNPAID_STUDENTS => ucwords(strtolower(str_replace('_', ' ', self::UNPAID_STUDENTS))),
            ],
            self::MODULE_MPDD => [
                self::MODULE_MPDD => ucwords(strtolower(str_replace('_', ' ', self::MODULE_MPDD))),
                self::EXPORT_CSV => ucwords(strtolower(str_replace('_', ' ', self::EXPORT_CSV))),
                self::UPDATE_BOOK_STATUS => ucwords(strtolower(str_replace('_', ' ', self::UPDATE_BOOK_STATUS))),
                self::UPLOAD_BOOK_STATUS => ucwords(strtolower(str_replace('_', ' ', self::UPLOAD_BOOK_STATUS))),
            ],
            self::MODULE_NODAL_CENTRE => [               
                self::MODULE_NODAL_CENTRE => ucwords(strtolower(str_replace('_', ' ', self::MODULE_NODAL_CENTRE))),
                self::VIEW_NODAL_APPROVED_STUDENTS => ucwords(strtolower(str_replace('_', ' ', self::VIEW_NODAL_APPROVED_STUDENTS))),
            ],
            self::MODULE_OBE => [
                self::MODULE_OBE => ucwords(strtolower(str_replace('_', ' ', self::MODULE_OBE))),
                self::VIEW_OBE_STUDENTS => ucwords(strtolower(str_replace('_', ' ', self::VIEW_OBE_STUDENTS))),
                self::VIEW_OBE_BASIC_DETAILS => ucwords(strtolower(str_replace('_', ' ', self::VIEW_OBE_BASIC_DETAILS))),
            ],
            self::MODULE_PROJECT_MANAGER => [
                self::MODULE_PROJECT_MANAGER => ucwords(strtolower(str_replace('_', ' ', self::MODULE_PROJECT_MANAGER))),
                self::VIEW_PM_UNPAID_STUDENT => ucwords(strtolower(str_replace('_', ' ', self::VIEW_PM_UNPAID_STUDENT))),
                self::VIEW_PM_PAID_STUDENT => ucwords(strtolower(str_replace('_', ' ', self::VIEW_PM_PAID_STUDENT))),
                self::VIEW_PM_APPROVED_STUDENT => ucwords(strtolower(str_replace('_', ' ', self::VIEW_PM_APPROVED_STUDENT))),
            ],
            self::MODULE_SUBJECT_EXPERT => [
                self::MODULE_SUBJECT_EXPERT => ucwords(strtolower(str_replace('_', ' ', self::MODULE_SUBJECT_EXPERT))),
                self::VIEW_TMA_LISTING => ucwords(strtolower(str_replace('_', ' ', self::VIEW_TMA_LISTING))),
                self::UN_ALLOCATE_STUDENT_TMA => ucwords(strtolower(str_replace('_', ' ', self::UN_ALLOCATE_STUDENT_TMA))),
            ],
            self::MODULE_PCP => [
                self::MODULE_PCP => ucwords(strtolower(str_replace('_', ' ', self::MODULE_PCP))),
                self::PCP_ALLOCATION_VIEW => ucwords(strtolower(str_replace('_', ' ', self::PCP_ALLOCATION_VIEW))),
                self::PCP_BULK_ASSIGN => ucwords(strtolower(str_replace('_', ' ', self::PCP_BULK_ASSIGN))),
                self::PCP_AUTO_ALLOCATE => ucwords(strtolower(str_replace('_', ' ', self::PCP_AUTO_ALLOCATE))),
                self::PCP_UPDATE_STUDENT => ucwords(strtolower(str_replace('_', ' ', self::PCP_UPDATE_STUDENT))),
                self::PCP_HALL_TICKET => ucwords(strtolower(str_replace('_', ' ', self::PCP_HALL_TICKET))),
            ],
            self::MODULE_ONDEMAND_CHECKER => [
                self::MODULE_ONDEMAND_CHECKER => ucwords(strtolower(str_replace('_', ' ', self::MODULE_ONDEMAND_CHECKER))),
                self::ONDEMAND_CHECKER_APPROVED_STUDENTS => ucwords(strtolower(str_replace('_', ' ', self::ONDEMAND_CHECKER_APPROVED_STUDENTS))),
            ],
            self::MODULE_ONDEMAND_MAKER => [
                self::MODULE_ONDEMAND_MAKER => ucwords(strtolower(str_replace('_', ' ', self::MODULE_ONDEMAND_MAKER))),
                self::ONDEMAND_MAKER_APPROVED_STUDENTS => ucwords(strtolower(str_replace('_', ' ', self::ONDEMAND_MAKER_APPROVED_STUDENTS))),
            ],
            self::MODULE_NEPIA_CHECKER => [
                self::MODULE_NEPIA_CHECKER => ucwords(strtolower(str_replace('_', ' ', self::MODULE_NEPIA_CHECKER))),
                self::NEPIA_CHECKER_APPROVED_STUDENTS => ucwords(strtolower(str_replace('_', ' ', self::NEPIA_CHECKER_APPROVED_STUDENTS))),
            ],
            self::MODULE_NEPIA_MAKER => [
                self::MODULE_NEPIA_MAKER => ucwords(strtolower(str_replace('_', ' ', self::MODULE_NEPIA_MAKER))),
                self::NEPIA_MAKER_APPROVED_STUDENTS => ucwords(strtolower(str_replace('_', ' ', self::NEPIA_MAKER_APPROVED_STUDENTS))),
            ],
            self::MODULE_TOC_MANAGER => [
                self::MODULE_TOC_MANAGER => ucwords(strtolower(str_replace('_', ' ', self::MODULE_TOC_MANAGER))),
                self::TOC_MANAGER_APPROVED_STUDENTS => ucwords(strtolower(str_replace('_', ' ', self::TOC_MANAGER_APPROVED_STUDENTS))),
            ],
            self::MODULE_VERIFIER => [
                self::MODULE_VERIFIER => ucwords(strtolower(str_replace('_', ' ', self::MODULE_VERIFIER))),
                self::VERIFIER_APPROVED_STUDENTS => ucwords(strtolower(str_replace('_', ' ', self::VERIFIER_APPROVED_STUDENTS))),
                self::VERIFIER_UNPAID_STUDENTS => ucwords(strtolower(str_replace('_', ' ', self::VERIFIER_UNPAID_STUDENTS))),
            ],
            self::ACCOUNT_REPORT => [
                self::ACCOUNT_VIEW => ucwords(strtolower(str_replace('_', ' ', self::ACCOUNT_VIEW))),
                self::ACCOUNT_REGISTRATION => ucwords(strtolower(str_replace('_', ' ', self::ACCOUNT_REGISTRATION))),
                self::ACCOUNT_EXAM_FEE => ucwords(strtolower(str_replace('_', ' ', self::ACCOUNT_EXAM_FEE))),
                self::ACCOUNT_ESERVICE => ucwords(strtolower(str_replace('_', ' ', self::ACCOUNT_ESERVICE))),
                self::ACCOUNT_RECHECK => ucwords(strtolower(str_replace('_', ' ', self::ACCOUNT_RECHECK))),
                self::ACCOUNT_TMA_FEE => ucwords(strtolower(str_replace('_', ' ', self::ACCOUNT_TMA_FEE))),
            ],
            self::NOTIFACTION_REPORT => [
                self::NOTIFICATION_PCP_CENTRE => ucwords(strtolower(str_replace('_', ' ', self::NOTIFICATION_PCP_CENTRE))),
                self::NOTIFICATION_PCP_CENTRE_PRINT => ucwords(strtolower(str_replace('_', ' ', self::NOTIFICATION_PCP_CENTRE_PRINT))),
            ],
            self::PUBLIC_EXAM_REPORT => [
                self::PUBLIC_EXAM_EXAM_FEE_REPORT => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_EXAM_FEE_REPORT))),
                self::PUBLIC_EXAM_EXAM_FEE_EXPORT_REPORT => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_EXAM_FEE_EXPORT_REPORT))),
                self::PUBLIC_EXAM_EXAM_FEE_SUBJECT_WISE_REPORT => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_EXAM_FEE_SUBJECT_WISE_REPORT))),
                self::PUBLIC_EXAM_EXAM_FEE_SUBJECT_WISE_EXPORT_REPORT => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_EXAM_FEE_SUBJECT_WISE_EXPORT_REPORT))),
                self::PUBLIC_EXAM_RECHECK_REPORT => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_RECHECK_REPORT))),
                self::PUBLIC_EXAM_RE_EVAL_REPORT => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_RE_EVAL_REPORT))),
                self::PUBLIC_EXAM_RECHECK_REPORT_ON_DEMAND => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_RECHECK_REPORT_ON_DEMAND))),
                self::PUBLIC_EXAM_RE_EVAL_REPORT_ON_DEMAND => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_RE_EVAL_REPORT_ON_DEMAND))),
                self::PUBLIC_EXAM_RECHECK_FEE_EXPORT => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_RECHECK_FEE_EXPORT))),
                self::PUBLIC_EXAM_RE_EVAL_FEE_EXPORT => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_RE_EVAL_FEE_EXPORT))),
                self::PUBLIC_EXAM_RECHECK_FEE_EXPORT_ON_DEMOND_REPORT => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_RECHECK_FEE_EXPORT_ON_DEMOND_REPORT))),
                self::PUBLIC_EXAM_RE_EVAL_FEE_EXPORT_ON_DEMOND_REPORT => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_RE_EVAL_FEE_EXPORT_ON_DEMOND_REPORT))),
                self::PUBLIC_EXAM_TMA => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_TMA))),
                self::PUBLIC_EXAM_TMA_EXPORT => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_TMA_EXPORT))),
                self::PUBLIC_EXAM_TMA_FEE_RECEIPT => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_TMA_FEE_RECEIPT))),
                self::PUBLIC_EXAM_ADMISSION_COURSE_WISE => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_ADMISSION_COURSE_WISE))),
                self::PUBLIC_EXAM_ADMISSION_SUBJECT_WISE => ucwords(strtolower(str_replace('_', ' ', self::PUBLIC_EXAM_ADMISSION_SUBJECT_WISE))),
            ],
            self::RECHECK_REVAL_REPORT => [
                self::RECHECK_REPORT_PUBLIC_EXAM => ucwords(strtolower(str_replace('_', ' ', self::RECHECK_REPORT_PUBLIC_EXAM))),
                self::REEVAL_REPORT_PUBLIC_EXAM => ucwords(strtolower(str_replace('_', ' ', self::REEVAL_REPORT_PUBLIC_EXAM))),
                self::RECHECK_REPORT_ONDEMAND => ucwords(strtolower(str_replace('_', ' ', self::RECHECK_REPORT_ONDEMAND))),
                self::REEVAL_REPORT_ONDEMAND => ucwords(strtolower(str_replace('_', ' ', self::REEVAL_REPORT_ONDEMAND))),
                self::RECHECK_FEE_EXPORT => ucwords(strtolower(str_replace('_', ' ', self::RECHECK_FEE_EXPORT))),
                self::RECHECK_FEE_EXPORT_ONDEMAND => ucwords(strtolower(str_replace('_', ' ', self::RECHECK_FEE_EXPORT_ONDEMAND))),
                self::REEVAL_FEE_EXPORT_ONDEMAND => ucwords(strtolower(str_replace('_', ' ', self::REEVAL_FEE_EXPORT_ONDEMAND))),
            ],
            self::STUDENT_REPORT => [
                self::REGIONAL_CENTER_WISE => ucwords(strtolower(str_replace('_', ' ', self::REGIONAL_CENTER_WISE))),
                self::REGIONAL_CENTER_WISE => ucwords(strtolower(str_replace('_', ' ', self::REGIONAL_CENTER_WISE))),
                self::REGIONAL_CENTER_WISE_EXPORT => ucwords(strtolower(str_replace('_', ' ', self::REGIONAL_CENTER_WISE_EXPORT))),
                self::RC_WISE_STUDENTS => ucwords(strtolower(str_replace('_', ' ', self::RC_WISE_STUDENTS))),
                self::RC_WISE_STUDENTS_EXPORT => ucwords(strtolower(str_replace('_', ' ', self::RC_WISE_STUDENTS_EXPORT))),
                self::SUBJECT_WISE_EXAM_FEE => ucwords(strtolower(str_replace('_', ' ', self::SUBJECT_WISE_EXAM_FEE))),
                self::SUBJECT_WISE_EXAM_FEE_EXPORT => ucwords(strtolower(str_replace('_', ' ', self::SUBJECT_WISE_EXAM_FEE_EXPORT))),
                self::ADMISSION => ucwords(strtolower(str_replace('_', ' ', self::ADMISSION))),
                self::EXPORT_ADMISSION => ucwords(strtolower(str_replace('_', ' ', self::EXPORT_ADMISSION))),
                self::PRINT_ADMISSION => ucwords(strtolower(str_replace('_', ' ', self::PRINT_ADMISSION))),
            ],
            self::TMA_REPORT => [
                self::TMA_RECIEVED_RC_AI => ucwords(strtolower(str_replace('_', ' ', self::TMA_RECIEVED_RC_AI))),
                self::REGION_WISE_TMA_REPORT => ucwords(strtolower(str_replace('_', ' ', self::REGION_WISE_TMA_REPORT))),
            ]                
        ];

        return !empty($key) ? $permission[$key] : $permission;
    }

    public static function getAuthItemRoleMapping($roleId = null)
    {
        $roleAuthMapping = [
            Role::ROLE_SUPERADMIN => AuthItem::ROLE_SUPERADMIN, 
            Role::ROLE_ADMIN => AuthItem::ROLE_ADMIN, 
            Role::ROLE_EXAMCENTER => AuthItem::ROLE_EXAMCENTER, 
            Role::ROLE_REGIONALCENTER => AuthItem::ROLE_REGIONALCENTER, 
            Role::ROLE_SUBADMIN => AuthItem::ROLE_SUBADMIN, 
            Role::ROLE_EXAMINER => AuthItem::ROLE_EXAMINER, 
            Role::ROLE_ACCOUNTANT => AuthItem::ROLE_ACCOUNTANT, 
            Role::ROLE_MPDD => AuthItem::ROLE_MPDD, 
            Role::ROLE_VERIFIER => AuthItem::ROLE_VERIFIER, 
            Role::ROLE_MAKER => AuthItem::ROLE_MAKER, 
            Role::ROLE_CSCWALLETMIS => AuthItem::ROLE_CSCWALLETMIS, 
            Role::ROLE_STUDYCENTER => AuthItem::ROLE_STUDYCENTER, 
            Role::ROLE_ONDEMAND_MAKER => AuthItem::ROLE_ONDEMAND_MAKER, 
            Role::ROLE_ONDEMAND_CHECKER => AuthItem::ROLE_ONDEMAND_CHECKER, 
            Role::ROLE_NEPIA_MAKER => AuthItem::ROLE_NEPIA_MAKER, 
            Role::ROLE_NEPIA_CHECKER => AuthItem::ROLE_NEPIA_CHECKER, 
            Role::ROLE_PUBLIC_EXAM_CENTER => AuthItem::ROLE_PUBLIC_EXAM_CENTER, 
            Role::ROLE_STUDY_CENTER_ACCREDIATION => AuthItem::ROLE_STUDY_CENTER_ACCREDIATION, 
            Role::ROLE_RC_EXAM_CENTER => AuthItem::ROLE_RC_EXAM_CENTER, 
            Role::ROLE_EDP_VIEW => AuthItem::ROLE_EDP_VIEW, 
            Role::ROLE_STUDENT_ESERVICE_MAKER => AuthItem::ROLE_STUDENT_ESERVICE_MAKER, 
            Role::ROLE_STUDENT_ESERVICE_VERIFIER => AuthItem::ROLE_STUDENT_ESERVICE_VERIFIER, 
            Role::ROLE_RC_EXAMINATION => AuthItem::ROLE_RC_EXAMINATION, 
            Role::ROLE_NODAL_CENTER => AuthItem::ROLE_NODAL_CENTER, 
            Role::ROLE_TOC_MANAGER => AuthItem::ROLE_TOC_MANAGER, 
            Role::ROLE_STUDENT_ESERVICE_VIEWER => AuthItem::ROLE_STUDENT_ESERVICE_VIEWER, 
            Role::ROLE_STUDENT_ESERVICE_APPROVER => AuthItem::ROLE_STUDENT_ESERVICE_APPROVER, 
            Role::ROLE_ALL_RC_EXAMINATION => AuthItem::ROLE_ALL_RC_EXAMINATION, 
            Role::ROLE_ASST_SSS => AuthItem::ROLE_ASST_SSS, 
            Role::ROLE_SO_SSS => AuthItem::ROLE_SO_SSS, 
            Role::ROLE_JD_SSS => AuthItem::ROLE_JD_SSS, 
            Role::ROLE_ESVerifier_Eval => AuthItem::ROLE_ESVerifier_Eval, 
            Role::ROLE_ESApprover_Eval => AuthItem::ROLE_ESApprover_Eval, 
            Role::ROLE_ADMISSION_VERIFIER => AuthItem::ROLE_ADMISSION_VERIFIER, 
            Role::ROLE_ADMISSION_APPROVER => AuthItem::ROLE_ADMISSION_APPROVER, 
            Role::ROLE_COORDINATOR => AuthItem::ROLE_COORDINATOR, 
            Role::ROLE_ACCOUNTS_MAKER => AuthItem::ROLE_ACCOUNTS_MAKER, 
            Role::ROLE_PROJECT_MANAGER => AuthItem::ROLE_PROJECT_MANAGER,
            Role::ROLE_SUBJECT_EXPERT => AuthItem::ROLE_SUBJECT_EXPERT, 
            Role::ROLE_MEDIA_USER => AuthItem::ROLE_MEDIA_USER , 
            Role::ROLE_OOSC_PROJECT_MANAGER => AuthItem::ROLE_OOSC_PROJECT_MANAGER, 
            Role::ROLE_PROJECT_MANAGER_JEU => AuthItem::ROLE_PROJECT_MANAGER_JEU, 
            Role::ROLE_RESULT_CORRECTION_VE => AuthItem::ROLE_RESULT_CORRECTION_VE, 
            Role::ROLE_DD_EVALUATION => AuthItem::ROLE_DD_EVALUATION, 
            Role::ROLE_RCELL_STAFF => AuthItem::ROLE_RCELL_STAFF, 
            Role::ROLE_SPOT_EVALUATION_CENTRE => AuthItem::ROLE_SPOT_EVALUATION_CENTRE, 
            Role::ROLE_DEV => AuthItem::ROLE_DEV
        ];

        if (!empty($roleId)) {
            if (isset($roleAuthMapping[$roleId])) {
                return $roleAuthMapping[$roleId];
            } else {
                return '';
            }
        }

        return $roleAuthMapping;
    }
   
}
