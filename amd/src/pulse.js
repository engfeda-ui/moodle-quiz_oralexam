define(['jquery'], function($) {
    function getDeviceId() {
        var key = 'sanad_pulse_device_id';
        var id = '';
        try {
            id = window.localStorage.getItem(key) || '';
            if (!id) {
                id = 'd' + Date.now().toString(36) + Math.random().toString(36).slice(2, 10);
                window.localStorage.setItem(key, id);
            }
            return id.slice(0, 64);
        } catch (e) {
            try {
                id = window.sessionStorage.getItem(key) || '';
                if (!id) {
                    id = 's' + Date.now().toString(36) + Math.random().toString(36).slice(2, 10);
                    window.sessionStorage.setItem(key, id);
                }
                return id.slice(0, 64);
            } catch (e2) {
                return ('m' + Date.now().toString(36) + Math.random().toString(36).slice(2, 10)).slice(0, 64);
            }
        }
    }

    function detectDeviceLabel() {
        var ua = navigator.userAgent || '';
        var label = '';
        var androidM = ua.match(/Android\s+[\d.]+;\s*([^;)]+?)(?:\s+Build\/[^;)]*)?[;)]/i);
        if (androidM && androidM[1]) {
            var model = androidM[1].trim();
            if (model && model.toUpperCase() !== 'K') {
                label = 'Android · ' + model;
            } else {
                label = 'Android';
            }
        } else if (/Android/i.test(ua)) {
            label = 'Android';
        } else if (/iPad/i.test(ua)) {
            label = 'iPad';
        } else if (/iPhone/i.test(ua)) {
            label = 'iPhone';
        } else if (/Windows/i.test(ua)) {
            label = 'Windows';
        } else if (/Macintosh|Mac OS X/i.test(ua)) {
            label = 'macOS';
        } else if (/CrOS/i.test(ua)) {
            label = 'ChromeOS';
        } else if (/Linux/i.test(ua)) {
            label = 'Linux';
        } else {
            label = 'Device';
        }

        var browser = '';
        if (/SEB\//i.test(ua)) {
            browser = 'SEB';
        } else if (/Edg\//i.test(ua) || /EdgA\//i.test(ua)) {
            browser = 'Edge';
        } else if (/Chrome\//i.test(ua) && !/Chromium/i.test(ua)) {
            browser = 'Chrome';
        } else if (/Firefox\//i.test(ua)) {
            browser = 'Firefox';
        } else if (/Safari\//i.test(ua)) {
            browser = 'Safari';
        }

        var res = '';
        if (window.screen && window.screen.width && window.screen.height) {
            res = window.screen.width + 'x' + window.screen.height;
        }
        var parts = [label];
        if (browser) {
            parts.push(browser);
        }
        if (res) {
            parts.push(res);
        }
        return parts.join(' · ').slice(0, 120);
    }

    return {
        init: function(cfg) {
            var deviceid = getDeviceId();
            var devicelabel = detectDeviceLabel();
            var lastLeaveTs = 0;

            var buildData = function(evName) {
                return {
                    attemptid: cfg.attemptid,
                    sesskey: cfg.sesskey,
                    deviceid: deviceid,
                    devicelabel: devicelabel,
                    event: evName || 'beat'
                };
            };

            var sendBeat = function() {
                $.post(cfg.endpoint, buildData('beat'));
            };

            var sendLeave = function() {
                var now = Date.now();
                if (now - lastLeaveTs < 2000) {
                    return;
                }
                lastLeaveTs = now;
                var data = buildData('leave');
                try {
                    if (navigator.sendBeacon) {
                        var fd = new FormData();
                        fd.append('attemptid', String(data.attemptid));
                        fd.append('sesskey', String(data.sesskey));
                        fd.append('deviceid', data.deviceid);
                        fd.append('devicelabel', data.devicelabel);
                        fd.append('event', 'leave');
                        if (navigator.sendBeacon(cfg.endpoint, fd)) {
                            return;
                        }
                    }
                } catch (e) {
                    // Fallback below.
                }
                $.post(cfg.endpoint, data);
            };

            sendBeat();
            setInterval(sendBeat, (cfg.interval || 15) * 1000);

            document.addEventListener('visibilitychange', function() {
                if (document.visibilityState === 'hidden') {
                    sendLeave();
                }
            });
            window.addEventListener('pagehide', sendLeave);
        }
    };
});
