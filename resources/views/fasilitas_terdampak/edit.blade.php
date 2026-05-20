@extends('adminlte::page')

@section('title', 'Edit Fasilitas Terdampak')

@section('content_header')
    <h1>Edit Fasilitas Terdampak</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('fasilitas-terdampak.update', $fasilitasTerdampak->id) }}"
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
                            {{ $fasilitasTerdampak->ancaman_id == $ancaman->id ? 'selected' : '' }}>

                            {{ $ancaman->nama_ancaman }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group">

                <label>Kategori</label>

                <input type="text"
                    name="kategori"
                    class="form-control"
                    value="{{ $fasilitasTerdampak->kategori }}">

            </div>

            <div class="form-group">

                <label>Nama Wilayah</label>

                <input type="text"
                    name="nama_wilayah"
                    class="form-control"
                    value="{{ $fasilitasTerdampak->nama_wilayah }}">

            </div>

            <div class="row">

                <div class="col-md-6">

                    <div class="form-group">

                        <label>Jumlah</label>

                        <input type="number"
                            name="jumlah"
                            class="form-control"
                            value="{{ $fasilitasTerdampak->jumlah }}">

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="form-group">

                        <label>Satuan</label>

                        <input type="text"
                            name="satuan"
                            class="form-control"
                            value="{{ $fasilitasTerdampak->satuan }}">

                    </div>

                </div>

            </div>

            <div class="form-group">

                <label>Keterangan</label>

                <textarea name="keterangan"
                    class="form-control"
                    rows="4">{{ $fasilitasTerdampak->keterangan }}</textarea>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Update

            </button>

            <a href="{{ route('fasilitas-terdampak.index') }}"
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
            text: 'Data fasilitas terdampak akan diupdate',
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