import WdtBase64Adapter from "../WdtBase64Adapter"
import Base64 from '../../../lib/base64'

const decodeAndParse = (data) => JSON.parse(Base64.decode(data))

const handleUpdate = (currentValue, receivedValue, field, defaultValue = '') => {
    if (receivedValue === '') {
        SCORM_CONFIG.scorm.setCmi(field, defaultValue)
    } else {
        const decodedValue = Base64.decode(receivedValue)

        if (decodedValue !== currentValue) {
            SCORM_CONFIG.scorm.setCmi(field, decodedValue)
        }
    }
}

export default function(data) {
    try {
        const cmi = decodeAndParse(data)

        handleUpdate(
            SCORM_CONFIG.scorm.data.cmi.core.student_id,
            cmi.si,
            'cmi.core.student_id',
            ''
        )

        handleUpdate(
            SCORM_CONFIG.scorm.data.cmi.core.student_name,
            cmi.sn,
            'cmi.core.student_name',
            ''
        )

        handleUpdate(
            SCORM_CONFIG.scorm.data.cmi.core.lesson_status,
            cmi.ls,
            'cmi.core.lesson_status',
            'not attempted'
        )

        handleUpdate(
            SCORM_CONFIG.scorm.data.cmi.core.lesson_location,
            cmi.ll,
            'cmi.core.lesson_location',
            ''
        )

        //Default value for suspend_data is the existing value
        //This prevents the LMS from resetting the suspend data in error
        handleUpdate(
            SCORM_CONFIG.scorm.data.cmi.suspend_data,
            cmi.sd,
            'cmi.suspend_data',
            SCORM_CONFIG.scorm.data.cmi.suspend_data
        )

        handleUpdate(
            SCORM_CONFIG.scorm.data.cmi.core.score.raw,
            cmi.sr,
            'cmi.core.score.raw',
            '0'
        )

        handleUpdate(
            SCORM_CONFIG.scorm.data.cmi.core.score.min,
            cmi.sc,
            'cmi.core.score.min',
            ''
        )

        handleUpdate(
            SCORM_CONFIG.scorm.data.cmi.core.score.max,
            cmi.sx,
            'cmi.core.score.max',
            ''
        )

        SCORM_CONFIG.scorm.data.cmi.core.score._children = 'min,max,raw'

        //successfully loaded cmi data
        SCORM_CONFIG.cmiReceived = true
    } catch (err) {
        console.log('CMI error: ', err)
    }
}
