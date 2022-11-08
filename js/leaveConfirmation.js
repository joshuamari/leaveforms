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
      }
    },
  });
});

var isloadedLeaveConfirm = isloadedLeaveConfirm || "test";
if (isloadedLeaveConfirm != "load") {
    $(document).on("click", ".view-btn", function () { ///////ajax dito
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
      }
    );
    });

    var card;
    var idGlobal;
    var stat;
    $(document).on("click", ".accept-btn", function () {
        stat = "1";
        idGlobal = $(this).attr("data-sid");
    });

    $(document).on('click', '.accept-confirm', function () { ///////////ajax dito
        var empId = empDetails['empNum'];
        var empRole = empDetails['empRole'];
        var val=`${stat}_${empId}`; 
        
        $.post('ajax/status.php', {
            
            val: val,
            sid: idGlobal,
        }, function (data) {
            console.log(data);
            getData();
            leaveToday();
            countDashboard();
    
            $('.btn-close').click();
        });
    
    });
    
    $(document).on('click', '.reject-btn', function () {
        stat = '0';
        idGlobal = $(this).attr('data-sid');
    });

    $(document).on('click', '.reject-confirm', function () { //////////// ajax dito
        var empId = empDetails['empNum'];
        var val=`${stat}_${empId}`;
        var rejectReason = $('#rejectReason').val();
        var errorCheck = 0;

        if (rejectReason == ''){
            $('#p5').text('Please input reason');
            $('#rejectReason').addClass(".border border-danger");
            errorCheck++;
        }
        
        if (errorCheck > 0) {
            return;
          }
        else {

            $.post('ajax/status.php', {
                reason: rejectReason,
                val: val,
                sid: idGlobal,
            }, function (data) {
                getData();
                countDashboard();
    
                $('.btn-close').click();
            });
        }
    });

    $(document).on('click','#cancel',function(){
        $('#p5').text('');
        $('#rejectReason').val('');
        $('#rejectReason').removeClass(".border border-danger");
    });

    $(document).on('click','#cancel1',function(){
        $('#p5').text('');
        $('#rejectReason').val('');
        $('#rejectReason').removeClass(".border border-danger");
    });

    $(document).on('click', '#c-pending' , function(){
        $('.pending').addClass('active');
        $('.accepted').removeClass('active');
        $('.rejected').removeClass('active');
        $('.all').removeClass('active');
        card = 'pending';
    
        getData();
    });
    
    $(document).on('click', '#c-accepted' , function(){
        $('.pending').removeClass('active');
        $('.accepted').addClass('active');
        $('.rejected').removeClass('active');
        $('.all').removeClass('active');
        card = 'accepted';
      
        getData();   
    });
    
    $(document).on('click', '#c-rejected' , function(){
        $('.pending').removeClass('active');
        $('.accepted').removeClass('active');
        $('.rejected').addClass('active');
        $('.all').removeClass('active');
        card = 'rejected';
      
        getData();
    
    
    });
    
    $(document).on('click', '#c-all' , function(){
        $('.pending').removeClass('active');
        $('.accepted').removeClass('active');
        $('.rejected').removeClass('active');
        $('.all').addClass('active');
        card = 'all';
        getData();
    });

    
$(document).on('change', '#leave_select' , function(){
    getData();
});

$(document).on('click', '#view-attachment', function(){ ////////////eto pangshow ng attachment
    $('#attachment').modal('show');
    $('#viewImage').prop('src', this.src);
});

$(document).on('click', '#orderByDateD', function(){  
    $(this).toggleClass('desc');
    getData();
});

$(document).on('search', '#searchbar', function(){
    getData();
});

$(document).on('keyup', '#searchbar', function(){
    getData();
});

$(document).on('keypress', '#searchbar', function(e){ //searchbox validation
    var key = e.keyCode;

    if (!((key >= 65 && key <= 90)//uppercase letters
        || (key >= 97 && key <= 122))//lowercase letters
        && key != 8 && key != 32 && key != 46) { //backspace, space, period
        e.preventDefault();
    }
    //one decimal only
    if (e.which == 46) {
        if ($(this).val().indexOf('.') != -1) {
            return false;
        }
    }
   
});
}
isloadedLeaveConfirm = "load";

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
  return;
  $.post(
    "ajax/dashboard.php",
    {
      leave: selectLeave,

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
