<!-- All MDL Reports -->

<div class="modal  fade" id="mdl_All_reports" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
aria-hidden="true" style="margin-top: 3%">
<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h4 class="modal-title" id="exampleModalLabel"> Report</h4>
      <button type="button" class="btn-close"
      style="background-color: white; cursor: pointer; position: absolute;" data-bs-dismiss="modal"
      aria-label="Close"></button>
      <!-- <button type="button" class="btn btn-success btn-sm" id="btn_prt_dt_rpt">PRINT</button> -->
      <button type="button" class="btn btn-primary btn-md" id="btn_prt_dt_rpt">PRINT</button>
    </div>

    <div class="modal-body">
      <div class="row">

        <div class="col-md-12">
          <form id="rpt_show_PRINT">
            <div class="col-md-12">
              <center>
                <img src="assets/img/3.jpg" class="img img-fluid "
                style="width: 100%; height: 130px; margin-top: -2%;">
              </center>
            </div>
            <div class="col-md-12">
              <div id="rpt_show"></div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

<!-- All MDL Reports -->


<!-- -----------MDL DELETE------------ -->
<div style="position: absolute">
  <div class="modal fade" id="mdl_delete_all" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
      <div class="modal-content" style="top: 150px;">
        <div class="model-header bg-primary p-15">
          <h4 class="modal-title text-center"
          style="font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif; color: #fff;">
        Delete Record</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12 text-center">
            <h6 style="font-size: 12px; text-align: center;color: primary;"><strong>Are you sure you
            want to delete this record?</strong></h6><br>
            <h1 style="font-family: impact; font-size: 20px; text-align: center; color: blue; "></h1>
          </div>
        </div>
        <div class="col-md-12 text-center ">
          <button type="submit" class="btn btn-danger btn-sm btn-circle "
          id="yes_d_btn"><span>YES</span></button>
          <button type="button" class="btn btn-primary btn-sm m-l-80" data-dismiss="modal"><span
            id="spm_deld_Faculty">NO</span></button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- END MDL DELETE -->













<!-- Address -->

<div class="modal fade" id="mdl_address" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">Address Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="address_alert"></div>
      <div class="modal-body">
        <form id="frm_address" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="address_pro" value="address_pro">
            <input type="hidden" name="add_no" id="add_no">
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">District</label>
            <input type="text" id="add_destrict" class="form-control" name="add_destrict" placeholder="Enter District" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Village</label>
            <input type="text" id="add_village" class="form-control" name="add_village" placeholder="Enter Village" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Area</label>
            <input type="text" id="add_area" class="form-control" name="add_area" placeholder="Enter Area" />
          </div>

          <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php echo $_SESSION['user']; ?>">
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_address">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_address">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<!-- Address -->

<!-- inhritance -->

<div class="modal fade" id="mdl_inhritance" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">inhritance Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="inhritance_alert"></div>
      <div class="modal-body">
        <form id="frm_inhritance" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="inhritance_pro" value="inhritance_pro">
            <input type="hidden" name="inh_no" id="inh_no">
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Name</label>
            <input type="text" id="inh_name" class="form-control" name="inh_name" placeholder="Enter Name" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Tell</label>
            <input type="text" id="inh_tell" class="form-control" name="inh_tell" placeholder="Enter Tell" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Relationship</label>
            <input type="text" id="inh_relationship" class="form-control" name="inh_relationship" placeholder="Enter Relationship" />
          </div>

          <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php echo $_SESSION['user']; ?>">
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_inhritance">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_inhritance">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<!-- inhritance -->

<!-- responsible -->

<div class="modal fade" id="mdl_responsible" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">responsible Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="responsible_alert"></div>
      <div class="modal-body">
        <form id="frm_responsible" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="responsible_pro" value="responsible_pro">
            <input type="hidden" name="res_no" id="res_no">
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Name</label>
            <input type="text" id="res_name" class="form-control" name="res_name" placeholder="Enter Name" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Tell</label>
            <input type="text" id="res_tell" class="form-control" name="res_tell" placeholder="Enter Tell" />
          </div>

          <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php echo $_SESSION['user']; ?>">
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_responsible">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_responsible">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<!-- responsible -->

