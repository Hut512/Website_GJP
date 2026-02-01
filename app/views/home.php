<?php
$title = 'Grüne Jugend Weilheim-Schongau';
$showNav = true;
$showFooter = true;
$navItems = [
    ['url' => '#home', 'label' => 'Start'],
    ['url' => '#themen', 'label' => 'Themen'],
    ['url' => '#aktuelles', 'label' => 'Aktuelles'],
    ['url' => '#mitmachen', 'label' => 'Mitmachen'],
    ['url' => '#kontakt', 'label' => 'Kontakt'],
    ['url' => '/login', 'label' => 'Anmelden', 'class' => 'btn-nav'],
];

ob_start();
?>

<main>
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Jung. Grün. Stachelig.</h1>
            <p>Wir sind die Grüne Jugend Weilheim-Schongau – für Klimagerechtigkeit, soziale Gerechtigkeit und eine lebenswerte Zukunft in unserem Landkreis.</p>
            <a href="#mitmachen" class="btn btn-primary">Werde aktiv!</a>
        </div>
    </section>

    <section id="themen" class="topics">
        <div class="container">
            <h2>Unsere Themen</h2>
            <div class="topics-grid">
                <article class="topic-card">
                    <div class="topic-icon">🌍</div>
                    <h3>Klimagerechtigkeit</h3>
                    <p>Die Klimakrise ist die größte Herausforderung unserer Generation. Wir kämpfen für konsequenten Klimaschutz im Landkreis.</p>
                </article>
                <article class="topic-card">
                    <div class="topic-icon">🚌</div>
                    <h3>Mobilität</h3>
                    <p>Besserer ÖPNV, sichere Radwege und bezahlbare Mobilität für junge Menschen in Weilheim-Schongau.</p>
                </article>
                <article class="topic-card">
                    <div class="topic-icon">🎓</div>
                    <h3>Bildung</h3>
                    <p>Gute Bildung für alle – von der Kita bis zur Ausbildung. Für moderne Schulen und faire Chancen.</p>
                </article>
                <article class="topic-card">
                    <div class="topic-icon">🏳️‍🌈</div>
                    <h3>Vielfalt</h3>
                    <p>Für eine offene und tolerante Gesellschaft. Gegen Diskriminierung und für gleiche Rechte.</p>
                </article>
                <article class="topic-card">
                    <div class="topic-icon">🏠</div>
                    <h3>Bezahlbares Wohnen</h3>
                    <p>Wohnraum muss bezahlbar bleiben – auch für Azubis, Studierende und junge Familien.</p>
                </article>
                <article class="topic-card">
                    <div class="topic-icon">💬</div>
                    <h3>Jugendbeteiligung</h3>
                    <p>Junge Stimmen müssen gehört werden. Wir setzen uns für mehr Mitsprache in der Kommunalpolitik ein.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="aktuelles" class="news">
        <div class="container">
            <h2>Aktuelles</h2>
            <div class="news-grid">
                <article class="news-card">
                    <div class="news-date">31. Januar 2026</div>
                    <h3>Nächstes Treffen: Komm vorbei!</h3>
                    <p>Unser nächstes Treffen findet statt – neue Gesichter sind immer willkommen! Schreib uns für Infos.</p>
                    <a href="#kontakt" class="read-more">Kontakt →</a>
                </article>
                <article class="news-card">
                    <div class="news-date">28. Januar 2026</div>
                    <h3>Klimastreik in Weilheim</h3>
                    <p>Gemeinsam mit Fridays for Future waren wir auf der Straße für echten Klimaschutz im Landkreis.</p>
                    <a href="#" class="read-more">Weiterlesen →</a>
                </article>
                <article class="news-card">
                    <div class="news-date">25. Januar 2026</div>
                    <h3>Forderung: Bessere Busverbindungen</h3>
                    <p>Wir fordern einen Ausbau des ÖPNV – gerade abends und am Wochenende brauchen junge Menschen Mobilität.</p>
                    <a href="#" class="read-more">Weiterlesen →</a>
                </article>
            </div>
        </div>
    </section>

    <section id="mitmachen" class="join">
        <div class="container">
            <h2>Mitmachen</h2>
            <div class="join-content">
                <div class="join-text">
                    <h3>Werde Teil der Bewegung</h3>
                    <p>Du bist zwischen 14 und 28 Jahre alt und willst etwas verändern? Dann komm zur Grünen Jugend!</p>
                    <ul>
                        <li>Komm zu unseren Treffen</li>
                        <li>Werde Mitglied der Grünen Jugend</li>
                        <li>Organisiere Aktionen mit uns</li>
                        <li>Folge uns auf Social Media</li>
                    </ul>
                    <a href="https://gruene-jugend.de/mitglied-werden/" target="_blank" rel="noopener" class="btn btn-primary">Jetzt Mitglied werden</a>
                </div>
                <div class="join-form">
                    <h3>Newsletter abonnieren</h3>
                    <div id="newsletter-message"></div>
                    <form id="newsletter-form" method="POST" action="/newsletter/subscribe">
                        <div class="form-group">
                            <label for="newsletter-email">E-Mail</label>
                            <input type="email" id="newsletter-email" name="email" required>
                        </div>
                        <div class="form-group checkbox">
                            <input type="checkbox" id="privacy" name="privacy" required>
                            <label for="privacy">Ich stimme der Datenschutzerklärung zu</label>
                        </div>
                        <button type="submit" class="btn btn-primary">Anmelden</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section id="kontakt" class="contact">
        <div class="container">
            <h2>Kontakt</h2>
            <div class="contact-grid">
                <div class="contact-info">
                    <h3>Schreib uns!</h3>
                    <p><strong>Grüne Jugend Weilheim-Schongau</strong></p>
                    <p>E-Mail: gj-weilheim-schongau@gruene-jugend-bayern.de</p>
                    <p>Wir treffen uns regelmäßig im Landkreis – schreib uns einfach für den nächsten Termin!</p>
                </div>
                <div class="contact-social">
                    <h3>Folge uns</h3>
                    <div class="social-links">
                        <a href="https://www.instagram.com/gj_weilheimschongau/" target="_blank" rel="noopener" class="social-link" aria-label="Instagram">📷</a>
                    </div>
                    <p style="margin-top: 15px; opacity: 0.9;">@gj_weilheimschongau</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';
?>
