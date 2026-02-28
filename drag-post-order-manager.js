jQuery(document).ready(function($){

    $('#dpom-sortable').sortable();

    $('#dpom-save').on('click', function(){

        var order = [];

        $('#dpom-sortable li').each(function(){
            order.push($(this).data('id'));
        });

        $.post(dpom_ajax.ajax_url, {
            action: 'dpom_save_order',
            order: order,
            nonce: dpom_ajax.nonce
        }, function(response){

            if(response.success){
                $('#dpom-message').html('<p style="color:green;">Order Saved Successfully!</p>');
            } else {
                $('#dpom-message').html('<p style="color:red;">Error Saving Order!</p>');
            }

        });

    });

});