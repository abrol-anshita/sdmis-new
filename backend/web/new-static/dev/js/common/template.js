/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

var userRegionalCentrerTemplate =
        '<span class="badge theme-badge badge-secondary" id="regionalCenter{{code}}">'+
            '{{code}}-{{name}}'+
            '<input type="hidden" name="UserForm[regionalCenter][]" value="{{code}}"/>'+
            '<button type="button" class="close deleteUserRegionalCenter" data-code="{{code}}" data-new="1">'+
                '<span aria-hidden="true">×</span>'+
            '</button>'+
        '</span>';

var userStudyCentrerTemplate =
        '<span class="badge theme-badge badge-secondary" id="studyCenter{{id}}">'+
            '{{name}}'+
            '<input type="hidden" name="UserForm[studyCenter][]" value="{{id}}"/>'+
            '<button type="button" class="close deleteUserStudyCenter" data-id="{{id}}" data-new="1">'+
                '<span aria-hidden="true">×</span>'+
            '</button>'+
        '</span>';

var groupUserTemplate =
         '<span class="badge theme-badge badge-secondary" id="user{{userId}}">'+
            '{{name}}'+
            '<button type="button" class="close deleteUserGroup" data-id="{{userId}}">'+
                '<span aria-hidden="true">×</span>'+
            '</button>'+
        '</span>';
