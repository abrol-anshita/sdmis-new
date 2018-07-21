<?php

use yii\helpers\Html;
use yii\helpers\Url;

?>

<?php foreach($studyCenterData as $value): ?>
    AI Code: <?= $value['code']?>                       
    Name: <?= $value['name']?>                       
    Address: <?= $value['address1']?>, <?= $value['address2']?>,  <?= $value['address3']?>                      
    Pincode: <?= $value['pincode']?>                   
    Total Seats: <?= $value['seat']['total']?>                   
    Balance Seats: <?= $value['seat']['consumed']?>                   
    Course: <?= $value['course'] ?>                   
    Study Medium: <?= $value['medium'] ?>                   
    Gender: <?= $value['gender_for'] ?>                   
    Science Only: <?= $value['is_science'] == 'N' ? 'No' : 'Yes' ?>                   
<?php endforeach;?>