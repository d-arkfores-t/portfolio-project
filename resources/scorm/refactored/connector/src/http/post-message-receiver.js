import sendMessage, {initMessenger} from "./scorm-messenger";
import exit from "../course/exit";
import Base64 from "./../../../lib/base64";
import WdtBase64Adapter from "../../../adapter/src/WdtBase64Adapter";

export default function postMessageReceiver(event) {
    const urls = [
        '.ddev.site',
        '.skillsforhealth.org.uk',
    ];

    const eventHost = new URL(event.origin).host;
    const accept = urls.some(item => eventHost.includes(item));

    if (accept) {
        const json = processEventData(event)
        if (!json) console.error('No JSON data found')

        const data = parseJSON(json)
        if (!data) {
            console.log('No data found')
        } else {

            if (blnIsSCORM) {
                processScormData(data)
            } else if (data.method === 'connect') {
                initMessenger()
            } else {
                console.log('Error: Cannot send message, SCORM API not found')
            }

        }
    }
}

function processEventData(event) {
    if (typeof event.data !== 'string') return null
    return Base64.decode(event.data)
}

function parseJSON(json) {
    try {
        const data = JSON.parse(json)
        console.log(data)
        return data
    } catch (err) {
        console.log('JSON parse error')
        console.log(json)
        return null
    }
}

function handleLessonStatus(data) {
    const statusMap = {
        'p': 'passed',
        'c': 'completed',
        'f': 'failed',
        'i': 'incomplete',
        'b': 'browsed',
        'n': 'not attempted'
    }

    const val = statusMap[data.value] || null
    if (val === null) {
        sendMessage(`Error - lesson_status '${data.value}' invalid! ~${data.stamp}`)
    } else {
        window.doLMSSetValue('cmi.core.lesson_status', val)
        const debugMsg = `lesson_status set to '${val}' ~${data.stamp}`
        debugAlert(debugMsg)
    }
}

function handleLessonLocation(data) {
    const decoder = new WdtBase64Adapter()
    decoder.base64 = data.value
    const val = decoder.json
    window.doLMSSetValue('cmi.core.lesson_location', val)
    console.log(`decoded lesson_location: '${val}'`)
    return `lesson_location set ~${val}`
}

function handleSuspendData(data) {
    //const val = Base64.decode(data.value)
    window.doLMSSetValue('cmi.suspend_data', data.value)
    console.log(`suspend_data saved to lms: '${data.value}'`)
    return `suspend_data saved to lms ~${data.stamp}`
}

function handleExit(data) {
    const exitMap = {
        't': 'time-out',
        's': 'suspend',
        'l': 'logout',
        '-': ''
    }

    const val = exitMap[data.value] || null
    if (val === null) {
        sendMessage(`Error - exit '${data.value}' invalid! ~${data.stamp}`)
    } else {
        window.doLMSSetValue('cmi.core.exit', val)
        return `exit set to '${val}' ~${data.stamp}`
    }
}

function handleScore(scoreType, data) {
    if (typeof data.value !== 'undefined' && data.value !== null && data.value !== '') {
        window.doLMSSetValue(`cmi.core.score.${scoreType}`, data.value)
        const debugMsg = `score.${scoreType} set to '${data.value}' ~${data.stamp}`
        debugAlert(debugMsg, `cmi.core.score.${scoreType}`)
        return debugMsg
    } else {
        sendMessage(`score.${scoreType} empty - ignoring ~${data.stamp}`)
    }
}

function handleSessionTime(data) {
    if (typeof data.session_time !== 'undefined' && data.session_time !== null && data.session_time !== '') {
        window.doLMSSetValue('cmi.core.session_time', data.session_time)
        const debugMsg = `session_time set to '${data.session_time}' ~${data.stamp}`
        debugAlert(debugMsg, null, true)
        return debugMsg
    }
}

function handleMethod(data) {
    switch (data.method) {
        case 'sv':
            switch (data.name) {
                case 'ls': return handleLessonStatus(data)
                case 'll': return handleLessonLocation(data)
                case 'sd': return handleSuspendData(data)
                case 'ex': return handleExit(data)
                case 'sc': return handleScore('raw', data)
                case 'sm': return handleScore('min', data)
                case 'sx': return handleScore('max', data)
                case 'st': return handleSessionTime(data)
                default:
                    sendMessage(`Error - SetValue "${data.name}" not supported ~${data.stamp}`)
            }
            break
        case 'co':
            return handleCommitAndFinish(data)
        case 'fi':
            return handleFinish(data)
        case 'connect':
            return initMessenger(data.version, data.stamp)
        case 'GetMisc':
            return handleGetMisc(data)
        default:
            sendMessage(`Error: unknown Connector method "${data.method}" ~${data.stamp}`)
    }
}

function handleCommitAndFinish(data) {
    window.doLMSCommit()
    if (data.exit) {
        window.doLMSFinish()
        sendMessage(`called doLMSCommit() and doLMSFinish() ~${data.stamp}`)
    } else {
        sendMessage(`called doLMSCommit() ~${data.stamp}`)
    }
}

function handleFinish(data) {
    window.doLMSFinish()
    sendMessage(`called doLMSFinish() ~${data.stamp}`)
}

export function handleGetMisc(data) {
    const format = (key) => {
        return Base64.encode(window.doLMSGetValue(key))
    }

    const miscData = {
        "si": format('cmi.core.student_id'),
        "sn": format('cmi.core.student_name'),
        "ll": format('cmi.core.lesson_location'),
        "ls": format('cmi.core.lesson_status'),
        "sr": format('cmi.core.score.raw'),
        "sc": format('cmi.core.score.min'),
        "sx": format('cmi.core.score.max'),
        "sd": format('cmi.suspend_data')
    }

    sendMessage({ "status": "cmi", "stamp": data.stamp, "cmi": Base64.encode(JSON.stringify(miscData)) })
    console.log(`launch sending extra values to player ~${data.stamp}`)
}

function debugAlert(msg, value = null, isSessionTime = false) {
    if (window.CONFIG.debug_alerts) {
        alert(`${msg}${isSessionTime ? '' : `: ${value ? window.doLMSGetValue(value) : ''}`}`)
    }
}

function processScormData(data) {
    let debugMsg = handleMethod(data)
    if (data.exit) {
        exit(false, false)
        sendMessage(`LMS exited - ${data.stamp}`)
    } else {
        console.log(data, debugMsg)
    }
    if (debugMsg) {
        console.log(debugMsg)
    }
}
