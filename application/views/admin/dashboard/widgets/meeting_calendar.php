<div id="cal" class="tw-bg-white panel_s tw-rounded-md" style="display: block;margin: 0;padding: 2rem; width: 100%;">
    <header>
        <h4 class="tw-text-center">Sales Review Meeting Calendar 2024-25</h4>
    </header>
    <table class="tw-mt-5 tw-mx-auto">
        <tr>
            <td>
                <div class="day"></div>
                <div class="day">Mon</div>
                <div class="day">Tue</div>
                <div class="day">Wed</div>
                <div class="day">Thu</div>
                <div class="day">Fri</div>
                <div class="day">Sat</div>
                <div class="day">Sun</div>
                <div class="day">Mon</div>
                <div class="day">Tue</div>
                <div class="day">Wed</div>
                <div class="day">Thu</div>
                <div class="day">Fri</div>
                <div class="day">Sat</div>
                <div class="day">Sun</div>
                <div class="day">Mon</div>
                <div class="day">Tue</div>
                <div class="day">Wed</div>
                <div class="day">Thu</div>
                <div class="day">Fri</div>
                <div class="day">Sat</div>
                <div class="day">Sun</div>
                <div class="day">Mon</div>
                <div class="day">Tue</div>
                <div class="day">Wed</div>
                <div class="day">Thu</div>
                <div class="day">Fri</div>
                <div class="day">Sat</div>
                <div class="day">Sun</div>
                <div class="day">Mon</div>
                <div class="day">Tue</div>
                <div class="day">Wed</div>
                <div class="day">Thu</div>
                <div class="day">Fri</div>
                <div class="day">Sat</div>
                <div class="day">Sun</div>
                <div class="day">Mon</div>
            </td>
            <td>
                <table id="months">
                    <tr id="mtoprow">
                        <td class="mc" valign="top"><span id="p0"></span></td>
                        <td class="mc" valign="top"><span id="p1"></span></td>
                        <td class="mc" valign="top"><span id="p2"></span></td>
                        <td class="mc" valign="top"><span id="p3"></span></td>
                        <td class="mc" valign="top"><span id="p4"></span></td>
                        <td class="mc" valign="top"><span id="p5"></span></td>
                        <td class="mc" valign="top"><span id="p6"></span></td>
                        <td class="mc" valign="top"><span id="p7"></span></td>
                        <td class="mc" valign="top"><span id="p8"></span></td>
                        <td class="mc" valign="top"><span id="p9"></span></td>
                        <td class="mc" valign="top"><span id="p10"></span></td>
                        <td class="mc" valign="top"><span id="p11"></span></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</div>
<div id="tmp">
    <span id="m0" style="display:none">
        <div class="months">
            <div class="mo">Month</div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
            <div class="dt"></div>
        </div>
    </span>
</div>

