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
var approvers = "";
var homeCard;
$(document).ready(function () {
  // let list = document.querySelectorAll('.navigation li');

  // function activeLink() {
  //     list.forEach((item) =>
  //     item.classList.remove('hovered'));
  //     this.classList.add('hovered');
  // }
  // list.forEach((item) =>
  // item.addEventListener('mouseover',activeLink));

  //menu toggle
  // let toggle = document.querySelector('.toggle');
  // let navigation = document.querySelector('.navigation');
  // let main = document.querySelector('.main');

  // toggle.onclick = function(){
  //     navigation.classList.toggle('active');
  //     main.classList.toggle('active');
  // }

  //////////izzaprank button///////////////

  // $(function() {
  //     $(".floating-btn").on({
  //       mouseover: function() {
  //         $(this).css({
  //           left: (Math.random() * 973) + "px",
  //           top: (Math.random() * 675) + "px",
  //         });
  //       }
  //     });
  //   });

  $.ajax({
    url: "Includes/checkLogin.php",
    success: function (data) {
      //ajax to check if user is logged in
      empDetails = $.parseJSON(data);

      if (empDetails.length < 1) {
        window.location.href = rootFolder + "/welcome"; //if result is 0, redirect to log in page
      } else {
        // console.log(empDetails);
        // console.log("logged in: employee#"+empDetails['empNum']);//if result is not 0, store employee number in global variable
        // console.log("logged in : firstname"+empDetails['empFName']+" "+empDetails['empSName']);
        $("#eid").val(empDetails["empNum"]);
        $("#ename").val(empDetails["empFName"] + " " + empDetails["empSName"]);
        $(".hello-user").text(empDetails["empFName"]);

        adminCheck();
        ConfirmCheck();
        ifSmallScreen();
        getApprover();
        // $("#active-cards").click();
        showCards();
      }
    },async:false
  });

  $(".sidebar").toggleClass("close");
  

});

var tooltipTriggerList = [].slice.call(
  document.querySelectorAll('[data-bs-toggle="tooltip"]')
);
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
  return new bootstrap.Tooltip(tooltipTriggerEl);
});

