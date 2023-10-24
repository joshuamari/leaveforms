var allItemArray = [];
var dates;
var memberarr = [];
var maxDate;
var firstCO = [];
var lastCO = [];
const hatdog = ["55_sl_02_0", "55_vl_05_1", "55_vl_04_0"];
const hdog = ["55||sl_02_0,vl_05_1,vl_04_0"]; //pag isang tao lang
const hdg = ["55||sl_02_0,vl_05_1,vl_04_0", "243||vl_02_0"]; //pag multiple
const monthNames = [
  "January",
  "February",
  "March",
  "April",
  "May",
  "June",
  "July",
  "August",
  "September",
  "October",
  "November",
  "December",
];

const sampleItem = [
  "testinglang1",
  "testinglang2",
  "testinglang3",
  "testinglang4",
  "testinglang5",
  "testinglang6",
  "testinglang7",
  "testinglang8",
  "testinglang9",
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
      }
    },
    async: false,
  });
  getGroups();
  setDate();
  createTH($("#month").val());
  noDisplay();
  // chart();
  // chart2();
});
//tooltip initialize
var tooltipTriggerList = [].slice.call(
  document.querySelectorAll('[data-bs-toggle="tooltip"]')
);
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
  return new bootstrap.Tooltip(tooltipTriggerEl);
});

var isloadedLeaveReports = isloadedLeaveReports || "test";
if (isloadedLeaveReports != "load") {
  $(document).on("change", "#grp", function () {
    getMembers();
    noDisplay();
    // getSelectedMember();
  });
  $(document).on("change", "#month", function () {
    getMembers();
    noDisplay();
    // showTable();
  });
  $(document).on("change", "#cutoff", function () {
    showTable();
  });

  $(document).on("click", ".member", function () {
    $(this).toggleClass("btn-kdtteal btn-secondary");
    $(".cal-wrapper").removeClass("d-none");
    $("#noText").remove();
    getSelectedMember();
    showTable();
  });

  $(document).on("click", "#btn-selall", function () {
    $(".cal-wrapper").removeClass("d-none");
    $("#noText").remove();
    $(".member").removeClass("btn-secondary ");
    $(".member").addClass("btn-kdtteal");
    getSelectedMember();
    showTable();
  });

  $(document).on("click", "#btn-reset", function () {
    $(".member").removeClass("btn-kdtteal");
    $(".member").addClass("btn-secondary");
    noDisplay();
    getSelectedMember();
  });

  $(document).on("click", "#totalLeaveChart", function () {
    download();
  });
  $(document).on("click", "#monthlyReportChart", function () {
    download1();
  });

  $(document).on("click", "#btn-export", function () {
    $("#mainTable").append(
      "<tr id='fromHereAdd' class='w3-gray'></tr>",
      $("#totalTable").html()
    );

    $("#mainTable").table2excel({
      name: `${$("#grp").val()} Summary`,
      filename: `${$("#grp").val()}_${$("#cutoff").val()}_${$(
        "#month"
      ).val()} Summary`,
    });
    $($("#fromHereAdd").nextAll()).remove();
    $("#fromHereAdd").remove();
  });

  $(document).on("click", "#btn-print", function () {
    console.log("PRINT TABLE");
    $("#mainTable").append(
      "<tr id='fromHereAdd' class='border-0' rowspan='2' ><td colspan='100' class='border-0'></tr>",
      $("#totalTable").html()
    );
    // $('#mainTable').append($("#totalTable"));

    var getTable = $("#mainTable").html();
    var getGroup = $("#grp").val();
    var getMonth = $("#month").val().split("-")[1];
    var getYear = $("#month").val().split("-")[0];
    var getCO = $("#cutoff").val();

    getTitle = `${getGroup} ${getCO} ${
      monthNames[getMonth - 1]
    } ${getYear} Attendance Report`;

    console.log(getTitle);
    sessionStorage.setItem("fromReport", getTable);
    sessionStorage.setItem("pangtitle", getTitle);

    $($("#fromHereAdd").nextAll()).remove();
    $("#fromHereAdd").remove();
    window.open("./printReport.html");
  });
}
isloadedLeaveReports = "load";

