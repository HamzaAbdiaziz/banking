<!-- Core JS -->
<!-- build:js assets/vendor/js/core.js -->
<script src="assets/vendor/libs/jquery/jquery.js"></script>
<script src="assets/vendor/libs/popper/popper.js"></script>
<script src="assets/vendor/js/bootstrap.js"></script>
<script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

<script src="assets/vendor/js/menu.js"></script>
<!-- endbuild -->

<!-- Vendors JS -->
<script src="assets/vendor/libs/apex-charts/apexcharts.js"></script>

<!-- Main JS -->
<script src="assets/js/main.js"></script>
<script src="sweetalert.min.js"></script>
<!-- Page JS -->
<script src="assets/js/dashboards-analytics.js"></script>
<script src="../sweetalert.min.js"></script>

<!-- Place this tag in your head or just before your close body tag. -->
<!-- <script async defer src="https://buttons.github.io/buttons.js"></script> -->
<!-- <script src="assets/js/jquery.min.js"></script> -->



<script src="assets/js/main.js"></script>

<!-- <script src="https://cdn.jsdelivr.net/npm/datatables-bootstrap@0.0.1/js/dataTables.bootstrap.min.js"></script> -->



<!-- {% endblock %}
{% block styles %} -->
<!-- <link rel="stylesheet" href="assets/vendor/simple-datatables/style.css"> -->
<!-- {% endblock %}
{% block js %}
<script src="assets/vendor/simple-datatables/simple-datatables.js"></script> -->
<!-- <script>
     Simple Datatable
    let table1 = document.querySelector('#table1');
    let dataTable = new simpleDatatables.DataTable(table1);
</script> -->
<!-- {% endblock %} -->

<!-- Page JS -->

<!-- Place this tag in your head or just before your close body tag. -->
<!-- <script async defer src="https://buttons.github.io/buttons.js"></script> -->



<!-- All Events here -->


<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<!-- <script src="../assets/vendor/js/DataTables-1.13.8/jquery.dataTables.min.js"></script> -->
<script src="assets/vendor/js/DataTables-1.13.8/js/jquery.dataTables.min.js"></script>
<script src="assets/vendor/js/DataTables-1.13.8/js/dataTables.bootstrap5.min.js"></script>
<!-- <script src="assets/vendor/js/DataTables-1.13.8/js/bootstrap.min.js"></script> -->
<!-- <script src="assets/vendor/js/DataTables-1.13.8/jquery.dataTables.js"></script> -->
<!-- <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script> -->
<!-- <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script> -->



<script>
    new DataTable('#example');
</script>








       <script>
        // $('#summernote').summernote({
        //  placeholder: '',
        //  tabsize: 2,
        //  height: 200
        // });
        $(document).ready(function() {
          $.fn.dataTableExt.sErrMode = 'throw';
              //$('.selects').select2();
            $('.tables').DataTable();
            // Javascript method's body can be found in assets/js/demos.js
            md.initDashboardPageCharts();
            md.initVectorMap();
      });
function SYD_ALL(modalName,qry,groupBy){
 
    var tbl_name=modalName.replace("mdl_","");
    $(document).delegate(".btn_edit_"+tbl_name,"click",function(e){
        $("#"+tbl_name+"_alert").hide();
        var up_id=$(this).val();
        $("#btn_save_"+tbl_name).hide();
        $("#btn_update_"+tbl_name).show();
        var qry1=qry+up_id+" "+groupBy;
        $.post("config/SYD_search.php","qry="+qry1.replace(/\s/g,"^"),function(data){
          var array=data.split(",");
          var a=0;
            $('#frm_'+tbl_name).find(':input').each(function() {
                if(this.id!="" && this.type!="button" && this.type!="submit"){
                    $("#"+this.id).val(array[a]);
                    $('.selects').trigger('change');
                    a=a+1;
                }
            });
          
        });
        $("#"+modalName).modal('show');
        return false;
    });
    $(document).delegate(".btn_remove_"+tbl_name,"click",function(e){ 
        $("#"+tbl_name+"_alert").hide();
        var up_id=$(this).val();
        $("#btn_save_"+tbl_name).hide();
        $("#btn_update_"+tbl_name).show();
        var qry1=qry+up_id+" "+groupBy;
        $.post("config/SYD_search.php","qry="+qry1.replace(/\s/g,"^"),function(data){
          var array=data.split(",");
          var a=0;
            $('#frm_'+tbl_name).find(':input').each(function() {
                if(this.id!="" && this.type!="button" && this.type!="submit"){
                    $("#"+this.id).val(array[a]);
                    $('.selects').trigger('change');
                    a=a+1;
                }
            });
          
        });
        $('#yes_d_btn').attr('class',"btn btn-danger btn-sm btn-circle btn_delete_"+tbl_name);
        $("#mdl_delete_all").modal('show');
        return false;
    });
    $(document).delegate(".btn_new_"+tbl_name,"click",function(e){ 
        // alert()
        $("#"+tbl_name+"_alert").hide();
        $("#btn_save_"+tbl_name).show();
        $("#btn_update_"+tbl_name).hide();
        $("#frm_"+tbl_name).trigger("reset");
        $('.selects').trigger('change');
    });
    $(document).delegate("#btn_save_"+tbl_name,"click",function(e){
        //alert();
        // $("#btn_save_"+tbl_name).attr("disabled", true);
        $.post("config/all.php",$("#frm_"+tbl_name).serialize()+"&user=insert",function(data){
         alert(data);

            setTimeout(function() {
         if (data != 'fill the blank inputs') {
        swal({
            title: "warning",
            text: data,
            confirmButtonClass: 'btn btn-warning',
            buttonStayling: false,
            type: "warning"
        }, function() {
            $("#btn_save_"+tbl_name).attr("disabled", false);
             window.location = "redirectURL";
        });
    } 
     {
         swal({
            title: "insert successfully",
            text: data,
            confirmButtonClass: 'btn btn-success',
            buttonStayling: false,
            type: "success"
        }, function() {
            $("#btn_save_"+tbl_name).attr("disabled", false);
             window.location = "redirectURL";
        });

     }
     

        }, 1000);
                $("#tbl_id_"+tbl_name).load(" .tbl_cls_"+tbl_name,function(){
                   $('#dt_'+tbl_name).DataTable({         aaSorting: [[0, 'desc']]     });
                });
            });
            return false;
    });
   
    $(document).delegate("#btn_no_"+tbl_name,"click",function(e){
        $.post("config/all.php",$("#frm_"+tbl_name).serialize(),function(data){
            swal("", data);
            $("#tbl_id_"+tbl_name).load(" .tbl_cls_"+tbl_name,function(){
               $('#dt_'+tbl_name).DataTable({         aaSorting: [[0, 'desc']]     });
            });
        });
        return false;
    });
    $(document).delegate("#btn_update_"+tbl_name,"click",function(e){
        // alert();
        $.post("config/all.php",$("#frm_"+tbl_name).serialize()+"&user=update",function(data){
            alert(data);
            //alert("Waa la update gareeyey", data);
            $("#tbl_id_"+tbl_name).load(" .tbl_cls_"+tbl_name,function(){
               $('#dt_'+tbl_name).DataTable({         aaSorting: [[0, 'desc']]     });
            });
        });
        return false;
    });
    $(document).delegate(".btn_delete_"+tbl_name,"click",function(e){
        
        $.post("config/all.php",$("#frm_"+tbl_name).serialize()+"&user=delete",function(data){
        $("#mdl_delete_all").modal('hide');
        alert(data);
        //swal("", data);

            $("#tbl_id_"+tbl_name).load(" .tbl_cls_"+tbl_name,function(){
               $('#dt_'+tbl_name).DataTable({         aaSorting: [[0, 'desc']]     });
            });
        });
        return false;
    });}
