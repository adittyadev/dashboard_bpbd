@extends('adminlte::page')

@section('title', 'Tambah Posko Komando')

@section('content_header')
    <h1>Tambah Posko Komando</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('posko-komando.store') }}"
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

                <label>Nama Posko</label>

                <input type="text"
                    name="nama_posko"
                    class="form-control"
                    required>

            </div>

            <div class="form-group">

                <label>Jenis Posko</label>

                <input type="text"
                    name="jenis_posko"
                    class="form-control"
                    placeholder="Contoh: Posko Utama">

            </div>

            <div class="row">

                <div class="col-md-6">

                    <div class="form-group">

                        <label>Latitude</label>

                        <input type="text"
                            name="latitude"
                            class="form-control">

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="form-group">

                        <label>Longitude</label>

                        <input type="text"
                            name="longitude"
                            class="form-control">

                    </div>

                </div>

            </div>

            <div class="form-group">

                <label>Alamat</label>

                <textarea name="alamat"
                    class="form-control"
                    rows="4"></textarea>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Simpan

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

    $('#formSimpan').submit(function(e){

        e.preventDefault();

        let form = this;

        Swal.fire({
            title: 'Simpan Data?',
            text: 'Data posko komando akan disimpan',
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