<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title>{{projectTitle()}}</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=no,minimum-scale=1,maximum-scale=1">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Codedthemes">
    @include('headerscript')
    <script src="{{url('ckeditor/ckeditor.js')}}"></script>
<style type="text/css">
fieldset legend {
    background: inherit;
    font-family: "Lato", sans-serif;
    color: #650812;
    font-size: 15px;
    left: 10px;
    padding: 0 10px;
    position: absolute;
    top: -12px;
    font-weight: 400;
    width: auto !important;
    border: none !important;
}

fieldset {
    background: #ffffff;
    border: 1px solid #C43853;
    border-radius: 5px;
    margin: 15px 0 1px 0;
    padding: 10px;
    position: relative;
}

.form-control {
    min-height: 1px;
    height: 25px;
}

.table th,
.table td {
    padding: 0.325rem;
}
</style>

</head>
<div class="container-fluid flex-grow-1 container-p-y">
    <h4 class="font-weight-bold py-3 mb-0">Preview Medical Certificate</h4>

    <form id="validation-form" novalidate="novalidate" method="POST" enctype="multipart/form-data" autocomplete="off"
        action="/{{projectUrl()}}savePrintMedicalCerti">
        <input type="hidden" name="actionvalue" id="actionvalue" value="Save">
        <input type="hidden" name="saveid" id="saveid" value="{{$id}}">
        @csrf
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">

                        <fieldset>
                            <legend>Preview Certificate</legend>
                            <div class="form-group col-lg-12">
                                <textarea name="Details" class="form-control" id="editor1" placeholder="Details"
                                    required>{{$preview}}</textarea>
                                <div class="clearfix"></div>
                            </div>

                            <div class="col-sm-12">
                                    <div class="form-group">
                                <button type="submit" name="submit" class="btn btn-primary btn-finish"
                    id="submit">Save & Print</button>
                    </div>
                                </div>
                        </fieldset>






                    </div>
                </div>
            </div>

        </div>
    </form>





</div>
@include('footerscript')

<script>
CKEDITOR.replace('editor1');
</script>
