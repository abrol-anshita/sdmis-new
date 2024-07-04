<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <title>::Nios::</title>
        <style>
            * {
                margin: 0px;
                padding: 0px;
            }
            @page { margin: 0 }
            body { margin: 0 }
            .sheet {
                margin: 0;
                overflow: hidden;
                position: relative;
                box-sizing: border-box;
                page-break-after: always;
            }
            body.A4               .sheet { width: 210mm; min-height: 296mm }
            .sheet.padding-3mm { padding: 3mm }
            .border-table {
                border: 1px #333 solid;
                width: 100%;
            }
            .border-table td {
                border-left: solid 0.264583333mm #333;
                padding-top: 1.5mm;
                padding-bottom: 1.5mm;
                padding-left: 0.6mm;
                padding-right:0.6mm;
                border-top: 1px #333 solid;
                color:#000;
                font-size: 8pt;
                text-align:left;
                font-family:Arial, Helvetica, sans-serif;
                vertical-align:top;
            }
            .border-table.withoutdotted td {
                border-top:solid 0.264583333mm #333;
            }

            .border-table td.lavel{
                text-align:left;	
            }

            .border-table th {
                font-size: 9pt;
                text-align: center;
                padding: 2pt;
                text-align: center;
                border-left: 1px #333 solid;
                font-family:Arial, Helvetica, sans-serif;
            }
            .border-table tr.tableheader td {
                font-weight:bold;
                vertical-align:middle;
                font-size:9pt;
                border-bottom:1px #333 solid; 
            }

            .border-table tr.headersection td {
                border-top:none;

            }
            .border-table tr.border-none td {
                border:none;
            }

            .border-table tr.bordertopnone td {
                border-top:none;	
            }

            .text-c {
                text-align: center;
            }
            .text-l {
                text-align: left;
            }
            .text-r {
                text-align: right;
            }
            .font-6 {
                font-size: 5pt;
            }
            .font-7 {
                font-size: 5pt;
            }
            .font-8 {
                font-size: 6pt;
            }
            .font-9 {
                font-size: 7pt;
            }
            .font-10 {
                font-size: 8pt;
            }

            .border-table td:first-child {
                border-left: none;
            }

            .box { width:14px; height:16px; text-align:center; border:1px #000  solid; display:inline-block;}
            .page-break {  padding-top:30px; }
            @media screen {
                body { background: #e0e0e0 }
                .sheet {
                    background: white;
                    box-shadow: 0 .5mm 2mm rgba(0,0,0,.3);
                    margin: 5mm auto;
                }
            }
            @media print {

                @page {
                    margin:0;
                    background:#fff;
                    size: A4;
                }
                .page-break { display: block; page-break-before: always; }
                table {
                    page-break-after: auto
                }
                td { 
                    -webkit-print-color-adjust: exact;
                }

                div {
                    page-break-inside: avoid;
                    page-break-after: auto
                }

                thead { display: table-header-group; }
                tfoot { display: table-footer-group; }

                /* Inhaltsbreite setzen, Floats und Margins aufheben */
                /* Achtung: Die Klassen und IDs variieren von Theme zu Theme. Hier also eigene Klassen setzen */
                #content, #page {
                    width: 100%;
                    margin: 0;
                    float: none;
                }

                /** SeitenrÃ¤nder einstellen */       
                @page {
                    margin:0;
                }
                /* Font auf 16px/13pt setzen, Background auf WeiÃŸ und Schrift auf Schwarz setzen.*/
                /* Das spart Tinte */
                body {
                    font: 10pt Arial, Helvetica, sans-serif;
                    background: #fff !important;
                    color: #333;
                    -webkit-print-color-adjust: exact;
                }


                body.A3.landscape { width: 420mm }
                body.A3, body.A4.landscape { width: 297mm }
                body.A4, body.A5.landscape { width: 210mm }
                body.A5                    { width: 148mm }
                body.letter, body.legal    { width: 216mm }
                body.letter.landscape      { width: 280mm }
                body.legal.landscape       { width: 357mm }


                a {
                    page-break-inside: avoid
                }
                blockquote {
                    page-break-inside: avoid;
                }
                h1, h2, h3, h4, h5, h6 {
                    page-break-after: avoid;
                    page-break-inside: avoid
                }
                img {
                    page-break-inside: avoid;
                    page-break-after: avoid;
                    border:0;
                }
                table, pre {
                    page-break-inside: avoid
                }
                ul, ol, dl {
                    page-break-before: avoid
                }
                /* Linkfarbe und Linkverhalten darstellen */
                a:link, a:visited, a {
                    background: transparent;
                    color: #520;
                    font-weight: bold;
                    text-decoration: underline;
                    text-align: left;
                }
                a {
                    page-break-inside: avoid
                }
                a[href^=http]:after {
                    content: " <" attr(href) "> ";
                }
                a:after > img {
                    content: "";
                }
                article a[href^="#"]:after {
                    content: "";
                }
                a:not(:local-link):after {
                    content: " <" attr(href) "> ";
                }
                /**
                 * Eingebundene Videos verschwinden lassen und den Whitespace der iframes auf null reduzieren.
                 */
                .entry iframe, ins {
                    display: none;
                    width: 0 !important;
                    height: 0 !important;
                    overflow: hidden !important;
                    line-height: 0pt !important;
                    white-space: nowrap;
                }
                .embed-youtube, .embed-responsive {
                    position: absolute;
                    height: 0;
                    overflow: hidden;
                }
                /* UnnÃ¶tige Elemente ausblenden fÃ¼r den Druck */

                #header-widgets, nav, aside.mashsb-container, .sidebar, .mashshare-top, .mashshare-bottom, .content-ads, .make-comment, .author-bio, .heading, .related-posts, #decomments-form-add-comment, #breadcrumbs, #footer, .post-byline, .meta-single, .site-title img, .post-tags, .readability {
                    display: none;
                }
                /* Wichtige Elemente definieren */    
                p, address, li, dt, dd, blockquote {
                    font-size: 100%
                }
                /* Zeichensatz fuer Code Beispiele */
                code, pre {
                    font-family: "Courier New", Courier, mono
                }
                ul, ol {
                    list-style: square;
                    margin-left: 18pt;
                    margin-bottom: 20pt;
                }
                li {
                    line-height: 1.6em;
                }

                .pageheader {display: table-header-group;} 
                .pagefooter {display: table-footer-group;}


            }
        </style>
    </head>


    <body class="A4">
    <page orientation="portrait" format="A4" backtop="0mm" backbottom="0mm" >
        <div class="sheet padding-3mm">
            <?php if(!empty($records['stream1'])): ?>
                <table cellpadding="0" cellspacing="0" width="100%" class="border-table">
                    <tr class="border-none">
                        <td style="padding:0; width:100%;">
                            <!--Logo section start-->
                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style="width:22%; text-align:left; vertical-align:middle">
                                        <table cellpadding="0" cellspacing="0" width="100%" class="border-table">
                                            <tr>
                                                <td class="border-none" style="height:18px; vertical-align:middle; text-align:center; font-weight:bold;">DO NOT FOLD/TAG THE FOIL</td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td style="width:56%; text-align:center; vertical-align:middle" ><img src="logo-2024.jpg" width="402" height="25" alt=""></td>
                                    <td style="width:22%; text-align:right; vertical-align:middle">
                                        <table cellpadding="0" cellspacing="0" width="100%" class="border-table">
                                            <tr>
                                                <td class="border-none" style="height:18px; vertical-align:middle; text-align:center; font-weight:bold;"></td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <!--Logo section end-->
                        </td>
                    </tr>
                    <?php if (!empty($records['stream1']['headerData'])): 
                        $stream1Header = $records['stream1']['headerData']?>
                        <tr>
                            <td style="padding:0; border:none;">
                                <table cellpadding="0" cellspacing="0" width="100%" class="border-table" style="border:none;">
                                    <tr>
                                        <td style="height:20px; width:50%; vertical-align:middle; font-weight:bold;">Examination & Year : <?= $stream1Header['exam_block'] ?>-<?= $stream1Header['exam_year'] ?></td>
                                        <td style="height:20px; width:25%; vertical-align:middle; font-weight:bold;">Region : <?= $stream1Header['regional_name'] ?></td>
                                        <td style="height:20px; width:25%; vertical-align:middle; font-weight:bold;">Sr. No</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:0; border:none;">
                                <table cellpadding="0" cellspacing="0" width="100%" class="border-table" style="border:none;">
                                    <tr>
                                        <td style="padding:0; width:50%;">
                                            <table cellpadding="0" cellspacing="0" width="100%">
                                                <tr class="bordertopnone"> 
                                                    <td width="35%" style="font-weight:bold; height:20px;  vertical-align:middle; font-weight:9pt;">Subject : <?= $stream1Header['subject_name'] ?></td>
                                                    <td width="15%" style="font-weight:bold; border-left:none; height:20px;  vertical-align:middle; font-weight:9pt;">Paper</td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td style="padding:0;  width:25%;">
                                            <table cellpadding="0" cellspacing="0" width="100%">
                                                <tr class="bordertopnone"> 
                                                    <td width="50%" style="font-weight:bold; height:20px;  vertical-align:middle; font-weight:9pt;">Practical</td>
                                                    <td width="50%" style="font-weight:bold;  height:20px;  vertical-align:middle; text-align:center; font-weight:9pt;">Centre No./Al No: </td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td style="padding:0; vertical-align:middle; width:25%;"><?= $stream1Header['study_centre_code'] ?></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:0; border:none;">
                                <table cellpadding="0" cellspacing="0" width="100%" class="border-table" style="border:none;">
                                    <tr>
                                        <td width="20%" style="width:20%; vertical-align:middle; font-weight:bold;">Max Marks : <?= $stream1Header['stream1_max_marks'] ?></</td>
                                        <td width="20%" style="width:20%; vertical-align:middle; font-weight:bold;">Min Pass Marks : </td>
                                        <td width="60%" style="padding:0;">
                                            <table cellpadding="0" cellspacing="0" width="100%">
                                                <tr class="bordertopnone"> 
                                                    <td width="33.33%" style="font-weight:bold; padding-bottom: 0px;  vertical-align:middle; font-weight:9pt;"><span style="vertical-align:top; padding-top:4px; display:inline-block; ">Above 33%</span> <span class="box"></span> <span class="box"></span></td>
                                                    <td width="33.33%" style="font-weight:bold; padding-bottom: 0px; border-left:none;  vertical-align:middle; font-weight:9pt;"><span style="vertical-align:top; padding-top:4px; display:inline-block; ">Below 33%</span> <span class="box"></span> <span class="box"></span></td>
                                                    <td width="33.33%" style="font-weight:bold; padding-bottom: 0px; border-left:none;  vertical-align:middle;  font-weight:9pt;"><span style="vertical-align:top; padding-top:4px; display:inline-block; ">Total Absent</span> <span class="box"></span> <span class="box"></span></td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:0; border:none;">
                                <table cellpadding="0" cellspacing="0" width="100%" class="border-table" style="border:none;">
                                    <tr>
                                        <td rowspan="2"  style="text-align:center; vertical-align:middle; font-weight:bold; width:4%">S. <br/> No.</td>
                                        <td rowspan="2" style="text-align:center; vertical-align:middle; font-weight:bold; width:17%">ROLL NUMBER</td>
                                        <td style="text-align:center; font-weight:bold; width:20%">MARKS (FIG.)</td>
                                        <td colspan="2" style="text-align:center; font-weight:bold; width:8%">TOTAL (SUMMATIVE)</td>
                                    </tr>
                                    <tr>
