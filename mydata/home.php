<!-- <div class="tab-pane fade show active" id="homepage">
  <div class="row">
    <div class="col-lg-12 mb-12 order-0">
      <div class="card">
        <div class="d-flex align-items-end row">
          <div class="col-sm-7">
            <div class="card-body">
              <h5 class="card-title text-primary">Congratulations John! 🎉</h5>
              <p class="mb-4">
                You have done <span class="fw-bold">72%</span> more sales today. Check your new badge in
                your profile.
              </p>

              <a href="javascript:;" class="btn btn-sm btn-outline-primary">View Badges</a>
            </div>
          </div>
          <div class="col-sm-5 text-center text-sm-left">
            <div class="card-body pb-0 px-0 px-md-4">
              <img
              src="assets/img/illustrations/man-with-laptop-light.png"
              height="140"
              alt="View Badge User"
              data-app-dark-img="illustrations/man-with-laptop-dark.png"
              data-app-light-img="illustrations/man-with-laptop-light.png"
              />
            </div>
          </div>
        </div>
      </div>
    </div>                
  </div>
</div> -->

<div class="tab-pane fade show active" id="homepage">

 <!-- row -->
 <div class="container-fluid">
  <div class="form-head d-flex mb-3 mb-md-4 align-items-start">
   <div class="me-auto d-none d-lg-block">
    <h3 class="text-black font-w600">Welcome to BARBAARIYE</h3>
    <p class="mb-0 fs-18">Barbaariye Bank Dashboard</p>
  </div>
  
                          <!--  <div class="input-group search-area ms-auto d-inline-flex">
                              <input type="text" class="form-control" placeholder="Search here">
                              <div class="input-group-append">
                                 <button type="button" class="input-group-text"><i class="flaticon-381-search-2"></i></button>
                              </div>
                            </div> -->
                            
                          </div>
                          <div class="row"> 








                           <div class="col-xl-3 col-xxl-4 col-lg-6 col-sm-6">
                            <div class="widget-stat card bg-primary">
                             <div class="card-body  p-4">
                              <div class="media">
                               <span class="me-3">
                                <i class="la la-users"></i>
                              </span>
                              <div class="media-body text-white">
                                <p class="mb-1">Total Customer</p>
                                <h3 class="text-white"><?php 
                                $db=new mysqli("localhost","root","","onlinebanking");
                                $query = "select cus_no from customers ORDER BY cus_no";
                                $query_run = mysqli_query($db,$query);
                                $row = mysqli_num_rows($query_run);
                                echo '<h2 style="color:white; font-weight:bold;font-size:40px;">'.$row.'</h2>';
                                
                                ?></h3>
                                <div class="progress mb-2 bg-info">
                                  <div class="progress-bar progress-animated bg-light" style="width: 80%"></div>
                                </div>
                                <small>80% Increase in 20 Days</small>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="col-xl-3 col-xxl-4 col-lg-6 col-sm-6">
                        <div class="widget-stat card bg-primary">
                         <div class="card-body p-4">
                          <div class="media">
                           <span class="me-3">
                            <i class="la la-user"></i>
                          </span>
                          <div class="media-body text-white">
                            <p class="mb-1">Total Account</p>
                            <h3 class="text-white"><?php  $db=new mysqli("localhost","root","","onlinebanking");
                            $query = "select acc_no from accounts ORDER BY acc_no";
                            $query_run = mysqli_query($db,$query);
                            $row = mysqli_num_rows($query_run);
                            echo '<h2 style="color:white; font-weight:bold;font-size:40px;">'.$row.'+</h2>';
                            
                            ?></h3>
                            <div class="progress mb-2 bg-info">
                              <div class="progress-bar progress-animated bg-light" style="width: 50%"></div>
                            </div>
                            <small>50% Increase in 25 Days</small>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-xl-3 col-xxl-4 col-lg-6 col-sm-6">
                    <div class="widget-stat card bg-primary">
                     <div class="card-body p-4">
                      <div class="media">
                       <span class="me-3">
                        <i class="la la-graduation-cap"></i>
                      </span>
                      <div class="media-body text-white">
                        <p class="mb-1">Total Employees</p>
                        <h3 class="text-white"><?php  $db=new mysqli("localhost","root","","onlinebanking");
                        $query = "select emp_no from employee ORDER BY emp_no";
                        $query_run = mysqli_query($db,$query);
                        $row = mysqli_num_rows($query_run);
                        echo '<h2 style="color:white; font-weight:bold;font-size:40px;">'.$row.'+</h2>';
                        
                        ?></h3>
                        <div class="progress mb-2 bg-info">
                          <div class="progress-bar progress-animated bg-light" style="width: 76%"></div>
                        </div>
                        <small>76% Increase in 20 Days</small>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="mt-4 col-xl-3 col-xxl-4 col-lg-6 col-sm-6">
                <div class="widget-stat card bg-info">
                 <div class="card-body  p-4">
                  <div class="media">
                   <span class="me-3">
                    <i class="flaticon-381-user-1"></i>
                  </span>
                  <div class="media-body text-white text-right">
                    <p class="mb-1">Users</p>
                    <h3 class="text-white"><?php  $db=new mysqli("localhost","root","","onlinebanking");
                    $query = "select us_no from users ORDER BY us_no";
                    $query_run = mysqli_query($db,$query);
                    $row = mysqli_num_rows($query_run);
                    echo '<h2 style="color:white; font-weight:bold;font-size:40px;">'.$row.'+</h2>';
                    
                    ?></h3>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="mt-4 col-xl-3 col-xxl-4 col-lg-6 col-sm-6">
            <div class="widget-stat card bg-info">
             <div class="card-body p-4">
              <div class="media">
               <span class="me-3">
                <i class="la la-dollar"></i>
              </span>
              <div class="media-body text-white text-right">
                <p class="mb-1">Amount</p>
                <h3 class="text-white">
                 <?php 
                 $db=new mysqli("localhost","root","","onlinebanking");
                 $query = "SELECT sum(balance) as 'balance' from accounts";

                 $res = mysqli_query($db,$query);
                 $data = mysqli_fetch_array($res);
                 echo '<h2 style="color:white;font-weight:bold;font-size:40px">' .'$'.$data['balance'] .'</h2>';

                 ?>
               </h3>
             </div>
           </div>
         </div>
       </div>
     </div>

     <div class="mt-4 col-xl-3 col-xxl-4 col-lg-6 col-sm-6">
      <div class="widget-stat card bg-info">
       <div class="card-body p-4">
        <div class="media">
         <span class="me-3">
          <i class="flaticon-381-calendar-1"></i>
        </span>
        <div class="media-body text-white text-right">
          <p class="mb-1">Buildings</p>
          <h3 class="text-white">2</h3>
        </div>
      </div>
    </div>
  </div>
