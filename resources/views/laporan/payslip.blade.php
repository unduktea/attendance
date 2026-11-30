<?php
    $sekarang = date("d-M-Y H:i");
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width,initial-scale=1"/>
    <title>PaySlip - June 2025</title>
    <style>
        body { font-family: DejaVu Sans, "Helvetica", Arial, sans-serif;
            font-size:12px; color:#000; margin:0; padding:5px;
        }
        .page { min-height:297mm; padding:3mm; box-sizing:border-box; }
        header { text-align:center; margin-bottom:8px; }
        .company { font-weight:bold; font-size:16px; letter-spacing:1px; text-align: left }
        .subtitle { font-size:14px; margin-top:4px; }
        .meta { margin-top:8px; display:flex; justify-content:space-between; align-items:flex-start; }
        .employee-table, .section-table { width:100%; border-collapse:collapse; margin-top:10px; }
        .employee-table td { padding:4px 6px; vertical-align:top; }
        .section { margin-top:13px; }
        .section h4 { margin:4px 0 6px 0; font-size:14px; border-bottom:1px solid #333; padding-bottom:4px; }
        table.list { width:100%; border-collapse:collapse; }
        table.list th, table.list td { border:1px solid #bbb; padding:4px 6px; text-align:left; vertical-align:top; }
        table.list th { background:#f2f2f2; font-weight:700; }
        .left  { flex:1; }
        .right { flex:0 0 auto;}
        .total { font-weight:700; }
        .net { font-size:16px; font-weight:700; text-align:right; padding:8px; }
        .in-words { margin-top:8px; font-style:italic; text-transform:uppercase; }
        .sign { margin-top:26px; display:flex; justify-content:space-between; align-items:flex-end; }
        .sign .box { width:40%; text-align:center; }
        .small { font-size:11px; color:#555; }
        .smaller { font-size:10px; color:#555; }
    </style>
</head>
<body>
<div class="page">
    <header>
        <div class="company">PT MANGGIS INDONESIA</div>
        <div class="subtitle">** PAYSLIP REGISTER **</div>
        <table style="width: 100%; border-bottom: 2px solid black">
            <tr>
                <td style="width: 30%;">&nbsp;</td>
                <td style="width: 40%; text-align: center">Period : {{ $periode }}</td>
                <td style="width: 30%; text-align: right" class="smaller">Print Date : {{ $sekarang }}</td>
            </tr>
        </table>
    </header>

    <div class="meta">
        <table>
            <tr>
                <!--- sebelah kiri --->
                <td style="width: 55%">
                    <table class="employee-table" style="width: 100%">
                        <tr>
                            <td style="width: 32%">Employee ID</td>
                            <td><strong>: {{ $pegawai->empid }}</strong></td>
                        </tr>
                        <tr>
                            <td>Employee Name</td>
                            <td><strong>: {{ $pegawai->empname }}</strong></td>
                        </tr>
                        <!---<tr>
                            <td>Hiring Date</td>
                            <td><strong>: 01 September 2012</strong></td>
                        </tr>--->
                    </table>
                </td>
                <!--- sebelah kanan --->
                <td style="width: 45%">
                    <table class="employee-table" style="width: 100%">
                        <tr>
                            <td style="width: 30%">Dept/Section</td>
                            <td><strong>: PROJECT DEVELOPMENT</strong></td>
                        </tr>
                        <tr>
                            <td>Title</td>
                            <td><strong>: Staff</strong></td>
                        </tr>
                        <tr>
                            <td>Grade</td>
                            <td><strong>: 1201</strong></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <!-- A. Attendance & Overtime -->
    <div class="section">
        <h4>A. ATTENDANCE & OVERTIME</h4>
        <table class="employee-table" style="width: 100%">
            <tr>
                <!--- kiri --->
                <td style="width: 33%">
                    <!--- attend, leave, absent --->
                    <table>
                        <tr>
                            <td>Attend</td>
                            <td>: <strong>17</strong> day(s)</td>
                        </tr>
                        <tr>
                            <td>Leave</td>
                            <td>: <strong>0</strong> day(s)</td>
                        </tr>
                        <tr>
                            <td>Absent</td>
                            <td>: <strong>5</strong> day(s)</td>
                        </tr>
                    </table>
                </td>
                <!--- tengah --->
                <td style="width: 33%; margin: 0; padding: 0">
                    <!--- OT --->
                    <table>
                        <tr>
                            <td>OT 1.5</td>
                            <td>: <strong>5.0</strong> hr(s)</td>
                        </tr>
                        <tr>
                            <td>OT 2.0</td>
                            <td>: <strong>0.0</strong> hr(s)</td>
                        </tr>
                        <tr>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                    </table>
                </td>
                <!--- kanan --->
                <td style="width: 33%">
                    <!--- OT --->
                    <table>
                        <tr>
                            <td>OT 3.0</td>
                            <td>: <strong>0.0</strong> hr(s)</td>
                        </tr>
                        <tr>
                            <td>OT 4.0</td>
                            <td>: <strong>0.0</strong> hr(s)</td>
                        </tr>
                        <tr>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <!-- B. Basic Salary & Allowances -->
    <div class="section">
        <table class="employee-table" style="width: 100%">
            <tr>
                <!--- sebelah kiri --->
                <td style="width: 49%">
                    <!--- basic salary & allowance --->
                    <h4>B. BASIC SALARY & ALLOWANCE(S)</h4>
                    <table class="list" style="width: 100%">
                        <thead>
                        <tr>
                            <th style="width:8%">No.</th>
                            <th style="width:57%">Allowance Name</th>
                            <th style="width:30%; text-align: center">Total (Rp)</th>
                        </tr>
                        </thead>
                        <tbody>
                    <?php
                    $no = 0;
                    $total = 0;
                    foreach ($data as $dita) {
                        $no++;
                        if ($dita->jenisPenghasilan?->plus_minus == "+") {
                            $total += $dita->jumlah;
                    ?>
                        <tr>
                            <td>{{ $no }}.</td>
                            <td>{{ $dita->jenisPenghasilan?->name }}</td>
                            <td style="text-align: right">{{ $piranti->formatDuit($dita->jumlah) }}</td>
                        </tr>
                    <?php
                        }
                    }
                    ?>
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="2" class="total">Total Allowances :</td>
                            <td style="text-align: right">{{ $piranti->formatDuit($total) }}</td>
                        </tr>
                        </tfoot>
                    </table>
                </td>
                <!--- sebelah kanan --->
                <td style="width: 49%">
                    <!--- deduction --->
                    <h4>C. DEDUCTION(S)</h4>
                    <table class="list" style="width: 100%">
                        <thead>
                        <tr>
                            <th style="width:8%">No.</th>
                            <th style="width:57%">Deduction Name</th>
                            <th style="width:30%; text-align: right">Total (Rp)</th>
                        </tr>
                        </thead>
                        <tbody>
                    <?php
                    $no = 0;
                    $totil = 0;
                    foreach ($data as $dita) {
                        $no++;
                        if ($dita->jenisPenghasilan?->plus_minus == "-") {
                            $totil += $dita->jumlah;
                    ?>
                        <tr>
                            <td>{{ $no }}.</td>
                            <td>{{ $dita->jenisPenghasilan?->name }}</td>
                            <td style="text-align: right">{{ $piranti->formatDuit($dita->jumlah) }}</td>
                        </tr>
                    <?php
                        }
                    }
                    ?>
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="2" class="total">Total Deductions :</td>
                            <td class="total" style="text-align: right">{{ $piranti->formatDuit($totil) }}</td>
                        </tr>
                        </tfoot>
                    </table>
                </td>
            </tr>
        </table>

    </div>

    <!-- D. Net Income -->
    <div class="section">
        <h4>D. NET INCOME</h4>
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div style="width:100%;">
                <table style="width: 100%">
                    <tr>
                        <td style="width: 50%; text-align: left" class="net">D. NET INCOME = ( B - C )</td>
                        <td class="right" style="text-align: right">
                            <span style="font-size:20px;">{{ $piranti->formatDuit($total-$totil) }}</span>
                        </td>
                    </tr>
                </table>
            </div>
            <div>
                <div class="in-words" style="text-align: center">{{ $piranti->Terbilang($total-$totil) }}</div>
            </div>
        </div>
    </div>

    <div class="sign" style="margin-left: 50%;">
        <div class="box">
            <div class="small"
                 style="border-bottom: 1px solid black; display:inline-block;
                 padding-bottom:3px; width: 100px; text-align: left">
                Received Date :
            </div>
            <div class="small" style="text-align: left">Employee :</div>
            <div style="height:48px;"></div>
            <div style="text-align: left">[ Ida Mustofiana ]</div>
        </div>
    </div>

</div>
</body>
</html>
