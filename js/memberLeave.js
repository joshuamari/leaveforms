switch (document.location.hostname) //get Root Folder
{
    case 'kdt-ph':
        rootFolder = '//kdt-ph/update_test/';
        break;
    case 'localhost':
        rootFolder = '//localhost/';
        break;
    default:
        rootFolder = '//kdt-ph/update_test/';
        break;
}
var empDetails = [];
var userLogin = ""; //Initialize employee number login


$(document).ready(function () { //event upon loading of whole document

    console.log("js connected");

    $('#fileUpload').hide();
    $('#p6').hide();




    $.ajax({
        url: "Includes/checkLogin.php", success: function (data) { //ajax to check if user is logged in
            empDetails = $.parseJSON(data);

            if (empDetails.length < 1) {
                window.location.href = rootFolder + '/welcome'; //if result is 0, redirect to log in page
            }
            else {
                console.log(empDetails);
                console.log("logged in: employee#" + empDetails['empNum']);//if result is not 0, store employee number in global variable
                console.log("logged in : firstname" + empDetails['empFName'] + " " + empDetails['empSName']);
                $('#selectSv').val(empDetails['empFName'] + " " + empDetails['empSName']);

                showLeave();
                dateValidation();
                adminCheck();

               
            }
        },async:false
    })
    getMember();


    // takenLeave();

})