var isloadedKdtForm = isloadedKdtForm || "test";
if(isloadedKdtForm!="load"){

let arrow = document.querySelectorAll(".arrow");

for (var i = 0; i < arrow.length; i++) {
  arrow[i].addEventListener("click", (e) => {
    let arrowParent = e.target.parentElement.parentElement; //selecting main parent of arrow
    arrowParent.classList.toggle("showMenu");
  });
}
let ey = document.querySelectorAll(".ey");

for (var i = 0; i < ey.length; i++) {
  ey[i].addEventListener("click", (e) => {
    let aey = e.target.parentElement.parentElement.parentElement; //selecting main parent of arrow
    aey.classList.toggle("showMenu");
  });
}

let sidebar = document.querySelector(".sidebar");
let sidebarBtn = document.querySelector(".menu-one");
let sidebarBtn2 = document.querySelector(".menu-two");
// console.log(sidebarBtn);
sidebarBtn.addEventListener("click", () => {
  $(".sidebar").toggleClass("close");
});
sidebarBtn2.addEventListener("click", () => {
  $(".sidebar").addClass("close");
});

// $(document).on('click','.bx-menu',function(){
//   $('.sidebar').toggleClass('close');
//   console.log('click')
// });
// $('.bx-menu').click(function(){
//   $('.sidebar').toggleClass('close');
//   console.log('click')
// });
$(document).on("click", "#leaveform", function () {
  $("#home-content").load("leaveForm.html");
});
$(document).on("click", "#dashboard", function () {
  $("#home-content").load("dashboard.html");
});
$(document).on("click", "#idreq", function () {
  $("#home-content").load("id-request.html");
});
$(document).on("click", "#idrep", function () {
  $("#home-content").load("id-reprint.html");
});
$(document).on("click", "#it-others", function () {
  $("#home-content").load("it-others.html");
});
$(document).on("click", "#it-reqwfh", function () {
  $("#home-content").load("wfh-request.html");
});
$(document).on("click", "#it-hs-wc", function () {
  $("#home-content").load("hdset-wbcam.html");
});
$(document).on("click", "#it-training", function () {
  $("#home-content").load("trainingSetup.html");
});

$(document).on("click", "#member-leave", function () {
  $("#home-content").load("memberLeave.html");
});
$(document).on("click", "#leave-confirmation", function () {
  $("#home-content").load("leaveConfirmation.html");
});
$(document).on("click", "#leavecount", function () {
  $("#home-content").load("leaveCount.html");
});
$(document).on("click", "#leavereport", function(){
  $("#home-content").load("leaveReports.html");
})

$(document).on('click', '.submenu-link', function(){
  if ($(window).width() < 426) {
    if ($(".sidebar").hasClass(".close")) {
    }
    else {
      $(".sidebar").toggleClass("close");
    }
  }
})

$(document).on("click", "#active-cards", function () {
  homeCard = 'active';
  $(this).removeClass("bg-light").addClass("bg-kdtteal");
  $("#all-cards").addClass("bg-light").removeClass("bg-kdtteal");

  showCards();
});
$(document).on("click", "#all-cards", function () {
  homeCard = 'all';
  $("#active-cards").addClass("bg-light").removeClass("bg-kdtteal");
  $(this).removeClass("bg-light").addClass("bg-kdtteal");

  showCards();
});

$(document).on("click", "#orderByDateIndex", function() {
  $(this).toggleClass("desc");

  showHomeData();
});
$(document).on("search", "#searchbar", function () {
  showHomeData();
});
$(document).on("keyup", "#searchbar", function () {
  showHomeData();
});
$(document).on("keypress", "#homesearchbar", function (e) {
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
isloadedKdtForm="load";

function checkNotif() {
  var top = "2";
  var eNum = empDetails["empNum"];
  $.post(
    "ajax/countDashboard.php",
    {
      top: top,
      eNum: eNum,
      empRole:empDetails['empRole'],
    },
    function (data) {
      if (data.trim() != 0) {
        $("#notif-dashboard").html(data);
        
        $("#leave-menu")
          .append(`<span class="position-absolute  translate-middle p-1
          bg-warning border border-light rounded-circle badge-leave"></span>`);
      }
    }
  );
}
function checkConfirmationNotif() { //confirmation yung super approve na!
  var top = "2";
  var eNum = empDetails["empNum"];
  $.post(
    "ajax/leaveConfirmCount.php",
    {
      top: top,
      eNum: eNum,
      empRole:empDetails['empRole']
    },
    function (data) {
      if (data.trim() != 0) {
        $("#notif-leaveCon").html(data);
        $("#leave-menu")
          .append(`<span class="position-absolute  translate-middle p-1
          bg-warning border border-light rounded-circle badge-leave"></span>`);
      }
    }
  );
}

//eto po
//title: Clean JS by Felix Edwin C. Petate
//purpose: For better coding experience
//

var adGroup = [];
function adminCheck() {
  // var process = '0';
  var admin = "";
  var empId = empDetails["empNum"];

 

    $.post(
    "ajax/adminCheck.php",
    {
      empId: empId,
    },
    function (data) {
      adGroup = $.parseJSON(data);
      if (adGroup.length < 1) {
        $("#dashboard").hide();
        
      } else {
        checkNotif();
        $("#leavereport").show();
      }
    }
  ); 
}

function ConfirmCheck(){
  // var confirm = '121'; //emp num ni maam arlene
  var confirm = '487'; //emp num ni maam arlene
  var empId = empDetails["empNum"];

  if(empId == confirm){
    checkConfirmationNotif();
    $("#leavereport").show();
  }
  else{
    $('#leave-confirmation').hide();
    $('#leavecount').hide();
  }
  
}

function ifSmallScreen(){
  if ($(window).width() < 426) {
    if ($(".sidebar").hasClass(".close")) {
      $(".menu-two").hide();
    } else {
      $(".menu-two").show();
    }
  } else {
    $(".menu-two").hide();
  }
}

// function showHomeData(){//bodehhhhhhhhhhhhh
//   var search = $("#homesearchbar").val();
//   var eNum = empDetails["empNum"];
//   if ($("#orderByDateIndex").hasClass("desc")) {
//     sort = 0;
//   } else {
//     sort = 1;
//   }

//   $.post(
//     "ajax/myReqForms.php",
//     {
//       sort: sort,
//       eNum: eNum,
//       search: search,
//     },
//     function (data) {
//       $(".home-body").html(data);
      
//     }
//   );

// }

function showCards(){ //ETO GAGAWEN
  var empNum = empDetails["empNum"];
  $.post(
    "ajax/showCards.php",
    {
      empNum: empNum,
      homeCard: homeCard,
      approvers: approvers,

    },
    function (data) {
  
      $("#cardsContainer").html(data);
      
    }
  );
}
function getApprover() {
  $.ajaxSetup({async: false});
  $.post(
    "ajax/getApprover.php",
    {
      empNum: empDetails["empNum"],
      empGroup: empDetails["empGroup"],
    },
    function (data) {
      approvers = data.trim();
   
    }
  );
  $.ajaxSetup({async: true});
}