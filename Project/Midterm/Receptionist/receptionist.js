
const KEY = 'mediconnect_receptionist_v1';

const demo = {
    patients: [
        {
            id: 'P001',
            name: 'Rahim Ahmed',
            phone: '01711000001',
            email: 'rahim@example.com',
            dob: '1995-04-12',
            gender: 'Male',
            blood: 'O+',
            address: 'Dhaka'
        },
        {
            id: 'P002',
            name: 'Fatima Khan',
            phone: '01711000002',
            email: 'fatima@example.com',
            dob: '1999-08-22',
            gender: 'Female',
            blood: 'A+',
            address: 'Dhaka'
        },
        {
            id: 'P003',
            name: 'Karim Uddin',
            phone: '01711000003',
            email: 'karim@example.com',
            dob: '1988-02-14',
            gender: 'Male',
            blood: 'B+',
            address: 'Uttara'
        }
    ],
    doctors: [
        { id: 'D001', name: 'Dr. Tanvir Hasan', specialty: 'General Medicine' },
        { id: 'D002', name: 'Dr. Sarah Karim', specialty: 'Cardiology' },
        { id: 'D003', name: 'Dr. Nusrat Jahan', specialty: 'Dermatology' }
    ],
    appointments: [
        {
            id: 'A001',
            patientId: 'P001',
            doctorId: 'D001',
            date: today(),
            time: '10:30',
            reason: 'Fever',
            status: 'Scheduled'
        },
        {
            id: 'A002',
            patientId: 'P002',
            doctorId: 'D002',
            date: today(),
            time: '11:00',
            reason: 'Follow-up',
            status: 'Checked-in'
        },
        {
            id: 'A003',
            patientId: 'P003',
            doctorId: 'D003',
            date: today(),
            time: '14:30',
            reason: 'Consultation',
            status: 'Scheduled'
        }
    ],
    bills: [
        {
            id: 'B001',
            patientId: 'P002',
            appointmentId: 'A002',
            amount: 1200,
            description: 'Consultation',
            status: 'Paid',
            method: 'Cash',
            date: today()
        }
    ]
};

function today() {
    return new Date().toLocaleDateString('en-CA')
}

function load() {
    try {
        const x = JSON.parse(localStorage.getItem(KEY));
        return x && Array.isArray(x.patients) && Array.isArray(x.appointments) && Array.isArray(x.bills) ? x : structuredClone(demo)
    } catch {
        return structuredClone(demo)
    }
}

let db = load();

function save() {
    localStorage.setItem(KEY, JSON.stringify(db))
}

function nextId(arr, prefix) {
    return prefix + String(Math.max(0, ...arr.map(x => Number(x.id.slice(1)) || 0)) + 1).padStart(3, '0')
}

function safe(v) {
    return String(v ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    }[c]))
}

function patient(id) {
    return db.patients.find(x => x.id === id)
}

function doctor(id) {
    return db.doctors.find(x => x.id === id)
}

function pill(s) {
    return `<span class="pill ${safe(s.toLowerCase().replaceAll(' ', '-'))}">${safe(s)}</span>`
}

function notify(message, error = false) {
    const n = document.getElementById('notice');
    if (n) {
        n.innerHTML = `<div class="notice ${error ? 'error' : ''}">${safe(message)}</div>`;
        window.scrollTo({ top: 0, behavior: 'smooth' })
    }
}

function selectOptions(items, selected = '', label = 'name') {
    return items.map(x => `<option value="${safe(x.id)}" ${x.id === selected ? 'selected' : ''}>${safe(x[label])} (${safe(x.id)})</option>`).join('')
}

function init() {
    const page = document.body.dataset.page;

    document.querySelectorAll('aside a').forEach(a => {
        if (a.getAttribute('href') === location.pathname.split('/').pop()) a.classList.add('active')
    });

    if (page === 'dashboard') renderDashboard();
    if (page === 'patients') renderPatients();
    if (page === 'register') registerPatient();
    if (page === 'book') bookAppointment();
    if (page === 'appointments') renderAppointments();
    if (page === 'checkin') checkIn();
    if (page === 'billing') renderBilling()
}

function renderDashboard() {
    const todayA = db.appointments.filter(a => a.date === today());

    document.getElementById('stats').innerHTML = [
        ['Today’s Appointments', todayA.length],
        ['Checked In', todayA.filter(a => a.status === 'Checked-in').length],
        ['Waiting', todayA.filter(a => a.status === 'Scheduled').length],
        ['Completed', todayA.filter(a => a.status === 'Completed').length]
    ].map(([k, v]) => `<div class="card"><small>${k}</small><strong>${v}</strong></div>`).join('');

    document.getElementById('recent').innerHTML = rows(todayA.slice(0, 8));
    document.getElementById('patientCount').textContent = db.patients.length
}

