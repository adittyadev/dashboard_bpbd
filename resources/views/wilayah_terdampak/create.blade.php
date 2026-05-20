@extends('adminlte::page')

@section('title', 'Tambah Wilayah Terdampak')

@section('content_header')
    <h1>Tambah Wilayah Terdampak</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('wilayah-terdampak.store') }}"
            method="POST"
            id="formSimpan">

            @csrf

            <div class="form-group">

                <label>Ancaman</label>

                <select name="ancaman_id"
                    class="form-control"
                    required>

                    <option value="">-- Pilih Ancaman --</option>

                    @foreach($ancamans as $ancaman)

                        <option value="{{ $ancaman->id }}">
                            {{ $ancaman->nama_ancaman }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group">

                <label>Nama Wilayah</label>

                <input type="text"
                    name="nama_wilayah"
                    class="form-control"
                    required>

            </div>

            <div class="row">

                <div class="col-md-6">

                    <div class="form-group">
                        <label>Jumlah Penduduk</label>
                        <input type="number"
                            name="jumlah_penduduk"
                            class="form-control"
                            value="0">
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="form-group">
                        <label>Mengungsi</label>
                        <input type="number"
                            name="mengungsi"
                            class="form-control"
                            value="0">
                    </div>

                </div>

            </div>

            <div class="row">

                <div class="col-md-4">

                    <div class="form-group">
                        <label>Meninggal</label>
                        <input type="number"
                            name="meninggal"
                            class="form-control"
                            value="0">
                    </div>

                </div>

                <div class="col-md-4">

                    <div class="form-group">
                        <label>Hilang</label>
                        <input type="number"
                            name="hilang"
                            class="form-control"
                            value="0">
                    </div>

                </div>

                <div class="col-md-4">

                    <div class="form-group">
                        <label>WNA Terdampak</label>
                        <input type="number"
                            name="wna_terdampak"
                            class="form-control"
                            value="0">
                    </div>

                </div>

            </div>

            <div class="row">

                <div class="col-md-4">

                    <div class="form-group">
                        <label>Luka Berat</label>
                        <input type="number"
                            name="luka_berat"
                            class="form-control"
                            value="0">
                    </div>

                </div>

                <div class="col-md-4">

                    <div class="form-group">
                        <label>Luka Sedang</label>
                        <input type="number"
                            name="luka_sedang"
                            class="form-control"
                            value="0">
                    </div>

                </div>

                <div class="col-md-4">

                    <div class="form-group">
                        <label>Luka Ringan</label>
                        <input type="number"
                            name="luka_ringan"
                            class="form-control"
                            value="0">
                    </div>

                </div>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Simpan

            </button>

            <a href="{{ route('wilayah-terdampak.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    $('#formSimpan').submit(function(e){

        e.preventDefault();

        let form = this;

        Swal.fire({
            title: 'Simpan Data?',
            text: 'Data wilayah terdampak akan disimpan',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if(result.isConfirmed){
                form.submit();
            }

        });

    });

</script>

@stop