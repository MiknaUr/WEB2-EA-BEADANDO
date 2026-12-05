<x-mainpage title="Diagram | Forma-1 Archívum">
    <section>
        <header class="main">
            <h1>Diagram</h1>
        </header>
        <span class="image main"><img src="/images/diagram.webp" alt="Forma-1-es autó a pályán" /></span>
        <p>A grafikonok az adatbázis tábláiból készülnek, ezért ha a CRUD menüben változnak az adatok, a diagramok is ennek megfelelően frissülnek. Ha az egeret egy oszlop vagy pont fölé viszi, megjelenik a pontos érték.</p>
    </section>

    <section>
        <h2>A legtöbb győzelem 1950 és 1960 között</h2>
        <p>Az első helyek száma pilótánként. A korai években előfordult, hogy egy autót több versenyző vezetett, ilyenkor mindegyikük győzelmet kapott.</p>
        <div style="position: relative; height: 420px;">
            <canvas id="gyozelmek"></canvas>
        </div>
    </section>

    <section>
        <h2>Nagydíjak száma évenként</h2>
        <p>1950-ben még csak 7 futamból állt a világbajnokság, a 2000-es évek közepére ez a szám 18 és 19 közé nőtt. Az 1972-es év nem szerepel a forrásadatokban, ezért ott a vonal megszakad.</p>
        <div style="position: relative; height: 360px;">
            <canvas id="evente"></canvas>
        </div>
    </section>

    <section>
        <h2>A leggyakoribb kiesési okok</h2>
        <p>Az 1950 és 1960 közötti futamokon célba nem ért indulások a feljegyzett ok szerint.</p>
        <div style="position: relative; height: 420px;">
            <canvas id="kiesesek"></canvas>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        Chart.defaults.font.family = '"Open Sans", sans-serif';
        Chart.defaults.color = '#7f888f';
        Chart.defaults.plugins.legend.display = false;
        Chart.defaults.maintainAspectRatio = false;

        const szin = '#f56a6a';
        const racs = 'rgba(210, 215, 217, 0.5)';

        new Chart(document.getElementById('gyozelmek'), {
            type: 'bar',
            data: {
                labels: @json($gyozelemNevek),
                datasets: [{ label: 'Győzelmek', data: @json($gyozelemDb), backgroundColor: szin, borderRadius: 4, maxBarThickness: 28 }]
            },
            options: {
                indexAxis: 'y',
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: racs } },
                    y: { grid: { display: false } }
                }
            }
        });

        new Chart(document.getElementById('evente'), {
            type: 'line',
            data: {
                labels: @json($evek),
                datasets: [{ label: 'Nagydíjak', data: @json($nagydijDb), borderColor: szin, backgroundColor: szin, borderWidth: 2, pointRadius: 3, pointHoverRadius: 6, spanGaps: false }]
            },
            options: {
                interaction: { mode: 'index', intersect: false },
                scales: {
                    x: { grid: { display: false }, ticks: { maxTicksLimit: 12 } },
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: racs } }
                }
            }
        });

        new Chart(document.getElementById('kiesesek'), {
            type: 'bar',
            data: {
                labels: @json($kiesesOkok),
                datasets: [{ label: 'Kiesések', data: @json($kiesesDb), backgroundColor: szin, borderRadius: 4, maxBarThickness: 28 }]
            },
            options: {
                indexAxis: 'y',
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: racs } },
                    y: { grid: { display: false } }
                }
            }
        });
    </script>
</x-mainpage>
