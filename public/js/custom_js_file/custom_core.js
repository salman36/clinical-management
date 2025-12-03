document.addEventListener("DOMContentLoaded", function(event) { 
    $('.chosen').chosen();
        $('.select2').select2({
            theme: "bootstrap",
            width: "100%",
           
            allowHtml: true
        });
  });