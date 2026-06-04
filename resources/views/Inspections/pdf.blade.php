<!DOCTYPE html>

<html>
<head>
    <title>Safety Inspection Report</title>

```
<style>

    @page {
        size: A4 landscape;
        margin: 10px;
    }

    body{
        font-family: Arial, sans-serif;
        font-size:10px;
    }

    .header{
        text-align:center;
        margin-bottom:15px;
    }

    .company{
        font-size:22px;
        font-weight:bold;
    }

    .title{
        font-size:16px;
        margin-top:5px;
    }

    .summary{
        margin-bottom:20px;
    }

    .summary table{
        width:300px;
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    th, td{
        border:1px solid #000;
        padding:4px;
        text-align:left;
        vertical-align:top;
    }

    th{
        background:#d9d9d9;
        text-align:center;
        font-weight:bold;
    }

    img{
        max-width:120px;
    }

    .footer{
        margin-top:20px;
        text-align:right;
        font-size:10px;
    }

</style>
```

</head>

<body>

```
<div class="header" style="text-align:center;">

    @php
        $logo = public_path('images/logo-usd.jpg');
    @endphp

    @if(file_exists($logo))
        <img src="{{ $logo }}" width="180">
        <br><br>
    @endif

    <div class="company">
        PT ULTRA SERVIS DAYATAMA
    </div>

    <div class="title">
        SAFETY INSPECTION REPORT
    </div>

</div>

<div class="summary">

    <table>
        <tr>
            <td width="50%">Tanggal Cetak</td>
            <td>{{ date('d-m-Y') }}</td>
        </tr>

        <tr>
            <td>Total Inspeksi</td>
            <td>{{ $inspections->count() }}</td>
        </tr>

        <tr>
            <td>Total Open</td>
            <td>{{ $inspections->where('status','Open')->count() }}</td>
        </tr>

        <tr>
            <td>Total Close</td>
            <td>{{ $inspections->where('status','Close')->count() }}</td>
        </tr>
    </table>

</div>

<table>

    <thead>
        <tr>
            <th>No Inspeksi</th>
<th>Tanggal</th>
<th>Lokasi</th>
<th>Kategori</th>
<th>PIC</th>
<th>Due Date</th>
<th>Status</th>
<th>Status Close Out</th>
<th>Temuan</th>
<th>Corrective Action</th>
<th>Closed Date</th>>
        </tr>
    </thead>
<script type="text/php">
if (isset($pdf)) {

    $pdf->page_script('
        $font = $fontMetrics->get_font("Arial", "normal");

        $pdf->text(
            750,
            560,
            "Page $PAGE_NUM of $PAGE_COUNT",
            $font,
            9
        );
    ');
}
</script>
    <tbody>

        @foreach($inspections as $inspection)

        <tr>
    <td>{{ $inspection->nomor }}</td>
    <td>{{ $inspection->tanggal }}</td>
    <td>{{ $inspection->lokasi }}</td>
    <td>{{ $inspection->kategori }}</td>
    <td>{{ $inspection->pic }}</td>
    <td>{{ $inspection->due_date }}</td>
    <td>

    @if($inspection->status == 'Close')

        <span style="
            color:green;
            font-weight:bold;
        ">
            CLOSE
        </span>

    @elseif($inspection->due_date && strtotime($inspection->due_date) < strtotime(date('Y-m-d')))

        <span style="
            color:red;
            font-weight:bold;
        ">
            OVERDUE
        </span>

    @else

        <span style="
            color:orange;
            font-weight:bold;
        ">
            OPEN
        </span>

    @endif

</td>

<td>

    @if($inspection->status == 'Close')

        <span style="
            color:green;
            font-weight:bold;
        ">
            CLOSED OUT
        </span>

    @else

        <span style="
            color:red;
            font-weight:bold;
        ">
            OUTSTANDING
        </span>

    @endif

</td>

<td>{{ $inspection->temuan }}</td>

    <td>
        {{ $inspection->corrective_action ?? '-' }}
    </td>

    <td>
        {{ $inspection->closed_date ?? '-' }}
    </td>
</tr>
        @endforeach

    </tbody>

</table>

<div class="footer">

    Dicetak otomatis oleh

    <b>
        Safety Inspection System
    </b>

    <br>

    PT Ultra Servis Dayatama

</div>


</body>
</html>
