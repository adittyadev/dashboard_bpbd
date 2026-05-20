@extends('adminlte::page')

@section('title', 'Edit Wilayah Terdampak')

@section('content_header')
    <h1>Edit Wilayah Terdampak</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('wilayah-terdampak.update', $wilayahTerdampak->id) }}"
            method="POST"
            id="formEdit">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label>Ancaman</label>

                <select name="ancaman_id"
                    class="form-control"
                    required>

                    @foreach($ancamans as $ancaman)

                        <option value="{{ $ancaman->id }}"
                            {{ $wilayahTerdampak->ancaman_id == $ancaman->id ? 'selected' : '' }}>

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
                    value="{{ $wilayahTerdampak->nama_wilayah }}"
                    required>

            </div>

            <div class="row">

                <div class="col-md-6">

                    <div class="form-group">
                        <label>Jumlah Penduduk</label>
                        <input type="number"
                            name="jumlah_penduduk"
                            class="form-control"
                            value="{{ $wilayahTerdampak->jumlah_penduduk }}">
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="form-group">
                        <label>Mengungsi</label>
                        <input type="number"
                            name="mengungsi"
                            class="form-control"
                            value="{{ $wilayahTerdampak->mengungsi }}">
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
                            value="{{ $wilayahTerdampak->meninggal }}">
                    </div>

                </div>

                <div class="col-md-4">

                    <div class="form-group">
                        <label>Hilang</label>
                        <input type="number"
                            name="hilang"
                            class="form-control"
                            value="{{ $wilayahTerdampak->hilang }}">
                    </div>

                </div>

                <div class="col-md-4">

                    <div class="form-group">
                        <label>WNA Terdampak</label>
                        <input type="number"
                            name="wna_terdampak"
                            class="form-control"
                            value="{{ $wilayahTerdampak->wna_terdampak }}">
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
                            value="{{ $wilayahTerdampak->luka_berat }}">
                    </div>

                </div>

                <div class="col-md-4">

                    <div class="form-group">
                        <label>Luka Sedang</label>
                        <input type="number"
                            name="luka_sedang"
                            class="form-control"
                            value="{{ $wilayahTerdampak->luka_sedang }}">
                    </div>

                </div>

                <div class="col-md-4">

                    <div class="form-group">
                        <label>Luka Ringan</label>
                        <input type="number"
                            name="luka_ringan"
                            class="form-control"
                            value="{{ $wilayahTerdampak->luka_ringan }}">
                    </div>

                </div>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Update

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

    $('#formEdit').submit(function(e){

        e.preventDefault();

        let form = this;

        Swal.fire({
            title: 'Update Data?',
            text: 'Data wilayah terdampak akan diupdate',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Update',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if(result.isConfirmed){
                form.submit();
            }

        });

    });

</script>

@stop