import {postMessageToParent} from "../http/post-message-client"

export const connectToLms = () => {
    function attemptConnection() {
        if (SCORM_CONFIG.connect < SCORM_CONFIG.connected) {
            const now = Date.now()
            postMessageToParent('connect', '', '', now)
            SCORM_CONFIG.connect++
            setTimeout(attemptConnection, 500)
        } else if (SCORM_CONFIG.connect === SCORM_CONFIG.connected) {
            console.log("Connection established")
        }
    }

    attemptConnection()
}
