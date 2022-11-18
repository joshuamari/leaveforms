$(document).ready(function () {
  $.ajax({
    url: "Includes/checkLogin.php",
    success: function (data) {
      //ajax to check if user is logged in
      empDetails = $.parseJSON(data);

      if (empDetails.length < 1) {
        window.location.href = rootFolder + "/welcome"; //if result is 0, redirect to log in page
      } else {
        console.log(empDetails);
        console.log("logged in: employee#" + empDetails["empRole"]);
        console.log("logged in: employee#" + empDetails["empNum"]); //if result is not 0, store employee number in global variable
        console.log(
          "logged in : firstname" +
            empDetails["empFName"] +
            " " +
            empDetails["empSName"]
        );
        $("#eid").val(empDetails["empNum"]);
        $("#ename").val(empDetails["empFName"] + " " + empDetails["empSName"]);

        getData();
        leaveToday();
        countDashboard();
        adminCheck();
        chart();
        chart2();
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
  var card;
  var idGlobal;
  var stat;
  var id_attachment;
  $(document).on("click", ".accept-btn", function () {
    stat = "1";

    idGlobal = $(this).attr("data-sid");
  });

  $(document).on("click", ".accept-confirm", function () {
    var empId = empDetails["empNum"];
    $.post(
      "ajax/status.php",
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
  });
  $(document).on("click", ".reject-confirm", function () {
    var empId = empDetails["empNum"];
    $.post(
      "ajax/status.php",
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

  $(document).on("click", "#view-attachment", function () {

    $("#attachment").modal("show");
    $("#viewModal").modal("hide");

    var getBody = $(this).parents()[2];
    id_attachment = $(getBody).attr("data-sid");

    $.post(
      "ajax/viewAttachment.php",
      {
        sid: id_attachment,
      },
      function (data) {
        $("#loaded-attachment").attr("src", data);
      }
    );
  });

  $(document).on('click', '#backToview', function () {
    $("#attachment").modal("hide");
    $("#viewModal").modal("show");
  });

  $(document).on("click", "#orderByDateD", function () {
    $(this).toggleClass("desc");
    getData();
    console.log("clicked");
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

function getData() {
  var process = "left";
  var search = $("#searchbar").val();
  var selectLeave = $("#leave_select").val(); //////////////////pakipasok sa php for sorting
  var eNum = empDetails["empNum"];
  var empRole = empDetails["empRole"];
  if ($("#orderByDateD").hasClass("desc")) {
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
  $.post(
    "ajax/dashboard.php",
    {
      empRole: empRole,
      leave: selectLeave,
      card: card,
      process: process,
      sort: sort,
      eNum: eNum,
      search: search,
    },
    function (data) {
      $(".leaveApp-body").html(data);
    }
  );
}

function leaveToday() {
  var eNum = empDetails["empNum"];
  var process = "right";
  $.post(
    "ajax/dashboard.php",
    {
      process: process,
      eNum: eNum,
    },
    function (data) {
      $(".leavetoday").html(data);
    }
  );
}
function countPending() {
  var eNum = empDetails["empNum"];
  var empRole = empDetails["empRole"];
  var top = "2";
  $.post(
    "ajax/countDashboard.php",
    {
      top: top,
      empRole: empRole,
      eNum: eNum,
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
  var top = "1";
  $.post(
    "ajax/countDashboard.php",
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
    "ajax/countDashboard.php",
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
    "ajax/countDashboard.php",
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

function chart(){

  const leaves = [
    { day: '1', leave:{ Vacation: 5, Sick: 0, Emergency: 0, Maternity: 2, Paternity:0}},
    { day: '2', leave:{ Vacation: 3, Sick: 1, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '3', leave:{ Vacation: 5, Sick: 0, Emergency: 0, Maternity: 0, Paternity:1}},
    { day: '4', leave:{ Vacation: 4, Sick: 2, Emergency: 1, Maternity: 0, Paternity:0}},
    { day: '5', leave:{ Vacation: 5, Sick: 0, Emergency: 2, Maternity: 0, Paternity:0}},
    { day: '6', leave:{ Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '7', leave:{ Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '8', leave:{ Vacation: 7, Sick: 2, Emergency: 1, Maternity: 0, Paternity:0}},
    { day: '9', leave:{ Vacation: 5, Sick: 1, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '10', leave:{ Vacation: 2, Sick: 0, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '11', leave:{ Vacation: 0, Sick: 1, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '12', leave:{ Vacation: 0, Sick: 0, Emergency: 1, Maternity: 0, Paternity:0}},
    { day: '13', leave:{ Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '14', leave:{ Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '15', leave:{ Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '16', leave:{ Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '17', leave:{ Vacation: 2, Sick: 0, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '18', leave:{ Vacation: 3, Sick: 1, Emergency: 0, Maternity: 1, Paternity:0}},
    { day: '19', leave:{ Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '20', leave:{ Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '21', leave:{ Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '22', leave:{ Vacation: 0, Sick: 1, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '23', leave:{ Vacation: 3, Sick: 0, Emergency: 1, Maternity: 0, Paternity:0}},
    { day: '24', leave:{ Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '25', leave:{ Vacation: 1, Sick: 0, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '26', leave:{ Vacation: 0, Sick: 1, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '27', leave:{ Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '28', leave:{ Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '29', leave:{ Vacation: 3, Sick: 1, Emergency: 0, Maternity: 1, Paternity:0}},
    { day: '30', leave:{ Vacation: 1, Sick: 0, Emergency: 0, Maternity: 0, Paternity:0}},
    { day: '31', leave:{ Vacation: 0, Sick: 2, Emergency: 0, Maternity: 0, Paternity:1}},
  
  ]

  const data = {
    // labels: [1, 2, 3, 4, 5, 6, 7],
    datasets: [{
      label: 'Vacation',
      data: leaves,
      backgroundColor: '#4bc0c0',
      borderColor: 'rgba(75, 192, 192, 0.5)',
      tension: 0.3,
      parsing: {
        xAxisKey : 'day',
        yAxisKey : 'leave.Vacation'
      }
    },{
      label: 'Sick',
      data: leaves,
      backgroundColor: '#ff9f40',
      borderColor: 'rgba(255, 159, 64, 0.5)',
      tension: 0.3,
      parsing: {
        xAxisKey : 'day',
        yAxisKey : 'leave.Sick'
      }
    },{
      label: 'Emergency',
      data: leaves,
      backgroundColor: '#ffcd56',
      borderColor: 'rgba(255, 205, 86, 0.5)',
      tension: 0.3,
      parsing: {
        xAxisKey : 'day',
        yAxisKey : 'leave.Emergency'
      }
    },{
      label: 'Maternity',
      data: leaves,
      backgroundColor: '#ff6384',
      borderColor: 'rgba(255, 99, 132, 0.5)',
      tension: 0.3,
      parsing: {
        xAxisKey : 'day',
        yAxisKey : 'leave.Maternity'
      }
    },{
      label: 'Paternity',
      data: leaves,
      backgroundColor: '#36a2eb',
      borderColor: 'rgba(54, 162, 235, 0.5)',
      tension: 0.3,
      parsing: {
        xAxisKey : 'day',
        yAxisKey : 'leave.Paternity'
      }
    }]
  };

  const config = {
    type: 'line',
    data,
    options: {
      parsing: {
        xAxisKey: 'day',
      },
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  };

  const myChart = new Chart(document.getElementById('myChart'), config);
   
};

function chart2(){

  const TotalLeaves = [
    { month: 'Jan', leave: 5},
    { month: 'Feb', leave: 3},
    { month: 'Mar', leave: 2},
    { month: 'Apr', leave: 4},
    { month: 'May', leave: 12},
    { month: 'Jun', leave: 1},
    { month: 'Jul', leave: 2},
    { month: 'Aug', leave: 7},
    { month: 'Sep', leave: 9},
    { month: 'Oct', leave: 23},
    { month: 'Nov', leave: 12},
    { month: 'Dec', leave: 2},
    
  
  ]

  const data = {
    // labels: [1, 2, 3, 4, 5, 6, 7],
    datasets: [{
      label: 'Total Leaves',
      data: TotalLeaves,
      backgroundColor: '#4bc0c0',
      borderColor: 'rgba(75, 192, 192, 0.5)',
      
      
    }]
  };

  const config1 = {
    type: 'bar',
    data,
    options: {
      indexAxis: 'y',
      parsing: {
        xAxisKey : 'leave',
        yAxisKey : 'month'
      },
      scales: {
        y:{
          beginAtZero: true,        }
      }
      
    }
  };

  const myChart = new Chart(document.getElementById('leaveT'), config1);
   
};