function setDate() {
  //set default month
  var today = new Date();

  var rawMonth = `${today.getMonth() + 1}`;
  var dateString = `${today.getFullYear()}-${rawMonth.padStart(2, "0")}`;
  $("#month").val(dateString);
}

function getMembers() {
  //get member per grp, di pa ayos DI PA NAGAGAMIT DATESEL!!!!!!!!!
  $("p").remove(".member");
  var grpsel = $("#grp").val();
  var datesel = $("#month").val();
  $.post(
    "ajax/getMembers.php",
    {
      grpsel: grpsel,
      datesel: datesel,
    },
    function (data) {
      $("#memberList").html(data);
    }
  );
}

function getGroups() {
  //get groups for dropdown

  $.post(
    "ajax/getGroups.php",
    {
      mode: 1,
      empNum: empDetails["empNum"],
    },
    function (data, status) {
      console.log(data);
      $("#grp").html(data);
      $("#grp").prop("selectedIndex", 0);
      getMembers();
    }
  );
}

function showTable() {
  createTH($("#month").val());
  tablecont();
}

function createTH(iVal) {
  //thead

  var cutoff = $("#cutoff").val();
  var addString;
  var dVal = iVal.split("-");
  dVal[1]--;
  maxDate = new Date(dVal[0], dVal[1] + 1, 0);

  $($("#etoItem").nextAll()).remove();
  $($("#etoItemTotal").nextAll()).remove();
  if (cutoff == "First Half") {
    for (let x = 1; x <= 15; x++) {
      addString += `<th class="text-center border border-dark bg-light" width='4.4%'>${x
        .toString()
        .padStart(2, "0")}</th>`;
      firstCO.push(x);
    }
  }
  if (cutoff == "Second Half") {
    for (let x = 16; x <= maxDate.getDate(); x++) {
      addString += `<th class="text-center border border-dark bg-light" width='4.4%'">${x
        .toString()
        .padStart(2, "0")}</th>`;
      lastCO.push(x);
    }
  }
  if (cutoff == "Monthly") {
    for (let x = 1; x <= maxDate.getDate(); x++) {
      addString += `<th class="text-center border border-dark bg-light" width='4.4%'">${x
        .toString()
        .padStart(2, "0")}</th>`;
      lastCO.push(x);
    }
  }

  addString += `<th class="bg-vl text-center border border-dark">VL</th><th class="bg-sl text-center border border-dark">SL</th><th class="bg-others text-center border border-dark" width="4.4%">Others</th>
  <th class="bg-warning text-center border border-dark" width="4.4%">LWOP</th>`;
  $("#trTop").append(addString);
  $("#trBot")
    .append(`<th class="bg-vl text-center border border-dark" title="Vacation Leave">VL</th><th class="bg-sl text-center border border-dark" title="Sick Leave">SL</th><th class="bg-others text-center border border-dark" width='4.4%' title="Emergency/Paternity/Maternity Leave">Others</th>
  <th class="bg-warning text-center border border-dark" width="4.4%" title="Leave without Pay">LWOP</th>`);
}

function tablecont() {
  //content / tbody
  var dataIDArr = []; //dito lalagay yung mga dataid
  var memArr = []; //dito lalagay yung mga pangalan ng nakaselect
  var getMem = Object.values($(".member.btn-kdtteal")); //yung Object.values para maging "ARRAY" ang "Collection" kasi bawal foreach ang collection.
  getMem.length -= 4; //kasi yung huling 4, mga eme eme lang yon
  getMem.forEach((element) => {
    dataIDArr.push($(element).attr("dataid"));
    memArr.push($(element).text());
  });
  var coff = $("#cutoff").val();
  var month = $("#month").val();
  $("#content").empty();
  $("#contentBot").empty();

  $("#contentBot").append(
    `<tr><td class="fromTotal border border-dark" >Total</td></tr>`
  );

  for (let x = 0; x < memArr.length; x++) {
    var addString = `<tr><td class="fromHere border border-dark" dataid="${dataIDArr[x]}">${memArr[x]}</td></tr>`;
    $("#content").append(addString);
  }
  var dataArray = [];
  // ajax dito
  $.post(
    "ajax/getReportData.php",
    {
      ymSel: month,
      cutOff: coff,
      memSel: dataIDArr,
    },
    function (data) {
      dataArray = $.parseJSON(data);
      getWeekends();
      placeEntries(dataArray);
    }
  );
  // placeEntries(hdg);
}

