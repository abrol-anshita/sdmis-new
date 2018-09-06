<?php

namespace components;

use yii\helpers\ArrayHelper;
/**
 * Description of Calendar
 *
 * @author Pawan Kumar
 */
class Calendar
{
    public $startMonth;
    public $startYear;

    public function build($month, $year, $params =[])
    {
        $calendar = '<div class="is__calendar-view">';
        $calendar .='<div class="is__calendar-view__header">'.
            '<div class="is__calendar-view__header--ls">'.date('F', mktime(0,0,0,$month, 1, $year)).', '.$year.'</div>';
        
        //print_r($params['dateArr']);die;
        if (isset($params['pagination']) && $params['pagination']) {
            $calendar .= ' <div class="is__calendar-view__header--rs">' .
                '<div class="is__calendar-view__header--rs--arrows">' .
                    '<span class="arrow-prev" data-date="'.date('d-M-Y', strtotime('01-'.$params['dateArr'][0])).'"><i class="fa fa-angle-left"></i></span>' .
                    '<span class="arrow-next" data-date="'.date('d-M-Y', strtotime('01-'.$params['dateArr'][1])).'"><i class="fa fa-angle-right"></i></span>' .
                '</div>' .
            '</div>';
        }
        $calendar .= '</div>';
        //$calendar .= '<div class="is__calendar-view--head">'.date('F', mktime(0,0,0,$month, 1, $year)).', '.$year.'</div>';
        $calendar .= '<div class="is__calendar-view__scrollable">';
        $calendar .= '<div class="is__calendar-view__list">';
        $calendar .= '<div class="is__calendar-view__list--days">';

        $headings = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $calendar .= '<ul>';
        foreach ($headings as $heading) {
            $calendar .= "<li>" . $heading . "</li>";
        }
        $calendar .= "</ul></div>";

        $running_day = date('w', mktime(0, 0, 0, $month, 1, $year));
        $days_in_month = date('t', mktime(0, 0, 0, $month, 1, $year));
        $days_in_this_week = 1;

        $calendar .= '<div class="is__calendar-view__list--days-count"><ul>';

        /* print "blank" days until the first of the current week */
        for ($x = 0; $x < $running_day; $x++):
            $calendar .= '<li class="disabled"><a href="javascript:;"></a></li>';
            $days_in_this_week++;
        endfor;

        $day_counter = 0;
        for ($list_day = 1; $list_day <= $days_in_month; $list_day++) {
            
            $date = date('Y-m-d', mktime(0, 0, 0, $month, $list_day, $year));
            $weekday = date('l', strtotime($date));
            
            
            $cls = (!empty($days) && ArrayHelper::isIn(strtolower($weekday), $days)) ? "active" : "";
            $span = '';
            if(isset($params['type']) && $params['type'] == 'examinerDashboard' && ArrayHelper::isIn($date, $params['calendarDates'])) { 
                $cls .= ' active';
            }
            
            $seletedClass = $examCenterCode = '';
            if(isset($params['type']) && $params['type'] == 'examCenterDashboard' && ArrayHelper::isIn($date, $params['calendarDates'])) { 
              $cls .= ' active';
              $examCenterCode = 'data-code="'.$params['code'].'"';
            }
            $seletedClass = (date('d-m-Y', mktime(0, 0, 0, $month, $list_day, $year)) == date('d-m-Y')) ? ' date--selected' : '';
            $calendar .= '<li  class="allocation '.$cls.$seletedClass.'" data-date="' . date('d-m-Y', mktime(0, 0, 0, $month, $list_day, $year)) . '" '.$examCenterCode.'>'
                    . '<a href="javascript:;">' . $list_day . $span.'</a></li>';
            
            
            if ($running_day == 6) {
                $running_day = -1;
                $days_in_this_week = 0;
            }
            $days_in_this_week++;
            $running_day++;
            $day_counter++;
        }

        /* finish the rest of the days in the week */
        if ($days_in_this_week > 1 && $days_in_this_week < 8):
            for ($x = 1; $x <= (8 - $days_in_this_week); $x++):
                $calendar .= '<li class="disabled"><a style="height:70px;" href="javascript:;"></a></li>';
            endfor;
        endif;

        $calendar .= '</ul></div>';
        $calendar .= '</div>';
        $calendar .= '</div>';
        $calendar .= '</div>';
        return $calendar;
    }

}
