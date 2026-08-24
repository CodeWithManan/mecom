const site_url = 'http://127.0.0.1:8000/';
$('#search_product').on('keyup', function() {
    var text = $('#search_product').val();
    if (text.length > 0) {
        $.ajax({
            url: site_url + 'search-product',
            method: 'POST',
            data: {search: text},
            beforeSend: function(xhr) {
                xhr.setRequestHeader('X-CSRF-TOKEN', $('meta[name="csrf-token"]').attr('content'));
            },
            success: function(data) {
                $('#show_search_products').html(data);
            }
        });
    } else {
        $('#show_search_products').html(''); 
    }
});
