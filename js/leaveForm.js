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
        window.location.href = rootFolder + "/welcome"; //if result is 0, redirect to log in page
      } else {
        console.log(empDetails);
        console.log("logged in: employee#" + empDetails["empNum"]); //if result is not 0, store employee number in global variable
        console.log(
          "logged in : firstname" +
            empDetails["empFName"] +
            " " +
            empDetails["empSName"]
        );
        console.log("logged in: employee#" + empDetails["empGroup"]);
        $("#eid").val(empDetails["empNum"]);
        $("#ename").val(empDetails["empFName"] + " " + empDetails["empSName"]);
        
        getApprover();
        showLeave();
        leaveValidation();
        dateValidation();
        addLeaveGender();
        
      }
    },
  });
});

const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

var isloadedLeaveForm = isloadedLeaveForm || "test";
if (isloadedLeaveForm != "load") {
  $(document).on("click", "#btn-apply", function () {
    // console.log("button clicked");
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
    var d, today, month, output, day;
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

    if (duration > 14) {
      $("#p8").text("Maximum leave is 14 days");
      $("#duration").addClass(".border border-danger");
      $("#startDate").addClass(".border border-danger");
      $("#endDate").addClass(".border border-danger");
      errorCheck++;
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
      }
    }
    if (selectedLeave == "eleave") {
      if (fPath == null) {
        $("#pe").text("Please attach a file");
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
    }
    if (selectedLeave == "pleave") {
      if (fPath == null) {
        $("#pe").text("Please attach a file");
        $("#fileUpload").addClass(".border border-danger");
        errorCheck++;
      }
    }

    d = new Date();

    month = d.getMonth()+1;
    day = d.getDate();

    today = day + '/' +
    (month<10 ? '0' : '') + month + '/' +
    (day<10 ? '0' : '') + d.getFullYear();

    output = getBusinessDatesCount(sDate,today);

    if(output<duration){
      $("#duration").addClass(".border border-danger");
      $("#startDate").addClass(".border border-danger");
      $("#endDate").addClass(".border border-danger");
      $("#p8").text("Please select "+duration+" days before your start date");
      errorCheck++;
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

    if (errorCheck > 0) {
      return;
    } else {
      $.ajax({
        url: "ajax/apply.php",
        method: "POST",
        data: fd,
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
          console.log(data);
          VacLeave();
          showLeave();
          SickLeave();
        },
        error: function(){
          alert('Error occured please try again');
        }
      });
    }

    $("#selectLeave,#selectDay,#startDate,#endDate, #reason,#duration").val("");
    $("#p1,#p2,#p3,#p4,#p5,#pe,#p8").text("");
    $("#selectLeave").removeClass(".border border-danger");
    $("#selectDay").removeClass(".border border-danger");
    $("#startDate").removeClass(".border border-danger");
    $("#endDate").removeClass(".border border-danger");
    $("#reason").removeClass(".border border-danger");
    $("#fileUpload").removeClass(".border border-danger");
    $("#fileUpload").hide();
    $("#fileUpload").val("");
    $("#selectSv").removeClass(".border border-danger");
    $("#duration").removeClass(".border border-danger");
  });
  //Clear button
  $(document).on("click", "#btn-clear", function () {
    $("#selectLeave,#selectDay,#startDate,#endDate,#reason,#duration").val("");

    $("#p1,#p2,#p3,#p4,#p5,#pe,#p8").text("");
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
  });

  //Leave type selection
  $(document).on("change", "#selectLeave", function () {
    var selectedLeave = $("#selectLeave").val();
    $("#selectLeave").removeClass(".border border-danger");
    $("#p1").text("");

    if (selectedLeave == "vleave") {
      $("#fileUpload").hide();
    }if (selectedLeave == "lwop") {
      $("#fileUpload").hide();
    }
    if (selectedLeave == 'sleave'){
      $("#fileUpload").show();
    }if (selectedLeave == 'mleave'){
      $("#fileUpload").show();
    }if (selectedLeave == 'pleave'){
      $("#fileUpload").show();
    }
    if (selectedLeave == 'eleave'){
      $("#fileUpload").show();
    }
  });

  //Day Type selection
  $(document).on("change", "#selectDay", function () {
    var selectedDay = $("#selectDay").val();
    $("#selectDay").removeClass(".border border-danger");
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

  $(document).on("click", "#orderByDate", function () {
    $(this).toggleClass("desc");
    showLeave();
  });

  $(document).on("change", "#leave_select", function () {
    showLeave();
  });

  $(document).on("change", "#endDate", function () {
    BusinessDate();
    $("#startDate").removeClass(".border border-danger");
    $("#endDate").removeClass(".border border-danger");
    $("#duration").removeClass(".border border-danger");
    $("#p3,#p4,#p8").text("");
  });

  $(document).on("change", "#startDate", function () {
    var newEnd = $($("#endDate").val($(this).val())).val();
    BusinessDate();
    $("#endDate").attr("min", newEnd);
    $("#startDate").removeClass(".border border-danger");
    $("#endDate").removeClass(".border border-danger");
    $("#duration").removeClass(".border border-danger");
    $("#p3,#p4,#p8").text("");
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
    }

    console.log(dbselLeave);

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

  var getBusinessDatesCount = (startDate, endDate) => {
    let count = 0;
    let curDate = +startDate;
    while (curDate <= +endDate) {
      const dayOfWeek = new Date(curDate).getDay();
      const isWeekend = dayOfWeek === 6 || dayOfWeek === 0;
      if (!isWeekend) {
        count++;
      }
      curDate = curDate + 24 * 60 * 60 * 1000;
    }
    return count;
  };

  //no weekends
  const picker = document.getElementById("startDate");
  const picker1 = document.getElementById("endDate");
  picker.addEventListener("input", function (e) {
    var day = new Date(this.value).getUTCDay();
    if ([6, 0].includes(day)) {
      e.preventDefault();
      this.value = "";
      alert("Weekends not allowed");
    }
  });
  picker1.addEventListener("input", function (e) {
    var day = new Date(this.value).getUTCDay();
    if ([6, 0].includes(day)) {
      e.preventDefault();
      this.value = "";
      alert("Weekends not allowed");
    }
  });
}
isloadedLeaveForm = "load";

//date validation
function dateValidation() {
  var dtToday = new Date();
  var month = dtToday.getMonth();
  var day = dtToday.getDate();
  var endday = dtToday.getDate() + 14;
  var year = dtToday.getFullYear();
  if (month < 10) {
    month = "0" + month.toString();
  }
  if (day < 10) {
    day = "0" + day.toString();
  }

  var minDate = year + "-" + month + "-" + day;
  $("#startDate").attr("min", minDate);
}

function showLeave() {
  var eid = $("#eid").val();
  var selectLeave = $("#leave_select").val(); //////////////////pakipasok sa php for sorting
  var empGroup = empDetails["empGroup"];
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
      case "lwop":
      selectLeave = "lwop";
      break;
  }

  $.post(
    "ajax/showLeave.php",
    {
      eid: eid,
      sort: sort,
      approvers: approvers,
      empGroup: empGroup,
      leave: selectLeave,
    },
    function (data) {
      $("tbody").html(data);
      // tryLang();
    }
  );
}

// count business days only
function BusinessDate() {
  var d1 = new Date($("#startDate").val());
  var d2 = new Date($("#endDate").val());
  var diff = getBusinessDatesCount(d1, d2);

  $("#duration").val(diff);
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

        if (el > max) {
          start = +max; //15
          differ = el - start; //20
          $(".lbl3").addClass("text-danger");
          $(".lbl3")
            .append(`<button class='btn ol-err px-1 py-0 fs-4'><i class='bx bx-error '>
      </i> </button> `);
          $(".ol").append(
            `<span class=" text-danger  text-center  fw-bold mb-0 mt-2 justify-content-center"  role="alert"><p id="info2" class='bg-danger text-light rounded-1 fw-medium m-0'></p></span>  `
          );

          let progress = setInterval(() => {
            if (start < el) {
              secret++;
              progressEnd();
            } else {
              secret--;
              progressEnd();
            }

            function progressEnd() {
              value.textContent = `-${differ}`;

              progressCircular.style.background = `conic-gradient(#e60012 ${
                secret * 51.42857142857143
              }deg, #ffc107 0deg )`;

              if (secret == differ) {
                clearInterval(progress);
                el = "";
              }
            }
          }, 80);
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

              start++;
            }
          }, 80);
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

      if (ml > max) {
        start = +max; //15
        differ = ml - start; //20
        $(".lbl3").addClass("text-danger");
        $(".lbl3")
          .append(`<button class='btn ol-err px-1 py-0 fs-4'><i class='bx bx-error '>
      </i> </button> `);
        $(".ol").append(
          `<span class=" text-danger  text-center  fw-bold mb-0 mt-2 justify-content-center"  role="alert"><p id="info2" class='bg-danger text-light rounded-1 fw-medium m-0'></p></span>  `
        );

        let progress = setInterval(() => {
          if (start < ml) {
            secret++;
            progressEnd();
          } else {
            secret--;
            progressEnd();
          }

          function progressEnd() {
            value.textContent = `-${differ}`;

            progressCircular.style.background = `conic-gradient(#e60012 ${
              secret * 4
            }deg, #e91e63 0deg )`;

            if (secret == differ) {
              clearInterval(progress);
              ml = "";
            }
          }
        }, 50);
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

            start++;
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

      if (pl > max) {
        start = +max; //15
        differ = pl - start; //20
        $(".lbl3").addClass("text-danger");
        $(".lbl3")
          .append(`<button class='btn ol-err px-1 py-0 fs-4'><i class='bx bx-error '>
      </i> </button> `);
        $(".ol").append(
          `<span class=" text-danger  text-center  fw-bold mb-0 mt-2 justify-content-center"  role="alert"><p id="info2" class='bg-danger text-light rounded-1 fw-medium m-0'></p></span>  `
        );

        let progress = setInterval(() => {
          if (start < pl) {
            secret++;
            progressEnd();
          } else {
            secret--;
            progressEnd();
          }

          function progressEnd() {
            value.textContent = `-${differ}`;

            progressCircular.style.background = `conic-gradient(#e60012 ${
              secret * 40
            }deg, #3f51b5 0deg )`;

            if (secret == differ) {
              clearInterval(progress);
              pl = "";
            }
          }
        }, 80);
      } else {
        let progress = setInterval(() => {
          progressEnd();

          function progressEnd() {
            value.textContent = `${start}`;

            progressCircular.style.background = `conic-gradient(#3f51b5 ${
              start * 40
            }deg, #d8d8d8 0deg)`;

            if (start == pl) {
              clearInterval(progress);
              pl = "";
            }

            start++;
          }
        }, 80);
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
    }
  );
  if (booked > max) {
    start = +max; //15
    differ = booked - start; //20
    $(".lbl2").addClass("text-danger");
    $(".lbl2")
      .append(`<button class='btn sl-err px-1 py-0 fs-4'><i class='bx bx-error '>
      </i> </button> `);
    $(".sl").append(
      `<span class=" text-danger  text-center  fw-bold mb-0 mt-2 justify-content-center"  role="alert"><p id="info1" class='bg-danger text-light rounded-1 fw-medium m-0'></p></span>  `
    );

    let progress = setInterval(() => {
      if (start < booked) {
        secret++;
        progressEnd();
      } else {
        secret--;
        progressEnd();
      }

      function progressEnd() {
        value.textContent = `-${differ}`;

        progressCircular.style.background = `conic-gradient(#e60012 ${
          secret * 24
        }deg, #009688 0deg )`;

        if (secret == differ) {
          clearInterval(progress);
          booked = "";
        }
      }
    }, 80);
  } else {
    let progress = setInterval(() => {
      progressEnd();

      function progressEnd() {
        value.textContent = `${start}`;

        progressCircular.style.background = `conic-gradient(rgb(0,150,136) ${
          start * 24
        }deg, #d8d8d8 0deg)`;

        if (start == booked) {
          clearInterval(progress);
          booked = "";
        }
        start++;
      }
    }, 80);
  }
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
      if (taken < 0) {
        // start +=max;//15
        // differ = taken - start;//20
        $(".lbl1").addClass("text-danger");
        $(".lbl1").append(
          ` <button class='btn vl-err px-1 py-0 fs-4'><i class='bx bx-error '></i> </button> `
        );
        $(".vl").append(
          `<span class=" text-danger  text-center  fw-bold mb-0 mt-2 justify-content-center"  role="alert"><p id="info" class='bg-danger text-light rounded-1 fw-medium  m-0'></p></span>  `
        );

        let progress = setInterval(() => {
          progressEnd();

          function progressEnd() {
            value.textContent = `${start}`;

            progressCircular.style.background = `conic-gradient(#e60012 ${
              start * 24
            }deg, #009688 0deg )`;

            if (start == taken) {
              clearInterval(progress);
              taken = "";
            }
            start++;
          }
        }, 80);
      } else {
        let progress = setInterval(() => {
          progressEnd();

          function progressEnd() {
            value.textContent = `${start}`;

            progressCircular.style.background = `conic-gradient(rgb(0,150,136) ${
              start * 24
            }deg, #d8d8d8 0deg )`;

            if (start == taken) {
              clearInterval(progress);
              taken = "";
            }
            start++;
          }
        }, 80);
      }
    }
  );
}