</div>


</div>
</div>
</div>




<div
class="tab-pane fade"
id="resgister"
role="tabpanel"
>
<div class="col-xl-12">
  <h6 class="text-muted">Basic</h6>
  <div class="nav-align-top mb-4">
    <ul class="nav nav-tabs" role="tablist">

      <li class="nav-item">
        <button
        type="button"
        class="nav-link active"
        role="tab"
        data-bs-toggle="tab"
        data-bs-target="#address"
        aria-controls="address"
        aria-selected="true"
        >
        Address
      </button>
    </li>

    <li class="nav-item">
      <button
      type="button"
      class="nav-link"
      role="tab"
      data-bs-toggle="tab"
      data-bs-target="#inhritance"
      aria-controls="inhritance"
      aria-selected="false"
      >
      Inhritance
    </button>
  </li>

  <li class="nav-item">
    <button
    type="button"
    class="nav-link"
    role="tab"
    data-bs-toggle="tab"
    data-bs-target="#responsible"
    aria-controls="responsible"
    aria-selected="false"
    >
    Responsible
  </button>
</li>

<li class="nav-item">
  <button
  type="button"
  class="nav-link"
  role="tab"
  data-bs-toggle="tab"
  data-bs-target="#customer"
  aria-controls="customer"
  aria-selected="false"
  >
  Customer
</button>
</li>

<li class="nav-item">
  <button
  type="button"
  class="nav-link"
  role="tab"
  data-bs-toggle="tab"
  data-bs-target="#job"
  aria-controls="job"
  aria-selected="false"
  >
  Job
</button>
</li>

<li class="nav-item">
  <button
  type="button"
  class="nav-link"
  role="tab"
  data-bs-toggle="tab"
  data-bs-target="#employee"
  aria-controls="employee"
  aria-selected="false"
  >
  Employee
</button>
</li>



<li class="nav-item">
  <button
  type="button"
  class="nav-link"
  role="tab"
  data-bs-toggle="tab"
  data-bs-target="#employee_attendence"
  aria-controls="employee_attendence"
  aria-selected="false"
  >
  Employee Attendence
</button>
</li>

<li class="nav-item">
  <button
  type="button"
  class="nav-link"
  role="tab"
  data-bs-toggle="tab"
  data-bs-target="#expense"
  aria-controls="expense"
  aria-selected="false"
  >
  Expense
</button>
</li>


</ul>




