{{-- OPD-style RE/LE grid (opd-details-print); shell template provides the “Examination” column heading. --}}
@php
  $ci = $consult_data['items'] ?? [];
  $oi = $opto_data['items'] ?? [];
  $ocularCellFilled = function (?string $value): bool {
      if ($value === null) {
          return false;
      }
      $s = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}\x{00A0}\x{180E}]/u', '', (string) $value);

      return trim($s) !== '';
  };
  $ocularShowReLeRow = function (?string $re, ?string $le) use ($ocularCellFilled): bool {
      return $ocularCellFilled($re) || $ocularCellFilled($le);
  };
@endphp
<div class="admission-ocular-print-frame">
<div class="admission-ocular-opd">
  <table width="100%" border="0" cellspacing="0" cellpadding="3" class="tblborder">
          <colgroup>
            <col style="width:14%" />
            <col style="width:40%" />
            <col style="width:46%" />
          </colgroup>
          <tr>
            <td width="14%" class="tdbrd admission-oc-lbl">&nbsp;</td>
            <td width="40%" align="left" valign="top" class="tdbrd admission-oc-col-head"><div align="center">RE</div></td>
            <td width="46%" align="left" valign="top" class="tdbrd admission-oc-col-head"><div align="center">LE</div></td>
          </tr>
          @if($ocularShowReLeRow($ci['ReOcMov'] ?? '', $ci['LeOcMov'] ?? ''))
          <tr>
            <td width="14%" align="left" valign="middle" class="tdbrd admission-oc-lbl">Oc. Movement </td>
            <td width="40%" align="left" valign="top" class="txtallvalues ocexamfont">{{ $ci['ReOcMov'] ?? '' }}</td>
            <td width="46%" align="left" valign="top" class="txtallvalues ocexamfont">{{ $ci['LeOcMov'] ?? '' }}</td>
          </tr>
          @endif
          @if($ocularShowReLeRow($ci['ReLids'] ?? '', $ci['LeLids'] ?? ''))
          <tr>
            <td height="21" align="left" valign="top" class="tdbrd admission-oc-lbl">Lids</td>
            <td align="left" valign="top" class="txtallvalues ocexamfont">{{ $ci['ReLids'] ?? '' }}</td>
            <td align="left" valign="top" class="txtallvalues ocexamfont">{{ $ci['LeLids'] ?? '' }}</td>
          </tr>
          @endif
          @if($ocularShowReLeRow($ci['ReConj'] ?? '', $ci['LeConj'] ?? ''))
          <tr>
            <td align="left" valign="middle" class="tdbrd admission-oc-lbl">Conjuntiva</td>
            <td align="left" valign="top" class="txtallvalues ocexamfont">{{ $ci['ReConj'] ?? '' }}</td>
            <td align="left" valign="top" class="txtallvalues ocexamfont">{{ $ci['LeConj'] ?? '' }}</td>
          </tr>
          @endif
          @if($ocularShowReLeRow($ci['ReCornea'] ?? '', $ci['LeCornea'] ?? ''))
          <tr>
            <td width="14%" height="50" align="left" valign="top" class="tdbrd admission-oc-lbl">Cornea</td>
            <td align="left" valign="top" class="txtallvalues txtfundus ocexamfont">{{ $ci['ReCornea'] ?? '' }}</td>
            <td align="left" valign="top" class="txtallvalues txtfundus ocexamfont">{{ $ci['LeCornea'] ?? '' }}</td>
          </tr>
          @endif
          @if($ocularShowReLeRow($ci['ReAntChamber'] ?? '', $ci['LeAntChamber'] ?? ''))
          <tr>
            <td class="tdbrd admission-oc-lbl">Ant Chamber </td>
            <td align="left" valign="top" class="txtallvalues ocexamfont">{{ $ci['ReAntChamber'] ?? '' }}</td>
            <td align="left" valign="top" class="txtallvalues ocexamfont">{{ $ci['LeAntChamber'] ?? '' }}</td>
          </tr>
          @endif
          @if($ocularShowReLeRow($ci['ReIris'] ?? '', $ci['LeIris'] ?? ''))
          <tr>
            <td class="tdbrd admission-oc-lbl">Iris</td>
            <td align="left" valign="top" class="txtallvalues ocexamfont">{{ $ci['ReIris'] ?? '' }}</td>
            <td align="left" valign="top" class="txtallvalues ocexamfont">{{ $ci['LeIris'] ?? '' }}</td>
          </tr>
          @endif
          @if($ocularShowReLeRow($ci['RePupil'] ?? '', $ci['LePupil'] ?? ''))
          <tr>
            <td class="tdbrd admission-oc-lbl">Pupil</td>
            <td align="left" valign="top" class="txtallvalues ocexamfont">{{ $ci['RePupil'] ?? '' }}</td>
            <td align="left" valign="top" class="txtallvalues ocexamfont">{{ $ci['LePupil'] ?? '' }}</td>
          </tr>
          @endif
          @php
            $iopRe = trim(($oi['IopAtRe2'] ?? '') ?: ($ci['ReIop'] ?? ''));
            $iopLe = trim(($oi['IopAtLe2'] ?? '') ?: ($ci['LeIop'] ?? ''));
          @endphp
          @if($ocularShowReLeRow($iopRe, $iopLe))
          <tr>
            <td class="tdbrd admission-oc-lbl">IOP</td>
            <td align="left" valign="top" class="txtallvalues ocexamfont">{{ $iopRe }}</td>
            <td align="left" valign="top" class="txtallvalues ocexamfont">{{ $iopLe }}</td>
          </tr>
          @endif
          @php
            $lensReCombined = ($ci['ReLens'] ?? '').($ci['ReLens2'] ?? '');
            $lensLeCombined = ($ci['LeLens'] ?? '').($ci['LeLens2'] ?? '');
          @endphp
          @if($ocularShowReLeRow($lensReCombined, $lensLeCombined))
          <tr>
            <td height="50" align="left" valign="middle" class="tdbrd admission-oc-lbl">Lens</td>
            <td align="left" valign="top" class="txtallvalues txtfundus ocexamfont">{{ $ci['ReLens'] ?? '' }}@if(($ci['ReLens2'] ?? '') !== '')<br>{{ $ci['ReLens2'] ?? '' }}@endif</td>
            <td align="left" valign="top" class="txtallvalues txtfundus ocexamfont">{{ $ci['LeLens'] ?? '' }}@if(($ci['LeLens2'] ?? '') !== '')<br>{{ $ci['LeLens2'] ?? '' }}@endif</td>
          </tr>
          @endif
          @if($ocularShowReLeRow($ci['ReNlp'] ?? '', $ci['LeNlp'] ?? ''))
          <tr>
            <td class="tdbrd admission-oc-lbl">NLP</td>
            <td align="left" valign="top" class="txtallvalues ocexamfont">{{ $ci['ReNlp'] ?? '' }}</td>
            <td align="left" valign="top" class="txtallvalues ocexamfont">{{ $ci['LeNlp'] ?? '' }}</td>
          </tr>
          @endif
        </table>
</div>
</div>
