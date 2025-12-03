document.addEventListener("DOMContentLoaded", function(event) { 
    $('.chosen').chosen();
    $('select').select2({
        theme: "bootstrap",
        width: "100%",
        templateSelection: iformat,
        templateResult: iformat,
        allowHtml: true
    });
    

    
  });