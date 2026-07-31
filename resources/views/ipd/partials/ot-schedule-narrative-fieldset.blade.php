{{-- Diagnosis / Advice / SMS Advice — same fieldset layout as consultant form --}}
<fieldset class="ot-narrative-fieldset mb-0">
    <legend>{{ $legend }}</legend>
    <div class="ot-narrative-row">
        <textarea class="form-control ot-narrative-textarea" name="{{ $name }}" id="{{ $id }}"
            placeholder="">{{ $value ?? '' }}</textarea>
        <span class="input-group-append">
            <button class="btn btn-secondary" type="button" data-toggle="modal" data-target="#modal-report"
                title="Pick from list" aria-label="Pick from list"
                onclick="getValue('{{ $modalType }}','{{ $id }}')">...</button>
        </span>
    </div>
</fieldset>
