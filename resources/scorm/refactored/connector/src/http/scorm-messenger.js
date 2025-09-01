import sendMessage from './scorm-messenger.js'
import {handleGetMisc} from "./post-message-receiver";

export default function scormMessenger(message) {
    if (window.CONFIG.scormPlayer) {
        try {
            const postData = getPostMessageData(message)
            window.CONFIG.scormPlayer.postMessage(JSON.stringify(postData), '*')
            console.log('Message sent to player:', postData)
        } catch (err) {
            console.log('Failed to send message to player:', message)
            console.warn(err)
        }
    }
}

export const initMessenger = () => {
    window.CONFIG.scormPlayer = window.document.getElementById('connectorFrame').contentWindow
    if (window.CONFIG.scormPlayer) {
        window.CONFIG.connected = 1
        sendMessage('connected to SCORM player')
        handleGetMisc({
            stamp: 12345,
        })
    } else {
        setTimeout(initPostBack, 500)
        console.log('Error: failed to connect to player. Retrying...')
    }
}

function getPostMessageData(message) {
    switch (true) {
        case message.status === "cmi":
            return message
        case window.CONFIG.confirmed && window.CONFIG.confirmed !== 'done':
            return handleConfirmedMessage()
        case window.CONFIG.connected === 1:
            return handleConnectMessage(message)
        default:
            return handleLaunchMessage(message)
    }
}

function handleConfirmedMessage() {
    window.CONFIG.confirmed = 'done'
    return {
        status: "confirmed",
        msg: window.CONFIG.confirmed
    }
}

function handleConnectMessage(message) {
    window.CONFIG.connected = 2
    return {
        status: "connect",
        msg: message
    }
}

function handleLaunchMessage(message) {
    return {
        status: "launch",
        msg: message
    }
}
