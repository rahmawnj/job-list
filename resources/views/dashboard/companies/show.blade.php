@extends('dashboard._layout.main')

@section('container')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ url('/dashboard/companies') }}">Companies</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
    <h1 class="page-header">{{ $title }}</h1>

    <div class="row mb-3">
        <div class="col-12">
            <div class="panel panel-inverse">
                <div class="panel-heading">
                    <h4 class="panel-title">Company Information</h4>
                    <div class="panel-heading-btn">
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-default" data-toggle="panel-expand"><i class="fa fa-expand"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-success" data-toggle="panel-reload"><i class="fa fa-redo"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-warning" data-toggle="panel-collapse"><i class="fa fa-minus"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-danger" data-toggle="panel-remove"><i class="fa fa-times"></i></a>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                        <figure class="m-0 rounded overflow-hidden flex-shrink-0" style="width: 88px; height: 88px;">
                            @if ($company->logo)
                                <img src="{{ asset('storage/' . $company->logo) }}" class="w-100 h-100" style="object-fit: contain;" id="img-preview" alt="Company logo">
                            @else
                                <img src="{{ asset('img/default.png') }}" class="w-100 h-100" style="object-fit: contain;" id="img-preview" alt="Default company logo">
                            @endif
                        </figure>
                        <div>
                            <h4 class="mb-1">{{ $company->name ?: '-' }}</h4>
                            <div class="text-muted">{{ $company->email ?: '-' }}</div>
                            <div class="mt-2">
                                <span class="badge {{ $company->show == 'active' ? 'bg-success' : 'bg-warning' }}">
                                    {{ ucfirst($company->show ?: 'unknown') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="row">
                                <dt class="col-sm-4 text-muted fw-normal">Company Name</dt>
                                <dd class="col-sm-8 mb-2">{{ $company->name ?: '-' }}</dd>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <dt class="col-sm-4 text-muted fw-normal">Email</dt>
                                <dd class="col-sm-8 mb-2">{{ $company->email ?: '-' }}</dd>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <dt class="col-sm-4 text-muted fw-normal">Company Phone</dt>
                                <dd class="col-sm-8 mb-2">{{ $company->phone ?: '-' }}</dd>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <dt class="col-sm-4 text-muted fw-normal">Account Executive</dt>
                                <dd class="col-sm-8 mb-2">{{ $company->account_executive_name ?: '-' }}</dd>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <dt class="col-sm-4 text-muted fw-normal">PIC / HRD Name</dt>
                                <dd class="col-sm-8 mb-2">{{ $company->pic_name ?: '-' }}</dd>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <dt class="col-sm-4 text-muted fw-normal">PIC Position</dt>
                                <dd class="col-sm-8 mb-2">{{ $company->pic_position ?: '-' }}</dd>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <dt class="col-sm-4 text-muted fw-normal">PIC Phone</dt>
                                <dd class="col-sm-8 mb-2">{{ $company->pic_phone ?: '-' }}</dd>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <dt class="col-sm-4 text-muted fw-normal">Website</dt>
                                <dd class="col-sm-8 mb-2">
                                    @if ($company->website)
                                        <a href="{{ \Illuminate\Support\Str::startsWith($company->website, ['http://', 'https://']) ? $company->website : 'https://' . $company->website }}" target="_blank" rel="noopener noreferrer">{{ $company->website }}</a>
                                    @else
                                        -
                                    @endif
                                </dd>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="row">
                                <dt class="col-md-2 text-muted fw-normal">Address</dt>
                                <dd class="col-md-10 mb-2 text-break">{{ $company->address ?: '-' }}</dd>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="row">
                                <dt class="col-md-2 text-muted fw-normal">Description</dt>
                                <dd class="col-md-10 mb-0 text-break">{{ $company->description ?: '-' }}</dd>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="panel panel-inverse">
                <div class="panel-heading">
                    <h4 class="panel-title">Jobs at {{ $company->name }}</h4>
                    <div class="panel-heading-btn">
                        <span class="badge bg-blue">{{ $company->jobs->count() }} Jobs</span>
                    </div>
                </div>
                <div class="panel-body">
                    @if ($company->jobs->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="fa fa-briefcase fa-2x mb-3"></i>
                            <div>No jobs found for this company.</div>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th width="60">No</th>
                                        <th>Job Title</th>
                                        <th>Category</th>
                                        <th>Location</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th width="90">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($company->jobs->sortByDesc('created_at') as $job)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $job->title }}</td>
                                            <td>{{ $job->jobcategory->name ?? '-' }}</td>
                                            <td>{{ $job->location->name ?? '-' }}</td>
                                            <td>{{ ucwords(str_replace('_', ' ', $job->type ?? '-')) }}</td>
                                            <td>
                                                <span class="badge {{ $job->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ ucfirst($job->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $job->created_at ? $job->created_at->format('d M Y') : '-' }}</td>
                                            <td>
                                                <a href="{{ url('/dashboard/jobs/' . $job->id) }}" class="btn btn-xs btn-primary">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
