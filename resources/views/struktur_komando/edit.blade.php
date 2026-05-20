@extends('adminlte::page')

@section('title', 'Edit Struktur Komando')

@section('content_header')
    <h1>Edit Struktur Komando</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('struktur-komando.update', $strukturKomando->id) }}"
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
                            {{ $strukturKomando->ancaman_id == $ancaman->id ? 'selected' : '' }}>

                            {{ $ancaman->nama_ancaman }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group">

                <label>Nama Bidang</label>

                <input type="text"
                    name="nama_bidang"
                    class="form-control"
                    value="{{ $strukturKomando->nama_bidang }}"
                    required>

            </div>

            <div class="form-group">

                <label>Pimpinan</label>

                <input type="text"
                    name="pimpinan"
                    class="form-control"
                    value="{{ $strukturKomando->pimpinan }}">

            </div>

            <div class="form-group">

                <label>Tugas</label>

                <textarea name="tugas"
                    class="form-control"
                    rows="4">{{ $strukturKomando->tugas }}</textarea>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Update

            </button>

            <a href="{{ route('struktur-komando.index') }}"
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
            text: 'Data struktur komando akan diupdate',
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