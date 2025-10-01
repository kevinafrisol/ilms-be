<!doctype html>
<html lang="en">
<head>
    <title>App - PDF Document</title>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style type="text/css">
        /*<![CDATA[*/
        @page {
            margin: 20px 0.75in 0.5in;
        }
        /*]]>*/
    </style>
    <style>
        body
        {
            color:#000000;
            font-size:11px;
            font-family: sans-serif;
        }
        table {
            border-spacing: 0;
            border-collapse: collapse;
            width: 100%;
            margin-top: 0;
        }
        .table td, th {
            border: 0.6px solid #000000;
            padding: 3px;
        }

        .label-text
        {
            color: #474747;
            font-size: 8px;
        }
        .uppercase
        {
            text-transform: uppercase;
        }
        .riaform
        {
            font-size: 10px;
            line-height: 1.2em;
        }
        .shortColumn
        {
            width: 100px;
        }
        .centering
        {

        }
        .ballot{
            border: 1px solid #000000;
            margin: 3px;
            font-size: 0.8em;
        }
        .bl-clear
        {
            color: #FFFFFF;
        }
        .text-right {
            text-align: right;
        }
        .q-pr-md {
            padding-right: 3px;
        }
        hr {
            display: block;
            height: 1px;
            background: transparent;
            width: 100%;
            border: none;
            border-top: solid 0.6px;
        }
        footer {
            position: fixed;
            bottom: -60px;
            left: 0px;
            right: 0px;
            height: 50px;
            font-size: 20px !important;
            background-color: #000;
            color: white;
            text-align: center;
            line-height: 35px;
        }
    </style>
</head>
<body>
<table class="logo">
    <tr>
        <td width="30%" valign="middle">
            <img src="2656425.png" height="100px" width="auto" alt="POS Logo">
        </td>
        <td valign="top" align="right">
            <span style="font-size: 16px">IMEDIA AFRICA  COMPANY LIMITED </span><br>
            Khrishna Mansion, 1st Floor, Moktar Daddah Street,<br>
            P.O. Box 22850 – 00100, Nairobi – Kenya<br>
            TEL: 0715 362 549, Email: enquiries{{ '@' }}imediaafrica-ins.com<br>
            WEBSITE: https://imediaafrica.com
        </td>
    </tr>
</table>
<hr>
@yield('page-content')
<script type="text/php">
    if ( isset($pdf) ) {
        $font = $fontMetrics->get_font("archivo", "normal");
        $pdf->page_text(270, 810, "PAGE {PAGE_NUM} OF {PAGE_COUNT}", $font, 8, array(0,0,0));
    }
</script>
<footer>
    Copyright © <?php echo date("Y");?> - https://imediaafrica.com
</footer>
</body>
</html>
