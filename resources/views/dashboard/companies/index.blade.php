@extends('dashboard._layout.main')


@push('page-css')
<style>
    #data-table-companies_wrapper {
        width: 100%;
    }

    #data-table-companies {
        width: 100% !important;
    }

    #data-table-companies td.dtr-control,
    #data-table-companies th.dtr-control {
        width: 32px;
        min-width: 32px;
        text-align: center;
        vertical-align: middle;
    }

    #data-table-companies td.dtr-control {
        cursor: pointer;
    }

    #data-table-companies_wrapper .dtr-details {
        width: 100%;
    }

    #data-table-companies_wrapper .dtr-details th,
    #data-table-companies_wrapper .dtr-details td {
        white-space: normal;
        overflow-wrap: anywhere;
    }
</style>
@endpush

@section('container')

    <!-- BEGIN breadcrumb -->
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
        <li class="breadcrumb-item active">{{$title}}</li>
    </ol>
    <!-- END breadcrumb -->
    <!-- BEGIN page-header -->
    <h1 class="page-header">{{$title}}</h1>
    <!-- END page-header -->

    <div class="row">
        <!-- BEGIN col-10 -->
        <div class="col-xl-12">
            <!-- BEGIN panel -->
            <div class="panel panel-inverse">
                <!-- BEGIN panel-heading -->
                <div class="panel-heading">
                    <h4 class="panel-title">{{$title}}</h4>
                    <div class="panel-heading-btn">
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-default" data-toggle="panel-expand"><i class="fa fa-expand"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-success" data-toggle="panel-reload"><i class="fa fa-redo"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-warning" data-toggle="panel-collapse"><i class="fa fa-minus"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-danger" data-toggle="panel-remove"><i class="fa fa-times"></i></a>
                        <a href="/dashboard/companies/create" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i></a>
                    </div>
                </div>
                <!-- END panel-heading -->
                <!-- BEGIN alert -->

                @if (session()->has('success'))
                <div class="flash-data-success" data-flashdatasuccess="{{session('success')}} " ></div>
                @endif
                @if (session()->has('error'))
                <div class="flash-data-error" data-flashdataerror="{{session('error')}} " ></div>
                @endif
                @if (session()->has('warning'))
                <div class="flash-data-warning" data-flashdatawarning="{{session('warning')}} " ></div>
                @endif
                <!-- END alert -->
                <!-- BEGIN panel-body -->
                <div class="panel-body">
                    <table id="data-table-companies" class="table table-striped table-bordered align-middle w-100">
                        <thead>
                            <tr>
                                <th class="dtr-control" data-orderable="false" data-searchable="false"></th>
                                <th width="1%">No</th>
                                <th width="1%" data-orderable="false">Logo</th>
                                <th>Company Name</th>
                                <th>Email</th>
                                <th>No. HP Perusahaan</th>
                                <th>Account Executive</th>
                                <th>PIC / HRD</th>
                                <th>Jabatan PIC</th>
                                <th>No. HP PIC</th>
                                <th>Jobs</th>
                                <th data-orderable="false">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Data diisi oleh DataTables (server-side) --}}
                        </tbody>
                    </table>
                </div>
                <!-- END hljs-wrapper -->
            </div>
            <!-- END panel -->
        </div>
        <!-- END col-10 -->
    </div>

    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@push('scripts')
