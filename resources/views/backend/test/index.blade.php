
@extends('backend.layouts.app')

@section('title', __('Product'))

@section('content')

    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Quản lý sản phẩm</h3>
                <p class="text-subtitle text-muted">Sản phẩm</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <div class="float-start float-lg-end">
                    @can('product-create')
                        <a class="btn btn-success" href="{{ route('admin.products.create') }}"> Tạo mới</a>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    @include('backend.components.alert.index')

    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="row table-responsive">
                    <div id="tableActions"></div>
                    <table id="myTable" class="table table-striped dataTable admin_datatable">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>name</th>
                                <th>guard_name</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
            </div>
        </div>

    </section>


    <link rel="stylesheet" type="text/css" href="/static/datatables/dataTables.bootstrap5.min.css" />
    <script type="text/javascript" src="/static/datatables/jquery-2.2.4.js"></script>
    <script type="text/javascript" src="/static/datatables/jszip.js"></script>
    <script type="text/javascript" src="/static/datatables/pdfmake.js"></script>
    <script type="text/javascript" src="/static/datatables/vfs_fonts.js"></script>
    <script type="text/javascript" src="/static/datatables/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="/static/datatables/dataTables.bootstrap5.min.js"></script>
    <script type="text/javascript" src="/static/datatables/dataTables.buttons.js"></script>
    <script type="text/javascript" src="/static/datatables/buttons.bootstrap5.min.js"></script>
    <script type="text/javascript" src="/static/datatables/buttons.colVis.js"></script>
    <script type="text/javascript" src="/static/datatables/buttons.flash.js"></script>
    <script type="text/javascript" src="/static/datatables/buttons.html5.js"></script>
    <script type="text/javascript" src="/static/datatables/buttons.print.js"></script>

    <script>
        $(function() {
            $.noConflict();
            let table = $('#myTable').DataTable({
                processing: true,
                serverSide: false,
                columns: [
                    { data: 'id' },
                    { data: 'name' },
                    { data: 'guard_name',  visible: false }
                ],
                "ajax": "/petit/permissions/index",

            });
            new $.fn.dataTable.Buttons( table, {
                buttons: [
                    {
                        extend:    'copy',
                        text:      '<i class="fa fa-files-o"></i> Copy',
                        titleAttr: 'Copy',
                        className: 'btn btn-default btn-sm'
                    },
                    {
                        extend:    'csv',
                        text:      '<i class="fa fa-files-o"></i> CSV',
                        titleAttr: 'CSV',
                        className: 'btn btn-default btn-sm',
                        exportOptions: {
                            columns: ':visible',
                            modifier : {
                                order : 'applied', // 'current', 'applied','index', 'original'
                                page : 'current', // 'all', 'current'
                                search : 'applied' // 'none', 'applied', 'removed'
                            },
                        }
                    },
                    {
                        extend:    'csv',
                        text:      '<i class="fa fa-files-o"></i> CSV All',
                        titleAttr: 'CSV',
                        className: 'btn btn-default btn-sm',
                        exportOptions: {
                            // columns: ':visible'
                        }
                    },
                    {
                        extend:    'excel',
                        text:      '<i class="fa fa-files-o"></i> Excel',
                        titleAttr: 'Excel',
                        className: 'btn btn-default btn-sm',
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                    {
                        extend:    'pdf',
                        text:      '<i class="fa fa-file-pdf-o"></i> PDF',
                        titleAttr: 'PDF',
                        className: 'btn btn-default btn-sm',
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                    {
                        extend:    'print',
                        text:      '<i class="fa fa-print"></i> Print',
                        titleAttr: 'Print',
                        className: 'btn btn-default btn-sm',
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                ],
            } );
            table.buttons().container().appendTo('#tableActions');
        });
    </script>
@endsection


