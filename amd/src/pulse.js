define(['jquery'], function($) {
    return {
        init: function(cfg) {
            var send = function() {
                $.post(cfg.endpoint, {attemptid: cfg.attemptid, sesskey: cfg.sesskey});
            };
            send();
            setInterval(send, (cfg.interval || 15) * 1000);
        }
    };
});
