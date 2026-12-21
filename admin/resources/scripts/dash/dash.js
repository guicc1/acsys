$( function(){
    var navLink = $("ul:first-child a#dash"); 

    navLink.click( function(){

        var index = 1
        actives = index

        $("li", navLink).removeClass("active");
        $("li", this).addClass("active");

        $("li span", navLink).removeClass("active");
        $("li span", this).addClass("active");
    });

    navLink.click();

    $("div.page-title span:last-child").load("/admin/partials/datetime.php");

    setInterval( function(){
        $("div.page-title span:last-child").load("/admin/partials/datetime.php");
    }, 1000)
});


document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('chart1').getContext('2d');

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Inactive', 'Active'],
            datasets: [{
                data: [10, 15],
                backgroundColor: ['#FFB3B3', '#93E5B5'],
                borderWidth: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '30%',
            plugins: {
                legend: {
                    display: true,
                    position: 'right',
                    labels: {
                        color: '#000',
                        usePointStyle: true,
                        font:{
                            size: 20,
                            family: 'Poppins',
                        }
                    }
                }
            }
        }
    });

    const ctx1 = document.getElementById('chart2').getContext('2d');

    new Chart(ctx1, {
        type: 'doughnut',
        data: {
            labels: ['Inactive', 'Active'],
            datasets: [{
                data: [8, 1],
                backgroundColor: ['#FFD966', '#75D7F0'],
                borderWidth: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '30%',
            plugins: {
                legend: {
                    display: true,
                    position: 'right',
                    labels: {
                        color: '#000',
                        usePointStyle: true,
                        font:{
                            size: 20,
                            family: 'Poppins',
                        }
                    }
                }
            }
        }
    });
});