function getSelectedMember() {
  //get selected member array
  memberarr = [];
  $(".right-wrapper").removeClass("d-none");
  $(".graphBox").removeClass("d-none");
  $("#noText").remove();
  var getMember = $(".member.btn-kdtteal");
  for (let x = 0; x < getMember.length; x++) {
    memberarr.push(getMember[x].id);
  }

  if (memberarr.length < 1) {
    $("#btn-export").prop("disabled", true);
    $("#btn-print").prop("disabled", true);
    noDisplay();
  } else {
    $("#content").empty();
    $("#btn-export").prop("disabled", false);
    $("#btn-print").prop("disabled", false);
  }
}

function noDisplay() {
  //no display duh
  $(".cal-wrapper").addClass("d-none");
  $(".graphBox").addClass("d-none");
  $("#noText").remove();
  $(".right-wrapper").append(`<div id='noText' class=' p-3
   d-flex align-items-center justify-content-center'
    style="height:450px; border-radius:20px;">
    <h1 class='bg-kdtteal p-4' style='border-radius:20px;'>Select Member</h1></div>`);
}

function getWeekends() {
  //color weekends
  var weekend = [];
  var holiday = [];
  var thisString = "";
  var getMonth = parseInt($("#month").val().split("-")[1]);
  var getYear = parseInt($("#month").val().split("-")[0]);
  var coff = $("#cutoff").val();

  for (let x = 1; x <= maxDate.getDate(); x++) {
    var newdt = new Date(getYear, getMonth - 1, x);
    if (newdt.getDay() == 0 || newdt.getDay() == 6) {
      weekend.push(x);
    }
  }
  // console.log(newdt);
  // console.log(weekend);

  $($(".fromHere").nextAll()).remove();
  $($(".fromTotal").nextAll()).remove();
  if (coff == "First Half") {
    for (let x = 1; x <= 15; x++) {
      if (weekend.includes(x)) {
        thisString += `<td class='bg-secondary border border-dark text-center' ></td>`;
      } else {
        thisString += `<td class='border border-dark text-center '></td>`;
      }
    }
  }
  if (coff == "Second Half") {
    for (let x = 16; x <= maxDate.getDate(); x++) {
      if (weekend.includes(x)) {
        thisString += `<td class='bg-secondary border border-dark text-center'  ></td>`;
      } else {
        thisString += `<td class='border border-dark text-center'></td>`;
      }
    }
  }
  if (coff == "Monthly") {
    for (let x = 1; x <= maxDate.getDate(); x++) {
      if (weekend.includes(x)) {
        thisString += `<td class='bg-secondary border border-dark text-center'  ></td>`;
      } else {
        thisString += `<td class='border border-dark text-center'></td>`;
      }
    }
  }

  botString = `<td class='border border-dark vltotals text-center' ></td>
  <td class='border border-dark sltotals text-center' ></td>
  <td class='border border-dark otherstotals text-center' ></td>
  <td class='border border-dark lwoptotals text-center' ></td>
  `;
  thisString += `<td class='border border-dark vltotal text-center' ></td>
  <td class='border border-dark sltotal text-center' ></td>
  <td class='border border-dark otherstotal text-center' ></td>
  <td class='border border-dark lwoptotal text-center' ></td>
  `;
  $(".fromHere").after(thisString);
  $(".fromTotal").after(botString);
}

