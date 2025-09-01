/*
json2.js
2012-10-08

Public Domain.

NO WARRANTY EXPRESSED OR IMPLIED. USE AT YOUR OWN RISK.

See http://www.JSON.org/js.html


This code should be minified before deployment.
See http://javascript.crockford.com/jsmin.html

USE YOUR OWN COPY. IT IS EXTREMELY UNWISE TO LOAD CODE FROM SERVERS YOU DO
NOT CONTROL.


This file creates a global JSON object containing two methods: stringify
and parse.

JSON.stringify(value, replacer, space)
    value       any JavaScript value, usually an object or array.

    replacer    an optional parameter that determines how object
                values are stringified for objects. It can be a
                function or an array of strings.

    space       an optional parameter that specifies the indentation
                of nested structures. If it is omitted, the text will
                be packed without extra whitespace. If it is a number,
                it will specify the number of spaces to indent at each
                level. If it is a string (such as '\t' or '&nbsp;'),
                it contains the characters used to indent at each level.

    This method produces a JSON text from a JavaScript value.

    When an object value is found, if the object contains a toJSON
    method, its toJSON method will be called and the result will be
    stringified. A toJSON method does not serialize: it returns the
    value represented by the name/value pair that should be serialized,
    or undefined if nothing should be serialized. The toJSON method
    will be passed the key associated with the value, and this will be
    bound to the value

    For example, this would serialize Dates as ISO strings.

        Date.prototype.toJSON = function (key) {
            function f(n) {
                // Format integers to have at least two digits.
                return n < 10 ? '0' + n : n;
            }

            return this.getUTCFullYear()   + '-' +
                 f(this.getUTCMonth() + 1) + '-' +
                 f(this.getUTCDate())      + 'T' +
                 f(this.getUTCHours())     + ':' +
                 f(this.getUTCMinutes())   + ':' +
                 f(this.getUTCSeconds())   + 'Z';
        };

    You can provide an optional replacer method. It will be passed the
    key and value of each member, with this bound to the containing
    object. The value that is returned from your method will be
    serialized. If your method returns undefined, then the member will
    be excluded from the serialization.

    If the replacer parameter is an array of strings, then it will be
    used to select the members to be serialized. It filters the results
    such that only members with keys listed in the replacer array are
    stringified.

    Values that do not have JSON representations, such as undefined or
    functions, will not be serialized. Such values in objects will be
    dropped; in arrays they will be replaced with null. You can use
    a replacer function to replace those with JSON values.
    JSON.stringify(undefined) returns undefined.

    The optional space parameter produces a stringification of the
    value that is filled with line breaks and indentation to make it
    easier to read.

    If the space parameter is a non-empty string, then that string will
    be used for indentation. If the space parameter is a number, then
    the indentation will be that many spaces.

    Example:

    text = JSON.stringify(['e', {pluribus: 'unum'}]);
    // text is '["e",{"pluribus":"unum"}]'


    text = JSON.stringify(['e', {pluribus: 'unum'}], null, '\t');
    // text is '[\n\t"e",\n\t{\n\t\t"pluribus": "unum"\n\t}\n]'

    text = JSON.stringify([new Date()], function (key, value) {
        return this[key] instanceof Date ?
            'Date(' + this[key] + ')' : value;
    });
    // text is '["Date(---current time---)"]'


JSON.parse(text, reviver)
    This method parses a JSON text to produce an object or array.
    It can throw a SyntaxError exception.

    The optional reviver parameter is a function that can filter and
    transform the results. It receives each of the keys and values,
    and its return value is used instead of the original value.
    If it returns what it received, then the structure is not modified.
    If it returns undefined then the member is deleted.

    Example:

    // Parse the text. Values that look like ISO date strings will
    // be converted to Date objects.

    myData = JSON.parse(text, function (key, value) {
        var a;
        if (typeof value === 'string') {
            a =
/^(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2}):(\d{2}(?:\.\d*)?)Z$/.exec(value);
            if (a) {
                return new Date(Date.UTC(+a[1], +a[2] - 1, +a[3], +a[4],
                    +a[5], +a[6]));
            }
        }
        return value;
    });

    myData = JSON.parse('["Date(09/09/2001)"]', function (key, value) {
        var d;
        if (typeof value === 'string' &&
                value.slice(0, 5) === 'Date(' &&
                value.slice(-1) === ')') {
            d = new Date(value.slice(5, -1));
            if (d) {
                return d;
            }
        }
        return value;
    });


This is a reference implementation. You are free to copy, modify, or
redistribute.
*/

/*jslint evil: true, regexp: true */

/*members "", "\b", "\t", "\n", "\f", "\r", "\"", JSON, "\\", apply,
    call, charCodeAt, getUTCDate, getUTCFullYear, getUTCHours,
    getUTCMinutes, getUTCMonth, getUTCSeconds, hasOwnProperty, join,
    lastIndex, length, parse, prototype, push, replace, slice, stringify,
    test, toJSON, toString, valueOf
*/


// Create a JSON object only if one does not already exist. We create the
// methods in a closure to avoid creating global variables.

if (typeof JSON !== 'object') {
    JSON = {};
}

