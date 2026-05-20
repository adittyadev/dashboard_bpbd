@extends('adminlte::page')

@section('title', 'Tambah Fasilitas Terdampak')

@section('content_header')
    <h1>Tambah Fasilitas Terdampak</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('fasilitas-terdampak.store') }}"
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

                <label>Kategori</label>

                <input type="text"
                    name="kategori"
                    class="form-control"
                    placeholder="Contoh: Sekolah">

            </div>

            <div class="form-group">

                <label>Nama Wilayah</label>

                <input type="text"
                    name="nama_wilayah"
                    class="form-control">

            </div>

            <div class="row">

                <div class="col-md-6">

                    <div class="form-group">

                        <label>Jumlah</label>

                        <input type="number"
                            name="jumlah"
                            class="form-control"
                            value="0">

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="form-group">

                        <label>Satuan</label>

                        <input type="text"
                            name="satuan"
                            class="form-control"
                            placeholder="Unit / Gedung / dll">

                    </div>

                </div>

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

    $('#formSimpan').submit(function(e){

        e.preventDefault();

        let form = this;

        Swal.fire({
            title: 'Simpan Data?',
            text: 'Data fasilitas terdampak akan disimpan',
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