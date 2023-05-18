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
var approvers = "";
var userLogin = ""; //Initialize employee number login

$(document).ready(function () {
  //event upon loading of whole document

  console.log("js connected");

  $("#fileUpload").hide();
  $("#p6").hide();

  $.ajax({
    url: "Includes/checkLogin.php",
    success: function (data) {
      //ajax to check if user is logged in
      empDetails = $.parseJSON(data);

      if (empDetails.length < 1) {
        window.location.href = rootFolder + "/KDTPortalLogin"; //if result is 0, redirect to log in page
      } else {
        // console.log(empDetails);
        // console.log("logged in: employee#" + empDetails["empNum"]); //if result is not 0, store employee number in global variable
        // console.log(
        //   "logged in : firstname" +
        //     empDetails["empFName"] +
        //     " " +
        //     empDetails["empSName"]
        // );
        // console.log("logged in: group " + empDetails["empGroup"]);
        $("#eid").val(empDetails["empNum"]);
        $("#ename").val(empDetails["empFName"] + " " + empDetails["empSName"]);

        VacLeave();
        SickLeave();
        showLeave();
        // minDate(); //BAGO TO
        addLeaveGender();
        $("#selectDay").prop("disabled", true);
        $("#startDate").prop("disabled", true);
        $("#endDate").prop("disabled", true);
        $("#reason").prop("disabled", true);
        checkContractual();
      }
    },
  });
});

const tooltipTriggerList = document.querySelectorAll(
  '[data-bs-toggle="tooltip"]'
);
const tooltipList = [...tooltipTriggerList].map(
  (tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl)
);