function rows(items) {
    return items.map(a => `<tr><td>${safe(a.id)}</td><td>${safe(patient(a.patientId)?.name || 'Unknown')}</td><td>${safe(doctor(a.doctorId)?.name || 'Unknown')}</td><td>${safe(a.date)} ${safe(a.time)}</td><td>${pill(a.status)}</td><td><a class="btn small" href="appointments.html">Manage</a></td></tr>`).join('') || '<tr><td colspan="6">No appointments found.</td></tr>'
}

function registerPatient() {
    const f = document.getElementById('patientForm');

    f.onsubmit = e => {
        e.preventDefault();

        if (!f.reportValidity()) return;

        const x = Object.fromEntries(new FormData(f));

        if (db.patients.some(p => p.phone === x.phone)) {
            notify('A patient with this phone number already exists.', true);
            return
        }

        db.patients.push({ id: nextId(db.patients, 'P'), ...x });
        save();
        f.reset();
        notify('Patient registered successfully.')
    }
}

function renderPatients() {
    const q = document.getElementById('search');
    const target = document.getElementById('list');

    function draw() {
        const v = q.value.toLowerCase();

        target.innerHTML = db.patients.filter(p => [
            p.name,
            p.id,
            p.phone,
            p.email
        ].some(s => String(s || '').toLowerCase().includes(v))).map(p => `<tr><td>${safe(p.id)}</td><td>${safe(p.name)}</td><td>${safe(p.phone)}</td><td>${safe(p.email)}</td><td>${safe(p.gender)}</td><td><button class="btn small" data-edit="${safe(p.id)}">Edit</button></td></tr>`).join('') || '<tr><td colspan="6">No patients found.</td></tr>'
    }

    q.oninput = draw;

    target.onclick = e => {
        const id = e.target.dataset.edit;

        if (!id) return;

        const p = patient(id);

        document.getElementById('editId').value = id;

        for (const k of [
            'name',
            'phone',
            'email',
            'dob',
            'gender',
            'blood',
            'address'
        ]) document.getElementById('edit_' + k).value = p[k] || '';

        document.getElementById('editor').hidden = false
    };

    document.getElementById('editForm').onsubmit = e => {
        e.preventDefault();

        const f = e.target, p = patient(document.getElementById('editId').value);
        const x = Object.fromEntries(new FormData(f));

        if (db.patients.some(t => t.id !== p.id && t.phone === x.phone)) {
            notify('Phone number already in use.', true);
            return
        }

        Object.assign(p, x);
        save();
        document.getElementById('editor').hidden = true;
        draw();
        notify('Patient updated.')
    };

    draw()
}

function bookAppointment() {
    const f = document.getElementById('bookingForm');

    document.getElementById('patientId').innerHTML = selectOptions(db.patients);
    document.getElementById('doctorId').innerHTML = selectOptions(db.doctors);
    document.getElementById('date').min = today();

    f.onsubmit = e => {
        e.preventDefault();

        const x = Object.fromEntries(new FormData(f));

        if (x.date < today()) {
            notify('Choose today or a future date.', true);
            return
        }

        if (conflict(x)) {
            notify('Doctor already has an appointment at this date and time.', true);
            return
        }

        db.appointments.push({ id: nextId(db.appointments, 'A'), ...x, status: 'Scheduled' });
        save();
        f.reset();
        notify('Appointment booked successfully.')
    }
}

function conflict(x, except = '') {
    return db.appointments.some(a => a.id !== except && a.doctorId === x.doctorId && a.date === x.date && a.time === x.time && a.status !== 'Cancelled')
}

function renderAppointments() {
    const target = document.getElementById('appointmentsList'), q = document.getElementById('search'), filter = document.getElementById('filter');

    function draw() {
        const v = q.value.toLowerCase();

        target.innerHTML = db.appointments.filter(a => (filter.value === 'All' || a.status === filter.value) && [a.id, patient(a.patientId)?.name, doctor(a.doctorId)?.name].some(s => String(s || '').toLowerCase().includes(v))).map(a => `<tr><td>${safe(a.id)}</td><td>${safe(patient(a.patientId)?.name)}</td><td>${safe(doctor(a.doctorId)?.name)}</td><td>${safe(a.date)} ${safe(a.time)}</td><td>${pill(a.status)}</td><td><div class="actions"><button class="btn small" data-edit="${safe(a.id)}">Reschedule</button><button class="btn small secondary" data-done="${safe(a.id)}">Complete</button><button class="btn small danger" data-cancel="${safe(a.id)}">Cancel</button></div></td></tr>`).join('') || '<tr><td colspan="6">No appointments found.</td></tr>'
    }

    q.oninput = filter.onchange = draw;

    target.onclick = e => {
        const d = e.target.dataset;

        if (d.edit) {
            const a = db.appointments.find(x => x.id === d.edit);

            document.getElementById('editId').value = a.id;
            document.getElementById('doctorId').innerHTML = selectOptions(db.doctors, a.doctorId);
            document.getElementById('date').value = a.date;
            document.getElementById('date').min = today();
            document.getElementById('time').value = a.time;
            document.getElementById('editor').hidden = false
        }

        if (d.done) {
            const a = db.appointments.find(x => x.id === d.done);

            if (a.status === 'Cancelled') {
                notify('Cancelled appointment cannot be completed.', true);
                return
            }

            a.status = 'Completed';
            save();
            draw();
            notify('Appointment completed.')
        }

        if (d.cancel) {
            const a = db.appointments.find(x => x.id === d.cancel);

            a.status = 'Cancelled';
            save();
            draw();
            notify('Appointment cancelled.')
        }
    };

    document.getElementById('editForm').onsubmit = e => {
        e.preventDefault();

        const a = db.appointments.find(x => x.id === document.getElementById('editId').value);

        if (a.status === 'Cancelled') {
            notify('Cancelled appointment cannot be rescheduled.', true);
            return
        }

        const x = {
            doctorId: document.getElementById('doctorId').value,
            date: document.getElementById('date').value,
            time: document.getElementById('time').value
        };

        if (x.date < today() || conflict(x, a.id)) {
            notify('Invalid date or doctor is already booked.', true);
            return
        }

        Object.assign(a, x, { status: 'Scheduled' });
        save();
        document.getElementById('editor').hidden = true;
        draw();
        notify('Appointment rescheduled.')
    };

    draw()
}

