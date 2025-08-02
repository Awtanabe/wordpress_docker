jQuery(document).ready(function($) {
  $('#sendButton').on('click', function() {
    $.ajax({
      url: ajax_object.ajax_url, // PHPから渡されたURL
      type: 'POST',
      data: {
        action: 'my_action',
        message: 'Hello from AJAX'
      },
      success: function(response) {
        console.log(response);
        alert("サーバーからの応答: " + response.received);
      }
    });
  });
});