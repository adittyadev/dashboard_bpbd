@extends('adminlte::page')

@section('title', 'Data Logistik')

@section('content_header')
    <h1>Data Logistik</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">

        <a href="{{ route('logistik.create') }}"
            class="btn btn-primary">

            <i class="fas fa-plus"></i> Tambah Logistik

        </a>

    </div>

    <div class="card-body">

        <table id="tableLogistik"
            class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th width="5%">No</th>
                    <th>Ancaman</th>
                    <th>Nama Logistik</th>
                    <th>Jumlah</th>
                    <th>Satuan</th>
                    <th>Status</th>
                    <th>Persentase</th>
                    <th width="15%">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($logistiks as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $item->ancaman->nama_ancaman ?? '-' }}
                        </td>

                        <td>{{ $item->nama_logistik }}</td>

                        <td>{{ number_format($item->jumlah) }}</td>

                        <td>{{ $item->satuan }}</td>

                        <td>

                            @php

                                $badge = match($item->status_ketersediaan) {
                                    'aman' => 'success',
                                    'menipis' => 'warning',
                                    'habis' => 'danger',
                                    default => 'secondary'
                                };

                            @endphp

                            <span class="badge badge-{{ $badge }}">
                                {{ strtoupper($item->status_ketersediaan) }}
                            </span>

                        </td>

                        <td width="20%">

                            <div class="progress">

                                <div class="progress-bar
                                    {{ $item->persentase <= 25 ? 'bg-danger' : '' }}
                                    {{ $item->persentase > 25 && $item->persentase <= 60 ? 'bg-warning' : '' }}
                                    {{ $item->persentase > 60 ? 'bg-success' : '' }}"
                                    role="progressbar"
                                    style="width: {{ $item->persentase }}%">

                                    {{ $item->persentase }}%

                                </div>

                            </div>

                        </td>

                        <td>

                            <a href="{{ route('logistik.edit', $item->id) }}"
                                class="btn btn-warning btn-sm">

                                <i class="fas fa-edit"></i>

                            </a>

                            <form action="{{ route('logistik.destroy', $item->id) }}"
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

        $('#tableLogistik').DataTable();

        $('.formDelete').submit(function(e){

            e.preventDefault();

            let form = this;

            Swal.fire({
                title: 'Yakin?',
                text: 'Data logistik akan dihapus!',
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