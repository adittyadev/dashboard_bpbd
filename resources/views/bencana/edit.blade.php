@extends('adminlte::page')

@section('title', 'Edit Bencana')

@section('content_header')
    <h1>Edit Bencana</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('bencana.update', $bencana->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label>Nama Bencana</label>

                <input type="text"
                    name="nama_bencana"
                    class="form-control"
                    value="{{ $bencana->nama_bencana }}"
                    required>

            </div>

            <div class="form-group">

                <label>Jenis Bencana</label>

                <select name="jenis_bencana"
                    class="form-control"
                    required>

                    <option value="tsunami"
                        {{ $bencana->jenis_bencana == 'tsunami' ? 'selected' : '' }}>
                        Tsunami
                    </option>

                    <option value="gunung_api"
                        {{ $bencana->jenis_bencana == 'gunung_api' ? 'selected' : '' }}>
                        Gunung Api
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>Deskripsi</label>

                <textarea name="deskripsi"
                    class="form-control"
                    rows="4">{{ $bencana->deskripsi }}</textarea>

            </div>

            <div class="form-group">

                <label>Status</label>

                <select name="status"
                    class="form-control">

                    <option value="aktif"
                        {{ $bencana->status == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="nonaktif"
                        {{ $bencana->status == 'nonaktif' ? 'selected' : '' }}>
                        Nonaktif
                    </option>

                </select>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Update

            </button>

            <a href="{{ route('bencana.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@stop