<script>
$(function () {
    if (!$.fn.DataTable) {
        console.error('DataTables library belum dimuat.');
        return;
    }

    var table = $('#data-table-companies').DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        responsive: {
            details: {
                type: 'column',
                target: 0
            }
        },
        autoWidth: false,
        ajax: {
            url: window.location.href,
            type: 'GET'
        },
        dom: '<"row"<"col-sm-5"B><"col-sm-7"fr>>t<"row"<"col-sm-5"i><"col-sm-7"p>>',
        buttons: [
            {
                text: '<i class="fa fa-file-excel"></i> Excel',
                className: 'btn-sm',
                action: function (e, dt, button, config) {
                    var requestData = $.extend(true, {}, dt.ajax.params());
                    requestData.export_all = 1;
                    requestData.start = 0;
                    requestData.length = -1;

                    $.ajax({
                        url: dt.ajax.url(),
                        type: 'GET',
                        data: requestData,
                        success: function (response) {
                            var exportRows = response.data || [];
                            var tempTable = $('<table><thead><tr>' +
                                '<th>No</th><th>Company Name</th><th>Email</th><th>No. HP Perusahaan</th>' +
                                '<th>Account Executive</th><th>PIC / HRD</th><th>Jabatan PIC</th><th>No. HP PIC</th>' +
                                '</tr></thead><tbody></tbody></table>').appendTo('body').hide();

                            var excelData = exportRows.map(function (row, index) {
                                return [
                                    index + 1,
                                    row.name || '',
                                    row.email || '',
                                    row.phone || '',
                                    row.account_executive_name || '',
                                    row.pic_name || '',
                                    row.pic_position || '',
                                    row.pic_phone || ''
                                ];
                            });

                            var exportTable = tempTable.DataTable({
                                data: excelData,
                                paging: false,
                                searching: false,
                                info: false,
                                ordering: false,
                                dom: 'B',
                                buttons: [{
                                    extend: 'excelHtml5',
                                    title: 'Companies',
                                    filename: 'companies',
                                    className: 'd-none'
                                }]
                            });

                            exportTable.button(0).trigger();
                            setTimeout(function () {
                                exportTable.destroy();
                                tempTable.remove();
                            }, 1000);
                        },
                        error: function () {
                            alert('Gagal mengekspor data perusahaan. Silakan coba lagi.');
                        }
                    });
                }
            }
        ],
        columnDefs: [
            { targets: 0, className: 'dtr-control', responsivePriority: 1, orderable: false, searchable: false },
            { targets: 1, responsivePriority: 1 },
            { targets: 2, responsivePriority: 3 },
            { targets: 3, responsivePriority: 2 },
            { targets: 4, responsivePriority: 5 },
            { targets: 5, responsivePriority: 6 },
            { targets: 6, responsivePriority: 7 },
            { targets: 7, responsivePriority: 8 },
            { targets: 8, responsivePriority: 9 },
            { targets: 9, responsivePriority: 10 },
            { targets: 10, responsivePriority: 4 },
            { targets: 11, responsivePriority: 1 }
        ],
        columns: [
            {
                data: null,
                defaultContent: '',
                className: 'dtr-control',
                orderable: false,
                searchable: false,
                width: '32px'
            },
            {
                data: 'no',
                name: 'id',
                orderable: true,
                searchable: false,
                className: 'fw-bold text-inverse',
                width: '1%'
            },
            {
                data: 'logo',
                name: 'logo',
                orderable: false,
                searchable: false,
                render: function (data) {
                    return '<figure class="m-auto d-flex justify-content-center rounded" style="width:50px; overflow:hidden;">' +
                        '<img class="h-50px my-n1 mx-n1" src="' + data + '" alt="">' +
                        '</figure>';
                }
            },
            { data: 'name', name: 'name', render: function (data) { return data || '-'; } },
            { data: 'email', name: 'email', render: function (data) { return data && String(data).trim() !== '' ? data : '-'; } },
            { data: 'phone', name: 'phone', render: function (data) { return data && String(data).trim() !== '' ? data : '-'; } },
            { data: 'account_executive_name', name: 'account_executive_name', render: function (data) { return data && String(data).trim() !== '' ? data : '-'; } },
            { data: 'pic_name', name: 'pic_name', render: function (data) { return data && String(data).trim() !== '' ? data : '-'; } },
            { data: 'pic_position', name: 'pic_position', render: function (data) { return data && String(data).trim() !== '' ? data : '-'; } },
            { data: 'pic_phone', name: 'pic_phone', render: function (data) { return data && String(data).trim() !== '' ? data : '-'; } },
            {
                data: 'jobs_count',
                name: 'jobs_count',
                searchable: false,
                render: function (data) {
                    return '<span class="badge bg-secondary">' + data + '</span>';
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    return '' +
                        '<a class="btn btn-warning" href="' + row.edit_url + '"><i class="fa fa-edit"></i></a> ' +
                        '<a class="d-inline btn btn-info" href="' + row.show_url + '"><i class="fa fa-eye"></i></a> ' +
                        '<form class="d-inline btn-del-form" action="' + row.delete_url + '" method="POST">' +
                            '<input type="hidden" name="_method" value="delete">' +
                            '<input type="hidden" name="_token" value="' + $('meta[name="csrf-token"]').attr('content') + '">' +
                            '<button class="btn btn-danger" type="submit"><i class="fa fa-trash"></i></button>' +
                        '</form>';
                }
            }
        ],
        order: [[1, 'desc']],
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        language: {
            processing: 'Memuat...',
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ - _END_ dari _TOTAL_',
            infoEmpty: 'Menampilkan 0 dari 0',
            infoFiltered: '(difilter dari _MAX_ total)',
            zeroRecords: 'Tidak ada data',
            emptyTable: 'Belum ada data perusahaan',
            paginate: { previous: 'Prev', next: 'Next' }
        }
    });

    $('#data-table-companies').on('submit', '.btn-del-form', function (e) {
        e.preventDefault();
        var form = this;
        if (typeof swal === 'function') {
            swal({
                title: 'Peringatan!',
                text: 'Yakin akan dihapus?',
                icon: 'warning',
                buttons: true,
                dangerMode: true
            }).then(function (confirmed) {
                if (confirmed) form.submit();
            });
        } else if (confirm('Yakin akan dihapus?')) {
            form.submit();
        }
    });
});
</script>
@endpush
