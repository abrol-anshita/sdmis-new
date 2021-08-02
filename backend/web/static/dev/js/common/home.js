var HomeController = (function ($) {
    return {
        secondaryDashboard: function (labels, data, unpaid) {
            var chartData = [];
            var charUnpaidData = [];
            $.each(data, function (index, val) {
                chartData.push(parseInt(val));
            });
            $.each(unpaid, function (index, val) {
                charUnpaidData.push(parseInt(val));
            });
            Highcharts.chart('secondaryGraph', {
                title: {
                    text: 'Ten Days Sr Secondary Admission'
                },
                xAxis: {
                    categories: labels
                },
                tooltip: {
                    pointFormat: '<span style="color:{series.color}">{series.name}</span>: <b>{point.y}</b> ({point.percentage:.0f}%)<br/>',
                    shared: true
                  },
                  plotOptions: {
                    column: {
                      stacking: 'normal',
                      dataLabels: {
                        enabled: true
                      }
                    }
                  },
                series: [{
                        name: 'Paid Students',
                        type: 'column',
                        colorByPoint: true,
                        data: chartData,
                        showInLegend: false
                    },
                    {
                        name: 'Unpaid Students',
                        type: 'column',
                        colorByPoint: true,
                        data: charUnpaidData,
                        showInLegend: false
                    }]
            });
        },
        srSecondaryDashboard: function (labels, data, unpaid) {
            var chartData = [];
            var charUnpaidData = [];
            $.each(data, function (index, val) {
                chartData.push(parseInt(val));
            });
            $.each(unpaid, function (index, val) {
                charUnpaidData.push(parseInt(val));
            });
            Highcharts.chart('srSecondaryGraph', {
                title: {
                    text: 'Ten Days Secondary Admission'
                },
                xAxis: {
                    categories: labels
                },
                tooltip: {
                    headerFormat: '<b>{point.x}</b><br/>',
                    pointFormat: '<span style="color:{series.color}">{series.name}</span>: <b>{point.y}</b> ({point.percentage:.0f}%)<br/>'
                  },
                  plotOptions: {
                    column: {
                      stacking: 'normal',
                      dataLabels: {
                        enabled: true
                      }
                    }
                  },
                series: [{
                    name: 'Paid Students',
                    type: 'column',
                    colorByPoint: true,
                    data: chartData,
                    showInLegend: false
                },
                {
                    name: 'Unpaid Students',
                    type: 'column',
                    colorByPoint: true,
                    data: charUnpaidData,
                    showInLegend: false
                }]
            });
        },
        studyCenterGraph: function (labels, data) {
            var chartData = [];
            $.each(data, function (index, val) {
                chartData.push(parseInt(val));
            });
            Highcharts.chart('studyCenterContainer', {
                title: {
                    text: 'Top Ten Study Center Registraions'
                },
                xAxis: {
                    categories: labels
                },
                series: [{
                        name: 'Total',
                        type: 'column',
                        colorByPoint: true,
                        data: chartData,
                        showInLegend: false
                    }]
            });
        }
    };
}(jQuery));
HomeController.Dashboard = (function ($) {
    var attachEvents = function () {
       
        
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));