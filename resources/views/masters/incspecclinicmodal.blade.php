<div class="modal fade" id="modal-report-spec" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" style="max-width: 70rem; ">
        <div class="modal-content">


            <div class="modal-header" >
                <h5 class="modal-title" style="width: 100%;" id="specclinictitle">Add New Speciality Clinic 
                <!-- <marquee width="80%" direction="left" style="padding-top: 0px;color: red;font-size: 16px;">
                Before adding the new drug please save the consultant record if filled.
</marquee> -->
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
            <form>
                        @csrf
                        <div class="row">
                        <input type="hidden" id="Spaction" value="Save">
                            <input type="hidden" id="Spid" />
                        
                           
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="floating-label" for="Name">Clinic Name <span
                                            class="text-danger">*</span></label>
                                            <input class="form-control" list="spDataList2" name="SpClinicName" id="SpClinicName"  value="" required="">
        <datalist id="spDataList2">
        @foreach($clinicnameList as $result)
       <option value="{{$result->ClinicName}}">
           @endforeach
        </datalist>
                                </div>
                            </div>



                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="floating-label" for="Phone">Cousultant Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="SpName" id="SpName" placeholder=""
                                        required="">
                                </div>
                            </div>


                            <div class="col-sm-12">
                                <button class="btn btn-primary" type="button" id="specclinicbtn" onclick="saveSpecialityClinic()">Submit</button>
                                <button class="btn btn-danger" data-dismiss="modal">close</button>
                            </div>
                        </div>
                    </form>
                    <br>
                    <div class="table-responsive" id="speccliniccustresult">

                    </div>
            </div>
            </div>
            </div>
            </div>