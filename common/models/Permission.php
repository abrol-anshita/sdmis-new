<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\models;

use Yii;

/**
 * Description of Permission
 *
 * @author Pawan Kumar
 */
class Permission extends \yii\base\Model
{
    const ACADEMIC_YEAR = 'ACADEMIC_YEAR';
    const BOARD = 'BOARD';
    const COURSE = 'COURSE';
    const COURSE_GROUP = 'COURSE_GROUP';
    const COURSE_GROUP_SUBJECT = 'COURSE_GROUP_SUBJECT';
    const LOCATION = 'LOCATION';
    const ROLE = 'ROLE';
    const STREAM = 'STREAM';
    const STUDY_CENTER = 'STUDY_CENTER';
    const STUDY_MEDIUM = 'STUDY_MEDIUM';
    const SUBJECT = 'SUBJECT';
    const USER = 'USER';
    const PERMISSION = 'PERMISSION';
    const LISTTYPE = 'LISTTYPE';

   
    const ADD_BOARD = 'ADD_BOARD';
    const EDIT_BOARD = 'EDIT_BOARD';
    const DELETE_BOARD = 'DELETE_BOARD';
    
    const ADD_COURSE = 'ADD_COURSE';
    const EDIT_COURSE = 'EDIT_COURSE';
    const DELETE_COURSE = 'DELETE_COURSE';
    
    const ADD_COURSE_GROUP = 'ADD_COURSE_GROUP';
    const EDIT_COURSE_GROUP = 'EDIT_COURSE_GROUP';
    const DELETE_COURSE_GROUP = 'DELETE_COURSE_GROUP';

    const ADD_COURSE_SUBJECT = 'ADD_COURSE_SUBJECT';
    const EDIT_COURSE_SUBJECT = 'EDIT_COURSE_SUBJECT';
    const DELETE_COURSE_SUBJECT = 'DELETE_COURSE_SUBJECT';

    const ADD_STREAM = 'ADD_STREAM';
    const EDIT_STREAM = 'EDIT_STREAM';
    const DELETE_STREAM = 'DELETE_STREAM';

    const ADD_MEDIUM = 'ADD_MEDIUM';
    const EDIT_MEDIUM = 'EDIT_MEDIUM';
    const DELETE_MEDIUM = 'DELETE_MEDIUM';

    const ADD_SUBJECT = 'ADD_SUBJECT';
    const EDIT_SUBJECT = 'EDIT_SUBJECT';
    const DELETE_SUBJECT = 'DELETE_SUBJECT';

    const ADD_PERMISSION = 'ADD_PERMISSION';
    const EDIT_PERMISSION = 'EDIT_PERMISSION';
    const DELETE_PERMISSION = 'DELETE_PERMISSION';

    const ADD_BLOCK = 'ADD_BLOCK';
    const EDIT_BLOCK = 'EDIT_BLOCK';
    const DELETE_BLOCK = 'DELETE_BLOCK';

    const ADD_USER = 'ADD_USER';
    const EDIT_USER = 'EDIT_USER';
    const DELETE_USER = 'DELETE_USER';
}
