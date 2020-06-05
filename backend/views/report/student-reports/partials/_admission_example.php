<style type="text/css">
            *{
                margin:0px;
                padding:0px;
            }


            a, a:hover, a:focus{
                text-decoration:none;	
            }
            .second-table {
                display:none;	
            }

            body {
                font-size:14px;
                color:#333;
                font-family: 'Roboto', sans-serif;	
            }
            .mainsection {
                max-width:1200px;
                width:auto;
                margin:auto;
                padding-top:20px;
                padding-bottom:20px;	
            }

            .report-name {
                width:100%;
                text-align:center;
                margin-bottom:20px;

            }

            .report-name span {
                display:inline-block;	
                font-size:25px;
                font-weight:700;
                color:#000000;
                padding:7px;
                letter-spacing:1px;
            }


            .filtertabel {
                width:100%;	
                border:none;
                margin-bottom:20px;
            }

            .filtertabel {
                font-family: 'Roboto', sans-serif;	
                border-collapse: collapse;
                width: 100%;
            }

            .filtertabel td, .filtertabel th {
                border: 1px solid #ddd;
                padding: 4px;
            }

            .filtertabel tr:nth-child(even){background-color: #f2f2f2;}


            .filtertabel th {
                padding-top: 12px;
                padding-bottom: 12px;
                text-align: left;
                background-color: #f58b72;
                color: white;
            }

            .filtertabel i { font-size:18px; color:#4CAF50; display:inline-block; margin-left:10px;}
            .filtertabel i a { color:#4CAF50}
            .text-c {
                text-align:center !important;	
            }

            ul.filtervlaue {
                list-style:none;	
            }
            ul.filtervlaue li {
                margin-bottom:4px;
                font-size:13px;	
            }
            ul.filtervlaue li  span { font-weight:500;
                                      display:inline-block;
                                      padding-right:15px;
                                      width:140px;}


            .searchtable { width:100%; border:1px #333 solid !important;}
            .searchtable td, .searchtable th { 
                border:1px #333 solid !important;
            }
            .searchtable th:last-child{ text-align:center;}
            .searchtable  th {
                font-size:12px;
                text-align:center;
            }
            .searchtable td { text-align:right;}
            .searchtable td:first-child { text-align:left; width:200px;}


            .searchtable tr.levelone td:first-child {
                background:#bfdafe;
            }
            .searchtable tr.levelone td:first-child a {
                color:#000;

            }

            .searchtable tr.leveltwo td:first-child {
                background:#dfeafa;
                text-align:center !important;
            }
            .searchtable tr.leveltwo td:first-child a {
                color:#000;
            }

            .searchtable tr.levelthree td:first-child {
                background:#f1f5fb;
                text-align:right !important;
            }
            .searchtable tr.levelthree td:first-child a {
                color:#000;
            }
            .searchtable tr.levelone table td{ background: white !important;}
            .searchtable tr.levelone table td:first-child { background: none; text-align: right;}
            .searchtable table { margin-bottom: 0px;}
            .searchtable tr.levelfour td:first-child {
                background:#f9fbff;
                text-align:center !important;
            }
			 .searchtable td table td, .searchtable tr.leveltwo td table td:first-child, .searchtable tr.levelfour td table td:first-child {
				background:white !important;
				text-align:right !important; 
			 }
        </style>
    </head>

    <body>
                <div class="mainsection">
<!--            <div class="report-name"><span>ClassWise Fee Collection Report</span></div>-->
            <div class="table-responsive">
                <table class="searchtable table table-bordered table-striped">
                    <tr>
                        <th><span style="display:inline-block; width:200px;">Subjects</span></th>
                        <th>
                            <table class="searchtable table table-bordered table-striped">
                                <tr>
                                    <th colspan="3">Secondary Reports  </th>
                                </tr>
                                <tr>
                                    <th width="33.33%">Total</th>
                                    <th width="33.33%">Paid</th>
                                    <th width="33.33%">Due</th>
                                </tr>
                            </table>
                        </th>
                        <th>
                                    <table class="searchtable table table-bordered table-striped">
                                        <tr>
                                            <th colspan="3">ANNUAL CHARGES</th>
                                        </tr>
                                        <tr>
                                            <th width="33.33%">Total</th>
                                            <th width="33.33%">Paid</th>
                                            <th width="33.33%">Due</th>
                                        </tr>
                                    </table>
                        </th>
                        <th>
                                    <table class="searchtable table table-bordered table-striped">
                                        <tr>
                                            <th colspan="3">I.T.FEE</th>
                                        </tr>
                                        <tr>
                                            <th width="33.33%">Total</th>
                                            <th width="33.33%">Paid</th>
                                            <th width="33.33%">Due</th>
                                        </tr>
                                    </table>
                        </th>
                </tr>

                    <!--for total Row-->
                                            <tr class="levelone">
                            <td>Total Collection </td>
                            <td>
                                <table class="searchtable table table-bordered table-striped">
                                    <tr>
                                        <td width="33.33%">49,900</td>
                                        <td width="33.33%">24,900</td>
                                        <td width="33.33%">25,000</td>
                                    </tr>
                                </table>
                            </td>
                            <td>
                                    <table class="searchtable table table-bordered table-striped">
                                        <tr>
                                            <td width="33.33%">17,500</td>
                                            <td width="33.33%">8,700</td>
                                            <td width="33.33%">8,800</td>
                                        </tr>
                                    </table>

                                </td>
                                <td>
                                    <table class="searchtable table table-bordered table-striped">
                                        <tr>
                                            <td width="33.33%">1,000</td>
                                            <td width="33.33%">500</td>
                                            <td width="33.33%">500</td>
                                        </tr>
                                    </table>

                                </td>
                                            </tr> 
                    
                    
                                            </tr>
                                                                                                                                              
                                                        
                </table>
            </div>

        </div>