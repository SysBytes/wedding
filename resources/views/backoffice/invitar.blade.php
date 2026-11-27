@extends('layouts.backoffice')

@section('css_after')
    <link rel="stylesheet" href="{{ asset('js/plugins/select2/css/select2.min.css') }}">
@endsection

@section('js_after')
    <script src="{{ asset('js/plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('js/plugins/jquery-auto-complete/jquery.auto-complete.min.js') }}"></script>

    <!-- Page JS Code -->
    {{-- <script src="{{ asset('js/pages/be_forms_plugins.js') }}"></script> --}}

    <!-- Page JS Helpers (Flatpickr + BS Datepicker + BS Colorpicker + BS Maxlength + Select2 + Masked Input + Range Sliders + Tags Inputs plugins) -->
    <script>jQuery(function(){ Codebase.helpers(['select2']); });</script>
    
@endsection

@section('content')
<h2 class="content-heading">Invitar</h2>
<div class="row">
    <div class="col-12">
        <!-- Default Elements -->
        <div class="block">
            <div class="block-header block-header-default">
                <h3 class="block-title">Crea la invitación</h3>
            </div>
            <div class="block-content">
                <form action="{{ route('backoffice.create') }}" method="post">
                {{ csrf_field() }}
                    <div class="form-group row">
                        <label class="col-12 col-form-label">Genera una invitación hasta con un máximo de 5 personas</label>
                        <div class="col-md-4 mb-10">
                            <select class="js-select2 form-control form-control-lg" id="invited_1" name="invited_1" data-placeholder="Invitado 1" required>
                                <option></option>
                                @foreach($inviteds as $invited)
                                    <option value="{{ $invited->invited_id }}">{{ $invited->invited }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-10">
                            <select class="js-select2 form-control form-control-lg" id="invited_2" name="invited_2" data-placeholder="Invitado 2">
                                <option></option>
                                @foreach($inviteds as $invited)
                                    <option value="{{ $invited->invited_id }}">{{ $invited->invited }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-10">
                            <select class="js-select2 form-control form-control-lg" id="invited_3" name="invited_3" data-placeholder="Invitado 3">
                                <option></option>
                                @foreach($inviteds as $invited)
                                    <option value="{{ $invited->invited_id }}">{{ $invited->invited }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-md-4 mb-10">
                            <select class="js-select2 form-control form-control-lg" id="invited_4" name="invited_4" data-placeholder="Invitado 4">
                                <option></option>
                                @foreach($inviteds as $invited)
                                    <option value="{{ $invited->invited_id }}">{{ $invited->invited }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-10">
                            <select class="js-select2 form-control form-control-lg" id="invited_5" name="invited_5" data-placeholder="Invitado 5">
                                <option></option>
                                @foreach($inviteds as $invited)
                                    <option value="{{ $invited->invited_id }}">{{ $invited->invited }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-10">
                            
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-alt-primary">Generar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- END Default Elements -->
    </div>
</div>

@endsection
