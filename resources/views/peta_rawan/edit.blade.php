@extends('adminlte::page')

@section('title', 'Edit Peta Rawan')

@section('content_header')
    <h1>Edit Peta Rawan</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('peta-rawan.update', $petaRawan->id) }}"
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
                            {{ $petaRawan->ancaman_id == $ancaman->id ? 'selected' : '' }}>

                            {{ $ancaman->nama_ancaman }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group">

                <label>Nama Lokasi</label>

                <input type="text"
                    name="nama_lokasi"
                    class="form-control"
                    value="{{ $petaRawan->nama_lokasi }}"
                    required>

            </div>

            <div class="form-group">

                <label>Latitude</label>

                <input type="text"
                    name="latitude"
                    class="form-control"
                    value="{{ $petaRawan->latitude }}"
                    required>

            </div>

            <div class="form-group">

                <label>Longitude</label>

                <input type="text"
                    name="longitude"
                    class="form-control"
                    value="{{ $petaRawan->longitude }}"
                    required>

            </div>

            <div class="form-group">

                <label>Level Risiko</label>

                <select name="level_risiko"
                    class="form-control"
                    required>

                    <option value="rendah"
                        {{ $petaRawan->level_risiko == 'rendah' ? 'selected' : '' }}>
                        Rendah
                    </option>

                    <option value="sedang"
                        {{ $petaRawan->level_risiko == 'sedang' ? 'selected' : '' }}>
                        Sedang
                    </option>

                    <option value="tinggi"
                        {{ $petaRawan->level_risiko == 'tinggi' ? 'selected' : '' }}>
                        Tinggi
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>Warna Marker</label>

                <input type="color"
                    name="warna_marker"
                    class="form-control"
                    value="{{ $petaRawan->warna_marker }}">

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Update

            </button>

            <a href="{{ route('peta-rawan.index') }}"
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
            text: 'Data peta rawan akan diupdate',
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