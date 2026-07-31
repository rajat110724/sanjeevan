<style>
@keyframes dilation-row-soft-pulse {
    0%, 100% { filter: brightness(1); }
    50% { filter: brightness(0.94); }
}
@keyframes dilation-row-urgent {
    0%, 100% { background-color: rgb(133, 198, 205) !important; }
    50% { background-color: rgb(255, 200, 120) !important; }
}
tr.dilated-row-blink {
    animation: dilation-row-soft-pulse 2.2s ease-in-out infinite;
}
tr.dilated-row-overdue {
    animation: dilation-row-urgent 0.9s ease-in-out infinite;
}
.dilation-timer-text {
    font-size: 14px;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}
.dilation-time-over-blink {
    color: #b00020;
    font-weight: 700;
    animation: timer-blink 0.9s step-end infinite;
}
@keyframes timer-blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
</style>
<script>
(function() {
    function formatDur(sec) {
        sec = Math.max(0, Math.floor(sec));
        var m = Math.floor(sec / 60);
        var s = sec % 60;
        return m + ':' + (s < 10 ? '0' : '') + s;
    }
    /** Elapsed in seconds: show "MM:SS" (under 1h) or "3h 56m" (1h+) for readability */
    function formatElapsedReadable(sec) {
        sec = Math.max(0, Math.floor(sec));
        if (sec < 3600) {
            return formatDur(sec);
        }
        var h = Math.floor(sec / 3600);
        var m = Math.floor((sec % 3600) / 60);
        return h + 'h ' + m + 'm';
    }
    function dilation30AlertKey(mrd) {
        if (!mrd) return null;
        try {
            return 'dil30warn_' + String(mrd) + '_' + (new Date()).toISOString().slice(0, 10);
        } catch (e) {
            return 'dil30warn_' + String(mrd);
        }
    }
    var THIRTY = 30 * 60;
    function parseT(iso) {
        if (!iso) { return NaN; }
        var t = Date.parse(iso);
        return t;
    }
    function showDilation30mAlert(row) {
        if (!row) return;
        if (row.getAttribute('data-dilation-30m-popup-shown') === '1') {
            return;
        }
        var mrd = String(row.getAttribute('data-dilation-mrd') || '');
        var pname = row.getAttribute('data-dilation-ptname') || '';
        var k = dilation30AlertKey(mrd);
        if (k) {
            try {
                if (window.sessionStorage && window.sessionStorage.getItem(k) === '1') {
                    row.setAttribute('data-dilation-30m-popup-shown', '1');
                    return;
                }
            } catch (e) { /* ignore */ }
        }
        var doShow = function() {
            var sw = typeof window.swal === 'function' ? window.swal : (typeof window.sweetAlert === 'function' ? window.sweetAlert : null);
            if (!sw) {
                return;
            }
            row.setAttribute('data-dilation-30m-popup-shown', '1');
            sw({
                title: 'Dilation: 30+ minutes (threshold reached)',
                text: 'Patient: ' + pname + '\n\nMRD No: ' + mrd,
                type: 'warning',
                confirmButtonText: 'OK'
            });
            if (k) {
                try { window.sessionStorage && window.sessionStorage.setItem(k, '1'); } catch (e) { /* ignore */ }
            }
        };
        setTimeout(doShow, 50);
    }

    window.tickDilationQueueTimers = function() {
        document.querySelectorAll('.dilation-timer-cell').forEach(function(cell) {
            var isDil = cell.getAttribute('data-dilated') === '1';
            var waitIso = cell.getAttribute('data-wait-iso') || '';
            var dStart = cell.getAttribute('data-dilate-start-iso') || '';
            var textEl = cell.querySelector('.dilation-timer-text');
            var row = cell.closest('tr');
            var tWait = parseT(waitIso);
            if (!isDil) {
                if (row) {
                    row.classList.remove('dilated-row-blink', 'dilated-row-overdue');
                    row.removeAttribute('data-dilation-30m-popup-shown');
                }
                if (textEl) {
                    textEl.classList.remove('dilation-time-over-blink');
                    textEl.textContent = '-';
                }
                return;
            }
            var startIso = dStart || waitIso;
            var t0 = parseT(startIso);
            if (isNaN(t0) && !isNaN(tWait)) { t0 = tWait; }
            if (isNaN(t0)) {
                if (textEl) { textEl.textContent = '-'; }
                return;
            }
            if (row) { row.classList.add('dilated-row-blink'); }
            var elapsed = Math.max(0, Math.floor((Date.now() - t0) / 1000));
            var rem = THIRTY - elapsed;
            if (row) {
                if (rem <= 0) {
                    row.classList.add('dilated-row-overdue');
                    showDilation30mAlert(row);
                } else {
                    row.classList.remove('dilated-row-overdue');
                }
            }
            if (textEl) {
                if (rem > 0) {
                    textEl.textContent = formatElapsedReadable(elapsed);
                    textEl.classList.remove('dilation-time-over-blink');
                } else {
                    var over = Math.max(0, elapsed - THIRTY);
                    textEl.textContent = formatElapsedReadable(over);
                    textEl.classList.add('dilation-time-over-blink');
                }
            }
        });
    };
    if (!window.dilationQueueTimerId) {
        window.dilationQueueTimerId = setInterval(window.tickDilationQueueTimers, 1000);
    }
    if (window.jQuery) { $(function() { if (window.tickDilationQueueTimers) { window.tickDilationQueueTimers(); } }); }
    else { document.addEventListener('DOMContentLoaded', function() { if (window.tickDilationQueueTimers) { window.tickDilationQueueTimers(); } }); }
})();
</script>