<!--                                        <td style="text-align:center; font-weight:bold; border-left: solid 0.264583333mm #333; width:20%">FORMATIVE (50%)</td>
                                        <td style="text-align:center; font-weight:bold; width:8%">TOTAL</td>-->
                                        <td style="text-align:center; font-weight:bold; width:14%; border-left: solid 0.264583333mm #333; ">SUMMATIVE </td>
                                        <td style="text-align:center; font-weight:bold; width:8%">FIG.</td>
                                        <td style="text-align:center; font-weight:bold; width:30%">ATTENDANCE</td>
                                    </tr>
                                    <?php if (!empty($records['stream1']['recordData'])): ?>
                                        <?php 
                                            $i = 1;
                                            foreach ($records['stream1']['recordData'] as $record):
                                        ?>
                                        <tr>
                                            <td style="vertical-align:middle; text-align:center;"><?= $i++; ?></td>
                                            <td><?= $record['enrollment_no'] ?></td>
<!--                                            <td style="padding:0;">
                                                <table cellpadding="0" cellspacing="0" width="100%" class="border-table" style="border:none;">
                                                    <tbody><tr class="bordertopnone">
                                                            <td style="padding-bottom:0; height:20px; text-align:center"></td>
                                                            <td style="padding-bottom:0; height:20px; text-align:center"></td>
                                                            <td style="padding-bottom:0; height:20px; text-align:center"></td>
                                                            <td style="padding-bottom:0; height:20px; text-align:center"></td>
                                                            <td style="padding-bottom:0; height:20px; text-align:center"></td>
                                                        </tr>
                                                    </tbody></table>
                                            </td>
                                            <td style="padding-bottom:0; text-align:center"></td>-->
                                            <td style="padding-bottom:0; text-align:center"></td>
                                            <td style="padding-bottom:0; text-align:center"></td>
                                            <td></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>    
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:5mm; font-size:9pt; font-weight:bold;"><span style="display:inline-block; vertical-align:top; padding-top:3px;">Grand Total</span> <span class="box"></span> <span class="box"></span> <span class="box"></span> <span class="box"></span></td>
                        </tr>
                    <?php endif; ?>
                </table>
            <?php endif; ?>
            <div class="page-break"></div>
            <?php if (!empty($records['stream2'])): ?>
                <table cellpadding="0" cellspacing="0" width="100%" class="border-table">
                    <tr class="border-none">
                        <td style="padding:0; width:100%;">
                            <!--Logo section start-->
                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style="width:22%; text-align:left; vertical-align:middle">
                                        <table cellpadding="0" cellspacing="0" width="100%" class="border-table">
                                            <tr>
                                                <td class="border-none" style="height:18px; vertical-align:middle; text-align:center; font-weight:bold;">DO NOT FOLD/TAG THE FOIL</td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td style="width:56%; text-align:center; vertical-align:middle" ><img src="logo-2024.jpg" width="402" height="25" alt=""></td>
                                    <td style="width:22%; text-align:right; vertical-align:middle">
                                        <table cellpadding="0" cellspacing="0" width="100%" class="border-table">
                                            <tr>
                                                <td class="border-none" style="height:18px; vertical-align:middle; text-align:center; font-weight:bold;"></td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <!--Logo section end-->
                        </td>
                    </tr>
                    <?php
                    if (!empty($records['stream2']['headerData'])):
                        $stream2Header = $records['stream2']['headerData']
                        ?>
                        <tr>
                            <td style="padding:0; border:none;">
                                <table cellpadding="0" cellspacing="0" width="100%" class="border-table" style="border:none;">
                                    <tr>
                                        <td style="height:20px; width:50%; vertical-align:middle; font-weight:bold;">Examination & Year : <?= $stream2Header['exam_block'] ?>-<?= $stream2Header['exam_year'] ?></td>
                                        <td style="height:20px; width:25%; vertical-align:middle; font-weight:bold;">Region : <?= $stream2Header['regional_name'] ?></td>
                                        <td style="height:20px; width:25%; vertical-align:middle; font-weight:bold;">Sr. No.</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:0; border:none;">
                                <table cellpadding="0" cellspacing="0" width="100%" class="border-table" style="border:none;">
                                    <tr>
                                        <td style="padding:0; width:50%;">
                                            <table cellpadding="0" cellspacing="0" width="100%">
                                                <tr class="bordertopnone"> 
                                                    <td width="35%" style="font-weight:bold; height:20px;  vertical-align:middle; font-weight:9pt;">Subject : <?= $stream2Header['subject_name'] ?></td>
                                                    <td width="15%" style="font-weight:bold; border-left:none; height:20px;  vertical-align:middle; font-weight:9pt;">Paper</td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td style="padding:0;  width:25%;">
                                            <table cellpadding="0" cellspacing="0" width="100%">
                                                <tr class="bordertopnone"> 
                                                    <td width="50%" style="font-weight:bold; height:20px;  vertical-align:middle; font-weight:9pt;"></td>
                                                    <td width="50%" style="font-weight:bold;  height:20px;  vertical-align:middle; text-align:center; font-weight:9pt;">Centre No./Al No.: </td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td style="padding:0; vertical-align:middle; width:25%;"><?= $stream2Header['study_centre_code'] ?></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:0; border:none;">
                                <table cellpadding="0" cellspacing="0" width="100%" class="border-table" style="border:none;">
                                    <tr>
                                        <td width="20%" style="width:20%; vertical-align:middle; font-weight:bold;">Max Marks : <?= $stream2Header['stream2_max_marks'] ?></td>
                                        <td width="20%" style="width:20%; vertical-align:middle; font-weight:bold;">Min Pass Marks : </td>
                                        <td width="60%" style="padding:0;">
                                            <table cellpadding="0" cellspacing="0" width="100%">
                                                <tr class="bordertopnone"> 
                                                    <td width="33.33%" style="font-weight:bold; padding-bottom: 0px;  vertical-align:middle; font-weight:9pt;"><span style="vertical-align:top; padding-top:4px; display:inline-block; ">Above 33%</span> <span class="box"></span> <span class="box"></span></td>
                                                    <td width="33.33%" style="font-weight:bold; padding-bottom: 0px; border-left:none;  vertical-align:middle; font-weight:9pt;"><span style="vertical-align:top; padding-top:4px; display:inline-block; ">Below 33%</span> <span class="box"></span> <span class="box"></span></td>
                                                    <td width="33.33%" style="font-weight:bold; padding-bottom: 0px; border-left:none;  vertical-align:middle;  font-weight:9pt;"><span style="vertical-align:top; padding-top:4px; display:inline-block; ">Total Absent</span> <span class="box"></span> <span class="box"></span></td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:0; border:none;">
                                <table cellpadding="0" cellspacing="0" width="100%" class="border-table" style="border:none;">
                                    <tr>
                                        <td rowspan="2"  style="text-align:center; vertical-align:middle; font-weight:bold; width:4%">S. <br/> No.</td>
                                        <td rowspan="2" style="text-align:center; vertical-align:middle; font-weight:bold; width:17%">ROLL NUMBER</td>
                                        <td colspan="3" style="text-align:center; font-weight:bold; width:20%">MARKS (FIG.)</td>
                                        <td colspan="2" style="text-align:center; font-weight:bold; width:8%">TOTAL (FORMATIVE + SUMMATIVE)</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:center; font-weight:bold; border-left: solid 0.264583333mm #333; width:20%">FORMATIVE (50%)</td>
                                        <td style="text-align:center; font-weight:bold; width:8%">TOTAL</td>
                                        <td style="text-align:center; font-weight:bold; width:14%">SUMMATIVE (50%)</td>
                                        <td style="text-align:center; font-weight:bold; width:8%">FIG.</td>
                                        <td style="text-align:center; font-weight:bold; width:30%">ATTENDANCE</td>
                                    </tr>
                                    <?php if (!empty($records['stream2']['recordData'])): ?>
                                        <?php 
                                            $i = 1;
                                            foreach ($records['stream2']['recordData'] as $record):
                                        ?>
                                        <tr>
                                            <td style="vertical-align:middle; text-align:center;"><?= $i++; ?></td>
                                            <td><?= $record['enrollment_no'] ?></td>
                                            <td style="padding:0;">
                                                <table cellpadding="0" cellspacing="0" width="100%" class="border-table" style="border:none;">
                                                    <tbody><tr class="bordertopnone">
                                                            <td style="padding-bottom:0; height:20px; text-align:center"></td>
                                                            <td style="padding-bottom:0; height:20px; text-align:center"></td>
                                                            <td style="padding-bottom:0; height:20px; text-align:center"></td>
                                                            <td style="padding-bottom:0; height:20px; text-align:center"></td>
                                                            <td style="padding-bottom:0; height:20px; text-align:center"></td>
                                                        </tr>
                                                    </tbody></table>
                                            </td>
                                            <td style="padding-bottom:0; text-align:center"></td>
                                            <td style="padding-bottom:0; text-align:center"></td>
                                            <td style="padding-bottom:0; text-align:center"></td>
                                            <td></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>   
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:5mm; font-size:9pt; font-weight:bold;"><span style="display:inline-block; vertical-align:top; padding-top:3px;">Grand Total</span> <span class="box"></span> <span class="box"></span> <span class="box"></span> <span class="box"></span></td>
                        </tr>
                    <?php endif; ?>
                </table>
            <?php endif; ?>
        </div>
    </page>
</body>
</html>
