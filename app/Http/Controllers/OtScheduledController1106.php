<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Models\OtScheduledModel;
use App\Models\PterygiumMasterModel;
use App\Models\OtOtherScheduledModel;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\PackageController;
use App\Models\MedicineModel;
use App\Models\PreOptTreatmentModel;
use App\Models\PatientModel;
use App\Models\ConsultantModel;
use App\Models\OptoModel;
use Session;
class OtScheduledController extends Controller
{
   /**
    * Same effective values as consultant DETAIL FINDINGS (incconsultantform): when DfFe != 1 the UI
    * shows template defaults even if tbl_consultants columns are empty — mirror that for OT autofill/prints.
    *
    * @return array<string, mixed>
    */
   private function consultantDetailFindingsDisplayRow(?ConsultantModel $consult): array
   {
      if ($consult === null) {
         return [];
      }
      $row = $consult->getAttributes();
      $dfFe = (int) ($row['DfFe'] ?? 1);
      if ($dfFe === 1) {
         return $row;
      }
      $row['ReOcMov'] = 'Normal';
      $row['LeOcMov'] = 'Normal';
      $row['ReLids'] = 'Flat';
      $row['LeLids'] = 'Flat';
      $row['ReConj'] = 'Normal';
      $row['LeConj'] = 'Normal';
      $row['ReCornea'] = 'Bright and Clear';
      $row['LeCornea'] = 'Bright and Clear';
      $row['ReAntChamber'] = 'Normal Depth';
      $row['LeAntChamber'] = 'Normal Depth';
      $row['ReIris'] = 'Colour and Pattern Normal';
      $row['LeIris'] = 'Colour and Pattern Normal';
      $row['RePupil'] = 'NSRL';
      $row['LePupil'] = 'NSRL';
      $row['ReLens'] = 'Transparent';
      $row['LeLens'] = 'Transparent';
      $row['ReNlp'] = 'No Regurgitation';
      $row['LeNlp'] = 'No Regurgitation';

      return $row;
   }

   /**
    * Build a readable Ocular Examination summary from the latest consultant (tbl_consultants) row,
    * aligned with optoform / incconsultantform DETAIL FINDINGS (including DfFe defaults + opto IOP fallback).
    */
   private function formatOcularExaminationFromConsultant($c, $opto = null): string
   {
      if (! $c) {
         return '';
      }
      $row = $this->consultantDetailFindingsDisplayRow($c);
      $rIop = trim((string) ($row['ReIop'] ?? ''));
      $lIop = trim((string) ($row['LeIop'] ?? ''));
      if ($rIop === '' && $lIop === '' && $opto !== null) {
         $row['ReIop'] = $opto->IopAtRe2 ?? '';
         $row['LeIop'] = $opto->IopAtLe2 ?? '';
      }
      $lines = [];
      $pair = function (string $label, string $reKey, string $leKey) use ($row, &$lines): void {
         $r = trim((string) ($row[$reKey] ?? ''));
         $l = trim((string) ($row[$leKey] ?? ''));
         if ($r === '' && $l === '') {
            return;
         }
         $lines[] = $label . " — RE: " . $r . '  |  LE: ' . $l;
      };
      $one = function (string $label, string $key) use ($row, &$lines): void {
         $v = trim((string) ($row[$key] ?? ''));
         if ($v === '') {
            return;
         }
         $lines[] = $label . ': ' . $v;
      };

      $pair('Oc. Movement', 'ReOcMov', 'LeOcMov');
      $pair('Orbital', 'OrbitalRe', 'OrbitalLe');
      $pair('Lids', 'ReLids', 'LeLids');
      $pair('Conjunctiva', 'ReConj', 'LeConj');
      $pair('Cornea', 'ReCornea', 'LeCornea');
      $one('RE Cornea Rmk', 'ReCorneaRemark');
      $one('LE Cornea Rmk', 'LeCorneaRemark');
      $pair('Ant. Chamber', 'ReAntChamber', 'LeAntChamber');
      $pair('Iris', 'ReIris', 'LeIris');
      $pair('Pupil', 'RePupil', 'LePupil');
      $pair('IOP', 'ReIop', 'LeIop');
      $pair('Lens', 'ReLens', 'LeLens');
      $pair('Lens 2', 'ReLens2', 'LeLens2');
      $pair('NLP', 'ReNlp', 'LeNlp');
      $one('Remark', 'CouncRemark');
      $one('Fundus Rmk', 'FundusRemark');

      return implode("\n", $lines);
   }

   /**
    * Medical history grid (OT form) from latest tbl_optometrist row — matches opto form DM/HT/CAD/…
    *
    * @return array<int|string, mixed> Empty when no opto row; otherwise six keys dm/ht/cad/prostate/copd/others.
    */
   private function optoMedicalCellsForOtGrid(?OptoModel $opto): array
   {
      if ($opto === null) {
         return [];
      }
      $a = $opto->getAttributes();

      return [
         'dm' => [
            'chk' => (($a['ChkDm'] ?? '') === 'DM'),
            'n'   => trim((string) ($a['DmFrom'] ?? '')),
            'd'   => trim((string) ($a['DmPeriod'] ?? '')),
         ],
         'ht' => [
            'chk' => (($a['ChkHt'] ?? '') === 'HT'),
            'n'   => trim((string) ($a['HtFrom'] ?? '')),
            'd'   => trim((string) ($a['HtPeriod'] ?? '')),
         ],
         'cad' => [
            'chk' => (($a['ChkCad'] ?? '') === 'C.A.D'),
            'n'   => trim((string) ($a['CadFrom'] ?? '')),
            'd'   => trim((string) ($a['CadPeriod'] ?? '')),
         ],
         'prostate' => [
            'chk' => (($a['ChkProst'] ?? '') === 'Prost.'),
            'n'   => trim((string) ($a['ProstFrom'] ?? '')),
            'd'   => trim((string) ($a['ProstPeriod'] ?? '')),
         ],
         'copd' => [
            'chk' => (($a['ChkCopd'] ?? '') === 'COPD'),
            'n'   => trim((string) ($a['CopdFrom'] ?? '')),
            'd'   => trim((string) ($a['CopdPeriod'] ?? '')),
         ],
         'others' => [
            'chk' => (($a['ChkOther'] ?? '') === 'Other'),
            'n'   => trim((string) ($a['OtherFrom'] ?? '')),
            'd'   => trim((string) ($a['OtherPeriod'] ?? '')),
         ],
      ];
   }

   /**
    * Latest-visit clinical fetch for O.T. schedule: ocular (tbl_consultants) + medical history (tbl_optometrist).
    */
   function getLatestVisitClinicalForOt(\Illuminate\Http\Request $req)
   {
      $mrdNo = $req->input('MrdNo');
      if ($mrdNo === null || $mrdNo === '') {
         return response()->json([
            'OcularExamination' => '',
            'MedicalHistory'    => '',
            'ConsultantCells'   => [],
            'OptoCells'         => [],
            'OptoMedicalCells'  => [],
         ]);
      }

      $cons = ConsultantModel::where('MrdNo', $mrdNo)
         ->orderByDesc('VisitDate')
         ->orderByDesc('VisitNo')
         ->orderByDesc('id')
         ->first();

      $opto = OptoModel::where('MrdNo', $mrdNo)
         ->orderByDesc('VisitDate')
         ->orderByDesc('VisitNo')
         ->orderByDesc('id')
         ->first();

      $ocular = $this->formatOcularExaminationFromConsultant($cons, $opto);

      $med = '';
      if ($opto) {
         $mh = trim((string) ($opto->MedicalHistory ?? ''));
         $ph = trim((string) ($opto->PastHistory ?? ''));
         $parts = array_filter([$mh !== '' ? 'Systemic: ' . $mh : null, $ph !== '' ? 'Ocular: ' . $ph : null]);
         $med = implode("\n\n", $parts);
      }

      $bund = $this->consultantOptometristArraysForAdmissionOcularTable($mrdNo);

      return response()->json([
         'OcularExamination' => $ocular,
         'MedicalHistory'    => $med,
         'ConsultantCells'   => $bund['consult_data']['items'],
         'OptoCells'        => $bund['opto_data']['items'],
         'OptoMedicalCells' => $this->optoMedicalCellsForOtGrid($opto),
      ]);
   }
   /** Remove trailing "Dr." / "dr." from OT form lines (diagnosis, operation, anesthesia). */
   private function stripTrailingDoctorSuffix($value)
   {
      if ($value === null || $value === '') {
         return '';
      }
      $s = trim((string) $value);
      return preg_replace('/\s+Dr\.?\s*$/iu', '', $s);
   }

