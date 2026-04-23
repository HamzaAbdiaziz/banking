<script type="text/javascript">
	SYD_ALL("mdl_address","SELECT *  FROM address WHERE add_no=","");
	SYD_ALL("mdl_inhritance","SELECT *  FROM inhritance WHERE inh_no=","");
	SYD_ALL("mdl_responsible","SELECT *  FROM responsible WHERE res_no=","");
	SYD_ALL("mdl_job","SELECT *  FROM job WHERE job_no=","");
	SYD_ALL("mdl_employee","SELECT *  FROM employee WHERE emp_no=","");
	SYD_ALL("mdl_assjob","SELECT *  FROM assjob WHERE asj_no=","");
	SYD_ALL("mdl_employee_attendence","SELECT *  FROM employee_attendence WHERE emp_att_no=","");
	SYD_ALL("mdl_expense","SELECT *  FROM expense WHERE exp_no=","");
	SYD_ALL("mdl_expense_charge","SELECT *  FROM expense_charge WHERE ex_ch_no=","");
	SYD_ALL("mdl_expense_payment","SELECT *  FROM expense_payment WHERE exp_py_no=","");
	SYD_ALL("mdl_salary_charge","SELECT *  FROM salary_charge WHERE sal_ch_no=","");
	SYD_ALL("mdl_salary_payment","SELECT *  FROM salary_payment WHERE sal_no=","");
	SYD_ALL("mdl_accounts","SELECT *  FROM accounts WHERE acc_no=","");
	SYD_ALL("mdl_deposit","SELECT *  FROM deposit WHERE dep_no=","");
	SYD_ALL("mdl_withdraw","SELECT *  FROM withdraw WHERE with_no=","");
	SYD_ALL("mdl_transfer_account","SELECT *  FROM transfer_account WHERE tr_no=","");
	SYD_ALL("mdl_usertype","SELECT *  FROM usertype WHERE us_ty_no=","");
	SYD_ALL("mdl_users","SELECT *  FROM users WHERE us_no=","");
	SYD_ALL("mdl_customer","SELECT *  FROM customers WHERE cus_no=","");


	$(".btn_account_all").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="call accounts_view()";
		$.post("config/SYD_Table.php","qry="+qry,function(data){
 		// alert(qry);
 		$("#rpt_show").html(data);
 	});
	})
	
	$(".btn_account_single").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="select acc_no ID, acc_name 'Account Name', c.name 'Customer Name', balance Balance, acc_date Date  from customers c , accounts a where a.cus_no=c.cus_no and acc_no="+$("#cbm_accou_sin_print").val();
		$.post("config/SYD_Table.php","qry="+qry,function(data){
			$("#rpt_show").html(data);
		});
	})

	$(".btn_account_between").click(function () {
  //  alert();
    $("#mdl_All_reports").modal("show");
    var qry = "call accounts_bet('" + $("#acc_date1").val() + "','" + $("#acc_date2").val() + "');";
    $.post("config/SYD_Table.php", "qry=" + qry, function (data) {
        // alert(qry);
        $("#rpt_show").html(data);
    });
});

		$(".btn_customers_all").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="call accounts_view()";
		$.post("config/SYD_Table.php","qry="+qry,function(data){
 		// alert(qry);
 		$("#rpt_show").html(data);
 	});
	})
	
	$(".btn_customers_single").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="select acc_no ID, acc_name 'Account Name', c.name 'Customer Name', balance Balance, acc_date Date  from customers c , accounts a where a.cus_no=c.cus_no and acc_no="+$("#cbm_customers_sin_print").val();
		$.post("config/SYD_Table.php","qry="+qry,function(data){
			$("#rpt_show").html(data);
		});
	})

	$(".btn_customers_between").click(function () {
  //  alert();
    $("#mdl_All_reports").modal("show");
    var qry = "call customers_bet('" + $("#wcus_date1").val() + "','" + $("#cus_date2").val() + "');";
    $.post("config/SYD_Table.php", "qry=" + qry, function (data) {
        // alert(qry);
        $("#rpt_show").html(data);
    });
});


$(".btn_customers_single").click(function(){
 	$("#mdl_All_reports").modal("show");
 	var qry="call customers_single('"+$("#cbm_customers_sin_print").val()+"');";
 	$.post("config/SYD_Table.php","qry="+qry,function(data){
 		$("#rpt_show").html(data);
 	});
 })

