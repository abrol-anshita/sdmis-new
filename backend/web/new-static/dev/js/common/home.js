var HomeController = (function ($) {
    return {
        secondaryDashboard: function (labels, data) {
            var chartData = [];
            $.each(data, function (index, val) {
                chartData.push(parseInt(val));
            });
            Highcharts.chart('secondaryGraph', {
                title: {
                    text: 'Ten Days Sr Secondary Admission'
                },
                xAxis: {
                    categories: labels
                },
                series: [{
                        name: 'Total Students',
                        type: 'column',
                        colorByPoint: true,
                        data: chartData,
                        showInLegend: false
                    }]
            });
        },
        srSecondaryDashboard: function (labels, data) {
            var chartData = [];
            $.each(data, function (index, val) {
                chartData.push(parseInt(val));
            });
            Highcharts.chart('srSecondaryGraph', {
                title: {
                    text: 'Ten Days Secondary Admission'
                },
                xAxis: {
                    categories: labels
                },
                series: [{
                        name: 'Total Students',
                        type: 'column',
                        colorByPoint: true,
                        data: chartData,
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