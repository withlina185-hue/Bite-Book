/*Banan Shatnawi*/

var form = document.getElementById("rev_form");
var dateInput = document.getElementById("rev_date");
var timeInput = document.getElementById("rev_time");
var msgEl = document.getElementById("msg");

function format(num) {
    if (num < 10) {
        return "0" + num;
    }
    return "" + num;
}

var now = new Date();
var todaydate = now.getFullYear() + "-" + format(now.getMonth() + 1) + "-" + format(now.getDate());

dateInput.min = todaydate;

form.onsubmit = function (e) {
    var live = new Date();
    var liveTime = format(live.getHours()) + ":" + format(live.getMinutes());

    if (dateInput.value === todaydate && timeInput.value < liveTime) {
        e.preventDefault();
        msgEl.textContent = "Please choose a time from now onward.";
        return false;
    }
};
