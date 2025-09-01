import ProcessCourseData from "../course/process-course-data"
import { postMessageToParent } from "./post-message-client"
import play from "../course/play"
import { triggerLmsRedirect } from "./redirect"
import lmsMessenger from "./lms-messenger"

export default (response) => {
    const status = response.status

    try {
        switch (status) {
            case "launch":
                handleLaunch()
                break
            case "connect":
                handleConnect()
                break
            case "confirmed":
                handleConfirmed()
                break
            case "cmi":
                ProcessCourseData(response.cmi)
                break
            case "success":
                handleSuccess(response)
                break
            default:
                handleError(response)
                break
        }
    } catch (err) {
        // TODO: Handle unknown error
    }
}

function handleLaunch() {
    // Handle launch status
}

function handleConnect() {
    SCORM_CONFIG.connect = SCORM_CONFIG.connected + 1
    if (SCORM_CONFIG.lsFix) {
        lmsMessenger('ls', SCORM_CONFIG.lsFix, true)
        SCORM_CONFIG.lsFix = ''
    }

    play()
}

function handleConfirmed() {
    // Handle confirmed status
}

function handleSuccess(response) {
    if (SCORM_CONFIG.dataURL) {
        triggerLmsRedirect(true)
        return
    }

    if (response.redirect === "YES") {
        postMessageToParent('co', '', '', 999, true);
        triggerLmsRedirect()
    } else if (response.exit) {
        triggerLmsRedirect()
    }
}

function handleError(response) {
    if (response.message === undefined) {
        console.log('Ignoring unsupported data...')
        console.log(response)
    } else {
        //TODO: Handle data update error
    }
}
