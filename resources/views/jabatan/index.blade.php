@extends('adminlte::page')

@section('title', 'Data Jabatan')

@section('content_header')
<h1 class="m-0 text-dark">Data Jabatan</h1>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><strong>Table Data Jabatan</strong></h2>
                <a href="{{ route('jabatan.create') }}" class="btn btn-primary btn-md float-right"> Tambah Jabatan</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="jabatanTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>NO.</th>
                                <th>NAMA JABATAN</th>
                                <th>GAPOK JABATAN</th>
                                <th>TUNJANGAN JABATAN</th>
                                <th>UANG MAKAN PERHARI</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $no = 1;
                            @endphp
                            @foreach ($jabatan as $jab)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $jab->nama_jabatan }}</td>
                                <td>Rp {{ number_format($jab->gapok_jabatan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($jab->tunjangan_jabatan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($jab->uang_makan_perhari, 0, ',', '.') }}</td>
                                <td class="text-center">
                                <form action="{{ route('jabatan.destroy', $jab->id) }}" method="post" class="d-inline form-delete">
                                    @method('DELETE')
                                    @csrf
                                    <a href="{{ route('jabatan.edit', $jab->id) }}" class="btn btn-md btn-warning">EDIT</a>
                                    <button type="submit" class="btn btn-md btn-danger btn-delete">HAPUS</button>
                                </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
            <a href="{{ route('print.jabatan') }}" class="btn btn-success btn-md"> Print Jabatan</a>
            <a href="{{ route('grafik.jabatan') }}" class="btn btn-danger btn-md"> Grafik Jabatan</a>
            <a href="{{ route('export.excel') }}" class="btn btn-info btn-md"> Export Excel</a>
        </div>

        </div>
    </div>
</div>
@stop

@section('js')
<script>
    $(function () {
        $("#jabatanTable").DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "pageLength": 10,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.19/i18n/Indonesian.json"
            },
            "order": [[0, "asc"]]
        });

        $('.btn-delete').on('click', function (e) {
            e.preventDefault();
            var form = $(this).closest('form');

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data ini akan dihapus dan tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@stop