var isloadedLeaveForm = isloadedLeaveForm || "test";
if (isloadedLeaveForm != "load") {
  $(document).on("click", "#btn-apply", function () {
    var spinner = `<div class="spinner-border" role="status">
    <span class="visually-hidden">Loading...</span>
    </div> Please wait..`;

    $(this).attr("disabled", true);
    $("#btn-clear").attr("disabled", true);

    var selectedEmp = $("#ename").val();
    var eid = $("#eid").val();
    var selectedLeave = $("#selectLeave").val();
    var selectedDay = $("#selectDay").val();
    var duration = $("#duration").val();
    var sDate = $("#startDate").val();
    var eDate = $("#endDate").val();
    var reason = $("#reason").val();
    var selSvId = "";
    var fPath = $("#fileUpload")[0].files[0];
    var upload = $("#fileUpload").val();
    var extension = upload.split("/").pop().split(".")[1];
    var shiftSel = $('#selectShift').val();
    var errorCheck = 0;

    if (selectedLeave == null) {
      $("#p1").text("Please select Leave type");
      $("#selectLeave").addClass(".border border-danger");
      errorCheck++;
    }

    if (selectedDay == null) {
      $("#p2").text("Please select Day type");
      $("#selectDay").addClass(".border border-danger");
      errorCheck++;
    }
    if (selectedDay == 'hday') {
      if(shiftSel == null){
        $("#p9").text("Please select Shift type");
        $("#selectShift").addClass(".border border-danger");
        errorCheck++;
      }
    }

    if (sDate == "") {
      $("#p3").text("Please input start date");
      $("#startDate").addClass(".border border-danger");
      errorCheck++;
    }

    if (eDate == "") {
      $("#p4").text("Please input end date");
      $("#endDate").addClass(".border border-danger");
      errorCheck++;
    }

    if (reason == "") {
      $("#p5").text("Please input reason");
      $("#reason").addClass(".border border-danger");
      errorCheck++;
    }
    if (selectedLeave == "sleave") {
      if (fPath == null) {
        $("#pe").text("Please attach a file");
        $("#fileUpload").addClass(".border border-danger");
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
        $("#fileUpload").addClass(".border border-danger");
        errorCheck++;
      }
    }
    if (selectedLeave == "eleave") {
      if (fPath == null) {
        $("#pe").text("Please attach a file");
        $("#fileUpload").addClass(".border border-danger");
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
        $("#fileUpload").addClass(".border border-danger");
        errorCheck++;
      }
    }

    if (selectedLeave == "pleave") {
      if (fPath == null) {
        $("#pe").text("Please attach a file");
        $("#fileUpload").addClass(".border border-danger");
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
        $("#fileUpload").addClass(".border border-danger");
        errorCheck++;
      }
    }
    if (selectedLeave == "ptbleave") {
      if (fPath == null) {
        $("#pe").text("Please attach a file");
        $("#fileUpload").addClass(".border border-danger");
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
        $("#fileUpload").addClass(".border border-danger");
        errorCheck++;
      }
    }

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
    fd.append("shift", shiftSel);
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
        }
      );
      if(conflict!="0"){
        alert(conflict);
        $(this).attr("disabled", false);
        $("#btn-clear").attr("disabled", false);
        return;
      }
    $.ajaxSetup({async: true});
    if (errorCheck > 0) {
      $("#btn-clear").attr("disabled", false);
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
          success: function (data) {
            VacLeave();
            showLeave();
            SickLeave();
            $("#btn-clear").attr("disabled", false);
            $("#btn-apply").attr("disabled", false);
            $("#btn-apply").text('Apply');
            $('#hdSelection').addClass('d-none');
            $("#btn-clear").click();
          }
        });
    }
  });
  //Clear button
  $(document).on("click", "#btn-clear", function () {
    $("#selectLeave,#selectDay,#startDate,#endDate,#reason,#duration,#selectShift").val("");

    $("#p1,#p2,#p3,#p4,#p5,#pe,#p8,#p9").text("");
    $("#selectLeave").removeClass(".border border-danger");
    $("#selectDay").removeClass(".border border-danger");
    $("#startDate").removeClass(".border border-danger");
    $("#endDate").removeClass(".border border-danger");
    $("#fileUpload").hide();
    $("#fileUpload").removeClass(".border border-danger");
    $("#fileUpload").val("");
    $("#reason").removeClass(".border border-danger");
    $("#selectSv").removeClass(".border border-danger");
    $("#duration").removeClass(".border border-danger");
    $("#selectShift").removeClass(".border border-danger");
    $("#selectDay").prop("disabled", true);
    $("#startDate").prop("disabled", true);
    $("#endDate").prop("disabled", true);
    $("#reason").prop("disabled", true);
    $('#hdSelection').addClass('d-none');
  });

  //Leave type selection
  $(document).on("change", "#selectLeave", function () {
    var selectedLeave = $("#selectLeave").val();
    $("#selectLeave").removeClass(".border border-danger");
    $("#p1").text("");
    $("#duration").val(0);
    $("#fileUpload").val("");

    if ($("#selectLeave").val() != null) {
      $("#startDate").val("");
      $("#endDate").val("");

      $("#selectDay").prop("disabled", false);

      $("#selectDay option[value=hday]").attr("disabled", false);

      if (selectedLeave == "vleave") {
        $("#fileUpload").hide();
      }
      if (selectedLeave == "sleave") {
        $("#fileUpload").show();
      }
      if (selectedLeave == "pleave") {
        $("#fileUpload").show();
      }
      if (selectedLeave == "eleave") {
        $("#fileUpload").show();
      }
      if (selectedLeave == "ptbleave") {
        $("#fileUpload").show();
      }

      if (selectedLeave == "mleave") {
        $("#endDate").prop("disabled", true);
        $("#selectDay option[value=hday]").attr("disabled", true);
        $("#fileUpload").hide();
      }
    }
  });

  //Day Type selection
  $(document).on("change", "#selectDay", function () {
    var selectedDay = $("#selectDay").val();
    $("#selectDay").removeClass(".border border-danger");
    $("#p2").text("");
    $('#hdSelection').addClass('d-none');

    if ($("#selectDay").val() != null) {
      $("#startDate").val("");
      $("#endDate").val("");

      $("#startDate").prop("disabled", false);

      if (selectedDay == "wday") {
        $("#endgroup,#p4").show();
        $(".startgroup").removeClass("col-12").addClass("col-6");
        $("#p3").removeClass("col-12").addClass("col-6");
      } else if (selectedDay == "hday") {
        $("#endgroup,#p4").hide();
        $(".startgroup").removeClass("col-6").addClass("col-12");
        $("#p3").removeClass("col-6").addClass("col-12");
        $("#duration").val(0.5);
        $('#hdSelection').removeClass('d-none'); 
      }
      BusinessDate();
    }
  });

  $(document).on("click", "#orderByDate", function () {
    $(this).toggleClass("desc");
    showLeave();
  });

  $(document).on("change", "#leave_select", function () {
    showLeave();
  });

  $(document).on("change", "#endDate", function () {
    $("#reason").attr("disabled", false);
    BusinessDate();
    $("#startDate").removeClass(".border border-danger");
    $("#endDate").removeClass(".border border-danger");
    $("#duration").removeClass(".border border-danger");
    $("#p3,#p4,#p8").text("");
    dateValidation(this); //BAGO RIN TO
  });

  // $(document).on("change", "#startDate", function () {
  //   var newEnd = $($("#endDate").val($(this).val())).val();
  //   BusinessDate();
  //   $("#endDate").attr("min", newEnd);
  //   $("#startDate").removeClass(".border border-danger");
  //   $("#endDate").removeClass(".border border-danger");
  //   $("#duration").removeClass(".border border-danger");
  //   $("#p3,#p4,#p8").text("");
  //   dateValidation(this);//BAGO RIN TO
  // });

  $(document).on("change", "#startDate", function () {
    var newEnd = $($("#endDate").val($(this).val())).val();

    $("#reason").attr("disabled", false);
    $("#endDate").prop("disabled", false);

    if ($("#selectLeave").val() == "mleave") {
      $("#endDate").prop("disabled", true);
      $("#duration").val(105);

      var mlEnd = 105;
      var sdate = $(this).val();
      var modifydate = new Date(setDateFormat(sdate));
      var NewDate = modifydate.setDate(modifydate.getDate() + mlEnd - 1);
      if (NewDate != "Invalid Date") {
        $("#endDate").val(setDateFormat(NewDate));
      }
    } else {
      BusinessDate();
      $("#endDate").attr("min", newEnd);

      //BAGO RIN TO
    }

    $("#startDate").removeClass(".border border-danger");
    $("#endDate").removeClass(".border border-danger");
    $("#duration").removeClass(".border border-danger");
    $("#p3,#p4,#p8").text("");
    dateValidation(this);
  });

  $(document).on("change", "#dbselLeave", function () {
    var dbselLeave = $(this).val();
    if (dbselLeave == "eleave") {
      EmergencyLeave();
    } else if (dbselLeave == "mleave") {
      MaternityLeave();
    } else if (dbselLeave == "pleave") {
      PaternityLeave();
    } else if (dbselLeave == "lwop") {
      leaveWOP();
    } else if (dbselLeave == "ptbleave") {
      PTBLeave();
    }
    $(".warn2").addClass("d-none");
  });

  $(document).on("keypress", "#reason", function () {
    $("#reason").removeClass(".border border-danger");
    $("#p5").text("");
  });

  $(document)
    .on("mouseenter", ".vl-err", function () {
      $("#info").text("You have exceeded your maximum leaves!");
    })
    .on("mouseleave", ".vl-err", function () {
      $("#info").text("");
    });
  $(document)
    .on("mouseenter", ".sl-err", function () {
      $("#info1").text("You have exceeded your maximum leaves!");
    })
    .on("mouseleave", ".sl-err", function () {
      $("#info1").text("");
    });
  $(document)
    .on("mouseenter", ".ol-err", function () {
      $("#info2").text("You have exceeded your maximum leaves!");
    })
    .on("mouseleave", ".ol-err", function () {
      $("#info2").text("");
    });
  $(document).on("click", ".badge", function () {
    $("#statusModal").modal("show");
    var inpID = $(this).attr("data-sid");
    var empID = empDetails["empNum"];
    $.post(
      "ajax/leaveFormModalStatus.php",
      {
        inpID: inpID,
        empID: empID,
      },
      function (data) {
        $("#lfModalStatus").html(data);
      }
    );
  });
  $(document).on("change","#filterDate1", function(){
    showLeave();
  });

  $(document).on("click", "#fileUpload", function () {
    $("#pe").text("");
    $("#fileUpload").removeClass(".border border-danger");
  });

  $(document).on('change', '#selectShift', function () {
    $("#p9").text("");
    $("#selectShift").removeClass(".border border-danger");
  });

  // var getBusinessDatesCount = (startDate, endDate) => {
  //   let count = 0;
  //   let curDate = +startDate;
  //   while (curDate <= +endDate) {
  //     const dayOfWeek = new Date(curDate).getDay();
  //     const isWeekend = dayOfWeek === 6 || dayOfWeek === 0;
  //     if (!isWeekend) {
  //       count++;
  //     }
  //     curDate = curDate + 24 * 60 * 60 * 1000;
  //     console.log(curDate)
  //   }
  //   return count;
  // };

  function getBusinessDatesCount(startDate, endDate) {
    $.post(
      "ajax/countDuration.php",
      {
        dtStart: startDate,
        dtEnd: endDate,
      },
      function (data) {
        $("#duration").val(data);
      }
    );
  }

  //no weekends
  // const picker = document.getElementById("startDate");
  // const picker1 = document.getElementById("endDate");
  // picker.addEventListener("input", function (e) {
  //   var day = new Date(this.value).getUTCDay();
  //   if ([6, 0].includes(day)) {
  //     e.preventDefault();
  //     this.value = "";
  //     alert("Weekends not allowed");
  //   }
  // });
  // picker1.addEventListener("input", function (e) {
  //   var day = new Date(this.value).getUTCDay();
  //   if ([6, 0].includes(day)) {
  //     e.preventDefault();
  //     this.value = "";
  //     alert("Weekends not allowed");
  //   }
  // });
}
isloadedLeaveForm = "load";

