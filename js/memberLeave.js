switch (
  document.location.hostname //get Root Folder
) {
  case "kdt-ph":
    rootFolder = "//kdt-ph/update_test/";
    break;
  case "localhost":
    rootFolder = "//localhost/";
    break;
  default:
    rootFolder = "//kdt-ph/update_test/";
    break;
}
var empDetails = [];
var userLogin = ""; //Initialize employee number login

$(document).ready(function () {
  //event upon loading of whole document

  console.log("js connected");

  $("#fileUpload1").hide();
  $("#p6").hide();

  $.ajax({
    url: "Includes/checkLogin.php",
    success: function (data) {
      //ajax to check if user is logged in
      empDetails = $.parseJSON(data);

      if (empDetails.length < 1) {
        window.location.href = rootFolder + "/KDTPortalLogin"; //if result is 0, redirect to log in page
      } else {
        console.log(empDetails);
        console.log("logged in: employee#" + empDetails["empNum"]); //if result is not 0, store employee number in global variable
        console.log(
          "logged in : firstname" +
            empDetails["empFName"] +
            " " +
            empDetails["empSName"]
        );
        $("#selectSv").val(
          empDetails["empFName"] + " " + empDetails["empSName"]
        );

        showLeave();
        dateValidation();
        adminCheck();
        $("#selectLeave1").attr("disabled", true);
        $("#selectDay1").attr("disabled", true);
        $("#startDate1").attr("disabled", true);
        $("#endDate1").attr("disabled", true);
        $("#reason1").attr("disabled", true);
      }
    },
    async: false,
  });
  getMember();

  // takenLeave();
});

