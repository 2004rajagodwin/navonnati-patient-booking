<?php

/**
 * KHT API endpoint paths (relative to BASE_URL from .env / config).
 * Never hardcode the API host here — only relative paths.
 */
return [
    'token' => 'KHT/Token',
    'doctorDetails' => 'Doctor/GetDoctorDetails',
    'specialisations' => 'Doctor/GetSpecialisation',
    'doctorsBySpecialisation' => 'Doctor/GetSpecialisationforDoctor',
    'doctorProfile' => 'Doctor/GetDoctorProfile',
    'availableDays' => 'Doctor/GetDocAppointAvailableDays',
    'appointments' => 'Doctor/GetDoctorAppointments',
    'generateOtp' => 'Doctor/GenerateOTP',
    'registeredPatient' => 'Doctor/GetRegdPatientDetails',
    'salutations' => 'Doctor/GetSalutation',
    'saveAppointment' => 'Doctor/SaveAppointment',
    'patientRegistration' => 'Patient/PatientRegistration',
];