@extends('layouts.backoffice')

@section('css_after')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables/dataTables.bootstrap4.css') }}">    
@endsection

@section('js_after')
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/dataTables.bootstrap4.min.js') }}"></script>

    <!-- Page JS Code -->
    <script src="{{asset('js/pages/tables_datatables.js') }}"></script>
    <script>jQuery(function(){ Codebase.helpers('table-tools'); });</script>
    
@endsection

@section('content')
<h2 class="content-heading">Invitados</h2>

<div class="block">
    <div class="block-header block-header-default">
        <h3 class="block-title">Lista de Invitados</h3>
        <div class="block-options">
            <a href="{{ route('invitado.create') }}">
                <i class="fas fa-user-plus fa-lg text-success"></i>
            </a>
        </div>
    </div>
    <div class="block-content block-content-full">
        <!-- DataTables functionality is initialized with .js-dataTable-full class in js/pages/be_tables_datatables.min.js which was auto compiled from _es6/pages/be_tables_datatables.js -->
        <table class="table table-bordered table-striped table-vcenter js-dataTable-full js-table-checkable" id="listInvited">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th style="width: 20%;">Confimado</th>
                    <th style="width: 50px;"> - </th>
                </tr>
            </thead>
            <tbody>
                @foreach($inviteds as $invited)
                <tr>
                    <td class="">{{ $invited->invited }}</td>
                    <td class="d-sm-table-cell">
                        @IF($invited->status == 1)
                            <span class="badge badge-success">INVITADO</span>
                        @ELSE
                            <span class="badge badge-warning">NO INVITADO</span>
                        @ENDIF
                    </td>
                    <td class="text-center">
                        <a href="{{ route('invitado.edit', $invited->invited_id) }}" type="button" class="btn btn-sm btn-secondary" data-toggle="tooltip" title="Editar">
                            <i class="fas fa-edit"></i>
                        </a>
                    </td>
                </tr>

                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