//date validation
function minDate() {
  // var dtToday = new Date();
  // var month = dtToday.getMonth();
  // var day = dtToday.getDate();
  // var endday = dtToday.getDate() + 14;
  // var year = dtToday.getFullYear();
  // if (month < 10) {
  //   month = "0" + month.toString();
  // }
  // if (day < 10) {
  //   day = "0" + day.toString();
  // }

  // var minDate = year + "-" + month + "-" + day;
  $.ajax({
    url: "ajax/minDate.php",
    success: function (data) {
      $("#startDate").attr("min", data.trim());
    },
  });
  // $("#startDate").attr("min", minDate);
}
function dateValidation(iVal) {
  var dtSel = $(iVal).val();
  $.post(
    "ajax/dateValidation.php",
    {
      dtSel: dtSel,
    },
    function (data) {
      var isWorkDay = $.parseJSON(data);

      if (!isWorkDay) {
        alert("Weekends/Holidays not allowed");
        $(iVal).val("");
        if ($(iVal).attr("id") == "startDate") {
          $("#endDate").val("");
        }
      }
    }
  );
}
function showLeave() {
  var eid = $("#eid").val();
  var selectLeave = $("#leave_select").val();
  var empGroup = empDetails["empGroup"];
  var datefil = $("#filterDate1").val();
  if ($("#orderByDate").hasClass("desc")) {
    sort = 0;
  } else {
    sort = 1;
  }

  switch (selectLeave) {
    case "vacation":
      selectLeave = "vleave";
      break;
    case "sick":
      selectLeave = "sleave";
      break;
    case "emergency":
      selectLeave = "eleave";
      break;
    case "mleave":
      selectLeave = "mleave";
      break;
    case "pleave":
      selectLeave = "pleave";
      break;
    case "ptb":
      selectLeave = "ptbleave";
      break;
  }

  $.post(
    "ajax/newShowLeave.php",
    {
      eid: eid,
      sort: sort,
      empRole:empDetails['empRole'],
      empGroup: empGroup,
      leave: selectLeave,
      datefil:datefil
    },
    function (data) {
      $("tbody").html(data);
      // VacLeave();
      // SickLeave();
      // tryLang();
    }
  );
}