<div class="tab-content">

  <div
  class="tab-pane fade show active"
  id="address"
  role="tabpanel"
  >

  <div class="col-md-6">
    <button
    type="button"
    class="btn btn-primary btn_new_address"
    data-bs-toggle="modal"
    data-bs-target="#mdl_address"
    >
    Address
  </button>
</div>

<div class="col-md-12">
  <div id="tbl_id_address" class="tbl_cls_address">
    <?php $coder->Table("call address_view()", "dt_address", "n") ?>
  </div>
</div>

</div>

<div
class="tab-pane fade"
id="inhritance"
role="tabpanel"
>
<div class="col-md-6">
  <button
  type="button"
  class="btn btn-primary btn_new_inhritance"
  data-bs-toggle="modal"
  data-bs-target="#mdl_inhritance"
  >
  Inhritance
</button>
</div>

<div class="col-md-12">
  <div id="tbl_id_inhritance" class="tbl_cls_inhritance">
    <?php $coder->Table("call inhritance_view()", "dt_inhritance", "n") ?>
  </div>
</div>

</div>

<div
class="tab-pane fade"
id="responsible"
role="tabpanel"
>
<div class="col-md-6">
  <button
  type="button"
  class="btn btn-primary btn_new_responsible"
  data-bs-toggle="modal"
  data-bs-target="#mdl_responsible"
  >
  responsible
</button>
</div>

<div class="col-md-12">
  <div id="tbl_id_responsible" class="tbl_cls_responsible">
    <?php $coder->Table("call responsible_view()", "dt_responsible", "n") ?>
  </div>
</div>

</div>





<div
class="tab-pane fade"
id="customer"
role="tabpanel"
>

<div class="col-md-3">
 <button type="button" class="btn btn-primary btn_new_customers" data-bs-toggle="modal" data-bs-target="#mdl_customer">Customer <i class="fa fa-plus"></i></button>
</div>



<div class="table-responsive">
  <div class="col-md-12">
    <div id="tbl_id_customers" class="tbl_cls_customers">
      <?php $coder->Table("call customer_view()", "dt_customers", "n") ?>

    </div>
  </div>
</div>
</div>


























































<div
class="tab-pane fade"
id="job"
role="tabpanel"
>
<div class="col-md-6">
  <button
  type="button"
  class="btn btn-primary btn_new_job"
  data-bs-toggle="modal"
  data-bs-target="#mdl_job"
  >
  Job
</button>
</div>

<div class="col-md-12">
  <div id="tbl_id_job" class="tbl_cls_job">
    <?php $coder->Table("call job_view()", "dt_job", "n") ?>
  </div>
</div>

</div>

<div
class="tab-pane fade"
id="employee"
role="tabpanel"
>
<div class="col-md-6">
  <button
  type="button"
  class="btn btn-primary btn_new_employee"
  data-bs-toggle="modal"
  data-bs-target="#mdl_employee"
  >
  employee
</button>
</div>

<div class="col-md-12">
  <div id="tbl_id_employee" class="tbl_cls_employee">
    <?php $coder->Table("call employee_view()", "dt_employee", "n") ?>
  </div>
</div>

</div>

<div
class="tab-pane fade"
id="employee_attendence"
role="tabpanel"
>
<div class="col-md-6">
  <button
  type="button"
  class="btn btn-primary btn_new_employee_attendence"
  data-bs-toggle="modal"
  data-bs-target="#mdl_employee_attendence"
  >
  Employee Attendence
</button>
</div>

<div class="col-md-12">
  <div id="tbl_id_employee_attendence" class="tbl_cls_employee_attendence">
    <?php $coder->Table("call employee_attendence_view()", "dt_employee_attendence", "n") ?>
  </div>
</div>

</div>

<div
class="tab-pane fade"
id="expense"
role="tabpanel"
>
<div class="col-md-6">
  <button
  type="button"
  class="btn btn-primary btn_new_expense"
  data-bs-toggle="modal"
  data-bs-target="#mdl_expense"
  >
  Expense
</button>
</div>

<div class="col-md-12">
  <div id="tbl_id_expense" class="tbl_cls_expense">
    <?php $coder->Table("call expense_view()", "dt_expense", "n") ?>
  </div>
</div>

</div>


</div>
</div>
</div>
</div>

<div
class="tab-pane fade"
id="service"
role="tabpanel"
>
<div class="col-xl-12">
  <h6 class="text-muted">Basic</h6>
  <div class="nav-align-top mb-4">
    <ul class="nav nav-tabs" role="tablist">


      <li class="nav-item">
        <button
        type="button"
        class="nav-link active"
        role="tab"
        data-bs-toggle="tab"
        data-bs-target="#assjob"
        aria-controls="assjob"
        aria-selected="false"
        >
        Assign Job
      </button>
    </li>

    <li class="nav-item">
      <button
      type="button"
      class="nav-link"
      role="tab"
      data-bs-toggle="tab"
      data-bs-target="#expense_charge"
      aria-controls="expense_charge"
      aria-selected="true"
      >
      Expense Charge
    </button>
  </li>

  <li class="nav-item">
    <button
    type="button"
    class="nav-link"
    role="tab"
    data-bs-toggle="tab"
    data-bs-target="#expense_payment"
    aria-controls="expense_payment"
    aria-selected="false"
    >
    Expence Payment
  </button>
