function LoadDoctors()
{
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200)
        {
            let doctors;
            try { doctors = JSON.parse(this.responseText); } catch(error) { return; }
            if (!Array.isArray(doctors)) return;
            let doctorSelect = document.getElementById("book-doctor");
            let specialtySelect = document.getElementById("book-specialty");
            let previousDoctor = doctorSelect.value;
            let previousSpecialty = specialtySelect.value;
            let defaultDoctor = DoctorOptions.find(function(o){return o.defaultSelected;});
            let defaultSpecialty = Array.from(specialtySelect.options).find(function(o){return o.defaultSelected;});
            specialtySelect.replaceChildren(new Option("Select specialty", ""));
            Array.from(new Set(doctors.map(function(d){return d.specialty;}))).forEach(function(s){
                specialtySelect.add(new Option(s,s,!!defaultSpecialty && defaultSpecialty.value===s,false));
            });
            specialtySelect.value = previousSpecialty;
            DoctorOptions = doctors.map(function(d){
                let option = new Option(d.name,String(d.id),!!defaultDoctor && defaultDoctor.value===String(d.id),false);
                option.dataset.specialty = d.specialty;
                option.dataset.fee = "BDT " + Number(d.fee).toLocaleString("en-US",{minimumFractionDigits:2,maximumFractionDigits:2});
                return option;
            });
            doctorSelect.replaceChildren(new Option("Choose doctor", ""));
            DoctorOptions.forEach(function(o){doctorSelect.appendChild(o.cloneNode(true));});
            doctorSelect.value = previousDoctor;
            changeSpecialty();
        }
    }
    xhttp.open("GET", "Doctors.php", true);
    xhttp.send();
}
LoadDoctors();

let slotRequest;
function CheckSlot()
{
    let form = document.getElementById("booking-form");
    let response = document.getElementById("slot-response");
    if(slotRequest) slotRequest.abort();
    response.textContent = "";
    if(!form.doctorId.value || !form.date.value || !form.time.value) return;
    let xhttp = new XMLHttpRequest();
    slotRequest = xhttp;
    xhttp.onreadystatechange = function(){
        if(slotRequest !== xhttp) return;
        if(this.readyState == 4 && this.status == 200)
        {
            if(this.responseText === "<span class='ajax-success'>Slot Available</span>") response.innerHTML = this.responseText;
            else response.textContent = ["Slot Already Booked", "Choose a valid future slot.", "Outside doctor schedule or daily limit reached."].includes(this.responseText) ? this.responseText : "Unable to check slot.";
        }
        else if(this.readyState == 4 && this.status != 0) response.textContent = "Unable to check slot.";
    }
    xhttp.open("POST", "BookAppointment.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkSlot=1&doctorId=" + encodeURIComponent(form.doctorId.value) + "&date=" + encodeURIComponent(form.date.value) + "&time=" + encodeURIComponent(form.time.value) + "&type=" + encodeURIComponent(form.type.value) + "&appointmentId=" + encodeURIComponent(form.appointmentId ? form.appointmentId.value : "0") + "&csrf=" + encodeURIComponent(form.csrf.value));
}
["book-specialty", "book-doctor", "book-date", "book-time", "book-type"].forEach(function(id){
    document.getElementById(id).addEventListener("change", CheckSlot);
});
document.getElementById("booking-form").addEventListener("reset", function(){ if(slotRequest) slotRequest.abort(); document.getElementById("slot-response").textContent = ""; });