function leaveWOP() {
  var counter = 6;
  let progressCircular = document.querySelector(".remaining");
  let value = document.querySelector(".remain");
  let start = 0;
  var empnum = empDetails["empNum"];
  var lwop = 0;

  
  $.post(
    "ajax/countLeave.php",
    {
      l_eid: empnum,
      counter: counter,
      approvers: approvers,
    },
    function (data) {
      lwop = data;


      let progress = setInterval(() => {
        progressEnd();

        function progressEnd() {
          value.textContent = `${start}`;

          progressCircular.style.background = `conic-gradient(#e77400 ${
            start * 12
          }deg, #d8d8d8 0deg)`;

          if (start == lwop) {
            clearInterval(progress);
            lwop = "";
          }

          start++;
        }
      }, 50);
   }
  );
}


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
      `<option value="mleave">MATERNITY LEAVE</option>`);
  }
}

function getApprover() {
  $.post(
    "ajax/getApprover.php",
    {
      empNum: empDetails["empNum"],
      empGroup: empDetails["empGroup"],
    },
    function (data) {
      approvers = data.trim();
      console.log("ito approvers");
      console.log(approvers);
      VacLeave();
      SickLeave();
    }
  );
}


function tryEL(){

  var empnum = empDetails["empNum"];
  var counter = 3;
  var leavewop = 'lwop';
  $.post(
    "ajax/countLeave.php",
    {
      l_eid: empnum,
      counter: counter,
      approvers: approvers,
    }, function (data){
      if (data == 0){
        $("#selectLeave option[value='eleave']").attr('disabled', true); 
        $("#selectLeave option[value='eleave']").attr('title',
         'You have no remaining leave, please select Leave w/o Pay instead');       
        
        if ($('#selectLeave').find('option[value=' + leavewop + ']').length){
          return;
        }
        else{
            $("#selectLeave").append(`<option value="lwop">Leave without Pay</option>`);
            
        }

        if ($('#dbselLeave').find('option[value=' + leavewop + ']').length){
          return;
        }
        else{
          $("#dbselLeave").append(`<option value="lwop">LEAVE WITHOUT</option>`);
        }

        if ($('#leave_select').find('option[value=' + leavewop + ']').length){
          return;
        }
        else{
          $("#leave_select").append(`<option value="lwop">Leave without Pay</option>`);
        }
        
      }
  });
}
function tryVL(){
  
  var empnum = empDetails["empNum"];
  var leavewop = 'lwop';
  var counter = 2;
  $.post(
    "ajax/countLeave.php",
    {
      l_eid: empnum,
      counter: counter,
      approvers: approvers,
    }, function (data){
      if (data == 0){
        $("#selectLeave option[value='vleave']").attr('disabled', true);
        $("#selectLeave option[value='vleave']").attr('title',
         'You have no remaining leave, please select Leave w/o Pay instead');       
        if ($('#selectLeave').find('option[value=' + leavewop + ']').length){
          return;
        }
        else{
          $("#selectLeave").append(`<option value="lwop">Leave without Pay</option>`);
          
        }
      
        if ($('#dbselLeave').find('option[value=' + leavewop + ']').length){
          return;
        }
        else{
          $("#dbselLeave").append(`<option value="lwop">LEAVE WITHOUT PAY</option>`);
        }

        if ($('#leave_select').find('option[value=' + leavewop + ']').length){
          return;
        }
        else{
          $("#leave_select").append(`<option value="lwop">Leave without Pay</option>`);
        }
    }
  });
}

