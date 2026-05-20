@extends('adminlte::page')

@section('title', 'Tambah Struktur Komando')

@section('content_header')
    <h1>Tambah Struktur Komando</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('struktur-komando.store') }}"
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

                <label>Nama Bidang</label>

                <input type="text"
                    name="nama_bidang"
                    class="form-control"
                    required>

            </div>

            <div class="form-group">

                <label>Pimpinan</label>

                <input type="text"
                    name="pimpinan"
                    class="form-control">

            </div>

            <div class="form-group">

                <label>Tugas</label>

                <textarea name="tugas"
                    class="form-control"
                    rows="4"></textarea>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Simpan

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

    $('#formSimpan').submit(function(e){

        e.preventDefault();

        let form = this;

        Swal.fire({
            title: 'Simpan Data?',
            text: 'Data struktur komando akan disimpan',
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