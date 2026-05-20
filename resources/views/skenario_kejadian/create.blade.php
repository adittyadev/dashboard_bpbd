@extends('adminlte::page')

@section('title', 'Tambah Skenario Kejadian')

@section('content_header')
    <h1>Tambah Skenario Kejadian</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('skenario-kejadian.store') }}"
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
                <label>Waktu Kejadian</label>
                <input type="text"
                    name="waktu_kejadian"
                    class="form-control">
            </div>

            <div class="form-group">
                <label>Lokasi</label>
                <textarea name="lokasi"
                    class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label>Pemicu</label>
                <textarea name="pemicu"
                    class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label>Jarak</label>
                <input type="text"
                    name="jarak"
                    class="form-control">
            </div>

            <div class="form-group">
                <label>Gelombang Pertama</label>
                <textarea name="gelombang_pertama"
                    class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label>Gelombang Lanjutan</label>
                <textarea name="gelombang_lanjutan"
                    class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label>Landaan Tsunami</label>
                <input type="text"
                    name="landaan_tsunami"
                    class="form-control">
            </div>

            <div class="form-group">
                <label>Durasi</label>
                <input type="text"
                    name="durasi"
                    class="form-control">
            </div>

            <div class="form-group">
                <label>Peringatan Dini</label>
                <textarea name="peringatan_dini"
                    class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label>Cakupan Wilayah</label>
                <textarea name="cakupan_wilayah"
                    class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label>Video URL</label>
                <input type="text"
                    name="video_url"
                    class="form-control">
            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Simpan

            </button>

            <a href="{{ route('skenario-kejadian.index') }}"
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
            text: 'Data skenario kejadian akan disimpan',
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