var isloadedMemberForm = isloadedMemberForm || "test";
if(isloadedMemberForm!="load"){

var counter;

$(document).on('change','#selectEmp', function(){
    var id = $('.member:selected').attr('dataid');

    $('#p9').text('');
    $('#selectEmp').removeClass(".border border-danger");

    $('#enum').val(id);
    addLeaveGender();

})



$(document).on('click', '#btn-apply', function () {
    // console.log("button clicked");
    var selectedEmp = $('#selectEmp').val();
    var eid = $('#enum').val();
    var selectedLeave = $('#selectLeave').val();
    var selectedDay = $('#selectDay').val();
    var duration = $('#duration').val();
    var sDate = $('#startDate').val();
    var eDate = $('#endDate').val();
    var reason = $('#reason').val();
    var fPath = $("#fileUpload")[0].files[0];
    var upload = $("#fileUpload").val();
    var extension = upload.split('/').pop().split('.')[1];
    var selSvId = empDetails['empNum'];




    var errorCheck = 0;

    if (selectedEmp == null) {
        $('#p9').text('Please select Employee');
        $('#selectEmp').addClass(".border border-danger");
        errorCheck++;
    }

    if (selectedLeave == null) {
        $('#p1').text('Please select Leave type');
        $('#selectLeave').addClass(".border border-danger");
        errorCheck++;
    }

    if (selectedDay == null) {
        $('#p2').text('Please select Day type');
        $('#selectDay').addClass(".border border-danger");
        errorCheck++;

    }

    // if (duration > 14){
    //     $('#p8').text('Maximum leave is 14 days');
    //     $('#duration').addClass(".border border-danger");
    //     $('#startDate').addClass(".border border-danger");
    //     $('#endDate').addClass(".border border-danger");
    //     errorCheck++;
    // }

    if (sDate == "") {
        $('#p3').text('Please input start date');
        $('#startDate').addClass(".border border-danger");
        errorCheck++;
    }
    if (eDate == "") {
        $('#p4').text('Please input end date')
        $('#endDate').addClass(".border border-danger");
        errorCheck++;
    }
    if (reason == "") {
        $('#p5').text('Please input reason');
        $('#reason').addClass(".border border-danger");
        errorCheck++;
    }
    if (selectedLeave == "sleave") {
        if (fPath == null) {
          $("#pe").text("Please attach a file");
          $("#fileUpload").addClass(".border border-danger");
          errorCheck++;
        }
        else if(extension === "jpg" || extension === "jpeg" || extension === "png"
        || extension === "psd" || extension === "gif" || extension === "tiff"
        || extension === "jfif"|| extension === "pdf" || extension === "raw" ){

        }else{
          $("#pe").text("Please attach a valid file");
          $("#fileUpload").addClass(".border border-danger");
          errorCheck++;
        }
      }
      if (selectedLeave == "eleave") {
        if (fPath == null) {
          $("#pe").text("Please attach a file");
          $("#fileUpload").addClass(".border border-danger");
          errorCheck++;
        }
        else if(extension === "jpg" || extension === "jpeg" || extension === "png"
        || extension === "psd" || extension === "gif" || extension === "tiff"
        || extension === "jfif"|| extension === "pdf" || extension === "raw" ){

        }else{
          $("#pe").text("Please attach a valid file");
          $("#fileUpload").addClass(".border border-danger");
          errorCheck++;
        }
      }
      if (selectedLeave == "mleave") {
        if (fPath == null) {
          $("#pe").text("Please attach a file");
          $("#fileUpload").addClass(".border border-danger");
          errorCheck++;
        }
        else if(extension === "jpg" || extension === "jpeg" || extension === "png"
        || extension === "psd" || extension === "gif" || extension === "tiff"
        || extension === "jfif"|| extension === "pdf" || extension === "raw" ){

        }else{
          $("#pe").text("Please attach a valid file");
          $("#fileUpload").addClass(".border border-danger");
          errorCheck++;
        }
      }
      if (selectedLeave == "pleave") {
        if (fPath == null) {
          $("#pe").text("Please attach a file");
          $("#fileUpload").addClass(".border border-danger");
          errorCheck++;
        }
        else if(extension === "jpg" || extension === "jpeg" || extension === "png"
        || extension === "psd" || extension === "gif" || extension === "tiff"
        || extension === "jfif"|| extension === "pdf" || extension === "raw" ){

        }else{
          $("#pe").text("Please attach a valid file");
          $("#fileUpload").addClass(".border border-danger");
          errorCheck++;
        }
      }
      
      
      console.log(duration+"eto yon");
 
      


      var fd = new FormData();
      fd.append("fPath", fPath);
      fd.append("selectedEmp", selectedEmp);
      fd.append("eid", eid);
      fd.append("selLeave", selectedLeave);
      fd.append("selDay", selectedDay);
      fd.append("duration", duration);
      fd.append("sDate", sDate);
      fd.append("eDate", eDate);
      fd.append("reason", reason);
      fd.append("selSvId", selSvId);
    
    if (errorCheck > 0) {
        return;
    }
    else {
        $.ajax({
            url: "ajax/apply.php",
            method: "POST",
            data: fd,
            contentType: false,
            cache: false,
            processData: false,
            success: function (data) {
                $('#appliedModal').modal('show'); 
                $('#btn-clear').click();
            },
            error: function(){
              alert('Error occured please try again');
            }
          });
    }


});
//Clear button
$(document).on('click', '#btn-clear', function () {

    $("#selectLeave,#selectDay,#startDate,#endDate,#reason,#duration, #selectEmp,#enum,#remaining").val("");

    $("#p1,#p2,#p3,#p4,#p5,#p6,#p7,#pe,#p8,#p9").text("");
    $('#selectLeave').removeClass(".border border-danger");
    $('#selectDay').removeClass(".border border-danger");
    $('#startDate').removeClass(".border border-danger");
    $('#endDate').removeClass(".border border-danger");
    $('#fileUpload').hide();
    $('#fileUpload').removeClass(".border border-danger");
    $('#fileUpload').val("");
    $('#reason').removeClass(".border border-danger");
    $('#selectSv').removeClass(".border border-danger");
    $('#selectEmp').removeClass(".border border-danger");
    $('#duration').removeClass(".border border-danger");
    $("#remaining").removeClass(".border border-danger");
})
//Leave type selection

  $(document).on("change", "#selectLeave", function () {
    var selectedLeave = $("#selectLeave").val();
    $("#selectLeave").removeClass(".border border-danger");
    $("#remaining").removeClass(".border border-danger");
    $("#p1").text("");

    if (selectedLeave == "vleave") {
        counter = 2;
        // remainingVL();
        $("#fileUpload").hide();
      }
    //   if (selectedLeave == "lwop") {
    //     counter = 6;
    //     $('#remaining').val("-");
    //     $("#fileUpload").hide();
    //   }
      if (selectedLeave == 'sleave'){
        counter= 1;
        // remainingSL();
        $("#fileUpload").show();
      }if (selectedLeave == 'mleave'){
        counter = 4;
        // remainingML();
        $("#fileUpload").show();
      }if (selectedLeave == 'pleave'){
        counter = 5;
        // remainingPL();
        $("#fileUpload").show();
      }
      if (selectedLeave == 'eleave'){
        counter = 3;
        // remainingEL();
        $("#fileUpload").show();
      }
      
  });

//Day Type selection

$(document).on("change", "#selectDay", function () {
    var selectedDay = $("#selectDay").val();
    $("#selectDay").removeClass(".border border-danger");
    $("#duration").val("");
    $("#p2").text("");

    if (selectedDay == "wday") {
      $("#endgroup,#p4").show();
      $(".startgroup").removeClass("col-12").addClass("col-6");
      $("#p3").removeClass("col-12").addClass("col-6");
    } else if (selectedDay == "hday") {
      $("#endgroup,#p4").hide();
      $(".startgroup").removeClass("col-6").addClass("col-12");
      $("#p3").removeClass("col-6").addClass("col-12");
      $("#duration").val(0.5);
    }
  });

$(document).on('change', '#endDate', function () {
    BusinessDate();
    $("#startDate").removeClass(".border border-danger");
    $('#endDate').removeClass(".border border-danger");
    $('#duration').removeClass(".border border-danger");
    $('#p4,#p8').text('');
}) ;

$(document).on("change", "#startDate", function () {
    var newEnd = $($("#endDate").val($(this).val())).val();
    BusinessDate();
    $("#endDate").attr("min", newEnd);
    $("#startDate").removeClass(".border border-danger");
    $("#endDate").removeClass(".border border-danger");
    $("#duration").removeClass(".border border-danger");
    $("#p3,#p4,#p8").text("");
});

$(document).on('keypress', '#reason', function(){
    $('#reason').removeClass(".border border-danger");
    $('#p5').text('');
});
$(document).on('click','#fileUpload', function(){
    $("#pe").text("");
    $("#fileUpload").removeClass(".border border-danger");
  });

//no weekends
const picker = document.getElementById('startDate');
const picker1 = document.getElementById('endDate');
picker.addEventListener('input', function (e) {
    var day = new Date(this.value).getUTCDay();
    if ([6, 0].includes(day)) {
        e.preventDefault();
        this.value = '';
        alert('Weekends not allowed');
    }
});
picker1.addEventListener('input', function (e) {
    var day = new Date(this.value).getUTCDay();
    if ([6, 0].includes(day)) {
        e.preventDefault();
        this.value = '';
        alert('Weekends not allowed');
    }
});

var getBusinessDatesCount = (startDate, endDate) => {
    let count = 0;
    let curDate = +startDate;
    while (curDate <= +endDate) {
        const dayOfWeek = new Date(curDate).getDay();
        const isWeekend = (dayOfWeek === 6) || (dayOfWeek === 0);
        if (!isWeekend) {
            count++;
        }
        curDate = curDate + 24 * 60 * 60 * 1000
    }
    return count;
}
}
isloadedMemberForm="load";


