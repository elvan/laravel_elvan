@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Detail Pasien</h4>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Nama Pasien:</strong></div>
                        <div class="col-md-9">{{ $patient->nama_pasien }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Alamat:</strong></div>
                        <div class="col-md-9">{{ $patient->alamat }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3"><strong>No. Telepon:</strong></div>
                        <div class="col-md-9">{{ $patient->no_telepon }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Rumah Sakit:</strong></div>
                        <div class="col-md-9">{{ $patient->hospital->nama_rumah_sakit }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Dibuat:</strong></div>
                        <div class="col-md-9">{{ $patient->created_at->format('d/m/Y H:i') }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Diubah:</strong></div>
                        <div class="col-md-9">{{ $patient->updated_at->format('d/m/Y H:i') }}</div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <a class="btn btn-primary" href="{{ route('patients.edit', $patient->id) }}">
                                {{ __('Edit') }}
                            </a>
                            <a class="btn btn-secondary" href="{{ route('patients.index') }}">
                                {{ __('Kembali') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection