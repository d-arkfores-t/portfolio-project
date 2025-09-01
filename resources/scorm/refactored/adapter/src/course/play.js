import {formatUrl, getQueryParameter} from "../utility/url-utility"

export default function() {
    console.log('playCourse has run')
    let runCourse = true

    try {
        JSON.stringify(SCORM_CONFIG.scorm.data, null, 4)
    } catch (err) {
        console.log('Cannot continue in IE compatibility mode. Please update your browser.')
        runCourse = false

        if (getQueryParameter('redirectTo')) {
            location.href = formatUrl(getQueryParameter('redirectTo'))
        }
    }

    if (runCourse) {
        $("body").css("background-color", "#eee")
        $("#wdtScormContent").css("height", $(window).height() - 5)
        $('#wdtScormContent').attr("src", encodeURI(window.ENTRY_URL))

        $(window).resize(function () {
            setFrameHeights();
        });
    }
}
