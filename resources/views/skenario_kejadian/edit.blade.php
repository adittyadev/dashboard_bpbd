@extends('adminlte::page')

@section('title', 'Edit Skenario Kejadian')

@section('content_header')
    <h1>Edit Skenario Kejadian</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('skenario-kejadian.update', $skenarioKejadian->id) }}"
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
                            {{ $skenarioKejadian->ancaman_id == $ancaman->id ? 'selected' : '' }}>

                            {{ $ancaman->nama_ancaman }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group">
                <label>Waktu Kejadian</label>
                <input type="text"
                    name="waktu_kejadian"
                    class="form-control"
                    value="{{ $skenarioKejadian->waktu_kejadian }}">
            </div>

            <div class="form-group">
                <label>Lokasi</label>
                <textarea name="lokasi"
                    class="form-control">{{ $skenarioKejadian->lokasi }}</textarea>
            </div>

            <div class="form-group">
                <label>Pemicu</label>
                <textarea name="pemicu"
                    class="form-control">{{ $skenarioKejadian->pemicu }}</textarea>
            </div>

            <div class="form-group">
                <label>Jarak</label>
                <input type="text"
                    name="jarak"
                    class="form-control"
                    value="{{ $skenarioKejadian->jarak }}">
            </div>

            <div class="form-group">
                <label>Gelombang Pertama</label>
                <textarea name="gelombang_pertama"
                    class="form-control">{{ $skenarioKejadian->gelombang_pertama }}</textarea>
            </div>

            <div class="form-group">
                <label>Gelombang Lanjutan</label>
                <textarea name="gelombang_lanjutan"
                    class="form-control">{{ $skenarioKejadian->gelombang_lanjutan }}</textarea>
            </div>

            <div class="form-group">
                <label>Landaan Tsunami</label>
                <input type="text"
                    name="landaan_tsunami"
                    class="form-control"
                    value="{{ $skenarioKejadian->landaan_tsunami }}">
            </div>

            <div class="form-group">
                <label>Durasi</label>
                <input type="text"
                    name="durasi"
                    class="form-control"
                    value="{{ $skenarioKejadian->durasi }}">
            </div>

            <div class="form-group">
                <label>Peringatan Dini</label>
                <textarea name="peringatan_dini"
                    class="form-control">{{ $skenarioKejadian->peringatan_dini }}</textarea>
            </div>

            <div class="form-group">
                <label>Cakupan Wilayah</label>
                <textarea name="cakupan_wilayah"
                    class="form-control">{{ $skenarioKejadian->cakupan_wilayah }}</textarea>
            </div>

            <div class="form-group">
                <label>Video URL</label>
                <input type="text"
                    name="video_url"
                    class="form-control"
                    value="{{ $skenarioKejadian->video_url }}">
            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Update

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

    $('#formEdit').submit(function(e){

        e.preventDefault();

        let form = this;

        Swal.fire({
            title: 'Update Data?',
            text: 'Data skenario kejadian akan diupdate',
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