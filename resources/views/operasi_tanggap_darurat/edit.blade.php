@extends('adminlte::page')

@section('title', 'Edit Operasi Tanggap Darurat')

@section('content_header')
    <h1>Edit Operasi Tanggap Darurat</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('operasi-tanggap-darurat.update', $operasiTanggapDarurat->id) }}"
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
                            {{ $operasiTanggapDarurat->ancaman_id == $ancaman->id ? 'selected' : '' }}>

                            {{ $ancaman->nama_ancaman }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group">

                <label>Nama Fase</label>

                <input type="text"
                    name="nama_fase"
                    class="form-control"
                    value="{{ $operasiTanggapDarurat->nama_fase }}"
                    required>

            </div>

            <div class="form-group">

                <label>Tindakan</label>

                <textarea name="tindakan"
                    class="form-control"
                    rows="5"
                    required>{{ $operasiTanggapDarurat->tindakan }}</textarea>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Update

            </button>

            <a href="{{ route('operasi-tanggap-darurat.index') }}"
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
            text: 'Data operasi tanggap darurat akan diupdate',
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