</li>

<li class="nav-item">
  <button
  type="button"
  class="nav-link"
  role="tab"
  data-bs-toggle="tab"
  data-bs-target="#salary_charge"
  aria-controls="salary_charge"
  aria-selected="false"
  >
  Salary Charge
</button>
</li>

<li class="nav-item">
  <button
  type="button"
  class="nav-link"
  role="tab"
  data-bs-toggle="tab"
  data-bs-target="#salary_payment"
  aria-controls="salary_payment"
  aria-selected="false"
  >
  Salary Payment
</button>
</li>

</ul>




<div class="tab-content">

  <div
  class="tab-pane fade show active"
  id="assjob"
  role="tabpanel"
  >
  <div class="col-md-6">
    <button
    type="button"
    class="btn btn-primary btn_new_assjob"
    data-bs-toggle="modal"
    data-bs-target="#mdl_assjob"
    >
    assjob
  </button>
</div>

<div class="col-md-12">
  <div id="tbl_id_assjob" class="tbl_cls_assjob">
    <?php $coder->Table("call assjob_view()", "dt_assjob", "n") ?>
  </div>
</div>

</div>

<div
class="tab-pane fade"
id="expense_charge"
role="tabpanel"
>
<div class="col-md-6">
  <button
  type="button"
  class="btn btn-primary btn_new_expense_charge"
  data-bs-toggle="modal"
  data-bs-target="#mdl_expense_charge"
  >
  expense_charge
</button>
</div>

<div class="col-md-12">
  <div id="tbl_id_expense_charge" class="tbl_cls_expense_charge">
    <?php $coder->Table("call expense_charge_view()", "dt_expense_charge", "n") ?>
  </div>
</div>

</div>

<div
class="tab-pane fade"
id="expense_payment"
role="tabpanel"
>
<div class="col-md-6">
  <button
  type="button"
  class="btn btn-primary btn_new_expense_payment"
  data-bs-toggle="modal"
  data-bs-target="#mdl_expense_payment"
  >
  expense_payment
</button>
</div>

<div class="col-md-12">
  <div id="tbl_id_expense_payment" class="tbl_cls_expense_payment">
    <?php $coder->Table("call expense_payment_view()", "dt_expense_payment", "n") ?>
  </div>
</div>

</div>

<div
class="tab-pane fade"
id="salary_charge"
role="tabpanel"
>
<div class="col-md-6 mb-4" style="display: flex;">
  <button
  type="button"
  class="btn btn-primary all_charge_salary"
  data-bs-toggle="modal"
  data-bs-target="#mdl_salary_charges"
  >
  salary_charge
</button>

<div class="col-md-4 mb-4" style="margin-left: 25px;">
  <input type="date" name="" id="tariikh_sp" class="form-control">
</div>

<div class="col-md-4" style="margin-left: 25px;">
  <!-- <label for="form-label">Account </label> -->
  <?php $coder->fillCombo("SELECT a.acc_no,a.acc_name from accounts a WHERE a.Deleted=0 order by acc_no", "cbm_accounts_charge_print", "Select Account"); ?>
</div>


</div>


<div class="col-md-12">
 <!--  <div id="tbl_id_salary_charge" class="tbl_cls_salary_charge"> -->
    <?php $coder->Table("call salary_charge_view()", "dt_salary_charge", "n") ?>
 <!--  </div> -->
</div>

</div>

<div
class="tab-pane fade"
id="salary_payment"
role="tabpanel"
>
<div class="col-md-6">
  <button
  type="button"
  class="btn btn-primary btn_new_salary_payment"
  data-bs-toggle="modal"
  data-bs-target="#mdl_salary_payment"
  >
  salary_payment
</button>
</div>

<div class="col-md-12">
  <div id="tbl_id_salary_payment" class="tbl_cls_salary_payment">
    <?php $coder->Table("call salary_payment_view()", "dt_salary_payment", "n") ?>
  </div>
</div>

</div>

</div>
</div>
</div>
</div>




