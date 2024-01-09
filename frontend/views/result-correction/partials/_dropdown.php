<?php 
//print_r($status);exit;
if (isset($prompt)): ?>
    <option value=''><?= $prompt ?></option>
<?php endif; ?>
<?php if($status == 1): ?>
        <option value='1' >Practical marks not included in result</option>
        <option value='2'>TMA/Internal marks not included in the result</option>
        <option value='3'>TOC subjects not included in result</option>
       <option value='4'>I am marked absent in theory</option>
<?php else: ?>
       <option value='2'>TMA/Internal marks not included in the result</option>
       <option value='3'>TOC subjects not included in result</option>
       <option value='4'>I am marked absent in theory</option>
<?php endif; ?>
