<!DOCTYPE html>
<html>

<head>
    <title>Export Data</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
    </style>
</head>

<body>
    @if (isset($dataList[0]['status']))
        <h1>Data Peserta</h1>
        <h2>Event {{ $event['title'] }}</h2>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peserta</th>
                    <th>NIK</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Kupon</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                {{-- Format jika data memiliki field `status` --}}
                @foreach ($dataList as $index => $reg)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $reg['participant']['fullname'] }}</td>
                        <td>{{ $reg['participant']['nik'] }}</td>
                        <td>{{ $reg['participant']['phone_number'] }}</td>
                        <td>{{ $reg['participant']['address'] }}</td>
                        <td>{{ $reg['coupon_code'] }}</td>
                        <td>{{ $reg['status'] }}</td>
                    </tr>
                @endforeach

            </tbody>
        </table>
    @else
        <h1>Data Pemenang</h1>
        <h2>Event {{ $event['title'] }}</h2>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peserta</th>
                    <th>NIK</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Kupon</th>
                    <th>Hadiah</th>
                </tr>
            </thead>
            <tbody>
                {{-- Format jika data tidak memiliki field `status` --}}
                @foreach ($dataList as $index => $reg)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $reg['fullname'] }}</td>
                        <td>{{ $reg['nik'] }}</td>
                        <td>{{ $reg['phone_number'] }}</td>
                        <td>{{ $reg['address'] }}</td>
                        <td>{{ $reg['coupon_code'] }}</td>
                        <td>{{ $reg['prize_name'] ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</body>

</html>
