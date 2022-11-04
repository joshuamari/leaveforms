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
var approvers = '';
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
        console.log("logged in: employee#" + empDetails['empGroup']);
        $('#eid').val(empDetails['empNum']);
        $('#ename').val(empDetails['empFName'] + " " + empDetails['empSName']);
        SickLeave();
        getApprover();
        showLeave();
        
        dateValidation();
        addLeaveGender();
        
      }
    }
  })


})

var isloadedLeaveForm = isloadedLeaveForm || "test";
if(isloadedLeaveForm!="load"){

    $(document).on('click', '#btn-apply', function () {
  // console.log("button clicked");
  var selectedEmp = $('#ename').val();
  var eid = $('#eid').val();
  var selectedLeave = $('#selectLeave').val();
  var selectedDay = $('#selectDay').val();
  var duration = $('#duration').val();
  var sDate = $('#startDate').val();
  var eDate = $('#endDate').val();
  var reason = $('#reason').val();
  var fUp = $('#fileUpload').val(); //file upload
  var selSvId = '';



  var errorCheck = 0;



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
  if (selectedLeave == 'sleave') {
    if (fUp == "") {
      $('#pe').text('Please attach a file');
      $('#fileUpload').addClass(".border border-danger");
      errorCheck++;
    }
  }

  console.log(errorCheck);
  if (errorCheck > 0) {
    return;
  }
  else {


    $.post('ajax/apply.php', {
      selectedEmp: selectedEmp,
      eid: eid,
      selLeave: selectedLeave,
      selDay: selectedDay,
      duration: duration,
      sDate: sDate,
      eDate: eDate,
      reason: reason,
      selSvId: selSvId,

    }, function (data) {


      VacLeave();
      showLeave();
      SickLeave();
   


    })
  }

  $("#selectLeave,#selectDay,#startDate,#endDate, #reason,#duration").val("");
  $("#p1,#p2,#p3,#p4,#p5,#pe,#p8").text("");
  $('#selectLeave').removeClass(".border border-danger");
  $('#selectDay').removeClass(".border border-danger");
  $('#startDate').removeClass(".border border-danger");
  $('#endDate').removeClass(".border border-danger");
  $('#reason').removeClass(".border border-danger");
  $('#fileUpload').removeClass(".border border-danger");
  $('#fileUpload').hide();
  $('#fileUpload').val("");
  $('#selectSv').removeClass(".border border-danger");




});
//Clear button
$(document).on('click', '#btn-clear', function () {

  $("#selectLeave,#selectDay,#startDate,#endDate,#reason").val("");

  $("#p1,#p2,#p3,#p4,#p5,#pe,#p8").text("");
  $('#selectLeave').removeClass(".border border-danger");
  $('#selectDay').removeClass(".border border-danger");
  $('#startDate').removeClass(".border border-danger");
  $('#endDate').removeClass(".border border-danger");
  $('#fileUpload').hide();
  $('#fileUpload').val("");
  $('#reason').removeClass(".border border-danger");
  $('#selectSv').removeClass(".border border-danger");
})

//Leave type selection
$(document).on('change', '#selectLeave', function () {
  var selectedLeave = $('#selectLeave').val();


  if (selectedLeave == 'vleave') {
    $('#fileUpload').hide();
  }
  else if (selectedLeave == 'sleave','mleave','pleave') {
    $('#fileUpload').show();

  }
})

//Day Type selection
$(document).on('change', '#selectDay', function () {
  var selectedDay = $('#selectDay').val();

  if (selectedDay == 'wday') {
    $('#endgroup,#p4').show();
    $('.startgroup').removeClass('col-12').addClass('col-6');
    $('#p3').removeClass('col-12').addClass('col-6');
  }
  else if (selectedDay == 'hday') {
    $('#endgroup,#p4').hide();
    $('.startgroup').removeClass('col-6').addClass('col-12');
    $('#p3').removeClass('col-6').addClass('col-12');
    $('#duration').val(0.5);
  }
})

$(document).on('click', '#orderByDate', function(){  
  $(this).toggleClass('desc');
  showLeave();

})

$(document).on('change', '#endDate', function () {
  BusinessDate();
})

$(document).on('change','#startDate', function(){
  var newEnd = $($('#endDate').val($(this).val())).val();
  BusinessDate();
  $("#endDate").attr('min', newEnd);
})

$(document).on('change', '#dbselLeave', function(){
  var dbselLeave = $('#dbselLeave').val();

  if (dbselLeave == 'eleave'){
    EmergencyLeave();
  }
  else if (dbselLeave == 'mleave'){
    MaternityLeave();
  }
  else if (dbselLeave == 'pleave'){
    PaternityLeave();
  }
  
});

$(document).on('mouseenter', '.vl-err', function () {
  $('#info').text('You have exceeded your maximum leaves!');
}).on('mouseleave', '.vl-err', function () {
  $('#info').text('');
})
$(document).on('mouseenter', '.sl-err', function () {
  $('#info1').text('You have exceeded your maximum leaves!');
}).on('mouseleave', '.sl-err', function () {
  $('#info1').text('');
})
$(document).on('mouseenter', '.ol-err', function () {
  $('#info2').text('You have exceeded your maximum leaves!');
}).on('mouseleave', '.ol-err', function () {
  $('#info2').text('');
})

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
  
}
isloadedLeaveForm="load";



