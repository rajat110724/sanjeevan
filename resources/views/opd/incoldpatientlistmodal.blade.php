<style>
    #modal-ptlist .modal-dialog {
        max-width: 70rem;
    }
    #modal-ptlist .modal-content {
        max-height: calc(100vh - 40px);
        display: flex;
        flex-direction: column;
    }
    #modal-ptlist .modal-body {
        overflow: hidden;
        display: flex;
        flex-direction: column;
        min-height: 0;
        padding-bottom: 12px;
    }
    #modal-ptlist .patientlist-search-wrap {
        flex: 0 0 auto;
    }
    #modal-ptlist .patientlist-wrap {
        position: relative;
        flex: 1 1 auto;
        min-height: 280px;
        max-height: 420px;
        margin-top: 8px;
    }
    #modal-ptlist .patientlist-scroll {
        height: 100%;
        max-height: 420px;
        overflow-y: auto;
        overflow-x: auto;
        border: 1px solid #c5dddd;
        border-radius: 6px;
        background: #fff;
    }
    #modal-ptlist .patientlist-scroll table {
        width: 100%;
        margin-bottom: 0;
        table-layout: fixed;
    }
    #modal-ptlist .patientlist-scroll thead th {
        position: sticky;
        top: 0;
        z-index: 3;
        background-color: rgb(65, 110, 110);
        color: #fff;
        border-color: #5a8585;
        white-space: nowrap;
        padding: 10px 12px;
        font-size: 13px;
    }
    #modal-ptlist .patientlist-scroll tbody td {
        padding: 8px 12px;
        font-size: 13px;
        vertical-align: middle;
        word-break: break-word;
    }
    #modal-ptlist .patientlist-scroll .col-mrd { width: 90px; }
    #modal-ptlist .patientlist-scroll .col-name { width: 28%; }
    #modal-ptlist .patientlist-scroll .col-address { width: 42%; }
    #modal-ptlist .patientlist-scroll .col-phone { width: 120px; }
    #modal-ptlist .patientlist-scroll tbody tr {
        cursor: pointer;
    }
    #modal-ptlist .patientlist-scroll tbody tr:hover td {
        background-color: #e8f6f7;
    }
    #modal-ptlist .patientlist-loader {
        display: none;
        position: absolute;
        inset: 0;
        z-index: 5;
        background: rgba(255, 255, 255, 0.82);
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 8px;
        font-size: 14px;
        font-weight: 600;
        color: #416E6E;
        border-radius: 6px;
    }
    #modal-ptlist .patientlist-loader.is-visible {
        display: flex;
    }
    #modal-ptlist .patientlist-hint {
        padding: 24px 12px;
        text-align: center;
        color: #7a9494;
        font-size: 14px;
    }
</style>
<div class="modal fade insert_frm22" id="modal-ptlist" tabindex="-1" role="dialog"
    aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Patient Lists</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row patientlist-search-wrap">
                    <div class="form-group col-md-12 mb-2">
                        <label class="floating-label" for="Patient_Name">Patient Name <span class="text-danger">*</span></label>
                        <input type="text" id="Patient_Name" name="PatientName" class="form-control"
                            placeholder="Type name, MRD, phone or address (min 2 characters)"
                            autocomplete="off" spellcheck="false">
                        <div class="clearfix"></div>
                    </div>
                </div>
                <div class="patientlist-wrap">
                    <div id="patientlist-loader" class="patientlist-loader">
                        <div class="spinner-border text-info" role="status" style="width: 2rem; height: 2rem;"></div>
                        <span>Loading...</span>
                    </div>
                    <div id="patientlist" class="patientlist-scroll">
                        <div class="patientlist-hint">Type at least 2 characters to search patients.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
