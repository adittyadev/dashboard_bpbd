@extends('adminlte::page')

@section('title', 'Edit Jaringan Komunikasi')

@section('content_header')
    <h1>Edit Jaringan Komunikasi</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('jaringan_komunikasi.update', $jaringanKomunikasi->id) }}"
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
                            {{ $jaringanKomunikasi->ancaman_id == $ancaman->id ? 'selected' : '' }}>

                            {{ $ancaman->nama_ancaman }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group">

                <label>Nama Instansi</label>

                <input type="text"
                    name="nama_instansi"
                    class="form-control"
                    value="{{ $jaringanKomunikasi->nama_instansi }}"
                    required>

            </div>

            <div class="form-group">

                <label>Jenis Komunikasi</label>

                <input type="text"
                    name="jenis_komunikasi"
                    class="form-control"
                    value="{{ $jaringanKomunikasi->jenis_komunikasi }}"
                    required>

            </div>

            <div class="form-group">

                <label>Frekuensi</label>

                <input type="text"
                    name="frekuensi"
                    class="form-control"
                    value="{{ $jaringanKomunikasi->frekuensi }}">

            </div>

            <div class="form-group">

                <label>Kontak</label>

                <input type="text"
                    name="kontak"
                    class="form-control"
                    value="{{ $jaringanKomunikasi->kontak }}">

            </div>

            <div class="form-group">

                <label>Keterangan</label>

                <textarea name="keterangan"
                    class="form-control"
                    rows="4">{{ $jaringanKomunikasi->keterangan }}</textarea>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Update

            </button>

            <a href="{{ route('jaringan_komunikasi.index') }}"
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
            text: 'Data jaringan komunikasi akan diupdate',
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