(function () {
    'use strict';

    function f(n) {
        // Format integers to have at least two digits.
        return n < 10 ? '0' + n : n;
    }

    if (typeof Date.prototype.toJSON !== 'function') {

        Date.prototype.toJSON = function (key) {

            return isFinite(this.valueOf())
                ? this.getUTCFullYear()     + '-' +
                f(this.getUTCMonth() + 1) + '-' +
                f(this.getUTCDate())      + 'T' +
                f(this.getUTCHours())     + ':' +
                f(this.getUTCMinutes())   + ':' +
                f(this.getUTCSeconds())   + 'Z'
                : null;
        };

        String.prototype.toJSON      =
            Number.prototype.toJSON  =
                Boolean.prototype.toJSON = function (key) {
                    return this.valueOf();
                };
    }

    var cx = /[\u0000\u00ad\u0600-\u0604\u070f\u17b4\u17b5\u200c-\u200f\u2028-\u202f\u2060-\u206f\ufeff\ufff0-\uffff]/g,
        escapable = /[\\\"\x00-\x1f\x7f-\x9f\u00ad\u0600-\u0604\u070f\u17b4\u17b5\u200c-\u200f\u2028-\u202f\u2060-\u206f\ufeff\ufff0-\uffff]/g,
        gap,
        indent,
        meta = {    // table of character substitutions
            '\b': '\\b',
            '\t': '\\t',
            '\n': '\\n',
            '\f': '\\f',
            '\r': '\\r',
            '"' : '\\"',
            '\\': '\\\\'
        },
        rep;


    function quote(string) {

// If the string contains no control characters, no quote characters, and no
// backslash characters, then we can safely slap some quotes around it.
// Otherwise we must also replace the offending characters with safe escape
// sequences.

        escapable.lastIndex = 0;
        return escapable.test(string) ? '"' + string.replace(escapable, function (a) {
            var c = meta[a];
            return typeof c === 'string'
                ? c
                : '\\u' + ('0000' + a.charCodeAt(0).toString(16)).slice(-4);
        }) + '"' : '"' + string + '"';
    }


    function str(key, holder) {

// Produce a string from holder[key].

        var i,          // The loop counter.
            k,          // The member key.
            v,          // The member value.
            length,
            mind = gap,
            partial,
            value = holder[key];

// If the value has a toJSON method, call it to obtain a replacement value.

        if (value && typeof value === 'object' &&
            typeof value.toJSON === 'function') {
            value = value.toJSON(key);
        }

// If we were called with a replacer function, then call the replacer to
// obtain a replacement value.

        if (typeof rep === 'function') {
            value = rep.call(holder, key, value);
        }

// What happens next depends on the value's type.

        switch (typeof value) {
            case 'string':
                return quote(value);

            case 'number':

// JSON numbers must be finite. Encode non-finite numbers as null.

                return isFinite(value) ? String(value) : 'null';

            case 'boolean':
            case 'null':

// If the value is a boolean or null, convert it to a string. Note:
// typeof null does not produce 'null'. The case is included here in
// the remote chance that this gets fixed someday.

                return String(value);

// If the type is 'object', we might be dealing with an object or an array or
// null.

            case 'object':

// Due to a specification blunder in ECMAScript, typeof null is 'object',
// so watch out for that case.

                if (!value) {
                    return 'null';
                }

// Make an array to hold the partial results of stringifying this object value.

                gap += indent;
                partial = [];

// Is the value an array?

                if (Object.prototype.toString.apply(value) === '[object Array]') {

// The value is an array. Stringify every element. Use null as a placeholder
// for non-JSON values.

                    length = value.length;
                    for (i = 0; i < length; i += 1) {
                        partial[i] = str(i, value) || 'null';
                    }

// Join all of the elements together, separated with commas, and wrap them in
// brackets.

                    v = partial.length === 0
                        ? '[]'
                        : gap
                            ? '[\n' + gap + partial.join(',\n' + gap) + '\n' + mind + ']'
                            : '[' + partial.join(',') + ']';
                    gap = mind;
                    return v;
                }

// If the replacer is an array, use it to select the members to be stringified.

                if (rep && typeof rep === 'object') {
                    length = rep.length;
                    for (i = 0; i < length; i += 1) {
                        if (typeof rep[i] === 'string') {
                            k = rep[i];
                            v = str(k, value);
                            if (v) {
                                partial.push(quote(k) + (gap ? ': ' : ':') + v);
                            }
                        }
                    }
                } else {

// Otherwise, iterate through all of the keys in the object.

                    for (k in value) {
                        if (Object.prototype.hasOwnProperty.call(value, k)) {
                            v = str(k, value);
                            if (v) {
                                partial.push(quote(k) + (gap ? ': ' : ':') + v);
                            }
                        }
                    }
                }

// Join all of the member texts together, separated with commas,
// and wrap them in braces.

                v = partial.length === 0
                    ? '{}'
                    : gap
                        ? '{\n' + gap + partial.join(',\n' + gap) + '\n' + mind + '}'
                        : '{' + partial.join(',') + '}';
                gap = mind;
                return v;
        }
    }

// If the JSON object does not yet have a stringify method, give it one.

    if (typeof JSON.stringify !== 'function') {
        JSON.stringify = function (value, replacer, space) {

// The stringify method takes a value and an optional replacer, and an optional
// space parameter, and returns a JSON text. The replacer can be a function
// that can replace values, or an array of strings that will select the keys.
// A default replacer method can be provided. Use of the space parameter can
// produce text that is more easily readable.

            var i;
            gap = '';
            indent = '';

// If the space parameter is a number, make an indent string containing that
// many spaces.

            if (typeof space === 'number') {
                for (i = 0; i < space; i += 1) {
                    indent += ' ';
                }

// If the space parameter is a string, it will be used as the indent string.

            } else if (typeof space === 'string') {
                indent = space;
            }

// If there is a replacer, it must be a function or an array.
// Otherwise, throw an error.

            rep = replacer;
            if (replacer && typeof replacer !== 'function' &&
                (typeof replacer !== 'object' ||
                    typeof replacer.length !== 'number')) {
                throw new Error('JSON.stringify');
            }

// Make a fake root object containing our value under the key of ''.
// Return the result of stringifying the value.

            return str('', {'': value});
        };
    }


// If the JSON object does not yet have a parse method, give it one.

    if (typeof JSON.parse !== 'function') {
        JSON.parse = function (text, reviver) {

// The parse method takes a text and an optional reviver function, and returns
// a JavaScript value if the text is a valid JSON text.

            var j;

            function walk(holder, key) {

// The walk method is used to recursively walk the resulting structure so
// that modifications can be made.

                var k, v, value = holder[key];
                if (value && typeof value === 'object') {
                    for (k in value) {
                        if (Object.prototype.hasOwnProperty.call(value, k)) {
                            v = walk(value, k);
                            if (v !== undefined) {
                                value[k] = v;
                            } else {
                                delete value[k];
                            }
                        }
                    }
                }
                return reviver.call(holder, key, value);
            }


// Parsing happens in four stages. In the first stage, we replace certain
// Unicode characters with escape sequences. JavaScript handles many characters
// incorrectly, either silently deleting them, or treating them as line endings.

            text = String(text);
            cx.lastIndex = 0;
            if (cx.test(text)) {
                text = text.replace(cx, function (a) {
                    return '\\u' +
                        ('0000' + a.charCodeAt(0).toString(16)).slice(-4);
                });
            }

// In the second stage, we run the text against regular expressions that look
// for non-JSON patterns. We are especially concerned with '()' and 'new'
// because they can cause invocation, and '=' because it can cause mutation.
// But just to be safe, we want to reject all unexpected forms.

// We split the second stage into 4 regexp operations in order to work around
// crippling inefficiencies in IE's and Safari's regexp engines. First we
// replace the JSON backslash pairs with '@' (a non-JSON character). Second, we
// replace all simple value tokens with ']' characters. Third, we delete all
// open brackets that follow a colon or comma or that begin the text. Finally,
// we look to see that the remaining characters are only whitespace or ']' or
// ',' or ':' or '{' or '}'. If that is so, then the text is safe for eval.

            if (/^[\],:{}\s]*$/
                .test(text.replace(/\\(?:["\\\/bfnrt]|u[0-9a-fA-F]{4})/g, '@')
                    .replace(/"[^"\\\n\r]*"|true|false|null|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?/g, ']')
                    .replace(/(?:^|:|,)(?:\s*\[)+/g, ''))) {

// In the third stage we use the eval function to compile the text into a
// JavaScript structure. The '{' operator is subject to a syntactic ambiguity
// in JavaScript: it can begin a block or an object literal. We wrap the text
// in parens to eliminate the ambiguity.

                j = eval('(' + text + ')');

// In the optional fourth stage, we recursively walk the new structure, passing
// each name/value pair to a reviver function for possible transformation.

                return typeof reviver === 'function'
                    ? walk({'': j}, '')
                    : j;
            }

// If the text is not JSON parseable, then a SyntaxError is thrown.

            throw new SyntaxError('JSON.parse');
        };
    }
}());

/**
 *
 *  Base64 encode / decode
 *  http://www.webtoolkit.info/
 *
 **/

var Base64 = {

    // private property
    _keyStr : "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/=",

    // public method for encoding
    encode : function (input) {
        var output = "";
        var chr1, chr2, chr3, enc1, enc2, enc3, enc4;
        var i = 0;

        input = Base64._utf8_encode(input);

        while (i < input.length) {

            chr1 = input.charCodeAt(i++);
            chr2 = input.charCodeAt(i++);
            chr3 = input.charCodeAt(i++);

            enc1 = chr1 >> 2;
            enc2 = ((chr1 & 3) << 4) | (chr2 >> 4);
            enc3 = ((chr2 & 15) << 2) | (chr3 >> 6);
            enc4 = chr3 & 63;

            if (isNaN(chr2)) {
                enc3 = enc4 = 64;
            } else if (isNaN(chr3)) {
                enc4 = 64;
            }

            output = output +
                this._keyStr.charAt(enc1) + this._keyStr.charAt(enc2) +
                this._keyStr.charAt(enc3) + this._keyStr.charAt(enc4);

        }

        return output;
    },

    // public method for decoding
    decode : function (input) {
        var output = "";
        var chr1, chr2, chr3;
        var enc1, enc2, enc3, enc4;
        var i = 0;

        input = input.replace(/[^A-Za-z0-9\+\/\=]/g, "");

        while (i < input.length) {

            enc1 = this._keyStr.indexOf(input.charAt(i++));
            enc2 = this._keyStr.indexOf(input.charAt(i++));
            enc3 = this._keyStr.indexOf(input.charAt(i++));
            enc4 = this._keyStr.indexOf(input.charAt(i++));

            chr1 = (enc1 << 2) | (enc2 >> 4);
            chr2 = ((enc2 & 15) << 4) | (enc3 >> 2);
            chr3 = ((enc3 & 3) << 6) | enc4;

            output = output + String.fromCharCode(chr1);

            if (enc3 != 64) {
                output = output + String.fromCharCode(chr2);
            }
            if (enc4 != 64) {
                output = output + String.fromCharCode(chr3);
            }

        }

        output = Base64._utf8_decode(output);

        return output;

    },

    // private method for UTF-8 encoding
    _utf8_encode : function (string) {
        string = string.replace(/\r\n/g,"\n");
        var utftext = "";

        for (var n = 0; n < string.length; n++) {

            var c = string.charCodeAt(n);

            if (c < 128) {
                utftext += String.fromCharCode(c);
            }
            else if((c > 127) && (c < 2048)) {
                utftext += String.fromCharCode((c >> 6) | 192);
                utftext += String.fromCharCode((c & 63) | 128);
            }
            else {
                utftext += String.fromCharCode((c >> 12) | 224);
                utftext += String.fromCharCode(((c >> 6) & 63) | 128);
                utftext += String.fromCharCode((c & 63) | 128);
            }

        }

        return utftext;
    },

    // private method for UTF-8 decoding
    _utf8_decode : function (utftext) {
        var string = "";
        var i = 0;
        var c = c1 = c2 = 0;

        while ( i < utftext.length ) {

            c = utftext.charCodeAt(i);

            if (c < 128) {
                string += String.fromCharCode(c);
                i++;
            }
            else if((c > 191) && (c < 224)) {
                c2 = utftext.charCodeAt(i+1);
                string += String.fromCharCode(((c & 31) << 6) | (c2 & 63));
                i += 2;
            }
            else {
                c2 = utftext.charCodeAt(i+1);
                c3 = utftext.charCodeAt(i+2);
                string += String.fromCharCode(((c & 15) << 12) | ((c2 & 63) << 6) | (c3 & 63));
                i += 3;
            }

        }

        return string;
    }

}

var base64Matcher = new RegExp("^(?:[A-Za-z0-9+/]{4})*(?:[A-Za-z0-9+/]{2}==|[A-Za-z0-9+/]{3}=|[A-Za-z0-9+/]{4})$");

function Base64_string_encode(input) {
    if (typeof input == "string") {
        return Base64.encode(input);
    }
}

function Base64_string_decode(input) {
    if (base64Matcher.test(input)) {
        return Base64.decode(input);
    } else {
        return input;
    }
}
}

/**
 * js_string_encode function
 *
 * This is needed as we use eval below to set a string. If the value we are setting contains characters like quotes or
 * carriage returns they need to be converted to \" or \n otherwise the eval results in an illegal statement that will cause a js error
 *
 **/
function js_string_encode(input) {

    if (typeof input == "string") {

        str = input;

        str = str.replace(/\\/g,'\\\\');
        str = str.replace(/\'/g,'\\\'');
        str = str.replace(/\"/g,'\\"');
        str = str.replace(/\0/g,'\\0');
        //str = str.replace(/(\r\n|[\r\n])/g,'//n');
        str = str.replace(/\r/g,'//r');
        str = str.replace(/\n/g,'//n');

        //str = Base64.encode(input);

        return str;
    } else
        return input;

}

function urldecode(str) {
    //return decodeURIComponent((str+'').replace(/\+/g, '%20'));
    if (str) {
        return unescape((str + '').replace(/\+/g, '%20'));
    }
}

function doesUrlParamExist(name) {
    var results = new RegExp('[\\?&]' + name + '=([^&#]*)').exec(window.location.href);
    if (results) {
        return true;
    }
    return false;
}

function getUrlParam(name) {
    var results = new RegExp('[\\?&]' + name + '=([^&#]*)').exec(window.location.href);
    if (!results) {
        return 0;
    }
    return results[1] || 0;
}

function getParamFromUrl(name, url) {
    var parts = url.substr(1).split('/'), value = '';
    while (parts.length && !value) {
        if (parts.shift() === name) {
            value = parts.shift();
        } else {
            parts.shift();
        }
    }
    return value;
}

function findValue(item, name) {
    var token = /\w+/g;
    var results = name.match(token);

    var temp = item;
    for (var i=0; i < results.length; i++) {
        try {
            temp = temp[results[i]];
        } catch (e) {
            temp = "";
        }
    }
    return temp;
}

/*
 * jQuery postMessage - v0.5 - 9/11/2009
 * http://benalman.com/projects/jquery-postmessage-plugin/
 *
 * Copyright (c) 2009 "Cowboy" Ben Alman
 * Dual licensed under the MIT and GPL licenses.
 * http://benalman.com/about/license/
 */
(function($){var g,d,j=1,a,b=this,f=!1,h="postMessage",e="addEventListener",c,i=b[h]&&!$.browser.opera;$[h]=function(k,l,m){if(!l){return}k=typeof k==="string"?k:$.param(k);m=m||parent;if(i){m[h](k,l.replace(/([^:]+:\/\/[^\/]+).*/,"$1"))}else{if(l){m.location=l.replace(/#.*$/,"")+"#"+(+new Date)+(j++)+"&"+k}}};$.receiveMessage=c=function(l,m,k){if(i){if(l){a&&c();a=function(n){if((typeof m==="string"&&n.origin!==m)||($.isFunction(m)&&m(n.origin)===f)){return f}l(n)}}if(b[e]){b[l?e:"removeEventListener"]("message",a,f)}else{b[l?"attachEvent":"detachEvent"]("onmessage",a)}}else{g&&clearInterval(g);g=null;if(l){k=typeof m==="number"?m:typeof k==="number"?k:100;g=setInterval(function(){var o=document.location.hash,n=/^#?\d+&/;if(o!==d&&n.test(o)){d=o;l({data:o.replace(n,"")})}},k)}}}})(jQuery);

(function(self, undefined) {function Call(t,l){var n=arguments.length>2?arguments[2]:[];if(!1===IsCallable(t))throw new TypeError(Object.prototype.toString.call(t)+"is not a function.");return t.apply(l,n)}function CreateMethodProperty(e,r,t){var a={value:t,writable:!0,enumerable:!1,configurable:!0};Object.defineProperty(e,r,a)}function Get(n,t){return n[t]}function HasOwnProperty(r,t){return Object.prototype.hasOwnProperty.call(r,t)}function IsCallable(n){return"function"==typeof n}function SameValueNonNumber(e,n){return e===n}function ToObject(e){if(null===e||e===undefined)throw TypeError();return Object(e)}function GetV(t,e){return ToObject(t)[e]}function GetMethod(e,n){var r=GetV(e,n);if(null===r||r===undefined)return undefined;if(!1===IsCallable(r))throw new TypeError("Method not callable: "+n);return r}function Type(e){switch(typeof e){case"undefined":return"undefined";case"boolean":return"boolean";case"number":return"number";case"string":return"string";case"symbol":return"symbol";default:return null===e?"null":"Symbol"in self&&(e instanceof self.Symbol||e.constructor===self.Symbol)?"symbol":"object"}}function OrdinaryToPrimitive(r,t){if("string"===t)var e=["toString","valueOf"];else e=["valueOf","toString"];for(var i=0;i<e.length;++i){var n=e[i],a=Get(r,n);if(IsCallable(a)){var o=Call(a,r);if("object"!==Type(o))return o}}throw new TypeError("Cannot convert to primitive.")}function SameValueZero(n,e){return Type(n)===Type(e)&&("number"===Type(n)?!(!isNaN(n)||!isNaN(e))||(1/n===Infinity&&1/e==-Infinity||(1/n==-Infinity&&1/e===Infinity||n===e)):SameValueNonNumber(n,e))}function ToInteger(n){if("symbol"===Type(n))throw new TypeError("Cannot convert a Symbol value to a number");var t=Number(n);return isNaN(t)?0:1/t===Infinity||1/t==-Infinity||t===Infinity||t===-Infinity?t:(t<0?-1:1)*Math.floor(Math.abs(t))}function ToLength(n){var t=ToInteger(n);return t<=0?0:Math.min(t,Math.pow(2,53)-1)}function ToPrimitive(e){var t=arguments.length>1?arguments[1]:undefined;if("object"===Type(e)){if(arguments.length<2)var i="default";else t===String?i="string":t===Number&&(i="number");var r="function"==typeof self.Symbol&&"symbol"==typeof self.Symbol.toPrimitive?GetMethod(e,self.Symbol.toPrimitive):undefined;if(r!==undefined){var n=Call(r,e,[i]);if("object"!==Type(n))return n;throw new TypeError("Cannot convert exotic object to primitive.")}return"default"===i&&(i="number"),OrdinaryToPrimitive(e,i)}return e}function ToString(t){switch(Type(t)){case"symbol":throw new TypeError("Cannot convert a Symbol value to a string");case"object":return ToString(ToPrimitive(t,String));default:return String(t)}}function ToPropertyKey(r){var i=ToPrimitive(r,String);return"symbol"===Type(i)?i:ToString(i)}CreateMethodProperty(Array.prototype,"includes",function e(r){"use strict";var t=ToObject(this),o=ToLength(Get(t,"length"));if(0===o)return!1;var n=ToInteger(arguments[1]);if(n>=0)var a=n;else(a=o+n)<0&&(a=0);for(;a<o;){var i=Get(t,ToString(a));if(SameValueZero(r,i))return!0;a+=1}return!1});!function(){var e=Object.getOwnPropertyDescriptor,t=function(){try{return 1===Object.defineProperty(document.createElement("div"),"one",{get:function(){return 1}}).one}catch(e){return!1}},r={}.toString,n="".split;CreateMethodProperty(Object,"getOwnPropertyDescriptor",function c(o,i){var a=ToObject(o);a=("string"===Type(a)||a instanceof String)&&"[object String]"==r.call(o)?n.call(o,""):Object(o);var u=ToPropertyKey(i);if(t)try{return e(a,u)}catch(l){}if(HasOwnProperty(a,u))return{enumerable:!0,configurable:!0,writable:!0,value:a[u]}})}();CreateMethodProperty(Object,"keys",function(){"use strict";function t(){var t;try{t=Object.create({})}catch(r){return!0}return o.call(t,"__proto__")}function r(t){var r=n.call(t),e="[object Arguments]"===r;return e||(e="[object Array]"!==r&&null!==t&&"object"==typeof t&&"number"==typeof t.length&&t.length>=0&&"[object Function]"===n.call(t.callee)),e}var e=Object.prototype.hasOwnProperty,n=Object.prototype.toString,o=Object.prototype.propertyIsEnumerable,c=!o.call({toString:null},"toString"),l=o.call(function(){},"prototype"),i=["toString","toLocaleString","valueOf","hasOwnProperty","isPrototypeOf","propertyIsEnumerable","constructor"],u=function(t){var r=t.constructor;return r&&r.prototype===t},a={$console:!0,$external:!0,$frame:!0,$frameElement:!0,$frames:!0,$innerHeight:!0,$innerWidth:!0,$outerHeight:!0,$outerWidth:!0,$pageXOffset:!0,$pageYOffset:!0,$parent:!0,$scrollLeft:!0,$scrollTop:!0,$scrollX:!0,$scrollY:!0,$self:!0,$webkitIndexedDB:!0,$webkitStorageInfo:!0,$window:!0},f=function(){if("undefined"==typeof window)return!1;for(var t in window)try{if(!a["$"+t]&&e.call(window,t)&&null!==window[t]&&"object"==typeof window[t])try{u(window[t])}catch(r){return!0}}catch(r){return!0}return!1}(),p=function(t){if("undefined"==typeof window||!f)return u(t);try{return u(t)}catch(r){return!1}};return function s(o){var u="[object Function]"===n.call(o),a=r(o),f="[object String]"===n.call(o),s=[];if(o===undefined||null===o)throw new TypeError("Cannot convert undefined or null to object");var y=l&&u;if(f&&o.length>0&&!e.call(o,0))for(var h=0;h<o.length;++h)s.push(String(h));if(a&&o.length>0)for(var g=0;g<o.length;++g)s.push(String(g));else for(var w in o)t()&&"__proto__"===w||y&&"prototype"===w||!e.call(o,w)||s.push(String(w));if(c)for(var d=p(o),$=0;$<i.length;++$)d&&"constructor"===i[$]||!e.call(o,i[$])||s.push(i[$]);return s}}());!function(){var t={}.toString,e="".split,r=[].concat,o=Object.prototype.hasOwnProperty,c=Object.getOwnPropertyNames||Object.keys,n="object"==typeof self?c(self):[];CreateMethodProperty(Object,"getOwnPropertyNames",function l(a){var p=ToObject(a);if("[object Window]"===t.call(p))try{return c(p)}catch(j){return r.call([],n)}p="[object String]"==t.call(p)?e.call(p,""):Object(p);for(var i=c(p),s=["length","prototype"],O=0;O<s.length;O++){var b=s[O];o.call(p,b)&&!i.includes(b)&&i.push(b)}if(i.includes("__proto__")){var f=i.indexOf("__proto__");i.splice(f,1)}return i})}();!function(e,r,n){"use strict";function t(e){if("symbol"===Type(e))return e;throw TypeError(e+" is not a symbol")}var u,o=function(){try{var r={};return e.defineProperty(r,"t",{configurable:!0,enumerable:!1,get:function(){return!0},set:undefined}),!!r.t}catch(n){return!1}}(),i=0,a=""+Math.random(),c="__symbol:",l=c.length,f="__symbol@@"+a,s={},v="defineProperty",y="defineProperties",b="getOwnPropertyNames",p="getOwnPropertyDescriptor",h="propertyIsEnumerable",m=e.prototype,d=m.hasOwnProperty,g=m[h],w=m.toString,S=Array.prototype.concat,P=e.getOwnPropertyNames?e.getOwnPropertyNames(self):[],O=e[b],j=function $(e){if("[object Window]"===w.call(e))try{return O(e)}catch(r){return S.call([],P)}return O(e)},E=e[p],N=e.create,T=e.keys,_=e.freeze||e,k=e[v],F=e[y],I=E(e,b),x=function(e,r,n){if(!d.call(e,f))try{k(e,f,{enumerable:!1,configurable:!1,writable:!1,value:{}})}catch(t){e[f]={}}e[f]["@@"+r]=n},z=function(e,r){var n=N(e);return j(r).forEach(function(e){q.call(r,e)&&L(n,e,r[e])}),n},A=function(e){var r=N(e);return r.enumerable=!1,r},D=function ee(){},M=function(e){return e!=f&&!d.call(H,e)},W=function(e){return e!=f&&d.call(H,e)},q=function re(e){var r=""+e;return W(r)?d.call(this,r)&&this[f]&&this[f]["@@"+r]:g.call(this,e)},B=function(r){var n={enumerable:!1,configurable:!0,get:D,set:function(e){u(this,r,{enumerable:!1,configurable:!0,writable:!0,value:e}),x(this,r,!0)}};try{k(m,r,n)}catch(o){m[r]=n.value}H[r]=k(e(r),"constructor",J);var t=E(G.prototype,"description");return t&&k(H[r],"description",t),_(H[r])},C=function(e){var r=t(e);if(Y){var n=V(r);if(""!==n)return n.slice(1,-1)}if(s[r]!==undefined)return s[r];var u=r.toString(),o=u.lastIndexOf("0.");return u=u.slice(10,o),""===u?undefined:u},G=function ne(){var r=arguments[0];if(this instanceof ne)throw new TypeError("Symbol is not a constructor");var n=c.concat(r||"",a,++i);r===undefined||null!==r&&!isNaN(r)&&""!==String(r)||(s[n]=String(r));var t=B(n);return o||e.defineProperty(t,"description",{configurable:!0,enumerable:!1,value:C(t)}),t},H=N(null),J={value:G},K=function(e){return H[e]},L=function te(e,r,n){var t=""+r;return W(t)?(u(e,t,n.enumerable?A(n):n),x(e,t,!!n.enumerable)):k(e,r,n),e},Q=function(e){return function(r){return d.call(e,f)&&d.call(e[f],"@@"+r)}},R=function ue(e){return j(e).filter(e===m?Q(e):W).map(K)};I.value=L,k(e,v,I),I.value=R,k(e,"getOwnPropertySymbols",I),I.value=function oe(e){return j(e).filter(M)},k(e,b,I),I.value=function ie(e,r){var n=R(r);return n.length?T(r).concat(n).forEach(function(n){q.call(r,n)&&L(e,n,r[n])}):F(e,r),e},k(e,y,I),I.value=q,k(m,h,I),I.value=G,k(n,"Symbol",I),I.value=function(e){var r=c.concat(c,e,a);return r in m?H[r]:B(r)},k(G,"for",I),I.value=function(e){if(M(e))throw new TypeError(e+" is not a symbol");return d.call(H,e)?e.slice(2*l,-a.length):void 0},k(G,"keyFor",I),I.value=function ae(e,r){var n=E(e,r);return n&&W(r)&&(n.enumerable=q.call(e,r)),n},k(e,p,I),I.value=function ce(e,r){return 1===arguments.length||void 0===r?N(e):z(e,r)},k(e,"create",I);var U=null===function(){return this}.call(null);if(I.value=U?function(){var e=w.call(this);return"[object String]"===e&&W(this)?"[object Symbol]":e}:function(){if(this===window)return"[object Null]";var e=w.call(this);return"[object String]"===e&&W(this)?"[object Symbol]":e},k(m,"toString",I),u=function(e,r,n){var t=E(m,r);delete m[r],k(e,r,n),e!==m&&k(m,r,t)},function(){try{var r={};return e.defineProperty(r,"t",{configurable:!0,enumerable:!1,get:function(){return!0},set:undefined}),!!r.t}catch(n){return!1}}()){var V;try{V=Function("s","var v = s.valueOf(); return { [v]() {} }[v].name;")}catch(Z){}var X=function(){},Y=V&&"inferred"===X.name?V:null;e.defineProperty(n.Symbol.prototype,"description",{configurable:!0,enumerable:!1,get:function(){return C(this)}})}}(Object,0,self);Object.defineProperty(self.Symbol,"iterator",{value:self.Symbol("iterator")});Object.defineProperty(Symbol,"toStringTag",{value:Symbol("toStringTag")});!function(){"use strict";function n(){return tn[q][B]||D}function t(n){return n&&"object"==typeof n}function e(n){return"function"==typeof n}function r(n,t){return n instanceof t}function o(n){return r(n,A)}function i(n,t,e){if(!t(n))throw a(e)}function u(){try{return b.apply(R,arguments)}catch(n){return Y.e=n,Y}}function c(n,t){return b=n,R=t,u}function f(n,t){function e(){for(var e=0;e<o;)t(r[e],r[e+1]),r[e++]=T,r[e++]=T;o=0,r.length>n&&(r.length=n)}var r=L(n),o=0;return function(n,t){r[o++]=n,r[o++]=t,2===o&&tn.nextTick(e)}}function s(n,t){var o,i,u,f,s=0;if(!n)throw a(N);var l=n[tn[q][z]];if(e(l))i=l.call(n);else{if(!e(n.next)){if(r(n,L)){for(o=n.length;s<o;)t(n[s],s++);return s}throw a(N)}i=n}for(;!(u=i.next()).done;)if((f=c(t)(u.value,s++))===Y)throw e(i[G])&&i[G](),f.e;return s}function a(n){return new TypeError(n)}function l(n){return(n?"":Q)+(new A).stack}function h(n,t){var e="on"+n.toLowerCase(),r=F[e];E&&E.listeners(n).length?n===X?E.emit(n,t._v,t):E.emit(n,t):r?r({reason:t._v,promise:t}):tn[n](t._v,t)}function v(n){return n&&n._s}function _(n){if(v(n))return new n(Z);var t,r,o;return t=new n(function(n,e){if(t)throw a();r=n,o=e}),i(r,e),i(o,e),t}function d(n,t){var e=!1;return function(r){e||(e=!0,I&&(n[M]=l(!0)),t===U?g(n,r):y(n,t,r))}}function p(n,t,r,o){return e(r)&&(t._onFulfilled=r),e(o)&&(n[J]&&h(W,n),t._onRejected=o),I&&(t._p=n),n[n._c++]=t,n._s!==$&&rn(n,t),t}function m(n){if(n._umark)return!0;n._umark=!0;for(var t,e=0,r=n._c;e<r;)if(t=n[e++],t._onRejected||m(t))return!0}function w(n,t){function e(n){return r.push(n.replace(/^\s+|\s+$/g,""))}var r=[];return I&&(t[M]&&e(t[M]),function o(n){n&&K in n&&(o(n._next),e(n[K]+""),o(n._p))}(t)),(n&&n.stack?n.stack:n)+("\n"+r.join("\n")).replace(nn,"")}function j(n,t){return n(t)}function y(n,t,e){var r=0,i=n._c;if(n._s===$)for(n._s=t,n._v=e,t===O&&(I&&o(e)&&(e.longStack=w(e,n)),on(n));r<i;)rn(n,n[r++]);return n}function g(n,r){if(r===n&&r)return y(n,O,a(V)),n;if(r!==S&&(e(r)||t(r))){var o=c(k)(r);if(o===Y)return y(n,O,o.e),n;e(o)?(I&&v(r)&&(n._next=r),v(r)?x(n,r,o):tn.nextTick(function(){x(n,r,o)})):y(n,U,r)}else y(n,U,r);return n}function k(n){return n.then}function x(n,t,e){var r=c(e,t)(function(e){t&&(t=S,g(n,e))},function(e){t&&(t=S,y(n,O,e))});r===Y&&t&&(y(n,O,r.e),t=S)}var T,b,R,S=null,C="object"==typeof self,F=self,P=F.Promise,E=F.process,H=F.console,I=!0,L=Array,A=Error,O=1,U=2,$=3,q="Symbol",z="iterator",B="species",D=q+"("+B+")",G="return",J="_uh",K="_pt",M="_st",N="Invalid argument",Q="\nFrom previous ",V="Chaining cycle detected for promise",W="rejectionHandled",X="unhandledRejection",Y={e:S},Z=function(){},nn=/^.+\/node_modules\/yaku\/.+\n?/gm,tn=function(n){var r,o=this;if(!t(o)||o._s!==T)throw a("Invalid this");if(o._s=$,I&&(o[K]=l()),n!==Z){if(!e(n))throw a(N);r=c(n)(d(o,U),d(o,O)),r===Y&&y(o,O,r.e)}};tn["default"]=tn,function en(n,t){for(var e in t)n[e]=t[e]}(tn.prototype,{then:function(n,t){if(this._s===undefined)throw a();return p(this,_(tn.speciesConstructor(this,tn)),n,t)},"catch":function(n){return this.then(T,n)},"finally":function(n){return this.then(function(t){return tn.resolve(n()).then(function(){return t})},function(t){return tn.resolve(n()).then(function(){throw t})})},_c:0,_p:S}),tn.resolve=function(n){return v(n)?n:g(_(this),n)},tn.reject=function(n){return y(_(this),O,n)},tn.race=function(n){var t=this,e=_(t),r=function(n){y(e,U,n)},o=function(n){y(e,O,n)},i=c(s)(n,function(n){t.resolve(n).then(r,o)});return i===Y?t.reject(i.e):e},tn.all=function(n){function t(n){y(o,O,n)}var e,r=this,o=_(r),i=[];return(e=c(s)(n,function(n,u){r.resolve(n).then(function(n){i[u]=n,--e||y(o,U,i)},t)}))===Y?r.reject(e.e):(e||y(o,U,[]),o)},tn.Symbol=F[q]||{},c(function(){Object.defineProperty(tn,n(),{get:function(){return this}})})(),tn.speciesConstructor=function(t,e){var r=t.constructor;return r?r[n()]||e:e},tn.unhandledRejection=function(n,t){H&&H.error("Uncaught (in promise)",I?t.longStack:w(n,t))},tn.rejectionHandled=Z,tn.enableLongStackTrace=function(){I=!0},tn.nextTick=C?function(n){P?new P(function(n){n()}).then(n):setTimeout(n)}:E.nextTick,tn._s=1;var rn=f(999,function(n,t){var e,r;return(r=n._s!==O?t._onFulfilled:t._onRejected)===T?void y(t,n._s,n._v):(e=c(j)(r,n._v))===Y?void y(t,O,e.e):void g(t,e)}),on=f(9,function(n){m(n)||(n[J]=1,h(X,n))});F.Promise=tn}();!function(t,e){"object"==typeof exports&&"undefined"!=typeof module?e(exports):"function"==typeof define&&define.amd?define(["exports"],e):e(t.WHATWGFetch={})}(this,function(t){"use strict";function e(t){return t&&DataView.prototype.isPrototypeOf(t)}function r(t){if("string"!=typeof t&&(t=String(t)),/[^a-z0-9\-#$%&'*+.^_`|~]/i.test(t))throw new TypeError("Invalid character in header field name");return t.toLowerCase()}function o(t){return"string"!=typeof t&&(t=String(t)),t}function n(t){var e={next:function(){var e=t.shift();return{done:e===undefined,value:e}}};return v.iterable&&(e[Symbol.iterator]=function(){return e}),e}function i(t){this.map={},t instanceof i?t.forEach(function(t,e){this.append(e,t)},this):Array.isArray(t)?t.forEach(function(t){this.append(t[0],t[1])},this):t&&Object.getOwnPropertyNames(t).forEach(function(e){this.append(e,t[e])},this)}function s(t){if(t.bodyUsed)return Promise.reject(new TypeError("Already read"));t.bodyUsed=!0}function a(t){return new Promise(function(e,r){t.onload=function(){e(t.result)},t.onerror=function(){r(t.error)}})}function f(t){var e=new FileReader,r=a(e);return e.readAsArrayBuffer(t),r}function u(t){var e=new FileReader,r=a(e);return e.readAsText(t),r}function h(t){for(var e=new Uint8Array(t),r=new Array(e.length),o=0;o<e.length;o++)r[o]=String.fromCharCode(e[o]);return r.join("")}function d(t){if(t.slice)return t.slice(0);var e=new Uint8Array(t.byteLength);return e.set(new Uint8Array(t)),e.buffer}function c(){return this.bodyUsed=!1,this._initBody=function(t){this._bodyInit=t,t?"string"==typeof t?this._bodyText=t:v.blob&&Blob.prototype.isPrototypeOf(t)?this._bodyBlob=t:v.formData&&FormData.prototype.isPrototypeOf(t)?this._bodyFormData=t:v.searchParams&&URLSearchParams.prototype.isPrototypeOf(t)?this._bodyText=t.toString():v.arrayBuffer&&v.blob&&e(t)?(this._bodyArrayBuffer=d(t.buffer),this._bodyInit=new Blob([this._bodyArrayBuffer])):v.arrayBuffer&&(ArrayBuffer.prototype.isPrototypeOf(t)||A(t))?this._bodyArrayBuffer=d(t):this._bodyText=t=Object.prototype.toString.call(t):this._bodyText="",this.headers.get("content-type")||("string"==typeof t?this.headers.set("content-type","text/plain;charset=UTF-8"):this._bodyBlob&&this._bodyBlob.type?this.headers.set("content-type",this._bodyBlob.type):v.searchParams&&URLSearchParams.prototype.isPrototypeOf(t)&&this.headers.set("content-type","application/x-www-form-urlencoded;charset=UTF-8"))},v.blob&&(this.blob=function(){var t=s(this);if(t)return t;if(this._bodyBlob)return Promise.resolve(this._bodyBlob);if(this._bodyArrayBuffer)return Promise.resolve(new Blob([this._bodyArrayBuffer]));if(this._bodyFormData)throw new Error("could not read FormData body as blob");return Promise.resolve(new Blob([this._bodyText]))},this.arrayBuffer=function(){return this._bodyArrayBuffer?s(this)||Promise.resolve(this._bodyArrayBuffer):this.blob().then(f)}),this.text=function(){var t=s(this);if(t)return t;if(this._bodyBlob)return u(this._bodyBlob);if(this._bodyArrayBuffer)return Promise.resolve(h(this._bodyArrayBuffer));if(this._bodyFormData)throw new Error("could not read FormData body as text");return Promise.resolve(this._bodyText)},v.formData&&(this.formData=function(){return this.text().then(l)}),this.json=function(){return this.text().then(JSON.parse)},this}function y(t){var e=t.toUpperCase();return _.indexOf(e)>-1?e:t}function p(t,e){e=e||{};var r=e.body;if(t instanceof p){if(t.bodyUsed)throw new TypeError("Already read");this.url=t.url,this.credentials=t.credentials,e.headers||(this.headers=new i(t.headers)),this.method=t.method,this.mode=t.mode,this.signal=t.signal,r||null==t._bodyInit||(r=t._bodyInit,t.bodyUsed=!0)}else this.url=String(t);if(this.credentials=e.credentials||this.credentials||"same-origin",!e.headers&&this.headers||(this.headers=new i(e.headers)),this.method=y(e.method||this.method||"GET"),this.mode=e.mode||this.mode||null,this.signal=e.signal||this.signal,this.referrer=null,("GET"===this.method||"HEAD"===this.method)&&r)throw new TypeError("Body not allowed for GET or HEAD requests");this._initBody(r)}function l(t){var e=new FormData;return t.trim().split("&").forEach(function(t){if(t){var r=t.split("="),o=r.shift().replace(/\+/g," "),n=r.join("=").replace(/\+/g," ");e.append(decodeURIComponent(o),decodeURIComponent(n))}}),e}function b(t){var e=new i;return t.replace(/\r?\n[\t ]+/g," ").split(/\r?\n/).forEach(function(t){var r=t.split(":"),o=r.shift().trim();if(o){var n=r.join(":").trim();e.append(o,n)}}),e}function m(t,e){e||(e={}),this.type="default",this.status=e.status===undefined?200:e.status,this.ok=this.status>=200&&this.status<300,this.statusText="statusText"in e?e.statusText:"OK",this.headers=new i(e.headers),this.url=e.url||"",this._initBody(t)}function w(e,r){return new Promise(function(o,n){function i(){a.abort()}var s=new p(e,r);if(s.signal&&s.signal.aborted)return n(new t.DOMException("Aborted","AbortError"));var a=new XMLHttpRequest;a.onload=function(){var t={status:a.status,statusText:a.statusText,headers:b(a.getAllResponseHeaders()||"")};t.url="responseURL"in a?a.responseURL:t.headers.get("X-Request-URL");var e="response"in a?a.response:a.responseText;o(new m(e,t))},a.onerror=function(){n(new TypeError("Network request failed"))},a.ontimeout=function(){n(new TypeError("Network request failed"))},a.onabort=function(){n(new t.DOMException("Aborted","AbortError"))},a.open(s.method,s.url,!0),"include"===s.credentials?a.withCredentials=!0:"omit"===s.credentials&&(a.withCredentials=!1),"responseType"in a&&v.blob&&(a.responseType="blob"),s.headers.forEach(function(t,e){a.setRequestHeader(e,t)}),s.signal&&(s.signal.addEventListener("abort",i),a.onreadystatechange=function(){4===a.readyState&&s.signal.removeEventListener("abort",i)}),a.send("undefined"==typeof s._bodyInit?null:s._bodyInit)})}var v={searchParams:"URLSearchParams"in self,iterable:"Symbol"in self&&"iterator"in Symbol,blob:"FileReader"in self&&"Blob"in self&&function(){try{return new Blob,!0}catch(t){return!1}}(),formData:"FormData"in self,arrayBuffer:"ArrayBuffer"in self};if(v.arrayBuffer)var E=["[object Int8Array]","[object Uint8Array]","[object Uint8ClampedArray]","[object Int16Array]","[object Uint16Array]","[object Int32Array]","[object Uint32Array]","[object Float32Array]","[object Float64Array]"],A=ArrayBuffer.isView||function(t){return t&&E.indexOf(Object.prototype.toString.call(t))>-1};i.prototype.append=function(t,e){t=r(t),e=o(e);var n=this.map[t];this.map[t]=n?n+", "+e:e},i.prototype["delete"]=function(t){delete this.map[r(t)]},i.prototype.get=function(t){return t=r(t),this.has(t)?this.map[t]:null},i.prototype.has=function(t){return this.map.hasOwnProperty(r(t))},i.prototype.set=function(t,e){this.map[r(t)]=o(e)},i.prototype.forEach=function(t,e){for(var r in this.map)this.map.hasOwnProperty(r)&&t.call(e,this.map[r],r,this)},i.prototype.keys=function(){var t=[];return this.forEach(function(e,r){t.push(r)}),n(t)},i.prototype.values=function(){var t=[];return this.forEach(function(e){t.push(e)}),n(t)},i.prototype.entries=function(){var t=[];return this.forEach(function(e,r){t.push([r,e])}),n(t)},v.iterable&&(i.prototype[Symbol.iterator]=i.prototype.entries);var _=["DELETE","GET","HEAD","OPTIONS","POST","PUT"];p.prototype.clone=function(){return new p(this,{body:this._bodyInit})},c.call(p.prototype),c.call(m.prototype),m.prototype.clone=function(){return new m(this._bodyInit,{status:this.status,statusText:this.statusText,headers:new i(this.headers),url:this.url})},m.error=function(){var t=new m(null,{status:0,statusText:""});return t.type="error",t};var x=[301,302,303,307,308];m.redirect=function(t,e){if(-1===x.indexOf(e))throw new RangeError("Invalid status code");return new m(null,{status:e,headers:{location:t}})},t.DOMException=self.DOMException;try{new t.DOMException}catch(g){t.DOMException=function(t,e){this.message=t,this.name=e;var r=Error(t);this.stack=r.stack},t.DOMException.prototype=Object.create(Error.prototype),t.DOMException.prototype.constructor=t.DOMException}w.polyfill=!0,self.fetch=w,self.Headers=i,self.Request=p,self.Response=m,t.Headers=i,t.Request=p,t.Response=m,t.fetch=w,Object.defineProperty(t,"__esModule",{value:!0})});})('object' === typeof window && window || 'object' === typeof self && self || 'object' === typeof global && global || {});

(function(self, undefined) {function Call(t,l){var n=arguments.length>2?arguments[2]:[];if(!1===IsCallable(t))throw new TypeError(Object.prototype.toString.call(t)+"is not a function.");return t.apply(l,n)}function CreateMethodProperty(e,r,t){var a={value:t,writable:!0,enumerable:!1,configurable:!0};Object.defineProperty(e,r,a)}function Get(n,t){return n[t]}function IsCallable(n){return"function"==typeof n}function RequireObjectCoercible(e){if(null===e||e===undefined)throw TypeError(Object.prototype.toString.call(e)+" is not coercible to Object.");return e}function ToBoolean(o){return Boolean(o)}function ToObject(e){if(null===e||e===undefined)throw TypeError();return Object(e)}function GetV(t,e){return ToObject(t)[e]}function GetMethod(e,n){var r=GetV(e,n);if(null===r||r===undefined)return undefined;if(!1===IsCallable(r))throw new TypeError("Method not callable: "+n);return r}function Type(e){switch(typeof e){case"undefined":return"undefined";case"boolean":return"boolean";case"number":return"number";case"string":return"string";case"symbol":return"symbol";default:return null===e?"null":"Symbol"in self&&(e instanceof self.Symbol||e.constructor===self.Symbol)?"symbol":"object"}}function IsRegExp(e){if("object"!==Type(e))return!1;var n="Symbol"in self&&"match"in self.Symbol?Get(e,self.Symbol.match):undefined;if(n!==undefined)return ToBoolean(n);try{var t=e.lastIndex;return e.lastIndex=0,RegExp.prototype.exec.call(e),!0}catch(l){}finally{e.lastIndex=t}return!1}function OrdinaryToPrimitive(r,t){if("string"===t)var e=["toString","valueOf"];else e=["valueOf","toString"];for(var i=0;i<e.length;++i){var n=e[i],a=Get(r,n);if(IsCallable(a)){var o=Call(a,r);if("object"!==Type(o))return o}}throw new TypeError("Cannot convert to primitive.")}function ToInteger(n){if("symbol"===Type(n))throw new TypeError("Cannot convert a Symbol value to a number");var t=Number(n);return isNaN(t)?0:1/t===Infinity||1/t==-Infinity||t===Infinity||t===-Infinity?t:(t<0?-1:1)*Math.floor(Math.abs(t))}function ToPrimitive(e){var t=arguments.length>1?arguments[1]:undefined;if("object"===Type(e)){if(arguments.length<2)var i="default";else t===String?i="string":t===Number&&(i="number");var r="function"==typeof self.Symbol&&"symbol"==typeof self.Symbol.toPrimitive?GetMethod(e,self.Symbol.toPrimitive):undefined;if(r!==undefined){var n=Call(r,e,[i]);if("object"!==Type(n))return n;throw new TypeError("Cannot convert exotic object to primitive.")}return"default"===i&&(i="number"),OrdinaryToPrimitive(e,i)}return e}function ToString(t){switch(Type(t)){case"symbol":throw new TypeError("Cannot convert a Symbol value to a string");case"object":return ToString(ToPrimitive(t,String));default:return String(t)}}CreateMethodProperty(String.prototype,"startsWith",function t(e){"use strict";var r=arguments.length>1?arguments[1]:undefined,n=RequireObjectCoercible(this),i=ToString(n);if(IsRegExp(e))throw new TypeError("First argument to String.prototype.startsWith must not be a regular expression");var o=ToString(e),s=ToInteger(r),a=i.length,g=Math.min(Math.max(s,0),a);return!(o.length+g>a)&&0===i.substr(g).indexOf(e)});})('object' === typeof window && window || 'object' === typeof self && self || 'object' === typeof global && global || {});

!function(e,n){"object"==typeof exports&&"undefined"!=typeof module?module.exports=n():"function"==typeof define&&define.amd?define(n):e.Promise=n()}(this,function(){"use strict";function e(){}function n(e){if(!(this instanceof n))throw new TypeError("Promises must be constructed via new");if("function"!=typeof e)throw new TypeError("not a function");this._state=0,this._handled=!1,this._value=undefined,this._deferreds=[],f(e,this)}function t(e,t){for(;3===e._state;)e=e._value;0!==e._state?(e._handled=!0,n._immediateFn(function(){var n=1===e._state?t.onFulfilled:t.onRejected;if(null!==n){var i;try{i=n(e._value)}catch(f){return void r(t.promise,f)}o(t.promise,i)}else(1===e._state?o:r)(t.promise,e._value)})):e._deferreds.push(t)}function o(e,t){try{if(t===e)throw new TypeError("A promise cannot be resolved with itself.");if(t&&("object"==typeof t||"function"==typeof t)){var o=t.then;if(t instanceof n)return e._state=3,e._value=t,void i(e);if("function"==typeof o)return void f(function(e,n){return function(){e.apply(n,arguments)}}(o,t),e)}e._state=1,e._value=t,i(e)}catch(u){r(e,u)}}function r(e,n){e._state=2,e._value=n,i(e)}function i(e){2===e._state&&0===e._deferreds.length&&n._immediateFn(function(){e._handled||n._unhandledRejectionFn(e._value)});for(var o=0,r=e._deferreds.length;r>o;o++)t(e,e._deferreds[o]);e._deferreds=null}function f(e,n){var t=!1;try{e(function(e){t||(t=!0,o(n,e))},function(e){t||(t=!0,r(n,e))})}catch(i){if(t)return;t=!0,r(n,i)}}var u=setTimeout;return n.prototype["catch"]=function(e){return this.then(null,e)},n.prototype.then=function(n,o){var r=new this.constructor(e);return t(this,new function(e,n,t){this.onFulfilled="function"==typeof e?e:null,this.onRejected="function"==typeof n?n:null,this.promise=t}(n,o,r)),r},n.prototype["finally"]=function(e){var n=this.constructor;return this.then(function(t){return n.resolve(e()).then(function(){return t})},function(t){return n.resolve(e()).then(function(){return n.reject(t)})})},n.all=function(e){return new n(function(n,t){function o(e,f){try{if(f&&("object"==typeof f||"function"==typeof f)){var u=f.then;if("function"==typeof u)return void u.call(f,function(n){o(e,n)},t)}r[e]=f,0==--i&&n(r)}catch(c){t(c)}}if(!e||"undefined"==typeof e.length)throw new TypeError("Promise.all accepts an array");var r=Array.prototype.slice.call(e);if(0===r.length)return n([]);for(var i=r.length,f=0;r.length>f;f++)o(f,r[f])})},n.resolve=function(e){return e&&"object"==typeof e&&e.constructor===n?e:new n(function(n){n(e)})},n.reject=function(e){return new n(function(n,t){t(e)})},n.race=function(e){return new n(function(n,t){for(var o=0,r=e.length;r>o;o++)e[o].then(n,t)})},n._immediateFn="function"==typeof setImmediate&&function(e){setImmediate(e)}||function(e){u(e,0)},n._unhandledRejectionFn=function(e){void 0!==console&&console&&console.warn("Possible Unhandled Promise Rejection:",e)},n});

!function(t,e){"object"==typeof exports&&"undefined"!=typeof module?module.exports=e():"function"==typeof define&&define.amd?define(e):(t=t||self).Sweetalert2=e()}(this,function(){"use strict";function r(t){return(r="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function a(t,e){if(!(t instanceof e))throw new TypeError("Cannot call a class as a function")}function o(t,e){for(var n=0;n<e.length;n++){var o=e[n];o.enumerable=o.enumerable||!1,o.configurable=!0,"value"in o&&(o.writable=!0),Object.defineProperty(t,o.key,o)}}function c(t,e,n){return e&&o(t.prototype,e),n&&o(t,n),t}function s(){return(s=Object.assign||function(t){for(var e=1;e<arguments.length;e++){var n=arguments[e];for(var o in n)Object.prototype.hasOwnProperty.call(n,o)&&(t[o]=n[o])}return t}).apply(this,arguments)}function u(t){return(u=Object.setPrototypeOf?Object.getPrototypeOf:function(t){return t.__proto__||Object.getPrototypeOf(t)})(t)}function l(t,e){return(l=Object.setPrototypeOf||function(t,e){return t.__proto__=e,t})(t,e)}function d(){if("undefined"==typeof Reflect||!Reflect.construct)return!1;if(Reflect.construct.sham)return!1;if("function"==typeof Proxy)return!0;try{return Date.prototype.toString.call(Reflect.construct(Date,[],function(){})),!0}catch(t){return!1}}function i(t,e,n){return(i=d()?Reflect.construct:function(t,e,n){var o=[null];o.push.apply(o,e);var i=new(Function.bind.apply(t,o));return n&&l(i,n.prototype),i}).apply(null,arguments)}function p(t,e){return!e||"object"!=typeof e&&"function"!=typeof e?function(t){if(void 0===t)throw new ReferenceError("this hasn't been initialised - super() hasn't been called");return t}(t):e}function f(t,e,n){return(f="undefined"!=typeof Reflect&&Reflect.get?Reflect.get:function(t,e,n){var o=function(t,e){for(;!Object.prototype.hasOwnProperty.call(t,e)&&null!==(t=u(t)););return t}(t,e);if(o){var i=Object.getOwnPropertyDescriptor(o,e);return i.get?i.get.call(n):i.value}})(t,e,n||t)}function m(e){return Object.keys(e).map(function(t){return e[t]})}function h(t){return Array.prototype.slice.call(t)}function g(t,e){var n;n='"'.concat(t,'" is deprecated and will be removed in the next major release. Please use "').concat(e,'" instead.'),-1===z.indexOf(n)&&(z.push(n),_(n))}function v(t){return t&&"function"==typeof t.toPromise}function b(t){return v(t)?t.toPromise():Promise.resolve(t)}function y(t){return t&&Promise.resolve(t)===t}function w(t){return t instanceof Element||"object"===r(e=t)&&e.jquery;var e}function t(t){var e={};for(var n in t)e[t[n]]="swal2-"+t[n];return e}function C(t){var e=Q();return e?e.querySelector(t):null}function e(t){return C(".".concat(t))}function n(){var t=$();return h(t.querySelectorAll(".".concat(Y.icon)))}function k(){var t=n().filter(function(t){return vt(t)});return t.length?t[0]:null}function x(){return e(Y.title)}function P(){return e(Y.content)}function A(){return e(Y.image)}function B(){return e(Y["progress-steps"])}function S(){return e(Y["validation-message"])}function E(){return C(".".concat(Y.actions," .").concat(Y.confirm))}function O(){return C(".".concat(Y.actions," .").concat(Y.cancel))}function T(){return e(Y.actions)}function L(){return e(Y.header)}function j(){return e(Y.footer)}function q(){return e(Y["timer-progress-bar"])}function I(){return e(Y.close)}function V(){var t=h($().querySelectorAll('[tabindex]:not([tabindex="-1"]):not([tabindex="0"])')).sort(function(t,e){return t=parseInt(t.getAttribute("tabindex")),(e=parseInt(e.getAttribute("tabindex")))<t?1:t<e?-1:0}),e=h($().querySelectorAll('\n  a[href],\n  area[href],\n  input:not([disabled]),\n  select:not([disabled]),\n  textarea:not([disabled]),\n  button:not([disabled]),\n  iframe,\n  object,\n  embed,\n  [tabindex="0"],\n  [contenteditable],\n  audio[controls],\n  video[controls],\n  summary\n')).filter(function(t){return"-1"!==t.getAttribute("tabindex")});return function(t){for(var e=[],n=0;n<t.length;n++)-1===e.indexOf(t[n])&&e.push(t[n]);return e}(t.concat(e)).filter(function(t){return vt(t)})}function M(){return!J()&&!document.body.classList.contains(Y["no-backdrop"])}function R(){return $().hasAttribute("data-loading")}function H(e,t){var n;e.textContent="",t&&(n=(new DOMParser).parseFromString(t,"text/html"),h(n.querySelector("head").childNodes).forEach(function(t){e.appendChild(t)}),h(n.querySelector("body").childNodes).forEach(function(t){e.appendChild(t)}))}function D(t,e){if(e){for(var n=e.split(/\s+/),o=0;o<n.length;o++)if(!t.classList.contains(n[o]))return;return 1}}function N(t,e,n){var o,i;if(i=e,h((o=t).classList).forEach(function(t){-1===m(Y).indexOf(t)&&-1===m(Z).indexOf(t)&&-1===m(i.showClass).indexOf(t)&&o.classList.remove(t)}),e.customClass&&e.customClass[n]){if("string"!=typeof e.customClass[n]&&!e.customClass[n].forEach)return _("Invalid type of customClass.".concat(n,'! Expected string or iterable object, got "').concat(r(e.customClass[n]),'"'));mt(t,e.customClass[n])}}var U="SweetAlert2:",_=function(t){console.warn("".concat(U," ").concat(t))},F=function(t){console.error("".concat(U," ").concat(t))},z=[],W=function(t){return"function"==typeof t?t():t},K=Object.freeze({cancel:"cancel",backdrop:"backdrop",close:"close",esc:"esc",timer:"timer"}),Y=t(["container","shown","height-auto","iosfix","popup","modal","no-backdrop","no-transition","toast","toast-shown","toast-column","show","hide","close","title","header","content","html-container","actions","confirm","cancel","footer","icon","icon-content","image","input","file","range","select","radio","checkbox","label","textarea","inputerror","validation-message","progress-steps","active-progress-step","progress-step","progress-step-line","loading","styled","top","top-start","top-end","top-left","top-right","center","center-start","center-end","center-left","center-right","bottom","bottom-start","bottom-end","bottom-left","bottom-right","grow-row","grow-column","grow-fullscreen","rtl","timer-progress-bar","timer-progress-bar-container","scrollbar-measure","icon-success","icon-warning","icon-info","icon-question","icon-error"]),Z=t(["success","warning","info","question","error"]),Q=function(){return document.body.querySelector(".".concat(Y.container))},$=function(){return e(Y.popup)},J=function(){return document.body.classList.contains(Y["toast-shown"])},X={previousBodyPadding:null};function G(t,e){if(!e)return null;switch(e){case"select":case"textarea":case"file":return gt(t,Y[e]);case"checkbox":return t.querySelector(".".concat(Y.checkbox," input"));case"radio":return t.querySelector(".".concat(Y.radio," input:checked"))||t.querySelector(".".concat(Y.radio," input:first-child"));case"range":return t.querySelector(".".concat(Y.range," input"));default:return gt(t,Y.input)}}function tt(t){var e;t.focus(),"file"!==t.type&&(e=t.value,t.value="",t.value=e)}function et(t,e,n){t&&e&&("string"==typeof e&&(e=e.split(/\s+/).filter(Boolean)),e.forEach(function(e){t.forEach?t.forEach(function(t){n?t.classList.add(e):t.classList.remove(e)}):n?t.classList.add(e):t.classList.remove(e)}))}function nt(t,e,n){n||0===parseInt(n)?t.style[e]="number"==typeof n?"".concat(n,"px"):n:t.style.removeProperty(e)}function ot(t,e){var n=1<arguments.length&&void 0!==e?e:"flex";t.style.opacity="",t.style.display=n}function it(t){t.style.opacity="",t.style.display="none"}function rt(t,e,n){e?ot(t,n):it(t)}function at(t){return!!(t.scrollHeight>t.clientHeight)}function ct(t){var e=window.getComputedStyle(t),n=parseFloat(e.getPropertyValue("animation-duration")||"0"),o=parseFloat(e.getPropertyValue("transition-duration")||"0");return 0<n||0<o}function st(t,e){var n=1<arguments.length&&void 0!==e&&e,o=q();vt(o)&&(n&&(o.style.transition="none",o.style.width="100%"),setTimeout(function(){o.style.transition="width ".concat(t/1e3,"s linear"),o.style.width="0%"},10))}function ut(){return"undefined"==typeof window||"undefined"==typeof document}function lt(t){sn.isVisible()&&ft!==t.target.value&&sn.resetValidationMessage(),ft=t.target.value}function dt(t,e){t instanceof HTMLElement?e.appendChild(t):"object"===r(t)?wt(t,e):t&&H(e,t)}function pt(t,e){var n=T(),o=E(),i=O();e.showConfirmButton||e.showCancelButton||it(n),N(n,e,"actions"),xt(o,"confirm",e),xt(i,"cancel",e),e.buttonsStyling?function(t,e,n){mt([t,e],Y.styled),n.confirmButtonColor&&(t.style.backgroundColor=n.confirmButtonColor);n.cancelButtonColor&&(e.style.backgroundColor=n.cancelButtonColor);{var o;R()||(o=window.getComputedStyle(t).getPropertyValue("background-color"),t.style.borderLeftColor=o,t.style.borderRightColor=o)}}(o,i,e):(ht([o,i],Y.styled),o.style.backgroundColor=o.style.borderLeftColor=o.style.borderRightColor="",i.style.backgroundColor=i.style.borderLeftColor=i.style.borderRightColor=""),e.reverseButtons&&o.parentNode.insertBefore(i,o)}var ft,mt=function(t,e){et(t,e,!0)},ht=function(t,e){et(t,e,!1)},gt=function(t,e){for(var n=0;n<t.childNodes.length;n++)if(D(t.childNodes[n],e))return t.childNodes[n]},vt=function(t){return!(!t||!(t.offsetWidth||t.offsetHeight||t.getClientRects().length))},bt='\n <div aria-labelledby="'.concat(Y.title,'" aria-describedby="').concat(Y.content,'" class="').concat(Y.popup,'" tabindex="-1">\n   <div class="').concat(Y.header,'">\n     <ul class="').concat(Y["progress-steps"],'"></ul>\n     <div class="').concat(Y.icon," ").concat(Z.error,'"></div>\n     <div class="').concat(Y.icon," ").concat(Z.question,'"></div>\n     <div class="').concat(Y.icon," ").concat(Z.warning,'"></div>\n     <div class="').concat(Y.icon," ").concat(Z.info,'"></div>\n     <div class="').concat(Y.icon," ").concat(Z.success,'"></div>\n     <img class="').concat(Y.image,'" />\n     <h2 class="').concat(Y.title,'" id="').concat(Y.title,'"></h2>\n     <button type="button" class="').concat(Y.close,'"></button>\n   </div>\n   <div class="').concat(Y.content,'">\n     <div id="').concat(Y.content,'" class="').concat(Y["html-container"],'"></div>\n     <input class="').concat(Y.input,'" />\n     <input type="file" class="').concat(Y.file,'" />\n     <div class="').concat(Y.range,'">\n       <input type="range" />\n       <output></output>\n     </div>\n     <select class="').concat(Y.select,'"></select>\n     <div class="').concat(Y.radio,'"></div>\n     <label for="').concat(Y.checkbox,'" class="').concat(Y.checkbox,'">\n       <input type="checkbox" />\n       <span class="').concat(Y.label,'"></span>\n     </label>\n     <textarea class="').concat(Y.textarea,'"></textarea>\n     <div class="').concat(Y["validation-message"],'" id="').concat(Y["validation-message"],'"></div>\n   </div>\n   <div class="').concat(Y.actions,'">\n     <button type="button" class="').concat(Y.confirm,'">OK</button>\n     <button type="button" class="').concat(Y.cancel,'">Cancel</button>\n   </div>\n   <div class="').concat(Y.footer,'"></div>\n   <div class="').concat(Y["timer-progress-bar-container"],'">\n     <div class="').concat(Y["timer-progress-bar"],'"></div>\n   </div>\n </div>\n').replace(/(^|\n)\s*/g,""),yt=function(t){var e,n,o,i,r,a,c,s,u,l,d,p,f,m,h,g=!!(e=Q())&&(e.parentNode.removeChild(e),ht([document.documentElement,document.body],[Y["no-backdrop"],Y["toast-shown"],Y["has-column"]]),!0);ut()?F("SweetAlert2 requires document to initialize"):((n=document.createElement("div")).className=Y.container,g&&mt(n,Y["no-transition"]),H(n,bt),(o="string"==typeof(i=t.target)?document.querySelector(i):i).appendChild(n),r=t,(a=$()).setAttribute("role",r.toast?"alert":"dialog"),a.setAttribute("aria-live",r.toast?"polite":"assertive"),r.toast||a.setAttribute("aria-modal","true"),c=o,"rtl"===window.getComputedStyle(c).direction&&mt(Q(),Y.rtl),s=P(),u=gt(s,Y.input),l=gt(s,Y.file),d=s.querySelector(".".concat(Y.range," input")),p=s.querySelector(".".concat(Y.range," output")),f=gt(s,Y.select),m=s.querySelector(".".concat(Y.checkbox," input")),h=gt(s,Y.textarea),u.oninput=lt,l.onchange=lt,f.onchange=lt,m.onchange=lt,h.oninput=lt,d.oninput=function(t){lt(t),p.value=d.value},d.onchange=function(t){lt(t),d.nextSibling.value=d.value})},wt=function(t,e){t.jquery?Ct(e,t):H(e,t.toString())},Ct=function(t,e){if(t.textContent="",0 in e)for(var n=0;n in e;n++)t.appendChild(e[n].cloneNode(!0));else t.appendChild(e.cloneNode(!0))},kt=function(){if(ut())return!1;var t=document.createElement("div"),e={WebkitAnimation:"webkitAnimationEnd",OAnimation:"oAnimationEnd oanimationend",animation:"animationend"};for(var n in e)if(Object.prototype.hasOwnProperty.call(e,n)&&void 0!==t.style[n])return e[n];return!1}();function xt(t,e,n){var o;rt(t,n["show".concat((o=e).charAt(0).toUpperCase()+o.slice(1),"Button")],"inline-block"),H(t,n["".concat(e,"ButtonText")]),t.setAttribute("aria-label",n["".concat(e,"ButtonAriaLabel")]),t.className=Y[e],N(t,n,"".concat(e,"Button")),mt(t,n["".concat(e,"ButtonClass")])}function Pt(t,e){var n,o,i,r,a,c,s,u,l=Q();l&&(n=l,"string"==typeof(o=e.backdrop)?n.style.background=o:o||mt([document.documentElement,document.body],Y["no-backdrop"]),!e.backdrop&&e.allowOutsideClick&&_('"allowOutsideClick" parameter requires `backdrop` parameter to be set to `true`'),i=l,(r=e.position)in Y?mt(i,Y[r]):(_('The "position" parameter is not valid, defaulting to "center"'),mt(i,Y.center)),a=l,!(c=e.grow)||"string"!=typeof c||(s="grow-".concat(c))in Y&&mt(a,Y[s]),N(l,e,"container"),(u=document.body.getAttribute("data-swal2-queue-step"))&&(l.setAttribute("data-queue-step",u),document.body.removeAttribute("data-swal2-queue-step")))}function At(t,e){t.placeholder&&!e.inputPlaceholder||(t.placeholder=e.inputPlaceholder)}var Bt={promise:new WeakMap,innerParams:new WeakMap,domCache:new WeakMap},St=["input","file","range","select","radio","checkbox","textarea"],Et=function(t){if(!jt[t.input])return F('Unexpected type of input! Expected "text", "email", "password", "number", "tel", "select", "radio", "checkbox", "textarea", "file" or "url", got "'.concat(t.input,'"'));var e=Lt(t.input),n=jt[t.input](e,t);ot(n),setTimeout(function(){tt(n)})},Ot=function(t,e){var n=G(P(),t);if(n)for(var o in!function(t){for(var e=0;e<t.attributes.length;e++){var n=t.attributes[e].name;-1===["type","value","style"].indexOf(n)&&t.removeAttribute(n)}}(n),e)"range"===t&&"placeholder"===o||n.setAttribute(o,e[o])},Tt=function(t){var e=Lt(t.input);t.customClass&&mt(e,t.customClass.input)},Lt=function(t){var e=Y[t]?Y[t]:Y.input;return gt(P(),e)},jt={};jt.text=jt.email=jt.password=jt.number=jt.tel=jt.url=function(t,e){return"string"==typeof e.inputValue||"number"==typeof e.inputValue?t.value=e.inputValue:y(e.inputValue)||_('Unexpected type of inputValue! Expected "string", "number" or "Promise", got "'.concat(r(e.inputValue),'"')),At(t,e),t.type=e.input,t},jt.file=function(t,e){return At(t,e),t},jt.range=function(t,e){var n=t.querySelector("input"),o=t.querySelector("output");return n.value=e.inputValue,n.type=e.input,o.value=e.inputValue,t},jt.select=function(t,e){var n;return t.textContent="",e.inputPlaceholder&&(n=document.createElement("option"),H(n,e.inputPlaceholder),n.value="",n.disabled=!0,n.selected=!0,t.appendChild(n)),t},jt.radio=function(t){return t.textContent="",t},jt.checkbox=function(t,e){var n=G(P(),"checkbox");n.value=1,n.id=Y.checkbox,n.checked=Boolean(e.inputValue);var o=t.querySelector("span");return H(o,e.inputPlaceholder),t},jt.textarea=function(e,t){var n,o;return e.value=t.inputValue,At(e,t),"MutationObserver"in window&&(n=parseInt(window.getComputedStyle($()).width),o=parseInt(window.getComputedStyle($()).paddingLeft)+parseInt(window.getComputedStyle($()).paddingRight),new MutationObserver(function(){var t=e.offsetWidth+o;$().style.width=n<t?"".concat(t,"px"):null}).observe(e,{attributes:!0,attributeFilter:["style"]})),e};function qt(t,e){var n,o,i,r,a,c=P().querySelector("#".concat(Y.content));e.html?(dt(e.html,c),ot(c,"block")):e.text?(c.textContent=e.text,ot(c,"block")):it(c),n=t,o=e,i=P(),r=Bt.innerParams.get(n),a=!r||o.input!==r.input,St.forEach(function(t){var e=Y[t],n=gt(i,e);Ot(t,o.inputAttributes),n.className=e,a&&it(n)}),o.input&&(a&&Et(o),Tt(o)),N(P(),e,"content")}function It(){return Q()&&Q().getAttribute("data-queue-step")}function Vt(t,s){var u=B();if(!s.progressSteps||0===s.progressSteps.length)return it(u),0;ot(u),u.textContent="";var l=parseInt(void 0===s.currentProgressStep?It():s.currentProgressStep);l>=s.progressSteps.length&&_("Invalid currentProgressStep parameter, it should be less than progressSteps.length (currentProgressStep like JS arrays starts from 0)"),s.progressSteps.forEach(function(t,e){var n,o,i,r,a,c=(n=t,o=document.createElement("li"),mt(o,Y["progress-step"]),H(o,n),o);u.appendChild(c),e===l&&mt(c,Y["active-progress-step"]),e!==s.progressSteps.length-1&&(r=s,a=document.createElement("li"),mt(a,Y["progress-step-line"]),r.progressStepsDistance&&(a.style.width=r.progressStepsDistance),i=a,u.appendChild(i))})}function Mt(t,e){var n,o,i,r,a,c,s,u,l=L();N(l,e,"header"),Vt(0,e),n=t,o=e,(r=Bt.innerParams.get(n))&&o.icon===r.icon&&k()?N(k(),o,"icon"):(Dt(),o.icon&&(-1!==Object.keys(Z).indexOf(o.icon)?(i=C(".".concat(Y.icon,".").concat(Z[o.icon])),ot(i),Ut(i,o),Nt(),N(i,o,"icon"),mt(i,o.showClass.icon)):F('Unknown icon! Expected "success", "error", "warning", "info" or "question", got "'.concat(o.icon,'"')))),function(t){var e=A();if(!t.imageUrl)return it(e);ot(e,""),e.setAttribute("src",t.imageUrl),e.setAttribute("alt",t.imageAlt),nt(e,"width",t.imageWidth),nt(e,"height",t.imageHeight),e.className=Y.image,N(e,t,"image")}(e),a=e,c=x(),rt(c,a.title||a.titleText),a.title&&dt(a.title,c),a.titleText&&(c.innerText=a.titleText),N(c,a,"title"),s=e,u=I(),H(u,s.closeButtonHtml),N(u,s,"closeButton"),rt(u,s.showCloseButton),u.setAttribute("aria-label",s.closeButtonAriaLabel)}function Rt(t,e){var n,o,i,r;n=e,o=$(),nt(o,"width",n.width),nt(o,"padding",n.padding),n.background&&(o.style.background=n.background),zt(o,n),Pt(0,e),Mt(t,e),qt(t,e),pt(0,e),i=e,r=j(),rt(r,i.footer),i.footer&&dt(i.footer,r),N(r,i,"footer"),"function"==typeof e.onRender&&e.onRender($())}function Ht(){return E()&&E().click()}var Dt=function(){for(var t=n(),e=0;e<t.length;e++)it(t[e])},Nt=function(){for(var t=$(),e=window.getComputedStyle(t).getPropertyValue("background-color"),n=t.querySelectorAll("[class^=swal2-success-circular-line], .swal2-success-fix"),o=0;o<n.length;o++)n[o].style.backgroundColor=e},Ut=function(t,e){t.textContent="",e.iconHtml?H(t,_t(e.iconHtml)):"success"===e.icon?H(t,'\n      <div class="swal2-success-circular-line-left"></div>\n      <span class="swal2-success-line-tip"></span> <span class="swal2-success-line-long"></span>\n      <div class="swal2-success-ring"></div> <div class="swal2-success-fix"></div>\n      <div class="swal2-success-circular-line-right"></div>\n    '):"error"===e.icon?H(t,'\n      <span class="swal2-x-mark">\n        <span class="swal2-x-mark-line-left"></span>\n        <span class="swal2-x-mark-line-right"></span>\n      </span>\n    '):H(t,_t({question:"?",warning:"!",info:"i"}[e.icon]))},_t=function(t){return'<div class="'.concat(Y["icon-content"],'">').concat(t,"</div>")},Ft=[],zt=function(t,e){t.className="".concat(Y.popup," ").concat(vt(t)?e.showClass.popup:""),e.toast?(mt([document.documentElement,document.body],Y["toast-shown"]),mt(t,Y.toast)):mt(t,Y.modal),N(t,e,"popup"),"string"==typeof e.customClass&&mt(t,e.customClass),e.icon&&mt(t,Y["icon-".concat(e.icon)])};function Wt(){var t=$();t||sn.fire(),t=$();var e=T(),n=E();ot(e),ot(n,"inline-block"),mt([t,e],Y.loading),n.disabled=!0,t.setAttribute("data-loading",!0),t.setAttribute("aria-busy",!0),t.focus()}function Kt(){return new Promise(function(t){var e=window.scrollX,n=window.scrollY;Xt.restoreFocusTimeout=setTimeout(function(){Xt.previousActiveElement&&Xt.previousActiveElement.focus?(Xt.previousActiveElement.focus(),Xt.previousActiveElement=null):document.body&&document.body.focus(),t()},100),void 0!==e&&void 0!==n&&window.scrollTo(e,n)})}function Yt(){if(Xt.timeout)return function(){var t=q(),e=parseInt(window.getComputedStyle(t).width);t.style.removeProperty("transition"),t.style.width="100%";var n=parseInt(window.getComputedStyle(t).width),o=parseInt(e/n*100);t.style.removeProperty("transition"),t.style.width="".concat(o,"%")}(),Xt.timeout.stop()}function Zt(){if(Xt.timeout){var t=Xt.timeout.start();return st(t),t}}function Qt(t){return Object.prototype.hasOwnProperty.call(Gt,t)}function $t(t){return ee[t]}function Jt(t){for(var e in t)Qt(i=e)||_('Unknown parameter "'.concat(i,'"')),t.toast&&(o=e,-1!==ne.indexOf(o)&&_('The parameter "'.concat(o,'" is incompatible with toasts'))),$t(n=e)&&g(n,$t(n));var n,o,i}var Xt={},Gt={title:"",titleText:"",text:"",html:"",footer:"",icon:void 0,iconHtml:void 0,toast:!1,animation:!0,showClass:{popup:"swal2-show",backdrop:"swal2-backdrop-show",icon:"swal2-icon-show"},hideClass:{popup:"swal2-hide",backdrop:"swal2-backdrop-hide",icon:"swal2-icon-hide"},customClass:void 0,target:"body",backdrop:!0,heightAuto:!0,allowOutsideClick:!0,allowEscapeKey:!0,allowEnterKey:!0,stopKeydownPropagation:!0,keydownListenerCapture:!1,showConfirmButton:!0,showCancelButton:!1,preConfirm:void 0,confirmButtonText:"OK",confirmButtonAriaLabel:"",confirmButtonColor:void 0,cancelButtonText:"Cancel",cancelButtonAriaLabel:"",cancelButtonColor:void 0,buttonsStyling:!0,reverseButtons:!1,focusConfirm:!0,focusCancel:!1,showCloseButton:!1,closeButtonHtml:"&times;",closeButtonAriaLabel:"Close this dialog",showLoaderOnConfirm:!1,imageUrl:void 0,imageWidth:void 0,imageHeight:void 0,imageAlt:"",timer:void 0,timerProgressBar:!1,width:void 0,padding:void 0,background:void 0,input:void 0,inputPlaceholder:"",inputValue:"",inputOptions:{},inputAutoTrim:!0,inputAttributes:{},inputValidator:void 0,validationMessage:void 0,grow:!1,position:"center",progressSteps:[],currentProgressStep:void 0,progressStepsDistance:void 0,onBeforeOpen:void 0,onOpen:void 0,onRender:void 0,onClose:void 0,onAfterClose:void 0,onDestroy:void 0,scrollbarPadding:!0},te=["title","titleText","text","html","footer","icon","hideClass","customClass","allowOutsideClick","allowEscapeKey","showConfirmButton","showCancelButton","confirmButtonText","confirmButtonAriaLabel","confirmButtonColor","cancelButtonText","cancelButtonAriaLabel","cancelButtonColor","buttonsStyling","reverseButtons","showCloseButton","closeButtonHtml","closeButtonAriaLabel","imageUrl","imageWidth","imageHeight","imageAlt","progressSteps","currentProgressStep","onClose","onAfterClose","onDestroy"],ee={animation:'showClass" and "hideClass'},ne=["allowOutsideClick","allowEnterKey","backdrop","focusConfirm","focusCancel","heightAuto","keydownListenerCapture"],oe=Object.freeze({isValidParameter:Qt,isUpdatableParameter:function(t){return-1!==te.indexOf(t)},isDeprecatedParameter:$t,argsToParams:function(o){var i={};return"object"!==r(o[0])||w(o[0])?["title","html","icon"].forEach(function(t,e){var n=o[e];"string"==typeof n||w(n)?i[t]=n:void 0!==n&&F("Unexpected type of ".concat(t,'! Expected "string" or "Element", got ').concat(r(n)))}):s(i,o[0]),i},isVisible:function(){return vt($())},clickConfirm:Ht,clickCancel:function(){return O()&&O().click()},getContainer:Q,getPopup:$,getTitle:x,getContent:P,getHtmlContainer:function(){return e(Y["html-container"])},getImage:A,getIcon:k,getIcons:n,getCloseButton:I,getActions:T,getConfirmButton:E,getCancelButton:O,getHeader:L,getFooter:j,getTimerProgressBar:q,getFocusableElements:V,getValidationMessage:S,isLoading:R,fire:function(){for(var t=arguments.length,e=new Array(t),n=0;n<t;n++)e[n]=arguments[n];return i(this,e)},mixin:function(r){return function(t){!function(t,e){if("function"!=typeof e&&null!==e)throw new TypeError("Super expression must either be null or a function");t.prototype=Object.create(e&&e.prototype,{constructor:{value:t,writable:!0,configurable:!0}}),e&&l(t,e)}(i,t);var n,o,e=(n=i,o=d(),function(){var t,e=u(n);return p(this,o?(t=u(this).constructor,Reflect.construct(e,arguments,t)):e.apply(this,arguments))});function i(){return a(this,i),e.apply(this,arguments)}return c(i,[{key:"_main",value:function(t){return f(u(i.prototype),"_main",this).call(this,s({},r,t))}}]),i}(this)},queue:function(t){var r=this;Ft=t;function a(t,e){Ft=[],t(e)}var c=[];return new Promise(function(i){!function e(n,o){n<Ft.length?(document.body.setAttribute("data-swal2-queue-step",n),r.fire(Ft[n]).then(function(t){void 0!==t.value?(c.push(t.value),e(n+1,o)):a(i,{dismiss:t.dismiss})})):a(i,{value:c})}(0)})},getQueueStep:It,insertQueueStep:function(t,e){return e&&e<Ft.length?Ft.splice(e,0,t):Ft.push(t)},deleteQueueStep:function(t){void 0!==Ft[t]&&Ft.splice(t,1)},showLoading:Wt,enableLoading:Wt,getTimerLeft:function(){return Xt.timeout&&Xt.timeout.getTimerLeft()},stopTimer:Yt,resumeTimer:Zt,toggleTimer:function(){var t=Xt.timeout;return t&&(t.running?Yt:Zt)()},increaseTimer:function(t){if(Xt.timeout){var e=Xt.timeout.increase(t);return st(e,!0),e}},isTimerRunning:function(){return Xt.timeout&&Xt.timeout.isRunning()}});function ie(){var t,e=Bt.innerParams.get(this);e&&(t=Bt.domCache.get(this),e.showConfirmButton||(it(t.confirmButton),e.showCancelButton||it(t.actions)),ht([t.popup,t.actions],Y.loading),t.popup.removeAttribute("aria-busy"),t.popup.removeAttribute("data-loading"),t.confirmButton.disabled=!1,t.cancelButton.disabled=!1)}function re(){null===X.previousBodyPadding&&document.body.scrollHeight>window.innerHeight&&(X.previousBodyPadding=parseInt(window.getComputedStyle(document.body).getPropertyValue("padding-right")),document.body.style.paddingRight="".concat(X.previousBodyPadding+function(){var t=document.createElement("div");t.className=Y["scrollbar-measure"],document.body.appendChild(t);var e=t.getBoundingClientRect().width-t.clientWidth;return document.body.removeChild(t),e}(),"px"))}function ae(){return!!window.MSInputMethodContext&&!!document.documentMode}function ce(){var t=Q(),e=$();t.style.removeProperty("align-items"),e.offsetTop<0&&(t.style.alignItems="flex-start")}var se=function(){navigator.userAgent.match(/(CriOS|FxiOS|EdgiOS|YaBrowser|UCBrowser)/i)||$().scrollHeight>window.innerHeight-44&&(Q().style.paddingBottom="".concat(44,"px"))},ue=function(){var e,t=Q();t.ontouchstart=function(t){e=le(t.target)},t.ontouchmove=function(t){e&&(t.preventDefault(),t.stopPropagation())}},le=function(t){var e=Q();return t===e||!(at(e)||"INPUT"===t.tagName||at(P())&&P().contains(t))},de={swalPromiseResolve:new WeakMap};function pe(t,e,n,o){var i;n?he(t,o):(Kt().then(function(){return he(t,o)}),Xt.keydownTarget.removeEventListener("keydown",Xt.keydownHandler,{capture:Xt.keydownListenerCapture}),Xt.keydownHandlerAdded=!1),e.parentNode&&!document.body.getAttribute("data-swal2-queue-step")&&e.parentNode.removeChild(e),M()&&(null!==X.previousBodyPadding&&(document.body.style.paddingRight="".concat(X.previousBodyPadding,"px"),X.previousBodyPadding=null),D(document.body,Y.iosfix)&&(i=parseInt(document.body.style.top,10),ht(document.body,Y.iosfix),document.body.style.top="",document.body.scrollTop=-1*i),"undefined"!=typeof window&&ae()&&window.removeEventListener("resize",ce),h(document.body.children).forEach(function(t){t.hasAttribute("data-previous-aria-hidden")?(t.setAttribute("aria-hidden",t.getAttribute("data-previous-aria-hidden")),t.removeAttribute("data-previous-aria-hidden")):t.removeAttribute("aria-hidden")})),ht([document.documentElement,document.body],[Y.shown,Y["height-auto"],Y["no-backdrop"],Y["toast-shown"],Y["toast-column"]])}function fe(t){var e,n,o,i=$();i&&(e=Bt.innerParams.get(this))&&!D(i,e.hideClass.popup)&&(n=de.swalPromiseResolve.get(this),ht(i,e.showClass.popup),mt(i,e.hideClass.popup),o=Q(),ht(o,e.showClass.backdrop),mt(o,e.hideClass.backdrop),function(t,e,n){var o=Q(),i=kt&&ct(e),r=n.onClose,a=n.onAfterClose;if(r!==null&&typeof r==="function"){r(e)}if(i){me(t,e,o,a)}else{pe(t,o,J(),a)}}(this,i,e),void 0!==t?(t.isDismissed=void 0!==t.dismiss,t.isConfirmed=void 0===t.dismiss):t={isDismissed:!0,isConfirmed:!1},n(t||{}))}var me=function(t,e,n,o){Xt.swalCloseEventFinishedCallback=pe.bind(null,t,n,J(),o),e.addEventListener(kt,function(t){t.target===e&&(Xt.swalCloseEventFinishedCallback(),delete Xt.swalCloseEventFinishedCallback)})},he=function(t,e){setTimeout(function(){"function"==typeof e&&e(),t._destroy()})};function ge(t,e,n){var o=Bt.domCache.get(t);e.forEach(function(t){o[t].disabled=n})}function ve(t,e){if(!t)return!1;if("radio"===t.type)for(var n=t.parentNode.parentNode.querySelectorAll("input"),o=0;o<n.length;o++)n[o].disabled=e;else t.disabled=e}var be=function(){function n(t,e){a(this,n),this.callback=t,this.remaining=e,this.running=!1,this.start()}return c(n,[{key:"start",value:function(){return this.running||(this.running=!0,this.started=new Date,this.id=setTimeout(this.callback,this.remaining)),this.remaining}},{key:"stop",value:function(){return this.running&&(this.running=!1,clearTimeout(this.id),this.remaining-=new Date-this.started),this.remaining}},{key:"increase",value:function(t){var e=this.running;return e&&this.stop(),this.remaining+=t,e&&this.start(),this.remaining}},{key:"getTimerLeft",value:function(){return this.running&&(this.stop(),this.start()),this.remaining}},{key:"isRunning",value:function(){return this.running}}]),n}(),ye={email:function(t,e){return/^[a-zA-Z0-9.+_-]+@[a-zA-Z0-9.-]+\.[a-zA-Z0-9-]{2,24}$/.test(t)?Promise.resolve():Promise.resolve(e||"Invalid email address")},url:function(t,e){return/^https?:\/\/(www\.)?[-a-zA-Z0-9@:%._+~#=]{1,256}\.[a-z]{2,63}\b([-a-zA-Z0-9@:%_+.~#?&/=]*)$/.test(t)?Promise.resolve():Promise.resolve(e||"Invalid URL")}};function we(t){var e,n;(e=t).inputValidator||Object.keys(ye).forEach(function(t){e.input===t&&(e.inputValidator=ye[t])}),t.showLoaderOnConfirm&&!t.preConfirm&&_("showLoaderOnConfirm is set to true, but preConfirm is not defined.\nshowLoaderOnConfirm should be used together with preConfirm, see usage example:\nhttps://sweetalert2.github.io/#ajax-request"),t.animation=W(t.animation),(n=t).target&&("string"!=typeof n.target||document.querySelector(n.target))&&("string"==typeof n.target||n.target.appendChild)||(_('Target parameter is not valid, defaulting to "body"'),n.target="body"),"string"==typeof t.title&&(t.title=t.title.split("\n").join("<br />")),yt(t)}function Ce(t){var e=Q(),n=$();"function"==typeof t.onBeforeOpen&&t.onBeforeOpen(n);var o=window.getComputedStyle(document.body).overflowY;je(e,n,t),Te(e,n),M()&&(Le(e,t.scrollbarPadding,o),h(document.body.children).forEach(function(t){t===Q()||function(t,e){if("function"==typeof t.contains)return t.contains(e)}(t,Q())||(t.hasAttribute("aria-hidden")&&t.setAttribute("data-previous-aria-hidden",t.getAttribute("aria-hidden")),t.setAttribute("aria-hidden","true"))})),J()||Xt.previousActiveElement||(Xt.previousActiveElement=document.activeElement),"function"==typeof t.onOpen&&setTimeout(function(){return t.onOpen(n)}),ht(e,Y["no-transition"])}function ke(t){var e,n=$();t.target===n&&(e=Q(),n.removeEventListener(kt,ke),e.style.overflowY="auto")}function xe(t,e){"select"===e.input||"radio"===e.input?Me(t,e):-1!==["text","email","number","tel","textarea"].indexOf(e.input)&&(v(e.inputValue)||y(e.inputValue))&&Re(t,e)}function Pe(t,e){t.disableButtons(),e.input?Ne(t,e):Ue(t,e,!0)}function Ae(t,e){t.disableButtons(),e(K.cancel)}function Be(t,e){t.closePopup({value:e})}function Se(e,t,n,o){t.keydownTarget&&t.keydownHandlerAdded&&(t.keydownTarget.removeEventListener("keydown",t.keydownHandler,{capture:t.keydownListenerCapture}),t.keydownHandlerAdded=!1),n.toast||(t.keydownHandler=function(t){return ze(e,t,o)},t.keydownTarget=n.keydownListenerCapture?window:$(),t.keydownListenerCapture=n.keydownListenerCapture,t.keydownTarget.addEventListener("keydown",t.keydownHandler,{capture:t.keydownListenerCapture}),t.keydownHandlerAdded=!0)}function Ee(t,e,n){var o=V(),i=0;if(i<o.length)return(e+=n)===o.length?e=0:-1===e&&(e=o.length-1),o[e].focus();$().focus()}function Oe(t,e,n){Bt.innerParams.get(t).toast?Qe(t,e,n):(Je(e),Xe(e),Ge(t,e,n))}var Te=function(t,e){kt&&ct(e)?(t.style.overflowY="hidden",e.addEventListener(kt,ke)):t.style.overflowY="auto"},Le=function(t,e,n){var o;(/iPad|iPhone|iPod/.test(navigator.userAgent)&&!window.MSStream||"MacIntel"===navigator.platform&&1<navigator.maxTouchPoints)&&!D(document.body,Y.iosfix)&&(o=document.body.scrollTop,document.body.style.top="".concat(-1*o,"px"),mt(document.body,Y.iosfix),ue(),se()),"undefined"!=typeof window&&ae()&&(ce(),window.addEventListener("resize",ce)),e&&"hidden"!==n&&re(),setTimeout(function(){t.scrollTop=0})},je=function(t,e,n){mt(t,n.showClass.backdrop),ot(e),mt(e,n.showClass.popup),mt([document.documentElement,document.body],Y.shown),n.heightAuto&&n.backdrop&&!n.toast&&mt([document.documentElement,document.body],Y["height-auto"])},qe=function(t){return t.checked?1:0},Ie=function(t){return t.checked?t.value:null},Ve=function(t){return t.files.length?null!==t.getAttribute("multiple")?t.files:t.files[0]:null},Me=function(e,n){function o(t){return He[n.input](i,De(t),n)}var i=P();v(n.inputOptions)||y(n.inputOptions)?(Wt(),b(n.inputOptions).then(function(t){e.hideLoading(),o(t)})):"object"===r(n.inputOptions)?o(n.inputOptions):F("Unexpected type of inputOptions! Expected object, Map or Promise, got ".concat(r(n.inputOptions)))},Re=function(e,n){var o=e.getInput();it(o),b(n.inputValue).then(function(t){o.value="number"===n.input?parseFloat(t)||0:"".concat(t),ot(o),o.focus(),e.hideLoading()}).catch(function(t){F("Error in inputValue promise: ".concat(t)),o.value="",ot(o),o.focus(),e.hideLoading()})},He={select:function(t,e,i){function r(t,e,n){var o=document.createElement("option");o.value=n,H(o,e),i.inputValue.toString()===n.toString()&&(o.selected=!0),t.appendChild(o)}var a=gt(t,Y.select);e.forEach(function(t){var e,n=t[0],o=t[1];Array.isArray(o)?((e=document.createElement("optgroup")).label=n,e.disabled=!1,a.appendChild(e),o.forEach(function(t){return r(e,t[1],t[0])})):r(a,o,n)}),a.focus()},radio:function(t,e,a){var c=gt(t,Y.radio);e.forEach(function(t){var e=t[0],n=t[1],o=document.createElement("input"),i=document.createElement("label");o.type="radio",o.name=Y.radio,o.value=e,a.inputValue.toString()===e.toString()&&(o.checked=!0);var r=document.createElement("span");H(r,n),r.className=Y.label,i.appendChild(o),i.appendChild(r),c.appendChild(i)});var n=c.querySelectorAll("input");n.length&&n[0].focus()}},De=function o(n){var i=[];return"undefined"!=typeof Map&&n instanceof Map?n.forEach(function(t,e){var n=t;"object"===r(n)&&(n=o(n)),i.push([e,n])}):Object.keys(n).forEach(function(t){var e=n[t];"object"===r(e)&&(e=o(e)),i.push([t,e])}),i},Ne=function(e,n){var o=function(t,e){var n=t.getInput();if(!n)return null;switch(e.input){case"checkbox":return qe(n);case"radio":return Ie(n);case"file":return Ve(n);default:return e.inputAutoTrim?n.value.trim():n.value}}(e,n);n.inputValidator?(e.disableInput(),Promise.resolve().then(function(){return b(n.inputValidator(o,n.validationMessage))}).then(function(t){e.enableButtons(),e.enableInput(),t?e.showValidationMessage(t):Ue(e,n,o)})):e.getInput().checkValidity()?Ue(e,n,o):(e.enableButtons(),e.showValidationMessage(n.validationMessage))},Ue=function(e,t,n){t.showLoaderOnConfirm&&Wt(),t.preConfirm?(e.resetValidationMessage(),Promise.resolve().then(function(){return b(t.preConfirm(n,t.validationMessage))}).then(function(t){vt(S())||!1===t?e.hideLoading():Be(e,void 0===t?n:t)})):Be(e,n)},_e=["ArrowLeft","ArrowRight","ArrowUp","ArrowDown","Left","Right","Up","Down"],Fe=["Escape","Esc"],ze=function(t,e,n){var o=Bt.innerParams.get(t);o.stopKeydownPropagation&&e.stopPropagation(),"Enter"===e.key?We(t,e,o):"Tab"===e.key?Ke(e,o):-1!==_e.indexOf(e.key)?Ye():-1!==Fe.indexOf(e.key)&&Ze(e,o,n)},We=function(t,e,n){if(!e.isComposing&&e.target&&t.getInput()&&e.target.outerHTML===t.getInput().outerHTML){if(-1!==["textarea","file"].indexOf(n.input))return;Ht(),e.preventDefault()}},Ke=function(t){for(var e=t.target,n=V(),o=-1,i=0;i<n.length;i++)if(e===n[i]){o=i;break}t.shiftKey?Ee(0,o,-1):Ee(0,o,1),t.stopPropagation(),t.preventDefault()},Ye=function(){var t=E(),e=O();document.activeElement===t&&vt(e)?e.focus():document.activeElement===e&&vt(t)&&t.focus()},Ze=function(t,e,n){W(e.allowEscapeKey)&&(t.preventDefault(),n(K.esc))},Qe=function(e,t,n){t.popup.onclick=function(){var t=Bt.innerParams.get(e);t.showConfirmButton||t.showCancelButton||t.showCloseButton||t.input||n(K.close)}},$e=!1,Je=function(e){e.popup.onmousedown=function(){e.container.onmouseup=function(t){e.container.onmouseup=void 0,t.target===e.container&&($e=!0)}}},Xe=function(e){e.container.onmousedown=function(){e.popup.onmouseup=function(t){e.popup.onmouseup=void 0,t.target!==e.popup&&!e.popup.contains(t.target)||($e=!0)}}},Ge=function(n,o,i){o.container.onclick=function(t){var e=Bt.innerParams.get(n);$e?$e=!1:t.target===o.container&&W(e.allowOutsideClick)&&i(K.backdrop)}};var tn=function(t,e,n){var o=q();it(o),e.timer&&(t.timeout=new be(function(){n("timer"),delete t.timeout},e.timer),e.timerProgressBar&&(ot(o),setTimeout(function(){t.timeout.running&&st(e.timer)})))},en=function(t,e){if(!e.toast)return W(e.allowEnterKey)?e.focusCancel&&vt(t.cancelButton)?t.cancelButton.focus():e.focusConfirm&&vt(t.confirmButton)?t.confirmButton.focus():void Ee(0,-1,1):nn()},nn=function(){document.activeElement&&"function"==typeof document.activeElement.blur&&document.activeElement.blur()};var on,rn=function(t){for(var e in t)t[e]=new WeakMap},an=Object.freeze({hideLoading:ie,disableLoading:ie,getInput:function(t){var e=Bt.innerParams.get(t||this),n=Bt.domCache.get(t||this);return n?G(n.content,e.input):null},close:fe,closePopup:fe,closeModal:fe,closeToast:fe,enableButtons:function(){ge(this,["confirmButton","cancelButton"],!1)},disableButtons:function(){ge(this,["confirmButton","cancelButton"],!0)},enableInput:function(){return ve(this.getInput(),!1)},disableInput:function(){return ve(this.getInput(),!0)},showValidationMessage:function(t){var e=Bt.domCache.get(this);H(e.validationMessage,t);var n=window.getComputedStyle(e.popup);e.validationMessage.style.marginLeft="-".concat(n.getPropertyValue("padding-left")),e.validationMessage.style.marginRight="-".concat(n.getPropertyValue("padding-right")),ot(e.validationMessage);var o=this.getInput();o&&(o.setAttribute("aria-invalid",!0),o.setAttribute("aria-describedBy",Y["validation-message"]),tt(o),mt(o,Y.inputerror))},resetValidationMessage:function(){var t=Bt.domCache.get(this);t.validationMessage&&it(t.validationMessage);var e=this.getInput();e&&(e.removeAttribute("aria-invalid"),e.removeAttribute("aria-describedBy"),ht(e,Y.inputerror))},getProgressSteps:function(){return Bt.domCache.get(this).progressSteps},_main:function(t){Jt(t),Xt.currentInstance&&Xt.currentInstance._destroy(),Xt.currentInstance=this;var e=function(t){var e=s({},Gt.showClass,t.showClass),n=s({},Gt.hideClass,t.hideClass),o=s({},Gt,t);if(o.showClass=e,o.hideClass=n,t.animation===false){o.showClass={popup:"swal2-noanimation",backdrop:"swal2-noanimation"};o.hideClass={}}return o}(t);we(e),Object.freeze(e),Xt.timeout&&(Xt.timeout.stop(),delete Xt.timeout),clearTimeout(Xt.restoreFocusTimeout);var n=function(t){var e={popup:$(),container:Q(),content:P(),actions:T(),confirmButton:E(),cancelButton:O(),closeButton:I(),validationMessage:S(),progressSteps:B()};return Bt.domCache.set(t,e),e}(this);return Rt(this,e),Bt.innerParams.set(this,e),function(n,o,i){return new Promise(function(t){var e=function t(e){n.closePopup({dismiss:e})};de.swalPromiseResolve.set(n,t);o.confirmButton.onclick=function(){return Pe(n,i)};o.cancelButton.onclick=function(){return Ae(n,e)};o.closeButton.onclick=function(){return e(K.close)};Oe(n,o,e);Se(n,Xt,i,e);if(i.toast&&(i.input||i.footer||i.showCloseButton)){mt(document.body,Y["toast-column"])}else{ht(document.body,Y["toast-column"])}xe(n,i);Ce(i);tn(Xt,i,e);en(o,i);setTimeout(function(){o.container.scrollTop=0})})}(this,n,e)},update:function(e){var t=$(),n=Bt.innerParams.get(this);if(!t||D(t,n.hideClass.popup))return _("You're trying to update the closed or closing popup, that won't work. Use the update() method in preConfirm parameter or show a new popup.");var o={};Object.keys(e).forEach(function(t){sn.isUpdatableParameter(t)?o[t]=e[t]:_('Invalid parameter to update: "'.concat(t,'". Updatable params are listed here: https://github.com/sweetalert2/sweetalert2/blob/master/src/utils/params.js'))});var i=s({},n,o);Rt(this,i),Bt.innerParams.set(this,i),Object.defineProperties(this,{params:{value:s({},this.params,e),writable:!1,enumerable:!0}})},_destroy:function(){var t=Bt.domCache.get(this),e=Bt.innerParams.get(this);e&&(t.popup&&Xt.swalCloseEventFinishedCallback&&(Xt.swalCloseEventFinishedCallback(),delete Xt.swalCloseEventFinishedCallback),Xt.deferDisposalTimer&&(clearTimeout(Xt.deferDisposalTimer),delete Xt.deferDisposalTimer),"function"==typeof e.onDestroy&&e.onDestroy(),delete this.params,delete Xt.keydownHandler,delete Xt.keydownTarget,rn(Bt),rn(de))}}),cn=function(){function r(){if(a(this,r),"undefined"!=typeof window){"undefined"==typeof Promise&&F("This package requires a Promise library, please include a shim to enable it in this browser (See: https://github.com/sweetalert2/sweetalert2/wiki/Migration-from-SweetAlert-to-SweetAlert2#1-ie-support)"),on=this;for(var t=arguments.length,e=new Array(t),n=0;n<t;n++)e[n]=arguments[n];var o=Object.freeze(this.constructor.argsToParams(e));Object.defineProperties(this,{params:{value:o,writable:!1,enumerable:!0,configurable:!0}});var i=this._main(this.params);Bt.promise.set(this,i)}}return c(r,[{key:"then",value:function(t){return Bt.promise.get(this).then(t)}},{key:"finally",value:function(t){return Bt.promise.get(this).finally(t)}}]),r}();s(cn.prototype,an),s(cn,oe),Object.keys(an).forEach(function(t){cn[t]=function(){if(on)return on[t].apply(on,arguments)}}),cn.DismissReason=K,cn.version="9.17.0";var sn=cn;return sn.default=sn}),void 0!==this&&this.Sweetalert2&&(this.swal=this.sweetAlert=this.Swal=this.SweetAlert=this.Sweetalert2);
"undefined"!=typeof document&&function(e,t){var n=e.createElement("style");if(e.getElementsByTagName("head")[0].appendChild(n),n.styleSheet)n.styleSheet.disabled||(n.styleSheet.cssText=t);else try{n.innerHTML=t}catch(e){n.innerText=t}}(document,".swal2-popup.swal2-toast{flex-direction:row;align-items:center;width:auto;padding:.625em;overflow-y:hidden;background:#fff;box-shadow:0 0 .625em #d9d9d9}.swal2-popup.swal2-toast .swal2-header{flex-direction:row;padding:0}.swal2-popup.swal2-toast .swal2-title{flex-grow:1;justify-content:flex-start;margin:0 .6em;font-size:1em}.swal2-popup.swal2-toast .swal2-footer{margin:.5em 0 0;padding:.5em 0 0;font-size:.8em}.swal2-popup.swal2-toast .swal2-close{position:static;width:.8em;height:.8em;line-height:.8}.swal2-popup.swal2-toast .swal2-content{justify-content:flex-start;padding:0;font-size:1em}.swal2-popup.swal2-toast .swal2-icon{width:2em;min-width:2em;height:2em;margin:0}.swal2-popup.swal2-toast .swal2-icon .swal2-icon-content{display:flex;align-items:center;font-size:1.8em;font-weight:700}@media all and (-ms-high-contrast:none),(-ms-high-contrast:active){.swal2-popup.swal2-toast .swal2-icon .swal2-icon-content{font-size:.25em}}.swal2-popup.swal2-toast .swal2-icon.swal2-success .swal2-success-ring{width:2em;height:2em}.swal2-popup.swal2-toast .swal2-icon.swal2-error [class^=swal2-x-mark-line]{top:.875em;width:1.375em}.swal2-popup.swal2-toast .swal2-icon.swal2-error [class^=swal2-x-mark-line][class$=left]{left:.3125em}.swal2-popup.swal2-toast .swal2-icon.swal2-error [class^=swal2-x-mark-line][class$=right]{right:.3125em}.swal2-popup.swal2-toast .swal2-actions{flex-basis:auto!important;width:auto;height:auto;margin:0 .3125em}.swal2-popup.swal2-toast .swal2-styled{margin:0 .3125em;padding:.3125em .625em;font-size:1em}.swal2-popup.swal2-toast .swal2-styled:focus{box-shadow:0 0 0 1px #fff,0 0 0 3px rgba(50,100,150,.4)}.swal2-popup.swal2-toast .swal2-success{border-color:#a5dc86}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-circular-line]{position:absolute;width:1.6em;height:3em;transform:rotate(45deg);border-radius:50%}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-circular-line][class$=left]{top:-.8em;left:-.5em;transform:rotate(-45deg);transform-origin:2em 2em;border-radius:4em 0 0 4em}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-circular-line][class$=right]{top:-.25em;left:.9375em;transform-origin:0 1.5em;border-radius:0 4em 4em 0}.swal2-popup.swal2-toast .swal2-success .swal2-success-ring{width:2em;height:2em}.swal2-popup.swal2-toast .swal2-success .swal2-success-fix{top:0;left:.4375em;width:.4375em;height:2.6875em}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-line]{height:.3125em}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-line][class$=tip]{top:1.125em;left:.1875em;width:.75em}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-line][class$=long]{top:.9375em;right:.1875em;width:1.375em}.swal2-popup.swal2-toast .swal2-success.swal2-icon-show .swal2-success-line-tip{-webkit-animation:swal2-toast-animate-success-line-tip .75s;animation:swal2-toast-animate-success-line-tip .75s}.swal2-popup.swal2-toast .swal2-success.swal2-icon-show .swal2-success-line-long{-webkit-animation:swal2-toast-animate-success-line-long .75s;animation:swal2-toast-animate-success-line-long .75s}.swal2-popup.swal2-toast.swal2-show{-webkit-animation:swal2-toast-show .5s;animation:swal2-toast-show .5s}.swal2-popup.swal2-toast.swal2-hide{-webkit-animation:swal2-toast-hide .1s forwards;animation:swal2-toast-hide .1s forwards}.swal2-container{display:flex;position:fixed;z-index:1060;top:0;right:0;bottom:0;left:0;flex-direction:row;align-items:center;justify-content:center;padding:.625em;overflow-x:hidden;transition:background-color .1s;-webkit-overflow-scrolling:touch}.swal2-container.swal2-backdrop-show,.swal2-container.swal2-noanimation{background:rgba(0,0,0,.4)}.swal2-container.swal2-backdrop-hide{background:0 0!important}.swal2-container.swal2-top{align-items:flex-start}.swal2-container.swal2-top-left,.swal2-container.swal2-top-start{align-items:flex-start;justify-content:flex-start}.swal2-container.swal2-top-end,.swal2-container.swal2-top-right{align-items:flex-start;justify-content:flex-end}.swal2-container.swal2-center{align-items:center}.swal2-container.swal2-center-left,.swal2-container.swal2-center-start{align-items:center;justify-content:flex-start}.swal2-container.swal2-center-end,.swal2-container.swal2-center-right{align-items:center;justify-content:flex-end}.swal2-container.swal2-bottom{align-items:flex-end}.swal2-container.swal2-bottom-left,.swal2-container.swal2-bottom-start{align-items:flex-end;justify-content:flex-start}.swal2-container.swal2-bottom-end,.swal2-container.swal2-bottom-right{align-items:flex-end;justify-content:flex-end}.swal2-container.swal2-bottom-end>:first-child,.swal2-container.swal2-bottom-left>:first-child,.swal2-container.swal2-bottom-right>:first-child,.swal2-container.swal2-bottom-start>:first-child,.swal2-container.swal2-bottom>:first-child{margin-top:auto}.swal2-container.swal2-grow-fullscreen>.swal2-modal{display:flex!important;flex:1;align-self:stretch;justify-content:center}.swal2-container.swal2-grow-row>.swal2-modal{display:flex!important;flex:1;align-content:center;justify-content:center}.swal2-container.swal2-grow-column{flex:1;flex-direction:column}.swal2-container.swal2-grow-column.swal2-bottom,.swal2-container.swal2-grow-column.swal2-center,.swal2-container.swal2-grow-column.swal2-top{align-items:center}.swal2-container.swal2-grow-column.swal2-bottom-left,.swal2-container.swal2-grow-column.swal2-bottom-start,.swal2-container.swal2-grow-column.swal2-center-left,.swal2-container.swal2-grow-column.swal2-center-start,.swal2-container.swal2-grow-column.swal2-top-left,.swal2-container.swal2-grow-column.swal2-top-start{align-items:flex-start}.swal2-container.swal2-grow-column.swal2-bottom-end,.swal2-container.swal2-grow-column.swal2-bottom-right,.swal2-container.swal2-grow-column.swal2-center-end,.swal2-container.swal2-grow-column.swal2-center-right,.swal2-container.swal2-grow-column.swal2-top-end,.swal2-container.swal2-grow-column.swal2-top-right{align-items:flex-end}.swal2-container.swal2-grow-column>.swal2-modal{display:flex!important;flex:1;align-content:center;justify-content:center}.swal2-container.swal2-no-transition{transition:none!important}.swal2-container:not(.swal2-top):not(.swal2-top-start):not(.swal2-top-end):not(.swal2-top-left):not(.swal2-top-right):not(.swal2-center-start):not(.swal2-center-end):not(.swal2-center-left):not(.swal2-center-right):not(.swal2-bottom):not(.swal2-bottom-start):not(.swal2-bottom-end):not(.swal2-bottom-left):not(.swal2-bottom-right):not(.swal2-grow-fullscreen)>.swal2-modal{margin:auto}@media all and (-ms-high-contrast:none),(-ms-high-contrast:active){.swal2-container .swal2-modal{margin:0!important}}.swal2-popup{display:none;position:relative;box-sizing:border-box;flex-direction:column;justify-content:center;width:32em;max-width:100%;padding:1.25em;border:none;border-radius:.3125em;background:#fff;font-family:inherit;font-size:1rem}.swal2-popup:focus{outline:0}.swal2-popup.swal2-loading{overflow-y:hidden}.swal2-header{display:flex;flex-direction:column;align-items:center;padding:0 1.8em}.swal2-title{position:relative;max-width:100%;margin:0 0 .4em;padding:0;color:#595959;font-size:1.875em;font-weight:600;text-align:center;text-transform:none;word-wrap:break-word}.swal2-actions{display:flex;z-index:1;flex-wrap:wrap;align-items:center;justify-content:center;width:100%;margin:1.25em auto 0}.swal2-actions:not(.swal2-loading) .swal2-styled[disabled]{opacity:.4}.swal2-actions:not(.swal2-loading) .swal2-styled:hover{background-image:linear-gradient(rgba(0,0,0,.1),rgba(0,0,0,.1))}.swal2-actions:not(.swal2-loading) .swal2-styled:active{background-image:linear-gradient(rgba(0,0,0,.2),rgba(0,0,0,.2))}.swal2-actions.swal2-loading .swal2-styled.swal2-confirm{box-sizing:border-box;width:2.5em;height:2.5em;margin:.46875em;padding:0;-webkit-animation:swal2-rotate-loading 1.5s linear 0s infinite normal;animation:swal2-rotate-loading 1.5s linear 0s infinite normal;border:.25em solid transparent;border-radius:100%;border-color:transparent;background-color:transparent!important;color:transparent!important;cursor:default;-webkit-user-select:none;-moz-user-select:none;-ms-user-select:none;user-select:none}.swal2-actions.swal2-loading .swal2-styled.swal2-cancel{margin-right:30px;margin-left:30px}.swal2-actions.swal2-loading :not(.swal2-styled).swal2-confirm::after{content:\"\";display:inline-block;width:15px;height:15px;margin-left:5px;-webkit-animation:swal2-rotate-loading 1.5s linear 0s infinite normal;animation:swal2-rotate-loading 1.5s linear 0s infinite normal;border:3px solid #999;border-radius:50%;border-right-color:transparent;box-shadow:1px 1px 1px #fff}.swal2-styled{margin:.3125em;padding:.625em 2em;box-shadow:none;font-weight:500}.swal2-styled:not([disabled]){cursor:pointer}.swal2-styled.swal2-confirm{border:0;border-radius:.25em;background:initial;background-color:#3085d6;color:#fff;font-size:1.0625em}.swal2-styled.swal2-cancel{border:0;border-radius:.25em;background:initial;background-color:#aaa;color:#fff;font-size:1.0625em}.swal2-styled:focus{outline:0;box-shadow:0 0 0 1px #fff,0 0 0 3px rgba(50,100,150,.4)}.swal2-styled::-moz-focus-inner{border:0}.swal2-footer{justify-content:center;margin:1.25em 0 0;padding:1em 0 0;border-top:1px solid #eee;color:#545454;font-size:1em}.swal2-timer-progress-bar-container{position:absolute;right:0;bottom:0;left:0;height:.25em;overflow:hidden;border-bottom-right-radius:.3125em;border-bottom-left-radius:.3125em}.swal2-timer-progress-bar{width:100%;height:.25em;background:rgba(0,0,0,.2)}.swal2-image{max-width:100%;margin:1.25em auto}.swal2-close{position:absolute;z-index:2;top:0;right:0;align-items:center;justify-content:center;width:1.2em;height:1.2em;padding:0;overflow:hidden;transition:color .1s ease-out;border:none;border-radius:0;background:0 0;color:#ccc;font-family:serif;font-size:2.5em;line-height:1.2;cursor:pointer}.swal2-close:hover{transform:none;background:0 0;color:#f27474}.swal2-close::-moz-focus-inner{border:0}.swal2-content{z-index:1;justify-content:center;margin:0;padding:0 1.6em;color:#545454;font-size:1.125em;font-weight:400;line-height:normal;text-align:center;word-wrap:break-word}.swal2-checkbox,.swal2-file,.swal2-input,.swal2-radio,.swal2-select,.swal2-textarea{margin:1em auto}.swal2-file,.swal2-input,.swal2-textarea{box-sizing:border-box;width:100%;transition:border-color .3s,box-shadow .3s;border:1px solid #d9d9d9;border-radius:.1875em;background:inherit;box-shadow:inset 0 1px 1px rgba(0,0,0,.06);color:inherit;font-size:1.125em}.swal2-file.swal2-inputerror,.swal2-input.swal2-inputerror,.swal2-textarea.swal2-inputerror{border-color:#f27474!important;box-shadow:0 0 2px #f27474!important}.swal2-file:focus,.swal2-input:focus,.swal2-textarea:focus{border:1px solid #b4dbed;outline:0;box-shadow:0 0 3px #c4e6f5}.swal2-file::-moz-placeholder,.swal2-input::-moz-placeholder,.swal2-textarea::-moz-placeholder{color:#ccc}.swal2-file:-ms-input-placeholder,.swal2-input:-ms-input-placeholder,.swal2-textarea:-ms-input-placeholder{color:#ccc}.swal2-file::-ms-input-placeholder,.swal2-input::-ms-input-placeholder,.swal2-textarea::-ms-input-placeholder{color:#ccc}.swal2-file::placeholder,.swal2-input::placeholder,.swal2-textarea::placeholder{color:#ccc}.swal2-range{margin:1em auto;background:#fff}.swal2-range input{width:80%}.swal2-range output{width:20%;color:inherit;font-weight:600;text-align:center}.swal2-range input,.swal2-range output{height:2.625em;padding:0;font-size:1.125em;line-height:2.625em}.swal2-input{height:2.625em;padding:0 .75em}.swal2-input[type=number]{max-width:10em}.swal2-file{background:inherit;font-size:1.125em}.swal2-textarea{height:6.75em;padding:.75em}.swal2-select{min-width:50%;max-width:100%;padding:.375em .625em;background:inherit;color:inherit;font-size:1.125em}.swal2-checkbox,.swal2-radio{align-items:center;justify-content:center;background:#fff;color:inherit}.swal2-checkbox label,.swal2-radio label{margin:0 .6em;font-size:1.125em}.swal2-checkbox input,.swal2-radio input{margin:0 .4em}.swal2-validation-message{display:none;align-items:center;justify-content:center;padding:.625em;overflow:hidden;background:#f0f0f0;color:#666;font-size:1em;font-weight:300}.swal2-validation-message::before{content:\"!\";display:inline-block;width:1.5em;min-width:1.5em;height:1.5em;margin:0 .625em;border-radius:50%;background-color:#f27474;color:#fff;font-weight:600;line-height:1.5em;text-align:center}.swal2-icon{position:relative;box-sizing:content-box;justify-content:center;width:5em;height:5em;margin:1.25em auto 1.875em;border:.25em solid transparent;border-radius:50%;font-family:inherit;line-height:5em;cursor:default;-webkit-user-select:none;-moz-user-select:none;-ms-user-select:none;user-select:none}.swal2-icon .swal2-icon-content{display:flex;align-items:center;font-size:3.75em}.swal2-icon.swal2-error{border-color:#f27474;color:#f27474}.swal2-icon.swal2-error .swal2-x-mark{position:relative;flex-grow:1}.swal2-icon.swal2-error [class^=swal2-x-mark-line]{display:block;position:absolute;top:2.3125em;width:2.9375em;height:.3125em;border-radius:.125em;background-color:#f27474}.swal2-icon.swal2-error [class^=swal2-x-mark-line][class$=left]{left:1.0625em;transform:rotate(45deg)}.swal2-icon.swal2-error [class^=swal2-x-mark-line][class$=right]{right:1em;transform:rotate(-45deg)}.swal2-icon.swal2-error.swal2-icon-show{-webkit-animation:swal2-animate-error-icon .5s;animation:swal2-animate-error-icon .5s}.swal2-icon.swal2-error.swal2-icon-show .swal2-x-mark{-webkit-animation:swal2-animate-error-x-mark .5s;animation:swal2-animate-error-x-mark .5s}.swal2-icon.swal2-warning{border-color:#facea8;color:#f8bb86}.swal2-icon.swal2-info{border-color:#9de0f6;color:#3fc3ee}.swal2-icon.swal2-question{border-color:#c9dae1;color:#87adbd}.swal2-icon.swal2-success{border-color:#a5dc86;color:#a5dc86}.swal2-icon.swal2-success [class^=swal2-success-circular-line]{position:absolute;width:3.75em;height:7.5em;transform:rotate(45deg);border-radius:50%}.swal2-icon.swal2-success [class^=swal2-success-circular-line][class$=left]{top:-.4375em;left:-2.0635em;transform:rotate(-45deg);transform-origin:3.75em 3.75em;border-radius:7.5em 0 0 7.5em}.swal2-icon.swal2-success [class^=swal2-success-circular-line][class$=right]{top:-.6875em;left:1.875em;transform:rotate(-45deg);transform-origin:0 3.75em;border-radius:0 7.5em 7.5em 0}.swal2-icon.swal2-success .swal2-success-ring{position:absolute;z-index:2;top:-.25em;left:-.25em;box-sizing:content-box;width:100%;height:100%;border:.25em solid rgba(165,220,134,.3);border-radius:50%}.swal2-icon.swal2-success .swal2-success-fix{position:absolute;z-index:1;top:.5em;left:1.625em;width:.4375em;height:5.625em;transform:rotate(-45deg)}.swal2-icon.swal2-success [class^=swal2-success-line]{display:block;position:absolute;z-index:2;height:.3125em;border-radius:.125em;background-color:#a5dc86}.swal2-icon.swal2-success [class^=swal2-success-line][class$=tip]{top:2.875em;left:.8125em;width:1.5625em;transform:rotate(45deg)}.swal2-icon.swal2-success [class^=swal2-success-line][class$=long]{top:2.375em;right:.5em;width:2.9375em;transform:rotate(-45deg)}.swal2-icon.swal2-success.swal2-icon-show .swal2-success-line-tip{-webkit-animation:swal2-animate-success-line-tip .75s;animation:swal2-animate-success-line-tip .75s}.swal2-icon.swal2-success.swal2-icon-show .swal2-success-line-long{-webkit-animation:swal2-animate-success-line-long .75s;animation:swal2-animate-success-line-long .75s}.swal2-icon.swal2-success.swal2-icon-show .swal2-success-circular-line-right{-webkit-animation:swal2-rotate-success-circular-line 4.25s ease-in;animation:swal2-rotate-success-circular-line 4.25s ease-in}.swal2-progress-steps{align-items:center;margin:0 0 1.25em;padding:0;background:inherit;font-weight:600}.swal2-progress-steps li{display:inline-block;position:relative}.swal2-progress-steps .swal2-progress-step{z-index:20;width:2em;height:2em;border-radius:2em;background:#3085d6;color:#fff;line-height:2em;text-align:center}.swal2-progress-steps .swal2-progress-step.swal2-active-progress-step{background:#3085d6}.swal2-progress-steps .swal2-progress-step.swal2-active-progress-step~.swal2-progress-step{background:#add8e6;color:#fff}.swal2-progress-steps .swal2-progress-step.swal2-active-progress-step~.swal2-progress-step-line{background:#add8e6}.swal2-progress-steps .swal2-progress-step-line{z-index:10;width:2.5em;height:.4em;margin:0 -1px;background:#3085d6}[class^=swal2]{-webkit-tap-highlight-color:transparent}.swal2-show{-webkit-animation:swal2-show .3s;animation:swal2-show .3s}.swal2-hide{-webkit-animation:swal2-hide .15s forwards;animation:swal2-hide .15s forwards}.swal2-noanimation{transition:none}.swal2-scrollbar-measure{position:absolute;top:-9999px;width:50px;height:50px;overflow:scroll}.swal2-rtl .swal2-close{right:auto;left:0}.swal2-rtl .swal2-timer-progress-bar{right:0;left:auto}@supports (-ms-accelerator:true){.swal2-range input{width:100%!important}.swal2-range output{display:none}}@media all and (-ms-high-contrast:none),(-ms-high-contrast:active){.swal2-range input{width:100%!important}.swal2-range output{display:none}}@-moz-document url-prefix(){.swal2-close:focus{outline:2px solid rgba(50,100,150,.4)}}@-webkit-keyframes swal2-toast-show{0%{transform:translateY(-.625em) rotateZ(2deg)}33%{transform:translateY(0) rotateZ(-2deg)}66%{transform:translateY(.3125em) rotateZ(2deg)}100%{transform:translateY(0) rotateZ(0)}}@keyframes swal2-toast-show{0%{transform:translateY(-.625em) rotateZ(2deg)}33%{transform:translateY(0) rotateZ(-2deg)}66%{transform:translateY(.3125em) rotateZ(2deg)}100%{transform:translateY(0) rotateZ(0)}}@-webkit-keyframes swal2-toast-hide{100%{transform:rotateZ(1deg);opacity:0}}@keyframes swal2-toast-hide{100%{transform:rotateZ(1deg);opacity:0}}@-webkit-keyframes swal2-toast-animate-success-line-tip{0%{top:.5625em;left:.0625em;width:0}54%{top:.125em;left:.125em;width:0}70%{top:.625em;left:-.25em;width:1.625em}84%{top:1.0625em;left:.75em;width:.5em}100%{top:1.125em;left:.1875em;width:.75em}}@keyframes swal2-toast-animate-success-line-tip{0%{top:.5625em;left:.0625em;width:0}54%{top:.125em;left:.125em;width:0}70%{top:.625em;left:-.25em;width:1.625em}84%{top:1.0625em;left:.75em;width:.5em}100%{top:1.125em;left:.1875em;width:.75em}}@-webkit-keyframes swal2-toast-animate-success-line-long{0%{top:1.625em;right:1.375em;width:0}65%{top:1.25em;right:.9375em;width:0}84%{top:.9375em;right:0;width:1.125em}100%{top:.9375em;right:.1875em;width:1.375em}}@keyframes swal2-toast-animate-success-line-long{0%{top:1.625em;right:1.375em;width:0}65%{top:1.25em;right:.9375em;width:0}84%{top:.9375em;right:0;width:1.125em}100%{top:.9375em;right:.1875em;width:1.375em}}@-webkit-keyframes swal2-show{0%{transform:scale(.7)}45%{transform:scale(1.05)}80%{transform:scale(.95)}100%{transform:scale(1)}}@keyframes swal2-show{0%{transform:scale(.7)}45%{transform:scale(1.05)}80%{transform:scale(.95)}100%{transform:scale(1)}}@-webkit-keyframes swal2-hide{0%{transform:scale(1);opacity:1}100%{transform:scale(.5);opacity:0}}@keyframes swal2-hide{0%{transform:scale(1);opacity:1}100%{transform:scale(.5);opacity:0}}@-webkit-keyframes swal2-animate-success-line-tip{0%{top:1.1875em;left:.0625em;width:0}54%{top:1.0625em;left:.125em;width:0}70%{top:2.1875em;left:-.375em;width:3.125em}84%{top:3em;left:1.3125em;width:1.0625em}100%{top:2.8125em;left:.8125em;width:1.5625em}}@keyframes swal2-animate-success-line-tip{0%{top:1.1875em;left:.0625em;width:0}54%{top:1.0625em;left:.125em;width:0}70%{top:2.1875em;left:-.375em;width:3.125em}84%{top:3em;left:1.3125em;width:1.0625em}100%{top:2.8125em;left:.8125em;width:1.5625em}}@-webkit-keyframes swal2-animate-success-line-long{0%{top:3.375em;right:2.875em;width:0}65%{top:3.375em;right:2.875em;width:0}84%{top:2.1875em;right:0;width:3.4375em}100%{top:2.375em;right:.5em;width:2.9375em}}@keyframes swal2-animate-success-line-long{0%{top:3.375em;right:2.875em;width:0}65%{top:3.375em;right:2.875em;width:0}84%{top:2.1875em;right:0;width:3.4375em}100%{top:2.375em;right:.5em;width:2.9375em}}@-webkit-keyframes swal2-rotate-success-circular-line{0%{transform:rotate(-45deg)}5%{transform:rotate(-45deg)}12%{transform:rotate(-405deg)}100%{transform:rotate(-405deg)}}@keyframes swal2-rotate-success-circular-line{0%{transform:rotate(-45deg)}5%{transform:rotate(-45deg)}12%{transform:rotate(-405deg)}100%{transform:rotate(-405deg)}}@-webkit-keyframes swal2-animate-error-x-mark{0%{margin-top:1.625em;transform:scale(.4);opacity:0}50%{margin-top:1.625em;transform:scale(.4);opacity:0}80%{margin-top:-.375em;transform:scale(1.15)}100%{margin-top:0;transform:scale(1);opacity:1}}@keyframes swal2-animate-error-x-mark{0%{margin-top:1.625em;transform:scale(.4);opacity:0}50%{margin-top:1.625em;transform:scale(.4);opacity:0}80%{margin-top:-.375em;transform:scale(1.15)}100%{margin-top:0;transform:scale(1);opacity:1}}@-webkit-keyframes swal2-animate-error-icon{0%{transform:rotateX(100deg);opacity:0}100%{transform:rotateX(0);opacity:1}}@keyframes swal2-animate-error-icon{0%{transform:rotateX(100deg);opacity:0}100%{transform:rotateX(0);opacity:1}}@-webkit-keyframes swal2-rotate-loading{0%{transform:rotate(0)}100%{transform:rotate(360deg)}}@keyframes swal2-rotate-loading{0%{transform:rotate(0)}100%{transform:rotate(360deg)}}body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown){overflow:hidden}body.swal2-height-auto{height:auto!important}body.swal2-no-backdrop .swal2-container{top:auto;right:auto;bottom:auto;left:auto;max-width:calc(100% - .625em * 2);background-color:transparent!important}body.swal2-no-backdrop .swal2-container>.swal2-modal{box-shadow:0 0 10px rgba(0,0,0,.4)}body.swal2-no-backdrop .swal2-container.swal2-top{top:0;left:50%;transform:translateX(-50%)}body.swal2-no-backdrop .swal2-container.swal2-top-left,body.swal2-no-backdrop .swal2-container.swal2-top-start{top:0;left:0}body.swal2-no-backdrop .swal2-container.swal2-top-end,body.swal2-no-backdrop .swal2-container.swal2-top-right{top:0;right:0}body.swal2-no-backdrop .swal2-container.swal2-center{top:50%;left:50%;transform:translate(-50%,-50%)}body.swal2-no-backdrop .swal2-container.swal2-center-left,body.swal2-no-backdrop .swal2-container.swal2-center-start{top:50%;left:0;transform:translateY(-50%)}body.swal2-no-backdrop .swal2-container.swal2-center-end,body.swal2-no-backdrop .swal2-container.swal2-center-right{top:50%;right:0;transform:translateY(-50%)}body.swal2-no-backdrop .swal2-container.swal2-bottom{bottom:0;left:50%;transform:translateX(-50%)}body.swal2-no-backdrop .swal2-container.swal2-bottom-left,body.swal2-no-backdrop .swal2-container.swal2-bottom-start{bottom:0;left:0}body.swal2-no-backdrop .swal2-container.swal2-bottom-end,body.swal2-no-backdrop .swal2-container.swal2-bottom-right{right:0;bottom:0}@media print{body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown){overflow-y:scroll!important}body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown)>[aria-hidden=true]{display:none}body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown) .swal2-container{position:static!important}}body.swal2-toast-shown .swal2-container{background-color:transparent}body.swal2-toast-shown .swal2-container.swal2-top{top:0;right:auto;bottom:auto;left:50%;transform:translateX(-50%)}body.swal2-toast-shown .swal2-container.swal2-top-end,body.swal2-toast-shown .swal2-container.swal2-top-right{top:0;right:0;bottom:auto;left:auto}body.swal2-toast-shown .swal2-container.swal2-top-left,body.swal2-toast-shown .swal2-container.swal2-top-start{top:0;right:auto;bottom:auto;left:0}body.swal2-toast-shown .swal2-container.swal2-center-left,body.swal2-toast-shown .swal2-container.swal2-center-start{top:50%;right:auto;bottom:auto;left:0;transform:translateY(-50%)}body.swal2-toast-shown .swal2-container.swal2-center{top:50%;right:auto;bottom:auto;left:50%;transform:translate(-50%,-50%)}body.swal2-toast-shown .swal2-container.swal2-center-end,body.swal2-toast-shown .swal2-container.swal2-center-right{top:50%;right:0;bottom:auto;left:auto;transform:translateY(-50%)}body.swal2-toast-shown .swal2-container.swal2-bottom-left,body.swal2-toast-shown .swal2-container.swal2-bottom-start{top:auto;right:auto;bottom:0;left:0}body.swal2-toast-shown .swal2-container.swal2-bottom{top:auto;right:auto;bottom:0;left:50%;transform:translateX(-50%)}body.swal2-toast-shown .swal2-container.swal2-bottom-end,body.swal2-toast-shown .swal2-container.swal2-bottom-right{top:auto;right:0;bottom:0;left:auto}body.swal2-toast-column .swal2-toast{flex-direction:column;align-items:stretch}body.swal2-toast-column .swal2-toast .swal2-actions{flex:1;align-self:stretch;height:2.2em;margin-top:.3125em}body.swal2-toast-column .swal2-toast .swal2-loading{justify-content:center}body.swal2-toast-column .swal2-toast .swal2-input{height:2em;margin:.3125em auto;font-size:1em}body.swal2-toast-column .swal2-toast .swal2-validation-message{font-size:1em}");

var scormPlayerVersion = 1;

window.addEventListener('beforeunload', function (e) {
    debugFrame.write("*** EXITING (beforeunload) ***");
    debugFrame.write("beforeunload start");
// the absence of a returnValue property on the event will guarantee the browser unload happens
    delete e['returnValue'];
    if (UnloadExitSCO) {
        if (!doesUrlParamExist('course_holder')) {
            debugFrame.write("beforeunload opener.exitSCO");
            opener.exitSCO(false);
        } else {
            debugFrame.write("beforeunload exitSCO");
            exitSCO(false);
        }
    }
    if (LeaveSiteWarning) {
        debugFrame.write("beforeunload closeWindowWarningAlert");
        debugFrame.write("beforeunload end");
        return closeWindowWarningAlert();
    }
    debugFrame.write("beforeunload completed");
});

function sweetalert(icon, title, text) {
    if (!text) {
        if (icon == 'error') {
            text = 'An error has occurred communicating with the LMS. This could be caused a plugin or extension, or a network or browser configuration.';
        }
    }
    if (Swal.isVisible()) {
        return;
    }
    Swal.fire({
        icon: icon,
        title: title,
        text: text
    });
}

function sweetalertProgress(title, text) {
    if (Swal.isVisible()) {
        return;
    }
    Swal.fire({
        title: title,
        text: text,
        onBeforeOpen: function () {
            Swal.showLoading();
        }
    });
}

function showPreviewInfo(rem) {
    let min = '';
    let sec = '';
    let and = '';
    let mins = parseInt(rem / 60);
    if (mins == 1) {
        min = '1 minute';
    } else if (mins != 0) {
        min = mins + ' minutes';
    }
    let secs = rem % 60;
    if (secs == 1) {
        sec = '1 second';
    } else if (secs != 0) {
        sec = secs + ' seconds';
    }
    if (min != '' && sec != '') {
        and = ' and ';
    }
    if (Swal.isVisible()) {
        debugFrame.write('(' + min + and + sec + ' remaining)');
    } else {
        debugFrame.write(min + and + sec + ' remaining (' + rem + ' seconds)');
    }
    sweetalert('info', 'Preview', 'You have ' + min + and + sec + ' remaining to preview this course');
}

function oneMinuteWarning() {
    if (Swal.isVisible()) {
        debugFrame.write("(Preview 1 minute warning)");
    } else {
        debugFrame.write("Preview 1 minute warning");
    }
    sweetalert('info', 'Preview', 'You have 1 minute remaining to preview this course');
}

function sweetalertRedirectOK(icon, title, text, url, colour) {
    if (Swal.isVisible() && redirectingSweetAlert) {
        debugFrame.write("(already redirecting)");
        return;
    }
    var redirectTo = url;
    if (mycoursesFail) {
        redirectTo += mycoursesFailParam;
    }
    redirectingSweetAlert = true;
    Swal.fire({
        icon: icon,
        title: title,
        text: text,
        showCloseButton: true,
        confirmButtonText: 'OK',
        confirmButtonColor: colour
    }).then(function (result) {
        if (isPopup) {
            opener.location.href = redirectTo;
            window.close();
        } else {
            location.href = redirectTo;
        }
    })
}

function previewComplete() {
    debugFrame.write("PREVIEW COMPLETE");
    CourseRunning = false;
    let contentFrame = document.getElementById('csContentFrame');
    if (contentFrame) {
        contentFrame.classList.add("hide");
    }
    setTimeout('removeContent();', 10000);
    sweetalertPreviewComplete();
}

function removeContent() {
    try {
        $("#csContentFrame").attr('src', 'about:blank');
    } catch (err) {
// do nothing - content frame already removed
    }
}

function sweetalertPreviewComplete() {
    Swal.fire({
        icon: 'success',
        title: 'Preview',
        text: 'Your course preview is now complete',
        showCloseButton: true,
        confirmButtonText: 'OK'
    }).then(function (result) {
        sendDataToLMSAndRedirect(false);
    })
}

function runStatusTasks(status, where) {
    let runCourse = false;
    debugFrame.write("Enrolment status: " + status);
    if (status == 'demo') {
        debugFrame.write("EVALUATION ENROLMENT");
        sweetalert('info', 'EVALUATION', 'This enrolment is for evaluation purposes');
        runCourse = true;
    } else if (status == 'preview') {
        debugFrame.write("PREVIEW ENROLMENT");
        if (where.remaining && where.remaining > 0) {
            if (where.remaining > 120) {
                setTimeout('oneMinuteWarning();', (where.remaining - 60) * 1000);
            }
            setTimeout('previewComplete();', where.remaining * 1000);
            showPreviewInfo(where.remaining);
            runCourse = true;
        } else {
            debugFrame.write("PREVIEW EXPIRED: " + where.remaining);

// clear both tracking methods so API not attempt to send data back
            where.sendDataToLMS = function () {
            };
            where.sendDataToLMSAndRedirect = function () {
            };

// prevent warning message that session will not be tracked
//CourseRunning = false;

            displayPreviewExpiredDialog();
        }
    } else {
        runCourse = true;
    }
    return runCourse;
}

// workaround for js error in Nimble courses when launched in a layer
function scormExit() {
    sweetalert('success', 'Exit', 'It is now safe to exit the course');
    document.getElementById('csContentFrame').contentWindow.unloadHandler();
}

/**
 * detect IE
 * returns version of IE or false, if browser is not Internet Explorer
 */
function detectIE() {
    var ua = window.navigator.userAgent;

// Test values; Uncomment to check result ...

// IE 10
// ua = 'Mozilla/5.0 (compatible; MSIE 10.0; Windows NT 6.2; Trident/6.0)';

// IE 11
// ua = 'Mozilla/5.0 (Windows NT 6.3; Trident/7.0; rv:11.0) like Gecko';

// Edge 12 (Spartan)
// ua = 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/39.0.2171.71 Safari/537.36 Edge/12.0';

// Edge 13
// ua = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/46.0.2486.0 Safari/537.36 Edge/13.10586';

    var msie = ua.indexOf('MSIE ');
    if (msie > 0) {
// IE 10 or older => return version number
        return parseInt(ua.substring(msie + 5, ua.indexOf('.', msie)), 10);
    }

    var trident = ua.indexOf('Trident/');
    if (trident > 0) {
// IE 11 => return version number
        var rv = ua.indexOf('rv:');
        return parseInt(ua.substring(rv + 3, ua.indexOf('.', rv)), 10);
    }

    /*
    var edge = ua.indexOf('Edge/');
    if (edge > 0) {
    // Edge (IE 12+) => return version number
    return parseInt(ua.substring(edge + 5, ua.indexOf('.', edge)), 10);
    }
    */

// other browser
    return false;
}

function detectIOS() {
    return !!navigator.platform && /iPad|iPhone|iPod/.test(navigator.platform);
}

function detectIEorIOS() {
// Get IE or Edge browser version
    var IEversion = detectIE();
    if (IEversion === false) {
// Get iOS
        var isIOS = detectIOS();
        if (isIOS === false) {
            return false;
        } else {
            return true;
        }
    } else {
        return true;
    }
}

function popupOpenedAndOnScreen() {

    var isIEorIOS = detectIEorIOS();

    if (!isIEorIOS) {
        /* tests for browser not IE or iOS */
        if (window.innerHeight == undefined) {
            opener.debugFrame.write("window.innerHeight == undefined\n");
            opener.debugFrame.write("popupOpenedAndOnScreen (a) returning false\n");
            return false;
        } else if (window.screenX == undefined) {
            opener.debugFrame.write("window.innerHeight == " + window.innerHeight + "\n");
            opener.debugFrame.write("window.screenX == undefined\n");
            opener.debugFrame.write("popupOpenedAndOnScreen (b) returning false\n");
            return false;
        } else if (window.innerHeight != 0 && window.screenX != 0) {
            opener.debugFrame.write("window.innerHeight == " + window.innerHeight + "\n");
            opener.debugFrame.write("window.screenX == " + window.screenX + "\n");
            opener.debugFrame.write("popupOpenedAndOnScreen (c) returning true\n");
            return true;
        } else {
            opener.debugFrame.write("window.innerHeight == " + window.innerHeight + "\n");
            opener.debugFrame.write("window.screenX == " + window.screenX + "\n");
            opener.debugFrame.write("popupOpenedAndOnScreen (d) returning false\n");
            return false;
        }
    } else {
        /* IE & iOS specific tests */
        if (window.innerHeight == undefined) {
            opener.debugFrame.write("IE window.innerHeight == undefined\n");
            innerHeightCheck = true;
        } else {
            opener.debugFrame.write("IE window.innerHeight == " + window.innerHeight + "\n");
            if (window.innerHeight > 0) {
                innerHeightCheck = true;
            } else {
                innerHeightCheck = false;
            }
        }
        if (window.screenX == undefined) {
            opener.debugFrame.write("IE window.screenX == undefined\n");
            screenXCheck = true;
        } else {
            opener.debugFrame.write("IE window.screenX == " + window.screenX + "\n");
            opener.debugFrame.write("IE window.screen.availWidth == " + window.screen.availWidth + "\n");
            if (window.screenX >= 0 && window.screenX < window.screen.availWidth) {
                screenXCheck = true;
            } else {
                screenXCheck = false;
            }
        }
        if (innerHeightCheck && screenXCheck) {
//alert("returning true");
            opener.debugFrame.write("IE popupOpenedAndOnScreen returning true\n");
            return true;
        } else {
//alert("returning false");
            opener.debugFrame.write("IE popupOpenedAndOnScreen returning false\n");
            return false;
        }
    }
}

// Global Variables
var API, scormData, debugFrame, historyID, updateKey, updateKeyCheckUrl, dataURL, dataURLPrefix, courseWindow,
    windowTitle, tutorialURL, getCalmValues, closewindowInterval, updateKeyCheckInterval;
var status = "";
var isPopup = false;
var remaining = 0;
var CALMupdateURLprevious = "";
var realTimeUpdatesToLMS = "";
var isCALM = false;
var connect = 0;
var connected = 10;
var waitingForData = false;
var lsFix = '';
var lsOverride = '0';
var srOverride = '0';
var llOverride = '0';
var sdOverride = '0';
var calmParam = 'calm/0';
var siteKeyParam = '0';
var UnloadExitSCO = true;
var LeaveSiteWarning = true;
var UsePostMessageToCallingLMS = true;
var SiteKey = "";
var savePath = "";
var endpointParams = "";
var previousReturnData = "";
var dataSent = false;
var CourseRunning = false;
var launchURL = getUrlParam('launchURL');
var exitingSCO = false;
var doExit = false;
var CourseExited = -1;
var exitPostedToCallingLMS = false;
var RedirectingToLMS = false;
var noForceRedirect = false;
var redirectingSweetAlert = false;
var isPreview = false;
var heightAdjust = 0;
var debugStyle = '';
var debugHandle = 0;
var debugIndex = 1;
var exitMethod = "unknown";
var noExitButton = false;
var doNotSave = false;
var mycoursesFail = false;
var mycoursesFailParam = "";
var calledFrom = "";
var platformStatusSeparator = "!";
var isCALM = true;

$.getHostnameFromUrl = function (url) {
    if (url) {
        return $("<a></a>").attr("href", url).attr("hostname");
    }
    return '';
}

$.getProtocolAwareUrl = function (url) {
    if (url) {
        return url.replace("https://", "//").replace("http://", "//");
    }
    return '';
}

function sendDataToLMS(dataId, dataVal, postMessageOnly) {
    dataVal = (dataVal === undefined) ? '' : dataVal;
    postMessageOnly = (postMessageOnly === undefined) ? false : postMessageOnly;
    if (doNotSave || dataURL) {
        debugFrame.write("(Not sending data to LMS)");
        return;
    }

    let postedMessage = false;
    let sendToLMS = false;
    let sendToCallingLMS = false;
    let forceUpdate = false;
    if (isCALM) {
        if (UsePostMessageToCallingLMS) {
            let now = Date.now();
            let exit = false;
            switch (dataId) {
                case 'll':
                case 'sd':
// ll & sd get encoded
                    dataVal = Base64_string_encode(dataVal);
// no break
                case 'ls':
                case 'sc':
                case 'sm':
                case 'sx':
                case 'st':
                case 'ex':
                    debugFrame.write("Posting '" + dataId + "' data back to calling LMS ~ " + now);
                    postedMessage = postToCallingLMS('sv', dataId, dataVal, now, false);
                    break;
                case 'fi':
// DO NOT EXIT!
//                             exit = true;
// no break
                case 'co':
                    if (dataVal == 'x') {
                        exit = true;
                    }
                    if (exit) {
                        debugFrame.write("Posting '" + dataId + "' and session ended instructions to calling LMS ~ " + now);
                    } else {
                        debugFrame.write("Posting '" + dataId + "' instruction to calling LMS ~ " + now);
                    }
                    postedMessage = postToCallingLMS(dataId, '', '', now, exit);
                    break;
                default:
                    debugFrame.write("Error: Failed to post '" + dataId + "' to calling LMS (not supported): '" + dataVal + "'.");
            }

        } else {
// use legacy QS method to post 3 values to calling LMS via return.html
            if (dataId == 'ls!') {
                forceUpdate = true;
                dataId = 'ls';
            }
            if (dataId == 'ls' || dataId == 'sc' || dataId == 'st') {
// optional values score.min and score.max not supported by legacy QS method (only mandatory score.raw)
                sendToCallingLMS = true;
                debugFrame.write("Posting '" + dataId + "' to calling LMS");
            } else {
                debugFrame.write("Not posting '" + dataId + "' to calling LMS (because it's none of the 3 values)");
            }
        }

    }

// update our LMS on commit or on certain setvalues if realtime updates is enabled
    if (realTimeUpdatesToLMS == "") {
        sendToLMS = (dataId == 'co');
    } else {
        sendToLMS = ((dataId == 'co' && dataVal == 'x') || dataId == 'ls' || dataId == 'sc');
// if we want to also send lesson_location in RealTime Updates... (also requires modifying other conditions and getReturnData, etc.)
//                 sendToLMS = ((dataId == 'co' && dataVal == 'x') || dataId == 'ls' || dataId == 'sc' || dataId == 'll');
    }

// 			if (dataId == 'co' && dataVal == 'x') {
// 				if (sendToCallingLMS) {
// 					debugFrame.write(JSON.stringify(scormData, null, 4), "Commit & Exit Data to be returned to LMS and calling LMS");
// 					doSendDataToLMS(true);
// 				} else {
// 					debugFrame.write(JSON.stringify(scormData, null, 4), "Commit & Exit Data to be returned to LMS");
// 					doSendDataToLMS(false);
// 				}
// 			} else {
// 				if (sendToCallingLMS && !sendToLMS) {
// 					// CALM legacy QS method requires response from our LMS
// 					debugFrame.write("Sending data to our LMS because sendToCallingLMS is true and UsePostMessageToCallingLMS is false");
// 					sendToLMS = true;
// 				}
// 				if (sendToLMS && !postMessageOnly) {
// 					//returnData = JSON.stringify(scormData, null, 4);
// // may need to pass false into getReturnData or have it dynamic using sendToCallingLMS, but that would require more changes including another global like previousReturnData so we have one with time and one without
// 					let returnData = getReturnData();
// 					if (returnData === previousReturnData && !forceUpdate) {
// 						if (sendToCallingLMS) {
// 							debugFrame.write("Data items have not changed - not sending to LMS or calling LMS");
// 						} else {
// 							debugFrame.write("Data items have not changed - not sending to LMS");
// 						}
// 					} else {
// 						// debugFrame.write(returnData, "Data to be returned to LMS");
// 						debugFrame.write(JSON.stringify(scormData, null, 4), "Data to be returned to LMS");
// 						previousReturnData = returnData;
// 						doSendDataToLMS(sendToCallingLMS);
// 					}
// 				}
// 			}
}

function getReturnData(includeTime) {
    includeTime = (includeTime === undefined) ? true : includeTime;
    let what;
    if (includeTime) {
        what = ['lesson_status', 'score.raw', 'session_time'];
    } else {
        what = ['lesson_status', 'score.raw'];
    }
    let res = '--';
    what.forEach(function (item) {
        res += eval('scormData.cmi.core.' + item) + '--';
    });
    return res;
}

function postToCallingLMS(method, name, value, stamp, exit) {
    exit = (exit === undefined) ? false : exit;
    if (method == 'connect' || method == 'GetExtraValues') {
        let values
        parent.postMessage(Base64_string_encode(JSON.stringify({
            method: method,
            version: scormPlayerVersion,
            stamp: stamp
        })), launchURL);
    } else {
        parent.postMessage(Base64_string_encode(JSON.stringify({
            method: method,
            name: name,
            value: value,
            stamp: stamp,
            exit: exit
        })), launchURL);
        if (exit) {
            exitPostedToCallingLMS = true;
            debugFrame.write("Posted Redirect Finished instruction back to calling LMS ~ " + stamp);
        }
        if (name && value) {
            let debugVal = value;
            if (name == 'll' || name == 'sd') {
                debugVal = value.substring(0, 7);
                if (value.length > 7) {
                    debugVal += '__' + value.length;
                }
            }
            debugFrame.write("Posted '" + name + "' = '" + debugVal + "' back to calling LMS ~ " + stamp);
        } else {
            debugFrame.write("Posted '" + method + "' back to calling LMS ~ " + stamp);
        }
    }
    return true;
}

function doSendDataToLMS(sendToCallingLMS) {
    let now = Date.now();
    if (exitingSCO) {
        debugFrame.write("doSendDataToLMS called (via exitingSCO override) ~ " + now);
    } else {
        debugFrame.write("doSendDataToLMS called ~ " + now);
    }

    let lmsURL = 'https:' + dataURLPrefix + "/" + savePath + "/historyID/" + historyID + "/updateKey/" + updateKey +
        "/" + calmParam + "/sentAt/" + now + "/updateCalm/";
    if (realTimeUpdatesToLMS == "") {
        lmsURL += "0";
    } else {
        lmsURL += realTimeUpdatesToLMS;
    }
    lmsURL += "/siteKey/";
    if (SiteKey == "") {
        lmsURL += "0";
    } else {
        lmsURL += SiteKey;
    }

    let sendType = 0;
    let debugMessage;
    if (CourseExited == 0) {
        sendType = 1;
        CourseExited = now;
        lmsURL += "/courseExit/1/exitMethod/" + exitMethod;
        debugMessage = "ENDED: Sending session ended Data via: ";
    } else {
        if (CourseExited > 0) {
            sendType = 2;
            lmsURL += "/courseExited/" + CourseExited;
            debugMessage = "ALREADY ENDED: Sending Data via: ";
        } else {
            debugMessage = "Sending Data via: ";
        }
    }
    lmsURL += getOverrides() + '/network/CLS-LMS-UpdateCMI';
    debugFrame.write(debugMessage + lmsURL);

    if (sendType == 1) {
        debugFrame.write("Sent session ended Data ~ " + now);
    } else if (sendType == 2) {
        debugFrame.write("Sent session already ended Data ~ " + now);
    } else {
        debugFrame.write("Sent Data ~ " + now);
    }
}

function sendDataToLMSAndRedirect(isFallbackCall) {
// called by: LMS Finish, preview complete, exitSCO, popup closed poll
    let now = Date.now();
    debugFrame.write("ENDED: sendDataToLMSAndRedirect (Send session ended Data) called ~ " + now);
    doExit = true;

    showExitWaitMessage();

    if (doNotSave) {
        debugFrame.write("ENDED: redirecting (Not sending session ended Data)");
        redirectToLMS();
        return;
    } else if (isFallbackCall == true && dataSent == true && exitingSCO == false) {
        debugFrame.write("ENDED: redirecting (Not sending session ended Data because it has already been sent)");
        redirectToLMS();
        return;
    } else {
        if (dataURL) {
            debugFrame.write("ENDED: Sending preview ended Data via fetch: " + dataURL);

        } else {
            if (CourseExited >= 0) {
                debugFrame.write("ENDED: session ended redirect already sent, redirecting");
                redirectToLMS();
                return;
            } else if (isCALM && UsePostMessageToCallingLMS) {
                debugFrame.write("ENDED: sending session ended redirect");
                CourseExited = 0;
// DO NOT EXIT!
//                sendDataToLMS('co', 'x');
                sendDataToLMS('co');
                if (CourseExited > 0) {
                    debugFrame.write("ENDED: session ended redirect sent, redirecting");
                    redirectToLMS();
                    return;
                }
                dataSent = true;
            }

            CourseExited = now;
            let updateCalmParam = '0';
            if (realTimeUpdatesToLMS != "") {
                updateCalmParam = realTimeUpdatesToLMS;
            }
            exitDataURL = 'https:' + dataURLPrefix + "/" + savePath + "/historyID/" + historyID + "/updateKey/" + updateKey +
                "/" + calmParam + "/updateCalm/" + updateCalmParam + "/siteKey/" + siteKeyParam +
                "/isRedirect/1/courseExit/1/exitMethod/" + exitMethod + "/sentAt/" + CourseExited +
                getOverrides() + '/network/CLS-LMS-SaveFinalCMI';

            debugFrame.write("ENDED: Sending session ended redirect Data via fetch: " + exitDataURL);
        }
    }
}

function redirectToLMS(force) {
    force = (force === undefined) ? false : force;
    debugFrame.write("REDIRECT: redirectToLMS called.");
    if (!RedirectingToLMS || force) {
        if (force) {
            if (noForceRedirect) {
                debugFrame.write("REDIRECT: force redirectToLMS overridden by noForceRedirect.");
                return;
            }
            debugFrame.write("REDIRECT: force redirectToLMS.");
        }
        RedirectingToLMS = true;
        doRedirectToLMS();
    } else {
        debugFrame.write("REDIRECT: already redirecting to LMS.");
    }
}

function doRedirectToLMS() {
    debugFrame.write("REDIRECT: doRedirectToLMS called.");

    if (getUrlParam('course_holder') == "popup") {
// close the popup window if opened from within this script, otherwise leave that up to the parent system
        try {
            courseWindow.close();
        } catch (err) {
// do nothing, course probably just closed the window internally
        }
    }

    let retURL = getUrlParam('returnURL');
    if (retURL) {
        let returnURL = $.getProtocolAwareUrl(urldecode(retURL));
        if (getUrlParam('returnHTTP')) {
            returnURL = 'http:' + returnURL;
        }
        if (calledFrom == 'lms') {
            debugFrame.write("REDIRECT: Posting reload instruction to LMS");
            parent.postMessage("learning-exited", location.protocol + returnURL.substring(0, returnURL.indexOf('/', 2)));
        } else {
            debugFrame.write("REDIRECT: Redirecting to: " + returnURL);
            location.href = returnURL;
            debugFrame.write("REDIRECT: Redirected to: " + returnURL);
        }
    } else {
        debugFrame.write("REDIRECT: No returnURL specified!");
    }
}

function abstractApiObj() {

    var scormError = "0";

    this.LMSInitialize = function () {
        debugFrame.write("LMS Initialize called");
        if (scormData) {
            CourseRunning = true;
            return "true";
        } else {
            return "false";
        }
    }

    this.LMSFinish = function () {

        if (CourseRunning) {
            debugFrame.write("LMS Finish called.");
            CourseRunning = false;
        } else {
            debugFrame.write("LMS Finish called when course not running.");
        }

        if (debugFrame.isDebugFrameVisible()) {
            debugFrame.detach();
        }

        if (doNotSave || dataURL) {
            redirectToLMS();
        } else {
            sendDataToLMSAndRedirect(false);
        }

        return "true";
    }

    this.LMSSetValue = function (name, value) {

        var objectiveNo, objectExists;

        if (name.substr(0, 15) == 'cmi.objectives.') {
// Supports up to 3 digits of objective ID - change to 14,5 to support 4 digits
            objectiveNo = name.substr(14, 4).replace(/[a-zA-Z.]/g, '');
//debugFrame.write("obno=" + objectiveNo);

            objectExists = false;

//Check to see if the objective exists first
            eval("if (scormData.cmi.objectives.ob" + objectiveNo + "){objectExists = true}else{objectExists = false}");

//if the objective doesnt exist then create it and up the counter
            if (!objectExists) {
                debugFrame.write("Adding Objective: " + objectiveNo);
                eval("scormData.cmi.objectives.ob" + objectiveNo + " = {id:\"\",status:\"incomplete\",score:{min:0,max:100,raw:0}};");

                scormData.cmi.objectives._count++;
                debugFrame.write("New Objective Count: " + scormData.cmi.objectives._count);
            }

            name = name.replace('.objectives.', '.objectives.ob');
        }

        if (doNotSave) {
            try {
                debugFrame.write("LMSSetValue Call: '" + name + "' = '" + value + "' (not sending to LMS)");
            } catch (err) {
                debugFrame.write("LMSSetValue Call fail (also not sending to LMS)");
            }
            return "true";
        }

        debugFrame.write("LMSSetValue Call: '" + name + "'");

        try {
            debugFrame.write("Set: '" + value + "'");
            debugFrame.write("scormData." + name + " = '" + js_string_encode(value) + "';");
            if (name == 'cmi.suspend_data') {
                setCmiSuspendData(value);
            } else {
                setCmiData(name, value);
            }
        } catch (err) {
            debugFrame.write("Exception - " + err.message);
            return "false";
        }

        let item = '';
        let val = null;
        switch (name) {
            case 'cmi.core.lesson_status':
                item = 'ls';
                val = getLessonStatusVal(value);
                break;
            case 'cmi.core.exit':
                val = getExitVal(value);
                break;
            case 'cmi.core.score.raw':
                item = 'sc';
                break;
            case 'cmi.core.score.min':
                item = 'sm';
                break;
            case 'cmi.core.score.max':
                item = 'sx';
                break;
            case 'cmi.core.session_time':
                item = 'st';
                break;
            case 'cmi.core.lesson_location':
                item = 'll';
                break;
            case 'cmi.suspend_data':
                item = 'sd';
                break;
            default:
// e.g. 'cmi.objectives.*'
        }

        if (item) {
            if (val === null) {
                val = value;
            }
            sendDataToLMS(item, val);
        }

        return "true";
    }

    this.LMSGetValue = function (name) {
        if (name.substr(0, 15) == 'cmi.objectives.' && name.substr(0, 16) != 'cmi.objectives._') {
            name = name.replace('.objectives.', '.objectives.ob');
        }
        debugFrame.write("LMSGetValue Request: " + name);
        let value = findValue(scormData, name);

        if (value === undefined) {
            value = "";
            scormError = "401";
        }

        if (name == 'cmi.suspend_data') {
            value = Base64_string_decode(value);
        }

        debugFrame.write("Returned: '" + value + "'");
        return value;
    }

    this.LMSGetDiagnostic = function () {
        return "";
    }

    this.LMSGetLastError = function () {
        return scormError;
    }

    this.LMSGetErrorString = function (errCode) {
        return "";
    }

    this.LMSCommit = function () {
        if (CourseRunning) {
            if (doNotSave) {
                debugFrame.write("LMS Commit called (but not sending data to LMS)");
            } else {
                debugFrame.write("LMS Commit called.");
                let doIt = false;
                if (isCALM) {
                    if (UsePostMessageToCallingLMS) {
                        doIt = true;
                        if (realTimeUpdatesToLMS == "") {
                            debugFrame.write("Updating LMS and calling LMS because PostMessage is enabled and RealTime is not enabled.");
                        } else {
                            debugFrame.write("Updating calling LMS because PostMessage is enabled, not updating LMS because RealTime is enabled (commit is done during update).");
                        }
                    } else {
                        if (realTimeUpdatesToLMS == "") {
                            doIt = true;
                            debugFrame.write("Updating LMS and calling LMS because both PostMessage and RealTime are not enabled.");
                        } else {
                            debugFrame.write("Not updating LMS or calling LMS because PostMessage is not enabled but RealTime is enabled (commit is done during update).");
                        }
                    }
                } else {
                    if (realTimeUpdatesToLMS == "") {
                        debugFrame.write("Updating LMS.");
                        doIt = true;
                    } else {
                        debugFrame.write("(Not updating LMS because RealTime is enabled (commit is done during Update)");
                    }
                }
                if (doIt) {
                    sendDataToLMS('co');
                }
            }
            return "true";
        } else {
            debugFrame.write("LMS Commit called When Course Not Running.");
            return "false";
        }
    }
}

function getLessonStatusVal(value) {
    let val;
    switch (value) {
        case 'passed':
            val = 'p';
            break;
        case 'completed':
            val = 'c';
            break;
        case 'failed':
            val = 'f';
            break;
        case 'incomplete':
            val = 'i';
            break;
        case 'browsed':
            val = 'b';
            break;
        case 'not attempted':
            val = 'n';
            break;
        default:
            val = 'unsupported lesson_status!';
    }
    return val;
}

function getExitVal(value) {
    let val;
    switch (value) {
        case 'time-out':
            val = 't';
            break;
        case 'suspend':
            val = 's';
            break;
        case 'logout':
            val = 'l';
            break;
        case '':
            val = '-';
            break;
        default:
            val = 'Unsupported Exit Value!';
    }
    return val;
}

function exitSCO(ourExitButton) {
    debugFrame.write("*** EXITING (exitSCO) ***");
    if (ourExitButton) {
        debugFrame.write("exitSCO called via our exit button.");
        exitMethod = "ours";
    } else {
        debugFrame.write("exitSCO called.");
        exitMethod = "not-ours";
    }
    if (exitingSCO) {
        debugFrame.write("exitSCO called again (so not doing anything this time).");
// if CALM exit is hanging try this instead...
// debugFrame.write("exitSCO called again, redirecting.");
// redirectToLMS();
    } else {
        debugFrame.write("doing exitSCO.");
        exitingSCO = true;

        CourseRunning = false;
        if (doNotSave) {
            redirectToLMS();
        } else {
            sendDataToLMSAndRedirect(!ourExitButton);
        }

        removeContent();
        $("#csContentFrame").remove(); // this is equivalent to the user closing the course using the x and closing the window
        showExitWaitMessage();
        if (getUrlParam('course_holder') == "popup") {
// close the popup window if opened from within this script, otherwise leave that up to the parent system
            try {
                courseWindow.close();
            } catch (err) {
// do nothing, user probably closed the window
            }
        }
    }
}

function debugFrameHandler() {
    var frame = $("#csDebugFrame")[0].contentWindow.document;

    let debugStyle = '<style type="text/css">.index{color:orchid;} .when{color:lightskyblue;white-space:nowrap;float:left;} .what{margin-left:10px;float:left;} .flat{margin-top:0;margin-bottom:0;} .hid{display:none;}</style>';
    $("body", frame)
        .css("border-top", "1px solid #333")
        .append(debugStyle)
        .append("<div id=\"debugMenu\" style=\"height:20px;width:100%;background:#ccc;\"><a href=\"javascript:parent.debugFrame.detach();\">Detach Debug Window</a>&nbsp;<a href=\"javascript:parent.debugFrame.displayCmi();\">Display CMI Data</a></div>");

    $("a", frame)
        .css("font-family", "Arial, Helvetica, sans-serif")
        .css("margin-right", 10)
        .css("text-decoration", "none")
        .css("color", "#333")
        .hover(
            function () {
                $(this).css("color", "#666")
            },
            function () {
                $(this).css("color", "#333")
            }
        );
    $("body", frame).append("<div id=\"debugOutput\" style=\"padding-left:2px;overflow:auto;width:100%;height:179px;\"></div>");

    var debugDetached = false;
    var detachedDebugWindow;

    this.write = function (outputString, minimised, maximised) {
        minimised = (minimised === undefined) ? '' : minimised;
        maximised = (maximised === undefined) ? false : maximised;
        if (outputString) {
            let debugData;
            if (minimised) {
                let displayOff = ' hid';
                let displayOn = '';
                if (maximised) {
                    displayOff = '';
                    displayOn = ' hid';
                }
                debugData = '<pre id="data' + debugHandle + 't" class="flat' + displayOn + '"><a href="javascript:;" onclick="javascript:document.getElementById(\'data' +
                    debugHandle + 't\').classList.toggle(\'hid\');document.getElementById(\'data' + debugHandle + 'c\').classList.toggle(\'hid\')">' +
                    minimised + '</a>...</pre><pre id="data' + debugHandle + 'c" class="flat' + displayOff + '"><a href="javascript:;" onclick="javascript:document.getElementById(\'data' +
                    debugHandle + 't\').classList.toggle(\'hid\');document.getElementById(\'data' + debugHandle + 'c\').classList.toggle(\'hid\')">' + minimised + '</a>: ' +
                    outputString + ' <a href="javascript:;" onclick="javascript:document.getElementById(\'data' + debugHandle + 't\').classList.toggle(\'hid\');document.getElementById(\'data' +
                    debugHandle + 'c\').classList.toggle(\'hid\')">(hide)</a></pre>';
                debugHandle++;
            } else {
                debugData = '<pre class=\"flat\">' + outputString + '</pre>';
            }
            htmlOutputString = "<div style=\"clear:both;\"><pre class=\"flat when\"><span class=\"index\">" + debugIndex++ + ")</span> " + new Date().toUTCString() + "</pre><div class=\"what\">" + debugData + "</div></div>";

            if (debugDetached == false) {
                $("#debugOutput", frame).append(htmlOutputString);
            } else {
                try {
                    $("#debugOutput", detachedDebugWindow.document.body).append(htmlOutputString);
                } catch (err) {
// do nothing - user probably just closed window
                }
            }
        }
    }

    this.showHide = function () {

        if (this.isDebugFrameVisible())
            $('#csDebugFrame').css("height", 0);
        else {
            if (debugDetached) {
                $('#csDebugFrame').css("height", 22);
            } else {
                $('#csDebugFrame').css("height", 200);
            }

            $('#csDebugFrame').css("top", $(window).height() - ($('#csDebugFrame').height() + $('#csContentMenuFrame').height()));
        }

        setFrameHeights();
    }

    this.isDebugFrameVisible = function () {
        if ($('#csDebugFrame').height() > 0)
            return true;
        else
            return false;
    }

    this.displayCmi = function () {
        this.write("CMI Data: " + JSON.stringify(scormData, null, 4));
    }

    this.detach = function () {
        if (debugDetached == false) {

            detachedDebugWindow = window.open("", "_blank");

            if (!detachedDebugWindow) {
                sweetalert("error", "Error", "Unable to detach debug window - popup blocked.");
            } else {

                debugDetached = true;

                $('#csDebugFrame').css("height", "22") // reduce height of the old debug frame as it only needs to hold buttons when the output is detached.
                    .css("top", $(window).height() - ($('#csDebugFrame').height() + $('#csContentMenuFrame').height()));

                setFrameHeights();

                let debugOutput = $("#debugOutput", frame);
//debugOutput.clone();
                debugOutput.detach();

                detachedDebugWindow.document.open();
                detachedDebugWindow.document.close();

                $(detachedDebugWindow.document.body)
                    .append(debugStyle)
                    .append("<div id=\"debugOutput\"></div>")
                    .find('div#debugOutput')
                    .append(debugOutput.html());

                this.write("Debug Window Detached Successfully!\n");

                this.showHide();

            }
        }
    }
}

function setCmiSuspendData(value) {
    eval("scormData.cmi.suspend_data = '" + Base64_string_encode(value) + "';");
}

function setCmiData(name, value) {
    eval("scormData." + name + " = '" + js_string_encode(value) + "';");
}

function getOverrides() {
    let params = '';
    if ((lsOverride > 0 || srOverride > 0 || llOverride > 0 || sdOverride > 0)
        && (lsOverride < 99 || srOverride < 99 || llOverride < 99 || sdOverride < 99)) {
        params += '/lsover/' + lsOverride + '/srover/' + srOverride + '/llover/' + llOverride + '/sdover/' + sdOverride;
        lsOverride = srOverride = llOverride = sdOverride = 99;
    }
    return params;
}

$(document).ready(function () {
    console.log('ready test')
    let showDebugInfo = true;
    if (true) {

        tutorialURL = $.getProtocolAwareUrl(urldecode(getUrlParam('tutorialURL')));
        windowTitle = urldecode(getUrlParam("windowTitle"));
        if (doesUrlParamExist('platformStatusSep')) {
            platformStatusSeparator = getUrlParam('platformStatusSep');
        }
        debugFrame = new debugFrameHandler();

        let entry, enrollID, courseViewID, uID;
        let gotData = true;
        let entryOverride = false;
        let lessonStatusOverride = false;
        let lessonStatus = 'no';
        let calm = '';
        let urlEntryParam = '';
        let urlLessonStatusParam = '';
        let userID = getUrlParam('userID');
// let tutorialID = getUrlParam('tutorialID');
        let tutorialID = false;

        if (tutorialID) {

            updateKey = getUrlParam('updateKey');
            enrollID = getUrlParam('enrollID');
            courseViewID = getUrlParam('courseViewID');
            uID = getUrlParam('uID');

            entryOverride = doesUrlParamExist('entry');
            if (entryOverride) {
                entry = getUrlParam('entry');
                if (entry == 0) {
                    entry = '';
                }
            }

            lessonStatusOverride = doesUrlParamExist('lessonStatus');
            if (lessonStatusOverride) {
                lessonStatus = getUrlParam('lessonStatus');
            }

            dataURLPrefix = parent.getProtocolAwareUrl(urldecode(getUrlParam('dataURLPrefix')));

            if (doesUrlParamExist('hideDebug')) {
                let hideDebug = getUrlParam('hideDebug');
                if (hideDebug != '0' && hideDebug != 'false') {
                    debugStyle = 'display:none;';
                }
            }

            if (doesUrlParamExist('noExitButton')) {
                if (getUrlParam('noExitButton')) {
                    noExitButton = true;
                }
            }

            if (doesUrlParamExist('noForceRedirect')) {
                if (getUrlParam('noForceRedirect')) {
                    noForceRedirect = true;
                }
            }

            if (doesUrlParamExist('calm')) {
                calm = getUrlParam('calm');
                if (calm) {
                    isCALM = true;
                    calmParam = 'calm/1';
                }
            } else {
                calm = 'n/a';
            }

            if (doesUrlParamExist('unloadExitSCO')) {
                if (getUrlParam('unloadExitSCO') == 0) {
                    UnloadExitSCO = false;
                }
            }

            if (doesUrlParamExist('leaveSiteWarning')) {
                if (getUrlParam('leaveSiteWarning') == 0) {
                    LeaveSiteWarning = false;
                }
            }

            if (doesUrlParamExist('postMessage')) {
                if (getUrlParam('postMessage') == 0) {
                    UsePostMessageToCallingLMS = false;
                }
            }

            if (doesUrlParamExist('mycoursesFail')) {
                mycoursesFailParam = '/' + getUrlParam('mycoursesFail');
            }

        } else {

// is admin preview

            gotData = true;
            showDebugInfo = false;
            calm = 'no';
            dataURL = $.getProtocolAwareUrl(urldecode(getUrlParam('dataURL')));
            dataURLPrefix = $.getProtocolAwareUrl(urldecode(getUrlParam('dataURLPrefix')));
            let launchData = urldecode(getUrlParam('launchData'));
            if (typeof launchData === 'undefined') {
                launchData = "";
            }
            let studentId = "admin" + platformStatusSeparator + "preview";
            scormData = {
                "cmi": {
                    "core": {
                        "_children": "student_id,student_name,lesson_location,credit,lesson_status,entry,lesson_mode,total_time,exit,session_time,score",
                        "children": "student_id,student_name,lesson_location,credit,lesson_status,entry,lesson_mode,total_time,exit,session_time,score",
                        "student_id": studentId,
                        "student_name": "Tester, Admin",
                        "lesson_location": "",
                        "credit": "credit",
                        "lesson_status": "not attempted",
                        "entry": "ab-initio",
                        "lesson_mode": "normal",
                        "score": {
                            "children": "min,max,raw",
                            "_children": "min,max,raw",
                            "min": 0,
                            "max": 100,
                            "raw": ""
                        },
                        "total_time": "0000:00:00.00",
                        "exit": "suspend",
                        "session_time": ""
                    },
                    "suspend_data": "",
                    "launch_data": launchData,
                    "objectives": {"_count": 0, "_children": "id,score,status"}
                }
            };
        }

        debugFrame.write("SCORM Player " + scormPlayerVersion);

        if (doesUrlParamExist('updateFrequencyCALM')) {
            realTimeUpdatesToLMS = getUrlParam('updateFrequencyCALM');
            if (realTimeUpdatesToLMS != "") {
                debugFrame.write("Update setting is " + realTimeUpdatesToLMS);
            } else {
                debugFrame.write("Update setting empty");
            }
        } else {
            debugFrame.write("Update setting not specified");
        }

        if (isCALM) {
            debugFrame.write("CALM: yes");
            getSiteKeyFromReturnURL();
        } else {
            debugFrame.write("CALM: " + calm);
        }

        if (getUrlParam('lms')) {
            calledFrom = 'lms';
        } else if (getUrlParam('admin')) {
            calledFrom = 'admin';
        } else if (getUrlParam('api')) {
            calledFrom = 'api';
        } else if (getUrlParam('calm')) {
            calledFrom = 'calm';
        } else if (getUrlParam('totara')) {
            calledFrom = 'totara';
        }
        if (calledFrom) {
            if (calledFrom != 'calm') {
                debugFrame.write("Launch method is " + calledFrom);
            }
        } else {
            debugFrame.write("Launch method not specified");
        }

        let tokenParam = '';
        if (showDebugInfo) {

            debugFrame.write("tutorialID: " + tutorialID);
            debugFrame.write("enrollID: " + enrollID);

            if (userID) {
                debugFrame.write("userID: " + userID);
            }

            if (courseViewID) {
                debugFrame.write("courseViewID: " + courseViewID);
            }

            if (entryOverride) {
                if (entry) {
                    debugFrame.write("entry from calling LMS: " + entry);
                } else {
                    debugFrame.write("entry from calling LMS: (empty)");
                }
                urlEntryParam = '/entry/' + entry;
            }

            if (lessonStatusOverride) {
                if (lessonStatus == 'no') {
                    debugFrame.write("lesson_status from calling LMS is empty - will use our LMS value");
                } else if (lessonStatus == '') {
                    debugFrame.write("lesson_status from calling LMS is missing - will use our LMS value");
                    lessonStatus = 'no';
                } else {
                    debugFrame.write("lesson_status from calling LMS: " + urldecode(lessonStatus));
                }
                urlLessonStatusParam = '/lessonStatus/' + lessonStatus;
            } else if (lessonStatus == '') {
                lessonStatus = 'no';
            }

            if (urlEntryParam + urlLessonStatusParam != '') {
                tokenParam = '/token/' + getUrlParam('token');
            }

            if (UnloadExitSCO) {
                debugFrame.write("UnloadExitSCO is enabled");
            } else {
                debugFrame.write("UnloadExitSCO is disabled");
            }

            if (LeaveSiteWarning) {
                debugFrame.write("LeaveSiteWarning is enabled");
            } else {
                debugFrame.write("LeaveSiteWarning is disabled");
            }

            if (UsePostMessageToCallingLMS) {
                debugFrame.write("PostMessageToLaunchFile is enabled");
            } else {
                debugFrame.write("PostMessageToLaunchFile is disabled");
            }

            debugFrame.write("dataURLPrefix: " + dataURLPrefix);
        }

        debugFrame.write("tutorialURL: " + tutorialURL);

        if (doesUrlParamExist('heightAdjust')) {
            heightAdjust = parseInt(getUrlParam('heightAdjust'));
            debugFrame.write("adjusting content height: " + heightAdjust);
        }

        if (getUrlParam('debug') == 'true') {
            debugFrame.showHide();
        }

        initConnect();

        postToCallingLMS('GetExtraValues', '', '', Date.now());

        API = new abstractApiObj();

        if (gotData) {
            $(document).ready(function (e) {
                //playCourse(true);
            });
        } else {

            let endpoint, historyName;
            endpointParams = '/tutorialID/' + tutorialID + '/player/' + scormPlayerVersion + '/' + calmParam + '/siteKey/' + siteKeyParam;
            if (updateKey) {
                if (enrollID) {
                    endpointParams = 'enrollID/' + enrollID + endpointParams;
                    endpoint = '/getScormJsonData/' + endpointParams + urlEntryParam + urlLessonStatusParam + tokenParam;
                    historyName = 'historyID';
                    savePath = 'storeScormFormData';
                } else if (courseViewID && uID) {
                    endpointParams = 'courseViewID/' + courseViewID + '/uID/' + uID + endpointParams;
                    endpoint = '/getScormPreviewJsonData/' + endpointParams;
                    historyName = 'previewHistoryID';
                    savePath = 'storeScormPreviewFormData';
                    isPreview = true;
                } else {
                    $('#csContentFrame').remove();
                    mycoursesFail = true;
                    sweetalertRedirectOK('error', 'Error', 'Unable to play course', urldecode(getUrlParam('returnURL')), '#d33');
                    return;
                }
            } else if (userID && enrollID) {
                endpoint = '/getScormJsonData/enrollID/' + enrollID + '/userID/' + userID + '/token/' + getUrlParam('token') + endpointParams;
                //doNotSave = true;
                updateKey = 0;
            }

            if (!endpoint) {
                $('#csContentFrame').remove();
                mycoursesFail = true;
                sweetalertRedirectOK('error', 'Error', 'Unable to launch course', urldecode(getUrlParam('returnURL')), '#d33');
                return;
            }
        }

    } else {

        if (opener && opener.API) {

            isPopup = true;
            API = opener.API;
            debugFrame = opener.debugFrame;
            dataURL = opener.dataURL;
            dataURLPrefix = opener.dataURLPrefix;
            endpointParams = opener.endpointParams;
            updateKey = opener.updateKey;
            tutorialURL = opener.tutorialURL;
            doNotSave = opener.doNotSave;
            noForceRedirect = opener.noForceRedirect;
            calledFrom = parent.calledFrom;
            platformStatusSeparator = parent.platformStatusSeparator;
            mycoursesFailParam = opener.mycoursesFailParam;
            windowTitle = opener.windowTitle;
            document.title = "Course Source LMS - " + windowTitle;

            if (popupOpenedAndOnScreen() && runStatusTasks(opener.status, opener)) {
                //playCourse(true)
            }

        } else {
            document.write('<p style="font-family: Tahoma, Arial, sans-serif; font-size: 1em; color: darkred; margin: 2em;">The Course-Source SCORM Player has been unable to run your course.</p>')
        }

    }

    if (dataURLPrefix) {
        $.receiveMessage(function (e) {
            try {
                let data = JSON.parse(e.data);
                processResponse(data);
            } catch (err) {}
        }, $.getHostnameFromUrl(dataURLPrefix));
    }

})

function initConnect() {
    if (connect < connected) {
        let now = Date.now();
        debugFrame.write("trying to connect to launch ~ " + now);
        postToCallingLMS('connect', '', '', now);
        connect++;
        setTimeout('initConnect();', 500);
    } else if (connect > connected) {
        debugFrame.write("Connection established");
    }
}

function processResponse(response) {

    if (response.status == "launch") {

        debugFrame.write("Message received from calling LMS: " + response.msg);

    } else if (response.status == "connect") {

        debugFrame.write("Connection established - " + response.msg);
        connect = connected + 1;
        if (!!lsFix) {
            debugFrame.write("! lesson_status mismatch - posting '" + lsFix + "' to calling LMS");
            sendDataToLMS('ls', lsFix, true);
            lsFix = '';
        }

        if (waitingForData) {
            postToCallingLMS('GetExtraValues', '', '', Date.now());
            waitingForData = false;
        } else {
            playCourse(true);
        }

    } else if (response.status == "confirmed") {

        debugFrame.write("Confirmation received from calling LMS: " + response.msg);

    } else if (response.status == "cmi") {

        debugFrame.write("Extra values received from calling LMS ~ " + response.stamp);
        clearTimeout(getCalmValues);
        processCmiData(response.cmi);

    } else if (response.status == "success") {

        if (dataURL) {
            debugFrame.write("ENDED: preview data stored");
            redirectToLMS(true);
            return;
        }

        let receivedStamp = response.sentAtReturned;
        if (!receivedStamp) {
            receivedStamp = '(no timestamp)'
        }

        if (response.redirect == "YES") {

            debugFrame.write("RETURN: Session ended Data sent to LMS Successfully ~ " + receivedStamp);

            clearInterval(updateKeyCheckInterval);

            if (isCALM) {
                debugFrame.write("(one of these need to be Not Empty to send data back to calling LMS...)");
                debugFrame.write("(launchURL = '" + response.launchURL + "')");
                debugFrame.write("(updateURL = '" + response.updateURL + "')");

                let isNewStampText = ' (received stamp)';
                if (receivedStamp == '(no timestamp)') {
// this should never happen, it's here just in case
                    receivedStamp = Date.now();
                    isNewStampText = ' (new timestamp)';
                }

                if (exitPostedToCallingLMS) {
                    debugFrame.write("ENDED: Not sending session ended Data back to calling LMS as it's already been posted ~ " + receivedStamp + isNewStampText);
// !!! this LaunchURL isn't being used and it should be the same as the launchURL we've already got from the first data fetch at launch...
                } else if (response.launchURL != "") {
                    if (UsePostMessageToCallingLMS) {
                        debugFrame.write("ENDED: Posting session ended Data back to calling LMS ~ " + receivedStamp + isNewStampText);
                        postToCallingLMS('co', '', '', 999, true);
                    }
// unnecessary?... (maybe use an else instead)
// also try to send back the exit data the legacy way in case the postMessage method above doesn't work
                    debugFrame.write("ENDED: Sending session ended Data back to calling LMS via return.html ~ " + receivedStamp + isNewStampText);
                    updateCallingLMS(response.updateURL, receivedStamp);
                } else {
                    debugFrame.write("ENDED: Not sending session ended Data back to calling LMS ~ " + receivedStamp + isNewStampText);
                }

                redirectToLMS(false);

            } else {
                redirectToLMS(true);
            }

        } else {

            debugFrame.write("Update Data Returned to LMS Successfully ~ " + receivedStamp);

            if (isCALM) {
                let isNewStampText = ' (received stamp)';
                if (receivedStamp == '(no timestamp)') {
// this should never happen, it's here just in case
                    receivedStamp = Date.now();
                    isNewStampText = ' (new timestamp)';
                }

                if (UsePostMessageToCallingLMS) {
                    debugFrame.write("Not sending status, score & time back to calling LMS (because using postMessage)");
                } else if (response.updateURL == "") {
                    debugFrame.write("Not sending status, score & time back to calling LMS (because response updateURL is empty) ~ " + receivedStamp + isNewStampText);
                } else {
                    debugFrame.write("Sending status, score & time back to calling LMS ~ " + receivedStamp + isNewStampText);
                    updateCallingLMS(response.updateURL, receivedStamp);
                }
            }

            debugFrame.write("(checking for session ended param)");
            if (response.exit) {
                debugFrame.write("Session ended param received from LMS ~ " + receivedStamp);
                redirectToLMS();
            } else if (isPreview && doExit) {
                debugFrame.write("No session ended param received from LMS but exiting preview anyway ~ " + receivedStamp);
                redirectToLMS();
            } else {
                debugFrame.write("No session ended param received from LMS ~ " + receivedStamp);
            }

        }

    } else {
        try {
            if (response.message == "Bad Update Key") {
                debugFrame.write("Failed to update Data because of Bad Update Key!");

// clear both tracking methods so API not attempt to send data back with bad update key
                sendDataToLMS = function () {
                };
                sendDataToLMSAndRedirect = function () {
                };

// prevent warning message that session will not be tracked
                CourseRunning = false;

                displayUpdateKeyFailureDialog();
            } else if (typeof response.message === 'undefined') {
                console.log('CLS SCORM Player ignoring unsupported data...');
                console.log(response);
            } else {
                debugFrame.write("ERROR: Data update error - " + response.message);
                sweetalert("error", "Error", response.message);
            }
        } catch (err) {
            debugFrame.write("ERROR: Data update error!");
            sweetalert("error", "Error", "An unknown error has occurred.\nYour progress may not have been saved.\nPlease exit the course and try again.");
        }
    }

}

function playCourseWithCalmValues() {
    if (UsePostMessageToCallingLMS) {
        let now = Date.now();
        debugFrame.write("Getting extra values from calling LMS ~ " + now);
        getCalmValues = setTimeout('getCalmValuesTimeout(' + now + ');', 3000);
        waitingForData = true;
    } else {
        debugFrame.write("BYPASS! ERROR: CALM is not using postMessage so unable to get extra values from calling LMS! Continuing with our values.");
        //playCourse(true);
    }
}

function getCalmValuesTimeout(stamp) {
    debugFrame.write("BYPASS! ERROR: Failed to get extra values from calling LMS! Continuing with our values ~ " + stamp);
    //playCourse(true);
}

function processCmiData(data) {
    let json = '*** ERROR: process extra BYPASS values FAILED! ***';
    try {
        json = Base64.decode(data);
        let cmi = JSON.parse(json);
        if (cmi.ls == '') {
            if (scormData.cmi.core.lesson_status == '') {
                debugFrame.write("BYPASS! our lesson_location being overridden: (EMPTY!).");
                lsOverride = 1;
            } else {
                debugFrame.write("BYPASS! our lesson_status being overridden: '" + scormData.cmi.core.lesson_location + "'.");
                lsOverride = 2;
            }
            debugFrame.write("BYPASS! lesson_status received from calling LMS is EMPTY - using default 'not attempted'.");
            setCmiData('cmi.core.lesson_status', 'not attempted');
        } else {
            let ls = Base64.decode(cmi.ls);
            if (ls == scormData.cmi.core.lesson_status) {
                debugFrame.write("BYPASS! (lesson_status received from calling LMS is the same as ours)");
                lsOverride = 3;
            } else {
                debugFrame.write("BYPASS! our lesson_status being overridden: '" + scormData.cmi.core.lesson_location + "'.");
                debugFrame.write("lBYPASS! esson_status received from calling LMS: '" + ls + "'.");
                setCmiData('cmi.core.lesson_status', ls);
                lsOverride = 4;
            }
        }
        if (cmi.ll == '') {
            if (scormData.cmi.core.lesson_location == '') {
                debugFrame.write("BYPASS! (lesson_location received from calling LMS is the same as ours - empty)");
                llOverride = 1;
            } else {
                debugFrame.write("BYPASS! our lesson_location being overridden: '" + scormData.cmi.core.lesson_location + "'.");
                debugFrame.write("BYPASS! lesson_location received from calling LMS: (empty).");
                llOverride = 2;
            }
            setCmiData('cmi.core.lesson_location', '');
        } else {
            let ll = Base64.decode(cmi.ll);
            if (ll == scormData.cmi.core.lesson_location) {
                debugFrame.write("BYPASS! (lesson_location received from calling LMS is the same as ours)");
                llOverride = 3;
            } else {
                debugFrame.write("BYPASS! our lesson_location being overridden: '" + scormData.cmi.core.lesson_location + "'.");
                debugFrame.write("BYPASS! lesson_location received from calling LMS: '" + ll + "'.");
                setCmiData('cmi.core.lesson_location', ll);
                llOverride = 4;
            }
        }
        if (cmi.sd == '') {
            if (scormData.cmi.suspend_data == '') {
                debugFrame.write("BYPASS! (suspend_data received from calling LMS is the same as ours - empty)");
                sdOverride = 1;
            } else {
                debugFrame.write("BYPASS! our suspend_data being overridden: '" + scormData.cmi.suspend_data + "'.");
                debugFrame.write("BYPASS! suspend_data received from calling LMS: (empty).");
                sdOverride = 2;
            }
            setCmiSuspendData('');
        } else {
            if (cmi.sd == scormData.cmi.suspend_data) {
                debugFrame.write("BYPASS! (suspend_data received from calling LMS is the same as ours)");
                sdOverride = 3;
            } else {
                debugFrame.write("BYPASS! our suspend_data being overridden: '" + scormData.cmi.suspend_data + "'.");
                debugFrame.write("BYPASS! suspend_data received from calling LMS: '" + cmi.sd + "'.");
                setCmiSuspendData(Base64.decode(cmi.sd));
                sdOverride = 4;
            }
        }
// let sch = 'raw'; // or 'cmi.core.score.raw' ?
        if (cmi.sr == '') {
            if (scormData.cmi.core.score.raw == '') {
                debugFrame.write("BYPASS! (raw score received from calling LMS is the same as ours - empty)");
                srOverride = 1;
            } else {
                debugFrame.write("BYPASS! our raw score being overridden: '" + scormData.cmi.core.score.raw + "'.");
                debugFrame.write("BYPASS! score.raw received from calling LMS is empty.");
                srOverride = 2;
            }
            setCmiData('cmi.core.score.raw', '0');
        } else {
            let sr = Base64.decode(cmi.sr);
            if (sr == scormData.cmi.core.score.raw) {
                debugFrame.write("BYPASS! (raw score received from calling LMS is the same as ours)");
                srOverride = 3;
            } else {
                debugFrame.write("BYPASS! our raw score being overridden: '" + scormData.cmi.core.score.raw + "'.");
                debugFrame.write("BYPASS! raw score received from calling LMS: '" + sr + "'.");
                setCmiData('cmi.core.score.raw', sr);
                srOverride = 4;
            }
        }
        if (cmi.si == '') {
            debugFrame.write("BYPASS! setting min score to empty");
            setCmiData('cmi.core.score.min', '');
        } else {
            let si = Base64.decode(cmi.si);
            if (si == scormData.cmi.core.score.min) {
                debugFrame.write("BYPASS! (min score received from calling LMS is the same as ours)");
            } else {
                debugFrame.write("BYPASS! our min score being overridden: '" + scormData.cmi.core.score.min + "'.");
                debugFrame.write("BYPASS! min score received from calling LMS: '" + si + "'.");
                setCmiData('cmi.core.score.min', si);
                srOverride += 10;
            }
// sch += ',min'; // or ', cmi.core.score.min' ?
        }
        if (cmi.sx == '') {
            debugFrame.write("BYPASS! setting max score to empty");
            setCmiData('cmi.core.score.max', '');
        } else {
            let sx = Base64.decode(cmi.sx);
            if (sx == scormData.cmi.core.score.max) {
                debugFrame.write("BYPASS! (max score received from calling LMS is the same as ours)");
            } else {
                debugFrame.write("BYPASS! our max score being overridden: '" + scormData.cmi.core.score.max + "'.");
                debugFrame.write("BYPASS! max score received from calling LMS: '" + sx + "'.");
                setCmiData('cmi.core.score.max', sx);
                srOverride += 20;
            }
// sch += ',max'; // or ', cmi.core.score.max' ?
        }
// scormData.cmi.core._children = sch;
        scormData.cmi.core.score._children = 'min,max,raw';
    } catch (err) {
        debugFrame.write('BYPASS! processed extra values: ' + json);
        debugFrame.write("BYPASS! ERROR: Decode extra values FAIL! Continuing with our values...");
    }
    //playCourse(true);
}

function playCourse(dumpCMI) {
    console.log('playCourse has run');
    dumpCMI = (dumpCMI === undefined) ? false : dumpCMI;

    let runCourse = true;

    if (dumpCMI) {
        try {
            debugFrame.write(JSON.stringify(scormData, null, 4), 'CMI', true);
        } catch (err) {
            sweetalert("error", "Compatibility Mode",
                "This website will not work if IE is in compatibility mode!\n\n" +
                "Please go to Tools, then select \"Compatibility View Settings\", \nthen remove anything ending with \"course-source.net\" from the list of sites.");
            runCourse = false;
            if (getUrlParam('returnURL')) {
                location.href = urldecode(getUrlParam('returnURL'));
            }
        }
    }

    if (runCourse) {

        if (true) {
            API = new abstractApiObj();

            if (getUrlParam('course_holder') == "popup") {
                var courseWidth = getUrlParam('NewWindowWidth');
                var courseHeight = getUrlParam('NewWindowHeight');
                var offsetLeft, offsetTop;

                if (courseWidth >= screen.width) {
                    offsetLeft = 1;
                    courseWidth = screen.width - 2;
                } else {
                    offsetLeft = (screen.width - courseWidth) / 2;
                    if (offsetLeft <= 0) {
                        offsetLeft = 1;
                    }
                }

                if (courseHeight >= (screen.height - 100)) {
                    offsetTop = 0;
                    courseHeight = screen.height - 100;
                } else {
                    offsetTop = (screen.height - courseHeight) / 2;
                    if (offsetTop <= 0) {
                        offsetTop = 1;
                    }
                }

                $("body").css("margin", "10px");

                $("<h1></h1>")
                    .css("font-size", "120%")
                    .css("font-weight", "bold")
                    .text(windowTitle)
                    .appendTo('body');

                $("<div></div>")
                    .attr("id", "messageArea")
                    .css("margin-top", "30px")
                    .css("margin-bottom", "30px")
                    .css("min-height", $(window).height() - 180)
                    .appendTo("body");

                $("<a>Click here to view the debug window.</a>")
                    .css("margin-top", "30px")
                    .css("font-size", "80%")
                    .attr("href", "#")
                    .click(function () {
                        debugFrame.showHide();
                        debugFrame.detach();
                    })
                    .appendTo("body");

                $("<hr>")
                    .css("height", "1px")
                    .css("width", "100%")
                    .css("border-width", "0px")
                    .css("color", "#2f97d3")
                    .css("background-color", "#2f97d3")
                    .appendTo("body");

                $("<p></p>")
                    .html("All rights reserved.<br/>")
                    .html("All registered and unregistered trademarks mentioned on this web site are the property of their respective owners. Content that references these trademarks is not sponsored by, endorsed by, or affiliated with the respective trademark owners.")
                    .css("color", "#000066")
                    .css("font-size", "85%")
                    .appendTo("body");

                var courseOpenedCheck = function () {
                    return !!(courseWindow && courseWindow.popupOpenedAndOnScreen());
                }

                var openCourseWindow = function (event) {

                    $("#openPopupLink").blur();

                    var popupAttemptedCount;

                    if (event) {
                        popupAttemptedCount = event.data.count;
                    } else {
                        popupAttemptedCount = 0;
                    }

                    courseWindow = window.open($.getProtocolAwareUrl(location.pathname), "CourseContent", "height=" + courseHeight + "," +
                        "width=" + courseWidth + "," +
                        "left=" + offsetLeft + "," +
                        "top=" + offsetTop + "," +
                        "resizable=yes");

                    setTimeout(function () {
                        if (courseOpenedCheck()) {
                            var closewindowInterval = setInterval(function () {
                                if (courseWindow.closed) {
                                    clearInterval(closewindowInterval);
                                    CourseRunning = false;
                                    sendDataToLMSAndRedirect(true);
                                }
                            }, 500);
                        } else {

                            if (popupAttemptedCount == 0) {
                                $("<div><span id=\"warningMessageText\">A popup blocker may have prevented the course window from opening,</span><br><br></div>")
                                    .css("border", "2px solid red")
                                    .css("padding", "10px")
                                    .attr("id", "warningMessage")
                                    .append($("<a>If you can't see the course please click here to open it.</a>")
                                        .attr("id", "openPopupLink")
                                        .attr("href", "#")
                                        .on("click", {count: 1}, openCourseWindow)
                                    )
                                    .appendTo("div#messageArea");
                            } else {
                                $("#warningMessageText")
                                    .html("<span style=\"color:red;\">Opening the popup is still being blocked!</span><br><br>Please change your popup blocker settings to select a blocking level other than high and/or add a pop-up blocker exception to allow pop-ups on content-cdn.course-source.net");
                                $("#openPopupLink").hide();
                            }

                            $("#openPopupLink").off("click");
                            $("#openPopupLink").on("click", {count: popupAttemptedCount + 1}, openCourseWindow);

                        }
                    }, 1000);

                }

                openCourseWindow(null);

            } else {

                document.title = "Course Source LMS - " + windowTitle;

                $("body").css("background-color", "#eee");
                $('#csContentFrame').attr("src", encodeURI(window.ENTRY_URL))

                let exitSize;
                let exitFrameContents = "";
                if (getUrlParam('useOverlaying') != "1") {
                    exitFrameContents += "<style type='text/css'>a{background-color:black;color:white} a:hover{background-color:green}</style>\n";
                }
                exitFrameContents += "<div style=\"width:100%;height:30px;\">\n";
                exitFrameContents += "<a style=\"float:right;font-size:14px; font-family:Arial, Helvetica, sans-serif;text-decoration:none;color:#333333;\" href=\"javascript:parent.exitSCO(true);\">\n";
                if (getUrlParam('useOverlaying') == "1") {
                    exitSize = 30;
                } else {
                    exitSize = 100;
                    exitFrameContents += "<div style=\"color:white;display:block;padding-left:10px;float:left;font-weight:bold;font-size:24px\">EXIT</div>\n";
                }
                exitFrameContents += "<img src=\"images/Close-button.png\" style=\"border:none;\">\n";
                exitFrameContents += "</a>\n";
                exitFrameContents += "</div>\n";

                if (getUrlParam('hasExitButton') != "1" && !noExitButton) {
                    // $("<iframe></iframe>")
                    //     .attr("id", "csContentExitFrame")
                    //     .attr("frameBorder", 0)
                    //     .attr("scrolling", "no")
                    //     .attr("allowTransparency", "true")
                    //     .css("position", "absolute")
                    //     .css("z-index", "10")
                    //     .css("width", exitSize)
                    //     .css("height", 30)
                    //     .css("left", $(window).width() - exitSize)
                    //     .css("top", 0)
                    //     .appendTo("body");

                    var exitButtonFrame = $("#csContentExitFrame")[0].contentWindow.document;
                    exitButtonFrame.open();
                    exitButtonFrame.close();

                    $("body", exitButtonFrame)
                        .css("margin", 0)
                        .css("background", "transparent")
                        .append(exitFrameContents);

                }

                var menuFrameContents = "";
                menuFrameContents += "<div style=\"width:100%;" + debugStyle + "\">\n";
                menuFrameContents += "<a style=\"float:left;font-size:14px; font-family:Arial, Helvetica, sans-serif;font-weight:bold;text-decoration:none;color:#333;\" href=\"javascript:parent.debugFrame.showHide();\">\n";
                menuFrameContents += "<img style=\"border:none;vertical-align:middle;\" src=\"images/core%20with%20transparent%20bg%20(20px).png\" alt=\"Show / Hide Debug Window.\">\n";
                menuFrameContents += "</a>\n";
                menuFrameContents += "</div>\n"

                // $("<iframe></iframe>")
                //     .attr("id", "csContentMenuFrame")
                //     .attr("frameBorder", 0)
                //     .attr("scrolling", "no")
                //     .attr("allowTransparency", "true")
                //     .css("position", "absolute")
                //     .css("z-index", "10")
                //     .css("width", 20)
                //     .css("height", 20)
                //     .css("left", 0)
                //     .css("top", $(window).height() - 20)
                //     .appendTo("body");

                var contentMenuFrame = $("#csContentMenuFrame")[0].contentWindow.document;
                contentMenuFrame.open();
                contentMenuFrame.close();
                $("body", contentMenuFrame)
                    .css("margin", "0px")
                    .css("background", "transparent")
                    .append(menuFrameContents);

                // if (getUrlParam('useOverlaying') == "1") {
                //     $("<iframe></iframe>")
                //         .attr("id", "csContentFrame")
                //
                //         .attr("frameBorder", 0)
                //         .css("width", "100%")
                //         .appendTo("body");
                // } else {
                //     $("<iframe></iframe>")
                //         .attr("id", "csContentFrame")
                //         .attr("frameBorder", 0)
                //         .css("margin-top", $("#csContentExitFrame").height())
                //         .css("width", "100%")
                //         .appendTo("body");
                // }

                setFrameHeights();

            }

            if (!doNotSave && dataURLPrefix) {
                updateKeyCheckUrl = $.getProtocolAwareUrl(dataURLPrefix) + '/checkUpdateKey/' + endpointParams + '/updateKey/' + updateKey;
                if (updateKeyCheckUrl) {
                    updateKeyCheckInterval = window.setInterval(updateKeyCheck, 60000);
                }
            }
        }
    }
}

if (!UsePostMessageToCallingLMS) {
    $("<iframe></iframe>")
        .attr("id", "csUpdateFrame")
        .attr("frameBorder", 0)
        .attr("scrolling", "no")
        .attr("allowTransparency", "true")
        .css("position", "absolute")
        .css("z-index", "20")
        .css("width", 50)
        .css("height", 50)
        .css("left", 0)
        .css("top", $(window).height() - 100)
        .appendTo("body");

    var updateFrame = $("#csUpdateFrame")[0].contentWindow.document;
    updateFrame.open();
    updateFrame.close();
    $("body", updateFrame)
        .css("margin", "0px")
        .css("background", "transparent");
}

function getSiteKeyFromReturnURL() {
    let retURL = getUrlParam('returnURL');
    if (retURL) {
        let tempReturnURL = urldecode(retURL);
        if (tempReturnURL.search('/learning/calm/exit/siteKey/') < 0) {
            debugFrame.write("No calling LMS detected");
        } else {
            SiteKey = getParamFromUrl('siteKey', tempReturnURL);
            if (SiteKey) {
                debugFrame.write("Found SiteKey " + SiteKey);
                siteKeyParam = SiteKey;
            } else {
                debugFrame.write("SiteKey not found");
            }
        }
    } else {
        debugFrame.write("returnURL not found");
    }
    return false;
}

function updateCallingLMS(updateURL, stamp) {
    if (updateURL != CALMupdateURLprevious) {
        cacheBustedURL = updateURL + '&cacheBuster=' + stamp;
        debugFrame.write("cacheBustedURL = " + cacheBustedURL);
        $("#csUpdateFrame").attr("src", cacheBustedURL);
        debugFrame.write("Sent LMSSetValue update back to calling LMS ~ " + stamp);
    } else {
        debugFrame.write("(Didn't send LMSSetValue update back to calling LMS because the data hasn't changed)");
    }
    CALMupdateURLprevious = updateURL;
}

function setFrameHeights() {

    if (isPopup) {

        $('#csContentFrame').css("height", $(window).height());
        $('#csContentFrame').css("width", $(window).width());

    } else {

        if (getUrlParam('useOverlaying') == "1") {
            $("#csContentFrame").css("height", $(window).height() + heightAdjust - 5);
        } else {
            $("#csContentFrame").css("height", $(window).height() - ($("#csContentExitFrame").height() + $("#csContentMenuFrame").height() + $("#csDebugFrame").height()) + heightAdjust);
        }

        $("#csContentExitFrame").css("left", $(window).width() - $("#csContentExitFrame").width());
        $("#csContentMenuFrame").css("top", $(window).height() - $("#csContentMenuFrame").height());
        $('#csDebugFrame').css("top", $(window).height() - ($('#csDebugFrame').height() + $('#csContentMenuFrame').height()));

    }
}

$(window).resize(function () {
    setFrameHeights();
});

function closeWindowWarningAlert() {
    if (CourseRunning == true) {
        return true;
    }
}

function showExitWaitMessage() {
    if (isPreview || mycoursesFail || doNotSave || dataURL) {
        sweetalertProgress('Exiting', 'Please wait');
    } else {
        sweetalertProgress('Saving', 'Please wait while your progress is saved');
    }
}

function updateKeyCheck() {

    if (lsOverride > 0 || srOverride > 0 || llOverride > 0 || sdOverride > 0) {
        clearInterval(updateKeyCheckInterval);
        return;
    }

    debugFrame.write("Checking update key");
}

function displayUpdateKeyFailureDialog() {
    $('#csContentFrame').remove();
    mycoursesFail = true;
    sweetalertRedirectOK('warning', 'Session Expired', 'It looks like this course enrolment has been opened in a different browser or on a different device so this session is no longer valid and will not be tracked', urldecode(getUrlParam('returnURL')), '#dd8b33');
}

function displayPreviewExpiredDialog() {
    $('#csContentFrame').remove();
    sweetalertRedirectOK('error', 'PREVIEW', 'Your course preview has expired', urldecode(getUrlParam('returnURL')), '#d33');
}