// count business days only
function BusinessDate() {
  if ($("#selectDay").val() == "wday") {
    var d1 = $("#startDate").val();
    var d2 = $("#endDate").val();
    getBusinessDatesCount(d1, d2);
  }
}

//panglagay sa table
// function tryLang() {

//   var getTRs = $('tbody').children();
//   var selectedDay = $('#selectDay').val();

//   for (let x = 0; x < getTRs.length; x++) {
//     var sDate = new Date($($(getTRs[x]).children()[2]).text());
//     var eDate = new Date($($(getTRs[x]).children()[3]).text());
//     $($(getTRs[x]).children()[4]).text(getBusinessDatesCount(sDate, eDate));
//   }
// }

function EmergencyLeave() {
  var counter = 3;
  let progressCircular = document.querySelector(".remaining");
  let value = document.querySelector(".remain");
  let start = 0;
  var empnum = empDetails["empNum"];
  var max = 7;
  var differ = 0;
  var secret = 0;
  var el = 0;

  $.post(
    "ajax/countLeave.php",
    {
      l_eid: empnum,
      counter: counter,
      approvers: approvers,
    },
    function (data) {
      el = data;

      if (el == 0) {
        // start = +max; //15
        // differ = ml - start; //20
        $(".warn2").removeClass("d-none");
        progressCircular.style.background = `conic-gradient(#e60012 ${
          secret * 24
        }deg, #dc3545 0deg )`;

        value.textContent = "0";
      } else {
        let progress = setInterval(() => {
          progressEnd();

          function progressEnd() {
            value.textContent = `${start}`;

            progressCircular.style.background = `conic-gradient(#ffc107 ${
              start * 51.42857142857143
            }deg, #d8d8d8 0deg)`;

            if (start == el) {
              clearInterval(progress);
              el = "";
            }

            start += 0.125;
          }
        }, 10);
      }
    }
  );
}

