@extends('adminlte::page')

@section('title', 'Tambah Titik Evakuasi')

@section('content_header')
    <h1>Tambah Titik Evakuasi</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('titik-evakuasi.store') }}"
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

                <label>Nama Tempat</label>

                <input type="text"
                    name="nama_tempat"
                    class="form-control"
                    required>

            </div>

            <div class="form-group">

                <label>Kapasitas</label>

                <input type="number"
                    name="kapasitas"
                    class="form-control"
                    value="0">

            </div>

            <div class="form-group">

                <label>Latitude</label>

                <input type="text"
                    name="latitude"
                    class="form-control">

            </div>

            <div class="form-group">

                <label>Longitude</label>

                <input type="text"
                    name="longitude"
                    class="form-control">

            </div>

            <div class="form-group">

                <label>Alamat</label>

                <textarea name="alamat"
                    class="form-control"
                    rows="4"></textarea>

            </div>

            <div class="form-group">

                <label>Status</label>

                <select name="status"
                    class="form-control">

                    <option value="aktif">Aktif</option>
                    <option value="tidak_aktif">Tidak Aktif</option>

                </select>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Simpan

            </button>

            <a href="{{ route('titik-evakuasi.index') }}"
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
            text: 'Data titik evakuasi akan disimpan',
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