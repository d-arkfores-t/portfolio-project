export function encodeStringForJs(input) {
    if (typeof input !== "string") {
        return input;
    }

    const replacements = {
        '\\': '\\\\',
        '\'': '\\\'',
        '"': '\\"',
        '\0': '\\0',
        '\r': '//r',
        '\n': '//n'
    };

    return input.replace(/[\\"'\0\r\n]/g, match => replacements[match]);
}

//old name: findValue TODO: remove this line!!
export function getScormValue(item, key) {
    const token = /\w+/g;
    const results = key.match(token);

    const value = results.reduce((acc, curr) => {
        return acc && acc.hasOwnProperty(curr) ? acc[curr] : "";
    }, item);

    return value;
}
