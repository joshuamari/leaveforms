var card1;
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
        $("#eid").val(empDetails["empNum"]);
        $("#ename").val(empDetails["empFName"] + " " + empDetails["empSName"]);

        card1 = "pending";
        $(".pending").addClass("active");
        leaveConfirmCount();
        getData();
        leaveToday();
      }
    },
  });
});

//tooltip initialize
var tooltipTriggerList = [].slice.call(
  document.querySelectorAll('[data-bs-toggle="tooltip"]')
);
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
  return new bootstrap.Tooltip(tooltipTriggerEl);
});

var isloadedLeaveConfirm = isloadedLeaveConfirm || "test";
if (isloadedLeaveConfirm != "load") {
  $(document).on("click", ".view-btn", function () {
    ///////ajax dito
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
      }
    );
  });

  $(document).on("click", ".accept-btn", function () {
    idGlobal = $(this).attr("data-sid");
  });

  $(document).on("click", ".accept-conf", function () {
    ///////////ajax dito
    var empId = empDetails["empNum"];
    $.post(
      "ajax/confirmationAccepted.php",
      {
        remarks: "1",
        sid: idGlobal,
      },
      function (data) {
        getData();
        leaveConfirmCount();
        $(".btn-close").click();
        $("#closeview").click();
        leaveToday();
      }
    );
  });

  $(document).on("click", ".rjct-btn", function () {
    idGlobal = $(this).attr("data-sid");
  });

  $(document).on("click", ".rjct-confirm", function () {
    var spinner = `<div class="spinner-border" style="height:12px;width:12px; role="status">
      <span class="visually-hidden">Loading...</span>
      </div> Please wait..`;

    $(this).attr("disabled", true);
    $("#cancel").attr("disabled", true);
    var empId = empDetails["empNum"];

    var rejectReason = $("#rejectReason").val();
    var errorCheck = 0;

    if (rejectReason == "" || Number.isInteger(parseFloat(rejectReason))) {
      $("#p5").text("Please input valid reason");
      $("#rejectReason").addClass(".border border-danger");
      errorCheck++;
    }

    if (errorCheck > 0) {
      $(this).attr("disabled", false);
      $("#cancel").attr("disabled", false);
      return;
    } else {
      $(this).html(spinner);
      $.post(
        "ajax/confirmationAccepted.php",
        {
          empName: empDetails["empFName"],
          remarks: rejectReason,
          sid: idGlobal,
        },
        function (data) {
          getData();
          leaveConfirmCount();
          $(this).attr("disabled", false);
          $("#cancel").attr("disabled", false);
          $(".btn-close").click();
          $("#closeview").click();
          leaveToday();
        }
      );
    }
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
  $(document).on("click", "#backToview", function () {
    $("#attachment").modal("hide");
    $("#viewModal").modal("show");
  });

  $(document).on("click", "#cancel", function () {
    $("#p5").text("");
    $("#rejectReason").val("");
    $("#rejectReason").removeClass(".border border-danger");
  });

  $(document).on("click", "#cancel1", function () {
    $("#p5").text("");
    $("#rejectReason").val("");
    $("#rejectReason").removeClass(".border border-danger");
  });

  $(document).on("click", "#c-pending", function () {
    $(".pending").addClass("active");
    $(".accepted").removeClass("active");
    $(".rejected").removeClass("active");
    $(".all").removeClass("active");
    card1 = "pending";

    getData();
  });

  $(document).on("click", "#c-accepted", function () {
    $(".pending").removeClass("active");
    $(".accepted").addClass("active");
    $(".rejected").removeClass("active");
    $(".all").removeClass("active");
    card1 = "accepted";

    getData();
  });

  $(document).on("click", "#c-rejected", function () {
    $(".pending").removeClass("active");
    $(".accepted").removeClass("active");
    $(".rejected").addClass("active");
    $(".all").removeClass("active");
    card1 = "rejected";

    getData();
  });

  $(document).on("click", "#c-all", function () {
    $(".pending").removeClass("active");
    $(".accepted").removeClass("active");
    $(".rejected").removeClass("active");
    $(".all").addClass("active");
    card1 = "all";
    getData();
  });

  $(document).on("change", "#leave_select", function () {
    getData();
  });

  $(document).on("click", "#orderByDateLC", function () {
    $(this).toggleClass("desc");
    getData();
  });

  $(document).on("search", "#searchbarlc", function () {
    getData();
  });

  $(document).on("keyup", "#searchbarlc", function () {
    getData();
  });

  $(document).on("keypress", "#searchbarlc", function (e) {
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
  //for month filter
  $(document).on("change", "#filterDatelc", function () {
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
    $("#filterDatelc ").val(0);
    getData();
  });
  // FOR CUT-OFF FILTER
  $(document).on("change", "#cutofffilter", function () {
    var val = $("#cutofffilter option:selected").text();
    $(".grpCont").html(`
      <i class="bx bx-group" style="color: #009688"></i>
      <span class="fw-semibold" id="monthLabel" style="white-space: nowrap;">${val}</span>
      <i class="bx bx-x text-[18px] ms-2 removeCutoffBtn" role="button" title="remove"  style="color: #85888b; z-index:100;"></i>
      `);
    $(".grpCont").css("background-color", "#f3f2f2 ");
    getData();
  });
  $(document).on("click", ".removeCutoffBtn", function () {
    $(".grpCont").html(`
      <i class="bx bx-group" style="color: #85888b"></i>
      <span id="lblGrp" style="white-space: nowrap; color: #85888b">Cut-off</span>
      <i
        class="bx bx-chevron-down text-[18px] ms-2"
        style="color: #85888b"
      ></i>
     `);
    $(".grpCont").css("background-color", "transparent ");
    $("#cutofffilter").val("");
    getData();
  });
  // FOR DEPARTMENT FILTER
  $(document).on("click", ".department", function (e) {
    e.stopPropagation();
  });
  $(document).on("click", ".deptCont", function () {
    $(".depList").toggleClass("active");
    $("#searchGroup").focus();
  });
  $(document).on("click", function () {
    $(".depList").removeClass("active");
  });
  $(document).on("click", ".dep-item.collapsy", function () {
    $(this).toggleClass("open");
  });

  $(document).on("click", ".dep-item .dep-header", function () {
    var box = $(this).find(".dep-item-title .dep-item-box");
    if (box.prop("checked")) {
      if ($(this).closest(".dep-item").hasClass("collapsy")) {
        $(this)
          .siblings(".sub-items")
          .find(".grp-item-title .dep-item-box")
          .prop("checked", true);
      }
    } else {
      $(this);
      $(this)
        .siblings(".sub-items")
        .find(".grp-item-title .dep-item-box")
        .prop("checked", false); // Uncheck all sub-item checkboxes
    }
  });
  $(document).on("click", ".sub-items .dep-item-box", function () {
    var subItemsContainer = $(this).closest(".sub-items");
    var allSubItems = subItemsContainer.find(".dep-item-box");
    var allChecked =
      allSubItems.length ===
      subItemsContainer.find(".dep-item-box:checked").length;

    // Update the parent checkbox based on the state of all sub-items
    subItemsContainer
      .closest(".dep-item")
      .find(".dep-item-title .dep-item-box")
      .prop("checked", allChecked);
  });
  $(document).on("change", ".dep-item-box", function () {
    if ($(this).is(":checked")) {
      $(this).closest(".dep-item.collapsy").addClass("open");
    }
    if (".dep-item".hasClass(".collapsy")) {
      var count = $(".sub-items .dep-item-box:checked").length;
    } else {
      var countSolo = $(".dep-item-box:checked").length;
    }

    console.log(count);
    $(".deptCont").html(`
       <i class="bx bx-group" style="color: #009688"></i>
       <span class="fw-semibold" id="deptLabel" style="white-space: nowrap;">Groups(${
         count + countSolo
       })</span>
      <i class="bx bx-x text-[18px] ms-2 removeDepBtn" role="button" title="remove"  style="color: #85888b; z-index:100;"></i>
      `);
    $(".deptCont").css("background-color", "#f3f2f2 ");
  });
  $(document).on("click", ".removeDepBtn", function () {
    $(".deptCont").html(`
      <i class="bx bx-group" style="color: #85888b"></i>
      <span id="lblGrp" style="
          white-space: nowrap;
          color: #85888b;
          pointer-events: none;
        ">Department</span>
      <i class="bx bx-chevron-down text-[18px] ml-3" style="color: #85888b"></i>
     `);
    $(".deptCont").css("background-color", "transparent ");
    $(".dep-item-box").attr("checked", false);
    $(".dep-item.collapsy").removeClass("open");
    getData();
  });
}
isloadedLeaveConfirm = "load";
function changeToMonthName(val) {
  console.log(val);
  var given = val.split("-");
  var month = parseInt(given[1], 10) - 1;
  var year = given[0];
  return monthNames[month] + " " + year;
}
function getData() {
  var search = $("#searchbarlc").val();
  var selectLeave = $("#leave_select").val();
  var dateFilter = $("#filterDatelc").val();
  var cutoff = $("#cutofffilter").val();
  var eNum = empDetails["empNum"];

  if ($("#orderByDateLC").hasClass("desc")) {
    sort = 0;
  } else {
    sort = 1;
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
    "ajax/leaveConfirmation.php",
    {
      leave: selectLeave,
      dateF: dateFilter,
      sort: sort,
      eNum: eNum,
      search: search,
      card: card1,
      cOff: cutoff,
    },
    function (data) {
      $(".leaveApp-bodylc").html(data);
    }
  );
}

function countPending() {
  var eNum = empDetails["empNum"];
  var empRole = empDetails["empRole"];
  var top = "2";
  $.post(
    "ajax/leaveConfirmCount.php",
    {
      top: top,
      empRole: empRole,
      eNum: eNum,
    },
    function (data) {
      $(".card-title-pending").html(data);
      $("#notif-leaveCon").text(data);
    }
  );
}
function countAccepted() {
  var eNum = empDetails["empNum"];
  var empRole = empDetails["empRole"];
  var top = "1";
  $.post(
    "ajax/leaveConfirmCount.php",
    {
      top: top,
      empRole: empRole,
      eNum: eNum,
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
  $.post(
    "ajax/leaveConfirmCount.php",
    {
      top: top,
      empRole: empRole,
      eNum: eNum,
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
  $.post(
    "ajax/leaveConfirmCount.php",
    {
      top: top,
      empRole: empRole,
      eNum: eNum,
    },
    function (data) {
      $(".card-title-all").html(data);
    }
  );
}
function leaveConfirmCount() {
  countAccepted();
  countPending();
  countRejected();
  countAll();
}
function leaveToday() {
  var eNum = empDetails["empNum"];
  $.post(
    "ajax/whosleave.php",
    {
      viewMode: 1,
      eNum: eNum,
    },
    function (data) {
      $(".leavetodayConfirmation").html(data);
    }
  );
}
