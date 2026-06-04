<x-app-layout>
    <x-slot name="header">

    <div style="
        display:flex;
        align-items:center;
        gap:15px;
    ">

        <img
            src="{{ asset('images/logo-usd.png') }}"
            width="120">

        <div>

            <h2 style="font-size:24px;font-weight:bold;">
                SAFETY INSPECTION SYSTEM
            </h2>

            <p style="margin:0;color:gray;">
                PT Ultra Servis Dayatama
            </p>

        </div>

    </div>

</x-slot>

    <div class="p-6">

        @if(session('success'))
            <div style="background:#d4edda;color:#155724;padding:10px;margin-bottom:15px;border-radius:5px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-4">
            <a href="{{ route('inspections.create') }}">
                Tambah Inspeksi
            </a>

            &nbsp;&nbsp;

<a href="{{ route('inspections.pdf') }}">
    Export PDF
</a>

            <a href="{{ route('inspections.export') }}">
                Export Excel
            </a>
        </div>

        <br>

        <form method="GET" action="{{ route('inspections.index') }}">

            <input
                type="text"
                name="search"
                placeholder="Cari Nomor / Lokasi / PIC"
                value="{{ request('search') }}">

            <select name="status">
                <option value="">Semua Status</option>

                <option value="Open" {{ request('status') == 'Open' ? 'selected' : '' }}>
                    Open
                </option>

                <option value="Close" {{ request('status') == 'Close' ? 'selected' : '' }}>
                    Close
                </option>

                <option value="Overdue" {{ request('status') == 'Overdue' ? 'selected' : '' }}>
                    Overdue
                </option>
            </select>

            <button type="submit">
                Filter
            </button>

            <a href="{{ route('inspections.index') }}">
                Reset
            </a>

        </form>

        <hr>
        <br>

       <h3>Grafik Inspeksi Per Bulan</h3>

<div style="
    width:100%;
    background:white;
    padding:20px;
    border:1px solid #ddd;
    border-radius:10px;
    margin-bottom:30px;
">
    <canvas id="inspectionChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const labels = [
@foreach($monthlyInspection as $item)
'{{ $item->bulan }}',
@endforeach
];

const data = [
@foreach($monthlyInspection as $item)
{{ $item->total }},
@endforeach
];

new Chart(
    document.getElementById('inspectionChart'),
    {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Inspeksi',
                data: data,
                backgroundColor: '#0d6efd'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            }
        }
    }
);

</script>

<br><br>

<div style="
    display:flex;
    gap:20px;
    flex-wrap:wrap;
    margin-top:20px;
    margin-bottom:30px;
">


<div style="
    background:#0d6efd;
    color:white;
    padding:20px;
    width:200px;
    border-radius:10px;
    text-align:center;
">
    <h4>Total Inspeksi</h4>
    <h1>{{ $totalInspection }}</h1>
</div>

<div style="
    background:#fd7e14;
    color:white;
    padding:20px;
    width:200px;
    border-radius:10px;
    text-align:center;
">
    <h4>Open</h4>
    <h1>{{ $totalOpen }}</h1>
</div>

<div style="
    background:#198754;
    color:white;
    padding:20px;
    width:200px;
    border-radius:10px;
    text-align:center;
">
    <h4>Close</h4>
    <h1>{{ $totalClose }}</h1>
</div>

<div style="
    background:#dc3545;
    color:white;
    padding:20px;
    width:200px;
    border-radius:10px;
    text-align:center;
">
    <h4>Overdue</h4>
    <h1>{{ $totalOverdue }}</h1>
</div>


</div>


        <br><br>

        <table border="1" cellpadding="10">

            <tr>
                <th>Nomor</th>
                <th>Tanggal</th>
                <th>Lokasi</th>
                <th>Kategori</th>
                <th>Temuan</th>
                <th>PIC</th>
                <th>Due Date</th>
                <th>Foto Before</th>
                <th>Foto After</th>
                <th>Corrective Action</th>
                <th>Closed Date</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            @foreach($inspections as $inspection)

            <tr>

                <td>{{ $inspection->nomor }}</td>
                <td>{{ $inspection->tanggal }}</td>
                <td>{{ $inspection->lokasi }}</td>
                <td>{{ $inspection->kategori }}</td>
                <td>{{ $inspection->temuan }}</td>
                <td>{{ $inspection->pic }}</td>
                <td>{{ $inspection->due_date }}</td>

                <td>
                    @if($inspection->foto)
                        <img src="{{ asset('storage/inspections/'.$inspection->foto) }}" width="100">
                    @endif
                </td>

                <td>
                    @if($inspection->closeout_photo)
                        <img src="{{ asset('storage/inspections/'.$inspection->closeout_photo) }}" width="100">
                    @endif
                </td>

                <td>{{ $inspection->corrective_action }}</td>

                <td>{{ $inspection->closed_date }}</td>

                <td>

                    @if($inspection->status == 'Close')

                        <span style="color:green;font-weight:bold;">
                            Close
                        </span>

                    @elseif($inspection->due_date && strtotime($inspection->due_date) < strtotime(date('Y-m-d')))

                        <span style="color:red;font-weight:bold;">
                            Overdue
                        </span>

                    @else

                        <span style="color:orange;font-weight:bold;">
                            Open
                        </span>

                    @endif

                </td>

                <td>

                    <a href="{{ route('inspections.edit', $inspection->id) }}">
                        Edit
                    </a>

                    <br><br>

                    @if($inspection->status == 'Open')

                        <a href="{{ route('inspections.close.form', $inspection->id) }}">
                            Close Out
                        </a>

                    @else

                        <span style="color:green;font-weight:bold;">
                            Closed
                        </span>

                    @endif

                    <br><br>

                    <form action="{{ route('inspections.destroy', $inspection->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </table>

    </div>

</x-app-layout>
