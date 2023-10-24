var clickDetails = [];
var allAccess=['121','464','465','487'];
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
          getGroups();
          getData();
          checkClick();
          if(!allAccess.includes(empDetails['empNum'])){
            $('button').hide();
          }
        }
      },
    });
  });
  //tooltip initialize
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
  })
  
  var isloadedLeaveCount = isloadedLeaveCount || "test";
  if (isloadedLeaveCount != "load") {

    $(document).on('click','.edit-btn', function(){
        var getTR = $($(this).parents()[1]).children();
        var countId = $(getTR[0]).text();
        var vlcount = $(getTR[3]).text();
        var slcount = $(getTR[4]).text();
        var elcount = $(getTR[5]).text();
        var mplcount = $(getTR[6]).text();
        var ptblcount = $(getTR[7]).text();
        var getTD = getTR[8];
        
        // $(getTR[7]).html(`<input id='${empUId}_edit'>`);
        $(getTR[3]).html(`<input value='${vlcount}' sid='${countId}'>`);
        $(getTR[4]).html(`<input value='${slcount}' sid='${countId}'>`);
        $(getTR[5]).html(`<input value='${elcount}' sid='${countId}'>`);
        $(getTR[6]).html(`<input value='${mplcount}' sid='${countId}'>`);
        $(getTR[7]).html(`<input value='${ptblcount}' sid='${countId}'>`);
        
    
        $($('tbody').find('button')).prop('disabled',true);//to disable all other edit and del btn

        $(getTD).html(`<button type='button' class='save-btn col-3'data-bs-toggle='tooltip' data-bs-placement="bottom" title='Save'>
        <i class='bx bx-save' ></i>
        </button> <button type='button' class='cancel-btn col-3' data-bs-toggle='tooltip' data-bs-placement="bottom" title='Cancel'>
        <i class='fa fa-ban' ></i>
        </button>`);

    });

    $(document).on('click', '.save-btn', function(){ /////////no php

        var getTR1 = $(this).parents()[1];
        var getTD1 = $(getTR1).children();
        
        var countId = $(getTR1).attr('data-sid');
        var vlcount = $($(getTD1[3]).children()).val();
        var slcount = $($(getTD1[4]).children()).val();
        var elcount = $($(getTD1[5]).children()).val();
        var mplcount = $($(getTD1[6]).children()).val();
        var ptblcount = $($(getTD1[7]).children()).val();
    

        console.log( 
          
            vlcount,
            slcount,
            elcount,
            mplcount,
            ptblcount)
            
            

            $.post('ajax/editConfirmedLeaveCount.php', {
            sid: countId,
            vlcount: vlcount,
            slcount: slcount,
            elcount: elcount,
            mplcount: mplcount, 
            ptblcount: ptblcount
        }, function (data) {
          
            getData();
        })
    });

    $(document).on('click','.cancel-btn', function(){
      getData();
    })

    $(document).on('click','.delete-btn', function(){ //kulang pa
      $('#rejectModal').modal('show');
    })
  
  
  $(document).on('click', '#orderByEmpNum', function(){  
      $(this).toggleClass('desc');
      getData();
  });

  $(document).on('click', '#cancelCredit', function(){
    $('#addCredits').modal('hide');
  })
  $(document).on('click', '#creditBtn', function(){
    $.ajax({
      url: "ajax/reConfirm.php",
      success: function () {
        $('#cancelCredit').click();
        checkClick();
        getData();
      }
    });
  })
  
  $(document).on('search', '#lc_searchbar', function(){
      getData();
  });
  
  $(document).on('keyup', '#lc_searchbar', function(){
      getData();
  });
  
  $(document).on('keypress', '#lc_searchbar', function(e){ //searchbox validation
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
  $(document).on('change','#group-select',function(){
    getData();
  });
  }
  isloadedLeaveCount = "load";
  
  function getData() {
    $.ajaxSetup({async: false});
    var search = $("#lc_searchbar").val();
    var sort = '';
    var eGrp=$('#group-select').val();
    if ($("#orderByEmpNum").hasClass("desc")) {
      sort = 0;
    } else {
      sort = 1;
    }

    $.post(
      "ajax/confirmedLeaveCount.php",
      {
      
        sort: sort,
        search: search,
        eGrp:eGrp
      },
      function (data) {
        $(".leaveApp-body").html(data);
      }
    );
    $.ajaxSetup({async: true});
  }
  function getGroups(){
    $.ajaxSetup({async: false});
    $.post("ajax/getGroups.php",
    {
      mode:0,
      empNum:empDetails['empNum']
    },function(data,status){
      
      $('#group-select').html(data);
      $('#group-select').prop('selectedIndex',0);
    });
    $.ajaxSetup({async: true});
  }
  function checkClick(){
    $.ajax({
      url: "ajax/clickAccumulationCheck.php",
      success: function (data) {
        clickDetails=$.parseJSON(data);
        if(clickDetails['clickVal']==1){
          $('#credit').attr('disabled',true);
        }
      }
    });
  }
  