<!-- customer -->

<div class="modal fade" id="mdl_customer">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Customer Modal</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div id="responsible_alert"></div>
      <div class="modal-body">
        <form id="fm" class="">
          <div class="row">

            <div class="mb-3  col-md-12">
              <input type="hidden" name="customers_pro" value="customers_pro">
              <input type="hidden" name="cus_no" id="cus_no">
            </div>

            <div class="col-md-6">
              <label for="form-label">Name</label>
              <input type="text" name="name1" class="form-control" id="name1" placeholder="Enter Name">
            </div>

            <div class="col-md-6">
              <label for="form-label">Tell</label>
              <input type="number" name="tell" class="form-control" id="tell" placeholder="Enter Tell">
            </div>

            <div class="col-md-6">
              <label for="form-label">Sex</label>
              <input type="text" name="sex1" class="form-control" id="sex1" placeholder="Enter Sex">
            </div>

            <div class="col-md-6">
              <label for="form-label">Birth Date</label>
              <input type="date" name="date1" class="form-control" id="date1" placeholder="Enter Date">
            </div>

            <div class="col-md-6">
              <label for="form-label">Place Birth</label>
              <input type="text" name="birth1" class="form-control" id="birth1" placeholder="Enter Place Birth">
            </div>

            <div class="col-md-6">
              <label for="form-label">Email</label>
              <input type="text" name="email1" class="form-control" id="email1" placeholder="Enter Email">
            </div>

            <div class="col-md-6 mt-0">
              <label for="form-label">Inhitance</label>
              <?php $coder->fillCombo("SELECT inh_no, inh_name FROM inhritance where deleted=0 order by inh_no", "cbm_inhritanc_cust_print", "Select Inhritance"); ?>
            </div>

            <div class="col-md-6 mt-0">
              <label for="form-label">Responsible/label>
                <?php $coder->fillCombo("Select res_no, res_name from responsible where deleted=0 order by res_no", "cbm_cus_respo_print", "Select Responsible"); ?>
              </div>

              <div class="col-md-12 mt-0">
                <label for="form-label">Address</label>
                <?php $coder->fillCombo("Select add_no, concat(district,' - ',village,' - ',area) address from address where deleted=0 order by add_no", "cbm_cus_address_print", "Select Address"); ?>
              </div>



              <div class="col-md-6">
               <label>Customer image</label>
               <input type="file"class="form-control" name="txtf" id="image_input" accept="image/png,image/jpg, image/jpeg">

               <div id="display_image" style=" 
               width: 220px;
               height: 212px;
               border:  1px solid red;

               border-radius: 10px;
               background-size: cover;
               "></div>
             </div> 

             <div class="col-md-6">
               <label>Customer signature</label>
               <input type="file" class="form-control" name="txtsin" id="signature" accept="image/png,image/jpg, image/jpeg">

               <div id="display_signa" style=" 
               width: 205px;
               height: 212px;
               border:  1px solid red;

               border-radius: 10px;
               background-size: cover;
               "></div>
             </div>

             

             <div class="col-md-6">
              <label for="form-label">Password Number</label>
              <input type="number" name="pass" class="form-control" id="pass" placeholder="Enter Passpord Number">
            </div>

            <div class="col-md-6">
              <label for="form-label">Type</label>
              <input type="text" name="typee" class="form-control" id="typee" placeholder="Enter Type">
            </div>




          </div>
        </form>
      </div>
      <div class="modal-footer bg-whitesmoke br">
        <button type="button" class="btn btn-primary" id="btn_sa">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_responsible">Update</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- Include SweetAlert2 via CDN -->

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const image_input = document.querySelector("#image_input");
    var upload_image = "";

    image_input.addEventListener("change", function () {
      const reader = new FileReader();
      reader.addEventListener("load", function () {
        upload_image = reader.result;
        document.querySelector("#display_image").style.backgroundImage = `url(${upload_image})`;
      });
      reader.readAsDataURL(this.files[0]);
    });

    const sig_input = document.querySelector("#signature");
    var upload_sig = "";

    sig_input.addEventListener("change", function () {
      const reader1 = new FileReader();
      reader1.addEventListener("load", function () {
        upload_sig = reader1.result;
        document.querySelector("#display_signa").style.backgroundImage = `url(${upload_sig})`;
      });
      reader1.readAsDataURL(this.files[0]);
    });

    $("#btn_sa").click(function () {
      alert();
      var formData = new FormData($("#fm")[0]);


      formData.append('txtf', $('#image_input')[0].files[0]);
      formData.append('txtsin', $('#signature')[0].files[0]);

      $.ajax({
        url: "base1.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {
                    // Use Swal.fire for SweetAlert2
                    alert(res);
                    console.log(res)
                  },
                  error: function (xhr, status, error) {
                    // Handle errors here, e.g., display an error message with Swal.fire
                    Swal.fire({
                      icon: 'error',
                      title: 'Error!',
                      text: 'An error occurred: ' + error,
                    });
                  }
                });
    });
  });