function placeEntries(mgaentry) {
  var coff = $("#cutoff").val();
  mgaentry.forEach((iVal) => {
    var empID = iVal.split("||")[0];
    var leaveInfo = iVal.split("||")[1].split(",");
    var vltot = 0;
    var sltot = 0;
    var otherstot = 0;
    var lwoptot = 0;
    var lwopVl = 0;
    var lwopSl = 0;
    var lwopOthers = 0;
    var lwopClass = ``;
    leaveInfo.forEach((xVal) => {
      lwopClass = ``;
      var rawleavetype = xVal.split("_")[0];
      var leavetype = "";
      switch (rawleavetype) {
        case "vleave":
          leavetype = "-vl";
          break;
        case "sleave":
          leavetype = "-sl";
          break;
        default:
          leavetype = "-others";
          break;
      }
      var leaveday = parseFloat(xVal.split("_")[1]);
      if (coff == "Second Half") {
        leaveday -= 15;
      }
      var daytype = xVal.split("_")[2];
      var leavedur = parseFloat(xVal.split("_")[3]);
      if (leavedur < 0) {
        lwopClass = `-warning`;
        leavedur = -leavedur;
      }
      $($(`.fromHere[dataid = ${empID}]`).nextAll()[leaveday - 1]).removeClass(
        "bg-secondary"
      );
      $($(`.fromHere[dataid = ${empID}]`).nextAll()[leaveday - 1]).addClass(
        "bg" + lwopClass + leavetype
      );
      $($(`.fromHere[dataid = ${empID}]`).nextAll()[leaveday - 1]).text(
        `${leavedur}`
      );
      if (daytype != "0") {
        if (leavedur < 0.5) {
          $($(`.fromHere[dataid = ${empID}]`).nextAll()[leaveday - 1]).text(
            `0.25(${daytype})`
          );
        } else {
          $($(`.fromHere[dataid = ${empID}]`).nextAll()[leaveday - 1]).text(
            `0.5(${daytype})`
          );
        }
      }
    });
    var getYungmgaSl = Object.values(
      $(`td[dataid=${empID}]`).nextAll(".bg-sl")
    );
    getYungmgaSl.length -= 3;
    getYungmgaSl.forEach((element) => {
      sltot += parseFloat($(element).text());
    });
    var getYungmgaVl = Object.values(
      $(`td[dataid=${empID}]`).nextAll(".bg-vl")
    );
    getYungmgaVl.length -= 3;
    getYungmgaVl.forEach((element) => {
      vltot += parseFloat($(element).text());
    });
    var getYungmgaOthers = Object.values(
      $(`td[dataid=${empID}]`).nextAll(".bg-others")
    );
    getYungmgaOthers.length -= 3;
    getYungmgaOthers.forEach((element) => {
      otherstot += parseFloat($(element).text());
    });
    var getYungmgaLwopVl = Object.values(
      $(`td[dataid=${empID}]`).nextAll(".bg-warning-vl")
    );
    getYungmgaLwopVl.length -= 3;
    getYungmgaLwopVl.forEach((element) => {
      if (
        !$(element).text().includes("PM") &&
        !$(element).text().includes("AM") &&
        parseFloat($(element).text()) < 1
      ) {
        lwopVl += 1 - parseFloat($(element).text());
      }
      if (
        $(element).text().includes("PM") &&
        $(element).text().includes("AM") &&
        parseFloat($(element).text()) < 1
      ) {
        lwopVl += 0.5 - parseFloat($(element).text());
      }
      lwoptot += parseFloat($(element).text());
    });
    var getYungmgaLwopSl = Object.values(
      $(`td[dataid=${empID}]`).nextAll(".bg-warning-sl")
    );
    getYungmgaLwopSl.length -= 3;
    getYungmgaLwopSl.forEach((element) => {
      if (
        !$(element).text().includes("PM") &&
        !$(element).text().includes("AM") &&
        parseFloat($(element).text()) < 1
      ) {
        lwopSl += 1 - parseFloat($(element).text());
      }
      if (
        $(element).text().includes("PM") &&
        $(element).text().includes("AM") &&
        parseFloat($(element).text()) < 1
      ) {
        lwopSl += 0.5 - parseFloat($(element).text());
      }
      lwoptot += parseFloat($(element).text());
    });
    var getYungmgaLwopOthers = Object.values(
      $(`td[dataid=${empID}]`).nextAll(".bg-warning-others")
    );
    getYungmgaLwopOthers.length -= 3;
    getYungmgaLwopOthers.forEach((element) => {
      if (
        !$(element).text().includes("PM") &&
        !$(element).text().includes("AM") &&
        parseFloat($(element).text()) < 1
      ) {
        lwopOthers += 1 - parseFloat($(element).text());
      }
      if (
        $(element).text().includes("PM") &&
        $(element).text().includes("AM") &&
        parseFloat($(element).text()) < 1
      ) {
        lwopOthers += 0.5 - parseFloat($(element).text());
      }
      lwoptot += parseFloat($(element).text());
    });

    vltot = vltot + lwopVl;
    sltot = sltot + lwopSl;
    otherstot = otherstot + lwopOthers;
    $($(`.fromHere[dataid = ${empID}]`).nextAll(".vltotal")).text(vltot);
    $($(`.fromHere[dataid = ${empID}]`).nextAll(".sltotal")).text(sltot);
    $($(`.fromHere[dataid = ${empID}]`).nextAll(".otherstotal")).text(
      otherstot
    );
    $($(`.fromHere[dataid = ${empID}]`).nextAll(".lwoptotal")).text(lwoptot);
  });
  getTotalBot();
}
function getTotalVL() {
  var totalVL = 0;
  var mgaVulvul = Object.values($(".vltotal"));
  mgaVulvul.length -= 4;
  mgaVulvul.forEach((element) => {
    totalVL += parseFloat($(element).text());
  });
  $(".vltotals").text(totalVL);
}
function getTotalSL() {
  var totalSL = 0;
  var mgaSulsul = Object.values($(".sltotal"));
  mgaSulsul.length -= 4;
  mgaSulsul.forEach((element) => {
    totalSL += parseFloat($(element).text());
  });
  $(".sltotals").text(totalSL);
}
function getTotalOthers() {
  var totalOthers = 0;
  var mgaOuloul = Object.values($(".otherstotal"));
  mgaOuloul.length -= 4;
  mgaOuloul.forEach((element) => {
    totalOthers += parseFloat($(element).text());
  });
  $(".otherstotals").text(totalOthers);
}
function getTotalLwop() {
  var totalLwop = 0;
  var mgalwop = Object.values($(".lwoptotal"));
  mgalwop.length -= 4;
  mgalwop.forEach((element) => {
    totalLwop += parseFloat($(element).text());
  });
  $(".lwoptotals").text(totalLwop);
}
function getTotalBot() {
  getTotalVL();
  getTotalSL();
  getTotalOthers();
  getTotalLwop();
}