   /** True if saved OT text is empty or only whitespace / zero-width / BOM (no visible content). */
   private function isOtScheduleTextVisuallyEmpty(?string $value): bool
   {
      if ($value === null) {
         return true;
      }
      $s = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}\x{00A0}\x{180E}]/u', '', (string) $value);
      $s = trim($s);

      return $s === '';
   }

   /** Shown when O.T.-saved Medical History is blank (PAC and admission-from-Nikhil prints). */
   private function defaultOtMedicalHistoryPlaceholder(): string
   {
     // return 'HT/DM/TB/Asthma/CAD/CVE/Thyroid problem';
     return '';
   }

   /**
    * Latest tbl_consultants + tbl_optometrist rows (same visit ordering as OT clinical fetch)
    * for the OPD-style RE/LE ocular examination table on admission-from-Nikhil print.
    */
   private function consultantOptometristArraysForAdmissionOcularTable(string $mrdNo): array
   {
      $consultKeys = [
         'ReOcMov',
         'LeOcMov',
         'ReLids',
         'LeLids',
         'ReConj',
         'LeConj',
         'ReCornea',
         'LeCornea',
         'ReCorneaRemark',
         'LeCorneaRemark',
         'ReAntChamber',
         'LeAntChamber',
         'ReIris',
         'LeIris',
         'RePupil',
         'LePupil',
         'ReIop',
         'LeIop',
         'ReLens',
         'ReLens2',
         'LeLens',
         'LeLens2',
         'ReNlp',
         'LeNlp',
         'CouncRemark',
      ];
      $consultItems = array_fill_keys($consultKeys, '');
      $consult = ConsultantModel::query()->where('MrdNo', $mrdNo)
         ->orderByDesc('VisitDate')
         ->orderByDesc('VisitNo')
         ->orderByDesc('id')
         ->first();
      if ($consult !== null) {
         $display = $this->consultantDetailFindingsDisplayRow($consult);
         foreach ($consultKeys as $k) {
            if (array_key_exists($k, $display)) {
               $consultItems[$k] = $display[$k];
            }
         }
      }

      $optoKeys = ['IopAtRe2', 'IopAtLe2'];
      $optoItems = array_fill_keys($optoKeys, '');
      $opto = OptoModel::query()->where('MrdNo', $mrdNo)
         ->orderByDesc('VisitDate')
         ->orderByDesc('VisitNo')
         ->orderByDesc('id')
         ->first();
      if ($opto !== null) {
         foreach ($optoKeys as $k) {
            if (isset($opto->{$k})) {
               $optoItems[$k] = $opto->{$k};
            }
         }
      }

      return [
         'consult_data' => ['items' => $consultItems],
         'opto_data' => ['items' => $optoItems],
      ];
   }

   /**
    * Merge tbl_otscheduled.OcularExamination text lines (OT form / formatOcularExaminationFromConsultant) into consultant/opto bundles for the OPD-style admission table.
    */
   private function mergeSavedOcularExaminationTextIntoAdmissionBundle(array $bund, string $saved): array
   {
      $saved = trim(str_replace(["\r\n", "\r"], "\n", $saved));
      if ($saved === '') {
         return $bund;
      }

      $consult = &$bund['consult_data']['items'];
      $opto     = &$bund['opto_data']['items'];

      $pairLabels = [
         'Oc. Movement' => ['ReOcMov', 'LeOcMov'],
         'Orbital'      => ['OrbitalRe', 'OrbitalLe'],
         'Lids'         => ['ReLids', 'LeLids'],
         'Conjunctiva'  => ['ReConj', 'LeConj'],
         'Cornea'       => ['ReCornea', 'LeCornea'],
         'Ant. Chamber' => ['ReAntChamber', 'LeAntChamber'],
         'Iris'         => ['ReIris', 'LeIris'],
         'Pupil'        => ['RePupil', 'LePupil'],
         'IOP'          => ['ReIop', 'LeIop'],
         'Lens'         => ['ReLens', 'LeLens'],
         'Lens 2'       => ['ReLens2', 'LeLens2'],
         'NLP'          => ['ReNlp', 'LeNlp'],
      ];
      $singleLabels = [
         'RE Cornea Rmk' => 'ReCorneaRemark',
         'LE Cornea Rmk' => 'LeCorneaRemark',
         'Remark'        => 'CouncRemark',
         'Fundus Rmk'    => 'FundusRemark',
      ];

      foreach (explode("\n", $saved) as $rawLine) {
         $line = trim($rawLine);
         if ($line === '') {
            continue;
         }

         $pairSep = mb_strpos($line, ' — RE: ');
         if ($pairSep !== false) {
            $labelPart = trim(mb_substr($line, 0, $pairSep));
            $tail      = mb_substr($line, $pairSep + mb_strlen(' — RE: '));
            $parts     = preg_split('/\s*\|\s*LE:\s*/i', $tail, 2);
            if (count($parts) !== 2 || ! isset($pairLabels[$labelPart])) {
               continue;
            }
            $re = trim($parts[0]);
            $le = trim($parts[1]);
            [$kRe, $kLe] = $pairLabels[$labelPart];

            if (array_key_exists($kRe, $consult)) {
               $consult[$kRe] = $re;
            }
            if (array_key_exists($kLe, $consult)) {
               $consult[$kLe] = $le;
            }

            if ($labelPart === 'IOP') {
               $opto['IopAtRe2'] = $re;
               $opto['IopAtLe2'] = $le;
            }

            continue;
         }

         foreach ($singleLabels as $lbl => $cKey) {
            $pref = $lbl . ': ';
            if (str_starts_with($line, $pref)) {
               if (array_key_exists($cKey, $consult)) {
                  $consult[$cKey] = trim(mb_substr($line, mb_strlen($pref)));
               }
               break;
            }
         }
      }

      return $bund;
   }

   /**
    * Admission print: OPD-style RE/LE grid; saved tbl_otscheduled.OcularExamination overrides latest-visit consultant/optometry cells.
    */
   private function renderAdmissionOcularExaminationHtml(OtScheduledModel $patient): string
   {
      $mrd = trim((string) ($patient->MrdNo ?? ''));
      if ($mrd !== '') {
         $bund = $this->consultantOptometristArraysForAdmissionOcularTable($mrd);
      } else {
         $bund = [
            'consult_data' => [
               'items' => array_fill_keys([
                  'ReOcMov', 'LeOcMov',
                  'ReLids', 'LeLids', 'ReConj', 'LeConj',
                  'ReCornea', 'LeCornea', 'ReCorneaRemark', 'LeCorneaRemark',
                  'ReAntChamber', 'LeAntChamber', 'ReIris', 'LeIris',
                  'RePupil', 'LePupil', 'ReIop', 'LeIop',
                  'ReLens', 'ReLens2', 'LeLens', 'LeLens2',
                  'ReNlp', 'LeNlp', 'CouncRemark',
               ], ''),
            ],
            'opto_data' => ['items' => ['IopAtRe2' => '', 'IopAtLe2' => '']],
         ];
      }

      $saved = trim((string) ($patient->OcularExamination ?? ''));
      if ($saved !== '' && ! $this->isOtScheduleTextVisuallyEmpty($saved)) {
         $bund = $this->mergeSavedOcularExaminationTextIntoAdmissionBundle($bund, $saved);
      }

      return view('ipd.partials.admission-ocular-examination-table', $bund)->render();
   }

   /**
    * Normalize OT-scheduled eye for admission Pre-Op line: bold RE / LE / BE on the right of "Dilate The Pupil With".
    */
   private function formatOtEyeAbbrevForPreop(?string $eye): string
   {
      $s = strtoupper(trim((string) $eye));
      if ($s === '') {
         return '';
      }
      if (preg_match('/^(RE|LE|BE)$/', $s)) {
         return $s;
      }
      if ($s === 'OD' || str_contains($s, 'RIGHT')) {
         return 'RE';
      }
      if ($s === 'OS' || str_contains($s, 'LEFT')) {
         return 'LE';
      }
      if ($s === 'OU' || str_contains($s, 'BOTH') || str_contains($s, 'BILATERAL')) {
         return 'BE';
      }

      return $s;
   }

   /** Remove legacy duplicate header from old PAC.html (logo table + repeated title + patient stubs). */
   private function stripLegacyPacDuplicateHeader(string $html): string
   {
      if (!preg_match('/<body[^>]*>/i', $html, $bm, PREG_OFFSET_CAPTURE)) {
         return $html;
      }
      $bodyTagEnd = $bm[0][1] + strlen($bm[0][0]);
      $beforeBody = substr($html, 0, $bodyTagEnd);
      $bodyInner = substr($html, $bodyTagEnd);
      $sp = stripos($bodyInner, 'Surgical Procedure:');
      $logo = stripos($bodyInner, 'logo.jpg');
      if ($sp !== false && $logo !== false && $logo < $sp) {
         return $beforeBody . "\n\n" . substr($bodyInner, $sp);
      }
      return $html;
   }

   /** Patient row block under letterhead on admission OT print (same fields as OPD details print). */
   private function otAdmissionLetterheadPatientData(OtScheduledModel $patient, ?int $otScheduleId = null): array
   {
      $phone2 = '';
      if (!empty($patient->MrdNo)) {
         $p = PatientModel::query()->where('MrdNo', $patient->MrdNo)->first(['Phone2']);
         if ($p && !empty($p->Phone2)) {
            $phone2 = (string) $p->Phone2;
         }
      }
      $scheduleDate = $patient->ScheduleDate
         ? date('d/m/Y', strtotime(str_replace('-', '/', $patient->ScheduleDate)))
         : date('d/m/Y');

      return [
         'patientName' => $patient->PatientName ?? '',
         'age' => $patient->Age ?? '',
         'gender' => $patient->Gender ?? '',
         'mrdNo' => $patient->MrdNo ?? '',
         'uhid' => $otScheduleId !== null ? (string) $otScheduleId : '',
         'address' => $patient->Address ?? '',
         'phone' => $patient->Phone ?? '',
         'phone2' => $phone2,
         'displayDate' => $scheduleDate,
      ];
   }

   private function otDocumentMap(){
    return [
      'admissionfromnikhil' => ['title' => 'Admission Form', 'file' => 'ADMISSIONFROMNIKHIL.html'],
      'initial-nursing-assessment' => ['title' => 'Initial Nursing Assessment', 'file' => 'Initial Nursing Assessment.html'],
      'medication-administration' => ['title' => 'Medication Administration', 'file' => 'Medication Administration.html'],
      'pac' => ['title' => 'PAC', 'file' => 'PAC.html'],
      'surgical-safety-checklist' => ['title' => 'Surgical Safety Checklist', 'file' => 'SURGICALSAFETYCHECKLIST.html'],
      'cataractconsent' => ['title' => 'मोतिबिन्दू शस्त्रक्रियेचे संमती पत्र', 'file' => 'cataractconsent.html'],
      'ptyrygieum' => ['title' => 'टेरीजियम शस्त्रक्रियेचे संमती पत्र', 'file' => 'ptyrygieum.html'],
    ];
   }

   /**
    * Medical history from JSON grid ({v:1,dm:{c,n,d},…}) → readable paragraph for PAC/admission placeholders.
    *
    * @param  list<string>|null  $onlyKeys  If set (e.g. dm/ht/cad/prostate), only those columns are included.
    */
   private function formatOtMedicalHistoryJsonForPrint(?array $j, ?array $onlyKeys = null): string
   {
      if ($j === null || empty($j)) {
         return '';
      }
      $labels = ['dm'=>'DM','ht'=>'HT','cad'=>'C.A.D','prostate'=>'Prostate','copd'=>'C.O.P.D','others'=>'Others'];
      if (is_array($onlyKeys) && $onlyKeys !== []) {
         $labels = array_intersect_key($labels, array_flip($onlyKeys));
      }
      $lines = [];
      foreach ($labels as $k => $title) {
         if (!isset($j[$k]) || !is_array($j[$k])) {
            continue;
         }
         $row = $j[$k];
         $c = ! empty($row['c']);
         $n = trim((string) ($row['n'] ?? ''));
         $d = trim((string) ($row['d'] ?? ''));
         if (! $c && $n === '' && $d === '') {
            continue;
         }
         $parts = [];
         if ($c) {
            $parts[] = 'Yes';
         }
         if ($n !== '') {
            $parts[] = $n;
         }
         if ($d !== '') {
            $parts[] = $d;
         }
         $lines[] = $title . ': ' . implode(' — ', $parts);
      }

      return implode("\n", $lines);
   }

   /**
    * Medical history for printed OT docs: prefer tbl_otscheduled.MedicalHistory;
    * if empty, use latest visit optometrist (same as getLatestVisitClinicalForOt).
    */
   private function resolveMedicalHistoryForOtDocument(OtScheduledModel $patient): string
   {
      $saved = trim((string) ($patient->MedicalHistory ?? ''));
      $lookUpOpto = static function (?string $mrd): string {
         if ($mrd === null || $mrd === '') {
            return '';
         }
         $opto = OptoModel::query()->where('MrdNo', $mrd)
            ->orderByDesc('VisitDate')
            ->orderByDesc('VisitNo')
            ->orderByDesc('id')
            ->first();
         if (! $opto) {
            return '';
         }
         $mh = trim((string) ($opto->MedicalHistory ?? ''));
         $ph = trim((string) ($opto->PastHistory ?? ''));
         $parts = array_filter([
            $mh !== '' ? 'Systemic: ' . $mh : null,
            $ph !== '' ? 'Ocular: ' . $ph : null,
         ]);

         return implode("\n\n", $parts);
      };

      if ($saved !== '') {
         if (! str_starts_with($saved, '{')) {
            return $saved;
         }
         $dec = json_decode($saved, true);
         if (is_array($dec) && isset($dec['v'])) {
            $pretty = $this->formatOtMedicalHistoryJsonForPrint($dec, null);
            if ($pretty !== '') {
               return $pretty;
            }
            /* Saved empty OT grid JSON — use optometry fallback below. */

            return $lookUpOpto(trim((string) ($patient->MrdNo ?? '')));
         }

         /* Invalid JSON: show raw saved text */

         return $saved;
      }

      return $lookUpOpto(trim((string) ($patient->MrdNo ?? '')));
   }

   /**
    * Admission From Nikhil: checked DM/HT/C.A.D/Prostate only as "DM / HT / C.A.D" (no Yes / duration / notes).
    */
   private function formatOtMedicalHistoryJsonForAdmissionBrief(?array $j): string
   {
      if ($j === null || empty($j) || ! isset($j['v'])) {
         return '';
      }
      $order = ['dm' => 'DM', 'ht' => 'HT', 'cad' => 'C.A.D', 'prostate' => 'Prostate'];
      $picked = [];
      foreach ($order as $k => $lbl) {
         $row = $j[$k] ?? null;
         if (! is_array($row)) {
            continue;
         }
         if (! empty($row['c'])) {
            $picked[] = $lbl;
         }
      }

      return implode(' / ', $picked);
   }

   /**
    * Same brief line from latest optometrist row (ChkDm / ChkHt / …).
    */
   private function formatOptoMedicalHistoryAdmissionBriefFromMrd(?string $mrd): string
   {
      if ($mrd === null || trim($mrd) === '') {
         return '';
      }
      $opto = OptoModel::query()->where('MrdNo', $mrd)
         ->orderByDesc('VisitDate')
         ->orderByDesc('VisitNo')
         ->orderByDesc('id')
         ->first();
      if ($opto === null) {
         return '';
      }
      $cells = $this->optoMedicalCellsForOtGrid($opto);
      if ($cells === []) {
         return '';
      }
      $order = ['dm' => 'DM', 'ht' => 'HT', 'cad' => 'C.A.D', 'prostate' => 'Prostate'];
      $picked = [];
      foreach ($order as $k => $lbl) {
         $row = $cells[$k] ?? null;
         if (is_array($row) && ! empty($row['chk'])) {
            $picked[] = $lbl;
         }
      }

      return implode(' / ', $picked);
   }

   private function resolveMedicalHistoryForAdmissionFromNikhil(OtScheduledModel $patient): string
   {
      $saved = trim((string) ($patient->MedicalHistory ?? ''));
      $mrd   = trim((string) ($patient->MrdNo ?? ''));

      if ($saved !== '' && str_starts_with($saved, '{')) {
         $dec = json_decode($saved, true);
         if (is_array($dec) && isset($dec['v'])) {
            $brief = $this->formatOtMedicalHistoryJsonForAdmissionBrief($dec);
            if ($brief !== '') {
               return $brief;
            }

            return $this->formatOptoMedicalHistoryAdmissionBriefFromMrd($mrd);
         }
      }

      if ($saved !== '' && ! str_starts_with($saved, '{')) {
         return $this->formatOptoMedicalHistoryAdmissionBriefFromMrd($mrd);
      }

      return $this->formatOptoMedicalHistoryAdmissionBriefFromMrd($mrd);
   }

   /** PAC ruled cell: escaped text or nbsp so row height stays consistent. */
   private function pacOtPrintCell(?string $v): string
   {
      $t = trim((string) ($v ?? ''));

      return $t !== '' ? e($t) : '&nbsp;';
   }

   private function otDocumentValues($patient, ?int $otScheduleId = null){
    return [
      'patient_name' => $patient->PatientName ?: '',
      'uhid' => $otScheduleId !== null ? (string) $otScheduleId : ($patient->PatientId ?: $patient->MrdNo ?: ''),
      'mrd' => $patient->MrdNo ?: $patient->PatientId ?: '',
      'age' => $patient->Age ?: '',
      'gender' => $patient->Gender ?: '',
      'age_sex' => trim(($patient->Age ?: '') . (($patient->Gender ?? '') ? ' / ' . $patient->Gender : ''), ' /'),
      'date' => $patient->ScheduleDate ? date('d/m/Y', strtotime(str_replace('-', '/', $patient->ScheduleDate))) : '',
      'time' => $patient->ScheduleTime ?: '',
      'diagnosis' => $patient->Diagnosis ?: '',
      'surgery' => $patient->Advice ?: $patient->Diagnosis ?: '',
      'ga' => $patient->Ga ?: '',
      'consultant' => $patient->Consultant ?: '',
      'address' => $patient->Address ?: '',
      'phone' => $patient->Phone ?: '',
      'eye' => $patient->Eye ?: '',
      'bp' => $patient->Bp ?: '',
      'bs' => $patient->Bs ?: '',
      'us' => trim((string) ($patient->Us ?? '')),
      'iop_re' => trim((string) ($patient->IopRe ?? '')),
      'iop_le' => trim((string) ($patient->IopLe ?? '')),
      'iol_name' => $patient->IolName ?: '',
      'iol_type' => $patient->IolType ?: '',
      'iol_power' => $patient->IolPower ?: '',
      'advice' => $patient->Advice ?: '',
      'ocular_examination' => $patient->OcularExamination ?: '',
      'anesthesia_planned' => trim((string) ($patient->AnesthesiaPlanned ?? '')),
      'medical_history' => $this->resolveMedicalHistoryForOtDocument($patient),
      'operation_planned' => trim((string) ($patient->OperationPlanned ?? '')),
      'special_instruction' => trim((string) ($patient->SpecialInstruction ?? '')),
    ];
   }

   private function injectOtDocumentData($html, $template, $patient, ?int $otScheduleId = null){
    $values = $this->otDocumentValues($patient, $otScheduleId);

    $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8, Windows-1252, ISO-8859-1, ASCII');
    $html = str_replace('charset=iso-8859-1', 'charset=utf-8', $html);
    $html = str_replace('charset=iso-8859-1" />', 'charset=utf-8" />', $html);
    $html = preg_replace('/[\x{00A0}\x{1680}\x{2000}-\x{200B}\x{202F}\x{205F}\x{3000}\x{FEFF}\x{FFFD}]+/u', ' ', $html);

    $html = str_replace('src="logo.jpg"', 'src="' . url('ot-docs/logo.jpg') . '"', $html);
    $html = str_replace("src='logo.jpg'", "src='" . url('ot-docs/logo.jpg') . "'", $html);

    if ($template === 'pac') {
      $html = $this->stripLegacyPacDuplicateHeader($html);
    }

    if ($template === 'admissionfromnikhil' || $template === 'initial-nursing-assessment' || $template === 'medication-administration') {
      $admissionBodyPoppins = 'body { font-family: Poppins, "Poppins Light", Arial, Helvetica, sans-serif; font-size: 14px; margin-left: 20px; margin-top: 5px; margin-right: 5px; margin-bottom: 2px; line-height: 1.6; }';
      $html = str_replace(
        'body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }',
        $admissionBodyPoppins,
        $html
      );
      $html = str_replace(
        'body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.5; font-size: 10.5pt; }',
        $admissionBodyPoppins,
        $html
      );
    }
    if ($template === 'surgical-safety-checklist') {
      $sscBody = 'body.ssc-print-doc { font-family: Poppins, "Poppins Light", "Poppins Medium", Arial, Helvetica, sans-serif; font-size: 14px; line-height: 1.5; color: #000; max-width: none; margin: 0; padding: 0; }';
      $html = preg_replace(
        '/body\.ssc-print-doc\s*\{\s*font-family:\s*[^;]+;\s*line-height:\s*[^;]+;\s*color:\s*[^;]+;\s*max-width:\s*[^;]+;\s*margin:\s*[^;]+;\s*padding:\s*[^;]+;\s*\}/s',
        $sscBody,
        $html,
        1
      );
    }
    if ($template === 'cataractconsent') {
      $ccBody = 'body.cataract-consent-doc { font-family: Poppins, "Poppins Light", "Noto Sans Devanagari", Arial, Helvetica, sans-serif; font-size: 14px; line-height: 2.1; color: #000; max-width: none; margin: 0; padding: 0; }';
      $html = preg_replace(
        '/body\.cataract-consent-doc\s*\{[^}]+\}/',
        $ccBody,
        $html,
        1
      );
    }
    if ($template === 'ptyrygieum') {
      $pgBody = 'body.ptyrygieum-consent-doc { font-family: Poppins, "Poppins Light", "Noto Sans Devanagari", Arial, Helvetica, sans-serif; font-size: 13px; line-height: 2; color: #000; max-width: none; margin: 0; padding: 0; }';
      $html = preg_replace(
        '/body\.ptyrygieum-consent-doc\s*\{[^}]+\}/',
        $pgBody,
        $html,
        1
      );
    }

    $letterhead = '';
    if ($template === 'admissionfromnikhil' || $template === 'initial-nursing-assessment' || $template === 'medication-administration' || $template === 'pac' || $template === 'surgical-safety-checklist' || $template === 'cataractconsent' || $template === 'ptyrygieum') {
      $letterheadData = $this->otAdmissionLetterheadPatientData($patient, $otScheduleId);
      if ($template === 'admissionfromnikhil') {
         $letterheadData['letterheadFormTitle'] = 'Admission Form';
      }
      if ($template === 'initial-nursing-assessment') {
         $letterheadData['letterheadFormTitle'] = 'Initial Nursing Assessment';
      }
      if ($template === 'medication-administration') {
         $letterheadData['letterheadFormTitle'] = 'Medication Order/Administration Record';
      }
      if ($template === 'surgical-safety-checklist') {
         $letterheadData['letterheadFormTitle'] = 'Surgical Safety Checklist – Ophthalmology';
      }
      if ($template === 'cataractconsent') {
         $letterheadData['letterheadFormTitle'] = 'मोतिबिन्दू शस्त्रक्रियेचे संमती पत्र';
      }
      if ($template === 'ptyrygieum') {
         $letterheadData['letterheadFormTitle'] = "\u{091F}\u{0947}\u{0930}\u{0940}\u{091C}\u{093F}\u{092F}\u{092E} \u{0936}\u{0938}\u{094D}\u{0924}\u{094D}\u{0930}\u{0915}\u{094D}\u{0930}\u{093F}\u{092F}\u{0947}\u{091A}\u{0947} \u{0938}\u{0902}\u{092E}\u{0924}\u{0940} \u{092A}\u{0924}\u{094D}\u{0930}";
      }
      $letterhead = view('ipd.partials.ot-doc-letterhead', $letterheadData)->render();
    }

    $headExtras = '';
    if ($template === 'admissionfromnikhil' || $template === 'initial-nursing-assessment' || $template === 'medication-administration' || $template === 'pac' || $template === 'surgical-safety-checklist' || $template === 'cataractconsent' || $template === 'ptyrygieum') {
      $headExtras .= '<link rel="stylesheet" href="' . e(asset('assets/fonts/feather.css')) . '">'
        . '<link rel="stylesheet" href="' . e(asset('assets/fonts/ionicons.css')) . '">';
    }

    if (!str_contains($html, 'window.print()')) {
      $printButton = '<div class="noPrint" style="text-align:right;margin:10px 20px 20px 0;"><button onclick="window.print()" style="background:#198754;border:0;border-radius:4px;color:#fff;padding:10px 18px;font-weight:bold;cursor:pointer;">Print</button></div>';
      $html = preg_replace('/<body(\s[^>]*)?>/i', '<body$1>' . $printButton . $letterhead, $html, 1);
      $html = str_replace('</head>', $headExtras . '<style>@media print {.noPrint{display:none!important;}}</style></head>', $html);
    } elseif ($letterhead !== '') {
      $html = preg_replace('/<body(\s[^>]*)?>/i', '<body$1>' . $letterhead, $html, 1);
    }

    switch ($template) {
      case 'admissionfromnikhil':
        $diagnosisClean = $this->stripTrailingDoctorSuffix($values['diagnosis']);
        $surgeryClean = $this->stripTrailingDoctorSuffix($values['surgery']);
        $gaClean = $this->stripTrailingDoctorSuffix($values['ga']);
        $html = str_replace('Consultant <span class="admission-faint-fill">_______________________</span>', 'Consultant ' . e($values['consultant']), $html);
        $html = str_replace('DOA <span class="admission-faint-fill">___________________</span>', 'DOA ' . e($values['date']), $html);
        $html = str_replace('DOD <span class="admission-faint-fill">_______________</span>', 'DOD ' . e($values['date']), $html);
        $diagRow = '<div class="adm-field-row"><strong class="adm-lbl">Diagnosis</strong><span class="adm-main">' . e($diagnosisClean) . '</span></div>';
        $opText = $values['operation_planned'] !== ''
          ? $this->stripTrailingDoctorSuffix($values['operation_planned'])
          : $surgeryClean;
        $opRow = '<div class="adm-field-row"><strong class="adm-lbl">Operation Planed</strong><span class="adm-main">'
          . ($opText !== '' ? nl2br(e($opText), false) : '&nbsp;') . '</span></div>';
        $anesText = $values['anesthesia_planned'] !== ''
          ? $this->stripTrailingDoctorSuffix($values['anesthesia_planned'])
          : $gaClean;
        $anesRow = '<div class="adm-field-row"><strong class="adm-lbl">Anesthesia Planed</strong><span class="adm-main">'
          . ($anesText !== '' ? nl2br(e($anesText), false) : '&nbsp;') . '</span></div>';
        $mhResolved = trim($this->resolveMedicalHistoryForAdmissionFromNikhil($patient));
        $mhMain = $this->isOtScheduleTextVisuallyEmpty($mhResolved)
          ? e($this->defaultOtMedicalHistoryPlaceholder())
          : nl2br(e($mhResolved, false), false);
        $mhRow = '<div class="adm-field-row"><strong class="adm-lbl">Medical History</strong><span class="adm-main">' . $mhMain . '</span></div>';
        $html = str_replace('__ADMISSION_NIKHIL_MH__', $mhRow, $html);
        $ocularHtml = $this->renderAdmissionOcularExaminationHtml($patient);
        $html = str_replace('__ADMISSION_NIKHIL_OCULAR__', $ocularHtml, $html);
        $html = str_replace('__ADMISSION_NIKHIL_DIAG__', $diagRow, $html);
        $html = str_replace('__ADMISSION_NIKHIL_OP__', $opRow, $html);
        $html = str_replace('__ADMISSION_NIKHIL_ANES__', $anesRow, $html);
        $siRaw = trim((string) ($patient->SpecialInstruction ?? ''));
        $siBlock = $siRaw !== ''
          ? '<div class="preop-special-instruction"><strong class="preop-special-instruction-lbl">Special instruction</strong>'
            . '<div class="preop-special-instruction-body">' . nl2br(e($siRaw), false) . '</div></div>'
          : '';
        $html = str_replace('__ADMISSION_NIKHIL_SPECIAL_INSTRUCTION__', $siBlock, $html);
        $eyeAbbr = $this->formatOtEyeAbbrevForPreop($values['eye']);
        $preopEyeInner = $eyeAbbr !== ''
          ? '<strong>' . e($eyeAbbr) . '</strong>'
          : '<strong>&nbsp;</strong>';
        $html = str_replace(
          '<span class="preop-dilate-eye">Right Eye /Left Eye</span>',
          '<span class="preop-dilate-eye">' . $preopEyeInner . '</span>',
          $html
        );
        $inaDoa = $values['date'] !== '' ? e($values['date']) : '—';
        $html = str_replace('__ADMISSION_NIKHIL_INA_DOA__', $inaDoa, $html);
        break;

      case 'initial-nursing-assessment':
        $html = str_replace('Name of Operation:______________________________________________________________', 'Name of Operation: ' . e($values['surgery']), $html);
        break;

      case 'medication-administration':
        $html = str_replace('Diagnosis:___________________________________________________________________', 'Diagnosis: ' . e($values['diagnosis']), $html);
        $html = str_replace('Surgery: _____________________________________________________________________', 'Surgery: ' . e($values['surgery']), $html);
        break;

      case 'pac':
        $surgeryCleanPac = $this->stripTrailingDoctorSuffix($values['surgery']);
        $opTextPac = $values['operation_planned'] !== ''
          ? $this->stripTrailingDoctorSuffix($values['operation_planned'])
          : $surgeryCleanPac;
        $pacOpHtml = $opTextPac !== '' ? nl2br(e($opTextPac), false) : '&nbsp;';
        $html = str_replace(
          '<p class="pac-op-line"><b>Operation Planed :</b> __________________________________________</p>',
          '<p class="pac-op-line"><b>Operation Planed :</b> ' . $pacOpHtml . '</p>',
          $html
        );
        $dxPac = trim((string) ($values['diagnosis'] ?? ''));
        $dxPacClean = $dxPac !== '' ? $this->stripTrailingDoctorSuffix($dxPac) : '';
        $html = str_replace(
           '__PAC_OT_DIAG_BLOCK__',
           $dxPacClean !== ''
              ? '<p class="pac-op-line"><b>Diagnosis</b> ' . nl2br(e($dxPacClean), false) . '</p>'
              : '',
           $html
        );
        $html = str_replace('__PAC_OT_BP__', $this->pacOtPrintCell($values['bp'] ?? ''), $html);
        $invParts = [];
        if (trim((string) ($values['bs'] ?? '')) !== '') {
           $invParts[] = '<strong>B.S.</strong> ' . e(trim((string) $values['bs']));
        }
        if (trim((string) ($values['us'] ?? '')) !== '') {
           $invParts[] = '<strong>U.S.</strong> ' . e(trim((string) $values['us']));
        }
        $iopR = trim((string) ($values['iop_re'] ?? ''));
        $iopL = trim((string) ($values['iop_le'] ?? ''));
        if ($iopR !== '' || $iopL !== '') {
           $iopTxt = $iopR !== '' && $iopL !== '' ? $iopR . ' / ' . $iopL : ($iopR !== '' ? $iopR : $iopL);
           $invParts[] = '<strong>IOP (RE/LE)</strong> ' . e($iopTxt);
        }
        $html = str_replace(
           '__PAC_OT_INVEST_BLOCK__',
           $invParts !== [] ? '<p class="pac-ot-inv-inline">' . implode(' &nbsp;&nbsp; ', $invParts) . '</p>' : '',
           $html
        );
        $anesParts = [];
        if (trim((string) ($values['anesthesia_planned'] ?? '')) !== '') {
           $anesParts[] = '<strong>Anesthesia planned</strong> ' . e(trim((string) $values['anesthesia_planned']));
        }
        $gaOt = trim((string) ($patient->Ga ?? ''));
        if ($gaOt !== '') {
           $anesParts[] = '<strong>GA</strong> ' . e($gaOt);
        }
        $html = str_replace(
           '__PAC_ANESTHESIA_BLOCK__',
           $anesParts !== [] ? '<p class="pac-anesthesia-ot">' . implode(' &nbsp; ', $anesParts) . '</p>' : '',
           $html
        );
        $html = str_replace('__PAC_ANESTHESIA_OT__', '', $html);
        $html = str_replace('__PAC_MEDICINE_GIVEN__', '&nbsp;', $html);
        $specInst = trim((string) ($values['special_instruction'] ?? ''));
        $html = str_replace(
           '__PAC_OT_REMARK__',
           $specInst !== '' ? nl2br(e($specInst), false) : '&nbsp;',
           $html
        );
        $mhPacBrief = trim($this->resolveMedicalHistoryForAdmissionFromNikhil($patient));
        $pacMedicalHistory = $this->isOtScheduleTextVisuallyEmpty($mhPacBrief)
          ? e($this->defaultOtMedicalHistoryPlaceholder())
          : e($mhPacBrief);
        $html = str_replace('__PAC_MEDICAL_HISTORY__', $pacMedicalHistory, $html);
        $pacPostopDoa = $values['date'] !== '' ? e($values['date']) : '—';
        $pacPostopPrintTime = e(now()->format('h:i A'));
        $html = str_replace('__PAC_POSTOP_DOA__', $pacPostopDoa, $html);
        $html = str_replace('__PAC_POSTOP_PRINT_TIME__', $pacPostopPrintTime, $html);
        break;

      case 'surgical-safety-checklist':
        $sscDoa = $values['date'] !== '' ? e($values['date']) : '—';
        $sscSurgeryClean = $this->stripTrailingDoctorSuffix($values['surgery']);
        $sscOpRaw = $values['operation_planned'] !== ''
          ? $this->stripTrailingDoctorSuffix($values['operation_planned'])
          : $sscSurgeryClean;
        $sscOpSingle = preg_replace('/\s+/u', ' ', trim((string) $sscOpRaw));
        $sscOp = $sscOpSingle !== '' ? e($sscOpSingle) : '—';
        $sscEyeAbbr = $this->formatOtEyeAbbrevForPreop($values['eye']);
        $sscEye = $sscEyeAbbr !== '' ? e($sscEyeAbbr) : '—';
        $sscSurgeryLine = $sscDoa . ' - ' . $sscOp . ' ' . $sscEye;
        $html = str_replace(
          '<p class="ssc-surgery-line">Date &amp; Name &amp; Site of Surgery: _________________________________________</p>',
          '<p class="ssc-surgery-line"><strong>Date &amp; Name &amp; Site of Surgery:</strong> <span class="ssc-surgery-line-value">' . $sscSurgeryLine . '</span></p>',
          $html
        );
        break;

      case 'cataractconsent':
        $doaDate = $values['date'] !== '' ? e($values['date']) : '—';
        $html = str_replace('__OT_DOC_DOA_DATE__', $doaDate, $html);
        break;

      case 'ptyrygieum':
        $doaDate = $values['date'] !== '' ? e($values['date']) : '—';
        $html = str_replace('__OT_DOC_DOA_DATE__', $doaDate, $html);
        break;
    }

    if ($template === 'pac') {
      $html = str_replace(
        '</body>',
        '<style>@media print { @page { size: A4 !important; margin: 0.1in 0.58in 0.1in 0.58in !important; } }</style></body>',
        $html
      );
    }
    if ($template === 'surgical-safety-checklist') {
      $html = str_replace(
        '</body>',
        '<style>@media print { @page { size: A4; margin: 5mm !important; } }</style></body>',
        $html
      );
    }
    if ($template === 'medication-administration') {
      $html = str_replace(
        '</body>',
        '<style>@media print { @page { size: A4 !important; margin: 8mm !important; } }</style></body>',
        $html
      );
    }
    if ($template === 'ptyrygieum') {
      $html = str_replace(
        '</body>',
        '<style>@media print { @page { size: A4 !important; margin: 3.5mm !important; } }</style></body>',
        $html
      );
    }
    if ($template === 'cataractconsent') {
      $html = str_replace(
        '</body>',
        '<style>@media print { @page { size: A4 !important; margin: 8mm 10mm !important; } }</style></body>',
        $html
      );
    }

    return $html;
   }

   function OtScheduled(){
    $otschid = $this->getOtSchId();
    $ototherschid = $this->getOtOtherSchId();
    //$patientList = (new MasterController)->patientList();
    $packagelist = (new PackageController)->packageList();
    $pterygiumlist = PterygiumMasterModel::where('Status', 1)->orderBy('Name')->get();
    $defaultPterygiumId = PterygiumMasterModel::where('Status', 1)->where('IsDefault', 1)->value('id');
    return view('/ipd/add-ot-scheduled',[
        'packagelist'=>$packagelist,
        'otschid'=>$otschid,
        'ototherschid'=>$ototherschid,
        'pterygiumlist'=>$pterygiumlist,
        'defaultPterygiumId'=>$defaultPterygiumId,
    ]);
   }

   function otListSearch(){
    return view('/ipd/ot-list-search');
   }

   function getOtSchId(){
        $result = OtScheduledModel::select()->where('Roll',1)->orderBy('id','desc')->get();
        return $result;
   }
   function getOtOtherSchId(){
    $result = OtScheduledModel::select()->where('Roll',2)->orderBy('id','desc')->get();
    return $result;
}

   function saveOtScheduled(Request $req){
    if($req->action == 'Save'){
        $OtScheduled = new OtScheduledModel;
        $OtScheduled->CreatedBy = Session::get('UserId');
        $OtScheduled->CreatedDate = date('Y-m-d');
        }
        else{
        $OtScheduled = OtScheduledModel::find($req->id); 
        $OtScheduled->ModifiedBy = Session::get('UserId');
        $OtScheduled->ModifiedDate = date('Y-m-d');  
        }
        $OtScheduled->PatientId = $req->PatientId;
        $OtScheduled->MrdNo = $req->MrdNo;
        $OtScheduled->PatientName = $req->PatientName;
        $OtScheduled->ScheduleDate = $req->ScheduleDate;
        $OtScheduled->ScheduleTime = $req->ScheduleTime;
        $OtScheduled->Phone = $req->Phone;
        $OtScheduled->Age = $req->Age;
        $OtScheduled->Address = $req->Address;
        $OtScheduled->Gender = $req->Gender;
        $OtScheduled->Eye = $req->Eye;
        $OtScheduled->K1Re = $req->K1Re;
        $OtScheduled->K1Le = $req->K1Le;
        $OtScheduled->K2Re = $req->K2Re;
        $OtScheduled->K2Le = $req->K2Le;
        $OtScheduled->Diff = $req->Diff;
        $OtScheduled->Category = $req->Category;
        $OtScheduled->IolPower = $req->IolPower;
        $OtScheduled->Aconstant = $req->Aconstant;
        $OtScheduled->Diagnosis = $req->Diagnosis;
        $OtScheduled->Ga = $req->Ga;
        $OtScheduled->Amount = $req->Amount;
        $OtScheduled->Bs = $req->Bs;
        $OtScheduled->Us = $req->Us;
        $OtScheduled->Bp = $req->Bp;
        $OtScheduled->Package = $req->Package;
        $OtScheduled->IopRe = $req->IopRe;
        $OtScheduled->IopLe = $req->IopLe;
        $OtScheduled->Advice = $req->Advice;
        $OtScheduled->PkgAmt = $req->PkgAmt;
        $OtScheduled->InsComp = $req->InsComp;
        $OtScheduled->ReqAmt = $req->ReqAmt;
        $OtScheduled->SanctAmt = $req->SanctAmt;
        $OtScheduled->AddAmt = $req->AddAmt;
        $OtScheduled->SettleAmt = $req->SettleAmt;
        $OtScheduled->SettleDate = $req->SettleDate;
        $OtScheduled->UtrNo = $req->UtrNo;
        $OtScheduled->AL = $req->AL;
        $OtScheduled->Acd = $req->Acd;
        $OtScheduled->Consultant = $req->Consultant;
        $OtScheduled->IolType = $req->IolType;
        $OtScheduled->Cyl = $req->Cyl;
        $OtScheduled->LT = $req->LT;
        $OtScheduled->Wtw = $req->Wtw;
        $OtScheduled->IolName = $req->IolName;
        $OtScheduled->AddIol = $req->AddIol;
        $OtScheduled->Language = $req->Language;
        $OtScheduled->Roll = 1;
        $OtScheduled->SrNo = $req->SrNo;
        if($req->PostPone == 1){
        $OtScheduled->PostPone = 1;
        }
        else{
          $OtScheduled->PostPone = 0;
        }
       
        $OtScheduled->Status = 1;
        if($req->Tab1 == 1){
          $OtScheduled->Tab1 = 1;
          }
          else{
            $OtScheduled->Tab1 = 0;
          }

          if($req->Tab2 == 1){
            $OtScheduled->Tab2 = 1;
            }
            else{
              $OtScheduled->Tab2 = 0;
            }

            if($req->Cataract == 1){
              $OtScheduled->Cataract = 1;
              }
              else{
                $OtScheduled->Cataract = 0;
              }

              $OtScheduled->SmsAdvice = $req->SmsAdvice;
        $OtScheduled->OcularExamination = $req->input('OcularExamination');
        $OtScheduled->MedicalHistory = $req->input('MedicalHistory');
        $OtScheduled->AnesthesiaPlanned = $req->input('AnesthesiaPlanned');
        $OtScheduled->OperationPlanned = $req->input('OperationPlanned');
        $OtScheduled->SpecialInstruction = $req->input('SpecialInstruction');
        $cnt = DB::table('tbl_fixed_date')->where('FixedDate',$req->ScheduleDate)->count();
        if($cnt > 0){
        return 0;
        }
        else{
          $OtScheduled->save();
          if($req->SmsAdvice!=''){
            $youtubelink = "https://www.youtube.com/@vyawaharenetralayaamravati4958/videos";

            $imgurl = "https://tcopnagpur.com/nerkarhosp/vyavhare_logo.jpeg";
            $field1 = $req->PatientName;
            $field2 = $req->SmsAdvice;
            $tempname = "vh_ot_scheduled";
            $field3 = date("d/m/Y", strtotime(str_replace('-', '/',$req->ScheduleDate)));
            $field4 = $youtubelink;
            $result = (new WhatsAppController)->sendMetaSms($imgurl,$req->Phone,$tempname,$field1,$field2,$field3,$field4);
          }
        return 1;
        }
        

   }


   function saveOtOtherScheduled(Request $req){
    if($req->action == 'Save'){
        $OtScheduled = new OtScheduledModel;
        $OtScheduled->CreatedBy = Session::get('UserId');
        $OtScheduled->CreatedDate = date('Y-m-d');
        }
        else{
        $OtScheduled = OtScheduledModel::find($req->id); 
        $OtScheduled->ModifiedBy = Session::get('UserId');
        $OtScheduled->ModifiedDate = date('Y-m-d');  
        }
        $OtScheduled->PatientId = $req->PatientId;
        $OtScheduled->MrdNo = $req->MrdNo;
        $OtScheduled->PatientName = $req->PatientName;
        $OtScheduled->ScheduleDate = $req->ScheduleDate;
        $OtScheduled->Phone = $req->Phone;
        $OtScheduled->Age = $req->Age;
        $OtScheduled->Address = $req->Address;
        $OtScheduled->Gender = $req->Gender;
        $OtScheduled->Eye = $req->Eye;
        $OtScheduled->K1Re = $req->K1Re;
        $OtScheduled->K1Le = $req->K1Le;
        $OtScheduled->K2Re = $req->K2Re;
        $OtScheduled->K2Le = $req->K2Le;
        $OtScheduled->Diff = $req->Diff;
        $OtScheduled->Category = $req->Category;
        $OtScheduled->IolPower = $req->IolPower;
        $OtScheduled->Aconstant = $req->Aconstant;
        $OtScheduled->Diagnosis = $req->Diagnosis;
        $OtScheduled->Ga = $req->Ga;
        $OtScheduled->PterygiumId = $req->PterygiumId ?: null;
        $OtScheduled->Amount = $req->Amount;
        $OtScheduled->Bs = $req->Bs;
        $OtScheduled->Us = $req->Us;
        $OtScheduled->Bp = $req->Bp;
        $OtScheduled->Package = $req->Package;
        $OtScheduled->IopRe = $req->IopRe;
        $OtScheduled->IopLe = $req->IopLe;
        $OtScheduled->Advice = $req->Advice;
        $OtScheduled->PkgAmt = $req->PkgAmt;
        $OtScheduled->InsComp = $req->InsComp;
        $OtScheduled->ReqAmt = $req->ReqAmt;
        $OtScheduled->SanctAmt = $req->SanctAmt;
        $OtScheduled->AddAmt = $req->AddAmt;
        $OtScheduled->SettleAmt = $req->SettleAmt;
        $OtScheduled->SettleDate = $req->SettleDate;
        $OtScheduled->UtrNo = $req->UtrNo;
        $OtScheduled->AL = $req->AL;
        $OtScheduled->Acd = $req->Acd;
        $OtScheduled->Consultant = $req->Consultant;
        $OtScheduled->IolType = $req->IolType;
        $OtScheduled->Cyl = $req->Cyl;
        $OtScheduled->LT = $req->LT;
        $OtScheduled->Wtw = $req->Wtw;
        $OtScheduled->IolName = $req->IolName;
        $OtScheduled->AddIol = $req->AddIol;
        $OtScheduled->Language = $req->Language;
        $OtScheduled->ScheduleTime = $req->ScheduleTime;
        $OtScheduled->Roll = 2;
        if($req->PostPone == 1){
        $OtScheduled->PostPone = 1;
        }
        else{
          $OtScheduled->PostPone = 0;
        }
       
        $OtScheduled->Status = 1;
        if($req->Tab1 == 1){
          $OtScheduled->Tab1 = 1;
          }
          else{
            $OtScheduled->Tab1 = 0;
          }

          if($req->Tab2 == 1){
            $OtScheduled->Tab2 = 1;
            }
            else{
              $OtScheduled->Tab2 = 0;
            }
            $OtScheduled->Cataract = 0;
            $OtScheduled->Status = 1;

            $OtScheduled->SmsAdvice = $req->SmsAdvice;
            $OtScheduled->OcularExamination = $req->input('OcularExamination');
        $OtScheduled->MedicalHistory = $req->input('MedicalHistory');
        $OtScheduled->AnesthesiaPlanned = $req->input('AnesthesiaPlanned');
        $OtScheduled->OperationPlanned = $req->input('OperationPlanned');
        $OtScheduled->SpecialInstruction = $req->input('SpecialInstruction');
        $cnt = DB::table('tbl_fixed_date')->where('FixedDate',$req->ScheduleDate)->count();
        if($cnt > 0){
        return 0;
        }
        else{
          $OtScheduled->save();
          if($req->SmsAdvice!=''){
            $youtubelink = "https://www.youtube.com/@vyawaharenetralayaamravati4958/videos";
            $imgurl = "https://tcopnagpur.com/nerkarhosp/vyavhare_logo.jpeg";
            $field1 = $req->PatientName;
            $field2 = $req->SmsAdvice;
            $tempname = "vh_ot_scheduled";
            $field3 = date("d/m/Y", strtotime(str_replace('-', '/',$req->ScheduleDate)));
            $field4 = $youtubelink;
            $result = (new WhatsAppController)->sendMetaSms($imgurl,$req->Phone,$tempname,$field1,$field2,$field3,$field4);

          }
        return 1;
        }
        

   }

   function getOtSchDetails(Request $req){
      /** @var \App\Models\OtScheduledModel|null $result */
      $result = OtScheduledModel::where(['id'=>$req->id,'Roll'=>1])->orderBy('id','desc')->first();
      if (!$result) {
         $result = OtScheduledModel::where(['id'=>$req->id,'Roll'=>2])->orderBy('id','desc')->first();
      }
      if (!$result) {
         return response()->json(0);
      }
      $payload = $result->toArray();
      $mrd = trim((string) ($result->MrdNo ?? ''));
      if ($mrd !== '') {
         $bund = $this->consultantOptometristArraysForAdmissionOcularTable($mrd);
         $payload['ConsultantCells'] = $bund['consult_data']['items'];
         $payload['OptoCells'] = $bund['opto_data']['items'];
         $optoLatest = OptoModel::query()->where('MrdNo', $mrd)
            ->orderByDesc('VisitDate')
            ->orderByDesc('VisitNo')
            ->orderByDesc('id')
            ->first();
         $payload['OptoMedicalCells'] = $this->optoMedicalCellsForOtGrid($optoLatest);
      }

      return response()->json($payload);
   }

   function getOtOtherSchDetails(Request $req){
    $result = OtScheduledModel::where(['id'=>$req->id,'Roll'=>2])->orderBy('id','desc')->first();
    if (!$result) {
        return response()->json(0);
    }
    $payload = $result->toArray();
    $mrd = trim((string) ($result->MrdNo ?? ''));
    if ($mrd !== '') {
        $bund = $this->consultantOptometristArraysForAdmissionOcularTable($mrd);
        $payload['ConsultantCells'] = $bund['consult_data']['items'];
        $payload['OptoCells'] = $bund['opto_data']['items'];
        $optoLatest = OptoModel::query()->where('MrdNo', $mrd)
            ->orderByDesc('VisitDate')
            ->orderByDesc('VisitNo')
            ->orderByDesc('id')
            ->first();
        $payload['OptoMedicalCells'] = $this->optoMedicalCellsForOtGrid($optoLatest);
    }

    return response()->json($payload);
   }

   

   function getMaxSchId(Request $req){
    // $result = DB::select("SELECT AUTO_INCREMENT FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'vyawaharehosp' AND TABLE_NAME = 'tbl_otscheduled'");
    // $max_id = $result[0]->AUTO_INCREMENT;
    // return $max_id;
    $max_id = OtScheduledModel::max('id');
    $MaxId = $max_id+1;
    return $MaxId;
   }

   function getMaxSchId2(Request $req){
    $max_id = OtScheduledModel::max('id');
    $MaxId = $max_id+1;
    return $MaxId;
   }

   function viewOtScheduleList(Request $req){
        $ToDate = $req->ToDate;
        $FromDate = $req->FromDate;
        $result = OtScheduledModel::whereBetween('ScheduleDate', array($FromDate, $ToDate))->where('PostPone','0')->get();
        return view('/ipd/view-ot-scheduled',['data'=>$result]);
   }

   function otSchList($ScheduleDate){
    $result = OtScheduledModel::whereBetween('ScheduleDate', array($ScheduleDate, $ScheduleDate))->where(['PostPone'=>'0','Roll'=>1])->get();
    $cnt = $result->count();
    $result2 = OtScheduledModel::whereBetween('ScheduleDate', array($ScheduleDate, $ScheduleDate))->where(['PostPone'=>'0','Roll'=>2])->get();
    $cnt2 = $result2->count();

    $pterygiumIds = $result2->pluck('PterygiumId')->filter()->unique()->values();
    $pterygiumShortNames = [];
    if ($pterygiumIds->isNotEmpty()) {
        $pterygiumShortNames = PterygiumMasterModel::whereIn('id', $pterygiumIds)
            ->pluck('ShortName', 'id')
            ->all();
    }

    return view('/ipd/view-ot-scheduled-lists',[
        'cnt'=>$cnt,
        'cnt2'=>$cnt2,
        'data'=>$result,
        'data2'=>$result2,
        'ScheduleDate'=>$ScheduleDate,
        'pterygiumShortNames'=>$pterygiumShortNames,
    ]);
   }

   function printOtDocument($id, $template){
    $templates = $this->otDocumentMap();
    abort_unless(array_key_exists($template, $templates), 404);

    $patient = OtScheduledModel::query()->findOrFail((int) $id);
    $templateInfo = $templates[$template];
    $filePath = base_path('docs/' . $templateInfo['file']);
    abort_unless(File::exists($filePath), 404);

    $html = File::get($filePath);
    $html = $this->injectOtDocumentData($html, $template, $patient, (int) $id);

    return response($html)->header('Content-Type', 'text/html; charset=UTF-8');
   }

   function deleteOtSchedule(Request $req){
    OtScheduledModel::find($req->id)->delete();
    return 1;
   }

   function preOptNotes($id){
    $result = OtScheduledModel::where('id',$id)->first();
    $ptsummary = PreOptTreatmentModel::where('PostId',$id)->get();

    $Treat_Name1 = (new OptoController)->convertMarathi($ptsummary[0]->TreatType1,$ptsummary[0]->TreatDose1,
    $ptsummary[0]->TreatFreq1,$ptsummary[0]->TreatDur1,$ptsummary[0]->TreatEye1);
$Treat_Name2 = (new OptoController)->convertMarathi($ptsummary[0]->TreatType2,$ptsummary[0]->TreatDose2,
    $ptsummary[0]->TreatFreq2,$ptsummary[0]->TreatDur2,$ptsummary[0]->TreatEye2);
$Treat_Name3 = (new OptoController)->convertMarathi($ptsummary[0]->TreatType3,$ptsummary[0]->TreatDose3,
    $ptsummary[0]->TreatFreq3,$ptsummary[0]->TreatDur3,$ptsummary[0]->TreatEye3);
$Treat_Name4 = (new OptoController)->convertMarathi($ptsummary[0]->TreatType4,$ptsummary[0]->TreatDose4,
    $ptsummary[0]->TreatFreq4,$ptsummary[0]->TreatDur4,$ptsummary[0]->TreatEye4);
$Treat_Name5 = (new OptoController)->convertMarathi($ptsummary[0]->TreatType5,$ptsummary[0]->TreatDose5,
    $ptsummary[0]->TreatFreq5,$ptsummary[0]->TreatDur5,$ptsummary[0]->TreatEye5);
$Treat_Name6 = (new OptoController)->convertMarathi($ptsummary[0]->TreatType6,$ptsummary[0]->TreatDose6,
    $ptsummary[0]->TreatFreq6,$ptsummary[0]->TreatDur6,$ptsummary[0]->TreatEye6);
$Treat_Name7 = (new OptoController)->convertMarathi($ptsummary[0]->TreatType7,$ptsummary[0]->TreatDose7,
    $ptsummary[0]->TreatFreq7,$ptsummary[0]->TreatDur7,$ptsummary[0]->TreatEye7);
$Treat_Name8 = (new OptoController)->convertMarathi($ptsummary[0]->TreatType8,$ptsummary[0]->TreatDose8,
    $ptsummary[0]->TreatFreq8,$ptsummary[0]->TreatDur8,$ptsummary[0]->TreatEye8);
$Treat_Name9 = (new OptoController)->convertMarathi($ptsummary[0]->TreatType9,$ptsummary[0]->TreatDose9,
    $ptsummary[0]->TreatFreq9,$ptsummary[0]->TreatDur9,$ptsummary[0]->TreatEye9);
$Treat_Name10 = (new OptoController)->convertMarathi($ptsummary[0]->TreatType10,$ptsummary[0]->TreatDose10,
    $ptsummary[0]->TreatFreq10,$ptsummary[0]->TreatDur10,$ptsummary[0]->TreatEye10);

    
    return view('/ipd/print-pre-operative-notes',['data'=>$result,'ptsummary'=>$ptsummary,'TreatName1'=>$Treat_Name1
    ,'TreatName2'=>$Treat_Name2,'TreatName3'=>$Treat_Name3,'TreatName4'=>$Treat_Name4
    ,'TreatName5'=>$Treat_Name5,'TreatName6'=>$Treat_Name6,'TreatName7'=>$Treat_Name7
    ,'TreatName8'=>$Treat_Name8,'TreatName9'=>$Treat_Name9,'TreatName10'=>$Treat_Name10]);
   }

   function preOptNotes2($id){
    $result = OtScheduledModel::where('id',$id)->first();
    return view('/ipd/print-pre-operative-notes-other',['data'=>$result]);
   }
   function printSurgicalPres($id){
     $result = DB::table('tbl_surgical_medicines as ts')
               ->leftJoin('tbl_otscheduled as tc', 'tc.id', '=', 'ts.OtSchId')
               ->leftJoin('tbl_medicines as tm', 'tm.id', '=', 'ts.MedId')
               ->select('ts.*','tc.*','tm.*')
               ->where('ts.OtSchId',$id)
               ->orderBy('ts.id','asc')->get();
               //return $result;
     $total = $result->sum('Amount');          
    return view('/ipd/print-surgical-pres',['data'=>$result,'total'=>$total]);
   }

   function printSurgicalPres2($id){
    $result = DB::table('tbl_surgical_medicines_other as ts')
              ->leftJoin('tbl_otscheduled as tc', 'tc.id', '=', 'ts.OtSchId')
              ->leftJoin('tbl_medicines as tm', 'tm.id', '=', 'ts.MedId')
              ->select('ts.*','tc.*','tm.*')
              ->where('ts.OtSchId',$id)
              ->orderBy('ts.id','asc')->get();
              //return $result;
    $total = $result->sum('Amount');          
   return view('/ipd/print-surgical-pres2',['data'=>$result,'total'=>$total]);
  }

   function fixedDate(Request $req){
      $FixedDate = $req->FixedDate;
      $data=array('FixedDate'=>$FixedDate);
      DB::table('tbl_fixed_date')->where('FixedDate',$FixedDate)->delete();
      $result = DB::table('tbl_fixed_date')->insert($data);
      echo 1;
   }

   /**
    * All rows in tbl_fixed_date (for OT “Lock Date” management modal).
    */
   function listFixedDates(Request $req)
   {
      $rows = DB::table('tbl_fixed_date')
         ->orderByDesc('FixedDate')
         ->get(['FixedDate']);

      return response()->json($rows);
   }

   /**
    * Remove one fixed date so OT can be scheduled on that day again.
    */
   function deleteFixedDate(Request $req)
   {
      $fixedDate = trim((string) $req->input('FixedDate', ''));
      if ($fixedDate === '' || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $fixedDate)) {
         return response()->json(['ok' => false, 'message' => 'Invalid date'], 422);
      }
      DB::table('tbl_fixed_date')->where('FixedDate', $fixedDate)->delete();

      return response()->json(['ok' => true]);
   }

   /**
    * Remove multiple fixed dates (bulk delete from OT lock-date modal).
    */
   function deleteFixedDatesBulk(Request $req)
   {
      $dates = $req->input('FixedDates', []);
      if (! is_array($dates)) {
         return response()->json(['ok' => false, 'message' => 'Invalid request'], 422);
      }
      $valid = [];
      foreach ($dates as $d) {
         $d = trim((string) $d);
         if ($d !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) {
            $valid[] = $d;
         }
      }
      $valid = array_values(array_unique($valid));
      if ($valid === []) {
         return response()->json(['ok' => false, 'message' => 'No valid dates selected'], 422);
      }
      DB::table('tbl_fixed_date')->whereIn('FixedDate', $valid)->delete();

      return response()->json(['ok' => true, 'deleted' => count($valid)]);
   }

   /**
    * Set PostPone from OT day list (same meaning as O.T. schedule form checkbox).
    */
   function updateOtPostponeInline(Request $req)
   {
      $id = (int) $req->input('id', 0);
      if ($id <= 0) {
         return response()->json(['ok' => false, 'message' => 'Invalid id'], 422);
      }
      $ppRaw = $req->input('PostPone');
      $postPone = ($ppRaw === 1 || $ppRaw === '1' || $ppRaw === true) ? 1 : 0;
      $row = OtScheduledModel::query()->where('id', $id)->first();
      if ($row === null) {
         return response()->json(['ok' => false, 'message' => 'Not found'], 404);
      }
      $row->PostPone = $postPone;
      $row->ModifiedBy = (int) (Session::get('UserId') ?: 0);
      $row->ModifiedDate = date('Y-m-d');
      $row->save();

      return response()->json(['ok' => true, 'PostPone' => $postPone]);
   }

   function surgicalPrescLists(Request $req){
        $result = MedicineModel::all();
        return view('/ipd/incsurgicalpreslists',['data'=>$result]);
   }

   function surgicalPrescLists2(Request $req){
    $result = MedicineModel::all();
    return view('/ipd/incsurgicalpreslists2',['data'=>$result]);
}

   function saveSurgicalPres(Request $req){
    $ProcId = $req->ProcId;
    $OtSchId = $req->id;
    DB::table('tbl_surgical_medicines')->where('OtSchId',$req->id)->delete();
    $result = DB::select("INSERT INTO tbl_surgical_medicines (OtSchId,MedId,Amount) SELECT '$OtSchId',id,Amount FROM tbl_medicines WHERE id IN ($ProcId)");
    return 1;
   }

   function saveSurgicalPres2(Request $req){
    $ProcId = $req->ProcId;
    $OtSchId = $req->id;
    DB::table('tbl_surgical_medicines_other')->where('OtSchId',$req->id)->delete();
    $result = DB::select("INSERT INTO tbl_surgical_medicines_other (OtSchId,MedId,Amount) SELECT '$OtSchId',id,Amount FROM tbl_medicines WHERE id IN ($ProcId)");
    return 1;
   }

   function getSurgTotAmount(Request $req){
    $ProcId = $req->ProcId;
    $result = DB::select("SELECT SUM(Amount) As Amount FROM tbl_medicines WHERE id IN ($ProcId)");
    return $result[0]->Amount;
   }

 

   function viewOtSchedulePostPoneList(Request $req){
     $ToDate = $req->ToDate;
     $FromDate = $req->FromDate;
     $result = OtScheduledModel::where(['PostPone'=>'1','Roll'=>1])->get();
     //return $result;
     return view('/ipd/view-postpone-ot-scheduled',['data'=>$result]);
   }

   function viewOtSchedulePostPoneList2(Request $req){
    $ToDate = $req->ToDate;
    $FromDate = $req->FromDate;
    $result = OtScheduledModel::where(['PostPone'=>'1','Roll'=>2])->get();
    //return $result;
    return view('/ipd/view-postpone-ot-scheduled2',['data'=>$result]);
  }

   function updateOperationDate(Request $req){
     $OperationDate = $req->OperationDate;
     $number = count($req->chechvalue);
     if($number > 0)  
     {  
        for($i=0; $i<$number; $i++)  
          {  
            if(trim($req->chechvalue[$i] != '0'))  
              {
                    $otid = $req->otid[$i];
                    OtScheduledModel::where(['id'=>$otid])->update(['ScheduleDate'=>$OperationDate,'PostPone'=>0]);     
              }
          }
     }

     return 1;
   }

   function updateOperationDate2(Request $req){
    $OperationDate = $req->OperationDate;
    $number = count($req->chechvalue);
    if($number > 0)  
    {  
       for($i=0; $i<$number; $i++)  
         {  
           if(trim($req->chechvalue[$i] != '0'))  
             {
                   $otid = $req->otid[$i];
                   OtScheduledModel::where(['id'=>$otid])->update(['ScheduleDate'=>$OperationDate,'PostPone'=>0]);     
             }
         }
    }

    return 1;
  }

   function viewOtSchLists(){
    return view('/ipd/view-all-ot-scheduled-list');

   }

   function preOptNotesTreatments($id){
    $catstatusresult = OtScheduledModel::select('Cataract')->where(['id'=>$id])->first();
    $catstatus = $catstatusresult->Cataract;
    $drugList = (new MasterController)->drugList();
    $durationList = (new MasterController)->durationList();

    $cnt = PreOptTreatmentModel::select()->where(['PostId'=>$id])->count();
    if($cnt > 0){}
    else{
    $PreOptTreatments = new PreOptTreatmentModel;
    $PreOptTreatments->PostId = $id;
    $PreOptTreatments->SaveStatus = 0;
    $PreOptTreatments->save();
    }
    $data3 = PreOptTreatmentModel::select()->where(['PostId'=>$id])->get();
    return view('/ipd/pre-opt-notes-treatments',['catstatus'=>$catstatus,'data3'=>$data3,'id'=>$id,'durationList'=>$durationList,'drugList'=>$drugList]);
   }


   

   function savePreOptNotesTreatments(Request $req){
      $PreOptTreatments = PreOptTreatmentModel::firstWhere(['PostId'=>$req->id]);
    
       $PreOptTreatments->Treatment = $req->Treatment;
       $PreOptTreatments->TreatChk1 = $req->TreatChk1;$PreOptTreatments->TreatType1 = $req->TreatType1;
       $PreOptTreatments->TreatName1 = $req->TreatName1;$PreOptTreatments->TreatDose1 = $req->TreatDose1;
       $PreOptTreatments->TreatFreq1 = $req->TreatFreq1;$PreOptTreatments->TreatDur1 = $req->TreatDur1;
       $PreOptTreatments->TreatEye1 = $req->TreatEye1;

       $PreOptTreatments->TreatChk2 = $req->TreatChk2;$PreOptTreatments->TreatType2 = $req->TreatType2;
       $PreOptTreatments->TreatName2 = $req->TreatName2;$PreOptTreatments->TreatDose2 = $req->TreatDose2;
       $PreOptTreatments->TreatFreq2 = $req->TreatFreq2;$PreOptTreatments->TreatDur2 = $req->TreatDur2;
       $PreOptTreatments->TreatEye2 = $req->TreatEye2;

       $PreOptTreatments->TreatChk3 = $req->TreatChk3;$PreOptTreatments->TreatType3 = $req->TreatType3;
       $PreOptTreatments->TreatName3 = $req->TreatName3;$PreOptTreatments->TreatDose3 = $req->TreatDose3;
       $PreOptTreatments->TreatFreq3 = $req->TreatFreq3;$PreOptTreatments->TreatDur3 = $req->TreatDur3;
       $PreOptTreatments->TreatEye3 = $req->TreatEye3;

       $PreOptTreatments->TreatChk4 = $req->TreatChk4;$PreOptTreatments->TreatType4 = $req->TreatType4;
       $PreOptTreatments->TreatName4 = $req->TreatName4;$PreOptTreatments->TreatDose4 = $req->TreatDose4;
       $PreOptTreatments->TreatFreq4 = $req->TreatFreq4;$PreOptTreatments->TreatDur4 = $req->TreatDur4;
       $PreOptTreatments->TreatEye4 = $req->TreatEye4;

       $PreOptTreatments->TreatChk5 = $req->TreatChk5;$PreOptTreatments->TreatType5 = $req->TreatType5;
       $PreOptTreatments->TreatName5 = $req->TreatName5;$PreOptTreatments->TreatDose5 = $req->TreatDose5;
       $PreOptTreatments->TreatFreq5 = $req->TreatFreq5;$PreOptTreatments->TreatDur5 = $req->TreatDur5;
       $PreOptTreatments->TreatEye5 = $req->TreatEye5;

       $PreOptTreatments->TreatChk6 = $req->TreatChk6;$PreOptTreatments->TreatType6 = $req->TreatType6;
       $PreOptTreatments->TreatName6 = $req->TreatName6;$PreOptTreatments->TreatDose6 = $req->TreatDose6;
       $PreOptTreatments->TreatFreq6 = $req->TreatFreq6;$PreOptTreatments->TreatDur6 = $req->TreatDur6;
       $PreOptTreatments->TreatEye6 = $req->TreatEye6;

       $PreOptTreatments->TreatChk7 = $req->TreatChk7;$PreOptTreatments->TreatType7 = $req->TreatType7;
       $PreOptTreatments->TreatName7 = $req->TreatName7;$PreOptTreatments->TreatDose7 = $req->TreatDose7;
       $PreOptTreatments->TreatFreq7 = $req->TreatFreq7;$PreOptTreatments->TreatDur7 = $req->TreatDur7;
       $PreOptTreatments->TreatEye7 = $req->TreatEye7;

       $PreOptTreatments->TreatChk8 = $req->TreatChk8;$PreOptTreatments->TreatType8 = $req->TreatType8;
       $PreOptTreatments->TreatName8 = $req->TreatName8;$PreOptTreatments->TreatDose8 = $req->TreatDose8;
       $PreOptTreatments->TreatFreq8 = $req->TreatFreq8;$PreOptTreatments->TreatDur8 = $req->TreatDur8;
       $PreOptTreatments->TreatEye8 = $req->TreatEye8;

       $PreOptTreatments->TreatChk9 = $req->TreatChk9;$PreOptTreatments->TreatType9 = $req->TreatType9;
       $PreOptTreatments->TreatName9 = $req->TreatName9;$PreOptTreatments->TreatDose9 = $req->TreatDose9;
       $PreOptTreatments->TreatFreq9 = $req->TreatFreq9;$PreOptTreatments->TreatDur9 = $req->TreatDur9;
       $PreOptTreatments->TreatEye9 = $req->TreatEye9;

       $PreOptTreatments->TreatChk10 = $req->TreatChk10;$PreOptTreatments->TreatType10 = $req->TreatType10;
       $PreOptTreatments->TreatName10 = $req->TreatName10;$PreOptTreatments->TreatDose10 = $req->TreatDose10;
       $PreOptTreatments->TreatFreq10 = $req->TreatFreq10;$PreOptTreatments->TreatDur10 = $req->TreatDur10;
       $PreOptTreatments->TreatEye10 = $req->TreatEye10;
       $PreOptTreatments->SaveStatus = 1;
       $PreOptTreatments->save();
   }

   function otSchList2($ScheduleDate){
    $result = OtScheduledModel::whereBetween('ScheduleDate', array($ScheduleDate, $ScheduleDate))->where(['PostPone'=>'0','Roll'=>1])->get();
    $cnt = $result->count();
    $result2 = OtScheduledModel::whereBetween('ScheduleDate', array($ScheduleDate, $ScheduleDate))->where(['PostPone'=>'0','Roll'=>2])->get();
    $cnt2 = $result2->count();
    //return $result2;
    return view('/ipd/view-ot-scheduled-lists-2',['cnt'=>$cnt,'cnt2'=>$cnt2,'data'=>$result,'data2'=>$result2,'ScheduleDate'=>$ScheduleDate]);
   }
}