$(".all_charge_salary").click(function() {
		//  alert();
		// $("#mdl_All_reports").modal("show");
		var qry = "call all_charge_salary('" + $("#tariikh_sp").val() + "','" + $("#cbm_accounts_charge_print").val() + "');";
		
		$.post("config/insert.php", "sql=" + qry, function(data) {
			 alert(data);
			// swal({
			// title: " Oops!",
			// text: data,
			// icon: "success",

		// });
			$("#rpt_show").html(data);
		});
	});

	$(".btn_deposit_all").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="call deposit_view()";
		$.post("config/SYD_Table.php","qry="+qry,function(data){
 		// alert(qry);
 		$("#rpt_show").html(data);
 	});
	})
	
	$(".btn_deposit_single").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="select dep_no ID, a.acc_name 'Account Name', amount Amount, dep_date Date,d. description Description from accounts a , deposit d where d.acc_no=a.acc_no and d.dep_no="+$("#cbm_deposit_sin_print").val();
		$.post("config/SYD_Table.php","qry="+qry,function(data){
			$("#rpt_show").html(data);
		});
	})

	$(".btn_deposit_between").click(function () {
  //  alert();
    $("#mdl_All_reports").modal("show");
    var qry = "call deposit_bet('" + $("#dep_date1").val() + "','" + $("#dep_date2").val() + "');";
    $.post("config/SYD_Table.php", "qry=" + qry, function (data) {
        // alert(qry);
        $("#rpt_show").html(data);
    });
});


	$(".btn_employee_attendence_all").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="call employee_attendence_view()";
		$.post("config/SYD_Table.php","qry="+qry,function(data){
 		// alert(qry);
 		$("#rpt_show").html(data);
 	});
	})
	
	$(".btn_employee_attendence_single").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="select emp_att_no ID, e.emp_name 'Employee Name', att_date Date, time_in 'Time in', time_out 'Time Out' from employee e , employee_attendence ea where ea.emp_no=e.emp_no and emp_att_no="+$("#cbm_employee_attendence_sin_print").val();
		$.post("config/SYD_Table.php","qry="+qry,function(data){
			$("#rpt_show").html(data);
		});
	})

	$(".btn_employee_attendence_between").click(function () {
  //  alert();
    $("#mdl_All_reports").modal("show");
    var qry = "call expense_payment_bet('" + $("#employee_attendence_date1").val() + "','" + $("#employee_attendence_date2").val() + "');";
    $.post("config/SYD_Table.php", "qry=" + qry, function (data) {
        // alert(qry);
        $("#rpt_show").html(data);
    });
});


	$(".btn_expense_payment_all").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="call expense_payment_view()";
		$.post("config/SYD_Table.php","qry="+qry,function(data){
 		// alert(qry);
 		$("#rpt_show").html(data);
 	});
	})
	
	$(".btn_expense_payment_single").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="select exp_py_no ID, ec.amount 'Expense Charge Amount', e.amount Amount, a.acc_name 'Account Name', py_date Date from expense_charge ec , accounts a , expense_payment e where e.ex_ch_no=ec.ex_ch_no and e.acc_no=a.acc_no and exp_py_no="+$("#cbm_expense_payment_sin_print").val();
		$.post("config/SYD_Table.php","qry="+qry,function(data){
			$("#rpt_show").html(data);
		});
	})

	$(".btn_expense_payment_between").click(function () {
  //  alert();
    $("#mdl_All_reports").modal("show");
    var qry = "call expense_payment_bet('" + $("#expense_payment_date1").val() + "','" + $("#expense_payment_date2").val() + "');";
    $.post("config/SYD_Table.php", "qry=" + qry, function (data) {
        // alert(qry);
        $("#rpt_show").html(data);
    });
});

	$(".btn_salary_payment_all").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="call salary_payment_view()";
		$.post("config/SYD_Table.php","qry="+qry,function(data){
 		// alert(qry);
 		$("#rpt_show").html(data);
 	});
	})
	
	$(".btn_salary_payment_single").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="select sal_no ID, a.salary 'Salary', s.amount 'Salary Charge Amount',sp.amount Amount, ac.acc_name 'Account Name', sp.sal_date Date, sp.description Description from assjob a , salary_charge s , salary_payment sp , accounts ac where sp.asj_no=a.asj_no and sp.sal_ch_no=s.sal_ch_no and sp.acc_no=ac.acc_no and sal_no="+$("#cbm_salary_payment_sin_print").val();
		$.post("config/SYD_Table.php","qry="+qry,function(data){
			$("#rpt_show").html(data);
		});
	})

	$(".btn_salary_payment_between").click(function () {
  //  alert();
    $("#mdl_All_reports").modal("show");
    var qry = "call salary_payment_bet('" + $("#sala_pay_date1").val() + "','" + $("#sala_pay_date2").val() + "');";
    $.post("config/SYD_Table.php", "qry=" + qry, function (data) {
        // alert(qry);
        $("#rpt_show").html(data);
    });
});


	$(".btn_transfer_acc_all").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="call transfer_account_view()";
		$.post("config/SYD_Table.php","qry="+qry,function(data){
 		// alert(qry);
 		$("#rpt_show").html(data);
 	});
	})
	
	$(".btn_transfer_acc_single").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="select tr_no ID, a1.acc_name 'From Account Name', a2.acc_name 'To Account Name', t.amount Amount, tr_date Date, t.description Description from accounts a1 , accounts a2 , transfer_account t where t.f_acc_no=a1.acc_no and t.t_acc_no=a2.acc_no and t.tr_no="+$("#cbm_transfer_acc_sin_print").val();
		$.post("config/SYD_Table.php","qry="+qry,function(data){
			$("#rpt_show").html(data);
		});
	})

	$(".btn_transfer_acc_between").click(function () {
  //  alert();
    $("#mdl_All_reports").modal("show");
    var qry = "call transfer_account_bet('" + $("#tran_ac_date1").val() + "','" + $("#tran_ac_date2").val() + "');";
    $.post("config/SYD_Table.php", "qry=" + qry, function (data) {
        // alert(qry);
        $("#rpt_show").html(data);
    });
});


	

	$(".btn_withdraw_all").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="call withdraw_view()";
		$.post("config/SYD_Table.php","qry="+qry,function(data){
 		// alert(qry);
 		$("#rpt_show").html(data);
 	});
	})
	
	$(".btn_withdraw_single").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="select with_no ID, a.acc_name 'Account Name', w.amount Amount, with_date Date, w.description Description from accounts a , withdraw w where w.acc_no=a.acc_no and w.with_no="+$("#cbm_withdraw_sin_print").val();
		$.post("config/SYD_Table.php","qry="+qry,function(data){
			$("#rpt_show").html(data);
		});
	})

	$(".btn_withdraw_between").click(function () {
  //  alert();
    $("#mdl_All_reports").modal("show");
    var qry = "call withdraw_bet('" + $("#with_date1").val() + "','" + $("#with_date2").val() + "');";
    $.post("config/SYD_Table.php", "qry=" + qry, function (data) {
        // alert(qry);
        $("#rpt_show").html(data);
    });
});










