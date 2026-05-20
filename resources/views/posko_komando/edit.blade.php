@extends('adminlte::page')

@section('title', 'Edit Posko Komando')

@section('content_header')
    <h1>Edit Posko Komando</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('posko-komando.update', $poskoKomando->id) }}"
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
                            {{ $poskoKomando->ancaman_id == $ancaman->id ? 'selected' : '' }}>

                            {{ $ancaman->nama_ancaman }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group">

                <label>Nama Posko</label>

                <input type="text"
                    name="nama_posko"
                    class="form-control"
                    value="{{ $poskoKomando->nama_posko }}"
                    required>

            </div>

            <div class="form-group">

                <label>Jenis Posko</label>

                <input type="text"
                    name="jenis_posko"
                    class="form-control"
                    value="{{ $poskoKomando->jenis_posko }}">

            </div>

            <div class="row">

                <div class="col-md-6">

                    <div class="form-group">

                        <label>Latitude</label>

                        <input type="text"
                            name="latitude"
                            class="form-control"
                            value="{{ $poskoKomando->latitude }}">

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="form-group">

                        <label>Longitude</label>

                        <input type="text"
                            name="longitude"
                            class="form-control"
                            value="{{ $poskoKomando->longitude }}">

                    </div>

                </div>

            </div>

            <div class="form-group">

                <label>Alamat</label>

                <textarea name="alamat"
                    class="form-control"
                    rows="4">{{ $poskoKomando->alamat }}</textarea>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Update

            </button>

            <a href="{{ route('posko-komando.index') }}"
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
            text: 'Data posko komando akan diupdate',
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