function trySL(){
  
  var empnum = empDetails["empNum"];
  var leavewop = 'lwop';
  var counter = 1;
  $.post(
    "ajax/countLeave.php",
    {
      l_eid: empnum,
      counter: counter,
      approvers: approvers,
    }, function (data){
      if (data == 0){
        $("#selectLeave option[value='sleave']").attr('disabled', true);
        $("#selectLeave option[value='sleave']").attr('title',
         'You have no remaining leave, please select Leave w/o Pay instead');       
        if ($('#selectLeave').find('option[value=' + leavewop + ']').length){
          return;
        }
        else{
          $("#selectLeave").append(`<option value="lwop">Leave without Pay</option>`);
          
        }
      
        if ($('#dbselLeave').find('option[value=' + leavewop + ']').length){
          return;
        }
        else{
          $("#dbselLeave").append(`<option value="lwop">LEAVE WITHOUT PAY</option>`);
        }

        if ($('#leave_select').find('option[value=' + leavewop + ']').length){
          return;
        }
        else{
          $("#leave_select").append(`<option value="lwop">Leave without Pay</option>`);
        }
    }
  });
}

function tryML(){
  
  var empnum = empDetails["empNum"];
  var leavewop = 'lwop';
  var counter = 4;
  $.post(
    "ajax/countLeave.php",
    {
      l_eid: empnum,
      counter: counter,
      approvers: approvers,
    }, function (data){
      if (data == 0){
        $("#selectLeave option[value='mleave']").attr('disabled', true);
        $("#selectLeave option[value='mleave']").attr('title',
         'You have no remaining leave, please select Leave w/o Pay instead');       
        if ($('#selectLeave').find('option[value=' + leavewop + ']').length){
          return;
        }
        else{
          $("#selectLeave").append(`<option value="lwop">Leave without Pay</option>`);
          
        }
      
        if ($('#dbselLeave').find('option[value=' + leavewop + ']').length){
          return;
        }
        else{
          $("#dbselLeave").append(`<option value="lwop">LEAVE WITHOUT PAY</option>`);
        }

        if ($('#leave_select').find('option[value=' + leavewop + ']').length){
          return;
        }
        else{
          $("#leave_select").append(`<option value="lwop">Leave without Pay</option>`);
        }
    }
  });
}

function tryPL(){
  
  var empnum = empDetails["empNum"];
  var leavewop = 'lwop';
  var counter = 5;
  $.post(
    "ajax/countLeave.php",
    {
      l_eid: empnum,
      counter: counter,
      approvers: approvers,
    }, function (data){
      if (data == 0){
        $("#selectLeave option[value='pleave']").attr('disabled', true);
        $("#selectLeave option[value='pleave']").attr('title', 
        'You have no remaining leave, please select Leave w/o Pay instead');       
        if ($('#selectLeave').find('option[value=' + leavewop + ']').length){
          return;
        }
        else{
          $("#selectLeave").append(`<option value="lwop">Leave without Pay</option>`);
          
        }
      
        if ($('#dbselLeave').find('option[value=' + leavewop + ']').length){
          return;
        }
        else{
          $("#dbselLeave").append(`<option value="lwop">LEAVE WITHOUT PAY</option>`);
        }

        if ($('#leave_select').find('option[value=' + leavewop + ']').length){
          return;
        }
        else{
          $("#leave_select").append(`<option value="lwop">Leave without Pay</option>`);
        }
    }
  });
}

function leaveValidation(){
  tryVL();
  tryEL();
  trySL();
  tryML();
  tryPL();
}

