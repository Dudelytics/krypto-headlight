---
layout: "post"
title: "Aus Kryptopanik wird Kryptomanagement"
lang: "de"
date: "2026-12-19 13:07:00 +0100"
period: "12.–19. Dezember 2026"
data_as_of: "19.12.2026 · 13:07 MEZ / 12:07 UTC"
methodology: "DPMI-BENCH-1.3"
translation_key: "2026-12-19"
translation_url: "/en/editions/2026-12-19/"
permalink: "/ausgaben/2026-12-19/"
description: "Bitcoin im Schlüsselwechsel, der produktive Markt im Vergleich, Kreditpools und Sicherheit."
discussion_url: "https://github.com/Dudelytics/krypto-headlight/discussions"
---

<div class="hl51 hl50" lang="de" markdown="0"><p class="issue-meta"><em>Die Wochenlage des produktiven Kryptomarkts · 19. Dezember 2026 · KW 51 · Berichtszeitraum 12.–19. Dezember 2026</em></p>
<p class="deck">Dein Samstag. Dein Headlight.</p>
<p class="hl-copy">Guten Morgen, liebe Dudes.</p>
<h2 id="die-woche-in-drei-satzen" class="section-title">Die Woche in drei Sätzen</h2>
<p class="hl-copy">Vor zwei Wochen warf der Kryptomarkt bei der ersten ernsthaften Warnung vor neuen Angriffen auf seine Verschlüsselung beinahe das Handtuch, jetzt krempeln die Entwickler die Ärmel hoch. Während Bitcoin-Anleger und Mining-Unternehmen unter dem Geldentzug ächzen, wächst der produktive Markt an einigen Stellen wieder über sich hinaus und liefert vor allem eines: Lösungen. Wir schauen uns an, wer sein digitales Haus tatsächlich in Ordnung bringt, wer beim Aufräumen fremdes Geld findet und warum selbst mitten in diesem Tal der Tränen einiges ziemlich gut läuft.</p>
<h2 id="in-dieser-ausgabe" class="section-title">In dieser Ausgabe</h2>
<ol type="1" class="toc">
<li><a href="#bitcoin-die-eigentumsfrage-hinter-waystone">Bitcoin: Die Eigentumsfrage hinter Waystone</a></li>
<li><a href="#wer-bekommt-den-schlusselwechsel-hin">Wer bekommt den Schlüsselwechsel hin?</a></li>
<li><a href="#stablecoins-das-geld-findet-seinen-alltag">Stablecoins: Das Geld findet seinen Alltag</a></li>
<li><a href="#der-produktive-markt-wer-gewinnt-den-vergleich">Der produktive Markt: Wer gewinnt den Vergleich?</a></li>
<li><a href="#fonds-zinsen-und-die-sache-mit-den-milliardenverlusten">Fonds, Zinsen und die Sache mit den Milliardenverlusten</a></li>
<li><a href="#bitcoin-treasuries-und-mining-die-rechnung-kommt">Bitcoin-Treasuries und Mining: Die Rechnung kommt</a></li>
<li><a href="#sky-maple-dolomite-aave-und-cronos-wer-halt-seine-versprechen">Sky, Maple, Dolomite, Aave und Cronos: Wer hält seine Versprechen?</a></li>
<li><a href="#deutschland-die-haltefrist-und-das-politische-schweigen">Deutschland: Die Haltefrist und das politische Schweigen</a></li>
<li><a href="#das-krypto-imperium-im-umfeld-der-trumps">Das Krypto-Imperium im Umfeld der Trumps</a></li>
<li><a href="#europa-zieht-russlands-finanznetzwerken-die-stecker">Europa zieht Russlands Finanznetzwerken die Stecker</a></li>
<li><a href="#stablecoin-regeln-amerika-und-europa-bauen-ihre-leitplanken">Stablecoin-Regeln: Amerika und Europa bauen ihre Leitplanken</a></li>
<li><a href="#brasilien-kundengeld-gehort-den-kunden">Brasilien: Kundengeld gehört den Kunden</a></li>
<li><a href="#das-jahr-der-digitalen-bankrauber">Das Jahr der digitalen Bankräuber</a></li>
<li><a href="#sicherheit-beginnt-vor-der-blockchain">Sicherheit beginnt vor der Blockchain</a></li>
<li><a href="#das-gute-zum-schluss-die-infrastruktur-wachst">Das Gute zum Schluss: Die Infrastruktur wächst</a></li>
</ol>
<h2 id="gesellschaft" class="section-title">Gesellschaft</h2>
<h3 id="bitcoin-die-eigentumsfrage-hinter-waystone" class="topic-title">1. Bitcoin: Die Eigentumsfrage hinter Waystone</h3>
<figure class="foto right"><a href="https://commons.wikimedia.org/wiki/File:Quantum_lab_%2853804358991%29.jpg"><img src="/assets/images/2026-12-19/photo-00.jpg" width="960" height="768" alt="Kryotechnik im Quantenlabor des Oak Ridge National Laboratory." decoding="async"></a><figcaption>Tieftemperaturtechnik im Quantenlabor, 2020. Symbolbild. <span class="credit">Foto: Oak Ridge National Laboratory · <a href="https://commons.wikimedia.org/wiki/File:Quantum_lab_%2853804358991%29.jpg">Commons</a> · <a href="https://creativecommons.org/licenses/by/2.0/">CC BY 2.0</a></span></figcaption></figure><p class="hl-copy">Der Kurssturz Anfang Dezember hat eine Frage aus der kryptografischen Fachliteratur mitten in die Wohnzimmer der Bitcoin-Gemeinde befördert: Wie schützen wir unsere Guthaben, wenn die heute verwendeten digitalen Unterschriften irgendwann gefälscht werden können? Das ist eine ausgesprochen praktische Frage. Wer Bitcoin über Jahrzehnte verwahren will, muss sich darauf verlassen können, dass das Netzwerk auch in Jahrzehnten noch zwischen dem Eigentümer und einem Dieb unterscheidet.</p>
<p class="hl-copy">Am 17. Dezember legten Bitcoin-Entwickler um Pieter Wuille eine überarbeitete Fassung des Vorschlags Waystone vor. Darin geht es um neue Signaturverfahren und einen schrittweisen Umbau. Anlass zur Diskussion war unter anderem der sogenannte Tripwire: eine vorgesehene Abschaltlogik für die <strong>neuen P-521-Signaturpfade</strong>, falls die betreffende elliptische Kurve kompromittiert würde. Dieser Mechanismus wurde aus der überarbeiteten Fassung gestrichen. Die heute verwendeten secp256k1-Signaturen sind von dieser konkreten Änderung unberührt. Die Entwickler kennen nach ihrem öffentlichen Kenntnisstand keinen konkreten Angriff auf Bitcoins heutige Signaturen; bis Ende Januar wollen sie Vorschläge für den weiteren Umbau erarbeiten. <a href="https://delvingbitcoin.org/t/waystone-bitcoin-cryptography-upgrade-proposal/3789">Waystone-Entwurf</a> · <a href="https://bitcoinops.org/en/newsletters/2026/12/18/">Bitcoin Optech</a></p>
<p class="hl-copy">Die eigentliche Sprengkraft liegt in der Eigentumsfrage. Wer erst in fünf oder zehn Jahren seine alten Schlüssel aus dem Schließfach holt, braucht einen nachvollziehbaren Weg zu einem neuen Schutzverfahren. Zugleich darf eine überholte Signaturtechnik nicht auf ewig ein Einfallstor bleiben. Die Umstellung hat bereits begonnen: CryptoQuant beziffert die Bitcoin-Bestände mit öffentlich sichtbaren Schlüsseln am 13. Dezember auf 6,35 Millionen BTC, 31,60 Prozent des Umlaufs. Allein zwischen dem 3. und 13. Dezember ist diese Menge laut Auswertung um rund 919.000 BTC zurückgegangen. <a href="https://cryptoquant.com/insights/research/6b2169d9aad5066d9a4864fc-15-December-2026-A-Quantum-Migration-Exposed-Bitcoin-Falls-by-10-M">CryptoQuant, 15. Dezember</a> Das ist bei Bitcoin eine Angelegenheit des Konsenses zwischen unabhängigen Beteiligten. Einen Verantwortlichen, der am Montagmorgen kurz das Update für alle anordnet, sucht man dort erfreulicherweise vergeblich. Man sucht ihn in diesem Fall allerdings auch ein bisschen verzweifelt.</p>
<h3 id="wer-bekommt-den-schlusselwechsel-hin" class="topic-title">2. Wer bekommt den Schlüsselwechsel hin?</h3>
<p class="hl-copy">Die gute Nachricht dieser Woche besteht aus tatsächlich laufenden technischen Arbeiten. <strong>Ethereum</strong> konzentriert sein Hegotá-Upgrade stärker auf Post-Quanten-Sicherheit; die Festlegung des Funktionsumfangs ist für den 29. Dezember vorgesehen. Beim eigenständigen Upgrade Glamsterdam wurde das Hoodi-Testnetz am 15. Dezember aktualisiert, der angepeilte Hauptnetztermin ist der 26. Januar 2027. Die verschiedenen Arbeiten laufen parallel. Ethereum arbeitet außerdem an der Absicherung von Konten und an längerfristigen Änderungen auf Netzwerkebene. <a href="https://blog.ethereum.org/2026/12/01/glamsterdam-hoodi-reschedule">Ethereum Foundation</a> · <a href="https://www.ethereuminstitutional.org/insights/hegota-narrows-to-post-quantum">Hegotá</a> · <a href="https://www.galaxy.com/insights/research/ethereum-post-quantum-pqai-upgrade-hegota-pq-orbit-pq-gasper-leansphincss-leanxmss-2027">Galaxy Research</a></p>
<p class="hl-copy"><strong>Solana</strong> hat seine Zielplanung für quantenresistente Signaturen einschließlich der Konsensebene auf Februar 2027 vorgezogen. Bereits verwendbare Werkzeuge wie die postquantenfähige Multisignatur-Lösung von Squads zeigen, wie sich einzelne Anwendungen früher absichern lassen. <strong>Zcash</strong> ist einen konkreten Schritt weiter: Das Upgrade NU8 ist seit dem 17. Dezember aktiv. Es bietet mit dem neuen transparenten Bonsai-Adressverfahren eine optionale quantenresistente Signaturmöglichkeit. <strong>Algorand</strong> arbeitet mit Falcon-1024 bereits an nativen quantenresistenten Konten; die Pera-Integration macht das Thema auch für Wallet-Nutzer greifbar. Das sind Fortschritte an unterschiedlichen Stellen der Architektur, und sie reichen von neuen Kontotypen bis hin zum geplanten Umbau des Konsenses. <a href="https://solana.com/news/solana-accelerates-post-quantum-roadmap-to-february-including-consensus">Solana</a> · <a href="https://zfnd.org/nu8-is-live-post-quantum-signatures-arrive-on-zcash-mainnet">Zcash Foundation</a> · <a href="https://algorand.co/blog/pq-matters-december-2026">Algorand</a></p>
<p class="hl-copy">Auch die Dienstleister sind in Bewegung. Binance meldete am 17. Dezember rund 80 Prozent seiner vorgesehenen technischen Upgrades in diesem Arbeitsblock als erledigt. Ausgewählte interne Systeme sollen bis Ende Januar umgestellt sein; bis Ende März will die Börse geeignete Cold-Wallet-Bestände auf einmalig verwendete Adressen mit bisher unveröffentlichten Schlüsseln verlagern. Für Kunden verwahrter Bestände organisiert Binance die notwendigen Schritte. Fireblocks wiederum plant die Umstellung seiner Plattform und Wallet-Signaturen in mehreren Etappen bis Ende 2027. Circle setzt sich den 31. März als Ziel für besonders sensible Schlüssel. Canton hat die Aktivierung von ML-DSA-65 im Hauptnetz für den heutigen Samstag angesetzt; sie ermöglicht Teilnehmern den freiwilligen Wechsel zu kompatiblen Signaturen. Die Bestätigung der tatsächlichen Hauptnetzaktivierung steht zum Redaktionsstand noch aus. <a href="https://www.binance.com/en/blog/security/768346706624897972">Binance</a> · <a href="https://www.fireblocks.com/blog/post-quantum-readiness-roadmap">Fireblocks</a> · <a href="https://www.circle.com/blog/circles-post-quantum-readiness-targets">Circle</a> · <a href="https://canton.foundation/canton-network-fast-tracks-its-first-post-quantum-upgrade-for-onchain-finance/">Canton Foundation</a></p>
<p class="hl-copy">Daran messen wir die Projekte künftig: Ankündigung, Testnetz, tatsächlich verfügbarer Schutz, Migration der Adressen und schließlich der vollständige Umbau. Wer Vertrauen in digitale Eigentumsrechte verkauft, muss erklären können, wie dieses Vertrauen auch morgen noch funktioniert.</p>
<h3 id="stablecoins-das-geld-findet-seinen-alltag" class="topic-title">3. Stablecoins: Das Geld findet seinen Alltag</h3>
<figure class="foto ezb left"><a href="https://commons.wikimedia.org/wiki/File:Contactless-payment.jpg"><img src="/assets/images/2026-12-19/photo-01.jpg" width="1280" height="960" alt="Kontaktloses Kartenzahlungsterminal." decoding="async"></a><figcaption>Kontaktloses Bezahlen am Terminal. Symbolbild; nicht als Nachweis einer Stablecoin-Zahlung. <span class="credit">Foto: SirRuddy · <a href="https://commons.wikimedia.org/wiki/File:Contactless-payment.jpg">Commons</a> · <a href="https://creativecommons.org/licenses/by-sa/4.0/">CC BY-SA 4.0</a></span></figcaption></figure><p class="hl-copy">Während wir staunend vor den roten Zahlen stehen, geben andere Leute ihre Stablecoins tatsächlich aus. CryptoRank ermittelte für November ein über die beobachteten Stablecoin-Karten abgewickeltes Volumen von 1,06 Milliarden Dollar. In den ersten 16 Tagen des Dezembers waren es bereits 553 Millionen Dollar, darunter 283 Millionen in USDC.</p>
<details class="data-details"><summary>Datentabelle: Kartenzahlungen: November und Dezember</summary><div class="table-scroll" tabindex="0" role="region" aria-label="Kartenzahlungen: November und Dezember"><table>
<caption>Kartenzahlungen: November und Dezember</caption><thead>
<tr class="header">
<th scope="col">Zeitraum</th>
<th style="text-align: right;" scope="col">Erfasstes Kartenvolumen</th>
<th style="text-align: right;" scope="col">Pro Tag</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">November, 30 Tage</th>
<td style="text-align: right;">1,06 Mrd. $</td>
<td style="text-align: right;">35,33 Mio. $</td>
</tr>
<tr class="even">
<th scope="row">1.–16. Dezember</th>
<td style="text-align: right;">553 Mio. $</td>
<td style="text-align: right;">34,56 Mio. $</td>
</tr>
</tbody>
</table>
</div></details><p class="hl-copy">Bei unverändertem Tagestempo würde der Dezember rund 1,07 Milliarden Dollar erreichen. Die Nutzung hält sich damit bislang auf Novemberniveau. Ob jemand dabei einen Kaffee bezahlt, einen Urlaub bucht oder die Rechnung für seinen neuen Rechner begleicht, verrät uns die Statistik nicht. Sie verrät aber, dass die Menschen ein Zahlungsinstrument verwenden. Und genau da wird es für uns interessant. <a href="https://cryptorank.io/insights/analytics/stablecoin-card-spending-november-2026">CryptoRank, 18. Dezember</a></p>
<p class="hl-copy">Deshalb gibt es bei Dudelytics inzwischen neben der DPMI-Familie auch den <strong>Dudelytics Currency Market Index, DCMI</strong>. Er bildet die Kursentwicklung ausgewählter Krypto-Währungs- und Zahlungstoken ab – eine eigene Perspektive auf den Markt für Wertübertragung, ergänzt durch externe Daten zur tatsächlichen Nutzung. Am Samstagmittag steht er bei 90,36 Punkten. Wir behalten beide Seiten im Auge: Was bewerten Anleger an der Börse, und welche Dienste verwenden Menschen außerhalb davon? <a href="https://dudelytics.com/dpmi/">Dudelytics Index Family</a></p>
<figure class="chart"><a href="https://dudelytics.com/dpmi/" aria-label="Datenquelle öffnen: Wertübertragung: Kurs &amp; Nutzung"><img src="/assets/images/2026-12-19/chart-02-de.svg" width="880" height="350" alt="DCMI 90,36 Punkte. Kartenzahlungen November 35,33 Mio. Dollar pro Tag und 1.–16. Dezember 34,56 Mio. pro Tag." decoding="async"></a><figcaption>DCMI: Indexstand · *Dezember: 1.–16.12. · Kartenvolumen: CryptoRank · <a href="https://dudelytics.com/dpmi/">Daten ansehen</a></figcaption></figure><h2 id="wirtschaft" class="section-title">Wirtschaft</h2>
<h3 id="der-produktive-markt-wer-gewinnt-den-vergleich" class="topic-title">4. Der produktive Markt: Wer gewinnt den Vergleich?</h3>
<p class="hl-copy">Unsere Grundthese bei Dudelytics lautet: Ein Netzwerk, Protokoll oder Dienst, der ein reales Problem löst, kann langfristig einen wirtschaftlich wertvollen Platz einnehmen. Ob und in welcher Höhe sich dieser Wert beim Token-Inhaber niederschlägt, gehört zur Analyse; deshalb haben wir neben dem Haupt-DPMI unseren DPMI Holder Quality entwickelt. Beide Indizes sollen uns helfen, die Entwicklung dieses produktiven Universums systematisch zu messen und seine Stärke am Markt zu überprüfen.</p>
<p class="hl-copy"><strong>Die Wochenleitzahl: Unser Haupt-DPMI steigt um 2,40 Prozent, von 78,29 auf 80,16 Punkte.</strong> Dafür verwenden wir die beiden archivierten, rund um Mitternacht beobachteten Benchmark-Stichtage vom 12. und 19. Dezember. Die zugrunde liegenden Kurse wurden jeweils knapp drei Minuten vor Mitternacht erfasst. <a href="https://github.com/Dudelytics/dpmi-public-data/blob/7f1a1142a7e4bf12a24a6694d7809d7c31f5bab8/data/2026-12-12/benchmark-dpmi.json">Startwert</a> · <a href="https://github.com/Dudelytics/dpmi-public-data/blob/ee065f379bb9659aefc7b5a7239f35b2fb6b5d7b/data/2026-12-19/benchmark-dpmi.json">Endwert</a></p>
<figure class="chart"><a href="https://dudelytics.com/dpmi/?benchmark_range=7d" aria-label="Datenquelle öffnen: Der Haupt-DPMI: Tief und Erholung"><img src="/assets/images/2026-12-19/chart-03-de.svg" width="880" height="420" alt="Acht gemessene Indexstände: 12.12. 78,29, 13.12. 78,52, 14.12. 79,21, 15.12. 76,40, 16.12. 75,83, 17.12. 75,62, 18.12. 77,83, 19.12. 80,16; Wochenplus 2,40 Prozent." decoding="async"></a><figcaption>Acht archivierte Stichtagswerte, Kursquellzeit jeweils etwa 23:57 UTC am Vortag. Verbindet die gemessenen Tagespunkte. · <a href="https://dudelytics.com/dpmi/?benchmark_range=7d">Daten ansehen</a></figcaption></figure><p class="hl-copy">Wie schlägt sich der produktive Markt gegenüber dem Gesamtmarkt? Dafür verwenden wir unsere öffentliche Siebentages-Benchmark-Ansicht und ziehen Stablecoins aus der Marktkapitalisierung ab. Deren Bestand ist als Liquiditätsmaß interessant; als Teil des Kursvergleichs würde er die Bewegung riskanter Kryptoanlagen dämpfen.</p>
<figure class="chart"><a href="https://dudelytics.com/dpmi/?benchmark_range=7d" aria-label="Datenquelle öffnen: Der produktive Markt liegt vorn"><img src="/assets/images/2026-12-19/chart-04-de.svg" width="880" height="488" alt="Haupt-DPMI +2,09 %, Gesamtmarkt ohne Stablecoins −1,66 %, Bitcoin −3,99 %. Vorsprung 3,75 bzw. 6,08 Prozentpunkte." decoding="async"></a><figcaption>Dieselbe rollierende Benchmark-Ansicht für alle drei Reihen; eigene Startbasis, getrennt von der Wochenleitzahl. · <a href="https://dudelytics.com/dpmi/?benchmark_range=7d">Daten ansehen</a></figcaption></figure><details class="data-details"><summary>Datentabelle: Direkter Marktvergleich · 7 Tage</summary><div class="table-scroll" tabindex="0" role="region" aria-label="Direkter Marktvergleich · 7 Tage"><table>
<caption>Direkter Marktvergleich · 7 Tage</caption><colgroup>
<col style="width: 42%">
<col style="width: 57%">
</colgroup>
<thead>
<tr class="header">
<th scope="col">Vergleich · öffentliche 7-Tage-Ansicht bis 19.12., 00:22 UTC</th>
<th style="text-align: right;" scope="col">Veränderung</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">Haupt-DPMI</th>
<td style="text-align: right;">+2,09 %</td>
</tr>
<tr class="even">
<th scope="row">Gesamtmarkt ohne Stablecoins</th>
<td style="text-align: right;">−1,66 %</td>
</tr>
<tr class="odd">
<th scope="row">Bitcoin</th>
<td style="text-align: right;">−3,99 %</td>
</tr>
<tr class="even">
<th scope="row">DPMI-Vorsprung gegenüber Gesamtmarkt ohne Stablecoins</th>
<td style="text-align: right;"><strong>3,75 Prozentpunkte</strong></td>
</tr>
<tr class="odd">
<th scope="row">DPMI-Vorsprung gegenüber Bitcoin</th>
<td style="text-align: right;"><strong>6,08 Prozentpunkte</strong></td>
</tr>
</tbody>
</table>
</div></details><p class="hl-copy">Die öffentliche Ansicht hat eine eigene Startbasis; ihre +2,09 Prozent stehen deshalb neben der festen Wochenleitzahl von +2,40 Prozent. Im Direktvergleich der Ansicht gewinnt der Haupt-DPMI diese Woche sowohl gegen Bitcoin als auch gegen den Gesamtmarkt ohne Stablecoins. Der Vergleichswert des Gesamtmarkts am Ende liegt bei 1,46 Billionen Dollar. <a href="https://dudelytics.com/dpmi/?benchmark_range=7d">DPMI-Benchmark, 7T</a></p>
<p class="hl-copy">Für den Einzelcoin-Vergleich bieten die abgeschlossenen Tageswerte von CoinGlass eine zusätzliche einheitliche Referenz: Vom Schlusskurs am 11. bis zum Schlusskurs am 18. Dezember fiel Bitcoin von 46.930,40 auf 45.702,80 Dollar (−2,62 %), während Ether von 1.448,60 auf 1.514,80 Dollar stieg (+4,57 %). Ether schneidet in diesem Vergleich stärker ab als unsere Wochenleitzahl (+2,40 %). <a href="https://www.coinglass.com/currencies/BTC/historical-data/2026">Bitcoin-Tageskurse</a> · <a href="https://www.coinglass.com/currencies/ETH/historical-data/2026">Ether-Tageskurse</a></p>
<p class="hl-copy">Am Samstag setzt sich die Erholung fort: Der aktuell veröffentlichte Haupt-DPMI liegt um 13:07 Uhr MEZ bei 82,16 Punkten (+4,15 % über seine rollierenden sieben Tage), der DPMI Holder Quality bei 83,46 (+5,59 %). Das Plus des HQ fällt in diesem rollierenden Vergleich um 1,44 Prozentpunkte höher aus. Auch hier sehen wir die Bedeutung einer wirtschaftlichen Verbindung des Tokens mit der tatsächlichen Leistung seines Protokolls. Die über Wochen gewachsene Belastung des Kryptomarkts ist damit längst nicht abgetragen.</p>
<figure class="chart"><a href="https://dudelytics.com/dpmi/" aria-label="Datenquelle öffnen: Holder Quality holt stärker auf"><img src="/assets/images/2026-12-19/chart-05-de.svg" width="880" height="385" alt="Haupt-DPMI 82,16 Punkte, plus 4,15 Prozent. DPMI HQ 83,46 Punkte, plus 5,59 Prozent. HQ vorne um 1,44 Prozentpunkte." decoding="async"></a><figcaption>Gleichzeitige öffentliche Samstagsanzeige; rollierendes Siebentagesfenster. · <a href="https://dudelytics.com/dpmi/">Daten ansehen</a></figcaption></figure><h4 id="die-sektoren-defi-fuhrt-rwa-bleibt-zuruck">Die Sektoren: DeFi führt, RWA bleibt zurück</h4>
<p class="hl-copy">Der Blick auf die sieben Sektoren macht sichtbar, wohin sich die Erholung verlagert. Unser aktueller öffentlicher Datensatz verwendet beobachtete Siebentagesveränderungen mit Endpunkt am 19. Dezember um 12:02 UTC (13:02 Uhr MEZ). Er enthält also auch den Handel am Samstagvormittag und ist vom Mitternachtsvergleich oben getrennt.</p>
<figure class="chart"><a href="https://dudelytics.com/data/dpmi/sector-family.php" aria-label="Datenquelle öffnen: DeFi führt – RWA bleibt zurück"><img src="/assets/images/2026-12-19/chart-06-de.svg" width="880" height="535" alt="Sektorveränderungen: DeFi +11,47 Prozent, Künstliche Intelligenz +9,27 Prozent, Smart-Contract-Plattformen +4,04 Prozent, Interoperabilität +3,51 Prozent, DePIN +2,99 Prozent, Datenschutz &amp; ZK +1,60 Prozent, RWA −0,88 Prozent" decoding="async"></a><figcaption>Sechs Sektoren im Plus. Eigenes rollierendes Siebentagesfenster; enthält Samstagvormittag. · <a href="https://dudelytics.com/data/dpmi/sector-family.php">Daten ansehen</a></figcaption></figure><details class="data-details"><summary>Datentabelle: DPMI-Sektoren · 7 Tage</summary><div class="table-scroll" tabindex="0" role="region" aria-label="DPMI-Sektoren · 7 Tage"><table>
<caption>DPMI-Sektoren · 7 Tage</caption><thead>
<tr class="header">
<th scope="col">DPMI-Sektor</th>
<th style="text-align: right;" scope="col">Indexstand</th>
<th style="text-align: right;" scope="col">Veränderung in 7 Tagen</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">Dezentrale Finanzanwendungen (DeFi)</th>
<td style="text-align: right;">70,25</td>
<td style="text-align: right;"><strong>+11,47 %</strong></td>
</tr>
<tr class="even">
<th scope="row">Künstliche Intelligenz</th>
<td style="text-align: right;">87,08</td>
<td style="text-align: right;">+9,27 %</td>
</tr>
<tr class="odd">
<th scope="row">Smart-Contract-Plattformen</th>
<td style="text-align: right;">72,23</td>
<td style="text-align: right;">+4,04 %</td>
</tr>
<tr class="even">
<th scope="row">Interoperabilität</th>
<td style="text-align: right;">72,26</td>
<td style="text-align: right;">+3,51 %</td>
</tr>
<tr class="odd">
<th scope="row">Dezentrale physische Infrastruktur (DePIN)</th>
<td style="text-align: right;">85,93</td>
<td style="text-align: right;">+2,99 %</td>
</tr>
<tr class="even">
<th scope="row">Datenschutz und ZK-Infrastruktur</th>
<td style="text-align: right;">59,53</td>
<td style="text-align: right;">+1,60 %</td>
</tr>
<tr class="odd">
<th scope="row">Reale Vermögenswerte (RWA)</th>
<td style="text-align: right;">68,17</td>
<td style="text-align: right;"><strong>−0,88 %</strong></td>
</tr>
</tbody>
</table>
</div></details><p class="hl-copy">Sechs von sieben Sektoren liegen im Plus. DeFi führt die Erholung deutlich an, KI holt auf. Und ausgerechnet die Infrastruktur für reale Vermögenswerte, über die wir heute noch erfreuliche Nachrichten lesen werden, ist das Schlusslicht. Hier ist die Trennung von wirtschaftlicher Entwicklung und kurzfristiger Tokenbewertung besonders anschaulich: Ein neuer institutioneller Anwendungsfall führt nicht zwangsläufig am selben Tag zu einer Neubewertung sämtlicher RWA-Tokens. Wir schauen uns an, welche Projekte aus diesen Geschäftsbeziehungen tatsächlich Erträge und eine wirtschaftliche Nachfrage nach ihren Tokens entwickeln. <a href="https://dudelytics.com/data/dpmi/sector-family.php">Dudelytics Sektor-Family</a></p>
<h4 id="angst-bleibt-der-markt-bekommt-wieder-bewegung">Angst bleibt, der Markt bekommt wieder Bewegung</h4>
<p class="hl-copy">Unser Dude Fear &amp; Greed steht am Samstag um 13:02 Uhr MEZ bei <strong>38,09 Punkten</strong>, im Angstbereich. Der kurzfristige Tagespuls steht dagegen bei 86,37. Das zeigt, wie viel stärker der aktuelle Kursimpuls ausfällt als das breiter gemessene Risikoverhalten. Der Dude-VIX liegt um 13:07 Uhr bei <strong>30 Punkten</strong>, im Normalbereich für akuten Marktstress; das separate Marktregime über 30 Tage bleibt belastet.</p>
<figure class="chart"><a href="https://dudelytics.com/dpmi/" aria-label="Datenquelle öffnen: Angst und Marktstress"><img src="/assets/images/2026-12-19/chart-07-de.svg" width="880" height="410" alt="Fear &amp; Greed 38,09 Punkte, Angst. Dude-VIX 30 Punkte, Normalbereich. Archivstände gesondert dargestellt." decoding="async"></a><figcaption>Aktuelle Indikatoren mit Skala 0–100; die früheren Einzelstände stehen im Archivvergleich. · <a href="https://dudelytics.com/dpmi/">Daten ansehen</a></figcaption></figure><details class="data-details"><summary>Datentabelle: Archivierte Einzelstände der Stimmungs- und Stressindikatoren</summary><div class="table-scroll" tabindex="0" role="region" aria-label="Archivierte Einzelstände der Stimmungs- und Stressindikatoren"><table>
<caption>Archivierte Einzelstände der Stimmungs- und Stressindikatoren</caption><colgroup>
<col style="width: 27%">
<col style="width: 36%">
<col style="width: 36%">
</colgroup>
<thead>
<tr class="header">
<th scope="col">Eigene archivierte Momentaufnahmen</th>
<th style="text-align: right;" scope="col">12.12., 15:57 MEZ</th>
<th style="text-align: right;" scope="col">19.12., 06:32 MEZ</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">Dude Fear &amp; Greed</th>
<td style="text-align: right;">35,00</td>
<td style="text-align: right;">37,09</td>
</tr>
<tr class="even">
<th scope="row">Dude-VIX</th>
<td style="text-align: right;">14,66</td>
<td style="text-align: right;">24,35</td>
</tr>
</tbody>
</table>
</div></details><p class="hl-copy">Diese gespeicherten Zustände stammen zu unterschiedlichen Tageszeiten. Die frischen Samstagswerte zeigen, wie sich der produktive Markt aktuell verhält: Die Risikobereitschaft erholt sich, zugleich ist die kurzfristige Schwankungsintensität gewachsen. Das passt wunderbar zu einer Gegenbewegung in einem schwer angeschlagenen Markt. Der externe CoinMarketCap Fear &amp; Greed stand am 18. Dezember bei 6 Punkten und damit laut dessen Bericht den 16. Tag in Folge im einstelligen Bereich – der längsten solchen Serie in seiner Historie. Unser Indikator hat seinen eigenen produktiven Markt im Blick. <a href="https://dudelytics.com/data/dpmi/fear-greed.php">Dudelytics Fear &amp; Greed</a> · <a href="https://dudelytics.com/dpmi/">DPMI-Family/DVIX</a> · <a href="https://coinmarketcap.com/charts/fear-and-greed-index/">CoinMarketCap Fear &amp; Greed</a></p>
<h3 id="fonds-zinsen-und-die-sache-mit-den-milliardenverlusten" class="topic-title">5. Fonds, Zinsen und die Sache mit den Milliardenverlusten</h3>
<p class="hl-copy">Die vergangenen Handelstage haben die ohnehin schwierige Lage für Bitcoin verschärft. An der Wall Street stieg der S&amp;P 500 am Freitag um 1,46 Prozent, während sich Bitcoin noch in der Gegend seiner jüngsten Tiefs herumtrieb. In unserem Benchmark wurde am 18. Dezember um 23:57 UTC ein Bitcoin-Kurs von 45.715,36 Dollar beobachtet. Und während der Markt darüber nachdenkt, ob er wieder in Krypto einsteigen soll, bezahlt der amerikanische Staat auf zehnjährige Schuldtitel inzwischen fast fünf Prozent Rendite. Die Fed hatte schon am 9. Dezember auf 4–4,25 Prozent erhöht. Diese Woche folgten weitere Zinsschritte bei der EZB (Einlagensatz 2,75 Prozent) und der Bank of Japan (1,5 Prozent). Im Dezember ist Geld auch ohne Weihnachtsgeschenke recht teuer geworden. <a href="https://www.reuters.com/world/china/global-markets-global-markets-2026-12-18/">Reuters, 18. Dezember</a> · <a href="https://economics.td.com/domains/economics.td.com/documents/reports/bottom-line/USBottomLine_20261218.pdf">TD Economics</a></p>
<p class="hl-copy">Werfen wir einen Blick auf die amerikanischen Spotfonds. Seit dem 11. Dezember hatten Bitcoin-ETFs sechs Handelstage mit Abflüssen hintereinander; erst am Freitag endete die Serie. Die Ether-Fonds drehten dagegen früher ins Plus.</p>
<figure class="chart"><a href="https://farside.co.uk/btc/" aria-label="Datenquelle öffnen: ETF-Kapital: zwei Richtungen"><img src="/assets/images/2026-12-19/chart-08-de.svg" width="880" height="566" alt="Bitcoin-ETFs verloren in der Woche 902,40 Millionen Dollar netto; Ethereum-ETFs gewannen 47,70 Millionen Dollar netto. Tageswerte siehe Tabelle." decoding="async"></a><figcaption>Nettoflüsse abgeschlossener US-Handelstage, in Millionen Dollar. · <a href="https://farside.co.uk/btc/">Daten ansehen</a></figcaption></figure><details class="data-details"><summary>Datentabelle: US-Spot-ETF-Nettoflüsse in Mio. $</summary><div class="table-scroll" tabindex="0" role="region" aria-label="US-Spot-ETF-Nettoflüsse in Mio. $"><table>
<caption>US-Spot-ETF-Nettoflüsse in Mio. $</caption><thead>
<tr class="header">
<th scope="col">US-Spot-ETF-Nettoflüsse · Mio. $</th>
<th style="text-align: right;" scope="col">Bitcoin</th>
<th style="text-align: right;" scope="col">Ethereum</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">14.12.</th>
<td style="text-align: right;">−293,20</td>
<td style="text-align: right;">−46,50</td>
</tr>
<tr class="even">
<th scope="row">15.12.</th>
<td style="text-align: right;">−250,80</td>
<td style="text-align: right;">+14,00</td>
</tr>
<tr class="odd">
<th scope="row">16.12.</th>
<td style="text-align: right;">−281,60</td>
<td style="text-align: right;">−12,00</td>
</tr>
<tr class="even">
<th scope="row">17.12.</th>
<td style="text-align: right;">−89,40</td>
<td style="text-align: right;">+49,20</td>
</tr>
<tr class="odd">
<th scope="row">18.12.</th>
<td style="text-align: right;">+12,60</td>
<td style="text-align: right;">+43,00</td>
</tr>
<tr class="even">
<th scope="row"><strong>Handelswoche</strong></th>
<td style="text-align: right;"><strong>−902,40</strong></td>
<td style="text-align: right;"><strong>+47,70</strong></td>
</tr>
</tbody>
</table>
</div></details><p class="hl-copy">Allein Donnerstag und Freitag flossen den Ether-Fonds 92,20 Millionen Dollar zu. Es findet also eine Auswahl statt. Besonders bemerkenswert ist der Bitcoin-Fonds IBIT: JPMorgan meldet einen Rekord bei den Leerverkaufspositionen. <a href="https://www.theblock.co/news/markets/2026-12-17-jpmorgan-says-bitcoin-positioning-turns-extremely-bearish-amid-quantum-fears-456018">The Block, 17. Dezember</a> Ob aus der unterschiedlichen Fondsentwicklung eine dauerhafte Umschichtung in produktive Assets wird, schauen wir uns weiter an. <a href="https://farside.co.uk/btc/">Farside Bitcoin</a> · <a href="https://farside.co.uk/eth/">Farside Ethereum</a></p>
<p class="hl-copy">Besonders spektakulär klingt die Meldung von CryptoQuant: Bitcoin habe am 17. Dezember einen realisierten Nettoverlust von 9,6 Milliarden Dollar verzeichnet, nach 7,8 Milliarden am Tag davor. Die beiden zusammen ergeben 17,4 Milliarden. In der On-Chain-Rechnung gelten Coins bereits als bewegt, wenn sie zu einem niedrigeren Kurs als bei der vorherigen Bewegung übertragen werden. An den beiden Tagen wechselten rund 429.000 BTC aus Altersgruppen zwischen einem und 18 Monaten ihre Adresse. Nach der Auswertung gelangten davon lediglich 0,6 Prozent an bekannte Börsenadressen. Das ist die interessante Zahl. Wallet-Umbuchungen, der Wechsel des Verwahrers, außerbörsliche Geschäfte und die Umstellung von Sicherheitsverfahren kommen neben tatsächlichen Verkäufen als Erklärung infrage. Die Bilanzposition braucht einen Kontext, ehe wir daraus eine Geschichte von verlorenen Dollarströmen machen. <a href="https://cryptoquant.com/ko/insights/quicktake/6b25360b2a4e32769c1b46ee-Bitcoin-Booked-a-Record-96B-Loss-and-Price-Still-Held-Above-the-Low">CryptoQuant, 18. Dezember</a></p>
<p class="hl-copy">Und der Blick auf die Kostenbasis ist ernüchternd. Der Bitcoin-Tageskurs von 45.742 Dollar am 18. Dezember liegt nach der Aufstellung von Axel Adler Jr. 33,63 Prozent unter dem True Market Mean von 68.919 Dollar; auch die durchschnittliche realisierte Kostenbasis von 49.838 Dollar liegt darüber. Solche Größen helfen uns einzuschätzen, wie ausgeprägt der wirtschaftliche Druck auf die verschiedenen Anlegergruppen ist. <a href="https://axeladlerjr.com/charts/bitcoin-support-resistance/">On-Chain-Kostenbasen</a></p>
<h3 id="bitcoin-treasuries-und-mining-die-rechnung-kommt" class="topic-title">6. Bitcoin-Treasuries und Mining: Die Rechnung kommt</h3>
<figure class="foto right"><a href="https://commons.wikimedia.org/wiki/File:Bitcoin_mining_farm.jpg"><img src="/assets/images/2026-12-19/photo-09.jpg" width="960" height="540" alt="Reihen von Mining-Geräten in einer Halle." decoding="async"></a><figcaption>Bitcoin-Mining in einer Halle, 2014. Historisches Symbolbild. <span class="credit">Foto: Marko Ahtisaari · <a href="https://commons.wikimedia.org/wiki/File:Bitcoin_mining_farm.jpg">Commons</a> · <a href="https://creativecommons.org/licenses/by/2.0/">CC BY 2.0</a></span></figcaption></figure><p class="hl-copy">Über Monate haben einige Unternehmen die Kunst kultiviert, ihren Bitcoin-Bestand als wichtigste Erfolgskennzahl zu präsentieren. Bei fallenden Kursen stellt sich die langweiligere Frage, wie sie ihre Rechnungen bezahlen. Eine in der Vorwoche veröffentlichte CryptoQuant-Auswertung zählt sechs Unternehmen, deren Bestände beziehungsweise Bitcoin-Verkäufe seit Jahresbeginn zusammen 75.941 BTC betrafen.</p>
<div class="table-scroll" tabindex="0" role="region" aria-label="Gemeldete BTC-Abgänge seit Jahresbeginn"><table>
<caption>Gemeldete BTC-Abgänge seit Jahresbeginn</caption><thead>
<tr class="header">
<th scope="col">Unternehmen</th>
<th style="text-align: right;" scope="col">Gemeldete BTC-Abgänge bzw. Verkäufe seit Jahresbeginn</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">MARA</th>
<td style="text-align: right;">40.581</td>
</tr>
<tr class="even">
<th scope="row">Riot</th>
<td style="text-align: right;">20.264</td>
</tr>
<tr class="odd">
<th scope="row">Strategy</th>
<td style="text-align: right;">6.947</td>
</tr>
<tr class="even">
<th scope="row">GameStop</th>
<td style="text-align: right;">3.858</td>
</tr>
<tr class="odd">
<th scope="row">Ionic Digital</th>
<td style="text-align: right;">2.991</td>
</tr>
<tr class="even">
<th scope="row">Next Technology</th>
<td style="text-align: right;">1.300</td>
</tr>
<tr class="odd">
<th scope="row"><strong>Zusammen</strong></th>
<td style="text-align: right;"><strong>75.941</strong></td>
</tr>
</tbody>
</table>
</div><p class="hl-copy">MARA und Riot sind Miner. Zu ihren Abgängen gehören auch Verkäufe aus dem laufenden Geschäft, mit denen sie beispielsweise Betriebskosten decken. Bei Strategy steht die Finanzierung eines großen Anlagebestands im Zentrum. Das Unternehmen kaufte in den beiden Wochen 30. November bis 6. Dezember und 7.–13. Dezember jeweils 500 BTC – zwei getrennte Käufe für insgesamt 47,90 Millionen Dollar. Laut SEC-Meldung vom 14. Dezember verwendete es im jüngeren Zeitraum 307,20 Millionen Dollar der Erlöse aus Aktienverkäufen für den Rückkauf eigener STRC-Vorzugsaktien, 23,80 Millionen für Bitcoin und 33,90 Millionen für seine Dollarreserve. Das genehmigte Rückkaufvolumen für digitale Kreditwertpapiere wurde auf fünf Milliarden Dollar erhöht. <a href="https://www.sec.gov/Archives/edgar/data/1050446/000119312526495265/mstr-20261214.htm">SEC, 14. Dezember</a> · <a href="https://en.theblockbeats.news/flash/382427">CryptoQuant-Auswertung via BlockBeats</a></p>
<p class="hl-copy">Jetzt dreh die Perspektive um: Bei welchem Teil dieser Konstruktion findet die Wertschöpfung gerade statt? Eine Bitcoin-Treasury kann an steigenden Preisen verdienen. Ihre Verbindlichkeiten, Dividenden und Refinanzierungsbedingungen richten sich dagegen nach den Verträgen. Der HODL-Slogan ist leider kein Zahlungsmittel für fällige Ansprüche.</p>
<h4 id="was-bedeutet-das-fur-die-miner">Was bedeutet das für die Miner?</h4>
<p class="hl-copy">Die Erlöse je Rechenleistung haben sich drastisch verschlechtert. Der Hashprice, also der tägliche Bruttoerlös pro Petahash Rechenleistung, liefert den Realitätscheck.</p>
<div class="table-scroll" tabindex="0" role="region" aria-label="Mining-Kennzahlen im Vergleich"><table>
<caption>Mining-Kennzahlen im Vergleich</caption><colgroup>
<col style="width: 27%">
<col style="width: 36%">
<col style="width: 36%">
</colgroup>
<thead>
<tr class="header">
<th scope="col">Kennzahl</th>
<th style="text-align: right;" scope="col">Vergleichswert</th>
<th style="text-align: right;" scope="col">Aktueller Wert</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">Durchschnittlicher Hashprice im November / Dezember bis 19.12.</th>
<td style="text-align: right;">30,08 $/PH/Tag</td>
<td style="text-align: right;">21,84 $/PH/Tag</td>
</tr>
<tr class="even">
<th scope="row">Netzwerk-Hashrate, 7-Tage-Mittel (20.12.2025 / 19.12.2026)</th>
<td style="text-align: right;">1.030,10 EH/s</td>
<td style="text-align: right;">951,50 EH/s</td>
</tr>
<tr class="odd">
<th scope="row">Mining-Schwierigkeit am selben Jahresvergleich</th>
<td style="text-align: right;">148,20 T</td>
<td style="text-align: right;">134,68 T</td>
</tr>
</tbody>
</table>
</div><p class="hl-copy">Im Dezember liegt der durchschnittliche Bruttoertrag pro Rechenleistung bislang 27,40 Prozent unter Novemberniveau. Die Netzwerk-Hashrate liegt im Jahresvergleich um rund 7,60 Prozent niedriger. Der aktuelle Hashprice am 19. Dezember, 07:00 UTC, beträgt 22,14 Dollar pro PH und Tag. Höhere Effizienz, niedrige Energiekosten, die Finanzierungskosten und tatsächlich anfallende Servicegebühren entscheiden darüber, wer diesen Bereich noch rentabel betreiben kann. Die Kosten einer einzelnen Anlage bleiben von ihrem Modell und Stromtarif abhängig. <a href="https://www.simplemining.io/hashprice">Hashprice – Luxor-Daten via Simple Mining</a> · <a href="https://www.simplemining.io/stats">Netzwerkdaten</a></p>
<h3 id="sky-maple-dolomite-aave-und-cronos-wer-halt-seine-versprechen" class="topic-title">7. Sky, Maple, Dolomite, Aave und Cronos: Wer hält seine Versprechen?</h3>
<p class="hl-copy">Seit Wochen verfolgen wir die Entwicklung bei den Kreditplattformen. Die entscheidende Kennzahl bei einem Kreditpool ist für uns die sofort verfügbare Liquidität. Im Dezember, wenn alle gleichzeitig den Ausgang suchen könnten, ist das eine ausgesprochen vernünftige Beschäftigung.</p>
<p class="hl-copy"><strong>Maple:</strong> In der Vorwoche standen beim syrupUSDC-Pool 59,36 Millionen Dollar zur sofortigen Auszahlung zur Verfügung. In der aktuellen Samstagsaufnahme sind es 203,46 Millionen, eine Verbesserung um 144,10 Millionen Dollar. Rund 31,50 Prozent der Einlagen sind sofort verfügbar, die Warteschlange ist leer. Das ist nach den vergangenen Wochen eine erfreuliche Entwicklung. Wir behalten im Auge, aus welchen Rückzahlungen und neuen Einlagen sich diese Reserve bildet und wie gut sie sich bei erneuten Abflüssen hält. <a href="https://maple.finance/transparency/products/syrupusdc">Maple-Transparenzseite</a> · <a href="https://headlight.dudelytics.com/ausgaben/2026-12-12/">Headlight, 12. Dezember</a></p>
<figure class="chart"><a href="https://maple.finance/transparency/products/syrupusdc" aria-label="Datenquelle öffnen: Maple baut den Auszahlungspuffer aus"><img src="/assets/images/2026-12-19/chart-10-de.svg" width="880" height="420" alt="Maple freie Liquidität von 59,36 auf 203,46 Millionen Dollar, plus 144,10 Mio.; aktuell 31,50 Prozent der Einlagen sofort verfügbar." decoding="async"></a><figcaption>Zwei dokumentierte Momentaufnahmen; kein durchgehend gemessener Zeitverlauf. · <a href="https://maple.finance/transparency/products/syrupusdc">Daten ansehen</a></figcaption></figure><p class="hl-copy"><strong>Sky:</strong> Am 17. Dezember berichtete BlockPinned, dass im stUSDS-Pool wieder 35,09 Millionen USDS zur Auszahlung verfügbar waren. Ein einziger großer Einleger könnte davon allerdings rund 33,06 Millionen beanspruchen – etwa 94 Prozent des Puffers. Die Sky Frontier Foundation schuldet dem Pool 41 Millionen USDS, rund 50,70 Prozent aller ausstehenden Kredite; seit dem 30. November hatte sie laut BlockPinned keine Rückzahlung geleistet. Eine Governance-Abstimmung über die Rückführung von rund 50,30 Millionen USDS aus drei SubProxies an den Überschusspuffer endete am 17. Dezember mit 73 Prozent Nein-Stimmen; die Rückführung wurde aus dem Executive-Vorschlag entfernt. Der gesonderte Vorschlag, der Stiftung 25 Millionen USDS zur Schuldentilgung zuzuführen, läuft bis zum 26. Dezember. Die neu verfügbare Liquidität ist ein Fortschritt. Bei der Konzentration auf einen großen Einleger reicht eine einzige Entscheidung, um uns nächste Woche wieder an denselben Punkt zu bringen. <a href="https://terminal.blockpinned.com/en/analysis/20261217-sky-stusds-has-35-09m-available-again-but-one-depositor-could-take-94-pct/">BlockPinned, 17. Dezember</a></p>
<p class="hl-copy"><strong>Dolomite:</strong> Die Rückzahlungen von World Liberty Financial und die unmittelbar anschließenden Auszahlungen schneller Einleger bleiben aus der Vorwoche eine offene Baustelle. Damals hatte der betroffene Ethereum-Pool rund 75,36 Millionen USD1 Einlagen bei lediglich 0,06 USD1 freier Reserve. Der USD1-Kurs liegt heute wieder nahe einem Dollar. Wer sein Guthaben im Kreditvertrag stecken hat, braucht allerdings verfügbare USD1 im Pool – und eine belastbare Abrechnung der Rückzahlungen. Genau deshalb verfolgen wir den Kreditpool weiter. <a href="https://app.dolomite.io/">Dolomite</a> · <a href="https://headlight.dudelytics.com/ausgaben/2026-12-12/">Vorwochenausgabe</a> · <a href="https://defillama.com/stablecoins">DeFiLlama Stablecoins</a></p>
<p class="hl-copy"><strong>Aave:</strong> Am 17. Dezember empfahl die Risikogruppe LlamaRisk, in Aave V4 die Aufnahmegrenzen für cbBTC von 1.000 auf 1.500 und für cirBTC von 250 auf 500 Token anzuheben. Auf Avalanche soll die Obergrenze für USAT von 21,50 auf 43 Millionen steigen. Besonders interessant für Maple: Beim syrupUSDC-Spoke auf Arc soll die USDC-Entnahmegrenze von 50 auf 65 Millionen Dollar steigen. Die drei größten Positionen vereinen dort rund 68 Prozent der beanspruchten Kredite auf sich. Solche Begrenzungen steuern, in welchem Umfang Vermögenswerte als Einlagen und Kredite in den jeweiligen Markt eingebunden werden. Wer Liquidität anzieht, sollte dabei auch Risikokonzentrationen und verfügbare Reserven beobachten. <a href="https://governance.aave.com/t/risk-stewards-cap-changes-on-aave-v4-2026-12-17/26796">Aave Governance</a></p>
<p class="hl-copy"><strong>Cronos:</strong> Dazu kommt der ganz eigene Umgang mit der Knappheit bei CRO. Die Abstimmung über Vorschlag 38, das Ende weiterer Token-Erzeugung und die erneute Vernichtung von 50 Milliarden CRO aus der strategischen Reserve, war bis 17. Dezember vorgesehen. Schon 2021 hatte das Projekt eine Vernichtung von 70 Milliarden CRO verkündet; später wurde wieder eine strategische Reserve derselben Größenordnung geschaffen. Cronos meldete vor Ablauf der Abstimmung, dass das Quorum erreicht sei und der Vorschlag voraussichtlich angenommen werde. Das Software-Upgrade ist laut Vorschlag für den 12. Januar geplant, danach sollen monatlich 1,25 Milliarden CRO bis März 2030 verbrannt werden. Wir wollen die tatsächliche Durchführung sehen; das endgültige Votum war beim Abruf des Explorers nicht auslesbar. Im Periodensystem der Elemente gibt es jedenfalls keine Verbrennung, nach der sich das Ausgangsmaterial per Mehrheitsbeschluss wieder zusammensetzen lässt. <a href="https://cronos.com/about-cro/">Cronos – Vorschlag 38</a> · <a href="https://www.mintscan.io/crypto-org/proposals/38">Governance-Abstimmung</a> · <a href="https://headlight.dudelytics.com/ausgaben/2026-12-12/">Details in der Vorwochenausgabe</a></p>
<h2 id="politik" class="section-title">Politik</h2>
<h3 id="deutschland-die-haltefrist-und-das-politische-schweigen" class="topic-title">8. Deutschland: Die Haltefrist und das politische Schweigen</h3>
<figure class="foto right"><a href="https://commons.wikimedia.org/wiki/File:Reichstagsgeb%C3%A4ude_Deutscher_Bundestag_Berlin_Deutschland.JPG"><img src="/assets/images/2026-12-19/photo-11.jpg" width="960" height="720" alt="Reichstagsgebäude in Berlin." decoding="async"></a><figcaption>Der Reichstag in Berlin. Symbolbild zur Gesetzgebung. <span class="credit">Foto: Schlaier · <a href="https://commons.wikimedia.org/wiki/File:Reichstagsgeb%C3%A4ude_Deutscher_Bundestag_Berlin_Deutschland.JPG">Commons</a> · <a href="https://commons.wikimedia.org/wiki/File:Reichstagsgeb%C3%A4ude_Deutscher_Bundestag_Berlin_Deutschland.JPG">gemeinfrei</a></span></figcaption></figure><p class="hl-copy">Die angekündigte Abschaffung der einjährigen Haltefrist für privat gehaltene Kryptowerte bleibt hängen. Der ehemalige FDP-Abgeordnete Frank Schäffler rechnet nach den jüngsten Berichten nicht mehr mit einer Kabinettsentscheidung in diesem Jahr. Bei der Sitzung vom 16. Dezember tauchte das Vorhaben in den veröffentlichten Ergebnissen nicht auf. Das geltende Recht bleibt damit maßgeblich; die geplante Änderung und der vorgesehene Bestandsschutz für bis zum 31. Dezember 2026 erworbene Coins gehören weiterhin zur Entwurfsdiskussion. <a href="https://www.btc-echo.de/news/bitcoin-haltefrist-vorerst-gerettet-dieses-jahr-kommt-das-gesetz-nicht-mehr-242507/">BTC-ECHO, 14. Dezember</a> · <a href="https://www.bundesregierung.de/breg-de/bundesregierung/bundeskanzleramt/kabinettssitzungen/bundeskabinett-ergebnisse-2466770">Bundesregierung – Kabinett</a></p>
<p class="hl-copy">Wer von Bürgern erwartet, ihre Finanzen vernünftig zu planen, sollte ihnen rechtzeitig sagen, nach welchen Regeln sie das tun sollen. Gerade vor einem im Entwurf vorgesehenen Stichtag erwarten wir eine klare öffentliche Auskunft. Der Bundeshaushalt ist kein Adventskalender, bei dem die Bürger jeden Morgen gespannt das nächste Türchen öffnen sollten.</p>
<h3 id="das-krypto-imperium-im-umfeld-der-trumps" class="topic-title">9. Das Krypto-Imperium im Umfeld der Trumps</h3>
<p class="hl-copy">Während in Deutschland ein Gesetz geradezu vor sich hindöst, entwickelt sich in den USA das wirtschaftliche Umfeld der Präsidentenfamilie ausgesprochen dynamisch. Am 14. Dezember stimmten die Aktionäre von Trump Media der Fusion mit dem Kernfusionsunternehmen TAE Technologies zu. Der Deal war ursprünglich mit mehr als sechs Milliarden Dollar bewertet worden; zwischenzeitliche Kursrückgänge drücken die implizite Bewertung erheblich. Die Fusion führt ein Unternehmen mit Medien- und Kryptogeschäften zu einer Firma mit einem kapitalintensiven Energieprojekt. <a href="https://www.reuters.com/legal/government/trump-media-shareholders-approve-fusion-energy-merger-sources-say-2026-12-14/">Reuters, 14. Dezember</a></p>
<p class="hl-copy">Trump Media hat für die Refinanzierung und Rückführung älterer Wandelanleihen Bitcoin-besicherte Kredite von insgesamt 450 Millionen Dollar aufgenommen: 250 Millionen bei Coinbase, 200 Millionen bei Blockchain.com. Anleihen im Umfang von rund 883,50 Millionen Dollar wurden im Zuge der Transaktion zurückgekauft beziehungsweise zurückgeführt. Der Kursrückgang von Bitcoin belastet dabei die hinterlegten Sicherheiten; zusätzliche Sicherheiten müssen aus dem verfügbaren Vermögen kommen. Nach der Analyse von Investor’s Business Daily erhöhen die beiden Kredite die monatlichen Zinskosten um rund 2,50 Millionen Dollar; die frei verfügbaren Barmittel für das fusionierende Unternehmen werden dort auf rund 179 Millionen Dollar geschätzt. Die Kredite und die Refinanzierung sind daher zentral für das Verständnis des Geschäftsmodells. <a href="https://www.sec.gov/Archives/edgar/data/1849635/000143774926038509/ex_1052565.htm">Trump Media, SEC-Unterlagen</a> · <a href="https://www.investors.com/news/trump-media-djt-stock-nuclear-fusion-tae-bitcoin-loans/">Investor’s Business Daily</a></p>
<p class="hl-copy">Im weiteren wirtschaftlichen Umfeld der Familie stehen World Liberty Financial, der Governance-Token WLFI und der Stablecoin USD1. Die Dolomite-Kredite aus unserem vorigen Abschnitt zeigen, wie mit WLFI besicherte Schulden und die Verfügbarkeit von USD1 zusammenhängen können. Bereits am 4. Dezember verlangten demokratische Abgeordnete eine Untersuchung entsprechender Vorgänge und wandten sich gegen eine endgültige Bankzulassung für World Liberty Financial. Trump Media und World Liberty Financial sind unterschiedliche Unternehmen, deren Kreise sich politisch und wirtschaftlich im Umfeld derselben Familie bewegen. <a href="https://headlight.dudelytics.com/ausgaben/2026-12-12/">Vorwochenausgabe und Quellen</a></p>
<p class="hl-copy">Das gefällt uns ganz und gar nicht. Wer die Regeln für eine Branche mitgestaltet, in der seine Familie wirtschaftlich aktiv ist, muss besonders strenge Regeln zu Offenlegung, Interessenkonflikten und unabhängiger Aufsicht akzeptieren. Coinbase und Blockchain.com haben ein legitimes Kreditgeschäft; wir wollen dabei genauso die Bedingungen, Gegenparteien und Sicherheiten nachvollziehen können wie bei jedem anderen Marktteilnehmer. Politiker sollten die Schiedsrichter des Spiels sein. Für den Fall, dass sie gleichzeitig ein Trikot tragen, brauchen wir sehr klare Regeln. Politische Nähe ersetzt jedenfalls keinen belegbaren produktiven Nutzen.</p>
<h3 id="europa-zieht-russlands-finanznetzwerken-die-stecker" class="topic-title">10. Europa zieht Russlands Finanznetzwerken die Stecker</h3>
<p class="hl-copy">Am 17. Dezember beschloss die EU ihr 22. Sanktionspaket gegen Russland. Laut Rat der EU werden die Maßnahmen ausgeweitet, Finanznetzwerke erneut ins Visier genommen und weitere Institutionen sowie Banken erfasst. Dazu gehören zusätzliche Beschränkungen für 64 Finanzinstitutionen und das Einfrieren von Vermögenswerten bei sechs Banken. Auch alternative Finanz- und Kryptokanäle wie das Netzwerk rund um A7 spielen eine Rolle; die Maßnahmen reichen bis zu Dienstleistern in Drittstaaten. Die EU verlängert ihre Maßnahmen zudem um drei Jahre. <a href="https://www.consilium.europa.eu/en/press/press-releases/2026/12/17/22nd-package-of-sanctions-eu-extends-sanctions-for-three-more-years-and-cuts-off-russia-s-financial-networks-revenue-streams-and-access-to-the-eu/">Rat der EU, 17. Dezember</a></p>
<p class="hl-copy">Für den produktiven Kryptomarkt ist das mehr als eine Meldung aus Brüssel. Grenzüberschreitende Überweisungen können Menschen und Unternehmen helfen, für die das traditionelle Finanzsystem teuer oder kaum zugänglich ist. Dieselbe Infrastruktur kann zur Umgehung von Sanktionen eingesetzt werden. Deshalb erwarten wir nachvollziehbare Regeln, wirksame Ermittlungen und konsequentes Vorgehen gegen die beteiligten Netzwerke. Ein gut funktionierender Zahlungsdienst muss technisch zugänglich sein und gleichzeitig seiner rechtlichen Verantwortung gerecht werden.</p>
<h3 id="stablecoin-regeln-amerika-und-europa-bauen-ihre-leitplanken" class="topic-title">11. Stablecoin-Regeln: Amerika und Europa bauen ihre Leitplanken</h3>
<p class="hl-copy">In den USA hat die Bankenaufsicht OCC am 14. Dezember das Antragsverfahren für Stablecoin-Emittenten geöffnet. Der GENIUS Act tritt am 18. Januar 2027 in Kraft; die konkrete Umsetzung umfasst auch Übergangsregelungen. Mit der neuen Führung im Kongress ab Januar wird auch die Frage nach einem erneuten Anlauf für den CLARITY Act interessant, nachdem das Vorhaben im September im Senat keine Mehrheit fand. Während der Kongress über die grundsätzliche Regulierung des Kryptomarkts streitet, macht die Aufsicht bereits konkrete Vorgaben für die Stablecoin-Infrastruktur. <a href="https://occ.gov/news-issuances/news-releases/2026/nr-occ-2026-115.html">OCC, 14. Dezember</a> · <a href="https://occ.gov/news-issuances/bulletins/2026/bulletin-2026-50.html">OCC-Umsetzungsregeln</a> · <a href="https://occ.gov/news-issuances/bulletins/2026/bulletin-2026-65.html">Übergangsregelungen</a></p>
<p class="hl-copy">Europa hat Anfang Januar ebenfalls einen wichtigen Termin: Die ESMA veröffentlichte am 8. Oktober ihre Erwartungen an MiCA-zugelassene Kryptodienstleister zum Umgang mit nicht konformen Stablecoins. Nach der vorgesehenen dreimonatigen Frist sollen ihre Dienstleistungen auf die Abwicklung beziehungsweise Glattstellung entsprechender Positionen begrenzt werden. Die Vorgabe stammt aus dem Oktober; ihre Frist rückt jetzt in unmittelbare Nähe. Für Kunden, Emittenten und Börsen ist klarer Marktzugang wichtig. <a href="https://www.esma.europa.eu/press-news/esma-news/esma-sets-out-supervisory-expectations-services-related-unauthorised">ESMA</a></p>
<p class="hl-copy">Parallel läuft die aus der letzten Woche bekannte Entwicklung rund um den digitalen Euro und Qivalis, das Gemeinschaftsunternehmen europäischer Banken, das bereits mit der schrittweisen Einführung seines Euro-Stablecoins begonnen hat. Beide Vorhaben haben unterschiedliche Rollen: öffentliches Zentralbankgeld auf der einen Seite und privat emittierte, regulierte Zahlungsmittel auf der anderen. Der Euro soll schließlich auch in einer digitalen Finanzwelt bequem verwendbar sein. <a href="https://qivalis.eu/press/news-de/qivalis-startet-schrittweise-einfuhrung-seines-euro-stablecoins">Qivalis</a> · <a href="https://headlight.dudelytics.com/ausgaben/2026-12-12/">Vorwochenausgabe</a></p>
<h3 id="brasilien-kundengeld-gehort-den-kunden" class="topic-title">12. Brasilien: Kundengeld gehört den Kunden</h3>
<p class="hl-copy">Am 15. Dezember verabschiedete der brasilianische Senat den Gesetzentwurf PL 4.932/2023. Kundenguthaben bei Anbietern virtueller Vermögenswerte sollen künftig getrennt vom Unternehmensvermögen verwahrt werden; im Insolvenzfall sollen sie den Kunden zustehen und nicht zur Begleichung von Unternehmensschulden verwendet werden. Jetzt liegt die Entscheidung beim Präsidenten, der das Gesetz unterzeichnen oder sein Veto einlegen kann. <a href="https://bitcoinmagazine.com/news/brazil-senate-passes-bill-to-ring-fence">Bitcoin Magazine</a> · <a href="https://coinmarketcap.com/academy/article/brazil-senate-crypto-customer-asset-segregation-bill">CoinMarketCap</a></p>
<p class="hl-copy">Wie bemerkenswert, dass wir nach all diesen Kryptojahren noch immer darüber sprechen müssen, wem die Vermögenswerte der Kunden eigentlich gehören. Brasilien geht einen vernünftigen Schritt: Wer Geld verwahrt, muss auch im eigenen Krisenfall nachweisen können, dass es fremdes Geld ist.</p>
<h2 id="gesellschaft-sicherheit-und-vertrauen" class="section-title">Gesellschaft – Sicherheit und Vertrauen</h2>
<h3 id="das-jahr-der-digitalen-bankrauber" class="topic-title">13. Das Jahr der digitalen Bankräuber</h3>
<p class="hl-copy">Chainalysis beziffert die 2026 bis Anfang Dezember erfassten Kryptodiebstähle auf rund zehn Milliarden Dollar, gegenüber 4,34 Milliarden im Vorjahr. Allein der Angriff auf Binance am 29. Oktober hatte laut Originalbericht ein Volumen von rund 6,40 Milliarden Dollar, also etwa 65 Prozent des erfassten Jahresschadens. Nordkorea zugerechnete Angreifer waren für <strong>86 Prozent der erfassten Verluste durch Hacks</strong> verantwortlich. Die Abgrenzung ist relevant: Die umfassendere Betrachtung beziffert deren gestohlene Mittel auf rund acht Milliarden Dollar. TRM Labs kommt mit einer anderen Erfassung auf knapp neun Milliarden Dollar insgesamt; sein Anteil für Nordkorea liegt bei etwa 83 Prozent. Der außergewöhnlich große Binance-Fall macht bei TRM rund 70 Prozent aus. <a href="https://www.chainalysis.com/blog/2027-crypto-crime-report-stolen-funds/">Chainalysis, Originalbericht</a> · <a href="https://www.trmlabs.com/resources/blog/a-record-year-for-crypto-hacks-with-nearly-usd-9-billion-stolen">TRM Labs, Originalbericht</a> · <a href="https://www.reuters.com/legal/government/crypto-thefts-double-10-billion-2026-after-record-binance-heist-researchers-say-2026-12-17/">Reuters, Vergleich beider Erhebungen</a></p>
<p class="hl-copy">Die Täter müssen nicht einmal die Kryptografie knacken, wenn sie sich Zugang zu den Systemen der Unternehmen verschaffen können. Das FBI machte am 17. Dezember auf das angebliche Technologieunternehmen CITA Lab aufmerksam. Hinter der Scheinfirma stehen dem FBI zufolge nordkoreanische Angreifer aus dem TraderTraitor-Umfeld. Über fingierte Bewerbungsverfahren und programmiertechnische Tests versuchen sie, Mitarbeiter von Krypto-Unternehmen dazu zu bringen, schädlichen Code auf ihren Rechnern auszuführen. KI-Technik könnte nach Einschätzung von TRM solche Angriffe zusätzlich unterstützen; ihr Anteil an den tatsächlich entstandenen Verlusten lässt sich bislang nicht quantifizieren. <a href="https://www.ic3.gov/PSA/2026/PSA261217">FBI-Warnung</a></p>
<p class="hl-copy">Wir investieren viel Zeit in die Diskussion, wie viele Milliarden Rechenschritte ein künftiger Angreifer für einen kryptografischen Angriff benötigt. Derweil schreibt uns womöglich einer auf LinkedIn eine freundliche Nachricht und lädt zum hochbezahlten Bewerbungsgespräch ein. Die Sicherheitsarchitektur hört beim Menschen an der Tastatur nicht auf.</p>
<h3 id="sicherheit-beginnt-vor-der-blockchain" class="topic-title">14. Sicherheit beginnt vor der Blockchain</h3>
<p class="hl-copy">Bei Ledger war in dieser Woche erneut ein Dienstleister die Schwachstelle: Beim Anbieter Yotpo wurden laut der Berichterstattung Kundendaten offengelegt. Nach Angaben zum Vorfall sind Zahlungsdaten und Wiederherstellungsphrasen nicht betroffen; mit den erbeuteten Kontakt- und personenbezogenen Informationen können Täter allerdings sehr überzeugende Betrugsmails schreiben. Das knüpft unmittelbar an unsere Berichterstattung über manipulierte Hardware-Wallets an. Wer sich eine sichere Wallet kauft, sollte auch die Bezugsquelle, den Einrichtungsprozess und den Umgang mit späteren Kontaktversuchen im Blick behalten. <a href="https://decrypt.co/385337/ledger-customer-data-exposed-Bitcoin-wallet-yotpo-breach">Decrypt</a></p>
<p class="hl-copy">Auch auf Protokollebene gab es Verluste. Initia stoppte am 16. Dezember nach einem Angriff im Bereich der MoveVM seine Blockproduktion vorübergehend. Die öffentlich geführten Schadensmeldungen sind unterschiedlich weit gefasst; SlowMist erfasst rund 3,47 Millionen Dollar, frühere Berichte nannten rund 2,70 Millionen. Bei Dymension wurden am 14. Dezember rund 379.000 Dollar entwendet. Wir erwarten in beiden Fällen eine nachvollziehbare Aufarbeitung der Fehler, der betroffenen Vermögenswerte und der Abhilfemaßnahmen. <a href="https://hacked.slowmist.io/?c=Blockchain">SlowMist – Incident-Übersicht</a></p>
<p class="hl-copy">Ein Fortschritt kommt aus Brasilien: Mercado Bitcoin hat am 17. Dezember nach rund 45 Tagen wieder Auszahlungen auf externe Wallets zugelassen. Der Angriff vom 2. November hatte nach Medienberichten einen Schaden von ungefähr 49 Millionen Dollar verursacht. Für Kunden ist die Wiederherstellung der Möglichkeit, selbst über ihre Guthaben zu verfügen, die wichtigste Nachricht. <a href="https://coinmarketcap.com/academy/article/mercado-bitcoin-crypto-withdrawals-resume-45-days-hack">CoinMarketCap</a></p>
<h2 id="der-dude-praxistest-krypto-im-echten-leben" class="section-title">Der Dude-Praxistest – Krypto im echten Leben</h2>
<figure class="foto right"><a href="https://commons.wikimedia.org/wiki/File:Trezor_Model_T.jpg"><img src="/assets/images/2026-12-19/photo-12.jpg" width="953" height="1270" alt="Trezor Model T mit Transaktionsbestätigung." decoding="async"></a><figcaption>Hardware-Wallet Trezor Model T. Beispielbild, kein Foto unseres Testgeräts. <span class="credit">Foto: FlippyFlink · <a href="https://commons.wikimedia.org/wiki/File:Trezor_Model_T.jpg">Commons</a> · <a href="https://creativecommons.org/publicdomain/zero/1.0/">CC0 1.0</a></span></figcaption></figure><p class="hl-copy">Unser Anliegen bei Dudelytics ist, uns auch selbst mit den Dingen zu beschäftigen, über die wir schreiben. Dazu gehören die Nutzung von Hardware-Wallets, Mining-Dienste und die tatsächliche Handhabung von Krypto. Bei einem Hardware-Wallet-Test interessiert uns insbesondere, wie verständlich die Einrichtung, die Sicherung und die Wiederherstellung sind und wie gut ein Gerät wichtige Transaktionsdetails anzeigt. Die Sicherheitsprüfung einer Wallet darf sich keinesfalls auf den schicken Bildschirm beschränken.</p>
<p class="hl-copy"><strong>Mining haben wir bei GoMining und Infinity im Blick.</strong> Bei GoMining beobachten wir laufende Erträge, die Energieeffizienz und Abzüge für den Betrieb; gerade jetzt ist die Entscheidung relevant, ob Erträge für weitere Rechenleistung verwendet werden oder tatsächlich als Ergebnis übrig bleiben. Bei Infinity beobachten wir den laufenden Zcash-Mining-Test und insbesondere, wie zuverlässig angezeigte Erträge tatsächlich ausgezahlt werden. Eine abgeschlossene Auszahlungsprüfung können wir für diesen Test noch nicht vorlegen. In künftigen Ausgaben vergleichen wir Bruttoertrag, tatsächliche Kosten, Nettoertrag, Gebühren bei Auszahlung und das ausgezahlte Guthaben für denselben Zeitraum. Das macht aus einer schönen Zahl in einer App einen nachvollziehbaren Praxistest. Die privaten Bestände oder Zugangsdaten unserer Testkonten gehören nicht in die Öffentlichkeit.</p>
<p class="hl-copy">Und genau dazu passt der aktuelle Hashprice von 22,14 Dollar je PH und Tag: Wer beispielsweise 100 TH/s betreibt, erzielt bei diesem Hashprice rechnerisch 2,21 Dollar Bruttoertrag am Tag. Damit sind sämtliche Kosten des Geräts beziehungsweise Dienstes noch zu begleichen. Ein Anbieter kann aus höherer Effizienz oder günstigerem Strom einen echten Vorteil ziehen; für den Nutzer zählt am Ende der Betrag, über den er verfügen kann. Dieser Rechenfall ist ein allgemeines Beispiel, kein gemessener Ertrag unserer Konten.</p>
<h2 id="zehn-fragen-der-vorwoche-was-ist-daraus-geworden" class="section-title">Zehn Fragen der Vorwoche – was ist daraus geworden?</h2>
<div class="table-scroll" tabindex="0" role="region" aria-label="Zehn Fragen der Vorwoche"><table>
<caption>Zehn Fragen der Vorwoche</caption><colgroup>
<col style="width: 50%">
<col style="width: 50%">
</colgroup>
<thead>
<tr class="header">
<th scope="col">Frage vom 12. Dezember</th>
<th scope="col">Unser Stand am 19. Dezember</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">1. Wie kommt Ethereum mit Hegotá voran?</th>
<td>Post-Quanten-Schwerpunkt präzisiert; Festschreibung des Umfangs am 29.12. Glamsterdam-Hauptnetz separat für 26.01.2027 angepeilt.</td>
</tr>
<tr class="even">
<th scope="row">2. Wie kommen Fireblocks und institutionelle Verwahrer voran?</th>
<td>Fireblocks arbeitet an einer gestaffelten Migration bis Ende 2027; Circle setzt März als Ziel für besonders sensible Schlüssel, Canton hat seinen ersten Hauptnetzschritt für den heutigen Samstag angesetzt.</td>
</tr>
<tr class="odd">
<th scope="row">3. Wo stehen Zcash, Algorand, Kaspa und Midnight?</th>
<td>Zcash NU8 aktiv, Algorand bietet mit Falcon eine konkrete technische Perspektive. Bei Kaspa und Midnight kein neuer, hinreichend belegter Meilenstein dieser Berichtswoche.</td>
</tr>
<tr class="even">
<th scope="row">4. Drehen die ETF-Flüsse, und wächst die Stablecoin-Liquidität?</th>
<td>BTC −902,40 Mio. $, ETH +47,70 Mio. $ in der Handelswoche; Stablecoin-Bestand am 19.12. laut DeFiLlama rund 277,32 Mrd. $, innerhalb derselben Datenserie −0,52 % über sieben Tage.</td>
</tr>
<tr class="odd">
<th scope="row">5. Profitieren RWA-Tokens von der guten Nachrichtenlage?</th>
<td>Der Sektor ist trotz neuer institutioneller Projekte das Schlusslicht: −0,88 % im aktuellen rollierenden Siebentagesfenster.</td>
</tr>
<tr class="even">
<th scope="row">6. Was macht die EZB?</th>
<td>Sie erhöhte den Einlagensatz auf 2,75 %. Damit bleibt der geldpolitische Druck auf riskante Anlagen bestehen.</td>
</tr>
<tr class="odd">
<th scope="row">7. Was passiert mit der deutschen Haltefrist?</th>
<td>Keine Kabinettsentscheidung vom 16.12.; nach Schäfflers Auskunft im laufenden Jahr nicht mehr erwartet.</td>
</tr>
<tr class="even">
<th scope="row">8. Wie entwickeln sich Sky, Maple und Dolomite?</th>
<td>Sky hat wieder einen empfindlichen Auszahlungspuffer, Maple deutlich mehr freie Liquidität; bei Dolomite verfolgen wir die weitere Rückzahlung und die freie Poolreserve.</td>
</tr>
<tr class="odd">
<th scope="row">9. Wie entwickelt sich Trump Media mit seinen Kreditsicherheiten?</th>
<td>Aktionäre haben der TAE-Fusion zugestimmt. Bitcoin-besicherte Refinanzierung bleibt eine wesentliche finanzielle Verpflichtung.</td>
</tr>
<tr class="even">
<th scope="row">10. Was wird aus der CRO-Vernichtung?</th>
<td>Abstimmung über Vorschlag 38 war bis zum 17.12. angesetzt. Das Quorum wurde laut Cronos erreicht; das endgültige Ergebnis war beim Abruf nicht auslesbar. Upgrade für den 12.01. vorgesehen.</td>
</tr>
</tbody>
</table>
</div><h2 id="was-wir-nachste-woche-beobachten" class="section-title">Was wir nächste Woche beobachten</h2>
<ul>
<li>Kann die Erholung des produktiven Markts über die Feiertage Bestand haben, insbesondere gegenüber dem Gesamtmarkt ohne Stablecoins?</li>
<li>Verfestigen sich die positiven Ether-ETF-Flüsse, und endet der Abbau des Stablecoin-Bestands?</li>
<li>Welche der angekündigten quantenresistenten Verfahren sind im laufenden Betrieb tatsächlich nutzbar, und wie wird die Migration praktisch organisiert?</li>
<li>Bleiben die Auszahlungsreserven bei Maple und Sky auch bei weiteren Entnahmen verfügbar? Wie entwickeln sich die Rückzahlungen bei Dolomite und die neue Aave-Risikosteuerung?</li>
<li>Wie gehen die CRO-Abstimmung und die Umsetzung aus? Wie finanzieren Bitcoin-Treasury-Unternehmen weiterhin ihre laufenden Verpflichtungen?</li>
<li>Und natürlich bleiben die deutsche Haltefrist sowie die bevorstehenden amerikanischen und europäischen Stablecoin-Regeltermine auf unserer Liste.</li>
</ul>
<h2 id="wirtschaft-1" class="section-title">Wirtschaft</h2>
<h3 id="das-gute-zum-schluss-die-infrastruktur-wachst" class="topic-title">15. Das Gute zum Schluss: Die Infrastruktur wächst</h3>
<p class="hl-copy">Zum Abschluss dieser Woche haben wir ein paar ausgesprochen schöne Beispiele dafür, warum wir den produktiven Kryptomarkt so spannend finden. Denn hier bewegt sich einiges, während die Leute draußen über den Kurs ihrer Bitcoins diskutieren.</p>
<p class="hl-copy">Zunächst hat die Kraken-Muttergesellschaft Payward ihr Angebot xPO vorgestellt. Damit sollen Anleger über Token wirtschaftlich an der Kursentwicklung von ausgewählten nicht börsennotierten Unternehmen teilhaben können. Die Token stellen Schuldverpflichtungen von Payward dar und verleihen keine Eigentums- oder Stimmrechte an den zugrunde liegenden Unternehmen. Das angekündigte Ziel liegt bei einem Volumen von einer Milliarde Dollar. In den USA, der EU und Großbritannien steht dieses Angebot vorerst nicht zur Verfügung. Ein interessanter technischer Vertriebskanal also, dessen rechtliche Konstruktion und Emittentenrisiko beim Verständnis des Produkts dazugehören. Coinbase-Chef Brian Armstrong wiederum bezeichnete seine Firma am Donnerstag als Unternehmen für KI-gestützte Finanzanwendungen, sogenannte Agentic Finance: Digitale Assistenten sollen zunehmend selbstständig Finanzvorgänge ausführen können. <a href="https://blog.kraken.com/news/introducing-xpos">Kraken</a> · <a href="https://www.theblock.co/news/business/2026-12-17-coinbase-ceo-brian-armstrong-declares-agentic-finance-456043">The Block</a></p>
<p class="hl-copy">Die U.S. Bank wickelte nach eigener Mitteilung erstmals eine Fondszeichnung mit einem Stablecoin ab. Die Einzahlung erfolgte in USDC. Solche Abläufe verbinden bestehende Finanzprodukte mit einer neuen Zahlungs- und Abwicklungsinfrastruktur. Dabei interessiert uns insbesondere, wie häufig solche Verfahren künftig zum Einsatz kommen und welche Zeit- und Kostenvorteile sie in der Praxis liefern. <a href="https://ir.usbank.com/news-events/news/news-details/2026/U-S--Bank-Completes-Its-First-Stablecoin-Enabled-Fund-Subscription/default.aspx">U.S. Bank</a></p>
<figure class="foto ezb left"><a href="https://commons.wikimedia.org/wiki/File:Dcentre_racks.jpg"><img src="/assets/images/2026-12-19/photo-13.jpg" width="644" height="425" alt="Reihen von Server-Racks in einem Rechenzentrum." decoding="async"></a><figcaption>Serverinfrastruktur in einem Rechenzentrum. Symbolbild, kein AWS-Standort. <span class="credit">Foto: Lgate74 · <a href="https://commons.wikimedia.org/wiki/File:Dcentre_racks.jpg">Commons</a> · <a href="https://creativecommons.org/licenses/by/3.0/">CC BY 3.0</a></span></figcaption></figure><p class="hl-copy">Und jetzt kommt Chainlink ins Spiel. Amazon Web Services hat diese Woche gezeigt, wie sich mit AWS und der Chainlink Runtime Environment überprüfbare Kontrollen für tokenisierte Vermögenswerte umsetzen lassen. Die beteiligten Systeme können überprüfbare Aussagen aus der Cloud in Prozesse rund um tokenisierte Assets einbinden. Für Banken und andere Institutionen, die Vorgänge automatisieren müssen und zugleich Rechenschaft darüber ablegen sollen, ist das eine konkrete Anwendung. Genau diese Funktion erfüllt die Infrastruktur von Chainlink: verschiedene Systeme verbinden und die für Transaktionen notwendigen Informationen verlässlich verfügbar machen. <a href="https://aws.amazon.com/blogs/web3/verifiable-controls-for-tokenized-assets-with-aws-and-the-chainlink-runtime-environment/">AWS Web3 Blog, 17. Dezember</a></p>
<p class="hl-copy">Auch die Banque de France und Euroclear treiben die Nutzung verteilter Register im Markt für kurzfristige französische Unternehmensfinanzierungen voran. Am 15. Dezember kündigten sie die Weiterentwicklung des Pythagore-Projekts an. Tokenisierte Geldmarktpapiere des NEU-CP-Marktes sollen unter Nutzung des Pontes-Systems gegen Zentralbankgeld abgewickelt werden können. Dabei geht es um einen Markt in einer Größenordnung von rund 300 Milliarden Euro; acht Emittenten sind für die weitere Umsetzung vorgesehen. Wenn Wertpapier und Zahlung in einem abgestimmten Vorgang abgewickelt werden, kann dies die bisherige Abwicklungsinfrastruktur effizienter machen. <a href="https://www.banque-france.fr/en/press-release/banque-de-france-and-euroclear-bring-tokenised-commercial-paper-market">Banque de France, 15. Dezember</a></p>
<p class="hl-copy">Genau da liegt unsere Überzeugung: Menschen brauchen Werkzeuge, mit denen sie Geld bewegen, Verträge erfüllen, Daten sicher austauschen und wirtschaftliche Werte zuverlässig verwalten können. Wer solche Werkzeuge baut, schafft einen realen Nutzen. Wenn es den Projekten gelingt, aus diesem Nutzen nachhaltig wirtschaftlichen Wert für ihre Netzwerke und ihre Token zu entwickeln, haben sie eine Perspektive über die nächste grüne oder rote Kerze hinaus.</p>
<p class="hl-copy">Und wer gerade noch im Keller nach seiner Bitcoin-Festplatte sucht: Lass dir Zeit beim Aufräumen. Aber nicht zu viel.</p>
<p class="hl-copy">Bleib neugierig, Dude. Bis nächste Woche!</p>
<hr>
<div class="source-notes" data-markdown="1">
<p><strong>Quellen und Datenstand</strong></p>
<p>Herausgeber: Dudelytics · Rohdatenanbieter der Dudelytics-Indizes: CoinGecko. Die jeweils verwendeten Nachrichten-, Forschungs- und Unternehmensquellen sind unmittelbar am betreffenden Abschnitt verlinkt. Weitere Datengrundlagen: <a href="https://dudelytics.com/dpmi/data/">Dudelytics öffentliche DPMI-Daten und Methodik</a>, <a href="https://github.com/Dudelytics/dpmi-public-data">öffentliches Datenarchiv</a>, <a href="https://dudelytics.com/dpmi/">Index Family</a>, <a href="https://headlight.dudelytics.com/ausgaben/2026-12-12/">Headlight vom 12. Dezember</a>, <a href="https://defillama.com/stablecoins?chartView=pie">DeFiLlama Stablecoin-Marktkapitalisierung</a>, <a href="https://farside.co.uk/btc/">Farside BTC</a>, <a href="https://farside.co.uk/eth/">Farside ETH</a>.</p>
<p><strong>Zeitfenster der eigenen Daten (UTC):</strong></p>
<div class="table-scroll" tabindex="0" role="region" aria-label="Quellzeiten und Methodik"><table>
<caption>Quellzeiten und Methodik</caption><colgroup>
<col style="width: 25%">
<col style="width: 25%">
<col style="width: 25%">
<col style="width: 25%">
</colgroup>
<thead>
<tr class="header">
<th scope="col">Datensatz</th>
<th scope="col">Quellzeit Beginn bzw. früherer Einzelstand</th>
<th scope="col">Quellzeit Ende bzw. aktueller Einzelstand</th>
<th scope="col">Methode</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">Haupt-DPMI Wochenleitzahl</th>
<td>11.12.2026, 23:57:12</td>
<td>18.12.2026, 23:57:15</td>
<td>DPMI-1.0 / DPMI-BENCH-1.3</td>
</tr>
<tr class="even">
<th scope="row">Benchmark-Ansicht 7T</th>
<td>eigene beobachtete Startbasis der 7T-Ansicht</td>
<td>Stichtag 19.12.2026, 00:00; beobachtet 00:22:30</td>
<td>DPMI-BENCH-1.3</td>
</tr>
<tr class="odd">
<th scope="row">Sektoren</th>
<td>rollierende beobachtete 7-Tage-Referenz des Endpunkts</td>
<td>19.12.2026, 12:02:18</td>
<td>DPMI-SF-1.1</td>
</tr>
<tr class="even">
<th scope="row">F&amp;G und DVIX, archivierte Einzelstände</th>
<td>12.12.2026, 14:57:12</td>
<td>19.12.2026, 05:32:17</td>
<td>DPMI-FG-0.3 / DVIX-0.3</td>
</tr>
<tr class="odd">
<th scope="row">F&amp;G aktuell</th>
<td>—</td>
<td>19.12.2026, 12:02:18</td>
<td>DPMI-FG-0.3</td>
</tr>
<tr class="even">
<th scope="row">Haupt-DPMI, HQ, DVIX aktuelle öffentliche Anzeige</th>
<td>—</td>
<td>19.12.2026, 12:07 (Anzeige minutengenau)</td>
<td>DPMI-1.0 / DPMI-HQ-1.0 / DVIX-0.3</td>
</tr>
</tbody>
</table>
</div><p>Der Haupt-DPMI-Startwert wurde am 12.12. um 00:17:40 UTC beobachtet und um 14:59:14 archiviert; der Endwert wurde am 19.12. um 00:22:30 beobachtet und um 05:35:29 archiviert. Berechnung der Wochenveränderung aus ungerundeten veröffentlichten Indexständen. Die <a href="https://github.com/Dudelytics/dpmi-public-data/blob/7f1a1142a7e4bf12a24a6694d7809d7c31f5bab8/data/2026-12-12/benchmark-dpmi.json">fixierte Startdatei</a> und <a href="https://github.com/Dudelytics/dpmi-public-data/blob/ee065f379bb9659aefc7b5a7239f35b2fb6b5d7b/data/2026-12-19/benchmark-dpmi.json">fixierte Enddatei</a> wurden über GitHub geprüft. Archivierte Stimmungs- und Stressstände: <a href="https://github.com/Dudelytics/dpmi-public-data/blob/7f1a1142a7e4bf12a24a6694d7809d7c31f5bab8/data/2026-12-12/fear-greed.json">F&amp;G 12.12.</a>, <a href="https://github.com/Dudelytics/dpmi-public-data/blob/ee065f379bb9659aefc7b5a7239f35b2fb6b5d7b/data/2026-12-19/fear-greed.json">F&amp;G 19.12.</a>, <a href="https://github.com/Dudelytics/dpmi-public-data/blob/7f1a1142a7e4bf12a24a6694d7809d7c31f5bab8/data/2026-12-12/dvix.json">DVIX 12.12.</a>, <a href="https://github.com/Dudelytics/dpmi-public-data/blob/ee065f379bb9659aefc7b5a7239f35b2fb6b5d7b/data/2026-12-19/dvix.json">DVIX 19.12.</a>. Die Sektorbreite umfasst sieben Sektoren; eine Einzelcoin-Wochenbreite wird in dieser Ausgabe nicht ausgewiesen. ETF-Daten beziehen sich auf abgeschlossene US-Handelstage 14.–18. Dezember. Die Kreditpoolwerte sind Liquiditätsmomentaufnahmen. Redaktionsstand: 19. Dezember 2026, nach der aktuellen Samstagsmessung um 13:07 Uhr MEZ.</p>
<p>Dudelytics veröffentlicht seine Analysen kostenlos. Die Einordnung ist redaktionelle Information und keine Anlageberatung.</p>
<p>Archivquellen der DPMI-Verlaufsgrafik (Stichtage): <a href="https://github.com/Dudelytics/dpmi-public-data/blob/7f1a1142a7e4bf12a24a6694d7809d7c31f5bab8/data/2026-12-12/benchmark-dpmi.json">12.12.</a> · <a href="https://github.com/Dudelytics/dpmi-public-data/blob/8884e16526da6593525cc22e7e74e9a120da5723/data/2026-12-13/benchmark-dpmi.json">13.12.</a> · <a href="https://github.com/Dudelytics/dpmi-public-data/blob/00ee41843826f0d00a7fa865b78033e40f50a5f7/data/2026-12-14/benchmark-dpmi.json">14.12.</a> · <a href="https://github.com/Dudelytics/dpmi-public-data/blob/061d312878e675779a3b3d248b0c6f673dd618bd/data/2026-12-15/benchmark-dpmi.json">15.12.</a> · <a href="https://github.com/Dudelytics/dpmi-public-data/blob/2416a0d1e5472bd3b06cb4ae22435db8217065b4/data/2026-12-16/benchmark-dpmi.json">16.12.</a> · <a href="https://github.com/Dudelytics/dpmi-public-data/blob/fcbe470a129fc68409648099f18fc6e7667ae7b0/data/2026-12-17/benchmark-dpmi.json">17.12.</a> · <a href="https://github.com/Dudelytics/dpmi-public-data/blob/72bc45d76205b030f4b295883a16181f390421c7/data/2026-12-18/benchmark-dpmi.json">18.12.</a> · <a href="https://github.com/Dudelytics/dpmi-public-data/blob/ee065f379bb9659aefc7b5a7239f35b2fb6b5d7b/data/2026-12-19/benchmark-dpmi.json">19.12.</a>.</p></div>
</div>
