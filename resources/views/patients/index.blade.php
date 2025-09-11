@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Data Pasien</h4>
                    <a href="{{ route('patients.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Pasien
                    </a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Filter Section -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="hospital_filter" class="form-label">Filter berdasarkan Rumah Sakit:</label>
                            <select id="hospital_filter" class="form-control">
                                <option value="">Semua Rumah Sakit</option>
                                @foreach($hospitals as $hospital)
                                    <option value="{{ $hospital->id }}">{{ $hospital->nama_rumah_sakit }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="patients-table">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Nama Pasien</th>
                                    <th>Alamat</th>
                                    <th>No. Telepon</th>
                                    <th>Rumah Sakit</th>
                                    <th width="280px">Action</th>
                                </tr>
                            </thead>
                            <tbody id="patients-tbody">
                                @forelse ($patients as $patient)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $patient->nama_pasien }}</td>
                                    <td>{{ Str::limit($patient->alamat, 50) }}</td>
                                    <td>{{ $patient->no_telepon }}</td>
                                    <td>{{ $patient->hospital->nama_rumah_sakit }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a class="btn btn-info btn-sm" href="{{ route('patients.show', $patient->id) }}">
                                                <i class="fas fa-eye"></i> Show
                                            </a>
                                            <a class="btn btn-primary btn-sm" href="{{ route('patients.edit', $patient->id) }}">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-danger btn-sm" onclick="deletePatient({{ $patient->id }})">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <p class="text-muted">Tidak ada data pasien.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        // Setup CSRF token for all AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Initialize Select2
        $('#hospital_filter').select2({
            placeholder: 'Pilih Rumah Sakit',
            allowClear: true
        });

        // AJAX filter for patients by hospital
        $('#hospital_filter').change(function() {
            var hospitalId = $(this).val();
            
            $.ajax({
                url: "{{ route('patients.filter') }}",
                type: "POST",
                data: {
                    "hospital_id": hospitalId
                },
                success: function(data) {
                    updatePatientsTable(data);
                },
                error: function(xhr) {
                    console.log('Error details:', xhr.responseText);
                    alert("Error occurred while filtering patients. Check console for details.");
                }
            });
        });
    });

    function updatePatientsTable(patients) {
        var tbody = $('#patients-tbody');
        tbody.empty();

        if (patients.length === 0) {
            tbody.append(`
                <tr>
                    <td colspan="6" class="text-center">
                        <p class="text-muted">Tidak ada data pasien.</p>
                    </td>
                </tr>
            `);
        } else {
            $.each(patients, function(index, patient) {
                var truncatedAddress = patient.alamat.length > 50 ? 
                    patient.alamat.substring(0, 50) + '...' : patient.alamat;
                    
                tbody.append(`
                    <tr>
                        <td>${index + 1}</td>
                        <td>${patient.nama_pasien}</td>
                        <td>${truncatedAddress}</td>
                        <td>${patient.no_telepon}</td>
                        <td>${patient.hospital.nama_rumah_sakit}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a class="btn btn-info btn-sm" href="/patients/${patient.id}">
                                    <i class="fas fa-eye"></i> Show
                                </a>
                                <a class="btn btn-primary btn-sm" href="/patients/${patient.id}/edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <button type="button" class="btn btn-danger btn-sm" onclick="deletePatient(${patient.id})">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                `);
            });
        }
    }

    function deletePatient(id) {
        if (confirm("Are you sure you want to delete this patient?")) {
            $.ajax({
                url: "/patients/" + id,
                type: "DELETE",
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        location.reload();
                    }
                },
                error: function(xhr) {
                    console.log('Error details:', xhr.responseText);
                    alert("Error occurred while deleting the patient.");
                }
            });
        }
    }
</script>
@endsection