</script>


<!-- customer -->


<!-- job -->

<div class="modal fade" id="mdl_job" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">job Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="job_alert"></div>
      <div class="modal-body">
        <form id="frm_job" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="job_pro" value="job_pro">
            <input type="hidden" name="job_no" id="job_no">
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Name</label>
            <input type="text" id="job_name" class="form-control" name="job_name" placeholder="Enter Name" />
          </div>

          <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php echo $_SESSION['user']; ?>">
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_job">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_job">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<!-- job -->

<!-- employee -->

<div class="modal fade" id="mdl_employee" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">employee Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="employee_alert"></div>
      <div class="modal-body">
        <form id="frm_employee" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="employee_pro" value="employee_pro">
            <input type="hidden" name="emp_no" id="emp_no">
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Name</label>
            <input type="text" id="employee_name" class="form-control" name="employee_name" placeholder="Enter Name" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Tell</label>
            <input type="number" id="employee_tell" class="form-control" name="employee_tell" placeholder="Enter Tell" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Sex</label>
            <input type="text" id="employee_sex" class="form-control" name="employee_sex" placeholder="Enter Name" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Birth Year</label>
            <input type="date" id="employee_date" class="form-control" name="employee_date" placeholder="Enter Date" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Place Birth</label>
            <input type="text" id="employee_placa_birth" class="form-control" name="employee_placa_birth" placeholder="Enter Place Birth" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Email</label>
            <input type="text" id="employee_email" class="form-control" name="employee_email" placeholder="Enter Email" />
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">Address</label>
            <?php $coder->fillCombo("Select add_no, concat(district,' - ',village,' - ',area) address from address where deleted=0 order by add_no", "cbm_address_emp_print", "Select Address"); ?>
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">Responsible</label>
            <?php $coder->fillCombo("Select res_no, res_name from responsible where deleted=0 order by res_no", "cbm_respo_emp_print", "Select Respobsible"); ?>
          </div>

          <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php echo $_SESSION['user']; ?>">
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_employee">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_employee">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<!-- employee -->


<!-- assjob -->

