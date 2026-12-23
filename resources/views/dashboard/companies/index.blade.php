@extends('dashboard._layout.main')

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
                    <table style="width: 100%;" id="data-table-companies" class="table table-striped table-bordered align-middle text-nowrap">
                        <thead>
                            <tr>
                                <th width="1%" data-orderable="false" aria-label="Detail"></th>
                                <th width="1%">No</th>
                                <th width="1%" data-orderable="false">Logo</th>
                                <th class="text-nowrap">Company Name</th>
                                <th class="text-nowrap">Email</th>
                                <th class="text-nowrap">No. HP Perusahaan</th>
                                <th class="text-nowrap">Account Executive</th>
                                <th class="text-nowrap">PIC / HRD</th>
                                <th class="text-nowrap">Jabatan PIC</th>
                                <th class="text-nowrap">No. HP PIC</th>
                                <th class="text-nowrap">Jobs</th>
                                <th class="text-nowrap" data-orderable="false">Action</th>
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
    if (!$.fn.dataTable) {
        console.error('DataTables library belum dimuat.');
        return;
    }

    // Mobile: expandable row. Desktop/tablet: horizontal scroll on the table.
    var isMobile = window.matchMedia('(max-width: 767.98px)').matches;

    var table = $('#data-table-companies').DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        responsive: isMobile ? {
            details: {
                type: 'column',
                target: 0
            }
        } : false,
        scrollX: !isMobile,
        autoWidth: false,
        dom: '<"row"<"col-sm-5"B><"col-sm-7"fr>>t<"row"<"col-sm-5"i><"col-sm-7"p>>',
        buttons: [
            {
                extend: 'excelHtml5',
                className: 'btn-sm',
                title: 'Companies',
                filename: 'companies',
                exportOptions: {
                    columns: [1, 3, 4, 5, 6, 7, 8, 9],
                    orthogonal: 'export',
                    modifier: {
                        search: 'applied',
                        order: 'applied',
                        page: 'all'
                    }
                },
                action: function (e, dt, button, config) {
                    var excelAction = $.fn.dataTable.ext.buttons.excelHtml5.action;
                    var buttonContext = this;
                    var requestData = $.extend(true, {}, dt.ajax.params());

                    // Ambil semua data hasil filter/sort melalui request terpisah.
                    // Instance DataTables yang tampil tidak disentuh, jadi halaman dan pagination tetap.
                    requestData.export_all = 1;
                    requestData.start = 0;
                    requestData.length = -1;

                    $(button).addClass('disabled');

                    $.ajax({
                        url: '/dashboard/companies',
                        type: 'GET',
                        data: requestData,
                        dataType: 'json'
                    }).done(function (response) {
                        var exportTableElement = $('<table><thead><tr>' +
                            '<th>No</th><th>Company Name</th><th>Email</th><th>No. HP Perusahaan</th><th>Account Executive</th><th>PIC / HRD</th><th>Jabatan PIC</th><th>No. HP PIC</th><th>Jobs</th>' +
                            '</tr></thead><tbody></tbody></table>').appendTo('body');

                        var exportTable = exportTableElement.DataTable({
                            data: response.data || [],
                            columns: [
                                { data: 'no' },
                                { data: 'name' },
                                { data: 'email' },
                                { data: 'phone' },
                                { data: 'account_executive_name' },
                                { data: 'pic_name' },
                                { data: 'pic_position' },
                                { data: 'pic_phone' },
                                { data: 'jobs_count' }
                            ],
                            paging: false,
                            searching: false,
                            ordering: false,
                            info: false,
                            dom: 't'
                        });

                        var exportConfig = $.extend(true, {}, config, {
                            exportOptions: {
                                columns: [0, 1, 2, 3, 4, 5, 6, 7, 8],
                                orthogonal: 'export',
                                modifier: {
                                    search: 'none',
                                    order: 'applied',
                                    page: 'all'
                                }
                            }
                        });

                        excelAction.call(buttonContext, e, exportTable, button, exportConfig);
                        exportTable.destroy();
                        exportTableElement.remove();
                    }).fail(function (xhr) {
                        console.error('Companies export failed', xhr.status, xhr.responseText);
                        alert('Gagal mengunduh data companies. Silakan coba lagi.');
                    }).always(function () {
                        $(button).removeClass('disabled');
                    });
                }
            }
        ],
        ajax: {
            url: '/dashboard/companies',
            type: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            error: function (xhr) {
                console.error('DataTables AJAX error', xhr.status, xhr.responseText);
            }
        },
        columns: [
            {
                data: null,
                className: 'dtr-control',
                orderable: false,
                searchable: false,
                defaultContent: '',
                width: '1%'
            },
            {
                data: 'no',
                name: 'id',
                orderable: false,
                searchable: false,
                className: 'fw-bold text-inverse',
                width: '1%'
            },
            {
                data: 'logo',
                orderable: false,
                searchable: false,
                render: function (data) {
                    return '<figure class="m-auto d-flex justify-content-center rounded" style="width:50px; overflow:hidden;">' +
                           '<img class="h-50px my-n1 mx-n1" src="' + data + '" alt="">' +
                           '</figure>';
                }
            },
            { data: 'name',  name: 'name'  },
            { data: 'email', name: 'email', render: function (d) { return d && String(d).trim() !== '' ? d : '-'; } },
            { data: 'phone', name: 'phone', render: function (d) { return d && String(d).trim() !== '' ? d : '-'; } },
            { data: 'account_executive_name', name: 'account_executive_name', render: function (d) { return d && String(d).trim() !== '' ? d : '-'; } },
            { data: 'pic_name', name: 'pic_name', render: function (d) { return d && String(d).trim() !== '' ? d : '-'; } },
            { data: 'pic_position', name: 'pic_position', render: function (d) { return d && String(d).trim() !== '' ? d : '-'; } },
            { data: 'pic_phone', name: 'pic_phone', render: function (d) { return d && String(d).trim() !== '' ? d : '-'; } },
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
            processing: "Memuat...",
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_",
            infoEmpty: "Menampilkan 0 dari 0",
            zeroRecords: "Tidak ada data",
            paginate: { previous: "Prev", next: "Next" }
        }
    });

    // Konfirmasi hapus tetap pakai SweetAlert yang sudah ada di layout
    $('#data-table-companies').on('submit', '.btn-del-form', function (e) {
        e.preventDefault();
        var form = this;
        swal({
            title: "Peringatan!",
            text: "Yakin akan dihapus?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then(function (result) {
            if (result) { form.submit(); }
        });
    });
});
</script>
@endpush

