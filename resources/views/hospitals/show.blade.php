@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Detail Rumah Sakit</h4>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Nama Rumah Sakit:</strong></div>
                        <div class="col-md-9">{{ $hospital->nama_rumah_sakit }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Alamat:</strong></div>
                        <div class="col-md-9">{{ $hospital->alamat }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Email:</strong></div>
                        <div class="col-md-9">{{ $hospital->email }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Telepon:</strong></div>
                        <div class="col-md-9">{{ $hospital->telepon }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Dibuat:</strong></div>
                        <div class="col-md-9">{{ $hospital->created_at->format('d/m/Y H:i') }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Diubah:</strong></div>
                        <div class="col-md-9">{{ $hospital->updated_at->format('d/m/Y H:i') }}</div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <a class="btn btn-primary" href="{{ route('hospitals.edit', $hospital->id) }}">
                                {{ __('Edit') }}
                            </a>
                            <a class="btn btn-secondary" href="{{ route('hospitals.index') }}">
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