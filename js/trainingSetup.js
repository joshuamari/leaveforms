
$(document).ready(function () {

dateToday();
dateValid() 


    $.ajax({
        url: "Includes/checkLogin.php", success: function (data) { //ajax to check if user is logged in
            empDetails = $.parseJSON(data);

            if (empDetails.length < 1) {
                window.location.href = rootFolder + '/KDTPortalLogin'; //if result is 0, redirect to log in page
            }
            else {
                console.log(empDetails);
                console.log("logged in: employee#" + empDetails['empNum']);//if result is not 0, store employee number in global variable
                console.log("logged in : " + empDetails['empFName'] + " " + empDetails['empSName']);
                $('#eid').val(empDetails['empNum']);
                $('#ename').val(empDetails['empFName'] + " " + empDetails['empSName']);

           }
        }
    })
})

$(document).on('click', '#btn-preview', function(){
    var eid = empDetails['empNum'];
    var ttitle = $('#trainingTitle').val();
    var sdate = $('#sDate').val();
    var edate = $('#eDate').val();
    var ttime = $('#time').val();
    var tinstructor = $('#trainingInst').val();
    var tloc = $('#trainingLoc').val();
    var soft = $('#trainingSoftw').val();

})
$(document).on('change','#selBU', function(){

    
    var empBU = $(this).val();


    $.post('ajax/it/empSort.php', {
        empBU:empBU,
    }, function (data) {
        
        $('#empList').html(data);
    });

})
const addTR = ` <tr class="emprow">
<td>1</td>

<td>
    <select class="form-select selBU">  
        <option value="">Select BU</option>
        <option value="ACT">ACT</option>
        <option value="ADM">ADM</option>
        <option value="ANA">ANA</option>
        <option value="BOI">BOI</option>
        <option value="CEM">CEM</option>
        <option value="CHE">CHE</option>
        <option value="CIV">CIV</option>
        <option value="CRY">CRY</option>
        <option value="EE">EE</option>
        <option value="ENV">ENV</option>
        <option value="ETCL">ETCL</option>
        <option value="IT">IT</option>
        <option value="KHI-ITS">KHI-ITS</option>
        <option value="MHAH">MHAH</option>
        <option value="MIL">MIL</option>
        <option value="MNG">MNG</option>
        <option value="MPM">MPM</option>
        <option value="PIP">PIP</option>
        <option value="SYS">SYS</option>
        <option value="TEG">TEG</option>
    </select>
</td>
<td><input  class="form-control empName" list="empList" id="" placeholder="Employee Name"></td>

<td><input type="text addSoft" class="form-control" id=""></td>
<td><button class="btn btn-danger" id=""><i class="fa fa-trash"></i></td>
</tr>`



function dateToday() {
    var d = new Date();

    var month = d.getMonth() + 1;
    var day = d.getDate();

    var output = (day < 10 ? '0' : '') + day + '/' + (month < 10 ? '0' : '') + month + '/' + d.getFullYear();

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
    $("#sDate").attr('min', minDate);

    $('#stDate').change(function () {
        var newEnd = $($('#eDate').val($(this).val())).val();
        BusinessDate();
        $("#eDate").attr('min', newEnd);
    });



    const picker = document.getElementById('sDate');
    const picker1 = document.getElementById('eDate');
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