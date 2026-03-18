var card1;
var idGlobal;
var stat;
var id_attachment;
let deptGroups = [
  {
    dept_name: "Solutions",
    dept_id: 1,
    groups: [
      {
        grpid: 1,
        gprname: "Analysis",
      },
      {
        grpid: 2,
        gprname: "I.T",
      },
      {
        grpid: 3,
        gprname: "Systems",
      },
    ],
  },
  {
    dept_name: "Electrical",
    dept_id: 2,
    groups: [
      {
        grpid: 4,
        gprname: "Electrical",
      },
    ],
  },
];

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
    // if (".dep-item".hasClass(".collapsy")) {
    //   var count = $(".sub-items .dep-item-box:checked").length;
    // } else {
    //   var countSolo = $(".dep-item-box:checked").length;
    // }

    // console.log(count);
    // $(".deptCont").html(`
    //    <i class="bx bx-group" style="color: #009688"></i>
    //    <span class="fw-semibold" id="deptLabel" style="white-space: nowrap;">Groups(${
    //      count + countSolo
    //    })</span>
    //   <i class="bx bx-x text-[18px] ms-2 removeDepBtn" role="button" title="remove"  style="color: #85888b; z-index:100;"></i>
    //   `);
    // $(".deptCont").css("background-color", "#f3f2f2 ");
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
  $(document).on("input", "#searchGroup", function () {
    const searchWord = $(this).val();
    filterDepartmentsAndGroups(searchWord);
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
      console.log(data)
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
function getDepartmentGroups() {
  return new Promise((resolve, reject) => {
    $.ajax({
      type: "GET",
      url: "ajax/get_department_groups.php",
      dataType: "json",
      success: function (response) {
        const res = response;
        resolve(res);
      },
      error: function (xhr, status, error) {
        if (xhr.status === 404) {
          reject("Not Found Error: The requested resource was not found.");
        } else if (xhr.status === 500) {
          reject("Internal Server Error: There was a server error.");
        } else {
          reject("An unspecified error occurred while fetching departments.");
        }
      },
    });
  });
}
function displayDeptGroups() {
  $(".dep-collection").empty();
  const elements = [];

  deptGroups.forEach((dept) => {
    let $depItem;

    if (dept.groups.length > 1) {
      $depItem = $("<div>", {
        class: "dep-item collapsy",
        "data-dept-name": dept.dept_name.toLowerCase(),
      });
      const $header = $("<div>", {
        class: "d-flex justify-content-between align-items-center dep-header",
      });
      const depTitle = `${
        dept.dept_name.charAt(0).toUpperCase() + dept.dept_name.slice(1)
      }(${dept.groups.length})`;

      const $label = $("<label>", {
        for: `dep${dept.dept_id}`,
        class: "dep-item-title",
      }).append(
        $("<input>", {
          type: "checkbox",
          class: "dep-item-box",
          id: `dep${dept.dept_id}`,
        }),
        depTitle
      );

      const $icon = $("<i>", {
        class: "bx bx-chevron-down ml-3",
        style: "color: #85888b",
      });

      $header.append($label, $icon);
      $depItem.append($header);

      const $subItems = $("<div>", { class: "sub-items" });

      dept.groups.forEach((group) => {
        const groupName =
          group.gprname.charAt(0).toUpperCase() + group.gprname.slice(1);
        const $groupLabel = $("<label>", {
          for: `grp${group.grpid}`,
          class: "grp-item-title",
          "data-group-name": group.gprname.toLowerCase(),
        }).append(
          $("<input>", {
            type: "checkbox",
            class: "dep-item-box",
            id: `grp${group.grpid}`,
          }),
          groupName
        );
        $subItems.append($groupLabel);
      });
      console.log($depItem);
      $depItem.append($subItems);
    } else if (dept.groups.length === 1) {
      $depItem = $("<div>", {
        class: "dep-item",
        "data-dept-name": dept.dept_name.toLowerCase(),
      });
      const group = dept.groups[0];
      const groupName =
        dept.dept_name.charAt(0).toUpperCase() + dept.dept_name.slice(1);

      const $header = $("<div>", {
        class: "d-flex justify-content-between align-items-center dep-header",
      });
      console.log(dept.dept_name);
      const $label = $("<label>", {
        for: `grp${group.grpid}`,
        class: "dep-item-title",
      }).append(
        $("<input>", {
          type: "checkbox",
          class: "dep-item-box",
          id: `grp${group.grpid}`,
        }),
        groupName
      );

      $header.append($label);
      $depItem.append($header);
    }

    elements.push($depItem);
  });
  $(".dep-collection").append(elements);
}
function getSelectedDeptGroups() {
  const checkedGrpIDs = [];
  $(".dep-collection .dep-item-box:checked").each(function () {
    const checkboxID = $(this).attr("id");
    if (checkboxID.startsWith("grp")) {
      const grpID = checkboxID.replace("grp", ""); // Extract the numeric part
      checkedGrpIDs.push(parseInt(grpID));
    }
  });
  return checkedGrpIDs;
}
function displayGroupCount() {
  const grpArr = [];
  const grpCount = grpArr.length;
}
// function filterGroups() {
//   const keyword = $("#searchGroup").val();
//   const lowerSearchTerm = keyword.toLowerCase();

//   return deptGroups
//     .map((dept) => {
//       const matchingGroups = dept.groups.filter((group) =>
//         group.gprname.toLowerCase().includes(lowerSearchTerm)
//       );

//       const deptMatches = de000pt.dept_name
//         .toLowerCase()
//         .includes(lowerSearchTerm);

//       if (deptMatches || matchingGroups.length > 0) {
//         return {
//           ...dept,
//           groups: matchingGroups.length > 0 ? matchingGroups : dept.groups,
//         };
//       }

//       return null;
//     })
//     .filter((dept) => dept !== null);
// }
function filterDepartmentsAndGroups(searchTerm) {
  // Loop through each department
  $(".dep-item").each(function () {
    const $department = $(this);
    const departmentName = $department.data("dept-name").toLowerCase();

    let groupMatch = false;

    // Loop through each group within the department
    $department.find(".grp-item-title").each(function () {
      const $group = $(this);
      const groupName = $group.data("group-name").toLowerCase();

      if (groupName.includes(searchTerm)) {
        $group.show(); // Show matching group
        groupMatch = true;
      } else {
        $group.hide(); // Hide non-matching group
      }
    });

    // Show department if it matches the search or has matching groups
    if (departmentName.includes(searchTerm) || groupMatch) {
      $department.show();
    } else {
      $department.hide();
    }
  });
}