function checkIn() {
    const input = document.getElementById('appointmentId');

    document.getElementById('checkForm').onsubmit = e => {
        e.preventDefault();

        const a = db.appointments.find(x => x.id.toLowerCase() === input.value.trim().toLowerCase());
        const info = document.getElementById('result');

        if (!a) {
            info.innerHTML = '<p class="muted">Appointment not found.</p>';
            return
        }

        info.innerHTML = `<p><b>Patient:</b> ${safe(patient(a.patientId)?.name)}</p><p><b>Doctor:</b> ${safe(doctor(a.doctorId)?.name)}</p><p><b>Schedule:</b> ${safe(a.date)} ${safe(a.time)}</p><p><b>Status:</b> ${pill(a.status)}</p><button class="btn" id="confirm" ${a.status !== 'Scheduled' || a.date !== today() ? 'disabled' : ''}>Confirm Check-in</button>`;

        document.getElementById('confirm').onclick = () => {
            a.status = 'Checked-in';
            save();
            document.getElementById('checkForm').requestSubmit();
            notify('Patient checked in successfully.')
        }
    }
}

function renderBilling() {
    const f = document.getElementById('billForm');

    document.getElementById('patientId').innerHTML = selectOptions(db.patients);

    function draw() {
        document.getElementById('billList').innerHTML = db.bills.map(b => `<tr><td>${safe(b.id)}</td><td>${safe(patient(b.patientId)?.name)}</td><td>${safe(b.description)}</td><td>৳${Number(b.amount).toFixed(2)}</td><td>${pill(b.status)}</td><td><div class="actions">${b.status === 'Unpaid' ? `<button class="btn small" data-pay="${safe(b.id)}">Record Payment</button>` : ''}<button class="btn small secondary" data-print="${safe(b.id)}">Receipt</button></div></td></tr>`).join('') || '<tr><td colspan="6">No bills yet.</td></tr>'
    }

    f.onsubmit = e => {
        e.preventDefault();

        const x = Object.fromEntries(new FormData(f));

        if (!(Number(x.amount) > 0)) {
            notify('Amount must be positive.', true);
            return
        }

        db.bills.push({
            id: nextId(db.bills, 'B'),
            ...x,
            amount: Number(x.amount),
            status: 'Unpaid',
            date: today(),
            method: ''
        });

        save();
        f.reset();
        draw();
        notify('Bill created.')
    };

    document.getElementById('billList').onclick = e => {
        const d = e.target.dataset;

        if (d.pay) {
            const b = db.bills.find(x => x.id === d.pay);
            const method = prompt('Payment method (Cash, Card, Mobile Banking):', 'Cash');

            if (method === null) return;

            if (!['Cash', 'Card', 'Mobile Banking'].includes(method.trim())) {
                notify('Choose Cash, Card, or Mobile Banking.', true);
                return
            }

            b.status = 'Paid';
            b.method = method.trim();
            b.paidAt = new Date().toISOString();

            save();
            draw();
            notify('Demo payment recorded.')
        }

        if (d.print) {
            const b = db.bills.find(x => x.id === d.print);
            const w = window.open('', '_blank');

            if (!w) {
                notify('Allow popups to print the receipt.', true);
                return
            }

            w.document.write(`<html><head><title>Receipt ${safe(b.id)}</title></head><body style="font:16px Arial;padding:35px"><h1>MediConnect Receipt</h1><p>Bill: ${safe(b.id)}</p><p>Patient: ${safe(patient(b.patientId)?.name)}</p><p>Description: ${safe(b.description)}</p><p>Amount: BDT ${Number(b.amount).toFixed(2)}</p><p>Status: ${safe(b.status)}</p><p>Method: ${safe(b.method || 'N/A')}</p><p>Issued: ${safe(b.date)}</p><small>Classroom demo only</small></body></html>`);

            w.document.close();
            w.print()
        }
    };

    draw()
}

document.addEventListener('DOMContentLoaded', init);
