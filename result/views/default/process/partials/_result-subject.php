<div class="is__review-section--title"><span class="text">Subject(s)</span></div> 
<div class="table__structure">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <!-- <tr>
                    <th>#</th>
                    <th>OLSUB(Suject Code)</th>
                    <th>OLMR1(Theory)</th>
                    <th>OLMR2(Practical)</th>
                    <th>OLMR3(Tma)</th>
                    <th>OLTOT(Total)</th>
                    <th>OLRES(Total Result)</th>
                    <th>OLACH(Exam Attempt)</th>
                </tr> -->
                <tr>
                    <th>#</th>
                    <th>OLSUB(Suject Code)</th>
                    <th>SUBNAME(Suject Name)</th>
                    <th>OLMR1(Theory)</th>
                    <th>OLMR2(Practical)</th>
                    <th>OLMR3(Tma)</th>
                    <th>OLTOT(Total)</th>
                    <th>OLRES(Total Result)</th>
                    <!-- <th>OLACH(Exam Attempt)</th> -->
                </tr>
            </thead>
            <tbody>
                <?php
                for ($i = 1; $i <= 7; $i++):
                    ?> 
                    <tr>
                        <td><?= $i ?></td>
                        <td><?= $result["OLSUB$i"] ?></td>
                        <td><?= $result["SUBNAME$i"] ?></td>
                        <td><?= $result["TH$i"] ?></td>
                        <td><?= $result["PR$i"] ?></td>
                        <td><?= $result["TMA$i"] ?></td>
                        <td><?= $result["OLTOT$i"] ?></td>
                        <td><?= $result["OLRES$i"] ?></td>
                        <!-- <td><?php // $result["olach$i"] ?></td> -->
                    </tr>
                    <?php
                endfor;
                ?>
            </tbody>
        </table>
    </div>
</div>