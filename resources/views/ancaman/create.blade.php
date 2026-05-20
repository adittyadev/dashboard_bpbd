@extends('adminlte::page')

@section('title', 'Tambah Ancaman')

@section('content_header')
    <h1>Tambah Ancaman</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('ancaman.store') }}"
            method="POST">

            @csrf

            <div class="form-group">

                <label>Bencana</label>

                <select name="bencana_id"
                    class="form-control"
                    required>

                    <option value="">-- Pilih Bencana --</option>

                    @foreach($bencanas as $bencana)

                        <option value="{{ $bencana->id }}">
                            {{ $bencana->nama_bencana }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group">

                <label>Nama Ancaman</label>

                <input type="text"
                    name="nama_ancaman"
                    class="form-control"
                    required>

            </div>

            <div class="form-group">

                <label>Magnitudo</label>

                <input type="text"
                    name="magnitudo"
                    class="form-control">

            </div>

            <div class="form-group">

                <label>Tinggi Gelombang</label>

                <input type="text"
                    name="tinggi_gelombang"
                    class="form-control">

            </div>

            <div class="form-group">

                <label>Penduduk Terdampak</label>

                <input type="number"
                    name="penduduk_terdampak"
                    class="form-control"
                    value="0">

            </div>

            <div class="form-group">

                <label>Korban Jiwa</label>

                <input type="number"
                    name="korban_jiwa"
                    class="form-control"
                    value="0">

            </div>

            <div class="form-group">

                <label>Pengungsi</label>

                <input type="number"
                    name="pengungsi"
                    class="form-control"
                    value="0">

            </div>

            <div class="form-group">

                <label>Status</label>

                <select name="status"
                    class="form-control"
                    required>

                    <option value="normal">Normal</option>
                    <option value="siaga">Siaga</option>
                    <option value="awas">Awas</option>
                    <option value="darurat">Darurat</option>

                </select>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Simpan

            </button>

            <a href="{{ route('ancaman.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@stop