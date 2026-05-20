@extends('adminlte::page')

@section('title', 'Edit Ancaman')

@section('content_header')
    <h1>Edit Ancaman</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('ancaman.update', $ancaman->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label>Bencana</label>

                <select name="bencana_id"
                    class="form-control"
                    required>

                    @foreach($bencanas as $bencana)

                        <option value="{{ $bencana->id }}"
                            {{ $ancaman->bencana_id == $bencana->id ? 'selected' : '' }}>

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
                    value="{{ $ancaman->nama_ancaman }}"
                    required>

            </div>

            <div class="form-group">

                <label>Magnitudo</label>

                <input type="text"
                    name="magnitudo"
                    class="form-control"
                    value="{{ $ancaman->magnitudo }}">

            </div>

            <div class="form-group">

                <label>Tinggi Gelombang</label>

                <input type="text"
                    name="tinggi_gelombang"
                    class="form-control"
                    value="{{ $ancaman->tinggi_gelombang }}">

            </div>

            <div class="form-group">

                <label>Penduduk Terdampak</label>

                <input type="number"
                    name="penduduk_terdampak"
                    class="form-control"
                    value="{{ $ancaman->penduduk_terdampak }}">

            </div>

            <div class="form-group">

                <label>Korban Jiwa</label>

                <input type="number"
                    name="korban_jiwa"
                    class="form-control"
                    value="{{ $ancaman->korban_jiwa }}">

            </div>

            <div class="form-group">

                <label>Pengungsi</label>

                <input type="number"
                    name="pengungsi"
                    class="form-control"
                    value="{{ $ancaman->pengungsi }}">

            </div>

            <div class="form-group">

                <label>Status</label>

                <select name="status"
                    class="form-control"
                    required>

                    <option value="normal"
                        {{ $ancaman->status == 'normal' ? 'selected' : '' }}>
                        Normal
                    </option>

                    <option value="siaga"
                        {{ $ancaman->status == 'siaga' ? 'selected' : '' }}>
                        Siaga
                    </option>

                    <option value="awas"
                        {{ $ancaman->status == 'awas' ? 'selected' : '' }}>
                        Awas
                    </option>

                    <option value="darurat"
                        {{ $ancaman->status == 'darurat' ? 'selected' : '' }}>
                        Darurat
                    </option>

                </select>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Update

            </button>

            <a href="{{ route('ancaman.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@stop