<div class="modal fade" id="mdl_assjob" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">assjob Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="assjob_alert"></div>
      <div class="modal-body">
        <form id="frm_assjob" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="assjob_pro" value="assjob_pro">
            <input type="hidden" name="asj_no" id="asj_no">
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">Employee</label>
            <?php $coder->fillCombo("Select emp_no,  e.emp_name from employee e where deleted=0 order by emp_no", "cbm_employee_asjob_print", "Select Employee"); ?>
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">Job Name</label>
            <?php $coder->fillCombo("Select job_no, job_name from job where deleted=0 order by job_no", "cbm_job_assjob_print", "Select Job Name"); ?>
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Salary</label>
            <input type="number" id="ass_salary" class="form-control" name="ass_salary" placeholder="Enter Salary" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Assign Date</label>
            <input type="date" id="ass_date" class="form-control" name="ass_date" placeholder="Enter Date" />
          </div>         

          <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php echo $_SESSION['user']; ?>">
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_assjob">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_assjob">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<!-- assjob -->

<!-- employee_attendence -->

<div class="modal fade" id="mdl_employee_attendence" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">employee_attendence Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="employee_attendence_alert"></div>
      <div class="modal-body">
        <form id="frm_employee_attendence" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="employee_attendence_pro" value="employee_attendence_pro">
            <input type="hidden" name="emp_att_no_no" id="emp_att_no_no">
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">Employee</label>
            <?php $coder->fillCombo("Select emp_no,  e.emp_name from employee e where deleted=0 order by emp_no", "cbm_employee_employee_attendence_print", "Select Employee"); ?>
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Date</label>
            <input type="date" id="att_date" class="form-control" name="att_date" placeholder="Enter Date" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Time In</label>
            <input type="time" id="time_in" class="form-control" name="time_in" placeholder="Enter Time In" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Time Out</label>
            <input type="time" id="time_out" class="form-control" name="time_out" placeholder="Enter Time Out" />
          </div>                  

          <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php echo $_SESSION['user']; ?>">
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_employee_attendence">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_employee_attendence">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<!-- employee_attendence -->

<!-- expense -->

<div class="modal fade" id="mdl_expense" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">expense Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="expense_alert"></div>
      <div class="modal-body">
        <form id="frm_expense" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="expense_pro" value="expense_pro">
            <input type="hidden" name="exp_no" id="exp_no">
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Name</label>
            <input type="text" id="expense_name" class="form-control" name="expense_name" placeholder="Enter Name" />
          </div>

          <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php echo $_SESSION['user']; ?>">
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_expense">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_expense">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<!-- expense -->

<!-- expense_charge -->

<div class="modal fade" id="mdl_expense_charge" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">expense_charge Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="expense_charge_alert"></div>
      <div class="modal-body">
        <form id="frm_expense_charge" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="expense_charge_pro" value="expense_charge_pro">
            <input type="hidden" name="ex_ch_no" id="ex_ch_no">
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">Expense</label>
            <?php $coder->fillCombo("Select exp_no, e.exp_name  from expense e where deleted=0 order by exp_no", "cbm_expense_charge_expense_print", "Select Expense"); ?>
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Amount</label>
            <input type="number" id="expense_chargeamount" class="form-control" name="expense_chargeamount" placeholder="Enter Amount" />
          </div>
          <div class="col-md-6 mb-3">
            <label  class="form-label">Date</label>
            <input type="date" id="expense_chargedate" class="form-control" name="expense_chargedate" placeholder="Enter Date" />
          </div>

          <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php echo $_SESSION['user']; ?>">
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_expense_charge">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_expense_charge">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<!-- expense_charge -->

<!-- expense_payment -->

<div class="modal fade" id="mdl_expense_payment" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">expense_payment Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="expense_payment_alert"></div>
      <div class="modal-body">
        <form id="frm_expense_payment" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="expense_payment_pro" value="expense_payment_pro">
            <input type="hidden" name="exp_py_no" id="exp_py_no">
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">Expense Charge</label>
            <?php $coder->fillCombo("Select ex_ch_no, e.exp_name  from expense e , expense_charge ec where e.exp_no=ec.exp_no and  ec.deleted=0 order by ex_ch_no", "cbm_expense_payment_expense_charge_print", "Select Expense Charge"); ?>
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Amount</label>
            <input type="number" id="expense_payment_amount" class="form-control" name="expense_payment_amount" placeholder="Enter Amount" />
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">Account</label>
            <?php $coder->fillCombo("Select acc_no, acc_name from accounts where deleted=0 order by acc_no", "cbm_expense_payment_account_print", "Select Accounts"); ?>
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Date</label>
            <input type="date" id="expense_payment_date" class="form-control" name="expense_payment_date" placeholder="Enter Date" />
          </div>

          <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php echo $_SESSION['user']; ?>">
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_expense_payment">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_expense_payment">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<!-- expense_payment -->

