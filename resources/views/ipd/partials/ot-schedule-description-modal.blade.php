{{-- O.T. schedule: add master rows into tbl_decriptions (no shared IDs with masters/inccommonmodal) --}}
<div class="modal fade" id="modal-ot-desc-master" tabindex="-1" role="dialog" aria-labelledby="modalOtDescMasterLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h5 class="modal-title" id="modalOtDescMasterLabel">Add</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body py-2">
                <input type="hidden" id="OtDescModal_Type" value="">
                <div class="form-group mb-2">
                    <label class="form-label mb-0" for="OtDescModal_Description">Description <span
                            class="text-danger">*</span></label>
                    <textarea name="OtDescModal_Description" id="OtDescModal_Description" class="form-control" rows="3"
                        placeholder="Enter text to save as a selectable option"></textarea>
                </div>
                <button type="button" class="btn btn-primary btn-sm" id="OtDescModal_btnSave">Save</button>
            </div>
        </div>
    </div>
</div>
