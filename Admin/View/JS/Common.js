function togglePassword(id, checkbox) { var field=document.getElementById(id); if(field) field.type=checkbox.checked?'text':'password'; }
function CheckUser() {
    var username=document.getElementById('EmployeeID'); var response=document.getElementById('userresponse');
    if(!username || !response || username.value.trim()===''){ if(response) response.textContent=''; return; }
    var xhttp=new XMLHttpRequest();
    xhttp.onreadystatechange=function(){ if(this.readyState===4){ response.textContent=this.status===200?this.responseText:'Unable to check Admin ID right now.'; } };
    xhttp.open('POST','../../Controller/RegistrationController.php',true);
    xhttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xhttp.send('checkUser=1&username='+encodeURIComponent(username.value.trim()));
}
function validateLoginForm(){var id=document.getElementById('AdminID'),pw=document.getElementById('Password'),cap=document.getElementById('Captcha');if(!id.value.trim()||!pw.value||!cap.value){alert('Please complete all login fields.');return false;}return true;}
function validateRegistrationForm(){var required=['FullName','OfficialEmail','Password','EmployeeID','Department','AuthCode','JoiningDate','Captcha'];for(var i=0;i<required.length;i++){var el=document.getElementById(required[i]);if(!el||!el.value.trim()){alert('Please complete all required fields.');return false;}}if(document.getElementById('Password').value.length<8){alert('Password must contain at least 8 characters.');return false;}if(!document.querySelector('input[name="agree_terms"]').checked){alert('Please accept the terms and conditions.');return false;}return true;}
function validateDoctorForm(){var ids=['StaffID','StaffName','StaffDetail','StaffPhone'];for(var i=0;i<ids.length;i++){if(!document.getElementById(ids[i]).value.trim()){alert('Please fill in all required doctor fields.');return false;}}return true;}
