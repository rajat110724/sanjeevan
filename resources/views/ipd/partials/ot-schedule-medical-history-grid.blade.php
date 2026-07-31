@php
  $otSfx = $otSuffix ?? '';
  $ot_mh_dd = [
      ['', '…'],
      ['Days', 'Days'],
      ['Months', 'Months'],
      ['Years', 'Years'],
  ];
@endphp
{{-- 6-column Medical History grid (OtScheduled); value synced to hidden #MedicalHistory (JSON). --}}
<fieldset class="ot-mh-fieldset mb-0">
    <legend class="ot-mh-legend">Medical History</legend>
    <div class="table-responsive ot-mh-scroll">
    <table class="ot-mh-table w-100" cellspacing="0" cellpadding="0">
        <thead>
            <tr class="ot-mh-head-row">
                <th class="ot-mh-th">
                    <label class="ot-mh-chk-wrap mb-0"><input type="checkbox" id="ot_mh_chk_dm{{ $otSfx }}"> <span>DM</span></label>
                </th>
                <th class="ot-mh-th">
                    <label class="ot-mh-chk-wrap mb-0"><input type="checkbox" id="ot_mh_chk_ht{{ $otSfx }}"> <span>HT</span></label>
                </th>
                <th class="ot-mh-th">
                    <label class="ot-mh-chk-wrap mb-0"><input type="checkbox" id="ot_mh_chk_cad{{ $otSfx }}"> <span>C.A.D</span></label>
                </th>
                <th class="ot-mh-th">
                    <label class="ot-mh-chk-wrap mb-0"><input type="checkbox" id="ot_mh_chk_prostate{{ $otSfx }}"> <span>Prostate</span></label>
                </th>
                <th class="ot-mh-th">
                    <label class="ot-mh-chk-wrap mb-0"><input type="checkbox" id="ot_mh_chk_copd{{ $otSfx }}"> <span>C.O.P.D</span></label>
                </th>
                <th class="ot-mh-th">
                    <label class="ot-mh-chk-wrap mb-0"><input type="checkbox" id="ot_mh_chk_others{{ $otSfx }}"> <span>Others</span></label>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="ot-mh-td"><input type="text" class="ot-mh-note" id="ot_mh_note_dm{{ $otSfx }}" autocomplete="off" aria-label="DM notes"></td>
                <td class="ot-mh-td"><input type="text" class="ot-mh-note" id="ot_mh_note_ht{{ $otSfx }}" autocomplete="off" aria-label="HT notes"></td>
                <td class="ot-mh-td"><input type="text" class="ot-mh-note" id="ot_mh_note_cad{{ $otSfx }}" autocomplete="off" aria-label="C.A.D notes"></td>
                <td class="ot-mh-td"><input type="text" class="ot-mh-note" id="ot_mh_note_prostate{{ $otSfx }}" autocomplete="off" aria-label="Prostate notes"></td>
                <td class="ot-mh-td"><input type="text" class="ot-mh-note" id="ot_mh_note_copd{{ $otSfx }}" autocomplete="off" aria-label="C.O.P.D notes"></td>
                <td class="ot-mh-td"><input type="text" class="ot-mh-note" id="ot_mh_note_others{{ $otSfx }}" autocomplete="off" aria-label="Others notes"></td>
            </tr>
            <tr>
                <td class="ot-mh-td">
                    <select class="ot-mh-dd" id="ot_mh_sel_dm{{ $otSfx }}" aria-label="DM dropdown">
                        @foreach ($ot_mh_dd as $opt)
                            <option value="{{ $opt[0] }}">{{ $opt[1] }}</option>
                        @endforeach
                    </select>
                </td>
                <td class="ot-mh-td">
                    <select class="ot-mh-dd" id="ot_mh_sel_ht{{ $otSfx }}" aria-label="HT dropdown">
                        @foreach ($ot_mh_dd as $opt)
                            <option value="{{ $opt[0] }}">{{ $opt[1] }}</option>
                        @endforeach
                    </select>
                </td>
                <td class="ot-mh-td">
                    <select class="ot-mh-dd" id="ot_mh_sel_cad{{ $otSfx }}">
                        @foreach ($ot_mh_dd as $opt)
                            <option value="{{ $opt[0] }}">{{ $opt[1] }}</option>
                        @endforeach
                    </select>
                </td>
                <td class="ot-mh-td">
                    <select class="ot-mh-dd" id="ot_mh_sel_prostate{{ $otSfx }}">
                        @foreach ($ot_mh_dd as $opt)
                            <option value="{{ $opt[0] }}">{{ $opt[1] }}</option>
                        @endforeach
                    </select>
                </td>
                <td class="ot-mh-td">
                    <select class="ot-mh-dd" id="ot_mh_sel_copd{{ $otSfx }}">
                        @foreach ($ot_mh_dd as $opt)
                            <option value="{{ $opt[0] }}">{{ $opt[1] }}</option>
                        @endforeach
                    </select>
                </td>
                <td class="ot-mh-td">
                    <select class="ot-mh-dd" id="ot_mh_sel_others{{ $otSfx }}">
                        @foreach ($ot_mh_dd as $opt)
                            <option value="{{ $opt[0] }}">{{ $opt[1] }}</option>
                        @endforeach
                    </select>
                </td>
            </tr>
        </tbody>
    </table>
    </div>
    <input type="hidden" name="MedicalHistory" id="MedicalHistory{{ $otSfx }}" value="">
</fieldset>