var isloadedMemberForm = isloadedMemberForm || "test";
if (isloadedMemberForm != "load") {
  var counter;

  $(document).on("change", "#selectEmp", function () {
    var id = $(".member:selected").attr("dataid");
    addLeaveGender();
    $("#p9").text("");
    $("#selectEmp").removeClass(".border border-danger");

    $("#enum").val(id);

    $("#selectLeave1").attr("disabled", false);
    $("#selectLeave1").val("");
    $("#selectDay1").val("");
    $("#startDate1").val("");
    $("#endDate1").val("");
    $("#reason1").val("");
    $("#fileUpload1").val("");
    $("#remaining").val(0);
    $("#duration1").val(0);
  });

  $(document).on("click", "#btn-applyML", function () {
    var spinner = `<div class="spinner-border" role="status">
    <span class="visually-hidden">Loading...</span>
  </div> Please wait..`;
  
    $(this).attr("disabled", true);
    // console.log("button clicked");
    var selectedEmp = $("#selectEmp").val();
    var eid = $("#enum").val();
    var selectedLeave = $("#selectLeave1").val();
    var selectedDay = $("#selectDay1").val();
    var duration = $("#duration1").val();
    var sDate = $("#startDate1").val();
    var eDate = $("#endDate1").val();
    var reason = $("#reason1").val();
    var fPath = $("#fileUpload1")[0].files[0];
    var upload = $("#fileUpload1").val();
    var extension = upload.split("/").pop().split(".")[1];
    var selSvId = empDetails["empNum"];
    var shiftSel = $('#selectShift1').val();

    var errorCheck = 0;

    if (selectedEmp == null) {
      $("#p9").text("Please select Employee");
      $("#selectEmp").addClass(".border border-danger");
      errorCheck++;
    }

    if (selectedLeave == null) {
      $("#p1").text("Please select Leave type");
      $("#selectLeave1").addClass(".border border-danger");
      errorCheck++;
    }

    if (selectedDay == null) {
      $("#p2").text("Please select Day type");
      $("#selectDay1").addClass(".border border-danger");
      errorCheck++;
    }
    //UNCOMMENT PAG MAY AM PM NA
    // if (selectedDay == 'hday') {
    //   if(shiftSel == null){
    //     $("#p10").text("Please select Shift type");
    //     $("#selectShift1").addClass(".border border-danger");
    //     errorCheck++;
    //   }
    // }

    // if (duration > 14){
    //     $('#p8').text('Maximum leave is 14 days');
    //     $('#duration').addClass(".border border-danger");
    //     $('#startDate1').addClass(".border border-danger");
    //     $('#endDate1').addClass(".border border-danger");
    //     errorCheck++;
    // }

    if (sDate == "") {
      $("#p3").text("Please input start date");
      $("#startDate1").addClass(".border border-danger");
      errorCheck++;
    }
    if (eDate == "") {
      $("#p4").text("Please input end date");
      $("#endDate1").addClass(".border border-danger");
      errorCheck++;
    }
    if (reason == "") {
      $("#p5").text("Please input reason");
      $("#reason1").addClass(".border border-danger");
      errorCheck++;
    }
    if (selectedLeave == "sleave") {
      if (fPath == null) {
        $("#pe").text("Please attach a file");
        $("#fileUpload1").addClass(".border border-danger");
        errorCheck++;
      } else if (
        extension === "jpg" ||
        extension === "jpeg" ||
        extension === "png" ||
        extension === "psd" ||
        extension === "gif" ||
        extension === "tiff" ||
        extension === "jfif" ||
        extension === "pdf" ||
        extension === "raw"
      ) {
      } else {
        $("#pe").text("Please attach a valid file");
        $("#fileUpload1").addClass(".border border-danger");
        errorCheck++;
      }
    }
    if (selectedLeave == "eleave") {
      if (fPath == null) {
        $("#pe").text("Please attach a file");
        $("#fileUpload1").addClass(".border border-danger");
        errorCheck++;
      } else if (
        extension === "jpg" ||
        extension === "jpeg" ||
        extension === "png" ||
        extension === "psd" ||
        extension === "gif" ||
        extension === "tiff" ||
        extension === "jfif" ||
        extension === "pdf" ||
        extension === "raw"
      ) {
      } else {
        $("#pe").text("Please attach a valid file");
        $("#fileUpload1").addClass(".border border-danger");
        errorCheck++;
      }
    }
    if (selectedLeave == "pleave") {
      if (fPath == null) {
        $("#pe").text("Please attach a file");
        $("#fileUpload1").addClass(".border border-danger");
        errorCheck++;
      } else if (
        extension === "jpg" ||
        extension === "jpeg" ||
        extension === "png" ||
        extension === "psd" ||
        extension === "gif" ||
        extension === "tiff" ||
        extension === "jfif" ||
        extension === "pdf" ||
        extension === "raw"
      ) {
      } else {
        $("#pe").text("Please attach a valid file");
        $("#fileUpload1").addClass(".border border-danger");
        errorCheck++;
      }
    }
    if (selectedLeave == "ptbleave") {
      if (fPath == null) {
        $("#pe").text("Please attach a file");
        $("#fileUpload1").addClass(".border border-danger");
        errorCheck++;
      } else if (
        extension === "jpg" ||
        extension === "jpeg" ||
        extension === "png" ||
        extension === "psd" ||
        extension === "gif" ||
        extension === "tiff" ||
        extension === "jfif" ||
        extension === "pdf" ||
        extension === "raw"
      ) {
      } else {
        $("#pe").text("Please attach a valid file");
        $("#fileUpload1").addClass(".border border-danger");
        errorCheck++;
      }
    }


    // console.log(duration+"eto yon");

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
    fd.append("shift", shiftSel);//bago to shift type lagay sa php

    console.log(errorCheck);
    $.ajaxSetup({async: false});
    var conflict=0;
      $.post("ajax/checkConflict.php",
      {
        empNum: eid,
        sDate: sDate,
        eDate: eDate
      },
        function (data) {
          conflict=data.trim();
          console.log(conflict)
        }
      );
      if(conflict!="0"){
        alert(conflict);
        $(this).attr("disabled", false);
        return;
      }
    $.ajaxSetup({async: true});
    if (errorCheck > 0) {
      $(this).attr("disabled", false);
      return;
    } else {

      $(this).html(spinner);
      $.ajax({
        url: "ajax/apply.php",
        method: "POST",
        data: fd,
        contentType: false,
        cache: false,
        processData: false,
      }).done((Response)=>{
        $(this).text('Apply');
        // console.log(Response);
          $("#appliedModal").modal("show");
          $("#btn-clear").click();
          $(this).attr("disabled", false);
          $('#hdSelection1').addClass('d-none');
      })



      //   success: function (data) {
      //     console.log(data);
      //     $("#appliedModal").modal("show");
      //     $("#btn-clear").click();
      //     $(this).attr("disabled", false);
      //   },
      //   error: function () {
      //     alert("Error occured please try again");
      //   },
      // });
    }
  });
  //Clear button
  $(document).on("click", "#btn-clear", function () {
    $(
      "#selectLeave1,#selectDay1,#startDate1,#endDate1,#reason1,#duration1, #selectEmp,#enum,#remaining,#selectShift1"
    ).val("");

    $("#p1,#p2,#p3,#p4,#p5,#p6,#p7,#pe,#p8,#p9,#p10").text("");
    $("#selectLeave1").removeClass(".border border-danger");
    $("#selectDay1").removeClass(".border border-danger");
    $("#startDate1").removeClass(".border border-danger");
    $("#endDate1").removeClass(".border border-danger");
    $("#fileUpload1").hide();
    $("#fileUpload1").removeClass(".border border-danger");
    $("#fileUpload1").val("");
    $("#reason1").removeClass(".border border-danger");
    $("#selectSv").removeClass(".border border-danger");
    $("#selectEmp").removeClass(".border border-danger");
    $("#duration1").removeClass(".border border-danger");
    $("#remaining").removeClass(".border border-danger");
    $("#btn-applyML").attr("disabled", false);
    $("#selectLeave1").attr("disabled", true);
    $("#selectDay1").attr("disabled", true);
    $("#startDate1").attr("disabled", true);
    $("#endDate1").attr("disabled", true);
    $("#reason1").attr("disabled", true);
    $('#hdSelection1').addClass('d-none');
    $("#selectShift1").removeClass(".border border-danger");
  });
  //Leave type selection
  $(document).on("click", "#closemodalapplyleave", function () {
    $("#btn-applyML").attr("disabled", false);
  });
  $(document).on("click", "#iconmodalclose", function () {
    $("#btn-applyML").attr("disabled", false);
  });
  $(document).on("change", "#selectLeave1", function () {
    var selectedLeave = $("#selectLeave1").val();
    $("#selectLeave1").removeClass(".border border-danger");
    $("#remaining").removeClass(".border border-danger");
    $("#p1,#pe").text("");
    $("#fileUpload1").val("");
    $("#duration1").val(0);

    $("#startDate1").val("");
    $("#endDate1").val("");
    $("#remaining").val(0);
    $("#selectDay1").attr("disabled", false);
    $("#selectDay1 option[value=hday]").attr("disabled", false);

    if (selectedLeave == "vleave") {
      counter = 2;
      // remainingVL();
      $("#fileUpload1").hide();
    }
    if (selectedLeave == "sleave") {
      counter = 1;
      // remainingSL();
      $("#fileUpload1").show();
    }
    if (selectedLeave == "pleave") {
      counter = 5;
      // remainingPL();
      $("#fileUpload1").show();
    }
    if (selectedLeave == "eleave") {
      counter = 3;
      // remainingEL();
      $("#fileUpload1").show();
    }
    if (selectedLeave == "mleave") {
      counter = 4;
      // remainingML();
      $("#endDate1").prop("disabled", true);
      $("#selectDay1 option[value=hday]").attr("disabled", true);
      $("#fileUpload1").hide();
    }
    if (selectedLeave == "ptbleave") {
      counter = 6;
      $("#fileUpload1").show();
    }
    remainingLeaves();
  });

  //Day Type selection

  $(document).on("change", "#selectDay1", function () {
    var selectedDay = $("#selectDay1").val();
    $("#selectDay1").removeClass(".border border-danger");
    $("#duration1,#selectShift1").val("");
    $("#p2").text("");
    $('#hdSelection1').addClass('d-none');

    if ($("#selectDay1").val() != null) {
      $("#startDate1").val("");
      $("#endDate1").val("");
      $("#reason1").val("");
      $("#fileUpload1").val("");
      // $("#duration1").val(0);

      $("#endDate1").prop("disabled", true);
      $("#startDate1").prop("disabled", false);

      if (selectedDay == "wday") {
        $("#endgroup,#p4").show();
        $(".startgroup").removeClass("col-12").addClass("col-6");
        $("#p3").removeClass("col-12").addClass("col-6");
      } else if (selectedDay == "hday") {
        $("#endgroup,#p4").hide();
        $(".startgroup").removeClass("col-6").addClass("col-12");
        $("#p3").removeClass("col-6").addClass("col-12");
        $("#duration1").val(0.5);
        $('#hdSelection1').removeClass('d-none');
      }
      BusinessDate();
    }
  });

  $(document).on("change", "#endDate1", function () {
    BusinessDate();
    $("#reason").attr("disabled", false);
    $("#startDate1").removeClass(".border border-danger");
    $("#endDate1").removeClass(".border border-danger");
    $("#duration1").removeClass(".border border-danger");
    $("#p4,#p8").text("");
    dateValidation(this); //BAGO RIN TO
  });

  $(document).on("change", "#startDate1", function () {
    var newEnd = $($("#endDate1").val($(this).val())).val();
    $("#reason1").attr("disabled", false);
    $("#endDate1").prop("disabled", false);

    if ($("#selectLeave1").val() == "mleave") {
      $("#endDate1").prop("disabled", true);
      $("#duration1").val(105);
      var mlEnd = 105;
      var sdate = $(this).val();
      var modifydate = new Date(setDateFormat(sdate));
      var NewDate = modifydate.setDate(modifydate.getDate() + mlEnd);
      if (NewDate != "Invalid Date") {
        $("#endDate1").val(setDateFormat(NewDate));
      }
    } else {
      BusinessDate();
      $("#endDate1").attr("min", newEnd);
    }

    $("#startDate1").removeClass(".border border-danger");
    $("#endDate1").removeClass(".border border-danger");
    $("#duration1").removeClass(".border border-danger");
    $("#p3,#p4,#p8").text("");

    dateValidation(this);
  });

  $(document).on("keypress", "#reason1", function () {
    $("#reason1").removeClass(".border border-danger");
    $("#p5").text("");
  });
  $(document).on("click", "#fileUpload1", function () {
    $("#pe").text("");
    $("#fileUpload1").removeClass(".border border-danger");
  });

  $(document).on('change', '#selectShift1', function () {
    $("#p10").text("");
    $("#selectShift1").removeClass(".border border-danger");
  });

  //no weekends
}
isloadedMemberForm = "load";