function chart() {
  const leaves = [
    {
      day: "1",
      leave: { Vacation: 5, Sick: 0, Emergency: 0, Maternity: 2, Paternity: 0 },
    },
    {
      day: "2",
      leave: { Vacation: 3, Sick: 1, Emergency: 0, Maternity: 0, Paternity: 0 },
    },
    {
      day: "3",
      leave: { Vacation: 5, Sick: 0, Emergency: 0, Maternity: 0, Paternity: 1 },
    },
    {
      day: "4",
      leave: { Vacation: 4, Sick: 2, Emergency: 1, Maternity: 0, Paternity: 0 },
    },
    {
      day: "5",
      leave: { Vacation: 5, Sick: 0, Emergency: 2, Maternity: 0, Paternity: 0 },
    },
    {
      day: "6",
      leave: { Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity: 0 },
    },
    {
      day: "7",
      leave: { Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity: 0 },
    },
    {
      day: "8",
      leave: { Vacation: 7, Sick: 2, Emergency: 1, Maternity: 0, Paternity: 0 },
    },
    {
      day: "9",
      leave: { Vacation: 5, Sick: 1, Emergency: 0, Maternity: 0, Paternity: 0 },
    },
    {
      day: "10",
      leave: { Vacation: 2, Sick: 0, Emergency: 0, Maternity: 0, Paternity: 0 },
    },
    {
      day: "11",
      leave: { Vacation: 0, Sick: 1, Emergency: 0, Maternity: 0, Paternity: 0 },
    },
    {
      day: "12",
      leave: { Vacation: 0, Sick: 0, Emergency: 1, Maternity: 0, Paternity: 0 },
    },
    {
      day: "13",
      leave: { Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity: 0 },
    },
    {
      day: "14",
      leave: { Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity: 0 },
    },
    {
      day: "15",
      leave: { Vacation: 0, Sick: 0, Emergency: 0, Maternity: 0, Paternity: 0 },
    },
  ];

  const data = {
    // labels: [1, 2, 3, 4, 5, 6, 7],
    datasets: [
      {
        label: "Vacation",
        data: leaves,
        backgroundColor: "#4bc0c0",
        borderColor: "rgba(75, 192, 192, 0.5)",
        tension: 0.3,
        parsing: {
          xAxisKey: "day",
          yAxisKey: "leave.Vacation",
        },
      },
      {
        label: "Sick",
        data: leaves,
        backgroundColor: "#ff9f40",
        borderColor: "rgba(255, 159, 64, 0.5)",
        tension: 0.3,
        parsing: {
          xAxisKey: "day",
          yAxisKey: "leave.Sick",
        },
      },
      {
        label: "Emergency",
        data: leaves,
        backgroundColor: "#ffcd56",
        borderColor: "rgba(255, 205, 86, 0.5)",
        tension: 0.3,
        parsing: {
          xAxisKey: "day",
          yAxisKey: "leave.Emergency",
        },
      },
      {
        label: "Maternity",
        data: leaves,
        backgroundColor: "#ff6384",
        borderColor: "rgba(255, 99, 132, 0.5)",
        tension: 0.3,
        parsing: {
          xAxisKey: "day",
          yAxisKey: "leave.Maternity",
        },
      },
      {
        label: "Paternity",
        data: leaves,
        backgroundColor: "#36a2eb",
        borderColor: "rgba(54, 162, 235, 0.5)",
        tension: 0.3,
        parsing: {
          xAxisKey: "day",
          yAxisKey: "leave.Paternity",
        },
      },
    ],
  };

  const config = {
    type: "line",
    data,
    options: {
      parsing: {
        xAxisKey: $("#etoItem").nextAll(),
      },
      scales: {
        y: {
          beginAtZero: true,
        },
      },
    },
  };

  const myChart = new Chart(document.getElementById("myChart"), config);
}