<div
class="tab-pane fade"
id="finance"
role="tabpanel"
>
<div class="col-xl-12">
  <h6 class="text-muted">Basic</h6>
  <div class="nav-align-top mb-4">
    <ul class="nav nav-tabs" role="tablist">
      <li class="nav-item">
        <button
        type="button"
        class="nav-link active"
        role="tab"
        data-bs-toggle="tab"
        data-bs-target="#accounts"
        aria-controls="accounts"
        aria-selected="true"
        >
        Accounts
      </button>
    </li>

    <li class="nav-item">
      <button
      type="button"
      class="nav-link"
      role="tab"
      data-bs-toggle="tab"
      data-bs-target="#deposit"
      aria-controls="deposit"
      aria-selected="false"
      >
      Deposit
    </button>
  </li>

  <li class="nav-item">
    <button
    type="button"
    class="nav-link"
    role="tab"
    data-bs-toggle="tab"
    data-bs-target="#withdraw"
    aria-controls="withdraw"
    aria-selected="false"
    >
    Withdraw
  </button>
</li>

<li class="nav-item">
  <button
  type="button"
  class="nav-link"
  role="tab"
  data-bs-toggle="tab"
  data-bs-target="#transfer"
  aria-controls="transfer"
  aria-selected="false"
  >
  Transfer
</button>
</li>

</ul>




<div class="tab-content">
  <div
  class="tab-pane fade show active"
  id="accounts"
  role="tabpanel"
  >
  <div class="col-md-6">
    <button
    type="button"
    class="btn btn-primary btn_new_accounts"
    data-bs-toggle="modal"
    data-bs-target="#mdl_accounts"
    >
    accounts
  </button>
</div>

<div class="col-md-12">
  <div id="tbl_id_accounts" class="tbl_cls_accounts">
    <?php $coder->Table("call accounts_view()", "dt_accounts", "n") ?>
  </div>
</div>

</div>

<div
class="tab-pane fade"
id="deposit"
role="tabpanel"
>
<div class="col-md-6">
  <button
  type="button"
  class="btn btn-primary btn_new_deposit"
  data-bs-toggle="modal"
  data-bs-target="#mdl_deposit"
  >
  deposit
</button>
</div>

<div class="col-md-12">
  <div id="tbl_id_deposit" class="tbl_cls_deposit">
    <?php $coder->Table("call deposit_view()", "dt_deposit", "n") ?>
  </div>
</div>

</div>

<div
class="tab-pane fade"
id="withdraw"
role="tabpanel"
>
<div class="col-md-6">
  <button
  type="button"
  class="btn btn-primary btn_new_withdraw"
  data-bs-toggle="modal"
  data-bs-target="#mdl_withdraw"
  >
  withdraw
</button>
</div>

<div class="col-md-12">
  <div id="tbl_id_withdraw" class="tbl_cls_withdraw">
    <?php $coder->Table("call withdraw_view()", "dt_withdraw", "n") ?>
  </div>
</div>

</div>

<div
class="tab-pane fade"
id="transfer"
role="tabpanel"
>
<div class="col-md-6">
  <button
  type="button"
  class="btn btn-primary btn_new_transfer_account"
  data-bs-toggle="modal"
  data-bs-target="#mdl_transfer_account"
  >
  transfer_account
</button>
</div>

<div class="col-md-12">
  <div id="tbl_id_transfer_account" class="tbl_cls_transfer_account">
    <?php $coder->Table("call transfer_account_view()", "dt_transfer_account", "n") ?>
  </div>
</div>

</div>

</div>
</div>
</div>
</div>






<div
class="tab-pane fade"
id="users"
role="tabpanel"
>
<div class="col-xl-12">
  <h6 class="text-muted">Basic</h6>
  <div class="nav-align-top mb-4">
    <ul class="nav nav-tabs" role="tablist">
      <li class="nav-item">
        <button
        type="button"
        class="nav-link active"
        role="tab"
        data-bs-toggle="tab"
        data-bs-target="#user_type"
        aria-controls="user_type"
        aria-selected="true"
        >
        User Type
      </button>
    </li>

    <li class="nav-item">
      <button
      type="button"
      class="nav-link"
      role="tab"
      data-bs-toggle="tab"
      data-bs-target="#user"
      aria-controls="user"
      aria-selected="false"
      >
      User
    </button>
  </li>

</ul>




<div class="tab-content">
  <div
  class="tab-pane fade show active"
  id="user_type"
  role="tabpanel"
  >
  <div class="col-md-6">
    <button
    type="button"
    class="btn btn-primary btn_new_usertype"
    data-bs-toggle="modal"
    data-bs-target="#mdl_usertype"
    >
    usertype
  </button>
</div>

<div class="col-md-12">
  <div id="tbl_id_usertype" class="tbl_cls_usertype">
    <?php $coder->Table("call usertype_view()", "dt_usertype", "n") ?>
  </div>
