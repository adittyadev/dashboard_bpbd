@extends('adminlte::page')

@section('title', 'Tambah Dokumen')

@section('content_header')
    <h1>Tambah Dokumen</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('dokumen.store') }}"
            method="POST"
            enctype="multipart/form-data"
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

                <label>Judul Dokumen</label>

                <input type="text"
                    name="judul"
                    class="form-control">

            </div>

            <div class="form-group">

                <label>Jenis Dokumen</label>

                <input type="text"
                    name="jenis_dokumen"
                    class="form-control">

            </div>

            <div class="form-group">

                <label>File Dokumen</label>

                <input type="file"
                    name="file_dokumen"
                    class="form-control">

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Simpan

            </button>

            <a href="{{ route('dokumen.index') }}"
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
            text: 'Data dokumen akan disimpan',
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