function getBusinessDatesCount(startDate1, endDate1) {
  $.post(
    "ajax/countDuration.php",
    {
      dtStart: startDate1,
      dtEnd: endDate1,
    },
    function (data) {
      // console.log(data)
      $("#duration1").val(data);
    }
  );
}
function showLeave() {
  // $.ajax({url: "ajax/showNames.php",success: function(result){
  //     $("tbody").html(result)
  // }});
  var eid = $("#eid").val();
  var selectedLeave = $("#selectLeave1").val();
  var duration = $("#duration1").val();
  var sDate = $("#startDate1").val();
  var eDate = $("#endDate1").val();

  var dtToday = new Date();
  var month = dtToday.getMonth() + 1;
  var day = dtToday.getDate();
  var year = dtToday.getFullYear();
  if (month < 10) {
    month = "0" + month.toString();
  }
  if (day < 10) {
    day = "0" + day.toString();
  }

  var todate = year + "-" + month + "-" + day;

  $.post(
    "ajax/newShowLeave.php",
    {
      eid: eid,
      selLeave: selectedLeave,
      totduration: duration,
      sDate: sDate,
      eDate: eDate,
      todate: todate,
    },
    function (data) {
      $("tbody").html(data);
      // tryLang();
    }
  );
}

//date validation
function dateValidation() {
  var dtToday = new Date();
  var month = dtToday.getMonth();
  var day = dtToday.getDate();
  var year = dtToday.getFullYear();
  if (month < 10) {
    month = "0" + month.toString();
  }
  if (day < 10) {
    day = "0" + day.toString();
  }

  var minDate = year + "-" + month + "-" + day;
  $("#startDate1").attr("min", minDate);
}
// count business days only
function BusinessDate() {
  if ($("#selectDay1").val() == "wday") {
    var d1 = $("#startDate1").val();
    var d2 = $("#endDate1").val();
    getBusinessDatesCount(d1, d2);
  }
}

