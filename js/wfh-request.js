$(document).ready(function () {
    $('#others1').hide();
    $('#other1').hide();
    dateValid();
    dateToday()


    $.ajax({
        url: "Includes/checkLogin.php", success: function (data) { //ajax to check if user is logged in
            empDetails = $.parseJSON(data);

            if (empDetails.length < 1) {
                window.location.href = rootFolder + '/KDTPortalLogin'; //if result is 0, redirect to log in page
            }
            else {
                console.log(empDetails);
                console.log("logged in: employee#" + empDetails['empNum']);//if result is not 0, store employee number in global variable
                console.log("logged in : firstname" + empDetails['empFName'] + " " + empDetails['empSName']);
                console.log("logged in : group" + empDetails['empGroup']);

                $('#grp').val(empDetails['empGroup']);
                $('#eid').val(empDetails['empNum']);
                $('#ename').val(empDetails['empFName'] + " " + empDetails['empSName']);

            }
        }
    })
});


$(document).on('change', 'input[name=option]', function () {

    var tryyy = $('input[name=option]:checked').val();

    if (tryyy == '1') {
        $('#others1').hide();
    }
    else {
        $('#others1').show();
    }

});
$(document).on('change', 'input[name=yes]', function () {

    var try2 = $('input[name=yes]:checked').val();

    if (try2 == '1') {
        $('#other1').hide();
    }
    else {
        $('#other1').show();
    }
});

$(document).on('change', '#endDate', function () {
    BusinessDate();
});
$(document).on('click', '#btn-clear', function () {
    $('#startDate').val("");
    $('#endDate').val("");
    $('#duration').val("");
    $('#other1').val("");
    $('#others1').val("");
    $('#points').removeAttr('checked');
    $('#points1').removeAttr('checked');
    $('#points2').removeAttr('checked');
    $('#points3').removeAttr('checked');
    $('#points4').removeAttr('checked');
    $('#points5').removeAttr('checked');
    $('#points6').removeAttr('checked');
    $('#p1, #p2, #p3, #p4, #p5').text('');
    $("input[name='points']").removeClass(".border border-danger");
    $('#startDate').removeClass(".border border-danger");
    $('#endDate').removeClass(".border border-danger");
    $('.notdef, .notdef1').removeAttr('checked');
    $('.def, .def1').prop('checked',true);
    $('#other1, #others1').hide();
    $('#other1, #others1').removeClass(".border border-danger");

});


$(document).on('click', '#btn-apply', function () {
    var ename = $('#ename').val();
    var eid = $('#eid').val();
    var sDate = $('#startDate').val();
  
    var eDate = $('#endDate').val();
    var datefiled = $('#d-today').val();
    var points = [];
    var reason = $("input[name='yes']:checked").val();
    var ret = $("input[name='option']:checked").val();
    var txt1 = $('#other1').val();
    var txt2 = $('#others1').val();

    $("input:checkbox[name='points']:checked").each(function () {
        points.push($(this).val());

    });
    points.join(', ');
    

    var errorCheck = 0;

    if (points == "") {
        $('#p3').text('Please select conditions');
        $("input[name='points']").addClass(".border border-danger");
        errorCheck++;
    }
    if (sDate == '') {

        $('#p1').text('Please select start date');
        $('#startDate').addClass(".border border-danger");
        errorCheck++;

    }
    if (eDate == "") {
        $('#p2').text('Please select end date');
        $('#endDate').addClass(".border border-danger");
        errorCheck++;
    }
    if (reason == 2) {
        if(txt1 == ''){
            $('#p4').text('Please state reason');
            $('#other1').addClass(".border border-danger");
            errorCheck++;
        } 
        reason = $('#other1').val();

    }
    if (ret == 2) {
        if(txt2 == ''){
            $('#p5').text('Please state reason');
            $('#others1').addClass(".border border-danger");
            errorCheck++;
        } 
        ret = $('#others1').val();
    }



    console.log(errorCheck)
    if (errorCheck > 0) {
        return;
    }

    else {
        
        $.post('ajax/it/wfh.php', {
            points: points,
            datefiled: datefiled,
            ename: ename,
            eid: eid,
            sDate: sDate,
            eDate: eDate,
            reason: reason,
            ret: ret,

        }, function (data) {
            console.log(data);
            $('#appliedModal').modal('show');
            $('#btn-clear').click();
        })
        
    }



});


function countPoints() {
    var points = [];
    $("input:checkbox[name='points']:checked").each(function () {
        points.push($(this).val());

    });
    points.join(', ');
}

//count date
function BusinessDate() {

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
    var d1 = new Date($('#startDate').val());
    var d2 = new Date($('#endDate').val());
    var diff = getBusinessDatesCount(d1, d2);

    $('#duration').val(diff);

}
//date today
function dateToday() {
    var d = new Date();

    var month = d.getMonth() + 1;
    var day = d.getDate();

    var output =  d.getFullYear()+ '-' + (month < 10 ? '0' : '') + month + '-' + (day < 10 ? '0' : '') + day; 

    $('#d-today').val(output);

}



//no weeknd and past dates
function dateValid() {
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

    var minDate = year + '-' + month + '-' + day;
    $("#startDate").attr('min', minDate);

    $('#startDate').change(function () {
        var newEnd = $($('#endDate').val($(this).val())).val();
        BusinessDate();
        $("#endDate").attr('min', newEnd);
    });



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
