@php $otSfx = $otSuffix ?? ''; @endphp
{{-- Consultant DETAIL FINDINGS–style grid for O.T. schedule (fills via JS). Syncs into hidden name="OcularExamination". --}}
<div class="ot-df-wrap w-100">
    <table class="ot-df-table w-100" cellspacing="0" cellpadding="0">
        <thead>
            <tr>
                <th class="ot-df-corner"></th>
                <th class="ot-df-eye">
                    <label class="custom-control custom-checkbox mb-0 ot-df-eye-lbl"><input type="checkbox" class="custom-control-input" id="OtChkReNorm{{ $otSfx }}" checked><span class="custom-control-label font-weight-bold">RE</span></label>
                </th>
                <th class="ot-df-eye">
                    <label class="custom-control custom-checkbox mb-0 ot-df-eye-lbl"><input type="checkbox" class="custom-control-input" id="OtChkLeNorm{{ $otSfx }}" checked><span class="custom-control-label font-weight-bold">LE</span></label>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr><td class="ot-df-label">Oc. Movement</td>
                <td><input type="text" class="ot-df-input" id="ot_oc_ReOcMov{{ $otSfx }}" autocomplete="off"></td>
                <td><input type="text" class="ot-df-input" id="ot_oc_LeOcMov{{ $otSfx }}" autocomplete="off"></td></tr>
            <tr><td class="ot-df-label">Lids</td>
                <td><input type="text" class="ot-df-input" id="ot_oc_ReLids{{ $otSfx }}" autocomplete="off"></td>
                <td><input type="text" class="ot-df-input" id="ot_oc_LeLids{{ $otSfx }}" autocomplete="off"></td></tr>
            <tr><td class="ot-df-label">Conjunctiva</td>
                <td><input type="text" class="ot-df-input" id="ot_oc_ReConj{{ $otSfx }}" autocomplete="off"></td>
                <td><input type="text" class="ot-df-input" id="ot_oc_LeConj{{ $otSfx }}" autocomplete="off"></td></tr>
            <tr><td class="ot-df-label">Cornea</td>
                <td><input type="text" class="ot-df-input" id="ot_oc_ReCornea{{ $otSfx }}" autocomplete="off"></td>
                <td><input type="text" class="ot-df-input" id="ot_oc_LeCornea{{ $otSfx }}" autocomplete="off"></td></tr>
            <tr><td class="ot-df-label">Cornea Remark</td>
                <td><input type="text" class="ot-df-input" id="ot_oc_ReCorneaRemark{{ $otSfx }}" autocomplete="off"></td>
                <td><input type="text" class="ot-df-input" id="ot_oc_LeCorneaRemark{{ $otSfx }}" autocomplete="off"></td></tr>
            <tr><td class="ot-df-label">Ant. Chamber</td>
                <td><input type="text" class="ot-df-input" id="ot_oc_ReAntChamber{{ $otSfx }}" autocomplete="off"></td>
                <td><input type="text" class="ot-df-input" id="ot_oc_LeAntChamber{{ $otSfx }}" autocomplete="off"></td></tr>
            <tr><td class="ot-df-label">Iris</td>
                <td><input type="text" class="ot-df-input" id="ot_oc_ReIris{{ $otSfx }}" autocomplete="off"></td>
                <td><input type="text" class="ot-df-input" id="ot_oc_LeIris{{ $otSfx }}" autocomplete="off"></td></tr>
            <tr><td class="ot-df-label">Pupil</td>
                <td><input type="text" class="ot-df-input" id="ot_oc_RePupil{{ $otSfx }}" autocomplete="off"></td>
                <td><input type="text" class="ot-df-input" id="ot_oc_LePupil{{ $otSfx }}" autocomplete="off"></td></tr>
            <tr><td class="ot-df-label">IOP</td>
                <td><input type="text" class="ot-df-input" id="ot_oc_IopRe{{ $otSfx }}" autocomplete="off"></td>
                <td><input type="text" class="ot-df-input" id="ot_oc_IopLe{{ $otSfx }}" autocomplete="off"></td></tr>
            <tr><td class="ot-df-label">Lens</td>
                <td><input type="text" class="ot-df-input" id="ot_oc_ReLens{{ $otSfx }}" autocomplete="off"></td>
                <td><input type="text" class="ot-df-input" id="ot_oc_LeLens{{ $otSfx }}" autocomplete="off"></td></tr>
            <tr><td class="ot-df-label">Lens 2</td>
                <td><input type="text" class="ot-df-input" id="ot_oc_ReLens2{{ $otSfx }}" autocomplete="off"></td>
                <td><input type="text" class="ot-df-input" id="ot_oc_LeLens2{{ $otSfx }}" autocomplete="off"></td></tr>
            <tr><td class="ot-df-label">NLP</td>
                <td><input type="text" class="ot-df-input" id="ot_oc_ReNlp{{ $otSfx }}" autocomplete="off"></td>
                <td><input type="text" class="ot-df-input" id="ot_oc_LeNlp{{ $otSfx }}" autocomplete="off"></td></tr>
            <tr><td class="ot-df-label">Remark</td>
                <td colspan="2"><input type="text" class="ot-df-input" id="ot_oc_CouncRemark{{ $otSfx }}" placeholder="Remark" autocomplete="off"></td></tr>
        </tbody>
    </table>
    <input type="hidden" name="OcularExamination" id="OcularExamination{{ $otSfx }}" value="">
</div>