</div>

</div>

<div
class="tab-pane fade"
id="user"
role="tabpanel"
>
<div class="col-md-6">
  <button
  type="button"
  class="btn btn-primary btn_new_users"
  data-bs-toggle="modal"
  data-bs-target="#mdl_users"
  >
  users
</button>
</div>

<div class="col-md-12">
  <div id="tbl_id_users" class="tbl_cls_users">
    <?php $coder->Table("call users_view()", "dt_users", "n") ?>
  </div>
</div>
</div>

</div>
</div>
</div>
</div>






<div
class="tab-pane fade"
id="report"
role="tabpanel"
>
<div class="col-xl-12">
  <h6 class="text-muted">Report</h6>
  <div class="nav-align-top mb-4">
    <ul class="nav nav-tabs" role="tablist">
      
      <li class="nav-item">
        <button
        type="button"
        class="nav-link active"
        role="tab"
        data-bs-toggle="tab"
        data-bs-target="#re_account"
        aria-controls="re_account"
        aria-selected="true"
        >
        Account Report
      </button>
    </li>

    <li class="nav-item">
      <button
      type="button"
      class="nav-link"
      role="tab"
      data-bs-toggle="tab"
      data-bs-target="#re_customer"
      aria-controls="re_customer"
      aria-selected="false"
      >
      Customer
    </button>
  </li>

  <li class="nav-item">
    <button
    type="button"
    class="nav-link "
    role="tab"
    data-bs-toggle="tab"
    data-bs-target="#re_deposid"
    aria-controls="re_deposid"
    aria-selected="true"
    >
    Deposid
  </button>
</li>

<li class="nav-item">
  <button
  type="button"
  class="nav-link"
  role="tab"
  data-bs-toggle="tab"
  data-bs-target="#re_employee_attendence"
  aria-controls="re_employee_attendence"
  aria-selected="false"
  >
  Employee Attendence
</button>
</li>

<li class="nav-item">
  <button
  type="button"
  class="nav-link"
  role="tab"
  data-bs-toggle="tab"
  data-bs-target="#re_expense_paymen"
  aria-controls="re_expense_paymen"
  aria-selected="false"
  >
  Expense Payment
</button>
</li>

<li class="nav-item">
  <button
  type="button"
  class="nav-link"
  role="tab"
  data-bs-toggle="tab"
  data-bs-target="#re_salary_payment"
  aria-controls="re_salary_payment"
  aria-selected="false"
  >
  Salary Payment
</button>
</li>

<li class="nav-item">
  <button
  type="button"
  class="nav-link"
  role="tab"
  data-bs-toggle="tab"
  data-bs-target="#re_transfer"
  aria-controls="re_transfer"
  aria-selected="false"
  >
  Transfer
</button>
</li>

<!-- <li class="nav-item">
  <button
  type="button"
  class="nav-link"
  role="tab"
  data-bs-toggle="tab"
  data-bs-target="#re_sender"
  aria-controls="re_sender"
  aria-selected="false"
  >
  Sender
</button>
</li>
-->
<!-- <li class="nav-item">
  <button
  type="button"
  class="nav-link"
  role="tab"
  data-bs-toggle="tab"
  data-bs-target="#re_receiver"
  aria-controls="re_receiver"
  aria-selected="false"
  >
  Receiver
</button>
</li> -->

<li class="nav-item">
  <button
  type="button"
  class="nav-link"
  role="tab"
  data-bs-toggle="tab"
  data-bs-target="#re_withdraw"
  aria-controls="re_withdraw"
  aria-selected="false"
  >
  Withdraw
</button>
</li>

</ul>




<div class="tab-content">
  <div
  class="tab-pane fade show active"
  id="re_account"
  role="tabpanel"
  >
  <div class="col-md-6">

    <?php $coder->fillCombo("SELECT acc_no ID, acc_name account_Name from accounts where deleted=0 order by acc_no", "cbm_accou_sin_print", "Select Accounts"); ?>

    <div class="col-md-6 mt-4">
      <label for="form-label">Date</label>
      <input type="date" name="acc_date1" class="form-control" id="acc_date1">
    </div>

    <div class="col-md-6 mt-4">
      <label for="form-label">Date</label>
      <input type="date" name="acc_date2" class="form-control" id="acc_date2">
    </div>

    <br>

    <button class="btn btn-sm btn-primary btn_account_all">Account All</button>
    <button class="btn btn-sm btn-primary btn_account_single">Account Single</button>
    <button class="btn btn-sm btn-primary btn_account_between">Account Between</button>

  </div>

</div>

