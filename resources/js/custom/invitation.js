var generatedInvitation = (function(){

	var init = function(){

        $('.btn-confirm').on('click', function(){

            var button = $(this);
            var _invited = button.attr('data-invited');

            $.ajax({
                url: "/confirmed/"+_invited,
                type: 'GET',
                async: false,
                success: function (response) {
                    $(button).removeAttr('data-invited');
                    $(button).removeClass('btn-confirm');
                    $(button).addClass('btn-confirmed');
                    $(button).html('Confirmado');
                    
                },
                error:function(response){
                    //$('[data-toggle="subject-cancel"]').click();
                    console.log(response);
                }
            })
       
           
        });
    };

    init();

})(jQuery);