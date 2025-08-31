$(document).ready(function(){
     $('#searching').keyup(function(){
          let input = $(this).val();
        if(input != ""){
          $.ajax({
               url:"search.php",
               method: "post",
               data: {input:input},
               success: function(data){
                $("#showdata").html(data);
               }
          })
        }else {
          $("#showdata").css("Display", "None");
        }
     })
})