function chart2() {
  const TotalLeaves = [
    { month: "Jan", leave: 5 },
    { month: "Feb", leave: 3 },
    { month: "Mar", leave: 2 },
    { month: "Apr", leave: 4 },
    { month: "May", leave: 12 },
    { month: "Jun", leave: 1 },
    { month: "Jul", leave: 2 },
    { month: "Aug", leave: 7 },
    { month: "Sep", leave: 9 },
    { month: "Oct", leave: 23 },
    { month: "Nov", leave: 12 },
    { month: "Dec", leave: 2 },
  ];

  const data = {
    // labels: [1, 2, 3, 4, 5, 6, 7],
    datasets: [
      {
        label: "Total Leaves",
        data: TotalLeaves,
        backgroundColor: "#4bc0c0",
        borderColor: "rgba(75, 192, 192, 0.5)",
      },
    ],
  };

  const config1 = {
    type: "bar",
    data,
    options: {
      indexAxis: "y",
      parsing: {
        xAxisKey: "leave",
        yAxisKey: "month",
      },
      scales: {
        y: {
          beginAtZero: true,
        },
      },
    },
  };

  const myChart1 = new Chart(document.getElementById("leaveT"), config1);
}

function download() {
  const imageLink = document.createElement("a");
  const canvas = document.getElementById("myChart");
  imageLink.download = "MonthlyReportChart.png";
  imageLink.href = canvas.toDataURL("image/png", 1);

  imageLink.click();
}
function download1() {
  const imageLink1 = document.createElement("a");
  const canvas = document.getElementById("leaveT");
  imageLink1.download = "totalLeaveChart.png";
  imageLink1.href = canvas.toDataURL("image/png", 1);

  imageLink1.click();
}