function MaternityLeave() {
  var counter = 4;
  let progressCircular = document.querySelector(".remaining");
  let value = document.querySelector(".remain");
  let start = 0;
  var empnum = empDetails["empNum"];
  var max = 90;
  var differ = 0;
  var secret = 0;
  var ml = 0;

  $.post(
    "ajax/countLeave.php",
    {
      l_eid: empnum,
      counter: counter,
      approvers: approvers,
    },
    function (data) {
      ml = data;

      if (ml == 0) {
        // start = +max; //15
        // differ = ml - start; //20
        $(".warn2").removeClass("d-none");
        progressCircular.style.background = `conic-gradient(#e60012 ${
          secret * 24
        }deg, #dc3545 0deg )`;

        value.textContent = "0";
        // let progress = setInterval(() => {
        //   if (start < ml) {
        //     secret++;
        //     progressEnd();
        //   } else {
        //     secret--;
        //     progressEnd();
        //   }

        //   function progressEnd() {
        //     value.textContent = `-${differ}`;

        //     progressCircular.style.background = `conic-gradient(#e60012 ${
        //       secret * 4
        //     }deg, #e91e63 0deg )`;

        //     if (secret == differ) {
        //       clearInterval(progress);
        //       ml = "";
        //     }
        //   }
        // }, 50);
      } else {
        let progress = setInterval(() => {
          progressEnd();

          function progressEnd() {
            value.textContent = `${start}`;

            progressCircular.style.background = `conic-gradient(#e91e63 ${
              start * 4
            }deg, #d8d8d8 0deg)`;

            if (start == ml) {
              clearInterval(progress);
              ml = "";
            }

            start += 0.125;
          }
        }, 10);
      }
    }
  );
}

