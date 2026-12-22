<?php
if (!defined("PATIENT_PAGE")) { http_response_code(403); exit; }
$page = 'bookAppointment';
require_once __DIR__ . "/Common.php";
if(isset($_POST["checkSlot"]))
{
    $doctor = findRow($model->doctors(), (int)input("doctorId"));
    $date = input("date"); $time = input("time");
    if(!$doctor || !validDate($date) || $date > '2099-12-31' || !in_array($time,['09:00','10:00','11:30','14:00'],true) || ($date.' '.$time.':00') <= $now)
        echo "Choose a valid future slot.";
    else if(!$model->scheduleAllows((int)$doctor['id'],$date,$time,input("type"),(int)input("appointmentId"))) echo "Outside doctor schedule or daily limit reached.";
    else if($model->slotTaken($id,(int)$doctor['id'],$date,$time,(int)input('appointmentId')))
        echo "Slot Already Booked";
    else echo "<span class='ajax-success'>Slot Available</span>";
    exit();
}
if ($isPost) {
            foreach (['specialty','doctorId','date','time','type','reason','symptoms','confirm'] as $key) $old[$key]=input($key);
            $doctor=findRow($model->doctors(),(int)$old['doctorId']);
            if (!$doctor || $doctor['specialty']!==$old['specialty']) $errors[]='Select an available doctor in the chosen specialty.';
            if (!validDate($old['date']) || $old['date'] > '2099-12-31' || ($old['date'].' '.$old['time'].':00') <= $now) $errors[]='Choose a future appointment date and time.';
            if (!in_array($old['time'],['09:00','10:00','11:30','14:00'],true)) $errors[]='Choose a valid time slot.';
            if (!in_array($old['type'],['In-person','Online'],true)) $errors[]='Choose a visit type.';
            if ($old['reason']==='' || strlen($old['reason'])>255 || strlen($old['symptoms'])>2000) $errors[]='Enter a reason (up to 255 bytes) and optional notes (up to 2000 bytes).';
            if ($old['confirm']!=='1') $errors[]='Confirm the appointment request.';
            $editId=(int)input('appointmentId');
            if (!$errors && !$model->scheduleAllows((int)$doctor['id'],$old['date'],$old['time'],$old['type'],$editId)) $errors[]='Outside doctor schedule or daily limit reached.';
            if (!$errors) {
                try {
                    if ($editId>0) {
                        if (!$model->reschedule($id,$editId,$old,$now)) { $errors[]='This appointment cannot be rescheduled.'; }
                        else { flash('Appointment rescheduled. Awaiting confirmation.'); redirect('myAppointment'); }
                    } else { $model->book($id,$old); flash('Appointment requested successfully.'); redirect('myAppointment'); }
                } catch (mysqli_sql_exception $ex) { if ($ex->getCode()!==1062) throw $ex; $errors[]='The selected slot is already booked for you or the doctor.'; }
            }
}
$appointments=$model->appointments($id);
            $doctors=$model->doctors();
            $editId=$isPost ? (int)input('appointmentId') : (int)($_GET['edit'] ?? 0);
            if ($editId>0) {
                $edit=findRow($appointments,$editId);
                if (!$edit || !futureAppointment($edit,$now)) { flash('This appointment cannot be rescheduled.'); redirect('myAppointment'); }
                if (!$isPost) $old=['specialty'=>$edit['specialty'],'doctorId'=>$edit['doctor_id'],'date'=>$edit['visit_date'],'time'=>substr($edit['visit_time'],0,5),'type'=>$edit['visit_type'],'reason'=>$edit['reason'],'symptoms'=>$edit['symptoms']];
            }