<script>
    var today = new Date();
    var year = today.getUTCFullYear();
    var month = today.getUTCMonth();
    var day = today.getUTCDate();
    var hour = today.getHours();
    var minute = today.getMinutes();
    var second = today.getSeconds();
    var timeish = hour + '.' + (minute * 60);

    var timeDiff = {
        setStartTime: function () {
            this.time = new Date().getTime();
        },
        getDiff: function () {
            return new Date().getTime() - this.time;
        }
    };

    var mtbl = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    var mnames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

    var jdtbln = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
    var jdtbll = [0, 31, 60, 91, 121, 152, 182, 213, 244, 274, 305, 335];

    var leap = false;
    var jdtbl = jdtbln;

    function isLeap(year) {
        return (year % 100 !== 0 && year % 4 === 0) || year % 400 === 0;
    }

    function julianDay(day, month) {
        return day + jdtbl[month - 1];
    }

    function dayOfWeek(day, month, year) {
        leap = isLeap(year);
        jdtbl = leap ? jdtbll : jdtbln;
        var dow = (year + julianDay(day, month) + Math.floor((year - 1) / 4) - Math.floor((year - 1) / 100) + Math.floor((year - 1) / 400)) % 7;
        return dow === 0 ? 7 : dow;
    }

    function renderMonth(parent, month, year) {
        var dateCells = document.querySelectorAll(parent + " div.dt");
        var cellid = dayOfWeek(1, month, year) - 1;
        var max = mtbl[month - 1];
        if (max === 28 && leap) max = 29;

        dateCells[cellid++].innerHTML = 1;
        for (var ix = 2; ix <= max; ix++) {
            dateCells[cellid++].innerHTML = ix;
        }
        document.querySelector(parent + " div.mo").innerHTML = mnames[month - 1];
    }

    function getMonthSequence(mainMonth) {
        var tmp = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11];
        if (mainMonth === 0) return tmp;

        var monthseq = [mainMonth];
        if (mainMonth === 11) {
            monthseq.push(9, 10);
            tmp.splice(9, 3);
        } else {
            monthseq.push(mainMonth - 1, mainMonth + 1);
            tmp.splice(mainMonth - 1, 3);
        }
        return monthseq.concat(tmp);
    }

    function getIdPrefix(ix) {
        return "#p";
    }

    function showSelective() {
        document.querySelector("div#cal").style.display = "block";
        document.querySelector("p.prinvis").style.display = "block";
        document.querySelector("#mtoprow").style.display = "block";
    }

    function renderCalendar(startMonth, stopMonth, year) {
        year = parseInt(year);

        timeDiff.setStartTime();
        var seqargs = 0;
        var monthHtml = document.querySelector("span#m0").innerHTML;
        var monthseq = getMonthSequence(seqargs);

        document.title = year;
        var prev = document.querySelector('#prev');

        var next = document.querySelector('#next');

        for (var ix = startMonth - 1; ix < stopMonth; ix++) {
            var newId = getIdPrefix(ix) + ix;
            var element = document.querySelector(newId);
            if (element) {
                element.innerHTML = monthHtml;
                renderMonth(newId, monthseq[ix] + 1, year);
            }
        }

        showSelective();
    }

    function convertToHHMM(info) {
        var hrs = parseInt(Number(info));
        var min = Math.round((Number(info) - hrs) * 60);
        return hrs + ':' + min;
    }

    function startTime() {
        var today = new Date();
        var hour = today.getHours();
        var minute = today.getMinutes();
        var second = today.getSeconds();

        if (hour > 12) {
            hour -= 12;
        } else if (hour === 0) {
            hour = 12;
        }

        minute = checkTime(minute);
        second = checkTime(second);
        setTimeout(startTime, 500);
    }

    function checkTime(i) {
        return i < 10 ? "0" + i : i;
    }

    window.addEventListener('hashchange', function () {
        var hash = window.location.hash.replace('#', '');
        if (/^\d{4}$/.test(hash)) {
            renderCalendar(1, 12, hash);
        } else {
            renderCalendar(1, 12, year);
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        var hash = window.location.hash.replace('#', '');
        if (/^\d{4}$/.test(hash)) {
            renderCalendar(1, 12, hash);
        } else {
            renderCalendar(1, 12, new Date().getFullYear());
        }
        startTime();
    });
</script>

<style>
    * {
        padding: 0;
        margin: 0;
        box-sizing: border-box;
        -moz-box-sizing: border-box;
    }

    body {
        font-family: Helvetica, Arial, sans-serif;
        background-color: #f7f7f9;
        color: #777;
        border-top: 5px solid #4d4d4d;
        font-size: 9pt;
    }

    a:link,
    a:active,
    a:visited {
        color: #777;
        text-decoration: none;
    }

    .dt,
    .day,
    .mo {
        text-align: right;
        width: 60px;
        height: 25px;
    }

    .day,
    .mo {
        font-weight: bold;
        color: #555;
    }

    .day,
    .dt {
        margin-bottom: 5px;
    }

    .mo {
        margin-bottom: 20px;
    }

    table,
    td {
        border-spacing: 0;
        vertical-align: top;
    }

    h1 {
        display: inline-block;
        font-size: 4.5em;
        margin: 30px 0 0 40px;
    }

    h2 {
        margin: 0 0 30px 40px;
    }

    #cal {
        margin: 0 auto;
        width: 780px;
    }

    #time {
        float: right;
    }

    body.night {
        background-color: #111;
        color: #EEE;
    }

    body.night h1 {
        color: #EEE;
    }

    body.night .day,
    body.night .mo {
        color: #aaa;
    }
</style>