@extends('layouts.login')

@section('css_after')
    
@endsection

@section('js_after')

@endsection

@section('content')
<div class="bg-image bg-login">
    <div class="row mx-0 justify-content-center">
        <div class="hero-static col-lg-6 col-xl-4">
            <div class="content content-full overflow-hidden">
                <!-- Header -->
                <div class="py-30 text-center">
                    <a class="link-effect text-pulse-light font-w700" href="{{ route('home') }}">
                        <i class="si si-heart"></i>
                        <span class="font-size-xl text-earth">Yeya</span>&amp;<span class="font-size-xl text-earth">Memo</span>
                    </a>
                    <h1 class="h4 font-w700 mt-30 mb-10">¡Bienvenidos!</h1>
                    <h2 class="h5 font-w400 text-muted mb-0">Ingresa tu número de invitación</h2>
                </div>
                <!-- END Header -->

                <!-- Unlock Form -->
                
                <form class="js-validation-lock" action="{{ route('validar') }}" method="post">
                    {{ csrf_field() }}
                    <div class="block block-themed block-rounded block-shadow">
                        <div class="block-content">
                            @if(Session::has('no-invitation')) 
                                <div class="alert alert-warning alert-dismissible py-20 mb-0">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <strong>¡ATENCIÓN!</strong> {!! session('no-invitation') !!}
                                </div>
                            @endif 
                            <div class="form-group row">
                                <div class="col-12">
                                    <label for="invitation_code">Invitación</label>
                                    <input type="password" class="form-control" id="invitation_code" name="invitation_code">
                                </div>
                            </div>
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-login btn-alt-danger">
                                    <i class="si si-lock-open mr-10"></i> Ingresar
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- END Unlock Form -->
            </div>
        </div>
    </div>
</div>
@endsection