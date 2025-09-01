import ScormApiObj from "../lib/ScormApi"
import {formatUrl, getDynamicUrl, getHostForUrl, getQueryParameter} from "./src/utility/url-utility"
import {postMessageToParent} from "./src/http/post-message-client"
import {connectToLms} from "./src/course/connect"
import {quitCourse} from "./src/course/exit";
import PostMessageResponseHandler from "./src/http/post-message-response-handler";
import {ScormData} from "./src/ScormData";

window.API = new ScormApiObj()
window.SCORM_CONFIG = {
    scorm: new ScormData(),
    dataURL: undefined,
    connectorHost: undefined,
    connect: 0,
    connected: 10,
    lsFix: "",
    isLmsInitialized: false,
    cmiReceived: false,
    lmsHost: getQueryParameter('lmsHost'),
    quittingCourse: false,
    CourseExited: -1,
    RedirectingToLMS: false,
    exitMethod: "unknown",
    saveDisabled: false,
    calledFrom: ""
};

window.addEventListener('beforeunload', function (e) {
    delete e['returnValue']
    quitCourse()
    return true
})

$(document).ready(function () {
    SCORM_CONFIG.dataURL = getDynamicUrl(formatUrl(getQueryParameter('dataURL')))
    SCORM_CONFIG.connectorHost = getDynamicUrl(formatUrl(getQueryParameter('connectorHost')))

    if (SCORM_CONFIG.connectorHost) {
        window.addEventListener('message', function (e) {
            try {
                if (getHostForUrl(event.origin) !== getHostForUrl(SCORM_CONFIG.connectorHost)) {
                    console.warn('Invalid origin: ', event.origin, event.data)
                    return;
                }

                console.log('Message received: ', e.data)
                let data = JSON.parse(e.data)
                PostMessageResponseHandler(data)
            } catch (err) {
                console.log(err)
            }
        })

        if (!SCORM_CONFIG.cmiReceived) {
            postMessageToParent('GetMisc', '', '', Date.now())
        }
    }

    //TODO: May not be needed, try running with this commented
    SCORM_CONFIG.scorm.data = {
        "cmi": {
            "core": {
                "_children": "student_id,student_name,lesson_location,credit,lesson_status,entry,lesson_mode,total_time,exit,session_time,score",
                "children": "student_id,student_name,lesson_location,credit,lesson_status,entry,lesson_mode,total_time,exit,session_time,score",
                "student_id": '',
                "student_name": '',
                "lesson_location": "",
                "credit": "credit",
                "lesson_status": "incomplete",
                "entry": "ab-initio",
                "lesson_mode": "normal",
                "score": {
                    "children": "min,max,raw",
                    "_children": "min,max,raw",
                    "min": 0,
                    "max": 100,
                    "raw": ""
                },
                "total_time": "0000:00:00.00",
                "exit": "suspend",
                "session_time": ""
            },
            "suspend_data": window.SUSPEND_DATA || "",
            "launch_data": "",
            "objectives": {"_count": 0, "_children": "id,score,status"}
        }
    }

    connectToLms()
})
