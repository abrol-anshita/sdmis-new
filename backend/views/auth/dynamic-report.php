<?php

?>

<!doctype html>
<html lang="<?= Yii::$app->language ?>">
    
    <div class="adm-c-mainContainer">
        <div class="row">
            <div class="col-12">
                <div class="body-content__wrapper">
                    <h1 class="main-title">Report (<?= date('d-M-Y H:i:s') ?>)</h1>
                    <div class="filters-wrapper  adm-u-pad7_10"></div>
                    <div class="table-responsive">
                        <table class="table-customized table-bordered table table-striped">
                        <?php 
                            if(!empty($records)): 
                        ?>
                            <thead>
                                <tr>
                                    <th>SR NO.</th>
                                    <?php 
                                        $totalCol = array_keys($records[0]);
                                        foreach ($totalCol as $nkey => $newRecord):
                                    ?>
                                    <th><?= $newRecord; ?></th>
                                    <?php 
                                        endforeach;
                                         
                                    ?>
                                </tr>
                            </thead>
                            
                            <?php 
                                $count = 1;
                                foreach ($records as $record): 
                            ?>
                            <tbody>
                                
                                <tr>
                                    <td><?= $count++; ?></td>
                                    <?php 
                                        $totalRows = array_values($record);
                                        foreach ($totalRows as $rkey => $rowData): 
                                    ?>
                                    
                                    <td><?= $rowData; ?></td>
                                    <?php 
                                        endforeach; 
                                    ?>
                                </tr>
                                
                            </tbody>
                        <?php 
                            endforeach; 
                            endif;
                        ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script type="text/javascript">
        var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
        var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
    </script>
    
    <script>
        $(document).ready(function(){
            $('select').on('change', '', function(e){
                $('#study-center-wise-report').submit();
            });
        })
    </script>
        
</html>
