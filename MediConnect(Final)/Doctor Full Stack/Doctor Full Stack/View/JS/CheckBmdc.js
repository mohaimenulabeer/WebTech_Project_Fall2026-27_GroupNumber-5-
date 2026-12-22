let bmdcRequest;

function clearBmdcStatus()
{
    if(bmdcRequest) bmdcRequest.abort();
    document.getElementById("bmdcStatus").textContent = "";
    document.getElementById("bmdcErr").textContent = "";
}

function checkBmdc()
{
    let bmdc = document.getElementById("bmdc").value.trim();
    let status = document.getElementById("bmdcStatus");
    clearBmdcStatus();
    if(bmdc == "") return;

    let xhttp = new XMLHttpRequest();
    bmdcRequest = xhttp;
    xhttp.onreadystatechange = function()
    {
        // status 0 means the request was aborted or never reached the server
        if(this.readyState != 4 || this.status == 0) return;
        status.textContent = this.status == 200 ? this.responseText : "Unable to check BMDC number";
    };
    xhttp.open("POST", "../../Controller/RegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkBmdc=1&bmdc=" + encodeURIComponent(bmdc));
}
