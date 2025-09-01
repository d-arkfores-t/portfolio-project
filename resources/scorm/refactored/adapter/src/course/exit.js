import {postMessageAndRedirect, triggerLmsRedirect} from "../http/redirect"

export function quitCourse(internalExit = false) {
    if (internalExit) {
        SCORM_CONFIG.exitMethod = "ours"
    } else {
        SCORM_CONFIG.exitMethod = "not-ours"
    }
    if (!SCORM_CONFIG.quittingCourse) {
        SCORM_CONFIG.quittingCourse = true

        SCORM_CONFIG.isLmsInitialized = false
        if (SCORM_CONFIG.saveDisabled) {
            triggerLmsRedirect()
        } else {
            postMessageAndRedirect(!internalExit)
        }

        const content = $("#wdtScormContent")
        content.attr('src', 'about:blank')
        content.remove()
        //TODO: Show exit message here
    }
}
