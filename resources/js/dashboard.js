import Chart from 'chart.js/auto';

const canvas = document.getElementById('accessSummaryChart');

if (canvas instanceof HTMLCanvasElement) {
  const counts = [
    Number(canvas.dataset.userCount),
    Number(canvas.dataset.roleCount),
    Number(canvas.dataset.permissionCount),
  ];
  const root = document.documentElement;
  const getThemeValue = (name) => getComputedStyle(root).getPropertyValue(name).trim();
  const chart = new Chart(canvas, {
    type: 'polarArea',
    data: {
      labels: ['User', 'Role', 'Permission'],
      datasets: [{
        data: counts,
        backgroundColor: [
          getThemeValue('--chart-users'),
          getThemeValue('--chart-roles'),
          getThemeValue('--chart-permissions'),
        ],
        borderColor: getThemeValue('--surface'),
        borderWidth: 2,
      }],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            color: getThemeValue('--text'),
            usePointStyle: true,
            padding: 20,
          },
        },
        tooltip: {
          backgroundColor: getThemeValue('--surface'),
          borderColor: getThemeValue('--border'),
          borderWidth: 1,
          titleColor: getThemeValue('--text'),
          bodyColor: getThemeValue('--text'),
          callbacks: {
            label(context) {
              const value = new Intl.NumberFormat('id-ID').format(context.raw);
              return `${context.label}: ${value}`;
            },
          },
        },
      },
      scales: {
        r: {
          beginAtZero: true,
          angleLines: {
            color: getThemeValue('--border'),
          },
          grid: {
            color: getThemeValue('--border'),
          },
          ticks: {
            backdropColor: 'transparent',
            color: getThemeValue('--text-muted'),
            precision: 0,
          },
        },
      },
    },
  });

  // Variabel CSS berubah saat tema diganti; sinkronkan warna chart tanpa membuat ulang chart.
  new MutationObserver(() => {
    const dataset = chart.data.datasets[0];
    dataset.backgroundColor = [
      getThemeValue('--chart-users'),
      getThemeValue('--chart-roles'),
      getThemeValue('--chart-permissions'),
    ];
    dataset.borderColor = getThemeValue('--surface');
    chart.options.plugins.legend.labels.color = getThemeValue('--text');
    chart.options.plugins.tooltip.backgroundColor = getThemeValue('--surface');
    chart.options.plugins.tooltip.borderColor = getThemeValue('--border');
    chart.options.plugins.tooltip.titleColor = getThemeValue('--text');
    chart.options.plugins.tooltip.bodyColor = getThemeValue('--text');
    chart.options.scales.r.angleLines.color = getThemeValue('--border');
    chart.options.scales.r.grid.color = getThemeValue('--border');
    chart.options.scales.r.ticks.color = getThemeValue('--text-muted');
    chart.update('none');
  }).observe(root, { attributes: true, attributeFilter: ['data-theme'] });
}
