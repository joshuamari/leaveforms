var card;
var idGlobal;
var stat;
var id_attachment;

$(document).ready(function () {
  $.ajax({
    url: "Includes/checkLogin.php",
    success: function (data) {
      //ajax to check if user is logged in
      empDetails = $.parseJSON(data);

      if (empDetails.length < 1) {
        window.location.href = rootFolder + "/KDTPortalLogin"; //if result is 0, redirect to log in page
      } else {
        // console.log(empDetails);
        // console.log("logged in: employee#" + empDetails["empRole"]);
        // console.log("logged in: employee#" + empDetails["empNum"]); //if result is not 0, store employee number in global variable
        // console.log(
        //   "logged in : firstname" +
        //     empDetails["empFName"] +
        //     " " +
        //     empDetails["empSName"]
        // );
        $("#eid").val(empDetails["empNum"]);
        $("#ename").val(empDetails["empFName"] + " " + empDetails["empSName"]);

        card = "pending";
        $(".pending").addClass("active");
        getData();
        leaveToday();
        countDashboard();
        adminCheck();
      }
    },
  });
});

var tooltipTriggerList = [].slice.call(
  document.querySelectorAll('[data-bs-toggle="tooltip"]')
);
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
  return new bootstrap.Tooltip(tooltipTriggerEl);
});

