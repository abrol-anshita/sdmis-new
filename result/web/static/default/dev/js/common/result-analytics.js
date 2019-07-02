var AnalyticsController = (function ($) {
    return {
        dashboard: function () {
            AnalyticsController.Dashboard.init();
        }
    };
}(jQuery));
AnalyticsController.Dashboard = (function ($) {
    var attachEvents = function () {

        Highcharts.chart('publicExamStats', {
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false,
                type: 'pie'
            },
            title: {
                text: 'Public Exam Result'
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: true,
                        format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                        style: {
                            color: (Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black'
                        }
                    }
                }
            },
            series: [{
                    name: 'Result',
                    colorByPoint: true,
                    data: [
                        {
                            name: 'Chrome',
                            y: 61.41,
                            sliced: true,
                            selected: true
                        }, 
                        {
                            name: 'Internet Explorer',
                            y: 11.84
                        }, 
                        {
                            name: 'Firefox',
                            y: 10.85
                        }, 
                        {
                            name: 'Edge',
                            y: 4.67
                        }
                    ]
                }]
        });

       /////////////////////////////
       var onDemandObj = $('#onDemandExamStats').data('stats');
       var onDemandStatsData = JSON.stringify(onDemandObj);
       var onDemandStats = JSON.parse(onDemandStatsData);
      
       Highcharts.chart('onDemandExamStats', {
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false,
                type: 'pie'
            },
            title: {
                text: 'On Demand Exam Result'
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.y:.1f}</b>'
            },
            plotOptions: {
                pie: {
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: true,
                        format: '<b>{point.name}</b>: {point.y:.1f}',
                        style: {
                            color: (Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black'
                        }
                    }
                }
            },
            series: [{
                    name: 'Total Records',
                    colorByPoint: true,
                    data: [{
                            name: 'Queued',
                            y: parseInt(onDemandStats.total),
                            sliced: true,
                            selected: true
                        }, {
                            name: 'Success',
                            y: parseInt(onDemandStats.success)
                        }, {
                            name: 'Processed',
                            y: parseInt(onDemandStats.processed)
                        },
                        {  
                            name: 'Failed',
                            y: parseInt(onDemandStats.failed)
                        }]
                }]
        });

    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

