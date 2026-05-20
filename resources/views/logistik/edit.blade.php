@extends('adminlte::page')

@section('title', 'Edit Logistik')

@section('content_header')
    <h1>Edit Logistik</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('logistik.update', $logistik->id) }}"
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
                            {{ $logistik->ancaman_id == $ancaman->id ? 'selected' : '' }}>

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
                    value="{{ $logistik->nama_logistik }}"
                    required>

            </div>

            <div class="form-group">

                <label>Jumlah</label>

                <input type="number"
                    name="jumlah"
                    class="form-control"
                    value="{{ $logistik->jumlah }}">

            </div>

            <div class="form-group">

                <label>Satuan</label>

                <input type="text"
                    name="satuan"
                    class="form-control"
                    value="{{ $logistik->satuan }}">

            </div>

            <div class="form-group">

                <label>Status Ketersediaan</label>

                <select name="status_ketersediaan"
                    class="form-control">

                    <option value="aman"
                        {{ $logistik->status_ketersediaan == 'aman' ? 'selected' : '' }}>
                        Aman
                    </option>

                    <option value="menipis"
                        {{ $logistik->status_ketersediaan == 'menipis' ? 'selected' : '' }}>
                        Menipis
                    </option>

                    <option value="habis"
                        {{ $logistik->status_ketersediaan == 'habis' ? 'selected' : '' }}>
                        Habis
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>Persentase (%)</label>

                <input type="number"
                    name="persentase"
                    class="form-control"
                    min="0"
                    max="100"
                    value="{{ $logistik->persentase }}">

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Update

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

    $('#formEdit').submit(function(e){

        e.preventDefault();

        let form = this;

        Swal.fire({
            title: 'Update Data?',
            text: 'Data logistik akan diupdate',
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