function SYD_Combo_Dia(qry,comName){
        var httpxml;
        try{
            // Firefox, Opera 8.0+, Safari
            httpxml=new XMLHttpRequest();
        }catch (e){
        // Internet Explorer
            try{
                httpxml=new ActiveXObject("Msxml2.XMLHTTP");
            }catch (e){
                try{
                    httpxml=new ActiveXObject("Microsoft.XMLHTTP");
                }catch (e){
                    alert("Your browser does not support AJAX!");
                    return false;
                }
            }
        }
        function stateck(){
            var combo = document.getElementById(comName);
            if(httpxml.readyState==4){
                var myarray = JSON.parse(httpxml.responseText);
          //    alert(httpxml.responseText);
              for(j=combo.options.length;j>0;j--){
                combo.remove(j);
              }
              for (i=0;i<myarray.data.length;i++){
                var optn = document.createElement("OPTION");
                optn.value = myarray.data[i][0].replace(/_/g, ' ');
                optn.text = myarray.data[i][1].replace(/_/g, ' ');
                combo.options.add(optn);
              } 
            }
        } // end of function stateck
        var url="config/dynamicCombo.php";
        url=url+"?qry="+qry;
        url=url+"&sid="+Math.random();
        httpxml.onreadystatechange=stateck;
        httpxml.open("GET",url,true);
        httpxml.send(null); 
    }
function SYD_Combo_load(btnclose,classcom,idcomb,combox,modal){
    var clas= classcom.split("|");
    var id= idcomb.split("|");
    var combo= combox.split("|");
    var mdl= modal.split("|");
    var i,x;
    $('#'+btnclose).on('hidden.bs.modal', function () {
        // alert();
        for(i=0; i<combo.length; i++){
         $("."+clas[i]).load(" #"+id[i],function(){
            for (x=0; x<=i-1; x++){
                if(mdl[x]==""){
                    $("#"+combo[x]).select2();
                }else{
                    $("#"+combo[x]).select2({
                        dropdownParent:$("#"+mdl[x])
                    });
                }    
            }
         });   
        }
    });}
function SYD_TableLoad(btnclose,classcom,idcomb,tbls){
    var clas= classcom.split("|");
    var id= idcomb.split("|");
    var tbl= tbls.split("|");
    var i,x;
    $("#"+btnclose).click(function(){
        for(i=0; i<tbl.length; i++){
         $("."+clas[i]).load(" #"+id[i],function(){
            for (x=0; x<=i-1; x++){
                $("#"+tbl[x]).DataTable();   
            }
         });   
        }
    });}
        function printData(){
   var divToPrint=document.getElementById("rpt_show_PRINT");
   newWin= window.open("");
   newWin.document.write("<style> .table th { padding-top: 12px;padding-bottom: 12px;text-align: left;background-color: blue;color: white; } </style>"+divToPrint.outerHTML);
   newWin.print();
   newWin.close();

}

setTimeout(()=>{
$('#btn_prt_dt_rpt').click(function(){
printData()})
},500)
    </script>

  <!-- All Events here -->