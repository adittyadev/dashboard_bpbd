@extends('adminlte::page')

@section('title', 'Tambah Bencana')

@section('content_header')
    <h1>Tambah Bencana</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('bencana.store') }}"
            method="POST">

            @csrf

            <div class="form-group">

                <label>Nama Bencana</label>

                <input type="text"
                    name="nama_bencana"
                    class="form-control"
                    required>

            </div>

            <div class="form-group">

                <label>Jenis Bencana</label>

                <select name="jenis_bencana"
                    class="form-control"
                    required>

                    <option value="">-- Pilih --</option>
                    <option value="tsunami">Tsunami</option>
                    <option value="gunung_api">Gunung Api</option>

                </select>

            </div>

            <div class="form-group">

                <label>Deskripsi</label>

                <textarea name="deskripsi"
                    class="form-control"
                    rows="4"></textarea>

            </div>

            <div class="form-group">

                <label>Status</label>

                <select name="status"
                    class="form-control"
                    required>

                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>

                </select>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Simpan

            </button>

            <a href="{{ route('bencana.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@stop