var isloaded = isloaded || "test";
if (isloaded != "load") {
  $(document).on("click", ".view-btn", function () {
    var empRole = empDetails["empRole"];
    var empId = empDetails["empNum"];
    var id = $(this).attr("data-sid");

    $.post(
      "ajax/view.php",
      {
        empId: empId,
        sid: id,
      },
      function (data) {
        $(".modal-body-view").html(data);
        getData();
        leaveToday();
        countDashboard();
      }
    );
  });

  $(document).on("click", ".accept-btn", function () {
    stat = "1";

    idGlobal = $(this).attr("data-sid");
  });

  $(document).on("click", ".accept-confirm", function () {
    var empId = empDetails["empNum"];
    $.post(
      "ajax/newStatus.php",
      {
        empId: empId,
        sid: idGlobal,
        stat: stat,
      },
      function (data) {
        getData();
        leaveToday();
        countDashboard();

        $(".btn-close").click();
        $("#closeview").click();
      }
    );
  });
  $(document).on("click", ".reject-btn", function () {
    stat = "0";
    idGlobal = $(this).attr("data-sid");
    // console.log("pinindto")
  });
  $(document).on("click", ".reject-confirm", function () {
    //BAGO DITOOOOOOOOOOOOOOOOOOOOO
    var spinner = `<div class="spinner-border" role="status" style="height:12px;width:12px;">
    <span class="visually-hidden">Loading...</span>
    </div> Please wait..`;
    $(this).attr("disabled", true);
    $("#cancel-reject").attr("disabled", true);
    var empId = empDetails["empNum"];
    var rejectReason = $("#rejectReasondashboard").val();
    var errorCheck = 0;

    if (rejectReason == "" || Number.isInteger(parseFloat(rejectReason))) {
      $("#p5").text("Please input valid reason");
      $("#rejectReasondashboard").addClass(".border border-danger");
      errorCheck++;
    }

    var dat = new FormData();
    dat.append("empId", empId);
    dat.append("sid", idGlobal);
    dat.append("rejectReason", rejectReason);
    dat.append("stat", stat);

    if (errorCheck > 0) {
      $(this).attr("disabled", false);
      $("#cancel-reject").attr("disabled", false);
      return;
    } else {
      $(this).html(spinner);
      $.ajax({
        url: "ajax/newStatus.php",
        method: "POST",
        data: dat,
        contentType: false,
        cache: false,
        processData: false,
      }).done((Response) => {
        $(this).text("Apply");
        getData();
        leaveToday();
        countDashboard();
        $("#rejectReasondashboard").val("");
        $(this).attr("disabled", false);
        $("#cancel-reject").attr("disabled", false);

        $(".btn-close").click();
        $("#closeview").click();
      });
    }
  });

  $(document).on("click", "#rejectReasondashboard", function () {
    $("#p5").text("");
    $("#rejectReasondashboard").removeClass(".border border-danger");
  });

  $(document).on("click", "#cancel-reject", function () {
    $("#p5").text("");
    $("#rejectReasondashboard").removeClass(".border border-danger");
  });

  $(document).on("click", "#cancel-reject1", function () {
    $("#p5").text("");
    $("#rejectReasondashboard").removeClass(".border border-danger");
  });

  $(document).on("click", "#c-pending", function () {
    $(".pending").addClass("active");
    $(".accepted").removeClass("active");
    $(".rejected").removeClass("active");
    $(".all").removeClass("active");
    card = "pending";

    getData();
  });

  $(document).on("click", "#c-accepted", function () {
    $(".pending").removeClass("active");
    $(".accepted").addClass("active");
    $(".rejected").removeClass("active");
    $(".all").removeClass("active");
    card = "accepted";

    getData();
  });

  $(document).on("click", "#c-rejected", function () {
    $(".pending").removeClass("active");
    $(".accepted").removeClass("active");
    $(".rejected").addClass("active");
    $(".all").removeClass("active");
    card = "rejected";

    getData();
  });

  $(document).on("click", "#c-all", function () {
    $(".pending").removeClass("active");
    $(".accepted").removeClass("active");
    $(".rejected").removeClass("active");
    $(".all").addClass("active");
    card = "all";
    getData();
  });

  $(document).on("change", "#leave_select", function () {
    getData();
  });

  $(document).on("change", "#filterDate", function () {
    var val = $(this).val();
    $(".mobtn").html(`
       <i class="bx bx-calendar" style="color: #009688"></i>
       <span class="fw-semibold" id="monthLabel" style="white-space: nowrap;">${changeToMonthName(
         val
       )}</span>
       <i class="bx bx-x text-[18px] ms-2 removeMonthBtn" role="button" title="remove"  style="color: #85888b; z-index:100;"></i>
      `);
    $(".mobtn").css("background-color", "#f3f2f2 ");
    getData();
    countDashboard();
  });
  $(document).on("click", ".removeMonthBtn", function () {
    $(".mobtn").html(`
      <i class="bx bx-calendar" style="color: #85888b"></i>
      <span
        class=""
        id="monthLabel"
        style="white-space: nowrap; color: #85888b"
        >Requested Month</span
      >
      <i
        class="bx bx-chevron-down text-[18px] ms-2"
        style="color: #85888b"
      ></i>
     `);
    $(".mobtn").css("background-color", "transparent ");
    $("#filterDate").val(0);
    getData();
  });

  $(document).on("click", "#view-attachment", function () {
    var getBody = $(this).parents()[2];
    id_attachment = $(getBody).attr("data-sid");
    var ext = "";
    $.post(
      "ajax/viewAttachment.php",
      {
        sid: id_attachment,
      },
      function (data) {
        // $("#loaded-attachment").attr("src", data);
        ext = data.trim().split(".")[1];
        switch (ext) {
          case "pdf":
            window.open(data);
            break;
          default:
            $("#attachment").modal("show");
            $("#viewModal").modal("hide");
            $("#loaded-attachment").attr("src", data);
            break;
        }
      }
    );
  });

  // $(document).on("click", "#view-attachment", function () {

  //   $("#attachment").modal("show");
  //   $("#viewModal").modal("hide");
  //   $("#loaded-attachment").attr("src", "");

  //   var getBody = $(this).parents()[2];
  //   id_attachment = $(getBody).attr("data-sid");

  //   $.post(
  //     "ajax/viewAttachment.php",
  //     {
  //       sid: id_attachment,
  //     },
  //     function (data) {

  //       samArr = ['Uploads/488/asim.png', 'Uploads/488/image_DA.png'];
  //       dlength = samArr.length;

  //       for(var i=0; i<dlength; i++){
  //         $("#btnPrv").prop('disabled', false);
  //         $("#btnNxt").prop('disabled', false);
  //         if(dlength > 1){
  //           $("#btnPrv").removeClass("d-none");
  //           $("#btnNxt").removeClass("d-none");
  //           var imgidx = i;
  //           var next = imgidx++;
  //           var prev = imgidx--;

  //           $("#loaded-attachment").attr("src", samArr[0]);
  //           $("#btnPrv").prop('disabled', true);

  //           btnPrv.addEventListener("click", () => {
  //             $("#loaded-attachment").attr("src", samArr[prev]);
  //             if(prev < dlength){
  //               $("#btnPrv").prop('disabled', true);
  //               $("#btnNxt").prop('disabled', false);
  //             }
  //             prev--;
  //             next = prev+2;
  //           });
  //           btnNxt.addEventListener("click", () => {
  //           $("#loaded-attachment").attr("src", samArr[next]);
  //           if(next = dlength){
  //             $("#btnNxt").prop('disabled', true);
  //             $("#btnPrv").prop('disabled', false);
  //           }
  //           next++;
  //           prev = next-2;

  //         });

  //         }
  //         if(dlength==1){
  //           $("#loaded-attachment").attr("src", samArr[0]);
  //           $("#btnPrv").addClass("d-none");
  //           $("#btnNxt").addClass("d-none");
  //         }
  //       }
  //     }
  //   );
  // });

  $(document).on("click", "#backToview", function () {
    $("#attachment").modal("hide");
    $("#viewModal").modal("show");
  });

  // $(document).on("click", "#orderByDateD", function () {
  //   $(this).toggleClass("desc");
  //   getData();
  // });
  $(document).on("click", "#orderByDateStart", function () {
    $(this).toggleClass("desc");
    getData();
  });

  $(document).on("search", "#searchbar", function () {
    getData();
  });
  $(document).on("keyup", "#searchbar", function () {
    getData();
  });
  $(document).on("keypress", "#searchbar", function (e) {
    //searchbox validation
    var key = e.keyCode;

    if (
      !(
        (key >= 65 && key <= 90) || //uppercase letters
        (key >= 97 && key <= 122)
      ) && //lowercase letters
      key != 8 &&
      key != 32 &&
      key != 46
    ) {
      //backspace, space, period
      e.preventDefault();
    }
    //one decimal only
    if (e.which == 46) {
      if ($(this).val().indexOf(".") != -1) {
        return false;
      }
    }
  });
}
isloaded = "load";
function changeToMonthName(val) {
  console.log(val);
  var given = val.split("-");
  var month = parseInt(given[1], 10) - 1;
  var year = given[0];
  return monthNames[month] + " " + year;
}
function getData() {
  var search = $("#searchbar").val();
  var selectLeave = $("#leave_select").val();
  var dateFilter = $("#filterDate").val();
  var eNum = empDetails["empNum"];
  var empRole = empDetails["empRole"];
  if ($("#orderByDateStart").hasClass("desc")) {
    sort1 = 0;
  } else {
    sort1 = 1;
  }

  if (selectLeave == "vacation") {
    selectLeave = "vleave";
  }
  if (selectLeave == "sick") {
    selectLeave = "sleave";
  }
  if (selectLeave == "emergency") {
    selectLeave = "eleave";
  }
  if (selectLeave == "maternity") {
    selectLeave = "mleave";
  }
  if (selectLeave == "paternity") {
    selectLeave = "pleave";
  }
  if (selectLeave == "ptb") {
    selectLeave = "ptbleave";
  }
  if (selectLeave == "long") {
    selectLeave = "lleave";
  }
  $.post(
    "ajax/newDashboard.php",
    {
      empRole: empRole,
      leave: selectLeave,
      card: card,
      dateF: dateFilter,
      sort1: sort1,
      eNum: eNum,
      search: search,
    },
    function (data) {
      // console.log(data)
      $(".leaveApp-body").html(data);
    }
  );
}

