import WdtBase64Adapter from "../WdtBase64Adapter";
import {postMessageToParent} from "./post-message-client";

export default (messageId, messageContent) => {
    const actionMap = {
        encodeAndPost: ['ll', 'sd'],
        post: ['ls', 'sc', 'sm', 'sx', 'st', 'ex'],
        conditionallyPost: ['fi', 'co']
    }
    const now = Date.now()

    if (actionMap.encodeAndPost.includes(messageId)) {

        return encodeAndPostHandler(messageId, messageContent, now)

    } else if (actionMap.post.includes(messageId)) {

        return postHandler(messageId, messageContent, now)

    } else if (actionMap.conditionallyPost.includes(messageId)) {

        return PostWithExitHandler(messageId, messageContent, now)

    } else {

        //TODO: add error message

    }
}

function encodeAndPostHandler(messageId, messageContent, now) {
    const base64Encoder = new WdtBase64Adapter()
    base64Encoder.json = messageContent
    messageContent = base64Encoder.base64

    return postMessageToParent('sv', messageId, messageContent, now, false)
}

function postHandler(messageId, messageContent, now) {
    return postMessageToParent('sv', messageId, messageContent, now, false)
}

function PostWithExitHandler(messageId, messageContent, now) {
    let exit = false

    if (messageId === 'fi') {
        //exit = true
    } else if (messageId === 'co' && messageContent === 'x') {
        exit = true
        SCORM_CONFIG.CourseExited = 1
    }

    return postMessageToParent(messageId, '', '', now, exit)
}
