$(document).ready(function(){
    function clearErrors(){ $(".error").text(""); }
    $("#registrationForm").on("submit",function(e){
        clearErrors();
        let ok=true;
        if(!$("#first_name").val().trim()){ $("#err_first_name").text("Required"); ok=false; }
        if(!$("#last_name").val().trim()){ $("#err_last_name").text("Required"); ok=false; }
        if(!$("#email").val().trim()){ $("#err_email").text("Required"); ok=false; }
        if(!$("#phone").val().trim().match(/^[0-9]{10}$/)){ $("#err_phone").text("Enter 10-digit"); ok=false; }
        if(!$("#dob").val()){ $("#err_dob").text("Required"); ok=false; }
        if(!$("#course").val()){ $("#err_course").text("Select course"); ok=false; }
        if(!$("input[name='gender']:checked").val()){ $("#err_gender").text("Select gender"); ok=false; }
        if(!$("#terms").is(":checked")){ $("#err_terms").text("Required"); ok=false; }
        if(!ok) e.preventDefault();
    });
});
