<style type="text/css">
#modal-report-surgical2 .surgical-pres-modal-content {
    display: flex;
    flex-direction: column;
    max-height: 90vh;
    height: 90vh;
}
#modal-report-surgical2 .surgical-pres-modal-body {
    flex: 1 1 auto;
    overflow: hidden;
    padding: 0;
    min-height: 0;
}
#modal-report-surgical2 .surgical-pres-scroll {
    height: 100%;
    overflow-y: auto;
    padding: 0.75rem 1rem;
    -webkit-overflow-scrolling: touch;
}
#modal-report-surgical2 .surgical-pres-scroll thead th {
    position: sticky;
    top: 0;
    background: #fff;
    z-index: 2;
    box-shadow: 0 1px 0 #dee2e6;
}
#modal-report-surgical2 .surgical-pres-modal-footer {
    flex: 0 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-top: 1px solid #dee2e6;
    background: #fff;
}
#modal-report-surgical2 .surgical-pres-footer-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.5rem;
}
#modal-report-surgical2 .surgical-pres-total-wrap {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 600;
    margin-left: auto;
}
#modal-report-surgical2 .surgical-pres-total-wrap #TotalAmount2 {
    min-width: 3rem;
    text-align: right;
}
</style>
<div class="modal fade" id="modal-report-surgical2" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" style="max-width: 50rem;">
        <div class="modal-content surgical-pres-modal-content">
            <div class="modal-header py-2">
                <h5 class="modal-title" style="width: 100%;" id="drugtitle">Surgical Prescriptions</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body surgical-pres-modal-body">
                <div class="surgical-pres-scroll" id="surgicalpresccustresult2"></div>
            </div>
            <div class="modal-footer surgical-pres-modal-footer">
                <div class="surgical-pres-footer-actions">
                    <button type="button" class="btn btn-primary btn-finish" onclick="saveSurgicalPres2()">Save</button>
                    <button type="button" class="btn btn-success btn-finish" onclick="printSurgicalPres2()">Print</button>
                </div>
                <div class="surgical-pres-total-wrap">
                    <span>Total Amount</span>
                    <span id="TotalAmount2">0</span>
                </div>
                <input type="hidden" id="TotAmt2" value="">
                <input type="hidden" id="ProcId2" name="ProcedureId[]" value="">
                <input type="hidden" id="actionsurg2" value="Save">
                <input type="hidden" id="surgsaveid2" value="">
            </div>
        </div>
    </div>
</div>
