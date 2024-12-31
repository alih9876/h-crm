<div id="cal" class="tw-bg-white panel_s tw-rounded-md" style="display: block;margin: 0;padding: 2rem; width: 100%;">
    <header>
        <h4 class="tw-text-center">Sales Review Meeting Calendar 2024-25</h4>
    </header>
    <table class="tw-mt-5 tw-mx-auto">
        <tr>
            <td>
                <div class="day first_day"></div>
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
        var date = new Date(year, month - 1, day);
        var dow = date.getDay();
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
        var monthseq = [];
        for (var i = 0; i < 12; i++) {
            monthseq.push((mainMonth + i) % 12); 
        }
        return monthseq;
    }

    function getIdPrefix(ix) {
        return "#p";
    }

    function showSelective() {
        document.querySelector("div#cal").style.display = "block";
        document.querySelector("p.prinvis").style.display = "block";
        document.querySelector("#mtoprow").style.display = "block";
    }

    // Special Dates array (Day, Month, Year)
    var specialDates = [
        { day: 5, month: 7, year: 2024 },   // 5th July 2024
        { day: 14, month: 8, year: 2024 },  // 14th August 2024
        { day: 25, month: 12, year: 2024 }, // 25th December 2024
        { day: 1, month: 1, year: 2025 }    // 1st January 2025
    ];

    // Function to add special date markers
    function addSpecialDates(parent, month, year) {
        var dateCells = document.querySelectorAll(parent + " div.dt");
        
        specialDates.forEach(function(date) {
            // Check if the special date's month and year match the current month and year
            if (date.month === month && date.year === year) {
                // Loop through the date cells and find the matching day
                for (var i = 0; i < dateCells.length; i++) {
                    var cell = dateCells[i];
                    if (parseInt(cell.innerHTML) === date.day) {
                        // Create a new div for the special date
                        var specialDiv = document.createElement('div');
                        specialDiv.classList.add('srm');
                        specialDiv.innerText = 'SRM';
                        cell.appendChild(specialDiv); // Append it to the correct date cell
                        break; // Exit once we find the matching date
                    }
                }
            }
        });
    }

    function renderCalendar() {
        var year = 2024;
        timeDiff.setStartTime();
        var seqargs = 6;  // Start from July (month index 6)
        var monthHtml = document.querySelector("span#m0").innerHTML;
        var monthseq = getMonthSequence(seqargs);  // Get the correct month sequence

        document.title = year;

        var prev = document.querySelector('#prev');
        var next = document.querySelector('#next');

        // Render months for 2024 (July to December)
        for (var ix = 0; ix < 6; ix++) {
            var newId = getIdPrefix(ix) + ix;
            var element = document.querySelector(newId);
            if (element) {
                element.innerHTML = monthHtml;
                renderMonth(newId, monthseq[ix] + 1, 2024); // Rendering months starting from July
                addSpecialDates(newId, monthseq[ix] + 1, 2024); // Check and add special dates for 2024
            }
        }

        // Render months for 2025 (January to June)
        for (var ix = 0; ix < 6; ix++) {
            var newId = getIdPrefix(ix + 6) + (ix + 6);  // Adjusting the id for the second set of months
            var element = document.querySelector(newId);
            if (element) {
                element.innerHTML = monthHtml;
                renderMonth(newId, (ix) + 1, 2025); // Rendering months starting from January for 2025
                addSpecialDates(newId, ix + 1, 2025); // Check and add special dates for 2025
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
        renderCalendar(); 
    });

    document.addEventListener('DOMContentLoaded', function () {
        renderCalendar();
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

    .first_day{
        border: 0 !important;
    }

    .day,
    .dt {
        border: 1px solid gray;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 2rem;
        width: 4.4rem;
    }

    .mo {
        border: 1px solid gray;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 2rem;
        width: 4.4rem;
    }

    table{
        border-collapse: collapse;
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

    .srm {
        background: orange;
        color: white;
        font-weight: 500;
        padding: 0.1rem;
        border-radius: 0.2rem;
        margin-left: 0.4rem;
    }
</style>