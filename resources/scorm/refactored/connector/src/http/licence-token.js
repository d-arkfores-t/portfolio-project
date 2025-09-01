import initConnectorFrame from "../course/load";

export default function getLicenceToken() {
    if (window.CONNECTOR_DETAILS && window.CONNECTOR_DETAILS.connectorApi) {
        const organisationId = window.CONNECTOR_DETAILS.organisationId;
        window.CONNECTOR_DETAILS.connectorApi = window.CONNECTOR_DETAILS.connectorApi.replace(/@@CLIENT@@/g, organisationId);
    }

    $.ajax({
        url: window.CONNECTOR_DETAILS.connectorApi,
        type: 'POST',
        contentType: 'application/json',
        headers: {
            'Accept': 'application/json'
        },
        data: JSON.stringify({
            user_id: window.CONNECTOR_DETAILS.userId,
            user_name: window.CONNECTOR_DETAILS.userName,
        }),
        success: function(res) {
            initConnectorFrame(res.token)
        },
        error: function(e) {
            console.log(e);
            alert('This course cannot be accessed right now. Please contact support or try again later.');
        }
    })
}
