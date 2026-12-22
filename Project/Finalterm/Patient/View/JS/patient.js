console.log("Patient JS Connected");

function today()
{
    let DateNow = new Date();
    let Month = ("0" + (DateNow.getMonth() + 1)).slice(-2);
    let Day = ("0" + DateNow.getDate()).slice(-2);
    return DateNow.getFullYear() + "-" + Month + "-" + Day;
}

function validName(FieldID, ErrorID)
{
    let Name = document.getElementById(FieldID).value.trim();
    let Error = document.getElementById(ErrorID);

    if(Name == "")
    {
        Error.innerHTML = "* Please enter your Full Name";
        return false;
    }
    else if(Name.length < 6)
    {
        Error.innerHTML = "* Name must contain at least 6 characters";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validDateOfBirth(FieldID, ErrorID)
{
    let BirthDate = document.getElementById(FieldID).value;
    let Error = document.getElementById(ErrorID);

    if(BirthDate == "")
    {
        Error.innerHTML = "* Please select your Date of Birth";
        return false;
    }
    else if(BirthDate > today())
    {
        Error.innerHTML = "* Date of Birth cannot be in the future";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validChoice(FieldID, ErrorID, Label)
{
    let Value = document.getElementById(FieldID).value;
    let Error = document.getElementById(ErrorID);

    if(Value == "")
    {
        Error.innerHTML = "* Please select your " + Label;
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validEmail(FieldID, ErrorID)
{
    let Email = document.getElementById(FieldID).value.trim();
    let Error = document.getElementById(ErrorID);
    let RegularExpression = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if(Email == "")
    {
        Error.innerHTML = "* Please enter your Email Address";
        return false;
    }
    else if(!RegularExpression.test(Email))
    {
        Error.innerHTML = "* Please enter a valid Email Address";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validPhone(FieldID, ErrorID, Optional)
{
    let Phone = document.getElementById(FieldID).value.trim();
    let Error = document.getElementById(ErrorID);
    let RegularExpression = /^01[0-9]{9}$/;

    if(Phone == "" && Optional == true)
    {
        Error.innerHTML = "";
        return true;
    }
    else if(Phone == "")
    {
        Error.innerHTML = "* Please enter your Mobile Number";
        return false;
    }
    else if(!RegularExpression.test(Phone))
    {
        Error.innerHTML = "* Enter an 11-digit mobile number starting with 01";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validAddress(FieldID, ErrorID)
{
    let Address = document.getElementById(FieldID).value.trim();
    let Error = document.getElementById(ErrorID);

    if(Address == "")
    {
        Error.innerHTML = "* Please enter your Address";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validPassword()
{
    let Password = document.getElementById("reg-password").value;
    let Error = document.getElementById("reg-password-error");

    if(Password == "")
    {
        Error.innerHTML = "* Please enter your Password";
        return false;
    }
    else if(Password.length < 8 || !/[A-Z]/.test(Password) || !/[a-z]/.test(Password) || !/\d/.test(Password) || !/[^a-zA-Z0-9]/.test(Password))
    {
        Error.innerHTML = "* Use 8+ characters, uppercase, lowercase, number and special character";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validConfirmPassword()
{
    let Password = document.getElementById("reg-password").value;
    let ConfirmPassword = document.getElementById("reg-confirm").value;
    let Error = document.getElementById("reg-confirm-error");

    if(ConfirmPassword == "")
    {
        Error.innerHTML = "* Please confirm your Password";
        return false;
    }
    else if(Password != ConfirmPassword)
    {
        Error.innerHTML = "* Passwords do not match";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validConsent(FieldID, ErrorID)
{
    let IsChecked = document.getElementById(FieldID).checked;
    let Error = document.getElementById(ErrorID);

    if(IsChecked == false)
    {
        Error.innerHTML = "* Please confirm the agreement";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validAppointmentDate()
{
    let DateValue = document.getElementById("book-date").value;
    let Error = document.getElementById("book-date-error");

    if(DateValue == "")
    {
        Error.innerHTML = "* Please select an Appointment Date";
        return false;
    }
    else if(DateValue < today())
    {
        Error.innerHTML = "* Please choose today or a future date";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validReason()
{
    let Reason = document.getElementById("book-reason").value.trim();
    let Error = document.getElementById("book-reason-error");

    if(Reason == "")
    {
        Error.innerHTML = "* Please enter a Reason for Visit";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function clear_errors(FormID)
{
    let Errors = document.querySelectorAll("#" + FormID + " .error-message");

    for(let i = 0; i < Errors.length; i++)
    {
        Errors[i].innerHTML = "";
    }
}

function clear_registration_errors()
{
    clear_errors("registration-form");
    document.getElementById("registration-message").innerHTML = "";
}

function clear_profile_errors()
{
    clear_errors("profile-form");
    document.getElementById("profile-message").innerHTML = "";
}

function clear_booking_errors()
{
    clear_errors("booking-form");
    document.getElementById("booking-message").innerHTML = "";
    document.getElementById("booking-message").className = "error-message";
    setTimeout(function(){
        let select = document.getElementById("book-doctor");
        select.replaceChildren(new Option("Choose doctor", ""));
        DoctorOptions.forEach(function(o){select.appendChild(o.cloneNode(true));});
        let initial = DoctorOptions.find(function(o){return o.defaultSelected;});
        select.value = initial ? initial.value : "";
        changeSpecialty();
    }, 0);
    document.getElementById("doctor-name").innerHTML = "Choose a doctor";
    document.getElementById("doctor-specialty").innerHTML = "Specialty will appear here.";
    document.getElementById("doctor-fee").innerHTML = "Not selected";
}

// PAGE 1: PATIENT REGISTRATION

function collect_registration_data()
{
    let Name = validName("reg-name", "reg-name-error");
    let BirthDate = validDateOfBirth("reg-dob", "reg-dob-error");
    let Gender = validChoice("reg-gender", "reg-gender-error", "Gender");
    let BloodGroup = validChoice("reg-blood", "reg-blood-error", "Blood Group");
    let Email = validEmail("reg-email", "reg-email-error");
    let Phone = validPhone("reg-phone", "reg-phone-error", false);
    let Address = validAddress("reg-address", "reg-address-error");
    let Emergency = validPhone("reg-emergency", "reg-emergency-error", true);
    let Password = validPassword();
    let ConfirmPassword = validConfirmPassword();
    let Consent = validConsent("reg-consent", "reg-consent-error");

    return Name && BirthDate && Gender && BloodGroup && Email && Phone && Address && Emergency && Password && ConfirmPassword && Consent;
}

if(document.getElementById("registration-form") != null)
{
    document.getElementById("reg-dob").max = today();
}

//page 2: dashboard

// page 3: profile

function collect_profile_data()
{
    let Name = validName("profile-name", "profile-name-error");
    let BirthDate = validDateOfBirth("profile-dob", "profile-dob-error");
    let Gender = validChoice("profile-gender", "profile-gender-error", "Gender");
    let BloodGroup = validChoice("profile-blood", "profile-blood-error", "Blood Group");
    let Email = validEmail("profile-email", "profile-email-error");
    let Phone = validPhone("profile-phone", "profile-phone-error", false);
    let Emergency = validPhone("profile-emergency", "profile-emergency-error", true);
    let Address = validAddress("profile-address", "profile-address-error");

    return Name && BirthDate && Gender && BloodGroup && Email && Phone && Emergency && Address;
}

function reset_profile_form()
{
    clear_profile_errors();
    
    return true;
}

if(document.getElementById("profile-form") != null)
{
    document.getElementById("profile-dob").max = today();
}

// PAGE 4: BOOK APPOINTMENT

// Options are loaded from MySQL by PHP. No hard-coded doctor list.
let DoctorOptions = [];
function changeSpecialty()
{
    let Specialty = document.getElementById("book-specialty").value;
    let Select = document.getElementById("book-doctor");
    let Previous = Select.value;
    Select.replaceChildren(new Option("Choose doctor", ""));
    DoctorOptions.forEach(function(OptionItem) {
        if (OptionItem.dataset.specialty === Specialty) Select.appendChild(OptionItem.cloneNode(true));
    });
    if (Array.from(Select.options).some(function(o){return o.value === Previous;})) Select.value = Previous;
    changeDoctor();
}
function changeDoctor()
{
    let Select = document.getElementById("book-doctor");
    let Doctor = Select.selectedOptions[0];
    document.getElementById("doctor-name").textContent = Select.value ? Doctor.textContent : "Choose a doctor";
    document.getElementById("doctor-specialty").textContent = document.getElementById("book-specialty").value || "Specialty will appear here.";
    document.getElementById("doctor-fee").textContent = Select.value ? Doctor.dataset.fee : "Not selected";
}

function collect_booking_data()
{
    let Specialty = validChoice("book-specialty", "book-specialty-error", "Specialty");
    let Doctor = validChoice("book-doctor", "book-doctor-error", "Doctor");
    let Date = validAppointmentDate();
    let Time = validChoice("book-time", "book-time-error", "Preferred Time");
    let Reason = validReason();
    let Consent = validConsent("book-confirm", "book-confirm-error");
    let Message = document.getElementById("booking-message");

    return Specialty && Doctor && Date && Time && Reason && Consent;
}

if(document.getElementById("booking-form") != null)
{
    document.getElementById("book-date").min = today();
    DoctorOptions = Array.from(document.getElementById("book-doctor").options).filter(function(o){return o.value !== "";});
    changeSpecialty();
    document.getElementById("book-specialty").addEventListener("change", changeSpecialty);
    document.getElementById("book-doctor").addEventListener("change", changeDoctor);
}


function filterTable(TableID, SearchID, FilterID, StatusColumn, EmptyID)
{
    let TableBody = document.getElementById(TableID);
    let Search = document.getElementById(SearchID).value.toLowerCase();
    let Filter = "";
    let Visible = 0;

    if(FilterID != "")
    {
        Filter = document.getElementById(FilterID).value;
    }

    let Rows = TableBody.querySelectorAll("tr");
    for(let i = 0; i < Rows.length; i++)
    {
        let Text = Rows[i].textContent.toLowerCase();
        let Status = "";

        if(StatusColumn >= 0 && Rows[i].cells.length > StatusColumn)
        {
            Status = Rows[i].cells[StatusColumn].textContent.trim();
        }

        if(Text.includes(Search) && (Filter == "" || Status == Filter))
        {
            Rows[i].hidden = false;
            Visible++;
        }
        else
        {
            Rows[i].hidden = true;
        }
    }

    document.getElementById(EmptyID).hidden = Visible > 0;
}

// page 5 appointments

function displayAppointments()
{
    filterTable("appointments-table", "appointment-search", "appointment-filter", 5, "appointments-empty");
}

if(document.getElementById("appointments-table") != null)
{
    document.getElementById("appointment-search").addEventListener("input", displayAppointments);
    document.getElementById("appointment-filter").addEventListener("change", displayAppointments);
    displayAppointments();
}

// page 6: medical records

function displayRecords()
{
    filterTable("records-table", "record-search", "", -1, "records-empty");
}

function printPage()
{
    window.print();
}

if(document.getElementById("records-table") != null)
{
    document.getElementById("record-search").addEventListener("input", displayRecords);
    document.getElementById("record-print").addEventListener("click", printPage);
    displayRecords();
}

// Page 7: prescription

if(document.getElementById("prescriptions-table") != null)
{
    document.getElementById("prescription-print").addEventListener("click", printPage);
}

// page 8 : bills and payment

function displayBills()
{
    filterTable("bills-table", "bill-search", "bill-filter", 4, "bills-empty");
}

if(document.getElementById("bills-table") != null)
{
    document.getElementById("bill-search").addEventListener("input", displayBills);
    document.getElementById("bill-filter").addEventListener("change", displayBills);
    document.getElementById("bill-print").addEventListener("click", printPage);
    displayBills();
}

