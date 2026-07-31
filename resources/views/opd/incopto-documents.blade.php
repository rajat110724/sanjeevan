<style>
    #visit-documents-panel fieldset {
        overflow: visible;
    }

    #visit-documents-panel .visit-doc-upload-row {
        align-items: flex-start !important;
    }

    #visit-documents-panel .visit-doc-field {
        margin-bottom: 0;
    }

    #visit-documents-panel .visit-doc-field label {
        display: block;
        margin-bottom: 6px;
    }

    #visit-documents-panel input[type="file"].visit-doc-file-input {
        height: auto;
        min-height: 40px;
        padding: 8px 10px;
        line-height: 1.4;
        font-size: 14px;
        background: #fff;
        border: 1px solid #ced4da;
        border-radius: 4px;
        width: 100%;
        box-sizing: border-box;
    }

    #visit-documents-panel input[type="file"].visit-doc-file-input::-webkit-file-upload-button {
        padding: 6px 14px;
        margin-right: 10px;
        border: 1px solid #4FAFB8;
        border-radius: 4px;
        background: #4FAFB8;
        color: #fff;
        font-weight: 600;
        cursor: pointer;
    }

    #visit-documents-panel input[type="file"].visit-doc-file-input::file-selector-button {
        padding: 6px 14px;
        margin-right: 10px;
        border: 1px solid #4FAFB8;
        border-radius: 4px;
        background: #4FAFB8;
        color: #fff;
        font-weight: 600;
        cursor: pointer;
    }

    #visit-documents-panel .visit-doc-help {
        display: block;
        margin-top: 6px;
        font-size: 12px;
        line-height: 1.4;
    }

    #visit-documents-panel .visit-doc-upload-btn-wrap {
        padding-top: 28px;
    }

    #visit-documents-panel #visitDocRemarks {
        height: 40px;
        min-height: 40px;
    }

    #visit-documents-panel .visit-doc-actions {
        display: flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }

    #visit-documents-panel .visit-doc-action-btn {
        width: 32px !important;
        height: 32px !important;
        min-width: 32px !important;
        min-height: 32px !important;
        max-width: 32px !important;
        max-height: 32px !important;
        padding: 0 !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        line-height: 1 !important;
        font-size: 14px !important;
        border-radius: 4px;
        box-sizing: border-box;
        flex-shrink: 0;
    }

    #visit-documents-panel .visit-doc-table-loader {
        position: absolute;
        inset: 0;
        background: rgba(255, 255, 255, 0.75);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 5;
        font-weight: 600;
        color: #4FAFB8;
    }

    #visit-documents-panel .visit-doc-table-wrap {
        position: relative;
        min-height: 80px;
    }

    #visit-documents-panel .visit-doc-table-loader.show {
        display: flex;
    }

    #visitDocViewModal .modal-body {
        min-height: 420px;
        padding: 0;
        background: #f8f9fa;
    }

    #visitDocViewModal .visit-doc-preview-frame {
        width: 100%;
        height: 70vh;
        border: none;
        display: block;
        background: #fff;
    }

    #visitDocViewModal .visit-doc-preview-img {
        max-width: 100%;
        max-height: 70vh;
        display: block;
        margin: 0 auto;
    }

    #visitDocViewModal .visit-doc-preview-fallback {
        padding: 40px 20px;
        text-align: center;
    }
</style>

<div id="visit-documents-panel">
    <input type="hidden" id="DocMrdNo" value="{{ $MrdNo }}">
    <input type="hidden" id="DocVisitNo" value="{{ $VisitNo }}">
    <input type="hidden" id="DocVisitDate" value="{{ $VisitDate }}">

    <div class="row" style="margin-bottom: 12px;">
        <div class="col-md-12">
            <fieldset class="opto-panel-stretch">
                <legend>Upload Documents</legend>
                <div class="opto-fieldset-body" style="padding: 14px 12px 12px;">
                    <div class="row visit-doc-upload-row">
                        <div class="col-md-5 visit-doc-field">
                            <label class="lblclass">Select File(s)</label>
                            <input type="file" class="visit-doc-file-input" id="visitDocFiles" multiple
                                accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,image/*,application/pdf">
                            <small class="text-muted visit-doc-help">Allowed: Images, PDF, DOC, DOCX</small>
                        </div>
                        <div class="col-md-5 visit-doc-field">
                            <label class="lblclass">Remarks (optional)</label>
                            <input type="text" class="form-control" id="visitDocRemarks" placeholder="Brief description">
                        </div>
                        <div class="col-md-2 visit-doc-upload-btn-wrap">
                            <button type="button" class="btn btn-primary btn-block opto-action-btn" id="btnUploadVisitDoc">
                                <i class="fas fa-upload"></i> Upload
                            </button>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <fieldset class="opto-panel-stretch">
                <legend>Saved Documents <span class="badge badge-info" id="visitDocCount">{{ count($visitDocuments ?? []) }}</span></legend>
                <div class="opto-fieldset-body" style="padding: 8px;">
                    <div class="visit-doc-table-wrap">
                        <div class="visit-doc-table-loader" id="visitDocTableLoader">
                            <span><i class="fas fa-spinner fa-spin"></i> Loading documents...</span>
                        </div>
                        <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm mb-0" id="visitDocTable">
                            <thead>
                                <tr>
                                    <th style="width:40px;">#</th>
                                    <th>File Name</th>
                                    <th style="width:80px;">Type</th>
                                    <th style="width:80px;">Size</th>
                                    <th>Remarks</th>
                                    <th style="width:130px;">Uploaded On</th>
                                    <th style="width:120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="visitDocTableBody">
                                @forelse($visitDocuments ?? [] as $index => $doc)
                                <tr data-doc-id="{{ $doc->id }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $doc->OriginalName }}</td>
                                    <td>{{ strtoupper($doc->FileType) }}</td>
                                    <td>{{ number_format(($doc->FileSize ?? 0) / 1024, 1) }} KB</td>
                                    <td>{{ $doc->Remarks }}</td>
                                    <td>{{ $doc->CreatedDateTime ? date('d-m-Y H:i', strtotime($doc->CreatedDateTime)) : '' }}</td>
                                    <td class="visit-doc-actions">
                                        <button type="button" class="btn btn-info visit-doc-action-btn btn-view-visit-doc"
                                            data-id="{{ $doc->id }}"
                                            data-name="{{ e($doc->OriginalName) }}"
                                            data-type="{{ strtolower($doc->FileType ?? '') }}"
                                            title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <a href="{{ url('downloadVisitDocument/'.$doc->id) }}"
                                            class="btn btn-secondary visit-doc-action-btn" title="Download">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger visit-doc-action-btn btn-delete-visit-doc"
                                            data-id="{{ $doc->id }}" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr id="visitDocEmptyRow">
                                    <td colspan="7" class="text-center text-muted">No documents uploaded for this visit.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>
    </div>
</div>

<div class="modal fade" id="visitDocViewModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h5 class="modal-title" id="visitDocViewTitle">Document</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="visitDocViewBody"></div>
            <div class="modal-footer py-2">
                <a href="#" id="visitDocViewDownload" class="btn btn-secondary btn-sm" target="_blank">
                    <i class="fas fa-download"></i> Download
                </a>
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
