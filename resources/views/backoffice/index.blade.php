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
        <h3 class="block-title">Lista de Invitaciones</h3>
        <div class="block-options">
            
        </div>
    </div>
    <div class="block-content block-content-full">
        <!-- DataTables functionality is initialized with .js-dataTable-full class in js/pages/be_tables_datatables.min.js which was auto compiled from _es6/pages/be_tables_datatables.js -->
        <table class="table table-bordered table-striped table-vcenter js-dataTable-full js-table-checkable" id="listInvited">
            <thead>
                <tr>
                    <th style="width: 20%;">Nro. Invitación</th>
                    <th>Nombre</th>
                    <th style="width: 20%;">Confimado</th>
                    <th style="width: 50px;"> - </th>
                </tr>
            </thead>
            <tbody>
                @foreach($invitations as $invitation)
                <tr>
                    <td class="font-w600">{{ $invitation->code }}</td>
                    <td class="">{{ $invitation->invited_first->invited }}</td>
                    <td class="d-sm-table-cell">
                        @IF($invitation->invited_first->confirmed == 1)
                            <span class="badge badge-success">CONFIRMADO</span>
                        @ELSE
                            <span class="badge badge-warning">NO CONFIRMADO</span>
                        @ENDIF
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-secondary" data-toggle="modal" data-target="#modal-mensaje" data-code="{{ $invitation->code }}">
                                <i class="far fa-comment-alt"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                @IF(!empty($invitation->invited_2))
                    <tr>
                        <td class="font-w600">{{ $invitation->code }}</td>
                        <td class="font-w600">{{ $invitation->invited_second->invited }}</td>
                        <td class="d-sm-table-cell">
                            @IF($invitation->invited_second->confirmed == 1)
                                <span class="badge badge-success">CONFIRMADO</span>
                            @ELSE
                                <span class="badge badge-warning">NO CONFIRMADO</span>
                            @ENDIF
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-secondary" data-toggle="modal" data-target="#modal-mensaje" data-code="{{ $invitation->code }}">
                                    <i class="far fa-comment-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @ENDIF

                @IF(!empty($invitation->invited_3))
                    <tr>
                        <td class="font-w600">{{ $invitation->code }}</td>
                        <td class="font-w600">{{ $invitation->invited_third->invited }}</td>
                        <td class="d-sm-table-cell">
                            @IF($invitation->invited_third->confirmed == 1)
                                <span class="badge badge-success">CONFIRMADO</span>
                            @ELSE
                                <span class="badge badge-warning">NO CONFIRMADO</span>
                            @ENDIF
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-secondary" data-toggle="modal" data-target="#modal-mensaje" data-code="{{ $invitation->code }}">
                                    <i class="far fa-comment-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @ENDIF

                @IF(!empty($invitation->invited_4))
                    <tr>
                        <td class="font-w600">{{ $invitation->code }}</td>
                        <td class="font-w600">{{ $invitation->invited_fourth->invited }}</td>
                        <td class="d-sm-table-cell">
                            @IF($invitation->invited_fourth->confirmed == 1)
                                <span class="badge badge-success">CONFIRMADO</span>
                            @ELSE
                                <span class="badge badge-warning">NO CONFIRMADO</span>
                            @ENDIF
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-secondary" data-toggle="modal" data-target="#modal-mensaje" data-code="{{ $invitation->code }}">
                                    <i class="far fa-comment-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @ENDIF

                @IF(!empty($invitation->invited_5))
                    <tr>
                        <td class="font-w600">{{ $invitation->code }}</td>
                        <td class="font-w600">{{ $invitation->invited_fifth->invited }}</td>
                        <td class="d-sm-table-cell">
                            @IF($invitation->invited_fifth->confirmed == 1)
                                <span class="badge badge-success">CONFIRMADO</span>
                            @ELSE
                                <span class="badge badge-warning">NO CONFIRMADO</span>
                            @ENDIF
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-secondary" data-toggle="modal" data-target="#modal-mensaje" data-code="{{ $invitation->code }}">
                                    <i class="far fa-comment-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @ENDIF

                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
