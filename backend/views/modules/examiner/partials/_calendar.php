<div class="is__calendar">
    <div class="row">
        <?php
        $i = 0;
        foreach ($dateList as $date) {
            $pagination = $i == 0 ? FALSE : TRUE;
            $list = explode('-', $date);
            echo '<div class="col-xs-12 col-md-12 col-lg-6">';
            echo (new \components\Calendar)->build($list[0], $list[1], [
                'type' => 'examinerDashboard',
                'calendarDates' => $calendarDates,
                'pagination' => $pagination,
                'dateArr' => $dateList
            ]);
            echo '</div>';
            $i++;
        }
        ?>
    </div>
</div>
