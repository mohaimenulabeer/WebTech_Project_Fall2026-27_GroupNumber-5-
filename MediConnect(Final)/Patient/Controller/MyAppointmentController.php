<?php
if (!defined("PATIENT_PAGE")) { http_response_code(403); exit; }
$page = 'myAppointment';
require_once __DIR__ . "/Common.php";
if(isset($_POST["cancelAppointment"]))
{
    if($model->cancel($id,(int)input('appointmentId'),$now)) echo "Cancelled";
    else { http_response_code(409); echo "This appointment cannot be cancelled."; }
    exit();
}
if ($isPost) {
            if (input('action')==='cancel' && $model->cancel($id,(int)input('appointmentId'),$now)) flash('Appointment cancelled.');
            else flash('This appointment cannot be cancelled.');
            redirect('myAppointment');
}
$appointments=$model->appointments($id);
