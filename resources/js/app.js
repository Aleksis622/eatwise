document.addEventListener("DOMContentLoaded", () => {

    const score = document.querySelector(".card p");

    if(score && parseFloat(score.innerText) >= 8){
        score.style.color = "#22c55e";
        score.style.textShadow = "0 0 15px #22c55e";
    }

    if (window.weeklyData) {

        const labels = window.weeklyData.map(item => item.date);
        const scores = window.weeklyData.map(item => item.avg_score);

        const ctx = document.getElementById('weeklyChart');

        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Vidējais Score',
                        data: scores,
                        borderColor: '#22c55e',
                        backgroundColor: 'rgba(34,197,94,0.2)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    scales: {
                        y: {
                            min: 0,
                            max: 10
                        }
                    }
                }
            });
        }
    }

});
