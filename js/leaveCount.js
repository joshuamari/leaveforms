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
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
  })
  
  var isloadedLeaveConfirm = isloadedLeaveConfirm || "test";
  if (isloadedLeaveConfirm != "load") {

    $(document).on('click','.edit-btn', function(){
        var getTR = $($(this).parents()[1]).children();
        var vlcount = $(getTR[3]).text();
        var slcount = $(getTR[4]).text();
        var elcount = $(getTR[5]).text();
        var mplcount = $(getTR[6]).text();

        $(getTR[3]).html(`<input value='${vlcount}' id='${vlcount}'>`);
        $(getTR[4]).html(`<input value='${slcount}' id='${slcount}'>`);
        $(getTR[5]).html(`<input value='${elcount}' id='${elcount}'>`);
        $(getTR[6]).html(`<input value='${mplcount}' id='${mplcount}'>`);
        

        // $($('tbody').find('button')).prop('disabled',true);//to disable all other edit and del btn
    
        $($(getTR[7]).children()[0]).html(`<button type='button' class='save-btn col-3' data-sid=" . $l_id . ">
        <i class='bx bx-save' data-bs-toggle='tooltip' data-bs-placement="bottom" title='save'></i>
    </button>`);
        $($(getTR[7]).children()[1]).html(`<button type='button' class='delete-btn col-3' data-bs-toggle='modal' data-bs-target='#rejectModal' data-sid=" . $l_id . ">
        <i class='bx bx-trash' data-bs-toggle='tooltip' data-bs-placement="bottom" title='delete'></i>
    </button>`);    
    
    });

    $(document).on('click', '.save-btn', function(){ /////////no php

        var getTR = $($(this).parents()[1]).children();
        
        var empUId = $(getTR[0]).text();
        var vlcount = $($(getTR[3]).children()[0]).text();
        var slcount = $($(getTR[4]).children()[0]).val();
        var elcount = $($(getTR[5]).children()[0]).val();
        var mplcount = $($(getTR[6]).children()[0]).val();
    

        console.log(empUId, 
            vlcount,
            slcount,
            elcount,
            mplcount)
            return;

            $.post('ajax/edit.php', {
            sid: empUId,
            vlcount: vlcount,
            slcount: slcount,
            elcount: elcount,
            mplcount: mplcount, 
        }, function () {
            showNames();
        })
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
  