//panglagay sa table
// function tryLang() {

//     var getTRs = $('tbody').children();
//     var selectedDay = $('#selectDay1').val();

//     for (let x = 0; x < getTRs.length; x++) {
//         var sDate = new Date($($(getTRs[x]).children()[2]).text());
//         var eDate = new Date($($(getTRs[x]).children()[3]).text());
//         $($(getTRs[x]).children()[4]).text(getBusinessDatesCount(sDate, eDate));
//     }
// }

function addLeaveGender() {
  var gender = $(".member:selected").attr("gender");

  $($("#end").nextAll()).remove();

  if (gender == "M") {
    $("#selectLeave1").append(
      `<option value="pleave">Paternity Leave</option>`
    );
  }
  if (gender == "F") {
    $("#selectLeave1").append(
      `<option value="mleave">Maternity Leave</option>`
    );
  }
}

var adGroup = [];
function adminCheck() {
  var empRole = empDetails["empRole"];
  var empId = empDetails["empNum"];
  $.post(
    "ajax/adminCheck.php",
    {
      empId: empId,
      empRole: empRole,
    },
    function (data) {
      adGroup = $.parseJSON(data);
      if (adGroup.length < 1) {
        $("#dashboard").hide();
      }
    }
  );
}
function getMember() {
  $.post(
    "ajax/newMemberShow.php",
    {
      empRole: empDetails["empRole"],
      empNum: empDetails["empNum"],
    },
    function (data) {
      $("#selectEmp").html(data);
    }
  );
}

function remainingLeaves() {
  var empnum = $("#enum").val();

  $.post(
    "ajax/countLeave.php",
    {
      l_eid: empnum,
      counter: counter,
    },
    function (data) {
      $("#remaining").val(data);
    }
  );
}

function setDateFormat(date) {
  DateObj = new Date(date);
  var day = DateObj.getDate();
  var month = DateObj.getMonth() + 1;
  var fullYear = DateObj.getFullYear().toString();
  var setformattedDate = "";
  setformattedDate =
    fullYear + "-" + getDigitToFormat(month) + "-" + getDigitToFormat(day);
  return setformattedDate;
}

function getDigitToFormat(val) {
  if (val < 10) {
    val = "0" + val;
  }

  return val.toString();
}
