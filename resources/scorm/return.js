function urldecode(str) {
    //return decodeURIComponent((str+'').replace(/\+/g, '%20'));
    if (str) {
        return unescape((str + '').replace(/\+/g, '%20'));
    }
}

function getUrlParam(name){
    var results = new RegExp('[\\?&]' + name + '=([^&#]*)').exec(window.location.href);
    if (!results)
    {
        return 0;
    }
    return results[1] || 0;
}

var scormLocation = parent;
try {
    if (!scormLocation.blnIsSCORM) {
        scormLocation = parent.parent;
    }
} catch (err) {
    scormLocation = parent.parent;
}

if (!scormLocation.blnIsSCORM) {
    alert('SCORM API not found on return path.');
} else {

    var status = urldecode(getUrlParam('lesson_status'));
    var score = urldecode(getUrlParam('score'));
    var session_time = urldecode(getUrlParam('session_time'));

    var update = urldecode(getUrlParam('update'));

    if (status != "not attempted") {
        scormLocation.doLMSSetValue('cmi.core.lesson_status', status);
        if (scormLocation.calm_debug) {
            alert('cmi.core.lesson_status : ' + scormLocation.doLMSGetValue('cmi.core.lesson_status'));
        }
    } else {
    }

    if (typeof score !== 'undefined' && score !== null && score != '') {
        scormLocation.doLMSSetValue('cmi.core.score.raw', score);
        if (scormLocation.calm_debug) {
            alert('cmi.core.score.raw : ' + scormLocation.doLMSGetValue('cmi.core.score.raw'));
        }
    }

    if (typeof session_time !== 'undefined' && session_time !== null && session_time != '') {
        scormLocation.doLMSSetValue('cmi.core.session_time', session_time);
        if (scormLocation.calm_debug) {
            alert('cmi.core.session_time ("set", can\'t "get" to check it actually worked as it\'s write only): ' + session_time);
        }
    }

    if (update) {
        scormLocation.doLMSCommit();
    } else {
        scormLocation.exit();
    }


}