<!-- salary_charge -->

<div class="modal fade" id="mdl_salary_charge" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">salary_charge Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="salary_charge_alert"></div>
      <div class="modal-body">
        <form id="frm_salary_charge" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="salary_charge_pro" value="salary_charge_pro">
            <input type="hidden" name="sal_ch_no" id="sal_ch_no">
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">Assign Job</label>
            <?php $coder->fillCombo("Select asj_no, e.emp_name  from employee e , assjob a where e.emp_no=a.emp_no and  a.deleted=0 order by asj_no", "cbm_salary_charge_assjob_print", "Select Assign Job"); ?>
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Amount</label>
            <input type="number" id="salary_charge_amount" class="form-control" name="salary_charge_amount" placeholder="Enter Amount" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Date</label>
            <input type="date" id="salary_charge_date" class="form-control" name="salary_charge_date" placeholder="Enter Date" />
          </div>

          <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php echo $_SESSION['user']; ?>">
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_salary_charge">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_salary_charge">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<!-- salary_charge -->

<!-- salary_payment -->

<div class="modal fade" id="mdl_salary_payment" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">salary_payment Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="salary_payment_alert"></div>
      <div class="modal-body">
        <form id="frm_salary_payment" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="salary_payment_pro" value="salary_payment_pro">
            <input type="hidden" name="sal_no" id="sal_no">
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">Assign Job</label>
            <?php $coder->fillCombo("Select asj_no, e.emp_name  from employee e , assjob a where e.emp_no=a.emp_no and  a.deleted=0 order by asj_no", "cbm_salary_payment_assjob_print", "Select Assign Job"); ?>
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">Salary Charge</label>
            <?php $coder->fillCombo("Select sal_ch_no, a.salary  from salary_charge sc , assjob a where sc.asj_no=a.asj_no and sc.deleted=0 order by sal_ch_no", "cbm_salary_payment_salary_charge_print", "Select Salary Charge"); ?>
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Amount</label>
            <input type="number" id="salary_payment_amount" class="form-control" name="salary_payment_amount" placeholder="Enter Amount" />
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">Account</label>
            <?php $coder->fillCombo("Select acc_no, acc_name from accounts where deleted=0 order by acc_no", "cbm_salary_payment_account_print", "Select Accounts"); ?>
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Date</label>
            <input type="date" id="salary_payment_date" class="form-control" name="salary_payment_date" placeholder="Enter Date" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Description</label>
            <input type="text" id="salary_payment_description" class="form-control" name="salary_payment_description" placeholder="Enter Description" />
          </div>

          <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php echo $_SESSION['user']; ?>">
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_salary_payment">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_salary_payment">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<!-- salary_payment -->


<!-- accounts -->

<div class="modal fade" id="mdl_accounts" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">accounts Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="accounts_alert"></div>
      <div class="modal-body">
        <form id="frm_accounts" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="accounts_pro" value="accounts_pro">
            <input type="hidden" name="acc_no" id="acc_no">
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Account Number</label>
            <input type="number" id="accounts_number" class="form-control" name="accounts_number" placeholder="Enter Account Number" />
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">Customer</label>
            <?php $coder->fillCombo("Select cus_no, c.name from customers c  where c.deleted=0 order by cus_no", "cbm_accounts_assjob_print", "Select Customer"); ?>
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Balance</label>
            <input type="number" id="accounts_balance" class="form-control" name="accounts_balance" placeholder="Enter Balance" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Date</label>
            <input type="date" id="accounts_date" class="form-control" name="accounts_date" placeholder="Enter Date" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Description</label>
            <input type="text" id="accounts_description" class="form-control" name="accounts_description" placeholder="Enter Description" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Pin</label>
            <input type="number" id="accounts_pin" class="form-control" name="accounts_pin" placeholder="Enter Pin" />
          </div>

          <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php echo $_SESSION['user']; ?>">
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_accounts">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_accounts">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<!-- accounts -->

