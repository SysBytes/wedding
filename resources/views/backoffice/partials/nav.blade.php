<div class="row">
    <div class="col-6 col-md-3">
        <a class="block block-rounded text-center" href="{{ route('backoffice.dashboard') }}">
            <div class="block-content">
                <p class="mt-5 mb-10">
                    <i class="fas fa-glass-cheers text-pulse fa-2x d-xl-none"></i>
                    <i class="fas fa-glass-cheers text-pulse fa-3x d-none d-xl-inline-block"></i>
                </p>
                <p class="font-w600 font-size-sm text-uppercase">Invitaciones</p>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a class="block block-rounded text-center" href="{{ route('backoffice.invitar') }}">
            <div class="block-content">
                <p class="mt-5 mb-10">
                    <i class="fas fa-mail-bulk text-pulse fa-2x d-xl-none"></i>
                    <i class="fas fa-mail-bulk text-pulse fa-3x d-none d-xl-inline-block"></i>
                </p>
                <p class="font-w600 font-size-sm text-uppercase">Invitar</p>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a class="block block-rounded text-center" href="{{ route('invitado.index') }}">
            <div class="block-content">
                <p class="mt-5 mb-10">
                    <i class="fas fa-user-friends text-pulse fa-2x d-xl-none"></i>
                    <i class="fas fa-user-friends text-pulse fa-3x d-none d-xl-inline-block"></i>
                </p>
                <p class="font-w600 font-size-sm text-uppercase">Invitados</p>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a class="block block-rounded" href="javascript:void(0)">
            <div class="block-content block-content-full">
                <div class="mt-5 mb-10 text-center">
                    <div class="font-size-h2 font-w700 mb-0 text-primary-dark">{{ $confirmed }}</div>
                    <div class="font-size-sm font-w600 text-primary-light">Confirmados</div>
                </div>
            </div>
        </a>
    </div>
</div>