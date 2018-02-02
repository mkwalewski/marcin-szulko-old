var alerts = [];
var alertsDelay = 500;

function initAlerts()
{
    $('<div>').attr('id', 'alerts').css({position: 'fixed', left: 0, top: 0, width: '99%', textAlign: 'center', zIndex: 999999}).prependTo('body');
    $.each($('.alerts'), function () {
        alerts.push($(this));
        $(this).remove();
    });
}

function showAlerts()
{
    while (alerts.length > 0)
    {
        item = alerts.shift();
        $('#alerts').append(item);
        var height = item.css('height');
        var margin = item.css('marginBottom');
        var padding = item.css('paddingTop');
        item.css({height: 0, margin: 0, padding: 0}).animate({height: height, margin: margin, padding: padding}, alertsDelay, function () {
            $(this).delay($(this).data('timeout')).animate({height: 0, margin: 0, padding: 0}, alertsDelay, function () {
                $(this).remove();
            });
        });
    }
}

function addAlert(type, message)
{
    switch (type)
    {
        default:
        case 'success':
        case 'information':
            timeout = 7000;
            break;
        case 'error':
        case 'warning':
            timeout = 10000;
            break;
    }
    alerts.push($('<div>').attr('class', 'alert alert-' + type).data('timeout', timeout).html(message));
    showAlerts();
}

$(function () {
    initAlerts();
    showAlerts();
});