<!-- deposit -->

<div class="modal fade" id="mdl_deposit" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">deposit Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="deposit_alert"></div>
      <div class="modal-body">
        <form id="frm_deposit" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="deposit_pro" value="deposit_pro">
            <input type="hidden" name="dep_no" id="dep_no">
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">Account</label>
            <?php $coder->fillCombo("Select acc_no, acc_name from accounts where deleted=0 order by acc_no", "cbm_deposit_acc_print", "Select Accounts"); ?>
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Amount</label>
            <input type="number" id="deposit_amount" class="form-control" name="deposit_amount" placeholder="Enter Amount" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Date</label>
            <input type="date" id="deposit_date" class="form-control" name="deposit_date" placeholder="Enter Date" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Description</label>
            <input type="text" id="deposit_description" class="form-control" name="deposit_description" placeholder="Enter Description" />
          </div>

          <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php echo $_SESSION['user']; ?>">
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_deposit">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_deposit">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<!-- deposit -->

<!-- withdraw -->

<div class="modal fade" id="mdl_withdraw" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">withdraw Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="withdraw_alert"></div>
      <div class="modal-body">
        <form id="frm_withdraw" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="withdraw_pro" value="withdraw_pro">
            <input type="hidden" name="with_no" id="with_no">
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">Account</label>
            <?php $coder->fillCombo("Select acc_no, acc_name from accounts where deleted=0 order by acc_no", "cbm_withdraw_acc_print", "Select Accounts"); ?>
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Amount</label>
            <input type="number" id="withdraw_amount" class="form-control" name="withdraw_amount" placeholder="Enter Amount" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Date</label>
            <input type="date" id="withdraw_date" class="form-control" name="withdraw_date" placeholder="Enter Date" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Description</label>
            <input type="text" id="withdraw_description" class="form-control" name="withdraw_description" placeholder="Enter Description" />
          </div>

          <div class="col-md-6">
               <label>Customer image</label>
               <input type="file"class="form-control" name="txtf" id="image_input" accept="image/png,image/jpg, image/jpeg">

               <div id="display_image11" style=" 
               width: 220px;
               height: 212px;
               border:  1px solid red;

               border-radius: 10px;
               background-size: cover;
               "></div>
             </div> 

             <div class="col-md-6">
               <label>Customer signature</label>
               <input type="file" class="form-control" name="txtsin" id="signature" accept="image/png,image/jpg, image/jpeg">

               <div id="display_signa11" style=" 
               width: 205px;
               height: 212px;
               border:  1px solid red;

               border-radius: 10px;
               background-size: cover;
               "></div>
             </div>


          <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php echo $_SESSION['user']; ?>">
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_withdraw">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_withdraw">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function () {
    $("#cbm_withdraw_acc_print").change(function () {
      // alert();
        var sql = "SELECT ifnull(sum(balance),0) lacag from accounts,customers where customers.cus_no=accounts.cus_no AND acc_no='" + $("#cbm_withdraw_acc_print").val() + "'";
        
        $.ajax({
            url: "search.php",
            data: "qry=" + sql,
            success: function (res) {
                var result = res.split(',')[0];
                txt_ammo3.value = result;
            }
        });

        var sql1 = "SELECT accounts.acc_no,customers.image,customers.Signature from customers,accounts where customers.cus_no=accounts.cus_no and acc_no='" + $("#cbm_withdraw_acc_print").val() + "'";
        // alert(sql1)
        $.ajax({
            url: "mydata/serach.php",
            data: "qry=" + sql1,
            success: function (res) {
              alert(res);
                var sawiro = res.split(",")[1];
                var second = res.split(",")[2];

               // alert(sawiro);
                //alert(second);

                $("#display_image11").css("background-image", "url('images/" + sawiro + "')");
                $("#display_signa11").css("background-image", "url('images/" + second + "')");
            }
        });
    });

        $("#btn_save_withdraw").click(function () {
        $.ajax({
            url: "need2.php",
            data: $("#frm_withdraw").serialize(),
            success: function (res) {
                if (res == "Inserted successfully") {
                    Swal.fire({
                        icon: 'success',
                        title: res,
                        text: "Well done",
                    });
                    $("#mdl_All_reports").modal("show");
                    $("#withdraw").modal("hide");
                    $("#tbl_id_withdraw").load(" .tbl_cls_withdraw", function () {
                        $('#dt_withdraw').DataTable({ aaSorting: [[0, 'desc']] });
                    });
                    var qry = "call withdraw_info()";
                    $.post("config/SYD_Table.php", "qry=" + qry, function (data) {
                        $("#rpt_show").html(data);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: res,
                        text: '',
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'OK'
                    });
                }
            }
        });
    });
});


     
 </script>