function showLeave() {
    // $.ajax({url: "ajax/showNames.php",success: function(result){
    //     $("tbody").html(result)
    // }});
    var eid = $('#eid').val();
    var selectedLeave = $('#selectLeave').val();
    var duration = $('#duration').val();
    var sDate = $('#startDate').val();
    var eDate = $('#endDate').val();

    var dtToday = new Date();
    var month = dtToday.getMonth() + 1;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();
    if (month < 10) {
        month = '0' + month.toString();
    }
    if (day < 10) {
        day = '0' + day.toString();
    }

    var todate = year + '-' + month + '-' + day;

    $.post('ajax/showLeave.php', {
        eid: eid,
        selLeave: selectedLeave,
        totduration: duration,
        sDate: sDate,
        eDate: eDate,
        todate: todate,


    }, function (data) {

        $('tbody').html(data);
        // tryLang();

    });
}

//date validation
function dateValidation() {
    var dtToday = new Date();
    var month = dtToday.getMonth() ;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();
    if (month < 10) {
        month = '0' + month.toString();
    }
    if (day < 10) {
        day = '0' + day.toString();
    }

    var minDate = year + '-' + month + '-' + day;
    $("#startDate").attr('min', minDate);


}
// count business days only
function BusinessDate() {
    if($("#selectDay").val()=="wday"){
        var d1 = new Date($("#startDate").val());
        var d2 = new Date($("#endDate").val());
        var diff = getBusinessDatesCount(d1, d2);
        $("#duration").val(diff);
      }
     
}

