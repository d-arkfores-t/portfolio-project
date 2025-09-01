import {postMessageAndRedirect, triggerLmsRedirect} from "../adapter/src/http/redirect"
import {getScormValue} from "../adapter/src/utility/misc-utility"
const _ = require('lodash')
import Base64 from "./base64"
import lmsMessenger from "../adapter/src/http/lms-messenger"
import {mapExitParam, mapLessonParam} from "../adapter/src/utility/messenger-utility"
import WdtBase64Adapter from "../adapter/src/WdtBase64Adapter";

export default function ScormApiObj() {

    var scormError = "0"

    this.LMSInitialize = function () {
        console.log('LMSInitialize')
        if (SCORM_CONFIG.scorm.data) {
            SCORM_CONFIG.isLmsInitialized = true
            return "true"
        } else {
            return "false"
        }
    }

    this.LMSFinish = function () {
        console.log('LMSFinish')
        if (SCORM_CONFIG.isLmsInitialized) {
            SCORM_CONFIG.isLmsInitialized = false
        }

        if (SCORM_CONFIG.saveDisabled || SCORM_CONFIG.dataURL) {
            triggerLmsRedirect()
        } else {
            postMessageAndRedirect()
        }

        return "true"
    }

    this.LMSSetValue = function (name, value) {
        console.log('LMSSetValue: ', name, value)
        var objectiveNo, objectExists

        if (name.substr(0, 15) == 'cmi.objectives.') {
// Supports up to 3 digits of objective ID - change to 14,5 to support 4 digits
            objectiveNo = name.substr(14, 4).replace(/[a-zA-Z.]/g, '')

            objectExists = false

//Check to see if the objective exists first
            if (SCORM_CONFIG.scorm.data.cmi.objectives["ob" + objectiveNo]) {
                objectExists = true
            } else {
                objectExists = false
            }

//if the objective doesnt exist then create it and up the counter
            if (!objectExists) {
                SCORM_CONFIG.scorm.data.cmi.objectives[ob + objectiveNo] = {id:"", status:"incomplete", score: {min:0,max:100,raw:0}}
                SCORM_CONFIG.scorm.data.cmi.objectives._count++
            }

            name = name.replace('.objectives.', '.objectives.ob')
        }

        if (SCORM_CONFIG.saveDisabled) {
            return "true"
        }

        try {
            if (name == 'cmi.suspend_data') {
                SCORM_CONFIG.scorm.setSuspend(value)
            } else {
                SCORM_CONFIG.scorm.setCmi(name, value)
            }
        } catch (err) {
            return "false"
        }

        let item = ''
        let val = null
        switch (name) {
            case 'cmi.core.lesson_status':
                item = 'ls'
                val = mapLessonParam(value)
                break
            case 'cmi.core.exit':
                val = mapExitParam(value)
                break
            case 'cmi.core.score.raw':
                item = 'sc'
                break
            case 'cmi.core.score.min':
                item = 'sm'
                break
            case 'cmi.core.score.max':
                item = 'sx'
                break
            case 'cmi.core.session_time':
                item = 'st'
                break
            case 'cmi.core.lesson_location':
                item = 'll'
                break
            case 'cmi.suspend_data':
                item = 'sd'
                break
            default:
// e.g. 'cmi.objectives.*'
        }

        if (item) {
            if (val === null) {
                val = value
            }
            lmsMessenger(item, val)
        }

        return "true"
    }

    this.LMSGetValue = function (name) {
        if (name.substr(0, 15) === 'cmi.objectives.' && name.substr(0, 16) !== 'cmi.objectives._') {
            name = name.replace('.objectives.', '.objectives.ob')
        }

        let value = getScormValue(SCORM_CONFIG.scorm.data, name)

        if (value === undefined) {
            value = ""
            scormError = "401"
        }

        if (name === 'cmi.suspend_data') {
            let regExp = new RegExp("^(?:[A-Za-z0-9+/]{4})*(?:[A-Za-z0-9+/]{2}==|[A-Za-z0-9+/]{3}=|[A-Za-z0-9+/]{4})$")
            if (regExp.test(value)) {
                let decoder = new WdtBase64Adapter()
                decoder.base64 = value
                value = decoder.json
            }
        }

        return value
    }

    this.LMSGetDiagnostic = function () {
        return ""
    }

    this.LMSGetLastError = function () {
        return scormError
    }

    this.LMSGetErrorString = function (errCode) {
        return ""
    }

    this.LMSCommit = function () {
        console.log('LMSCommit')
        if (SCORM_CONFIG.isLmsInitialized) {
            if (!SCORM_CONFIG.saveDisabled) {
                lmsMessenger('co')
            }
            return "true"
        } else {
            return "false"
        }
    }
}
