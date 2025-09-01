import lmsMessenger from './lms-messenger'
import {getDynamicUrl, getQueryParameter} from "../utility/url-utility";
import {formatUrl} from "../utility/url-utility";

export const postMessageAndRedirect = (asBackup) => {
    const now = Date.now()

    if (SCORM_CONFIG.saveDisabled || (asBackup && !SCORM_CONFIG.quittingCourse)) {
        triggerLmsRedirect()
        return
    }

    if (!SCORM_CONFIG.dataURL) {
        if (SCORM_CONFIG.CourseExited >= 0) {
            triggerLmsRedirect()
            return
        }

        SCORM_CONFIG.CourseExited = 0
        lmsMessenger('co', 'x')
        if (SCORM_CONFIG.CourseExited > 0) {
            //triggerLmsRedirect()
            return
        }

        SCORM_CONFIG.CourseExited = now
    }
}

export const triggerLmsRedirect = () => {
    if (SCORM_CONFIG.RedirectingToLMS) {
        return
    }

    SCORM_CONFIG.RedirectingToLMS = true
    lmsRedirect()
}

export const lmsRedirect = () => {
    let redirectTo = getQueryParameter('redirectTo');

    // Return early if no return URL is specified
    if (!redirectTo) {
        return;
    }

    // Build the return URL
    // redirectTo = getDynamicUrl(formatUrl(redirectTo));
    // if (getQueryParameter('returnHTTP')) {
    //     redirectTo = `http:${redirectTo}`;
    // } else {
    //     redirectTo = `https:${redirectTo}`;
    // }

    location.href = redirectTo;
};
