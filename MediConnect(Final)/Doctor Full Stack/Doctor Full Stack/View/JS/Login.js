function togglePassword()
{
    let password = document.getElementById("password");
    if(document.getElementById("showPass").checked)
    {
        password.type = "text";
    }
    else
    {
        password.type = "password";
    }
}
