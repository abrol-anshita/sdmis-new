<div class="is__calendar">
    <div class="row">
        <?php
        $i = 0;
        foreach ($dates as $date) {
            $list = explode('-', $date);
            $params = [
                'code' => $code,
                'dateArr' => $dates,
                'type' => 'examCenterDashboard',
                'calendarDates' => yii\helpers\ArrayHelper::getColumn($calendarDates, 'date'),
                'pagination' => ($i == 0 ? FALSE : TRUE)
            ];

            echo '<div class="col-xs-12 col-md-12 col-lg-6">';
            echo (new \components\Calendar)->build($list[0], $list[1], $params);
            echo '</div>';
            $i++;
        }
        ?>
    </div>
</div>