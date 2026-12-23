@extends('dashboard._layout.main')

@section('container')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>

    <h1 class="page-header">{{ $title }}</h1>

    <div class="row mb-3">
        <div class="col-12">
            <div class="panel panel-inverse" data-sortable-id="form-stuff-10">
                <div class="panel-heading">
                    <h4 class="panel-title">{{ $title }}</h4>
                    <div class="panel-heading-btn">
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-default" data-toggle="panel-expand"><i class="fa fa-expand"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-success" data-toggle="panel-reload"><i class="fa fa-redo"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-warning" data-toggle="panel-collapse"><i class="fa fa-minus"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-danger" data-toggle="panel-remove"><i class="fa fa-times"></i></a>
                    </div>
                </div>

                <div class="panel-body">
                    <form action="/dashboard/companies/{{ $company->id }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('put')

                        <fieldset>
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="d-flex align-items-center gap-3">
                                        <figure class="m-0 d-flex justify-content-center rounded flex-shrink-0" style="width: 80px; height: 80px; overflow: hidden;">
                                            <img class="w-100 h-100" style="object-fit: contain;" src="{{ $company->logo ? asset('storage/' . $company->logo) : asset('img/default.png') }}" id="img-preview" alt="Logo preview">
                                        </figure>
                                        <div class="flex-grow-1">
                                            <label class="form-label d-block" for="image">Logo Perusahaan</label>
                                            <input class="d-none" type="file" name="logo" id="image" accept="image/*" onchange="previewImage()">
                                            <label for="image" class="btn btn-primary mb-1">
                                                <i class="fa fa-upload me-1"></i> Pilih Logo
                                            </label>
                                            <span id="logo-file-name" class="text-muted ms-2 small">Belum ada file dipilih</span>
                                            <div class="small text-muted mt-1">Pilih file baru jika ingin mengganti logo perusahaan.</div>
                                            @error('logo')
                                                <span class="text-sm text-danger d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <h5 class="mb-0 mt-2">Informasi Perusahaan</h5>
                                    <hr class="mt-2 mb-0">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label" for="name">Nama Perusahaan</label>
                                    <input class="form-control" type="text" name="name" id="name" value="{{ old('name', $company->name) }}">
                                    @error('name')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label" for="email">Email Perusahaan</label>
                                    <input class="form-control" type="email" name="email" id="email" value="{{ old('email', $company->email) }}">
                                    @error('email')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label" for="phone">No. Telepon Perusahaan</label>
                                    <input class="form-control" type="text" name="phone" id="phone" value="{{ old('phone', $company->phone) }}">
                                    @error('phone')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="description">Deskripsi</label>
                                    <textarea class="form-control" name="description" id="description" rows="3">{{ old('description', $company->description) }}</textarea>
                                    @error('description')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                </div>

                                <div class="col-12">
                                    <h5 class="mb-0 mt-2">Account Executive TopTalent</h5>
                                    <hr class="mt-2 mb-0">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="account_executive_name">Nama Account Executive</label>
                                    <input class="form-control" type="text" name="account_executive_name" id="account_executive_name" value="{{ old('account_executive_name', $company->account_executive_name) }}">
                                    @error('account_executive_name')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                </div>

                                <div class="col-12">
                                    <h5 class="mb-0 mt-2">Kontak PIC / HRD</h5>
                                    <hr class="mt-2 mb-0">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label" for="pic_name">Nama PIC / HRD</label>
                                    <input class="form-control" type="text" name="pic_name" id="pic_name" value="{{ old('pic_name', $company->pic_name) }}">
                                    @error('pic_name')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label" for="pic_position">Jabatan PIC</label>
                                    <select class="form-control" name="pic_position" id="pic_position">
                                        <option value="">Pilih Jabatan</option>
                                        <option value="Staff" {{ old('pic_position', $company->pic_position) === 'Staff' ? 'selected' : '' }}>Staff</option>
                                        <option value="SPV" {{ old('pic_position', $company->pic_position) === 'SPV' ? 'selected' : '' }}>SPV</option>
                                        <option value="Manager" {{ old('pic_position', $company->pic_position) === 'Manager' ? 'selected' : '' }}>Manager</option>
                                    </select>
                                    @error('pic_position')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label" for="pic_phone">No. Telepon PIC</label>
                                    <input class="form-control" type="text" name="pic_phone" id="pic_phone" value="{{ old('pic_phone', $company->pic_phone) }}">
                                    @error('pic_phone')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                </div>

                                <div class="col-12">
                                    <h5 class="mb-0 mt-2">Informasi Tambahan</h5>
                                    <hr class="mt-2 mb-0">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label" for="website">Website</label>
                                    <input class="form-control" type="text" name="website" id="website" value="{{ old('website', $company->website) }}">
                                    @error('website')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label" for="address">Alamat</label>
                                    <textarea class="form-control" name="address" id="address" rows="2">{{ old('address', $company->address) }}</textarea>
                                    @error('address')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label" for="show">Display Status</label>
                                    <select class="form-control" name="show" id="show">
                                        <option value="" disabled>Display Status</option>
                                        <option value="active" {{ old('show', $company->show) === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('show', $company->show) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('show')<span class="text-sm text-danger">{{ $message }}</span>@enderror
                                </div>

                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </div>
        </div>
    </div>
@push('scripts')
<script>
    document.getElementById('image')?.addEventListener('change', function () {
        const fileName = this.files?.[0]?.name || 'Belum ada file dipilih';
        document.getElementById('logo-file-name').textContent = fileName;
    });
</script>
@endpush

@endsection
