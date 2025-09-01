import postMessageReceiver, {handleGetMisc} from "./src/http/post-message-receiver";
import getLicenceToken from "./src/http/licence-token";

window.CONFIG = {
    debug_alerts: false,
    debug_logs: false,
    calmVersion: "2.1",
    siteKey: "1",
    tutorialId: "1",
    replacementCourseIdsCsv: "",
    downloadId: "1",
    dataUrl: "google.com/",
    connected: 0,
    confirmed: '',
    scormPlayer: null,
}

$(document).ready(function () {
    window.addEventListener('message', function (event) {
        postMessageReceiver(event)
    })

    getLicenceToken()
})