//date validation
function dateValidation(){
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

function showLeave() {

  var eid = $('#eid').val();
  var selectLeave = $('#leave_select').val();   //////////////////pakipasok sa php for sorting
  var empGroup = empDetails['empGroup'];

  if ($('#orderByDate').hasClass('desc')){
    sort = 0; 
  }
  else{
    sort = 1;
  }

  $.post('ajax/showLeave.php', {
    eid: eid,
    sort: sort,
    approvers: approvers,
    empGroup:empGroup,


  }, function (data) {
    
    $('tbody').html(data);
    // tryLang();

  });
}



// count business days only
function BusinessDate() {
  var d1 = new Date($('#startDate').val());
  var d2 = new Date($('#endDate').val());
  var diff = getBusinessDatesCount(d1, d2);

  $('#duration').val(diff);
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
  let progressCircular = document.querySelector('.remaining');
  let value = document.querySelector(".remain");
  let start = 0;
  var empnum = empDetails['empNum'];
  var max = 7;
  var differ = 0;
  var secret = 0;
  var el = 0;

  $.post('ajax/countLeave.php', {
    l_eid: empnum,
    counter: counter,
    approvers: approvers,

  }, function (data) {
    
    el = max - data;


    if (el > max) {
      start = +max;//15
      differ = el - start;//20
      $('.lbl3').addClass('text-danger');
      $('.lbl3').append(`<button class='btn ol-err px-1 py-0 fs-4'><i class='bx bx-error '>
      </i> </button> `);
      $('.ol').append(`<span class=" text-danger  text-center  fw-bold mb-0 mt-2 justify-content-center"  role="alert"><p id="info2" class='bg-danger text-light rounded-1 fw-medium m-0'></p></span>  `);



      let progress = setInterval(() => {

        if (start < el) {
          secret++;
          progressEnd();
        }
        else {
          secret--;
          progressEnd();
        }

        function progressEnd() {
          value.textContent = `-${differ}`;

          progressCircular.style.background = `conic-gradient(#e60012 ${secret * 51.42857142857143}deg, #ffc107 0deg )`;

          if (secret == differ) {
            clearInterval(progress);
            el = "";
          }
        }
      }, 50);
    }
    else {
      let progress = setInterval(() => {

        start++;
        progressEnd();



        function progressEnd() {
          value.textContent = `${start}`;

          progressCircular.style.background = `conic-gradient(#ffc107 ${start * 51.42857142857143}deg, #d8d8d8 0deg)`;

          if (start == el) {
            clearInterval(progress);
            el = "";
          }
        }
      }, 50);
    }
  }

  );

}


function MaternityLeave() {

  var counter = 4;
  let progressCircular = document.querySelector('.remaining');
  let value = document.querySelector(".remain");
  let start = 0;
  var empnum = empDetails['empNum'];
  var max = 90;
  var differ = 0;
  var secret = 0;
  var ml = 0;

  $.post('ajax/countLeave.php', {
    l_eid: empnum,
    counter: counter,
    approvers: approvers,

  }, function (data) {
    
    ml = max - data;


    if (ml > max) {
      start = +max;//15
      differ = ml - start;//20
      $('.lbl3').addClass('text-danger');
      $('.lbl3').append(`<button class='btn ol-err px-1 py-0 fs-4'><i class='bx bx-error '>
      </i> </button> `);
      $('.ol').append(`<span class=" text-danger  text-center  fw-bold mb-0 mt-2 justify-content-center"  role="alert"><p id="info2" class='bg-danger text-light rounded-1 fw-medium m-0'></p></span>  `);



      let progress = setInterval(() => {

        if (start < ml) {
          secret++;
          progressEnd();
        }
        else {
          secret--;
          progressEnd();
        }

        function progressEnd() {
          value.textContent = `-${differ}`;

          progressCircular.style.background = `conic-gradient(#e60012 ${secret * 4}deg, #e91e63 0deg )`;

          if (secret == differ) {
            clearInterval(progress);
            ml = "";
          }
        }
      }, 50);
    }
    else {
      let progress = setInterval(() => {

        start++;
        progressEnd();



        function progressEnd() {
          value.textContent = `${start}`;

          progressCircular.style.background = `conic-gradient(#e91e63 ${start * 4}deg, #d8d8d8 0deg)`;

          if (start == ml) {
            clearInterval(progress);
            ml = "";
          }
        }
      }, 10);
    }
  }

  );

}


function PaternityLeave() {

  var counter = 5;
  let progressCircular = document.querySelector('.remaining');
  let value = document.querySelector(".remain");
  let start = 0;
  var empnum = empDetails['empNum'];
  var max = 9;
  var differ = 0;
  var secret = 0;
  var pl = 0;

  $.post('ajax/countLeave.php', {
    l_eid: empnum,
    counter: counter,
    approvers: approvers,

  }, function (data) {
    
    pl = max - data;


    if (pl > max) {
      start = +max;//15
      differ = pl - start;//20
      $('.lbl3').addClass('text-danger');
      $('.lbl3').append(`<button class='btn ol-err px-1 py-0 fs-4'><i class='bx bx-error '>
      </i> </button> `);
      $('.ol').append(`<span class=" text-danger  text-center  fw-bold mb-0 mt-2 justify-content-center"  role="alert"><p id="info2" class='bg-danger text-light rounded-1 fw-medium m-0'></p></span>  `);



      let progress = setInterval(() => {

        if (start < pl) {
          secret++;
          progressEnd();
        }
        else {
          secret--;
          progressEnd();
        }

        function progressEnd() {
          value.textContent = `-${differ}`;

          progressCircular.style.background = `conic-gradient(#e60012 ${secret * 40}deg, #3f51b5 0deg )`;

          if (secret == differ) {
            clearInterval(progress);
            pl = "";
          }
        }
      }, 50);
    }
    else {
      let progress = setInterval(() => {

        start++;
        progressEnd();



        function progressEnd() {
          value.textContent = `${start}`;

          progressCircular.style.background = `conic-gradient(#3f51b5 ${start * 40}deg, #d8d8d8 0deg)`;

          if (start == pl) {
            clearInterval(progress);
            pl = "";
          }
        }
      }, 50);
    }
  }

  );

}


var booked = '';
function SickLeave() {

  let progressCircular = document.querySelector('.booked');
  let value = document.querySelector(".book");
  let start = 0;
  var counter = 1;
  var empnum = empDetails['empNum'];
  var max = 15;
  var differ = 0;
  var secret = 0;
  var booked;


  $.post('ajax/countLeave.php', {
    l_eid: empnum,
    counter: counter,
    approvers: approvers,

  }, function (data) {
    
    booked = max - data;
  }
  );
    if (booked > max) {
      start = +max;//15
      differ = booked - start;//20
      $('.lbl2').addClass('text-danger');
      $('.lbl2').append(`<button class='btn sl-err px-1 py-0 fs-4'><i class='bx bx-error '>
      </i> </button> `);
      $('.sl').append(`<span class=" text-danger  text-center  fw-bold mb-0 mt-2 justify-content-center"  role="alert"><p id="info1" class='bg-danger text-light rounded-1 fw-medium m-0'></p></span>  `);



      let progress = setInterval(() => {

        if (start < booked) {
          secret++;
          progressEnd();
        }
        else {
          secret--;
          progressEnd();
        }

        function progressEnd() {
          value.textContent = `-${differ}`;

          progressCircular.style.background = `conic-gradient(#e60012 ${secret * 24}deg, #009688 0deg )`;

          if (secret == differ) {
            clearInterval(progress);
            booked = "";
          }
        }
      }, 50);
    }

    else {
      let progress = setInterval(() => {
        if (start < booked) {
          start++;
          progressEnd();
        }
        else {
          start--;
          progressEnd();
        }

        function progressEnd() {
          value.textContent = `${start}`;

          progressCircular.style.background = `conic-gradient(rgb(0,150,136) ${start * 24}deg, #d8d8d8 0deg)`;

          if (start == booked) {
            clearInterval(progress);
            booked = "";
          }
        }
      }, 50);
    }
  
}


function VacLeave() {

  let progressCircular = document.querySelector('.taken');
  let value = document.querySelector(".take");
  let start = 0;
  var empnum = empDetails['empNum'];
  var counter = 2;
  var max = 15;
  var differ = 0;
  var secret = 0;
  var taken;


  $.post('ajax/countLeave.php', {
    l_eid: empnum,
    counter: counter,
    approvers: approvers,

  }, function (data) {
    console.log(data);
    taken = max - data;
  }
  );
    if (taken > max) {
      start +=max;//15
      differ = taken - start;//20
      $('.lbl1').addClass('text-danger'); 
      $('.lbl1').append(` <button class='btn vl-err px-1 py-0 fs-4'><i class='bx bx-error '>
  </i> </button> `);
      $('.vl').append(`<span class=" text-danger  text-center  fw-bold mb-0 mt-2 justify-content-center"  role="alert"><p id="info" class='bg-danger text-light rounded-1 fw-medium  m-0'></p></span>  `);



      let progress = setInterval(() => {

        if (start < taken) {
          secret++;
          progressEnd();
        }
        else {
          secret--;
          progressEnd();
        }

        function progressEnd() {
          value.textContent = `-${differ}`;

          progressCircular.style.background = `conic-gradient(#e60012 ${secret * 24}deg, #009688 0deg )`;

          if (secret == differ) {
            clearInterval(progress);
            taken = "";
          }
        }
      }, 50);
    }
    else {
      let progress = setInterval(() => {

        if (start < taken) {
          start++;
         
          progressEnd();
        }
        else {
          start--;
       
          progressEnd();
        }

        function progressEnd() {
          value.textContent = `${start}`;

          progressCircular.style.background = `conic-gradient(rgb(0,150,136) ${start * 24}deg, #d8d8d8 0deg )`;

          if (start == taken) {
            clearInterval(progress);
            taken = '';
          }
        }
      }, 50);
      ;
    }
  
};

function addLeaveGender() {

  $($('#end').nextAll()).remove();
  $($('#end1').nextAll()).remove();
  $($('#end2').nextAll()).remove();
   

  if (empDetails['empGender'] == 'M') {
    $('#selectLeave').append(`<option value="pleave">Paternity Leave</option>`);
    $('#leave_select').append(`<option value="pleave">PATERNITY LEAVE</option>`);
    $('#dbselLeave').append(`<option value="pleave">PATERNITY LEAVE</option>`);
  }
  if (empDetails['empGender'] == 'F') {
    $('#selectLeave').append(`<option value="mleave">Maternity Leave</option>`);
    $('#dbselLeave').append(`<option value="mleave">MATERNITY LEAVE</option>`);
    $('#leave_select').append(`<option value="mleave">MATERNITY LEAVE</option>`);
  }
}

function getApprover(){
  $.post("ajax/getApprover.php",
  {
    empNum:empDetails['empNum'],
    empGroup:empDetails['empGroup'],
  },function (data) {
    approvers=data.trim();
      console.log('ito approvers')
      console.log(approvers)
      VacLeave();
    }
  );
}




