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
                $('#selectSv').val(empDetails['empFName'] + " " + empDetails['empSName']);

                showLeave();
                adminCheck();

               
            }
        }
    })


    // takenLeave();

})

$(document).on('change','#selectEmp', function(){
    var id = $('.member:selected').attr('dataid');

    $('#enum').val(id);
    addLeaveGender();

})



$(document).on('click', '#btn-apply', function () {
    // console.log("button clicked");
    var selectedEmp = $('#selectEmp').val();
    var eid = $('#enum').val();
    var selectedLeave = $('#selectLeave').val();
    var selectedDay = $('#selectDay').val();
    var duration = $('#duration').val();
    var sDate = $('#startDate').val();
    var eDate = $('#endDate').val();
    var reason = $('#reason').val();
    var fUp = $('#fileUpload').val();
    var selSvId = empDetails['empNum'];




    var errorCheck = 0;

    if (selectedEmp == null) {
        $('#p9').text('Please select Employee');
        $('#selectEmp').addClass(".border border-danger");
        errorCheck++;
    }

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

    console.log(errorCheck)
    if (errorCheck > 0) {
        return;
    }
    else {

        $.post('ajax/apply.php', {
            selectedEmp:selectedEmp,
            eid: eid,
            selLeave: selectedLeave,
            selDay: selectedDay,
            sDate: sDate,
            eDate: eDate,
            reason: reason,

            selSvId: selSvId,

        }, function (data) {
            console.log(data)
            $('#appliedModal').modal('show');

        })
    }

    $("#selectLeave,#selectDay,#startDate,#endDate, #reason,#duration, #selectEmp, #enum").val("");
    $("#p1,#p2,#p3,#p4,#p5,#pe,#p8,#p9").text("");
    $('#selectLeave').removeClass(".border border-danger");
    $('#selectDay').removeClass(".border border-danger");
    $('#startDate').removeClass(".border border-danger");
    $('#endDate').removeClass(".border border-danger");
    $('#reason').removeClass(".border border-danger");
    $('#fileUpload').removeClass(".border border-danger");
    $('#fileUpload').hide();
    $('#fileUpload').val("");
    $('#selectSv').removeClass(".border border-danger");
    $('#selectEmp').removeClass(".border border-danger");



});
//Clear button
$(document).on('click', '#btn-clear', function () {

    $("#selectLeave,#selectDay,#startDate,#endDate,#reason,#duration, #selectEmp,#enum").val("");

    $("#p1,#p2,#p3,#p4,#p5,#pe,#p8,#p9").text("");
    $('#selectLeave').removeClass(".border border-danger");
    $('#selectDay').removeClass(".border border-danger");
    $('#startDate').removeClass(".border border-danger");
    $('#endDate').removeClass(".border border-danger");
    $('#fileUpload').hide();
    $('#fileUpload').val("");
    $('#reason').removeClass(".border border-danger");
    $('#selectSv').removeClass(".border border-danger");
    $('#selectEmp').removeClass(".border border-danger");
})
//Leave type selection

$(document).on('change', '#selectLeave', function () {
    var selectedLeave = $('#selectLeave').val();


    if (selectedLeave == 'vleave') {
        $('#fileUpload').hide();
    }
    else if (selectedLeave == 'sleave', 'mleave', 'pleave') {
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




function showLeave() {
    // $.ajax({url: "ajax/showNames.php",success: function(result){
    //     $("tbody").html(result)
    // }});
    var eid = $('#eid').val();
    var selectedLeave = $('#selectLeave').val();
    var duration = $('#duration').val();
    var sDate = $('#startDate').val();
    var eDate = $('#endDate').val();

    var dtToday = new Date();
    var month = dtToday.getMonth() + 1;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();
    if (month < 10) {
        month = '0' + month.toString();
    }
    if (day < 10) {
        day = '0' + day.toString();
    }

    var todate = year + '-' + month + '-' + day;

    $.post('ajax/showLeave.php', {
        eid: eid,
        selLeave: selectedLeave,
        totduration: duration,
        sDate: sDate,
        eDate: eDate,
        todate: todate,


    }, function (data) {

        $('tbody').html(data);
        tryLang();

    });
}

//date validation
$(document).ready(function () {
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

    $('#startDate').change(function () {
        var newEnd = $($('#endDate').val($(this).val())).val();
        BusinessDate();
        $("#endDate").attr('min', newEnd);
    })

    $(document).on('change', '#endDate', function () {
        BusinessDate();
    })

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



})
// count business days only
function BusinessDate() {
    var d1 = new Date($('#startDate').val());
    var d2 = new Date($('#endDate').val());
    var diff = getBusinessDatesCount(d1, d2);

    $('#duration').val(diff)
}
const getBusinessDatesCount = (startDate, endDate) => {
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
//panglagay sa table
function tryLang() {

    var getTRs = $('tbody').children();
    var selectedDay = $('#selectDay').val();


    for (let x = 0; x < getTRs.length; x++) {
        var sDate = new Date($($(getTRs[x]).children()[2]).text());
        var eDate = new Date($($(getTRs[x]).children()[3]).text());
        $($(getTRs[x]).children()[4]).text(getBusinessDatesCount(sDate, eDate));
    }
}



function addLeaveGender() {
    var gender = $('.member:selected').attr('gender');

    $($('#end').nextAll()).remove();
   
    if (gender == 'M') {
        $('#selectLeave').append(`<option value="pleave">Paternity Leave</option>`);
    }
    if (gender == 'F') {
        $('#selectLeave').append(`<option value="mleave">Maternity Leave</option>`);
    }

}



var adGroup = [];
function adminCheck() {

    var admin = '';
    // var empId = empDetails['empNum'];
    var empId = '61';
    // var process ='2';

    $.post('ajax/adminCheck.php', {
        empId: empId,
    }, function (data) {

        adGroup = $.parseJSON(data);
        if (adGroup.length < 1) {
            $('#dashboard').hide();
        }
        $.post('ajax/memberShow.php', {
            adGroup: adGroup,
            empId: empId,
            
        }, function (data) {
            
            $('#selectEmp').append(data);

        });
    });
}