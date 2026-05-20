@extends('adminlte::page')

@section('title', 'Tambah Jaringan Komunikasi')

@section('content_header')
    <h1>Tambah Jaringan Komunikasi</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('jaringan_komunikasi.store') }}"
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

                <label>Nama Instansi</label>

                <input type="text"
                    name="nama_instansi"
                    class="form-control"
                    required>

            </div>

            <div class="form-group">

                <label>Jenis Komunikasi</label>

                <input type="text"
                    name="jenis_komunikasi"
                    class="form-control"
                    required>

            </div>

            <div class="form-group">

                <label>Frekuensi</label>

                <input type="text"
                    name="frekuensi"
                    class="form-control">

            </div>

            <div class="form-group">

                <label>Kontak</label>

                <input type="text"
                    name="kontak"
                    class="form-control">

            </div>

            <div class="form-group">

                <label>Keterangan</label>

                <textarea name="keterangan"
                    class="form-control"
                    rows="4"></textarea>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Simpan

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

    $('#formSimpan').submit(function(e){

        e.preventDefault();

        let form = this;

        Swal.fire({
            title: 'Simpan Data?',
            text: 'Data jaringan komunikasi akan disimpan',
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