function PaternityLeave() {
  var counter = 5;
  let progressCircular = document.querySelector(".remaining");
  let value = document.querySelector(".remain");
  let start = 0;
  var empnum = empDetails["empNum"];
  var max = 9;
  var differ = 0;
  var secret = 0;
  var pl = 0;

  $.post(
    "ajax/countLeave.php",
    {
      l_eid: empnum,
      counter: counter,
      approvers: approvers,
    },
    function (data) {
      pl = data;

      if (pl == 0) {
        $(".warn2").removeClass("d-none");

        progressCircular.style.background = `conic-gradient(#e60012 ${
          secret * 24
        }deg, #dc3545 0deg )`;

        value.textContent = "0";
        // let progress = setInterval(() => {
        //   if (start < pl) {
        //     secret++;
        //     progressEnd();
        //   } else {
        //     secret--;
        //     progressEnd();
        //   }

        //   function progressEnd() {
        //     value.textContent = `-${differ}`;

        //     progressCircular.style.background = `conic-gradient(#e60012 ${
        //       secret * 40
        //     }deg, #3f51b5 0deg )`;

        //     if (secret == differ) {
        //       clearInterval(progress);
        //       pl = "";
        //     }
        //   }
        // }, 80);
      } else {
        let progress = setInterval(() => {
          progressEnd();

          function progressEnd() {
            value.textContent = `${start}`;

            progressCircular.style.background = `conic-gradient(#3f51b5 ${
              start * 51
            }deg, #d8d8d8 0deg)`;

            if (start == pl) {
              clearInterval(progress);
              pl = "";
            }

            start += 0.125;
          }
        }, 10);
      }
    }
  );
}
function PTBLeave() {
  var counter = 6;
  let progressCircular = document.querySelector(".remaining");
  let value = document.querySelector(".remain");
  let start = 0;
  var empnum = empDetails["empNum"];
  var max = 90;
  var differ = 0;
  var secret = 0;
  var ml = 0;

  $.post(
    "ajax/countLeave.php",
    {
      l_eid: empnum,
      counter: counter,
      approvers: approvers,
    },
    function (data) {
      ml = data;

      if (ml == 0) {
        // start = +max; //15
        // differ = ml - start; //20
        $(".warn2").removeClass("d-none");
        progressCircular.style.background = `conic-gradient(#e60012 ${
          secret * 24
        }deg, #dc3545 0deg )`;

        value.textContent = "0";
      } else {
        let progress = setInterval(() => {
          progressEnd();

          function progressEnd() {
            value.textContent = `${start}`;

            progressCircular.style.background = `conic-gradient(#009000 ${
              start * 2
            }deg, #d8d8d8 0deg)`;

            if (start == ml) {
              clearInterval(progress);
              ml = "";
            }

            start += 0.125;
          }
        }, 1);
      }
    }
  );
}

var booked = "";
function SickLeave() {
  let progressCircular = document.querySelector(".booked");
  let value = document.querySelector(".book");
  let start = 0;
  var counter = 1;
  var empnum = empDetails["empNum"];
  var max = 15;
  var differ = 0;
  var secret = 0;
  var booked;

  $.post(
    "ajax/countLeave.php",
    {
      l_eid: empnum,
      counter: counter,
      approvers: approvers,
    },
    function (data) {
      booked = data;

      if (booked == 0) {
        $(".warn1").removeClass("d-none");

        progressCircular.style.background = `conic-gradient(#e60012 ${
          secret * 24
        }deg, #dc3545 0deg )`;

        value.textContent = "0";
      } else {
        let progress = setInterval(() => {
          progressEnd();

          function progressEnd() {
            value.textContent = `${start}`;

            progressCircular.style.background = `conic-gradient(rgb(0,150,136) ${
              start * 12
            }deg, #d8d8d8 0deg)`;

            if (start == booked) {
              clearInterval(progress);
              booked = "";
            }
            start += 0.125;
          }
        }, 10);
      }
    }
  );
  // if (booked > max) {
  //   start = +max; //15
  //   differ = booked - start; //20
  //   $(".lbl2").addClass("text-danger");
  //   $(".lbl2")
  //     .append(`<button class='btn sl-err px-1 py-0 fs-4'><i class='bx bx-error '>
  //     </i> </button> `);
  //   $(".sl").append(
  //     `<span class=" text-danger  text-center  fw-bold mb-0 mt-2 justify-content-center"  role="alert"><p id="info1" class='bg-danger text-light rounded-1 fw-medium m-0'></p></span>  `
  //   );

  //   let progress = setInterval(() => {
  //     if (start < booked) {
  //       secret++;
  //       progressEnd();
  //     } else {
  //       secret--;
  //       progressEnd();
  //     }

  //     function progressEnd() {
  //       value.textContent = `-${differ}`;

  //       progressCircular.style.background = `conic-gradient(#e60012 ${
  //         secret * 24
  //       }deg, #009688 0deg )`;

  //       if (secret == differ) {
  //         clearInterval(progress);
  //         booked = "";
  //       }
  //     }
  //   }, 80);
  // }
}

