import moment from "moment";

export function capitalize(string) {
    return _.startCase(string)
}

export function slugToTitle(slug) {
    return capitalize(slug.replace(/-_/g, ' '))
}

export function getObjectValues(object) {
    if (object) {
        return (function flattenValues( obj ) {
            return Object.values( obj ).reduce(
                ( values, value ) => values.concat( typeof value === "object" ? flattenValues( value ) : value )
                , [ ] );
        } )( object )
    }
    return [];
}

export function formatLaravelApiError(err) {
    if (err && typeof err?.response?.data?.message === 'object') {
        return getObjectValues(err.response.data.message).join('<br>')
    } else {
        return err.response.data.message
    }
}

export function toBoolString(boolVal) {
    if (!Number.isInteger(boolVal)) {
        boolVal = !!boolVal
    }

    return boolVal ? 'True' : 'False';
}

export function toReadableDate(dateString) {
    let readableDate = moment(dateString)
    if (readableDate.isValid()) {
        return readableDate.format('YYYY-MM-DD')
    }

    return dateString
}

export function getTierMapping(formatAsJson = false) {
    const mapping = {
        'tier_1': 'Multi Tenancy',
        'tier_2': 'Lite',
        'tier_3': 'Core',
        'tier_4': 'Pro',
    }

    if (!formatAsJson) {
        return mapping
    } else {
        const jsonMapping = []

        for (let tier of Object.keys(mapping)) {
            jsonMapping.push({
                "id": tier,
                "name": mapping[tier]
            })
        }
        console.log(jsonMapping)
        return jsonMapping;
    }
}

export function formatOrderTypeName(value) {
    const mapping = {
        'user_licences': 'User Licences',
        'platform_licence': 'Platform Order',
        'course_bundle': 'Course Collection',
        'single_course': 'Course Licences',
    }

    return mapping[value];
}

export function getTierNameFromId(tier) {
    const mapping = getTierMapping()
    if (Object.hasOwn(mapping, tier)) {
        return mapping[tier];
    }
    return '';
}

export function formatArrayForSelectInput(array, keyIsValue = false) {
    const jsonArr = []
    for (let key of Object.keys(array)) {
        jsonArr.push({
            id: key,
            name: array[key],
        })
        if (keyIsValue) {
            jsonArr[key].id = array[key]
        }
    }
    return jsonArr
}
