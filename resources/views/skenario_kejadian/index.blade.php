@extends('adminlte::page')

@section('title', 'Data Skenario Kejadian')

@section('content_header')
    <h1>Data Skenario Kejadian</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">

        <a href="{{ route('skenario-kejadian.create') }}"
            class="btn btn-primary">

            <i class="fas fa-plus"></i> Tambah Data

        </a>

    </div>

    <div class="card-body">

        <table id="tableSkenario"
            class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Ancaman</th>
                    <th>Waktu</th>
                    <th>Lokasi</th>
                    <th>Pemicu</th>
                    <th>Landaan Tsunami</th>
                    <th>Durasi</th>
                    <th>Video</th>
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

                        <td>{{ $item->waktu_kejadian }}</td>

                        <td>{{ $item->lokasi }}</td>

                        <td>{{ $item->pemicu }}</td>

                        <td>{{ $item->landaan_tsunami }}</td>

                        <td>{{ $item->durasi }}</td>

                        <td>

                            @if($item->video_url)

                                <a href="{{ $item->video_url }}"
                                    target="_blank"
                                    class="btn btn-info btn-sm">

                                    <i class="fas fa-video"></i>

                                </a>

                            @else

                                <span class="badge badge-secondary">
                                    Tidak Ada
                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('skenario-kejadian.edit', $item->id) }}"
                                class="btn btn-warning btn-sm">

                                <i class="fas fa-edit"></i>

                            </a>

                            <form action="{{ route('skenario-kejadian.destroy', $item->id) }}"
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

    $(document).ready(function(){

        $('#tableSkenario').DataTable();

        $('.formDelete').submit(function(e){

            e.preventDefault();

            let form = this;

            Swal.fire({
                title: 'Yakin?',
                text: 'Data akan dihapus!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {

                if(result.isConfirmed){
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