<div
class="tab-pane fade"
id="re_customer"
role="tabpanel"
>
<div class="col-md-6">

 <?php $coder->fillCombo("SELECT cus_no ID, name 'Customers Name' from customers where deleted=0 order by cus_no", "cbm_customers_sin_print", "Select Customers Single"); ?>
 <br>

 <?php $coder->fillCombo("SELECT cus_no ID, name 'Customers Name' from customers where deleted=0 order by cus_no", "cbm_customers_bet_print", "Select Customers Between"); ?>

 <div class="col-md-6 mt-4">
  <label for="form-label">Date</label>
  <input type="date" name="cus_date1" class="form-control" id="cus_date1">
</div>

<div class="col-md-6 mt-4">
  <label for="form-label">Date</label>
  <input type="date" name="cus_date2" class="form-control" id="cus_date2">
</div>

<br>

<button class="btn btn-sm btn-primary btn_customers_all">customers All</button>
<button class="btn btn-sm btn-primary btn_customers_single">customers Single</button>
<button class="btn btn-sm btn-primary btn_customers_between">customers Between</button>

</div>
</div>

<div
class="tab-pane fade"
id="re_deposid"
role="tabpanel"
>
<div class="col-md-6">

 <?php $coder->fillCombo("select dep_no, c.name from deposit d , accounts a , customers c where d.acc_no=a.acc_no and a.cus_no=c.cus_no and d.deleted=0 order by dep_no", "cbm_deposit_sin_print", "Select Deposit"); ?>

 <div class="col-md-6 mt-4">
  <label for="form-label">Date</label>
  <input type="date" name="dep_date1" class="form-control" id="dep_date1">
</div>

<div class="col-md-6 mt-4">
  <label for="form-label">Date</label>
  <input type="date" name="dep_date2" class="form-control" id="dep_date2">
</div>

<br>

<button class="btn btn-sm btn-primary btn_deposit_all">deposit All</button>
<button class="btn btn-sm btn-primary btn_deposit_single">deposit Single</button>
<button class="btn btn-sm btn-primary btn_deposit_between">deposit Between</button>

</div>

</div>

<div
class="tab-pane fade"
id="re_employee_attendence"
role="tabpanel"
>
<div class="col-md-6">

 <?php $coder->fillCombo("SELECT emp_att_no ID, e.emp_name 'Employee Name'  FROM employee e , employee_attendence ea WHERE e.emp_no=ea.emp_no and ea.deleted=0 ORDER by emp_att_no", "cbm_employee_attendence_sin_print", "Select Employee Attendence"); ?>

 <div class="col-md-6 mt-4">
  <label for="form-label">Date</label>
  <input type="date" name="employee_attendence_date1" class="form-control" id="employee_attendence_date1">
</div>

<div class="col-md-6 mt-4">
  <label for="form-label">Date</label>
  <input type="date" name="employee_attendence_date2" class="form-control" id="employee_attendence_date2">
</div>

<br>

<button class="btn btn-sm btn-primary btn_employee_attendence_all">employee attendence All</button>
<button class="btn btn-sm btn-primary btn_employee_attendence_single">employee attendence Single</button>
<button class="btn btn-sm btn-primary btn_employee_attendence_between">employee attendence Between</button>

</div>
</div>

<div
class="tab-pane fade"
id="re_expense_paymen"
role="tabpanel"
>
<div class="col-md-6">

 <?php $coder->fillCombo("SELECT exp_py_no, e.exp_name from expense_payment ep , expense_charge ec , expense e where ep.ex_ch_no=ec.ex_ch_no and ec.exp_no=e.exp_no and ep.deleted=0 order by exp_py_no", "cbm_expense_payment_sin_print", "Select Expense Payment"); ?>

   <!-- <div class="col-md-6 mt-4">
    <label for="form-label">Date</label>
    <input type="date" name="expen_paym_date1" class="form-control" id="expen_paym_date1">
  </div>

  <div class="col-md-6 mt-4">
    <label for="form-label">Date</label>
    <input type="date" name="expen_payma_date2" class="form-control" id="expen_payma_date2">
  </div> -->

  <br>

  <button class="btn btn-sm btn-primary btn_expense_payment_all">expense payment All</button>
  <button class="btn btn-sm btn-primary btn_expense_payment_single">expense payment Single</button>
  <!-- <button class="btn btn-sm btn-primary btn_expense_payment_between">expense payment Between</button> -->

</div>
</div>