<!-- withdraw -->



<!-- transfer_account -->

<div class="modal fade" id="mdl_transfer_account" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">transfer_account Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="transfer_account_alert"></div>
      <div class="modal-body">
        <form id="frm_transfer_account" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="transfer_account_pro" value="transfer_account_pro">
            <input type="hidden" name="tr_no" id="tr_no">
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">From Account</label>
            <?php $coder->fillCombo("Select acc_no, acc_name from accounts where deleted=0 order by acc_no", "cbm_transfer_account_from_print", "Select From Accounts"); ?>
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">To Account</label>
            <?php $coder->fillCombo("Select acc_no, acc_name from accounts where deleted=0 order by acc_no", "cbm_transfer_account_to_print", "Select To Accounts"); ?>
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Amount</label>
            <input type="number" id="transfer_account_amount" class="form-control" name="transfer_account_amount" placeholder="Enter Amount" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Date</label>
            <input type="date" id="transfer_account_date" class="form-control" name="transfer_account_date" placeholder="Enter Date" />
          </div>

          <div class="col-md-12 mb-3">
            <label  class="form-label">Description</label>
            <input type="text" id="transfer_account_description" class="form-control" name="transfer_account_description" placeholder="Enter Description" />
          </div>

          <div class="col-md-6">
               <label>Customer image</label>
               <input type="file"class="form-control" name="txtf" id="image_input" accept="image/png,image/jpg, image/jpeg">

               <div id="display_image1" style=" 
               width: 220px;
               height: 212px;
               border:  1px solid red;

               border-radius: 10px;
               background-size: cover;
               "></div>
             </div> 

             <div class="col-md-6">
               <label>Customer signature</label>
               <input type="file" class="form-control" name="txtsin" id="signature" accept="image/png,image/jpg, image/jpeg">

               <div id="display_signa1" style=" 
               width: 205px;
               height: 212px;
               border:  1px solid red;

               border-radius: 10px;
               background-size: cover;
               "></div>
             </div>


          <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php echo $_SESSION['user']; ?>">
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_transfer_account">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_transfer_account">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

 <script>
