<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $templateTitle }} - {{ $patient->PatientName }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #111827;
            margin: 0;
            padding: 20px;
            line-height: 1.45;
        }
        .page {
            max-width: 980px;
            margin: 0 auto;
        }
        .top-bar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 12px;
        }
        .print-btn {
            background: #198754;
            border: 0;
            border-radius: 4px;
            color: #fff;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
            padding: 10px 18px;
        }
        .header {
            display: flex;
            align-items: center;
            gap: 18px;
            border-bottom: 2px solid #111827;
            padding-bottom: 14px;
            margin-bottom: 16px;
        }
        .header img {
            width: 120px;
            height: auto;
        }
        .hospital-title {
            font-size: 28px;
            font-weight: 700;
            margin: 0;
        }
        .hospital-subtitle {
            margin: 4px 0 0;
            font-size: 14px;
        }
        .doc-title {
            text-align: center;
            font-size: 26px;
            font-weight: 700;
            margin: 18px 0 16px;
            text-decoration: underline;
        }
        .patient-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .patient-grid td, .patient-grid th,
        .form-table td, .form-table th {
            border: 1px solid #000;
            padding: 8px 10px;
            vertical-align: top;
        }
        .patient-grid th {
            background: #f3f4f6;
            text-align: left;
            width: 18%;
        }
        .form-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .muted {
            color: #4b5563;
        }
        .center {
            text-align: center;
        }
        .line-space {
            min-height: 54px;
        }
        .signature-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-top: 28px;
        }
        .signature-box {
            flex: 1;
            border-top: 1px solid #000;
            padding-top: 8px;
            text-align: center;
            min-height: 22px;
        }
        .section-title {
            font-size: 18px;
            font-weight: 700;
            margin: 16px 0 10px;
        }
        .paragraph-box {
            border: 1px solid #000;
            padding: 12px;
            margin-bottom: 16px;
        }
        .plain-list {
            margin: 0;
            padding-left: 18px;
        }
        .plain-list li {
            margin-bottom: 6px;
        }
        @media print {
            @page {
                margin: 12mm;
            }
            .noPrint {
                display: none !important;
            }
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body>
@php
    $surgeryName = trim((string) ($patient->Advice ?: $patient->Diagnosis ?: 'OT Procedure'));
    $formattedDate = $patient->ScheduleDate ? date('d/m/Y', strtotime(str_replace('-', '/', $patient->ScheduleDate))) : '';
    $patientAgeSex = trim(($patient->Age ?: '') . (($patient->Gender ?? '') ? ' / ' . $patient->Gender : ''), ' /');
    $patientIdText = trim((string) ($patient->PatientId ?: $patient->MrdNo));
    $consultant = $patient->Consultant ?: '________________';
    $gaText = $patient->Ga ?: '________________';
@endphp
<div class="page">
    <div class="top-bar noPrint">
        <button type="button" class="print-btn" onclick="window.print()">Print</button>
    </div>

    <div class="header">
        <img src="{{ url('ot-docs/logo.jpg') }}" alt="Hospital Logo">
        <div>
            <h1 class="hospital-title">Sanjeevan Hospital</h1>
            <p class="hospital-subtitle">V.M.V Road, Rathi Nagar, Amravati</p>
            <p class="hospital-subtitle">Phone: 0721-2664880 | Mobile: 9370109647</p>
        </div>
    </div>

    <div class="doc-title">{{ $templateTitle }}</div>

    <table class="patient-grid">
        <tr>
            <th>Patient Name</th>
            <td>{{ $patient->PatientName }}</td>
            <th>UHID / MRD</th>
            <td>{{ $patientIdText }}</td>
        </tr>
        <tr>
            <th>Age / Sex</th>
            <td>{{ $patientAgeSex ?: 'N/A' }}</td>
            <th>Date</th>
            <td>{{ $formattedDate }}</td>
        </tr>
        <tr>
            <th>Phone</th>
            <td>{{ $patient->Phone ?: 'N/A' }}</td>
            <th>Eye</th>
            <td>{{ $patient->Eye ?: 'N/A' }}</td>
        </tr>
        <tr>
            <th>Consultant</th>
            <td>{{ $patient->Consultant ?: 'N/A' }}</td>
            <th>Category / Package</th>
            <td>{{ trim(($patient->Category ?: 'N/A') . ' / ' . ($patient->Package ?: 'N/A')) }}</td>
        </tr>
        <tr>
            <th>Diagnosis</th>
            <td colspan="3">{{ $patient->Diagnosis ?: $patient->Advice ?: 'N/A' }}</td>
        </tr>
        <tr>
            <th>Address</th>
            <td colspan="3">{{ $patient->Address ?: 'N/A' }}</td>
        </tr>
    </table>

    @switch($template)
        @case('admissionfromnikhil')
            <div class="section-title">Admission Details</div>
            <table class="form-table">
                <tr>
                    <td>Consultant: {{ $consultant }}</td>
                    <td>UHID: {{ $patientIdText }}</td>
                </tr>
                <tr>
                    <td>DOA: {{ $formattedDate }}</td>
                    <td>DOD: __________________</td>
                </tr>
                <tr>
                    <td>Diagnosis: {{ $patient->Diagnosis ?: $surgeryName }}</td>
                    <td>Operation Planned: {{ $surgeryName }}</td>
                </tr>
                <tr>
                    <td>Anesthesia Planned: {{ $gaText }}</td>
                    <td>Doctor: {{ $consultant }}</td>
                </tr>
                <tr>
                    <td colspan="2">Medical History: {{ $patient->Advice ?: '______________________________' }}</td>
                </tr>
            </table>
            <table class="form-table">
                <tr><th>Ocular Examination</th></tr>
                <tr><td class="line-space">Eye: {{ $patient->Eye ?: 'N/A' }}, IOL Name: {{ $patient->IolName ?: 'N/A' }}, IOL Type: {{ $patient->IolType ?: 'N/A' }}, IOL Power: {{ $patient->IolPower ?: 'N/A' }}</td></tr>
            </table>
            <table class="form-table">
                <tr><th>Investigation</th></tr>
                <tr><td class="line-space">BP: {{ $patient->Bp ?: 'N/A' }}, BS: {{ $patient->Bs ?: 'N/A' }}, US: {{ $patient->Us ?: 'N/A' }}, AL: {{ $patient->AL ?: 'N/A' }}, ACD: {{ $patient->Acd ?: 'N/A' }}</td></tr>
            </table>
            <table class="form-table">
                <tr>
                    <th>Pre-Op Instruction</th>
                    <th>Initial Nursing Assessment</th>
                </tr>
                <tr>
                    <td>
                        Take Written Consent<br>
                        Check BP<br>
                        Dilate The Pupil {{ $patient->Eye ?: '________' }}<br>
                        Tropical Plus Eye Drop ______ 1st Time ______ 2nd Time
                    </td>
                    <td>
                        Temp ______<br>
                        Pulse ______<br>
                        BP ______<br>
                        SPO2 ______
                    </td>
                </tr>
            </table>
            @break

        @case('initial-nursing-assessment')
            <table class="form-table">
                <tr>
                    <td>Name: {{ $patient->PatientName }}<br>Incharge Doctor: {{ $consultant }}</td>
                    <td>UHID: {{ $patientIdText }}<br>Date & Time: {{ $formattedDate }} {{ $patient->ScheduleTime ?: '' }}</td>
                    <td>Age: {{ $patient->Age ?: 'N/A' }}<br>Sex: {{ $patient->Gender ?: 'N/A' }}</td>
                </tr>
            </table>
            <div class="section-title center">Initial Nursing Assessment</div>
            <div class="paragraph-box">
                Duration of this problem: ________________________________<br>
                Name of Operation: {{ $surgeryName }}
            </div>
            <table class="form-table">
                <tr><th colspan="4">Pre-Operation</th></tr>
                <tr><td>Temp:</td><td>Pulse:</td><td>BP: {{ $patient->Bp ?: '' }}</td><td>SPO2:</td></tr>
                <tr><th colspan="4">Intra-Operation</th></tr>
                <tr><td>Temp:</td><td>Pulse:</td><td>BP:</td><td>SPO2:</td></tr>
                <tr><th colspan="4">Post-Operation</th></tr>
                <tr><td>Temp:</td><td>Pulse:</td><td>BP:</td><td>SPO2:</td></tr>
            </table>
            @break

        @case('medication-administration')
            <div class="section-title center">Medication Order / Administration Record</div>
            <div class="paragraph-box">
                Date: {{ $formattedDate }}<br>
                Name of the Patient: {{ $patient->PatientName }}<br>
                Age / Sex: {{ $patientAgeSex ?: 'N/A' }}<br>
                UHID / IPD No.: {{ $patientIdText }}<br>
                Diagnosis: {{ $patient->Diagnosis ?: $surgeryName }}<br>
                Surgery: {{ $surgeryName }}
            </div>
            <table class="form-table">
                <tr>
                    <th>Pre-Surgery Medication / Drops Given</th>
                    <th>Frequency / Intervals</th>
                    <th>Date & Time</th>
                    <th>Signature</th>
                </tr>
                <tr>
                    <td>Pre-Surgery – TROPICACYL PLUS EYE DROP</td>
                    <td>1 Drop Every 10 minutes 4 times</td>
                    <td>{{ $formattedDate }}</td>
                    <td></td>
                </tr>
                <tr><td style="height:40px;"></td><td></td><td></td><td></td></tr>
            </table>
            <table class="form-table">
                <tr><th>Sr. No.</th><th>Medication Order</th><th>Frequency / Intervals</th></tr>
                <tr><td>1</td><td>Pre-Surgery – TROPICACYL PLUS EYE DROP</td><td>1 Drop Every 10 minutes 4 times</td></tr>
                <tr><td>2</td><td>Post Surgery medication as per discharge card</td><td>As per discharge card</td></tr>
            </table>
            @break

        @case('pac')
            <table class="form-table">
                <tr>
                    <td>Name of Patient: {{ $patient->PatientName }}</td>
                    <td>UHID / MRD No.: {{ $patientIdText }}</td>
                </tr>
                <tr>
                    <td>Age / Sex: {{ $patientAgeSex ?: 'N/A' }}</td>
                    <td>Date: {{ $formattedDate }}</td>
                </tr>
                <tr>
                    <td>Procedure: {{ $surgeryName }}</td>
                    <td>Anesthesia: {{ $gaText }}</td>
                </tr>
                <tr>
                    <td>BP: {{ $patient->Bp ?: 'N/A' }}</td>
                    <td>Blood Sugar: {{ $patient->Bs ?: 'N/A' }}</td>
                </tr>
                <tr>
                    <td colspan="2">Remarks: {{ $patient->Advice ?: '___________________________________' }}</td>
                </tr>
            </table>
            <div class="paragraph-box">Anaesthetist findings and recommendation: ________________________________________________</div>
            @break

        @case('surgical-safety-checklist')
            <div class="section-title center">Surgical Safety Checklist - Ophthalmology</div>
            <table class="form-table">
                <tr>
                    <td>Name of Patient: {{ $patient->PatientName }}<br>UHID / IPD No.: {{ $patientIdText }}</td>
                    <td>Date & Name & Site of Surgery: {{ $formattedDate }} / {{ $surgeryName }} / {{ $patient->Eye ?: 'N/A' }}</td>
                </tr>
            </table>
            <table class="form-table">
                <tr>
                    <th>Pre-OP Check List</th>
                    <th>Before Anesthesia<br>Sign In</th>
                    <th>Before Incision<br>Time Out</th>
                    <th>Before Leaving Operating Room<br>Sign Out</th>
                </tr>
                <tr>
                    <td>
                        <ul class="plain-list">
                            <li>Consent Taken</li>
                            <li>Pre-OP Medicine Taken</li>
                            <li>B/P Checked</li>
                            <li>Blood Sugar / Physician Fitness</li>
                            <li>Pupillary Dilatation</li>
                            <li>A-Scan / IOL Master</li>
                        </ul>
                    </td>
                    <td>
                        <ul class="plain-list">
                            <li>Patient identity confirmed</li>
                            <li>Site marked</li>
                            <li>Presurgical assessment complete</li>
                            <li>Preanesthesia assessment complete</li>
                        </ul>
                    </td>
                    <td>
                        <ul class="plain-list">
                            <li>Patient, site and procedure confirmed</li>
                            <li>Implant style and power reviewed</li>
                            <li>Critical events discussed</li>
                        </ul>
                    </td>
                    <td>
                        <ul class="plain-list">
                            <li>Name of procedure recorded</li>
                            <li>Counts correct</li>
                            <li>Recovery concerns reviewed</li>
                        </ul>
                    </td>
                </tr>
            </table>
            @break

        @case('cataractconsent')
            <div class="section-title center">Cataract Surgery Consent</div>
            <table class="form-table">
                <tr><td>Date: {{ $formattedDate }}</td></tr>
                <tr><td>Patient Full Name: {{ $patient->PatientName }}</td></tr>
                <tr>
                    <td>Age / Gender: {{ $patientAgeSex ?: 'N/A' }} &nbsp;&nbsp;&nbsp; MRD No.: {{ $patient->MrdNo ?: $patientIdText }}</td>
                </tr>
                <tr><td>Address: {{ $patient->Address ?: 'N/A' }}</td></tr>
                <tr><td>Telephone No.: {{ $patient->Phone ?: 'N/A' }}</td></tr>
            </table>
            <div class="paragraph-box">
                Procedure advised: {{ $surgeryName }}<br>
                Eye: {{ $patient->Eye ?: 'N/A' }}<br>
                IOL Name / Type / Power: {{ $patient->IolName ?: 'N/A' }} / {{ $patient->IolType ?: 'N/A' }} / {{ $patient->IolPower ?: 'N/A' }}<br>
                Anaesthesia: {{ $gaText }}
            </div>
            <div class="paragraph-box">
                Consent explanation has been discussed with the patient / relative in understandable language. Detailed printed consent matter and signatures can be taken on this page.
            </div>
            @break

        @case('ptyrygieum')
            <div class="section-title center">Pterygium Surgery Consent</div>
            <table class="form-table">
                <tr><td>Date: {{ $formattedDate }}</td></tr>
                <tr><td>Patient Full Name: {{ $patient->PatientName }}</td></tr>
                <tr>
                    <td>Age / Gender: {{ $patientAgeSex ?: 'N/A' }} &nbsp;&nbsp;&nbsp; MRD No.: {{ $patient->MrdNo ?: $patientIdText }}</td>
                </tr>
                <tr><td>Address: {{ $patient->Address ?: 'N/A' }}</td></tr>
                <tr><td>Telephone No.: {{ $patient->Phone ?: 'N/A' }}</td></tr>
            </table>
            <div class="paragraph-box">
                Procedure advised: {{ $surgeryName }}<br>
                Eye: {{ $patient->Eye ?: 'N/A' }}<br>
                Notes: {{ $patient->Advice ?: 'N/A' }}
            </div>
            <div class="paragraph-box">
                The patient has been informed about the procedure, possible recurrence, need of graft / medicines, and expected recovery. Consent signatures can be taken below.
            </div>
            @break
    @endswitch

    <div class="signature-row">
        <div class="signature-box">Patient / Relative Sign</div>
        <div class="signature-box">Doctor Sign</div>
        <div class="signature-box">Nurse Sign</div>
    </div>
</div>
</body>
</html>
