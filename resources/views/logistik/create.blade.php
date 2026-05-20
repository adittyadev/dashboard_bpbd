@extends('adminlte::page')

@section('title', 'Tambah Logistik')

@section('content_header')
    <h1>Tambah Logistik</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('logistik.store') }}"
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

                <label>Nama Logistik</label>

                <input type="text"
                    name="nama_logistik"
                    class="form-control"
                    required>

            </div>

            <div class="form-group">

                <label>Jumlah</label>

                <input type="number"
                    name="jumlah"
                    class="form-control"
                    value="0">

            </div>

            <div class="form-group">

                <label>Satuan</label>

                <input type="text"
                    name="satuan"
                    class="form-control">

            </div>

            <div class="form-group">

                <label>Status Ketersediaan</label>

                <select name="status_ketersediaan"
                    class="form-control">

                    <option value="aman">Aman</option>
                    <option value="menipis">Menipis</option>
                    <option value="habis">Habis</option>

                </select>

            </div>

            <div class="form-group">

                <label>Persentase (%)</label>

                <input type="number"
                    name="persentase"
                    class="form-control"
                    min="0"
                    max="100"
                    value="0">

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Simpan

            </button>

            <a href="{{ route('logistik.index') }}"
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
            text: 'Data logistik akan disimpan',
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