$(document).ready(function () {
    $("#cbm_transfer_account_from_print").change(function () {
      // alert();
        var sql = "SELECT ifnull(sum(balance),0) lacag from accounts,customers where customers.cus_no=accounts.cus_no AND acc_no='" + $("#cbm_transfer_account_from_print").val() + "'";
        
        $.ajax({
            url: "search.php",
            data: "qry=" + sql,
            success: function (res) {
                var result = res.split(',')[0];
                txt_ammo3.value = result;
            }
        });

        var sql1 = "SELECT accounts.acc_no,customers.image,customers.Signature from customers,accounts where customers.cus_no=accounts.cus_no and acc_no='" + $("#cbm_transfer_account_from_print").val() + "'";
        // alert(sql1)
        $.ajax({
            url: "serach2.php",
            data: "qry=" + sql1,
            success: function (res) {
                var sawiro = res.split(",")[1];
                var second = res.split(",")[2];

               // alert(sawiro);
                //alert(second);

                $("#display_image1").css("background-image", "url('images/" + sawiro + "')");
                $("#display_signa1").css("background-image", "url('images/" + second + "')");
            }
        });
    });

    $("#btn_save_transfer_account").click(function () {
        $.ajax({
            url: "need2.php",
            data: $("#frm_transfer_account").serialize(),
            success: function (res) {
                if (res == "Inserted successfully") {
                    Swal.fire({
                        icon: 'success',
                        title: res,
                        text: "Well done",
                    });
                    $("#mdl_All_reports").modal("show");
                    $("#transfer_account").modal("hide");
                    $("#tbl_id_transfer_account").load(" .tbl_cls_transfer_account", function () {
                        $('#dt_transfer_account').DataTable({ aaSorting: [[0, 'desc']] });
                    });
                    var qry = "call transfer_account_info()";
                    $.post("config/SYD_Table.php", "qry=" + qry, function (data) {
                        $("#rpt_show").html(data);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: res,
                        text: '',
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'OK'
                    });
                }
            }
        });
    });
});


     
 </script>

<!-- transfer_account -->

<!-- usertype -->

<div class="modal fade" id="mdl_usertype" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">usertype Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="usertype_alert"></div>
      <div class="modal-body">
        <form id="frm_usertype" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="usertype_pro" value="usertype_pro">
            <input type="hidden" name="us_ty_no" id="us_ty_no">
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Name</label>
            <input type="text" id="usertype_name" class="form-control" name="usertype_name" placeholder="Enter Name" />
          </div>

          <!-- <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php// echo $_SESSION['user']; ?>">
          </div> -->

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_usertype">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_usertype">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<!-- usertype -->

<!-- users -->

<div class="modal fade" id="mdl_users" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">users Modal</h5>
        <button
        type="button"
        class="btn-close"
        data-bs-dismiss="modal"
        aria-label="Close"
        ></button>
      </div>
      <div id="users_alert"></div>
      <div class="modal-body">
        <form id="frm_users" class="">
        <div class="row">

          <div class="col-md-12">
            <input type="hidden" name="users_pro" value="users_pro">
            <input type="hidden" name="us_no" id="us_no">
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Fullname</label>
            <input type="text" id="users_fullname" class="form-control" name="users_fullname" placeholder="Enter Fullname" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Gmail</label>
            <input type="text" id="users_email" class="form-control" name="users_email" placeholder="Enter Gmail" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Tell</label>
            <input type="text" id="users_tell" class="form-control" name="users_tell" placeholder="Enter Tell" />
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Username</label>
            <input type="text" id="users_usarname" class="form-control" name="users_usarname" placeholder="Enter Username" />
          </div>

          <div class="col-md-6 mt-0">
            <label for="form-label">Usertype</label>
            <?php $coder->fillCombo("Select us_ty_no, usertype from usertype order by us_ty_no", "cbm_user_usertype_print", "Select Usertype"); ?>
          </div>

          <div class="col-md-6 mb-3">
            <label  class="form-label">Name</label>
            <input type="text" id="users_name" class="form-control" name="users_name" placeholder="Enter Name" />
          </div>

          <!-- <div class="col-md-6 mt-0">
            <input type="hidden" name="us_no" class="form-control" value="<?php// echo $_SESSION['user']; ?>">
          </div> -->

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btn_save_users">Save</button>
        <button type="button" class="btn btn-primary" id="btn_update_users">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>        
      </div>
    </div>
  </div>
</div>

<!-- users -->

