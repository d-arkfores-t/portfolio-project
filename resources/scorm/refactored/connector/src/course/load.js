export default function initConnectorFrame(token) {
    let currentHost = 'https://' + window.location.hostname
    //We can use the filename as the lesson identifier
    let lessonId = window.CONNECTOR_DETAILS.lessonId
    const CONNECTOR_URL = `${window.CONNECTOR_DETAILS.receiverUrl}?lessonID=${lessonId}&enrollID=${window.CONNECTOR_DETAILS.userId}&entry=ab-initio&lessonStatus=not attempted&connectorHost=${currentHost}&org=${window.CONNECTOR_DETAILS.organisationId}&windowTitle=${window.CONNECTOR_DETAILS.courseName}&token=${token}&redirectTo=/scorm/finish.html&lmsHost=${currentHost}`
    const $scormPlayer = $("#connectorFrame")
    $scormPlayer.attr("src", CONNECTOR_URL)
    window.CONFIG.scormPlayer = $scormPlayer[0].window
}
