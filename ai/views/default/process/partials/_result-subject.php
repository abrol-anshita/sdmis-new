<div class="is__review-section--title"><span class="text">Subject(s)</span></div> 
<div class="table__structure">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>OLSUB(Suject Code)</th>
                    <th>OLMR1(Theory)</th>
                    <th>OLMR2(Practical)</th>
                    <th>OLMR3(Tma)</th>
                    <th>OLTOT(Total)</th>
                    <th>OLRES(Total Result)</th>
                    <th>OLACH(Exam Attempt)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                for ($i = 1; $i <= 7; $i++):
                    ?> 
                    <tr>
                        <td><?= $i ?></td>
                        <td><?= $result["olsub$i"] ?></td>
                        <td><?= $result["olmr1$i"] ?></td>
                        <td><?= $result["olmr2$i"] ?></td>
                        <td><?= $result["olmr3$i"] ?></td>
                        <td><?= $result["oltot$i"] ?></td>
                        <td><?= $result["olres$i"] ?></td>
                        <td><?= $result["olach$i"] ?></td>
                    </tr>
                    <?php
                endfor;
                ?>
            </tbody>
        </table>
    </div>
</div>