@extends('adminlte::page')

@section('title', 'Edit Album Peta')

@section('content_header')
    <h1>Edit Album Peta</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('album-peta.update', $albumPeta->id) }}"
            method="POST"
            enctype="multipart/form-data"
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
                            {{ $albumPeta->ancaman_id == $ancaman->id ? 'selected' : '' }}>

                            {{ $ancaman->nama_ancaman }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group">

                <label>Judul Peta</label>

                <input type="text"
                    name="judul_peta"
                    class="form-control"
                    value="{{ $albumPeta->judul_peta }}"
                    required>

            </div>

            <div class="form-group">

                <label>Gambar Saat Ini</label>
                <br>

                @if($albumPeta->gambar)

                    <img src="{{ asset('storage/' . $albumPeta->gambar) }}"
                        width="150"
                        class="img-thumbnail mb-2">

                @endif

            </div>

            <div class="form-group">

                <label>Upload Gambar Baru</label>

                <input type="file"
                    name="gambar"
                    class="form-control"
                    accept="image/*">

            </div>

            <div class="form-group">

                <label>Deskripsi</label>

                <textarea name="deskripsi"
                    class="form-control"
                    rows="4">{{ $albumPeta->deskripsi }}</textarea>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Update

            </button>

            <a href="{{ route('album-peta.index') }}"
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
            text: 'Data album peta akan diupdate',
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