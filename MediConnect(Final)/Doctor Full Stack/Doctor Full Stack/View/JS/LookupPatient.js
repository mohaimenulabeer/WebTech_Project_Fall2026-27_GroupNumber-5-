let patientRequest;

// a changed ID must not keep the previous patient's name and age
function clearPatient()
{
    if(patientRequest) patientRequest.abort();
    document.getElementById("patientName").value = "";
    document.getElementById("age").value = "";
    document.getElementById("patientStatus").textContent = "";
    document.getElementById("patientIdErr").textContent = "";
}

function lookupPatient()
{
    let id = document.getElementById("patientId").value.trim();
    let status = document.getElementById("patientStatus");
    let csrf = document.querySelector('#prescriptionForm [name="csrf"]').value;
    if(patientRequest) patientRequest.abort();
    status.textContent = "";
    if(id == "") return;

    let xhttp = new XMLHttpRequest();
    patientRequest = xhttp;
    xhttp.onreadystatechange = function()
    {
        if(this.readyState != 4 || this.status == 0) return;
        let parts = this.responseText.split("|");
        if(this.status == 200 && parts[0] == "OK")
        {
            document.getElementById("age").value = parts[1];
            document.getElementById("patientName").value = parts.slice(2).join("|");
            status.textContent = "Patient found";
        }
        else if(this.status == 200 && parts[0] == "ERROR")
        {
            status.textContent = parts[1];
        }
        else
        {
            // e.g. the session expired and the login page came back
            status.textContent = "Unable to look up patient. Reload the page and try again.";
        }
    };
    xhttp.open("POST", "../../Controller/PrescriptionController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("lookupPatient=1&patientId=" + encodeURIComponent(id) + "&csrf=" + encodeURIComponent(csrf));
}