// sender


	// $(".btn_transfer_account_send_all").click(function(){
	// 	$("#mdl_All_reports").modal("show");
	// 	var qry="call transfer_account_send_all()";
	// 	$.post("config/SYD_Table.php","qry="+qry,function(data){
 // 		// alert(qry);
 // 		$("#rpt_show").html(data);
 // 	});
	// })

$(".btn_transfer_account_last_1").click(function(){
 	$("#mdl_All_reports").modal("show");
 	var qry="call transfer_account_last_1('"+$("#cbm_sender_last_1_print").val()+"');";
 	$.post("config/SYD_Table.php","qry="+qry,function(data){
 		$("#rpt_show").html(data);
 	});
 })

$(".btn_transfer_acc_receiver").click(function(){
		$("#mdl_All_reports").modal("show");
		var qry="call transfer_account_rec_all()";
		$.post("config/SYD_Table.php","qry="+qry,function(data){
 		// alert(qry);
 		$("#rpt_show").html(data);
 	});
	})

	// $(".btn_transfer_account_last_1").click(function(){
	// 	$("#mdl_All_reports").modal("show");
	// 	var qry="select a1.acc_no ID, a1.acc_name Sender, a2.acc_name Receiver, amount Amount, tr_date Date, t.description Description from accounts a1 , accounts a2 ,  transfer_account t where t.f_acc_no=a1.acc_no and t.t_acc_no=a2.acc_no and a1.acc_no=num ORDER by tr_date desc , tr_no desc limit 1="+$("#cbm_sender_last_1_print").val();
	// 	$.post("config/SYD_Table.php","qry="+qry,function(data){
	// 		$("#rpt_show").html(data);
	// 	});
	// })

// 

$(".btn_transfer_acc_receiver").click(function(){
 	$("#mdl_All_reports").modal("show");
 	var qry="call transfer_account_last_1('"+$("#cbm_sender_last_1_print").val()+"');";
 	$.post("config/SYD_Table.php","qry="+qry,function(data){
 		$("#rpt_show").html(data);
 	});
 })

</script>