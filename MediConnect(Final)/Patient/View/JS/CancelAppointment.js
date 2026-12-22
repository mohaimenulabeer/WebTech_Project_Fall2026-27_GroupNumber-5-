function CancelAppointment(form)
{
    if(!confirm("Cancel this appointment?")) return false;
    let button = form.querySelector("button");
    button.disabled = true;
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200 && this.responseText == "Cancelled")
        {
            let row = form.closest("tr");
            row.cells[5].innerHTML = '<span class="status status-cancelled">Cancelled</span>';
            row.cells[6].textContent = "No action";
            displayAppointments();
        }
        else if(this.readyState == 4)
        {
            button.disabled = false;
            alert("Unable to cancel appointment. Reload the page and try again.");
        }
    }
    xhttp.open("POST", "MyAppointment.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("cancelAppointment=1&appointmentId=" + encodeURIComponent(form.appointmentId.value) + "&csrf=" + encodeURIComponent(form.csrf.value));
    return false;
}
