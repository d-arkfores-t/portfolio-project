// ES6 Module export
import WdtBase64Adapter from "../WdtBase64Adapter";

export const postMessageToParent = (method, name, value, stamp, exit = false) => {
    // Create the message object based on method type
    const createMessage = () => {
        const commonFields = {
            method,
            stamp
        };

        if (['connect', 'GetMisc'].includes(method)) {
            return {
                ...commonFields,
                version: 1
            };
        }

        return {
            ...commonFields,
            name,
            value,
            exit
        };
    };

    const base64Encoder = new WdtBase64Adapter()
    base64Encoder.json = createMessage()

    // Post the message to the parent
    parent.postMessage(base64Encoder.base64, SCORM_CONFIG.lmsHost);

    return true;
};
