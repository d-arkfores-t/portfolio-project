export default function exit(commit = true, finish = true) {
    if (commit) window.doLMSCommit()
    if (finish) window.doLMSFinish()

    $('#connectorFrame').detach()
    $('body').css('overflow', 'hidden')

    const containerDiv = $('<div></div>', {
        css: {
            background: '#e2e2e2',
            padding: '20px',
            borderRadius: '12px',
            margin: '20px',
            width: '80%',
            height: `${$(window).height() - 220}px`
        }
    })

    const heading = $('<h1>Your progress has been saved</h1>', {
        css: {
            fontSize: '24px',
            color: '#5a8ec1'
        }
    })

    const message = $('<p>You can now start the next section of the course, or exit the course by closing this window.</p>')
    containerDiv.append(heading, message).appendTo('body')
}

if (typeof window !== "undefined") {
    window.exit = exit;
}
