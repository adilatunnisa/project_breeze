<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f3e8ff, #ede9fe);
            color: #1f2937;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .card {
            background-color: #ffffff;
            border: none;
            border-radius: 20px;
            padding: 25px;
            max-width: 850px;
            margin: auto;
            box-shadow: 0 4px 20px rgba(124, 58, 237, 0.25);
        }

        .card-header {
            background: linear-gradient(90deg, #7c3aed, #a78bfa);
            color: #fff;
            font-size: 1.6rem;
            font-weight: 600;
            border-radius: 15px 15px 0 0;
            padding: 15px;
            letter-spacing: 0.5px;
        }

        .table {
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
        }

        .table th {
            background-color: #ede9fe;
            color: #4c1d95;
            width: 250px;
            font-weight: 600;
            border: none;
            vertical-align: middle;
        }

        .table td {
            background-color: #f9fafb;
            color: #1f2937;
            font-weight: 500;
            border: none;
            vertical-align: middle;
        }

        .badge {
            font-size: 14px;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
        }

        .bg-success {
            background-color: #16a34a !important;
        }

        .bg-danger {
            background-color: #dc2626 !important;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #7c3aed, #a78bfa);
            border: none;
            padding: 10px 25px;
            border-radius: 60px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: #fff;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #6d28d9, #8b5cf6);
            box-shadow: 0 0 12px rgba(124, 58, 237, 0.5);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card shadow-lg">
        <div class="card-header text-center">
            <h3 class="mb-0">👩‍🎓 Detail Student</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <tr>
                    <th>No</th>
                    <td>{{ $student->id }}</td>
                </tr>
                <tr>
                    <th>NISN</th>
                    <td>{{ $student->nisn }}</td>
                </tr>
                <tr>
                    <th>Nama Lengkap</th>
                    <td>{{ $student->nama_lengkap }}</td>
                </tr>
                <tr>
                    <th>Tempat Lahir</th>
                    <td>{{ $student->tempat_lahir }}</td>
                </tr>
                <tr>
                    <th>Tanggal Lahir</th>
                    <td>{{ $student->tanggal_lahir }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $student->alamat }}</td>
                </tr>
                <tr>
                    <th>Jurusan</th>
                    <td>{{ $student->jurusan }}</td>
                </tr>
                <tr>
                    <th>Angkatan</th>
                    <td>{{ $student->angkatan }}</td>
                </tr>
                <tr>
                    <th>No HP</th>
                    <td>{{ $student->no_hp }}</td>
                </tr>
                <tr>
                    <th>Added By</th>
                    <td>{{ $student->added_by }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <span class="badge {{ $student->is_active ? 'bg-success' : 'bg-danger' }}">
                            {{ $student->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </td>
                </tr>
            </table>

            <div class="text-center">
                <a href="{{ route('students.index') }}" class="btn btn-secondary mt-4">⬅ Kembali ke Daftar Siswa</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