function VacLeave() {
  let progressCircular = document.querySelector(".taken");
  let value = document.querySelector(".take");
  let start = 0;
  var empnum = empDetails["empNum"];
  var counter = 2;

  var taken;

  $.post(
    "ajax/countLeave.php",
    {
      l_eid: empnum,
      counter: counter,
      approvers: approvers,
    },
    function (data) {
      taken = data;
      if (taken == 0) {
        $(".warn").removeClass("d-none");

        progressCircular.style.background = `conic-gradient(#e60012 ${
          start * 24
        }deg, #dc3545 0deg )`;

        value.textContent = "0";

        // start +=max;//15
        // differ = taken - start;//20
        // $(".lbl1").addClass("text-danger");
        // $(".lbl1").append(
        //   ` <button class='btn vl-err px-1 py-0 fs-4'><i class='bx bx-error '></i> </button> `
        // );
        // $(".vl").append(
        //   `<span class=" text-danger  text-center  fw-bold mb-0 mt-2 justify-content-center"  role="alert"><p id="info" class='bg-danger text-light rounded-1 fw-medium  m-0'></p></span>  `
        // );

        // let progress = setInterval(() => {
        //   progressEnd();

        //   function progressEnd() {
        //     value.textContent = `${start}`;

        //     progressCircular.style.background = `conic-gradient(#e60012 ${
        //       start * 24
        //     }deg, #009688 0deg )`;

        //     if (start == taken) {
        //       clearInterval(progress);
        //       taken = "";
        //     }
        //     start++;
        //   }
        // }, 80);
      } else {
        let progress = setInterval(() => {
          progressEnd();

          function progressEnd() {
            value.textContent = `${start}`;

            progressCircular.style.background = `conic-gradient(rgb(0,150,136) ${
              start * 12
            }deg, #d8d8d8 0deg )`;

            if (start == taken) {
              clearInterval(progress);
              taken = "";
            }
            start += 0.125;
          }
        }, 10);
      }
    }
  );
}

// function leaveWOP() {
//   var counter = 6;
//   let progressCircular = document.querySelector(".remaining");
//   let value = document.querySelector(".remain");
//   let start = 0;
//   var empnum = empDetails["empNum"];
//   var lwop = 0;

//   $.post(
//     "ajax/countLeave.php",
//     {
//       l_eid: empnum,
//       counter: counter,
//       approvers: approvers,
//     },
//     function (data) {
//       lwop = data;

//       let progress = setInterval(() => {
//         progressEnd();

//         function progressEnd() {
//           value.textContent = `${start}`;

//           progressCircular.style.background = `conic-gradient(#e77400 ${
//             start * 12
//           }deg, #d8d8d8 0deg)`;

//           if (start == lwop) {
//             clearInterval(progress);
//             lwop = "";
//           }

//           start++;
//         }
//       }, 50);
//    }
//   );
// }

function addLeaveGender() {
  $($("#end").nextAll()).remove();
  $($("#end1").nextAll()).remove();
  $($("#end2").nextAll()).remove();

  if (empDetails["empGender"] == "M") {
    $("#selectLeave").append(`<option value="pleave">Paternity Leave</option>`);
    $("#leave_select").append(
      `<option value="pleave">PATERNITY LEAVE</option>`
    );
    $("#dbselLeave").append(`<option value="pleave">PATERNITY LEAVE</option>`);
  }
  if (empDetails["empGender"] == "F") {
    $("#selectLeave").append(`<option value="mleave">Maternity Leave</option>`);
    $("#dbselLeave").append(`<option value="mleave">MATERNITY LEAVE</option>`);
    $("#leave_select").append(
      `<option value="mleave">MATERNITY LEAVE</option>`
    );
  }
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
function checkContractual(){
  var ctrls=['20001','20002'];
  if(ctrls.includes(empDetails['empNum'])){
    $("select option[value*='sleave']").prop('disabled',true);
    $("select option[value*='eleave']").prop('disabled',true);
    $("select option[value*='pleave']").prop('disabled',true);
    $("select option[value*='mleave']").prop('disabled',true);
    $("select option[value*='ptbleave']").prop('disabled',true);
  }
}
