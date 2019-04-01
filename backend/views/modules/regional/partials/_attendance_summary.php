<?php 
$i = 0;
foreach ($attendanceData as $key => $record): ?>
    <?php if ($i % 2 == 0): ?>
        <tr>
            <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                    <tr>
                        <td valign="top" style="width: 20%;" class="user--photo">
                            <span><?= ( ++$i) ?></span>
                            <img src="<?= $record['photo']?>" class="photograph">  
                        </td>
                        <td valign="top" style="width: 80%;" class="user--data">
                            <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                <tr>
                                    <td width="65" valign="top">Name : </td>
                                    <td class="student--data" valign="top" style="margin-bottom:3mm;"><span><?= $record['name']?></span></td> 
                                </tr>
                                <tr>
                                    <td height="5"><!-- blank--></td>
                                </tr>
                                <tr>
                                    <td width="65" valign="top">Enroll : </td>
                                    <td class="student--data" valign="top" style="margin-bottom:3mm;"><span><?= $key ?></span></td> 
                                </tr> 
                                <tr>
                                    <td height="10"><!-- blank--></td>
                                </tr>
                                <tr>
                                    <td colspan="2"> 
                                        
                                        <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                            <tr>
                                                <td><strong>Sub</strong></td>
                                                <td><strong>Ex. Date</strong></td>
                                                <td><!-- blank --></td>
                                                <td><strong>ScriptNo.</strong></td>
                                                <td><!-- blank --></td>
                                                <td><strong>Signature</strong></td>
                                            </tr>
                                            <tr>
                                                <td height="5" colspan="6"><!-- blank--></td>
                                            </tr>
                                            <?php if(isset($record['subject']) && !empty($record['subject'])): ?>
                                            <?php foreach ($record['subject'] as $subject):?>
                                            <tr>
                                                <td><?= $subject; ?></td>
                                                <td style="border-bottom: 1px solid #000000; margin-right: 5px;"><!-- value here --></td>
                                                <td width="10"><!-- blank --></td>
                                                <td style="border-bottom: 1px solid #000000; margin-right: 5px;"><!-- value here --></td>
                                                <td width="10"><!-- blank --></td>
                                                <td style="border-bottom: 1px solid #000000; margin-right: 5px;"><!-- value here --></td>
                                            </tr>
                                            <tr>
                                                <td height="5" colspan="6"><!-- blank--></td>
                                            </tr>
                                            <?php endforeach; ?>
                                            <?php endif; ?>
                                        </table>
                                        
                                    </td>
                                </tr>  
                            </table> 
                        </td>  
                    </tr>
                </table>
            </td>
        <?php else: ?>
            <td width=2%" style=""><!-- Blank --></td>
            <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                    <tr>
                        <td valign="top" style="width: 20%;" class="user--photo">
                            <span><?= ( ++$i) ?></span>
                            <img src="<?= $record['photo']?>" class="photograph">  
                        </td>
                        <td valign="top" style="width: 80%;" class="user--data">
                            <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                <tr>
                                    <td width="65" valign="top">Name : </td>
                                    <td class="student--data" valign="top" style="margin-bottom:3mm;"><span><?= $record['name']?></span></td> 
                                </tr>
                                <tr>
                                    <td height="5"><!-- blank--></td>
                                </tr>
                                <tr>
                                    <td width="65" valign="top">Enroll : </td>
                                    <td class="student--data" valign="top" style="margin-bottom:3mm;"><span><?= $key ?></span></td> 
                                </tr> 
                                <tr>
                                    <td height="10"><!-- blank--></td>
                                </tr>
                                <tr>
                                    <td colspan="2"> 
                                        <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                            <tr>
                                                <td><strong>Sub</strong></td>
                                                <td><strong>Ex. Date</strong></td>
                                                <td><!-- blank --></td>
                                                <td><strong>ScriptNo.</strong></td>
                                                <td><!-- blank --></td>
                                                <td><strong>Signature</strong></td>
                                            </tr>
                                            <tr>
                                                <td height="5" colspan="6"><!-- blank--></td>
                                            </tr>
                                            <?php if(isset($record['subject']) && !empty($record['subject'])): ?>
                                            <?php foreach ($record['subject'] as $subject):?>
                                            <tr>
                                                <td><?= $subject; ?></td>
                                                <td style="border-bottom: 1px solid #000000; margin-right: 5px;"><!-- value here --></td>
                                                <td width="10"><!-- blank --></td>
                                                <td style="border-bottom: 1px solid #000000; margin-right: 5px;"><!-- value here --></td>
                                                <td width="10"><!-- blank --></td>
                                                <td style="border-bottom: 1px solid #000000; margin-right: 5px;"><!-- value here --></td>
                                            </tr>
                                            <tr>
                                                <td height="5" colspan="6"><!-- blank--></td>
                                            </tr>
                                            <?php endforeach; ?>
                                            <?php endif; ?>
                                        </table>
                                    </td>
                                </tr>  
                            </table> 
                        </td>  
                    </tr>
                </table>
            </td>
        </tr>
        <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
    <?php endif; ?>
<?php endforeach; ?>