var showModal = (function(){

	var init = function(){

        $('[data-toggle="modal"]').on('click', function(){

            var _modal = $(this).attr('data-target');
            var _invitation = $(this).attr('data-code');
            $(_modal).find('span.invitation_code').html(_invitation);
            $(_modal).modal("show");
            
        });

        $('[data-dismiss="modal"]').on('click', function(){
            var _modal = $(this).parents('.modal');
            $(_modal).modal("hide");
        });

        // $('#modal-mensaje').on('shown.bs.modal', function (event) {
        //     var modal = $(this);

        //     console.log(event);

        //     var _invitation = $(button).attr('data-code');
            

        //     alert(_invitation);

        //     modal.find('span.invitation_code').html(_invitation);
        // })
    };

    init();



})(jQuery);