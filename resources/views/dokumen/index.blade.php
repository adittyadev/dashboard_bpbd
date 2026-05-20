@extends('adminlte::page')

@section('title', 'Data Dokumen')

@section('content_header')
    <h1>Data Dokumen</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">

        <a href="{{ route('dokumen.create') }}"
            class="btn btn-primary">

            <i class="fas fa-plus"></i> Tambah Dokumen

        </a>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        <table id="tableDokumen"
            class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th width="5%">No</th>
                    <th>Ancaman</th>
                    <th>Judul</th>
                    <th>Jenis Dokumen</th>
                    <th>File</th>
                    <th width="15%">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($data as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $item->ancaman->nama_ancaman ?? '-' }}
                        </td>

                        <td>{{ $item->judul }}</td>

                        <td>{{ $item->jenis_dokumen }}</td>

                        <td>

                            @if($item->file_dokumen)

                                <a href="{{ asset('uploads/dokumen/' . $item->file_dokumen) }}"
                                    target="_blank"
                                    class="btn btn-info btn-sm">

                                    <i class="fas fa-file"></i> Lihat

                                </a>

                            @else

                                <span class="badge badge-secondary">
                                    Tidak Ada File
                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('dokumen.edit', $item->id) }}"
                                class="btn btn-warning btn-sm">

                                <i class="fas fa-edit"></i>

                            </a>

                            <form action="{{ route('dokumen.destroy', $item->id) }}"
                                method="POST"
                                class="d-inline formDelete">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="btn btn-danger btn-sm">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@stop

@section('css')

<link rel="stylesheet"
    href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">

@stop

@section('js')

<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    $(document).ready(function () {

        $('#tableDokumen').DataTable();

        $('.formDelete').submit(function(e) {

            e.preventDefault();

            let form = this;

            Swal.fire({
                title: 'Yakin?',
                text: "Data dokumen akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });

        });

    });

</script>

@if(session('success'))

<script>

    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('success') }}',
        timer: 2500,
        showConfirmButton: false
    });

</script>

@endif

@stop