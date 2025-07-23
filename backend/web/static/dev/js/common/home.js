var HomeController = (function ($) {
    return {
        secondaryDashboard: function (labels, data, paid) {
            var chartData = [];
            var charPaidData = [];
            $.each(data, function (index, val) {
                chartData.push(parseInt(val));
            });
            $.each(paid, function (index, val) {
                charPaidData.push(parseInt(val));
            });
            Highcharts.chart('secondaryGraph', {
                title: {
                    text: 'Ten Days Sr Secondary Admission'
                },
                xAxis: {
                    categories: labels
                },
                tooltip: {
                    headerFormat: '<b>{point.x}</b><br/>',
                    pointFormat: '<span style="color:{series.color}">{series.name}</span>: <b>{point.y}</b><br/>'
                  },
                series: [{
                        name: 'Total Students',
                        type: 'column',
                        colors: ['#2f7ed8', '#0d233a', '#8bbc21', '#910000', '#1aadce',
        '#492970', '#f28f43', '#77a1e5', '#c42525', '#a6c96a'],
        colorByPoint: true,
                        data: chartData,
                        showInLegend: false
                    },
                    {
                        name: 'Paid Students',
                        type: 'column',
                        colors: ['#4572A7','#4572A7',  '#89A54E','#AA4643', '#3D96AE','#80699B', 
                        '#DB843D', '#92A8CD', '#A47D7C', '#B5CA92'],
        colorByPoint: true,
                        data: charPaidData,
                        showInLegend: false
                    }]
            });
        },
        srSecondaryDashboard: function (labels, data, paid) {
            var chartData = [];
            var charPaidData = [];
            $.each(data, function (index, val) {
                chartData.push(parseInt(val));
            });
            $.each(paid, function (index, val) {
                charPaidData.push(parseInt(val));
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
                    pointFormat: '<span style="color:{series.color}">{series.name}</span>: <b>{point.y}</b><br/>'
                  },
                series: [{
                    name: 'Total Students',
                    type: 'column',
                    colors: ['#2f7ed8', '#0d233a', '#8bbc21', '#910000', '#1aadce',
    '#492970', '#f28f43', '#77a1e5', '#c42525', '#a6c96a'],
    colorByPoint: true,
                    data: chartData,
                    showInLegend: false
                },
                {
                    name: 'Paid Students',
                    type: 'column',
                    colors: ['#4572A7','#4572A7',  '#89A54E','#AA4643', '#3D96AE','#80699B', 
                    '#DB843D', '#92A8CD', '#A47D7C', '#B5CA92'],
    colorByPoint: true,
                    data: charPaidData,
                    showInLegend: false
                }]
            });
        },
        obeDashboard: function (labels, data, paid) {
            var chartData = [];
            var charPaidData = [];
            $.each(data, function (index, val) {
                chartData.push(parseInt(val));
            });
            $.each(paid, function (index, val) {
                charPaidData.push(parseInt(val));
            });
            Highcharts.chart('obeGraph', {
                title: {
                    text: 'Ten Days OBE Admission'
                },
                xAxis: {
                    categories: labels
                },
                tooltip: {
                    headerFormat: '<b>{point.x}</b><br/>',
                    pointFormat: '<span style="color:{series.color}">{series.name}</span>: <b>{point.y}</b><br/>'
                  },
                series: [{
                    name: 'Total OBE',
                    type: 'column',
                    colors: ['#2f7ed8', '#0d233a', '#8bbc21', '#910000', '#1aadce',
    '#492970', '#f28f43', '#77a1e5', '#c42525', '#a6c96a'],
    colorByPoint: true,
                    data: chartData,
                    showInLegend: false
                },
                {
                    name: 'Paid OBE',
                    type: 'column',
                    colors: ['#4572A7','#4572A7',  '#89A54E','#AA4643', '#3D96AE','#80699B', 
                    '#DB843D', '#92A8CD', '#A47D7C', '#B5CA92'],
    colorByPoint: true,
                    data: charPaidData,
                    showInLegend: false
                }]
            });
        },
        eserviceDashboard: function (labels, data, approved) {
            var chartData = [];
            var charApprovedData = [];
            $.each(data, function (index, val) {
                chartData.push(parseInt(val));
            });
            $.each(approved, function (index, val) {
                charApprovedData.push(parseInt(val));
            });
            Highcharts.chart('eserviceGraph', {
                title: {
                    text: 'Ten Days Eservice Data'
                },
                xAxis: {
                    categories: labels
                },
                tooltip: {
                    headerFormat: '<b>{point.x}</b><br/>',
                    pointFormat: '<span style="color:{series.color}">{series.name}</span>: <b>{point.y}</b><br/>'
                  },
                series: [{
                    name: 'Total Eservices',
                    type: 'column',
                    colors: ['#2f7ed8', '#0d233a', '#8bbc21', '#910000', '#1aadce',
    '#492970', '#f28f43', '#77a1e5', '#c42525', '#a6c96a'],
    colorByPoint: true,
                    data: chartData,
                    showInLegend: false
                },
                {
                    name: 'Approved Eservices',
                    type: 'column',
                    colors: ['#4572A7','#4572A7',  '#89A54E','#AA4643', '#3D96AE','#80699B', 
                    '#DB843D', '#92A8CD', '#A47D7C', '#B5CA92'],
    colorByPoint: true,
                    data: charApprovedData,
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
        },
        geoBlockCode: function () {
            $('.js-GeoBlockCode').on('click', function () {
                $('#geoBlockEnterForAllAI').modal('show');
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