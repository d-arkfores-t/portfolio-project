import Base64 from '../../lib/base64'

export default class WdtBase64Adapter {
    constructor() {
        this._base64 = null;
        this._base64Regex = new RegExp(
            "^(?:[A-Za-z0-9+/]{4})*" +
            "(?:[A-Za-z0-9+/]{2}==|" +
            "[A-Za-z0-9+/]{3}=|" +
            "[A-Za-z0-9+/]{4})$"
        );
    }

    get base64() {
        return this._base64;
    }

    set base64(value) {
        if (this._base64Regex.test(value)) {
            this._base64 = value;
        } else {
            console.warn('Invalid base64 string: ');
            console.log(value)
        }
    }

    get json() {
        if (this._base64) {
            return JSON.parse(Base64.decode(this._base64));
        } else {
            return '';
        }
    }

    set json(value) {
        this._base64 = Base64.encode(JSON.stringify(value));
    }
}