function leaveToday() {
  var eNum = empDetails["empNum"];
  $.post(
    "ajax/whosleave.php",
    {
      viewMode: 0,
      empRole: empDetails["empRole"],
      eNum: eNum,
    },
    function (data) {
      // console.log(data);
      $(".leavetoday").html(data);
    }
  );
}
function countPending() {
  var eNum = empDetails["empNum"];
  var empRole = empDetails["empRole"];
  var top = "2";
  var dateFilter = $("#filterDate").val();
  $.post(
    "ajax/newCountDashboard.php",
    {
      top: top,
      empRole: empRole,
      eNum: eNum,
      dateF: dateFilter,
    },
    function (data) {
      $(".card-title-pending").html(data);
      $("#notif-dashboard").text(data);
    }
  );
}
function countAccepted() {
  var eNum = empDetails["empNum"];
  var empRole = empDetails["empRole"];
  var dateFilter = $("#filterDate").val();
  var top = "1";
  $.post(
    "ajax/newCountDashboard.php",
    {
      top: top,
      empRole: empRole,
      eNum: eNum,
      dateF: dateFilter,
    },
    function (data) {
      $(".card-title-accepted").html(data);
    }
  );
}
function countRejected() {
  var eNum = empDetails["empNum"];
  var empRole = empDetails["empRole"];
  var top = "0";
  var dateFilter = $("#filterDate").val();
  $.post(
    "ajax/newCountDashboard.php",
    {
      top: top,
      empRole: empRole,
      eNum: eNum,
      dateF: dateFilter,
    },
    function (data) {
      $(".card-title-rejected").html(data);
    }
  );
}
function countAll() {
  var eNum = empDetails["empNum"];
  var empRole = empDetails["empRole"];
  var top = "3";
  var dateFilter = $("#filterDate").val();
  $.post(
    "ajax/newCountDashboard.php",
    {
      top: top,
      empRole: empRole,
      eNum: eNum,
      dateF: dateFilter,
    },
    function (data) {
      $(".card-title-all").html(data);
    }
  );
}
function countDashboard() {
  countAccepted();
  countPending();
  countRejected();
  countAll();
}
var adGroup = [];
function adminCheck() {
  var empId = empDetails["empNum"];

  $.post(
    "ajax/adminCheck.php",
    {
      empId: empId,
    },
    function (data) {
      adGroup = $.parseJSON(data);
    }
  );
}
