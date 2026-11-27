<div class="container">
    <div class="section-title">
        <h2>Confirmación</h2>
        <p class="intro">Casarse es de locos, pero es que nos queremos con locura. Por eso, el próximo <u><i>Sábado 10 de Diciembre</i></u>, lo vamos a celebrar con una fiesta y queremos que nos acompeñen. ¡Confirmanos!</p>
    </div>

    <div class="row">
        <!-- RSVP Form -->
        @IF(!empty($invitation->invited_1))
            <div class="col-md-12">
                <div class="messages"></div>
            </div>

            <div class="controls confirmed-list">
                <div class="confirmed-item item-name">
                    <div class="form-group">
                        <input id="form_name" type="text" name="invited" class="form-control" placeholder="Full Name" value="{{ $invitation->invited_first->invited }}" readonly>
                        <i class="form-control-icon fa fa-user"></i>
                    </div>
                </div>
                <div class="confirmed-item item-buttom">
                    @IF($invitation->invited_first->confirmed == 0)
                        <button class="btn-confirm" data-invited="{{ $invitation->invited_1 }}">Confirmar</button>
                    @ELSE
                        <button class="btn-confirmed">Confirmado</button>
                    @ENDIF
                </div>
            </div>
        @ENDIF

        @IF(!empty($invitation->invited_2))
            <div class="col-md-12">
                <div class="messages"></div>
            </div>

            <div class="controls confirmed-list">
                <div class="confirmed-item item-name">
                    <div class="form-group">
                        <input id="form_name" type="text" name="invited" class="form-control" placeholder="Full Name" value="{{ $invitation->invited_second->invited }}" readonly>
                        <i class="form-control-icon fa fa-user"></i>
                    </div>
                </div>
                <div class="confirmed-item item-buttom">
                    @IF($invitation->invited_second->confirmed == 0)
                        <button class="btn-confirm" data-invited="{{ $invitation->invited_2 }}">Confirmar</button>
                    @ELSE
                        <button class="btn-confirmed">Confirmado</button>
                    @ENDIF
                    
                </div>
            </div>
        @ENDIF

        @IF(!empty($invitation->invited_3))
            <div class="col-md-12">
                <div class="messages"></div>
            </div>

            <div class="controls confirmed-list">
                <div class="confirmed-item item-name">
                    <div class="form-group">
                        <input id="form_name" type="text" name="invited" class="form-control" placeholder="Full Name" value="{{ $invitation->invited_third->invited }}" readonly>
                        <i class="form-control-icon fa fa-user"></i>
                    </div>
                </div>
                <div class="confirmed-item item-buttom">
                    @IF($invitation->invited_third->confirmed == 0)
                        <button class="btn-confirm" data-invited="{{ $invitation->invited_3 }}">Confirmar</button>
                    @ELSE
                        <button class="btn-confirmed">Confirmado</button>
                    @ENDIF
                </div>
            </div>
        @ENDIF

        @IF(!empty($invitation->invited_4))
            <div class="col-md-12">
                <div class="messages"></div>
            </div>

            <div class="controls confirmed-list">
                <div class="confirmed-item item-name">
                    <div class="form-group">
                        <input id="form_name" type="text" name="invited" class="form-control" placeholder="Full Name" value="{{ $invitation->invited_fourth->invited }}" readonly>
                        <i class="form-control-icon fa fa-user"></i>
                    </div>
                </div>
                <div class="confirmed-item item-buttom">
                    @IF($invitation->invited_fourth->confirmed == 0)
                        <button class="btn-confirm" data-invited="{{ $invitation->invited_4 }}">Confirmar</button>
                    @ELSE
                        <button class="btn-confirmed">Confirmado</button>
                    @ENDIF
                </div>
            </div>
        @ENDIF
        
        @IF(!empty($invitation->invited_5))
            <div class="col-md-12">
                <div class="messages"></div>
            </div>

            <div class="controls confirmed-list">
                <div class="confirmed-item item-name">
                    <div class="form-group">
                        <input id="form_name" type="text" name="invited" class="form-control" placeholder="Full Name" value="{{ $invitation->invited_fifth->invited }}" readonly>
                        <i class="form-control-icon fa fa-user"></i>
                    </div>
                </div>
                <div class="confirmed-item item-buttom">
                    @IF($invitation->invited_fifth->confirmed == 0)
                        <button class="btn-confirm" data-invited="{{ $invitation->invited_5 }}">Confirmar</button>
                    @ELSE
                        <button class="btn-confirmed">Confirmado</button>
                    @ENDIF
                </div>
            </div>
        @ENDIF

    </div>
</div>