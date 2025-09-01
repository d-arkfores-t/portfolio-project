import WdtBase64Adapter from "./WdtBase64Adapter";
import {getQueryParameter} from "./utility/url-utility";

export class ScormData {
    constructor() {
        this.data = {}
    }

    setSuspend(value) {
        let lessonId = getQueryParameter('lessonID')
        if (!this.data.cmi) {
            this.data.cmi = {}
        }

        let encoder = new WdtBase64Adapter()
        encoder.json = value
        this.data.cmi.suspend_data = encoder.base64

        let dataExists = lessonId &&
            this.data.cmi.core?.student_id &&
            this.data.cmi?.suspend_data

        console.log('Data exists:', dataExists)
        if (dataExists) {
            sendLessonSuspendPointToLicencingSystem()
        } else {
            console.warn('Could not backup suspend data')
        }
    }

    setCmi(name, value) {
        if (name.startsWith('cmi.')) {
            //_.set(this.data, name, encodeStringForJs(value))
            _.set(this.data, name, value)

            console.log('Attempting send cmi:', name, value)
            if (name === 'cmi.core.lesson_status') {
                sendLessonStatusToLicencingSystem(value)
            }
        } else {
            //_.set(this.data.cmi, name, encodeStringForJs(value))
            _.set(this.data.cmi, name, value)
        }
    }
}

function sendLessonStatusToLicencingSystem(status) {
    const scormData = window.SCORM_CONFIG.scorm.data.cmi
    let data = {
        lesson_id: getQueryParameter('lessonID'),
        platform_user_id: scormData.core.student_id,
        platform_user_name: scormData.core.student_name,
        lesson_status: status
    }

    sendDataToLicencingSystem(data)
}

function sendLessonSuspendPointToLicencingSystem() {
    const scormData = window.SCORM_CONFIG.scorm.data.cmi
    let data = {
        lesson_id: getQueryParameter('lessonID'),
        platform_user_id: scormData.core.student_id,
        platform_user_name: scormData.core.student_name,
        progress_data: scormData.suspend_data
    }

    sendDataToLicencingSystem(data)
}

function sendDataToLicencingSystem(data) {
    console.log('Sending data to licencing system:', data)
    $.ajax({
        url: window.SUSPEND_ENDPOINT,
        type: 'PUT',
        data: JSON.stringify(data),
        contentType: 'application/json',
        success: function () {
            console.log('Data saved successfully')
        },
        error: function () {
            console.error('Error saving data')
        }
    })
}
