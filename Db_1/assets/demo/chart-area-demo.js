// Area Chart Example
var ctx = document.getElementById("myAreaChart");

var myLineChart = new Chart(ctx, {
  type: "line",
  data: {
    labels: ["29 Apr", "30 Apr", "1 Mei", "2 Mei", "3 Mei", "4 Mei", "5 Mei"],
    datasets: [
      {
        label: "Level Air",
        lineTension: 0.3,
        backgroundColor: "rgba(0,123,255,0.15)",
        borderColor: "#007bff",
        pointRadius: 5,
        pointBackgroundColor: "#007bff",
        pointBorderColor: "#fff",
        pointHoverRadius: 6,
        pointBorderWidth: 2,
        data: [1217.18, 1217.2, 1217.19, 1217.22, 1217.21, 1217.24, 1217.23],
      },
    ],
  },

  options: {
    scales: {
      xAxes: [
        {
          gridLines: {
            display: false,
          },
        },
      ],

      yAxes: [
        {
          ticks: {
            min: 1217.15,
            max: 1217.25,
            maxTicksLimit: 6,
            callback: function (value) {
              return value.toFixed(2);
            },
          },

          gridLines: {
            color: "rgba(0,0,0,.08)",
          },
        },
      ],
    },

    legend: {
      display: false,
    },
  },
});
