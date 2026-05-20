@extends('adminlte::page')

@section('title', 'Edit Dokumen')

@section('content_header')
    <h1>Edit Dokumen</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('dokumen.update', $dokumen->id) }}"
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
                            {{ $dokumen->ancaman_id == $ancaman->id ? 'selected' : '' }}>

                            {{ $ancaman->nama_ancaman }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group">

                <label>Judul Dokumen</label>

                <input type="text"
                    name="judul"
                    class="form-control"
                    value="{{ $dokumen->judul }}">

            </div>

            <div class="form-group">

                <label>Jenis Dokumen</label>

                <input type="text"
                    name="jenis_dokumen"
                    class="form-control"
                    value="{{ $dokumen->jenis_dokumen }}">

            </div>

            <div class="form-group">

                <label>File Dokumen</label>

                <input type="file"
                    name="file_dokumen"
                    class="form-control">

            </div>

            @if($dokumen->file_dokumen)

                <div class="mb-3">

                    <a href="{{ asset('uploads/dokumen/' . $dokumen->file_dokumen) }}"
                        target="_blank"
                        class="btn btn-info btn-sm">

                        <i class="fas fa-file"></i> File Saat Ini

                    </a>

                </div>

            @endif

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Update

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

    $('#formEdit').submit(function(e){

        e.preventDefault();

        let form = this;

        Swal.fire({
            title: 'Update Data?',
            text: 'Data dokumen akan diupdate',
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