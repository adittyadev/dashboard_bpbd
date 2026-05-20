@extends('adminlte::page')

@section('title', 'Data Ancaman')

@section('content_header')
    <h1>Data Ancaman</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">

        <a href="{{ route('ancaman.create') }}"
            class="btn btn-primary">

            <i class="fas fa-plus"></i> Tambah Data

        </a>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        <table id="tableAncaman"
            class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th width="5%">No</th>
                    <th>Bencana</th>
                    <th>Nama Ancaman</th>
                    <th>Magnitudo</th>
                    <th>Tinggi Gelombang</th>
                    <th>Penduduk</th>
                    <th>Korban</th>
                    <th>Pengungsi</th>
                    <th>Status</th>
                    <th width="15%">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($ancamans as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $item->bencana->nama_bencana ?? '-' }}
                        </td>

                        <td>{{ $item->nama_ancaman }}</td>

                        <td>{{ $item->magnitudo }}</td>

                        <td>{{ $item->tinggi_gelombang }}</td>

                        <td>
                            {{ number_format($item->penduduk_terdampak) }}
                        </td>

                        <td>
                            {{ number_format($item->korban_jiwa) }}
                        </td>

                        <td>
                            {{ number_format($item->pengungsi) }}
                        </td>

                        <td>

                            @php

                                $badge = match($item->status) {
                                    'normal' => 'success',
                                    'siaga' => 'warning',
                                    'awas' => 'danger',
                                    'darurat' => 'dark',
                                    default => 'secondary'
                                };

                            @endphp

                            <span class="badge badge-{{ $badge }}">
                                {{ strtoupper($item->status) }}
                            </span>

                        </td>

                        <td>

                            <a href="{{ route('ancaman.edit', $item->id) }}"
                                class="btn btn-warning btn-sm">

                                <i class="fas fa-edit"></i>

                            </a>

                            <form action="{{ route('ancaman.destroy', $item->id) }}"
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

        $('#tableAncaman').DataTable();

        $('.formDelete').submit(function(e) {

            e.preventDefault();

            let form = this;

            Swal.fire({
                title: 'Yakin?',
                text: "Data akan dihapus!",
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

@stop