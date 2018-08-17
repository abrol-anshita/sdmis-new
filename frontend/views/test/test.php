<?php

 $testJS = <<<JS
$(document).ready(function(){
    setTimeout(function(){ 
       callAjax();
    }, 1000);
         
    function callAjax() {
       $.ajax({
            url: baseHttpPath + '/test/connection',
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                if (data.success == '1') {
                    $('.connected').append('<br/>'+data.name);
                }
            setTimeout(function(){ 
                callAjax();
             }, 60000);
            }
        });
    }
    });
JS;

$this->registerJs($testJS, $this::POS_END);
?>

<h3 class="connected"></h3>