@extends('adminlte::page')

@section('title', 'Edit Titik Evakuasi')

@section('content_header')
    <h1>Edit Titik Evakuasi</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('titik-evakuasi.update', $titikEvakuasi->id) }}"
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
                            {{ $titikEvakuasi->ancaman_id == $ancaman->id ? 'selected' : '' }}>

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
                    value="{{ $titikEvakuasi->nama_tempat }}"
                    required>

            </div>

            <div class="form-group">

                <label>Kapasitas</label>

                <input type="number"
                    name="kapasitas"
                    class="form-control"
                    value="{{ $titikEvakuasi->kapasitas }}">

            </div>

            <div class="form-group">

                <label>Latitude</label>

                <input type="text"
                    name="latitude"
                    class="form-control"
                    value="{{ $titikEvakuasi->latitude }}">

            </div>

            <div class="form-group">

                <label>Longitude</label>

                <input type="text"
                    name="longitude"
                    class="form-control"
                    value="{{ $titikEvakuasi->longitude }}">

            </div>

            <div class="form-group">

                <label>Alamat</label>

                <textarea name="alamat"
                    class="form-control"
                    rows="4">{{ $titikEvakuasi->alamat }}</textarea>

            </div>

            <div class="form-group">

                <label>Status</label>

                <select name="status"
                    class="form-control">

                    <option value="aktif"
                        {{ $titikEvakuasi->status == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="tidak_aktif"
                        {{ $titikEvakuasi->status == 'tidak_aktif' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>

                </select>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Update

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

    $('#formEdit').submit(function(e){

        e.preventDefault();

        let form = this;

        Swal.fire({
            title: 'Update Data?',
            text: 'Data titik evakuasi akan diupdate',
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