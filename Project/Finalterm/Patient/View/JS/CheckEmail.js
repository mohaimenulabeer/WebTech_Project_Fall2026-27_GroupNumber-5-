let emailRequest;
function CheckEmail(field, page)
{
    let email = field.value;
    let response = document.getElementById(field.id + "-response");
    let csrf = field.form.querySelector('[name="csrf"]').value;
    if(emailRequest) emailRequest.abort();
    response.innerHTML = "";
    if(!email || !field.validity.valid) return;
    let xhttp = new XMLHttpRequest();
    emailRequest = xhttp;
    xhttp.onreadystatechange = function(){
        if(emailRequest !== xhttp || field.value !== email) return;
        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText === "<span class='ajax-success'>Email Available</span>" ? this.responseText : "";
            if(!response.innerHTML) response.textContent = this.responseText === "Email Already Exists" ? this.responseText : "Unable to check email.";
        }
        else if(this.readyState == 4 && this.status != 0)
        {
            response.textContent = "Unable to check email.";
        }
    }
    xhttp.open("POST", "../../Controller/" + page + "Controller.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=1&email=" + encodeURIComponent(email) + "&csrf=" + encodeURIComponent(csrf));
}
