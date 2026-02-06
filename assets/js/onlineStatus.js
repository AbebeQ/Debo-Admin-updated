import { sendViaWebsocket } from "./websocket";
import { categorySort } from "./addressGroup"

var status;
var login = true;
var profilelLine = null;

export function initStatus() {
    var selectors = document.querySelectorAll('.onlineSelector-btn');
    if (selectors.length === 0) {
        return;
    }

    selectors.forEach(selector => {
        var closestProfile = selector.closest('.profile');
        var pLine = closestProfile ? closestProfile.querySelector('.profileLine') : null;
        if (pLine && !status) {
            status = pLine.dataset.status;
        }
    });

    $('.changeStatus').off('click').on('click', function (e) {
        e.preventDefault();
        var href = this.getAttribute('href');
        if (href !== '#') {
            $.get(href);
        }

        status = this.dataset.status;

        // Update all profile instances
        document.querySelectorAll('.profile').forEach(profile => {
            var target = profile.querySelector('.profileLine');
            if (target) {
                target.dataset.status = status;
            }
            var switcher = profile.querySelector('.onlineSelector-btn');
            if (switcher) {
                switcher.innerHTML = `<span class="statusText">${this.innerText}</span>`;
            }
        });

        setStatus();
    });
}

export function setStatus() {
    if (status) {
        sendViaWebsocket('setStatus', status);
    }
}

export function showOnlineUsers(data) {
    status = document.querySelectorAll('.adressbookline') ? document.querySelectorAll('.adressbookline') : null;

    if (status) {
        var $adressbookLine = Array.prototype.slice.call(document.querySelectorAll('.adressbookline'));
        var setMe = false;
        for (var status in data) {
            for (var i = 0; i < $adressbookLine.length; i++) {
                if (typeof $adressbookLine[i] !== 'undefined' && data[status].includes($adressbookLine[i].dataset.uid)) {
                    $adressbookLine[i].dataset.status = status
                    try {
                        var $filter = JSON.parse($adressbookLine[i].dataset.filterafter);
                        $filter = cleanFilterArr($filter)
                        $filter.push(status);
                        $adressbookLine[i].dataset.filterafter = JSON.stringify($filter);
                    } catch (e) {

                    }

                    $adressbookLine[i] = undefined;
                }
            }
        }
        for (var k in $adressbookLine) {
            if ($adressbookLine[k]) {
                $adressbookLine[k].dataset.status = 'offline'
            }

        }
        categorySort();
    }
}

function cleanFilterArr($input) {
    $input = $input.filter(e => e != 'online');
    $input = $input.filter(e => e != 'offline');
    $input = $input.filter(e => e != 'away');
    $input = $input.filter(e => e != 'inMeeting');
    return $input;
}

export function setMyStatus(status) {
    var switchers = document.querySelectorAll('.onlineSelector-btn');
    var profileLines = document.querySelectorAll('.profileLine');

    profileLines.forEach(pLine => {
        pLine.dataset.status = status;
    });

    if (switchers.length > 0) {
        var query = '.changeStatus[data-status="' + status + '"]';
        var source = document.querySelector(query);
        if (source) {
            var text = source.innerText;
            switchers.forEach(switcher => {
                switcher.innerHTML = `<span class="statusText">${text}</span>`;
            });
        }
    }
}

export function getMyStatus() {
    sendViaWebsocket('getMyStatus')
}