count = 1;
$(document).ready(function() {
    $(".enter-mail-id").keydown(function (e) {
        if (e.keyCode == 32) {
            var getValue = $(this).val().trim();
            $('.all-mail').append('<div class="email-ids"><span class="value">'+ getValue +'</span> <span class="delete-email"><i class="material-icons small">delete</i></span><input type="hidden" value="'+ getValue +'" name="email' + count + '"/></div>');
            if(count == 1){
                $('.email-ids').css('background', '#00e676');
                $('.email-ids').addClass('color');
            }
            $(this).val('');

            count++;
        }
    });
    $(document).on('click','.delete-email',function(){
        $(this).parent().remove();
        elems = $('.all-mail').children();
        colorCount = 0;
        for(i=0; i<elems.length; i++){
            console.log(elems[i]);
            if($(elems[i]).hasClass('color')){
                colorCount++
            }
        }
        if(colorCount == 0){
            $(elems[elems.length-1]).css('background', '#00e676');
        }
    });
    $(document).on('click','.email-ids',function(e){
        if($(e.target).hasClass('value') || $(e.target).hasClass('email-ids')){
            $(".email-ids").css('background', '#90caf9');
            $(this).css('background', '#00e676');
        }

    });
});