//panglagay sa table
// function tryLang() {

//     var getTRs = $('tbody').children();
//     var selectedDay = $('#selectDay').val();


//     for (let x = 0; x < getTRs.length; x++) {
//         var sDate = new Date($($(getTRs[x]).children()[2]).text());
//         var eDate = new Date($($(getTRs[x]).children()[3]).text());
//         $($(getTRs[x]).children()[4]).text(getBusinessDatesCount(sDate, eDate));
//     }
// }



function addLeaveGender() {
    var gender = $('.member:selected').attr('gender');

    $($('#end').nextAll()).remove();
   
    if (gender == 'M') {
        $('#selectLeave').append(`<option value="pleave">Paternity Leave</option>`);
    }
    if (gender == 'F') {
        $('#selectLeave').append(`<option value="mleave">Maternity Leave</option>`);
    }

}



var adGroup = [];
function adminCheck() {
    var empRole = empDetails['empRole'];
    var empId = empDetails['empNum'];
    $.post('ajax/adminCheck.php', {
        empId: empId,
        empRole: empRole,
    }, function (data) {

        adGroup = $.parseJSON(data);
        if (adGroup.length < 1) {
            $('#dashboard').hide();
        }
    });
}
function getMember(){
    $.post('ajax/memberShow.php', {
        empRole: empDetails['empRole'],
        empNum: empDetails['empNum'],
        
    }, function (data) {
        
        $('#selectEmp').html(data);

    });
}

function remainingVL(){
    var empnum = empDetails['empNum'];
    
    $.post(
        "ajax/countLeave.php",
        {
          l_eid: empnum,
          counter: counter,
          
        }, function (data){
            
          $('#remaining').val(data);
          if (data == 0){
            $("#selectLeave option[value='vleave']").attr('disabled', true); 
            $("#selectLeave option[value='vleave']").attr('title',
             'You have no remaining leave, please select Leave w/o Pay instead');       
        }
    });
}

function remainingSL(){
    var empnum = empDetails['empNum'];
    
    $.post(
        "ajax/countLeave.php",
        {
          l_eid: empnum,
          counter: counter,
          
        }, function (data){
            
          $('#remaining').val(data);
          if (data == 0){
            $("#selectLeave option[value='sleave']").attr('disabled', true); 
            $("#selectLeave option[value='sleave']").attr('title',
             'You have no remaining leave, please select Leave w/o Pay instead');       
        }
    });
}

function remainingEL(){
    var empnum = empDetails['empNum'];
    
    $.post(
        "ajax/countLeave.php",
        {
          l_eid: empnum,
          counter: counter,
          
        }, function (data){
            
          $('#remaining').val(data);
          if (data == 0){
            $("#selectLeave option[value='eleave']").attr('disabled', true); 
            $("#selectLeave option[value='eleave']").attr('title',
             'You have no remaining leave, please select Leave w/o Pay instead');       
        }
    });
}

function remainingML(){
    var empnum = empDetails['empNum'];
    
    $.post(
        "ajax/countLeave.php",
        {
          l_eid: empnum,
          counter: counter,
          
        }, function (data){
            
          $('#remaining').val(data);
          if (data == 0){
            $("#selectLeave option[value='mleave']").attr('disabled', true); 
            $("#selectLeave option[value='mleave']").attr('title',
             'You have no remaining leave, please select Leave w/o Pay instead');       
        }
    });
}

function remainingPL(){
    var empnum = empDetails['empNum'];
    
    $.post(
        "ajax/countLeave.php",
        {
          l_eid: empnum,
          counter: counter,
          
        }, function (data){
            
          $('#remaining').val(data);
          if (data == 0){
            $("#selectLeave option[value='pleave']").attr('disabled', true); 
            $("#selectLeave option[value='pleave']").attr('title',
             'You have no remaining leave, please select Leave w/o Pay instead');       
        }
    });
}