<div
class="tab-pane fade"
id="re_salary_payment"
role="tabpanel"
>
<div class="col-md-6">

 <?php $coder->fillCombo("select sal_no, e.emp_name from employee e , assjob a , salary_payment s where s.asj_no=a.asj_no and a.emp_no=e.emp_no and s.deleted=0 order by sal_no", "cbm_salary_payment_sin_print", "Select Salary Payment"); ?>

   <!-- <div class="col-md-6 mt-4">
    <label for="form-label">Date</label>
    <input type="date" name="sala_paym_date1" class="form-control" id="sala_paym_date1">
  </div>

  <div class="col-md-6 mt-4">
    <label for="form-label">Date</label>
    <input type="date" name="sala_paym_date2" class="form-control" id="sala_paym_date2">
  </div> -->

  <br>

  <button class="btn btn-sm btn-primary btn_salary_payment_all">salary payment All</button>
  <button class="btn btn-sm btn-primary btn_salary_payment_single">salary payment Single</button>
  <!-- <button class="btn btn-sm btn-primary btn_salary_payment_between">salary payment Between</button> -->

</div>

</div>

<div
class="tab-pane fade"
id="re_transfer"
role="tabpanel"
>
<div class="col-md-6">

 <?php $coder->fillCombo("select t.tr_no, c.name from accounts a , customers c , transfer_account t where a.acc_no=t.f_acc_no and c.cus_no=a.cus_no and t.deleted=0 order by tr_no", "cbm_transfer_acc_sin_print", "Select Transfer Payment"); ?>

   <!-- <div class="col-md-6 mt-4">
    <label for="form-label">Date</label>
    <input type="date" name="trans_ac_date1" class="form-control" id="trans_ac_date1">
  </div>

  <div class="col-md-6 mt-4">
    <label for="form-label">Date</label>
    <input type="date" name="trans_ac_date2" class="form-control" id="trans_ac_date2">
  </div> -->

  <br>

  <button class="btn btn-sm btn-primary btn_transfer_acc_all">Transfer Account All</button>
  <button class="btn btn-sm btn-primary btn_transfer_acc_single">Transfer Account Single</button>
  <!-- <button class="btn btn-sm btn-primary btn_transfer_acc_between">Transfer Account Between</button> -->

</div>

</div>

<div
class="tab-pane fade"
id="re_sender"
role="tabpanel"
>
<div class="col-md-6">






   <!-- <div class="col-md-6 mt-4">
    <label for="form-label">Date</label>
    <input type="date" name="trans_ac_date1" class="form-control" id="trans_ac_date1">
  </div>

  <div class="col-md-6 mt-4">
    <label for="form-label">Date</label>
    <input type="date" name="trans_ac_date2" class="form-control" id="trans_ac_date2">
  </div> -->

  <br>

  <button class="btn btn-sm btn-primary btn_transfer_acc_all">Sender All</button>
  <button class="btn btn-sm btn-primary btn_transfer_acc_receiver">Receiver All</button>
  <!-- <button class="btn btn-sm btn-primary btn_transfer_acc_between">Transfer Account Between</button> -->

</div>
</div>

<div
class="tab-pane fade"
id="re_receiver"
role="tabpanel"
>
<div class="col-md-6">






   <!-- <div class="col-md-6 mt-4">
    <label for="form-label">Date</label>
    <input type="date" name="trans_ac_date1" class="form-control" id="trans_ac_date1">
  </div>

  <div class="col-md-6 mt-4">
    <label for="form-label">Date</label>
    <input type="date" name="trans_ac_date2" class="form-control" id="trans_ac_date2">
  </div> -->

  <br>

  <button class="btn btn-sm btn-primary btn_transfer_acc_all">Sender All</button>
  <button class="btn btn-sm btn-primary btn_transfer_acc_receiver">Receiver All</button>
  <!-- <button class="btn btn-sm btn-primary btn_transfer_acc_between">Transfer Account Between</button> -->

</div>
</div>

<div
class="tab-pane fade"
id="re_withdraw"
role="tabpanel"
>
<div class="col-md-6">

 <?php $coder->fillCombo("select with_no ID, a.acc_name 'Account Name', w.amount Amount, with_date Date, w.description Description from accounts a , withdraw w , users u where w.acc_no=a.acc_no and w.with_no and  w.us_no=u.us_no and w.deleted=0", "cbm_withdraw_sin_print", "Select Withdraw"); ?>

 <div class="col-md-6 mt-4">
  <label for="form-label">Date</label>
  <input type="date" name="with_date1" class="form-control" id="with_date1">
</div>

<div class="col-md-6 mt-4">
  <label for="form-label">Date</label>
  <input type="date" name="with_date2" class="form-control" id="with_date2">
</div>

<br>

<button class="btn btn-sm btn-primary btn_withdraw_all">withdraw All</button>
<button class="btn btn-sm btn-primary btn_withdraw_single">withdraw Single</button>
<button class="btn btn-sm btn-primary btn_withdraw_between">withdraw Between</button>

</div>
</div>

</div>
</div>
</div>
</div>