$(document).ready(function () {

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
                $('#eid').val(empDetails['empNum']);
                $('#ename').val(empDetails['empFName'] + " " + empDetails['empSName']);



                $('#empNum').val(empDetails['empNum']);
                dateToday();
            }
        }
    })
    //no weekends
    const picker = document.getElementById('targetDate');

    picker.addEventListener('input', function (e) {
        var day = new Date(this.value).getUTCDay();
        if ([6, 0].includes(day)) {
            e.preventDefault();
            this.value = '';
            alert('Weekends not allowed');
        }
    });

})

//date today
function dateToday() {
    var d = new Date();

    var month = d.getMonth() + 1;
    var day = d.getDate();

    var output = (day < 10 ? '0' : '') + day + '/' + (month < 10 ? '0' : '') + month + '/' + d.getFullYear();

    $('#d-today').val(output);

}

$(document).on('click', '#btn-preview', function () {
    var ename = $('#ename').val();
    var eid = $('#eid').val();
    var reason = $('#reason').val();
    var targetDate = $('#targetDate').val();
    var datefiled = $('#d-today').val();

    var errorCheck = 0;

    $('#d-today1').html(datefiled);
    $('#t-area').html(reason);
    $('#targetDate1').html(targetDate);
    $('#name1').html(ename);
    $('#empnum1').html(eid);



    if (reason == "") {
        $('#p1').text('Please state reason');
        $('#reason').addClass(".border border-danger");
        errorCheck++;
    }
    if (targetDate == '') {

        $('#p2').text('Please select a date');
        $('#targetDate').addClass(".border border-danger");
        errorCheck++;

    }
    console.log(errorCheck)
    if (errorCheck > 0) {
        return;
    }

    else {
        $('#previewModal').modal('show');
    }
    // else{
    //     $.post('ajax/it/apply.php', {
    //         ename: ename,
    //         eid: eid,
    //         targetDate: targetDate,
    //         reason: reason,
    //         datefiled:datefiled,

    //       }, function (data) {
    //         console.log(data)


    //       })
    //     }
}
);

$(document).on('click', '#btn-apply', function () {
    var ename = $('#ename').val();
    var eid = $('#eid').val();
    var reason = $('#reason').val();
    var targetDate = $('#targetDate').val();
    var change = '';

    var form = 'replacement';

    $.post('ajax/it/apply.php', {
        form: form,
        ename: ename,
        eid: eid,
        targetDate: targetDate,
        reason: reason,
        change: change,


    }, function (data) {
        console.log(data);
        
            $('.btn-close').click();
            $('#appliedModal').modal('show');
       

    })
    $('#btn-clear').click();

});


//Clear button
$(document).on('click', '#btn-clear', function () {

    $("#reason,#targetDate").val("");

    $("#p1,#p2,#p3").text("");
    $('#reason').removeClass(".border border-danger");
    $('#targetDate').removeClass(".border border-danger");

})




////////////////////REPRINT////////////////////////////

$(document).on('click', '#btn-print-preview', function () {
    var ename = $('#ename').val();
    var eid = $('#eid').val();
    var reason = $('#reason').val();
    var targetDate = $('#targetDate').val();
    var datefiled = $('#d-today').val();

    var errorCheck = 0;

    $('#d-today1').html(datefiled);
    $('#t-area').html(reason);
    $('#targetDate1').html(targetDate);
    $('#name1').html(ename);
    $('#empnum1').html(eid);



    if (reason == "") {
        $('#p1').text('Please state reason');
        $('#reason').addClass(".border border-danger");
        errorCheck++;
    }
    if (targetDate == '') {

        $('#p2').text('Please select a date');
        $('#targetDate').addClass(".border border-danger");
        errorCheck++;

    }

    console.log(errorCheck)
    if (errorCheck > 0) {
        return;
    }

    else {
        $('#previewPrintModal').modal('show');
    }
    // else{
    //     $.post('ajax/it/apply.php', {
    //         ename: ename,
    //         eid: eid,
    //         targetDate: targetDate,
    //         reason: reason,
    //         datefiled:datefiled,

    //       }, function (data) {
    //         console.log(data)


    //       })
    //     }
}
);

//Clear button
$(document).on('click', '#btn-print-clear', function () {

    $("#reason,#targetDate").val("");

    $("#p1,#p2,#p3").text("");
    $('#reason').removeClass(".border border-danger");
    $('#targetDate').removeClass(".border border-danger");

})

$(document).on('click', '#btn-print-apply', function () {
    var ename = $('#ename').val();
    var eid = $('#eid').val();
    var reason = $('#reason').val();
    var targetDate = $('#targetDate').val();
    var form = 'reprint';
    var change = '';

    $.post('ajax/it/apply.php', {
        form: form,
        ename: ename,
        eid: eid,
        targetDate: targetDate,
        reason: reason,
        change: change,


    }, function (data) {
        console.log(data);
            $('.btn-close').click();
            $('#appliedModal').modal('show');
        
        
    })
    $('#btn-print-clear').click();

});

////////////////////HEADSET AND WEBCAM////////////////////////////

$(document).on('click', '#btn-hw-preview', function () {
    var ename = $('#ename').val();
    var eid = $('#eid').val();
    var reason = $('#reason').val();
    var targetDate = $('#targetDate').val();
    var datefiled = $('#d-today').val();
    var change = $('input[name="change"]:checked').val();



    // var change = $('input[name="change"]:checked').val();
    // alert(change);

    var errorCheck = 0;

    $('#d-today1').html(datefiled);
    $('#t-area').html(reason);
    $('#targetDate1').html(targetDate);
    $('#name1').html(ename);
    $('#empnum1').html(eid);
    $('#change').html(change);


    if (change == undefined) {
        $('#p4').text('Please select one');
        $('.rdbtn').addClass("border border-danger rounded");
        errorCheck++;
    }
    if (reason == "") {
        $('#p1').text('Please state reason');
        $('#reason').addClass(".border border-danger");
        errorCheck++;
    }
    if (targetDate == '') {

        $('#p2').text('Please select a date');
        $('#targetDate').addClass(".border border-danger");
        errorCheck++;

    }

    console.log(errorCheck)
    if (errorCheck > 0) {
        return;
    }

    else {
        $('#previewhwModal').modal('show');
    }
}
);

//Clear button
$(document).on('click', '#btn-hw-clear', function () {

    $("#reason,#targetDate").val("");

    $("#p1,#p2,#p3,#p4").text("");
    $('#reason').removeClass(".border border-danger");
    $('#targetDate').removeClass(".border border-danger");

    $('.rdbtn').removeClass("border border-danger rounded");
    
    $('#webcam').removeAttr('checked');
    $('#headset').removeAttr('checked');
})

$(document).on('click', '#btn-hw-apply', function () {
    var ename = $('#ename').val();
    var eid = $('#eid').val();
    var reason = $('#reason').val();
    var targetDate = $('#targetDate').val();
    var form = 'headset-webcam';
    var change = $('input[name="change"]:checked').val();

    $.post('ajax/it/apply.php', {
        form: form,
        ename: ename,
        eid: eid,
        targetDate: targetDate,
        reason: reason,
        change: change,
        


    }, function (data) {
        console.log(data);
            $('.btn-close').click();
            $('#appliedhwModal').modal('show');
        
        
    })
    $('#btn-hw-clear').click();

});

