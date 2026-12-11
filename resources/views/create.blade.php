@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-white">Tambah Karyawan Baru</div>
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('pegawai.create') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control"
                                   placeholder="Ex: Budi Santoso" value="{{ old('nama') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Posisi / Jabatan</label>
                            <select name="posisi" class="form-select" required>
                                <option value="" disabled selected>Pilih Posisi</option>
                                @foreach (['Project Manager', 'Software Engineer', 'UI/UX Designer', 'QA Engineer', 'Data Analyst'] as $p)
                                    <option value="{{ $p }}" {{ old('posisi') == $p ? 'selected' : '' }}>{{ $p }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gaji (IDR)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="gaji" class="form-control"
                                       placeholder="Ex: 5000000" value="{{ old('gaji') }}" min="0" required>
                            </div>
                            <div class="form-text">Masukkan angka saja tanpa titik atau koma.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('home') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection