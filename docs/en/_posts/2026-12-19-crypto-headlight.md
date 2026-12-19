---
layout: "post"
title: "From crypto panic to crypto management"
lang: "en"
date: "2026-12-19 13:07:00 +0100"
period: "12–19 December 2026"
data_as_of: "19 Dec 2026 · 13:07 CET / 12:07 UTC"
methodology: "DPMI-BENCH-1.3"
translation_key: "2026-12-19"
translation_url: "/ausgaben/2026-12-19/"
permalink: "/en/editions/2026-12-19/"
description: "Bitcoin’s key migration, the productive market compared, lending pools and security."
discussion_url: "https://github.com/Dudelytics/krypto-headlight/discussions"
---

<div class="hl51 hl50" lang="en" markdown="0"><p class="issue-meta"><em>The weekly state of the productive crypto market · 19 December 2026 · Week 51 · Reporting period: 12–19 December 2026</em></p>
<p class="deck">Your Saturday. Your Headlight.</p>
<p class="hl-copy">Good morning, fellow Dudes.</p>
<h2 id="die-woche-in-drei-satzen" class="section-title">The week in three sentences</h2>
<p class="hl-copy">Two weeks ago the crypto market nearly threw in the towel at the first serious warning of new attacks on its cryptography; now developers are rolling up their sleeves. While Bitcoin investors and mining companies groan under the withdrawal of capital, parts of the productive market are finding their feet again and, above all, delivering solutions. We look at who is actually getting their digital house in order, who finds other people's money while tidying up, and why quite a few things are going rather well even in this vale of tears.</p>
<h2 id="in-dieser-ausgabe" class="section-title">In this edition</h2>
<ol type="1" class="toc">
<li><a href="#bitcoin-die-eigentumsfrage-hinter-waystone">Bitcoin: The ownership question behind Waystone</a></li>
<li><a href="#wer-bekommt-den-schlusselwechsel-hin">Who can pull off the key migration?</a></li>
<li><a href="#stablecoins-das-geld-findet-seinen-alltag">Stablecoins: Money finds its place in everyday life</a></li>
<li><a href="#der-produktive-markt-wer-gewinnt-den-vergleich">The productive market: Who wins the comparison?</a></li>
<li><a href="#fonds-zinsen-und-die-sache-mit-den-milliardenverlusten">Funds, interest rates and those billions in losses</a></li>
<li><a href="#bitcoin-treasuries-und-mining-die-rechnung-kommt">Bitcoin treasuries and mining: The bill comes due</a></li>
<li><a href="#sky-maple-dolomite-aave-und-cronos-wer-halt-seine-versprechen">Sky, Maple, Dolomite, Aave and Cronos: Who keeps their promises?</a></li>
<li><a href="#deutschland-die-haltefrist-und-das-politische-schweigen">Germany: The holding period and political silence</a></li>
<li><a href="#das-krypto-imperium-im-umfeld-der-trumps">The crypto empire around the Trumps</a></li>
<li><a href="#europa-zieht-russlands-finanznetzwerken-die-stecker">Europe pulls the plug on Russia's financial networks</a></li>
<li><a href="#stablecoin-regeln-amerika-und-europa-bauen-ihre-leitplanken">Stablecoin rules: America and Europe build their guardrails</a></li>
<li><a href="#brasilien-kundengeld-gehort-den-kunden">Brazil: Customers' money belongs to customers</a></li>
<li><a href="#das-jahr-der-digitalen-bankrauber">The year of the digital bank robbers</a></li>
<li><a href="#sicherheit-beginnt-vor-der-blockchain">Security starts before the blockchain</a></li>
<li><a href="#das-gute-zum-schluss-die-infrastruktur-wachst">The good news to finish: Infrastructure is growing</a></li>
</ol>
<h2 id="gesellschaft" class="section-title">Society</h2>
<h3 id="bitcoin-die-eigentumsfrage-hinter-waystone" class="topic-title">1. Bitcoin: The ownership question behind Waystone</h3>
<figure class="foto right"><a href="https://commons.wikimedia.org/wiki/File:Quantum_lab_%2853804358991%29.jpg"><img src="/assets/images/2026-12-19/photo-00.jpg" width="960" height="768" alt="Cryogenic equipment at Oak Ridge National Laboratory." decoding="async"></a><figcaption>Cryogenic equipment in a quantum laboratory, 2020. Illustrative image. Photo: Oak Ridge National Laboratory · <a href="https://commons.wikimedia.org/wiki/File:Quantum_lab_%2853804358991%29.jpg">Commons</a> · <a href="https://creativecommons.org/licenses/by/2.0/">CC BY 2.0</a></figcaption></figure><p class="hl-copy">The crash at the beginning of December brought a question from the cryptographic literature straight into the living rooms of the Bitcoin community: how do we protect our funds if the digital signatures used today can eventually be forged? It is a decidedly practical question. Anyone intending to hold Bitcoin for decades needs to trust that the network can still distinguish between the owner and a thief decades from now.</p>
<p class="hl-copy">On 17 December, Bitcoin developers around Pieter Wuille presented a revised version of the Waystone proposal, covering new signature schemes and a gradual transition. One subject of debate was the so-called Tripwire: a mechanism designed to disable the <strong>new P-521 signature paths</strong> if the elliptic curve in question were compromised. This mechanism was removed from the revised version. The secp256k1 signatures in use today are unaffected by this particular change. As far as the developers have publicly stated, they know of no concrete attack on Bitcoin's current signatures; they aim to develop proposals for the next steps by the end of January. <a href="https://delvingbitcoin.org/t/waystone-bitcoin-cryptography-upgrade-proposal/3789">Waystone proposal</a> · <a href="https://bitcoinops.org/en/newsletters/2026/12/18/">Bitcoin Optech</a></p>
<p class="hl-copy">The real explosive issue is ownership. Someone who takes their old keys out of a safe in five or ten years needs a clear route to a new protection scheme. At the same time, obsolete signature technology cannot remain an attack vector forever. The transition has already begun: CryptoQuant puts Bitcoin holdings with publicly visible keys at 6.35 million BTC on 13 December, or 31.60% of the circulating supply. According to the research, that amount fell by about 919,000 BTC between 3 and 13 December alone. <a href="https://cryptoquant.com/insights/research/6b2169d9aad5066d9a4864fc-15-December-2026-A-Quantum-Migration-Exposed-Bitcoin-Falls-by-10-M">CryptoQuant, 15 December</a> On Bitcoin, the matter rests on consensus among independent participants. Fortunately, there is no person in charge who can simply order an update for everyone on Monday morning. In this case, though, one finds oneself looking for that person a little desperately.</p>
<h3 id="wer-bekommt-den-schlusselwechsel-hin" class="topic-title">2. Who can pull off the key migration?</h3>
<p class="hl-copy">The good news this week is that technical work is actually underway. <strong>Ethereum</strong> is focusing its Hegotá upgrade more squarely on post-quantum security; the scope is scheduled to be finalised on 29 December. The separate Glamsterdam upgrade reached the Hoodi testnet on 15 December, with its mainnet target set for 26 January 2027. These workstreams run in parallel. Ethereum is also working on account security and longer-term changes at network level. <a href="https://blog.ethereum.org/2026/12/01/glamsterdam-hoodi-reschedule">Ethereum Foundation</a> · <a href="https://www.ethereuminstitutional.org/insights/hegota-narrows-to-post-quantum">Hegotá</a> · <a href="https://www.galaxy.com/insights/research/ethereum-post-quantum-pqai-upgrade-hegota-pq-orbit-pq-gasper-leansphincss-leanxmss-2027">Galaxy Research</a></p>
<p class="hl-copy"><strong>Solana</strong> has brought forward its target for quantum-resistant signatures, including at the consensus layer, to February 2027. Tools already available, such as the post-quantum multisignature solution from Squads, show how individual applications can be secured sooner. <strong>Zcash</strong> is a tangible step further along: NU8 has been live since 17 December. Its new transparent Bonsai address scheme offers optional quantum-resistant signatures. <strong>Algorand</strong> is already working on native quantum-resistant accounts using Falcon-1024; the Pera integration makes this tangible for wallet users too. These are advances at different layers of the architecture, from new account types to planned consensus changes. <a href="https://solana.com/news/solana-accelerates-post-quantum-roadmap-to-february-including-consensus">Solana</a> · <a href="https://zfnd.org/nu8-is-live-post-quantum-signatures-arrive-on-zcash-mainnet">Zcash Foundation</a> · <a href="https://algorand.co/blog/pq-matters-december-2026">Algorand</a></p>
<p class="hl-copy">Service providers are moving too. On 17 December Binance reported that around 80% of its planned technical upgrades in this workstream were complete. Selected internal systems are to be migrated by the end of January; by the end of March the exchange intends to move suitable cold-wallet holdings to single-use addresses with previously undisclosed keys. Binance will organise the necessary steps for customers whose assets it holds. Fireblocks plans to migrate its platform and wallet signatures in stages by the end of 2027. Circle has set 31 March as its target for particularly sensitive keys. Canton scheduled mainnet activation of ML-DSA-65 for this Saturday, allowing participants to switch voluntarily to compatible signatures. Confirmation of actual mainnet activation was still pending at our editorial cutoff. <a href="https://www.binance.com/en/blog/security/768346706624897972">Binance</a> · <a href="https://www.fireblocks.com/blog/post-quantum-readiness-roadmap">Fireblocks</a> · <a href="https://www.circle.com/blog/circles-post-quantum-readiness-targets">Circle</a> · <a href="https://canton.foundation/canton-network-fast-tracks-its-first-post-quantum-upgrade-for-onchain-finance/">Canton Foundation</a></p>
<p class="hl-copy">These are the milestones against which we will measure projects: announcement, testnet, genuinely available protection, address migration and ultimately the full transition. Anyone selling confidence in digital ownership rights must be able to explain how that confidence will hold up tomorrow.</p>
<h3 id="stablecoins-das-geld-findet-seinen-alltag" class="topic-title">3. Stablecoins: Money finds its place in everyday life</h3>
<figure class="foto ezb left"><a href="https://commons.wikimedia.org/wiki/File:Contactless-payment.jpg"><img src="/assets/images/2026-12-19/photo-01.jpg" width="1280" height="960" alt="Contactless card payment terminal." decoding="async"></a><figcaption>Contactless payment at a terminal. Illustrative image; no evidence of a stablecoin payment. Photo: SirRuddy · <a href="https://commons.wikimedia.org/wiki/File:Contactless-payment.jpg">Commons</a> · <a href="https://creativecommons.org/licenses/by-sa/4.0/">CC BY-SA 4.0</a></figcaption></figure><p class="hl-copy">While we marvel at the red numbers, other people are actually spending their stablecoins. CryptoRank measured $1.06 billion in November volume across the stablecoin cards it tracks. The first 16 days of December already accounted for $553 million, including $283 million in USDC.</p>
<details class="data-details"><summary>Data table: Card payments in November and December</summary><div class="table-scroll" tabindex="0" role="region" aria-label="Kartenzahlungen: November und Dezember"><table>
<caption>Card payments in November and December</caption><thead>
<tr class="header">
<th scope="col">Period</th>
<th style="text-align: right;" scope="col">Recorded card volume</th>
<th style="text-align: right;" scope="col">Per day</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">November, 30 days</th>
<td style="text-align: right;">$1.06bn</td>
<td style="text-align: right;">$35.33m</td>
</tr>
<tr class="even">
<th scope="row">1–16 December</th>
<td style="text-align: right;">$553m</td>
<td style="text-align: right;">$34.56m</td>
</tr>
</tbody>
</table>
</div></details><p class="hl-copy">At the same daily pace, December would reach around $1.07 billion. Usage has so far held at November levels. The statistics do not tell us whether someone is paying for a coffee, booking a holiday or settling the bill for a new computer. They do tell us that people are using a payment instrument. And that is exactly where things get interesting for us. <a href="https://cryptorank.io/insights/analytics/stablecoin-card-spending-november-2026">CryptoRank, 18 December</a></p>
<p class="hl-copy">This is why Dudelytics now has the <strong>Dudelytics Currency Market Index, DCMI</strong> alongside the DPMI family. It tracks price movements in selected crypto currency and payment tokens, providing our own perspective on the value-transfer market, complemented by external data on actual use. At midday on Saturday it stands at 90.36 points. We keep an eye on both sides: what do investors value on the exchange, and what services do people use away from it? <a href="https://dudelytics.com/dpmi/">Dudelytics Index Family</a></p>
<figure class="chart"><a href="https://dudelytics.com/dpmi/"><img src="/assets/images/2026-12-19/chart-02-en.svg" width="880" height="350" alt="DCMI 90.36 points. Card payments: $35.33m per day in November and $34.56m per day from 1–16 December." decoding="async"></a><figcaption>DCMI: index level · *December: 1–16 Dec · Card volume: CryptoRank · <a href="https://dudelytics.com/dpmi/">View data</a></figcaption></figure><h2 id="wirtschaft" class="section-title">Economy</h2>
<h3 id="der-produktive-markt-wer-gewinnt-den-vergleich" class="topic-title">4. The productive market: Who wins the comparison?</h3>
<p class="hl-copy">Our core thesis at Dudelytics is that a network, protocol or service solving a real problem can carve out a valuable economic role over the long term. Whether and to what extent that value accrues to token holders is part of the analysis; this is why we developed our DPMI Holder Quality alongside the flagship DPMI. Both indices help us measure developments in this productive universe systematically and test its strength in the market.</p>
<p class="hl-copy"><strong>The week's headline figure: our flagship DPMI rises 2.40%, from 78.29 to 80.16 points.</strong> We use the two archived benchmark observations around midnight on 12 and 19 December. The underlying prices were recorded just under three minutes before midnight in each case. <a href="https://github.com/Dudelytics/dpmi-public-data/blob/7f1a1142a7e4bf12a24a6694d7809d7c31f5bab8/data/2026-12-12/benchmark-dpmi.json">Starting value</a> · <a href="https://github.com/Dudelytics/dpmi-public-data/blob/ee065f379bb9659aefc7b5a7239f35b2fb6b5d7b/data/2026-12-19/benchmark-dpmi.json">Ending value</a></p>
<figure class="chart"><a href="https://dudelytics.com/dpmi/?benchmark_range=7d"><img src="/assets/images/2026-12-19/chart-03-en.svg" width="880" height="420" alt="Eight measured index levels: 12 Dec 78.29, 13 Dec 78.52, 14 Dec 79.21, 15 Dec 76.40, 16 Dec 75.83, 17 Dec 75.62, 18 Dec 77.83, 19 Dec 80.16; weekly gain 2.40%." decoding="async"></a><figcaption>Eight archived daily observations, with the price source time around 23:57 UTC the preceding day. The line connects measured daily points. · <a href="https://dudelytics.com/dpmi/?benchmark_range=7d">View data</a></figcaption></figure><p class="hl-copy">How does the productive market fare against the market as a whole? We use our public seven-day benchmark view and subtract stablecoins from market capitalisation. Their outstanding supply is interesting as a measure of liquidity; including them in the price comparison would dilute movements in risky crypto assets.</p>
<figure class="chart"><a href="https://dudelytics.com/dpmi/?benchmark_range=7d"><img src="/assets/images/2026-12-19/chart-04-en.svg" width="880" height="488" alt="Flagship DPMI +2.09%, total market excluding stablecoins −1.66%, Bitcoin −3.99%. Lead of 3.75 and 6.08 percentage points respectively." decoding="async"></a><figcaption>The same rolling benchmark view for all three series; its own starting base, separate from the headline weekly figure. · <a href="https://dudelytics.com/dpmi/?benchmark_range=7d">View data</a></figcaption></figure><details class="data-details"><summary>Data table: Direct market comparison · 7 days</summary><div class="table-scroll" tabindex="0" role="region" aria-label="Direkter Marktvergleich · 7 Tage"><table>
<caption>Direct market comparison · 7 days</caption><colgroup>
<col style="width: 42%">
<col style="width: 57%">
</colgroup>
<thead>
<tr class="header">
<th scope="col">Comparison · Public 7-day view to 19 Dec, 00:22 UTC</th>
<th style="text-align: right;" scope="col">Change</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">Flagship DPMI</th>
<td style="text-align: right;">+2.09 %</td>
</tr>
<tr class="even">
<th scope="row">Total market excluding stablecoins</th>
<td style="text-align: right;">−1.66 %</td>
</tr>
<tr class="odd">
<th scope="row">Bitcoin</th>
<td style="text-align: right;">−3.99 %</td>
</tr>
<tr class="even">
<th scope="row">DPMI lead over the market excluding stablecoins</th>
<td style="text-align: right;"><strong>3.75 percentage points</strong></td>
</tr>
<tr class="odd">
<th scope="row">DPMI lead over Bitcoin</th>
<td style="text-align: right;"><strong>6.08 percentage points</strong></td>
</tr>
</tbody>
</table>
</div></details><p class="hl-copy">The public view has its own starting base, so its +2.09% sits alongside the fixed weekly headline figure of +2.40%. In the direct comparison, the flagship DPMI beats both Bitcoin and the market excluding stablecoins this week. The total market benchmark ends at $1.46 trillion. <a href="https://dudelytics.com/dpmi/?benchmark_range=7d">DPMI benchmark, 7 days</a></p>
<p class="hl-copy">For individual coin comparisons, the completed daily prices from CoinGlass provide another consistent reference. From the 11 December close to the 18 December close, Bitcoin fell from $46,930.40 to $45,702.80 (−2.62%), while Ether rose from $1,448.60 to $1,514.80 (+4.57%). Ether outperforms our headline weekly figure (+2.40%) in this comparison. <a href="https://www.coinglass.com/currencies/BTC/historical-data/2026">Bitcoin daily prices</a> · <a href="https://www.coinglass.com/currencies/ETH/historical-data/2026">Ether daily prices</a></p>
<p class="hl-copy">The recovery continues on Saturday: the published flagship DPMI stands at 82.16 points at 13:07 CET (+4.15% over its rolling seven days), and DPMI Holder Quality at 83.46 (+5.59%). HQ's gain is 1.44 percentage points higher in this rolling comparison. Here, too, we see the importance of an economic connection between a token and the actual performance of its protocol. The pressures accumulated in the crypto market over the preceding weeks are still far from resolved.</p>
<figure class="chart"><a href="https://dudelytics.com/dpmi/"><img src="/assets/images/2026-12-19/chart-05-en.svg" width="880" height="385" alt="Flagship DPMI 82.16 points, up 4.15%. DPMI HQ 83.46 points, up 5.59%. HQ ahead by 1.44 percentage points." decoding="async"></a><figcaption>Simultaneous public Saturday readings; rolling seven-day window. · <a href="https://dudelytics.com/dpmi/">View data</a></figcaption></figure><h4 id="die-sektoren-defi-fuhrt-rwa-bleibt-zuruck">The sectors: DeFi leads, RWA lags</h4>
<p class="hl-copy">The seven sectors reveal where the recovery is moving. Our current public dataset uses observed seven-day changes ending on 19 December at 12:02 UTC (13:02 CET). It therefore includes Saturday morning trading and is separate from the midnight comparison above.</p>
<figure class="chart"><a href="https://dudelytics.com/data/dpmi/sector-family.php"><img src="/assets/images/2026-12-19/chart-06-en.svg" width="880" height="535" alt="Sector changes: DeFi +11.47%, AI +9.27%, smart contract platforms +4.04%, interoperability +3.51%, DePIN +2.99%, privacy and ZK +1.60%, RWA −0.88%." decoding="async"></a><figcaption>Six sectors in positive territory. Separate rolling seven-day window, including Saturday morning. · <a href="https://dudelytics.com/data/dpmi/sector-family.php">View data</a></figcaption></figure><details class="data-details"><summary>Data table: DPMI sectors · 7 days</summary><div class="table-scroll" tabindex="0" role="region" aria-label="DPMI-Sektoren · 7 Tage"><table>
<caption>DPMI sectors · 7 days</caption><thead>
<tr class="header">
<th scope="col">DPMI sector</th>
<th style="text-align: right;" scope="col">Index level</th>
<th style="text-align: right;" scope="col">7-day change</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">Decentralised finance (DeFi)</th>
<td style="text-align: right;">70.25</td>
<td style="text-align: right;"><strong>+11.47 %</strong></td>
</tr>
<tr class="even">
<th scope="row">Artificial intelligence</th>
<td style="text-align: right;">87.08</td>
<td style="text-align: right;">+9.27 %</td>
</tr>
<tr class="odd">
<th scope="row">Smart contract platforms</th>
<td style="text-align: right;">72.23</td>
<td style="text-align: right;">+4.04 %</td>
</tr>
<tr class="even">
<th scope="row">Interoperability</th>
<td style="text-align: right;">72.26</td>
<td style="text-align: right;">+3.51 %</td>
</tr>
<tr class="odd">
<th scope="row">Decentralised physical infrastructure (DePIN)</th>
<td style="text-align: right;">85.93</td>
<td style="text-align: right;">+2.99 %</td>
</tr>
<tr class="even">
<th scope="row">Privacy and ZK infrastructure</th>
<td style="text-align: right;">59.53</td>
<td style="text-align: right;">+1.60 %</td>
</tr>
<tr class="odd">
<th scope="row">Real-world assets (RWA)</th>
<td style="text-align: right;">68.17</td>
<td style="text-align: right;"><strong>−0.88 %</strong></td>
</tr>
</tbody>
</table>
</div></details><p class="hl-copy">Six of seven sectors are in positive territory. DeFi leads the recovery by a clear margin, with AI catching up. And of all things, the infrastructure for real-world assets, about which we will hear some encouraging news today, comes last. The distinction between economic development and short-term token valuation is particularly clear here: a new institutional use case does not automatically reprice every RWA token on the same day. We are looking at which projects actually develop revenues and economic demand for their tokens out of these business relationships. <a href="https://dudelytics.com/data/dpmi/sector-family.php">Dudelytics Sector Family</a></p>
<h4 id="angst-bleibt-der-markt-bekommt-wieder-bewegung">Fear persists, but the market is moving again</h4>
<p class="hl-copy">Our Dude Fear &amp; Greed is at <strong>38.09 points</strong> at 13:02 CET on Saturday, in the fear zone. The shorter-term daily pulse, meanwhile, is at 86.37. This shows how much stronger the current price impulse is than our broader measure of risk behaviour. Dude-VIX stands at <strong>30 points</strong> at 13:07, in the normal range for acute market stress; the separate 30-day market regime remains under pressure.</p>
<figure class="chart"><a href="https://dudelytics.com/dpmi/"><img src="/assets/images/2026-12-19/chart-07-en.svg" width="880" height="410" alt="Fear &amp; Greed 38.09 points, fear. Dude-VIX 30 points, normal range. Archived observations shown separately." decoding="async"></a><figcaption>Current indicators on a 0–100 scale; earlier individual readings are in the archive comparison. · <a href="https://dudelytics.com/dpmi/">View data</a></figcaption></figure><details class="data-details"><summary>Data table: Archived sentiment and stress indicator readings</summary><div class="table-scroll" tabindex="0" role="region" aria-label="Archivierte Einzelstände der Stimmungs- und Stressindikatoren"><table>
<caption>Archived sentiment and stress indicator readings</caption><colgroup>
<col style="width: 27%">
<col style="width: 36%">
<col style="width: 36%">
</colgroup>
<thead>
<tr class="header">
<th scope="col">Our archived snapshots</th>
<th style="text-align: right;" scope="col">12 Dec, 15:57 CET</th>
<th style="text-align: right;" scope="col">19 Dec, 06:32 CET</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">Dude Fear &amp; Greed</th>
<td style="text-align: right;">35.00</td>
<td style="text-align: right;">37.09</td>
</tr>
<tr class="even">
<th scope="row">Dude-VIX</th>
<td style="text-align: right;">14.66</td>
<td style="text-align: right;">24.35</td>
</tr>
</tbody>
</table>
</div></details><p class="hl-copy">These saved readings come from different times of day. The fresh Saturday figures show how the productive market is behaving now: risk appetite is recovering while short-term volatility has increased. That fits a rebound in a badly battered market perfectly. The external CoinMarketCap Fear &amp; Greed stood at 6 points on 18 December, its 16th consecutive day in single digits according to its report, the longest such streak in its history. Our indicator tracks its own productive market. <a href="https://dudelytics.com/data/dpmi/fear-greed.php">Dudelytics Fear &amp; Greed</a> · <a href="https://dudelytics.com/dpmi/">DPMI Family/DVIX</a> · <a href="https://coinmarketcap.com/charts/fear-and-greed-index/">CoinMarketCap Fear &amp; Greed</a></p>
<h3 id="fonds-zinsen-und-die-sache-mit-den-milliardenverlusten" class="topic-title">5. Funds, interest rates and those billions in losses</h3>
<p class="hl-copy">Recent trading days have made Bitcoin's already difficult situation worse. On Wall Street the S&amp;P 500 rose 1.46% on Friday while Bitcoin still lingered near its recent lows. Our benchmark observed a Bitcoin price of $45,715.36 on 18 December at 23:57 UTC. And while the market wonders whether to venture back into crypto, ten-year US government debt is now yielding close to 5%. The Fed had already raised rates to 4–4.25% on 9 December. This week the ECB (deposit rate 2.75%) and Bank of Japan (1.5%) followed with further rate moves. Money has become rather expensive this December, even without the Christmas presents. <a href="https://www.reuters.com/world/china/global-markets-global-markets-2026-12-18/">Reuters, 18 December</a> · <a href="https://economics.td.com/domains/economics.td.com/documents/reports/bottom-line/USBottomLine_20261218.pdf">TD Economics</a></p>
<p class="hl-copy">Let's look at the US spot funds. Starting on 11 December, Bitcoin ETFs recorded six trading days of consecutive outflows; the streak finally ended on Friday. Ether funds turned positive earlier.</p>
<figure class="chart"><a href="https://farside.co.uk/btc/"><img src="/assets/images/2026-12-19/chart-08-en.svg" width="880" height="566" alt="Bitcoin ETFs lost $902.40m net during the week; Ethereum ETFs gained $47.70m net. Daily values in the table." decoding="async"></a><figcaption>Net flows for completed US trading days, in millions of dollars. · <a href="https://farside.co.uk/btc/">View data</a></figcaption></figure><details class="data-details"><summary>Data table: US spot ETF net flows in $m</summary><div class="table-scroll" tabindex="0" role="region" aria-label="US-Spot-ETF-Nettoflüsse in Mio. $"><table>
<caption>US spot ETF net flows in $m</caption><thead>
<tr class="header">
<th scope="col">US spot ETF net flows · $m</th>
<th style="text-align: right;" scope="col">Bitcoin</th>
<th style="text-align: right;" scope="col">Ethereum</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">14 Dec</th>
<td style="text-align: right;">−293.20</td>
<td style="text-align: right;">−46.50</td>
</tr>
<tr class="even">
<th scope="row">15 Dec</th>
<td style="text-align: right;">−250.80</td>
<td style="text-align: right;">+14.00</td>
</tr>
<tr class="odd">
<th scope="row">16 Dec</th>
<td style="text-align: right;">−281.60</td>
<td style="text-align: right;">−12.00</td>
</tr>
<tr class="even">
<th scope="row">17 Dec</th>
<td style="text-align: right;">−89.40</td>
<td style="text-align: right;">+49.20</td>
</tr>
<tr class="odd">
<th scope="row">18 Dec</th>
<td style="text-align: right;">+12.60</td>
<td style="text-align: right;">+43.00</td>
</tr>
<tr class="even">
<th scope="row"><strong>Trading week</strong></th>
<td style="text-align: right;"><strong>−902.40</strong></td>
<td style="text-align: right;"><strong>+47.70</strong></td>
</tr>
</tbody>
</table>
</div></details><p class="hl-copy">Thursday and Friday alone saw $92.20 million flow into Ether funds. So investors are becoming selective. Particularly noteworthy is the Bitcoin fund IBIT: JPMorgan reports record short positions. <a href="https://www.theblock.co/news/markets/2026-12-17-jpmorgan-says-bitcoin-positioning-turns-extremely-bearish-amid-quantum-fears-456018">The Block, 17 December</a> We will keep watching whether the divergent fund flows turn into a lasting shift towards productive assets. <a href="https://farside.co.uk/btc/">Farside Bitcoin</a> · <a href="https://farside.co.uk/eth/">Farside Ethereum</a></p>
<p class="hl-copy">CryptoQuant's report sounds particularly spectacular: Bitcoin booked a realised net loss of $9.6 billion on 17 December, following $7.8 billion the day before. Together they amount to $17.4 billion. In the on-chain calculation, coins count as moved when transferred at a lower price than at their previous movement. Across those two days, about 429,000 BTC from age groups between one and 18 months changed addresses. According to the analysis, only 0.6% went to known exchange addresses. That is the interesting figure. Transfers between wallets, changes of custodian, over-the-counter transactions and security migrations are possible explanations alongside actual sales. The accounting item needs context before we turn it into a story about vanished dollar flows. <a href="https://cryptoquant.com/ko/insights/quicktake/6b25360b2a4e32769c1b46ee-Bitcoin-Booked-a-Record-96B-Loss-and-Price-Still-Held-Above-the-Low">CryptoQuant, 18 December</a></p>
<p class="hl-copy">The cost-basis figures are sobering. According to Axel Adler Jr.'s compilation, Bitcoin's daily price of $45,742 on 18 December is 33.63% below the True Market Mean of $68,919; the average realised cost basis of $49,838 is also higher. Figures like these help us gauge the intensity of economic pressure on different groups of investors. <a href="https://axeladlerjr.com/charts/bitcoin-support-resistance/">On-chain cost bases</a></p>
<h3 id="bitcoin-treasuries-und-mining-die-rechnung-kommt" class="topic-title">6. Bitcoin treasuries and mining: The bill comes due</h3>
<figure class="foto right"><a href="https://commons.wikimedia.org/wiki/File:Bitcoin_mining_farm.jpg"><img src="/assets/images/2026-12-19/photo-09.jpg" width="960" height="540" alt="Rows of mining equipment in a warehouse." decoding="async"></a><figcaption>Bitcoin mining in a hall, 2014. Historical illustrative image. Photo: Marko Ahtisaari · <a href="https://commons.wikimedia.org/wiki/File:Bitcoin_mining_farm.jpg">Commons</a> · <a href="https://creativecommons.org/licenses/by/2.0/">CC BY 2.0</a></figcaption></figure><p class="hl-copy">For months, certain companies cultivated the art of presenting their Bitcoin holdings as their foremost success metric. When prices fall, the rather more mundane question is how they pay their bills. A CryptoQuant analysis published in the previous week identifies six companies whose holdings departures or Bitcoin sales since the start of the year totalled 75,941 BTC.</p>
<div class="table-scroll" tabindex="0" role="region" aria-label="Gemeldete BTC-Abgänge seit Jahresbeginn"><table>
<caption>Reported BTC departures year to date</caption><thead>
<tr class="header">
<th scope="col">Company</th>
<th style="text-align: right;" scope="col">Reported BTC departures or sales year to date</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">MARA</th>
<td style="text-align: right;">40,581</td>
</tr>
<tr class="even">
<th scope="row">Riot</th>
<td style="text-align: right;">20,264</td>
</tr>
<tr class="odd">
<th scope="row">Strategy</th>
<td style="text-align: right;">6,947</td>
</tr>
<tr class="even">
<th scope="row">GameStop</th>
<td style="text-align: right;">3,858</td>
</tr>
<tr class="odd">
<th scope="row">Ionic Digital</th>
<td style="text-align: right;">2,991</td>
</tr>
<tr class="even">
<th scope="row">Next Technology</th>
<td style="text-align: right;">1,300</td>
</tr>
<tr class="odd">
<th scope="row"><strong>Total</strong></th>
<td style="text-align: right;"><strong>75,941</strong></td>
</tr>
</tbody>
</table>
</div><p class="hl-copy">MARA and Riot are miners. Their outflows include sales from ongoing operations, for instance to cover operating expenses. At Strategy, financing a large investment holding is central. The company bought 500 BTC in each of the two weeks 30 November–6 December and 7–13 December: two separate purchases totalling $47.90 million. According to its 14 December SEC filing, in the more recent period it used $307.20 million of share-sale proceeds to repurchase its own STRC preferred shares, $23.80 million for Bitcoin and $33.90 million for its dollar reserve. The authorised repurchase volume for digital credit securities was increased to $5 billion. <a href="https://www.sec.gov/Archives/edgar/data/1050446/000119312526495265/mstr-20261214.htm">SEC, 14 December</a> · <a href="https://en.theblockbeats.news/flash/382427">CryptoQuant analysis via BlockBeats</a></p>
<p class="hl-copy">Now turn the perspective around: which part of this structure is actually creating value at the moment? A Bitcoin treasury can make money from rising prices. Its liabilities, dividends and refinancing terms, however, are governed by contracts. The HODL slogan, unfortunately, is not something you can use to settle a bill.</p>
<h4 id="was-bedeutet-das-fur-die-miner">What does this mean for miners?</h4>
<p class="hl-copy">Revenue per unit of computing power has deteriorated drastically. Hashprice, the daily gross revenue per petahash of computing power, provides a reality check.</p>
<div class="table-scroll" tabindex="0" role="region" aria-label="Mining-Kennzahlen im Vergleich"><table>
<caption>Mining metrics compared</caption><colgroup>
<col style="width: 27%">
<col style="width: 36%">
<col style="width: 36%">
</colgroup>
<thead>
<tr class="header">
<th scope="col">Metric</th>
<th style="text-align: right;" scope="col">Reference value</th>
<th style="text-align: right;" scope="col">Current value</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">Average hashprice in November / December to 19 Dec</th>
<td style="text-align: right;">$30.08/PH/day</td>
<td style="text-align: right;">$21.84/PH/day</td>
</tr>
<tr class="even">
<th scope="row">Network hashrate, 7-day average (20 Dec 2025 / 19 Dec 2026)</th>
<td style="text-align: right;">1,030.10 EH/s</td>
<td style="text-align: right;">951.50 EH/s</td>
</tr>
<tr class="odd">
<th scope="row">Mining difficulty in the same year-on-year comparison</th>
<td style="text-align: right;">148.20 T</td>
<td style="text-align: right;">134.68 T</td>
</tr>
</tbody>
</table>
</div><p class="hl-copy">December's average gross revenue per unit of computing power is so far 27.40% below November's level. Network hashrate is around 7.60% lower year on year. The current hashprice on 19 December at 07:00 UTC is $22.14 per PH per day. Greater efficiency, low energy costs, financing costs and actual service fees determine who can still operate profitably in this field. The costs of an individual unit depend on its model and electricity tariff. <a href="https://www.simplemining.io/hashprice">Hashprice – Luxor data via Simple Mining</a> · <a href="https://www.simplemining.io/stats">Network data</a></p>
<h3 id="sky-maple-dolomite-aave-und-cronos-wer-halt-seine-versprechen" class="topic-title">7. Sky, Maple, Dolomite, Aave and Cronos: Who keeps their promises?</h3>
<p class="hl-copy">We have been following lending platforms for weeks. For us, the crucial metric of a lending pool is liquidity available immediately. In December, when everyone might head for the exit at once, that is a decidedly sensible occupation.</p>
<p class="hl-copy"><strong>Maple:</strong> Last week, the syrupUSDC pool had $59.36 million available for immediate withdrawal. The current Saturday snapshot shows $203.46 million, an improvement of $144.10 million. Around 31.50% of deposits are immediately available, and the queue is empty. That is welcome progress after the previous weeks. We will keep an eye on which repayments and new deposits build this reserve and how it holds up under renewed withdrawals. <a href="https://maple.finance/transparency/products/syrupusdc">Maple transparency page</a> · <a href="https://headlight.dudelytics.com/en/editions/2026-12-12/">Headlight, 12 December</a></p>
<figure class="chart"><a href="https://maple.finance/transparency/products/syrupusdc"><img src="/assets/images/2026-12-19/chart-10-en.svg" width="880" height="420" alt="Maple free liquidity from $59.36m to $203.46m, up $144.10m; 31.50% of deposits currently immediately available." decoding="async"></a><figcaption>Two documented snapshots; no continuous time series. · <a href="https://maple.finance/transparency/products/syrupusdc">View data</a></figcaption></figure><p class="hl-copy"><strong>Sky:</strong> On 17 December BlockPinned reported that 35.09 million USDS were again available for withdrawal from the stUSDS pool. One large depositor alone, however, could claim about 33.06 million of that, roughly 94% of the buffer. The Sky Frontier Foundation owes the pool 41 million USDS, around 50.70% of all outstanding loans; according to BlockPinned it had made no repayment since 30 November. A governance vote on returning around 50.30 million USDS from three SubProxies to the surplus buffer ended on 17 December with 73% voting against; the return was removed from the executive proposal. The separate proposal to provide the foundation with 25 million USDS to repay debt runs to 26 December. The newly available liquidity is progress. With that degree of concentration in one large depositor, a single decision could land us back in exactly the same position next week. <a href="https://terminal.blockpinned.com/en/analysis/20261217-sky-stusds-has-35-09m-available-again-but-one-depositor-could-take-94-pct/">BlockPinned, 17 December</a></p>
<p class="hl-copy"><strong>Dolomite:</strong> World Liberty Financial's repayments and the withdrawals by quick-moving depositors immediately afterwards remain unresolved business from last week. At the time, the affected Ethereum pool had around 75.36 million USD1 in deposits and a free reserve of just 0.06 USD1. USD1 is trading close to one dollar again today. Anyone whose holdings are tied up in a lending contract needs available USD1 in the pool, however, and a reliable accounting of repayments. That is why we continue tracking the lending pool. <a href="https://app.dolomite.io/">Dolomite</a> · <a href="https://headlight.dudelytics.com/en/editions/2026-12-12/">Previous edition</a> · <a href="https://defillama.com/stablecoins">DeFiLlama Stablecoins</a></p>
<p class="hl-copy"><strong>Aave:</strong> On 17 December the risk group LlamaRisk recommended raising Aave V4 supply caps for cbBTC from 1,000 to 1,500 and cirBTC from 250 to 500 tokens. On Avalanche the USAT cap is due to rise from 21.50 to 43 million. Particularly interesting for Maple: the syrupUSDC Spoke on Arc is to have its USDC withdrawal cap increased from $50 to $65 million. The three largest positions account for around 68% of borrowing there. Limits like these govern the extent to which assets are integrated into the relevant market as deposits and loans. Anyone attracting liquidity should also monitor risk concentrations and available reserves. <a href="https://governance.aave.com/t/risk-stewards-cap-changes-on-aave-v4-2026-12-17/26796">Aave Governance</a></p>
<p class="hl-copy"><strong>Cronos:</strong> Then there is CRO's rather individual approach to scarcity. The vote on proposal 38, ending further token creation and burning another 50 billion CRO from the strategic reserve, was scheduled to run until 17 December. Back in 2021 the project announced a burn of 70 billion CRO; later it created a strategic reserve of the same magnitude again. Before the vote closed, Cronos said the quorum had been reached and the proposal was expected to pass. The software upgrade is scheduled for 12 January according to the proposal, followed by monthly burns of 1.25 billion CRO until March 2030. We want to see actual execution; the final vote could not be read from the explorer at the time of our check. The periodic table of elements certainly does not contain a combustion process in which a majority vote can put the original material back together. <a href="https://cronos.com/about-cro/">Cronos – proposal 38</a> · <a href="https://www.mintscan.io/crypto-org/proposals/38">Governance vote</a> · <a href="https://headlight.dudelytics.com/en/editions/2026-12-12/">Details in the previous edition</a></p>
<h2 id="politik" class="section-title">Politics</h2>
<h3 id="deutschland-die-haltefrist-und-das-politische-schweigen" class="topic-title">8. Germany: The holding period and political silence</h3>
<figure class="foto right"><a href="https://commons.wikimedia.org/wiki/File:Reichstagsgeb%C3%A4ude_Deutscher_Bundestag_Berlin_Deutschland.JPG"><img src="/assets/images/2026-12-19/photo-11.jpg" width="960" height="720" alt="Reichstag building in Berlin." decoding="async"></a><figcaption>The Reichstag in Berlin. Illustrative image of the legislative setting. Photo: Schlaier · <a href="https://commons.wikimedia.org/wiki/File:Reichstagsgeb%C3%A4ude_Deutscher_Bundestag_Berlin_Deutschland.JPG">Commons</a> · <a href="https://commons.wikimedia.org/wiki/File:Reichstagsgeb%C3%A4ude_Deutscher_Bundestag_Berlin_Deutschland.JPG">public domain</a></figcaption></figure><p class="hl-copy">The announced abolition of the one-year holding period for privately held crypto assets remains stalled. According to the latest reports, former FDP parliamentarian Frank Schäffler no longer expects a cabinet decision this year. The proposal did not appear in the published outcomes of the 16 December meeting. Existing law therefore remains applicable; the proposed change and the envisaged grandfathering provision for coins purchased by 31 December 2026 remain part of the draft discussion. <a href="https://www.btc-echo.de/news/bitcoin-haltefrist-vorerst-gerettet-dieses-jahr-kommt-das-gesetz-nicht-mehr-242507/">BTC-ECHO, 14 December</a> · <a href="https://www.bundesregierung.de/breg-de/bundesregierung/bundeskanzleramt/kabinettssitzungen/bundeskabinett-ergebnisse-2466770">Federal government – cabinet</a></p>
<p class="hl-copy">If you expect citizens to plan their finances sensibly, you should tell them in good time which rules to follow. Especially ahead of a proposed cutoff date, we expect a clear public answer. The federal budget is not an Advent calendar where citizens should eagerly open the next little door every morning.</p>
<h3 id="das-krypto-imperium-im-umfeld-der-trumps" class="topic-title">9. The crypto empire around the Trumps</h3>
<p class="hl-copy">While a law in Germany seems to be dozing away, the business world around the president's family is decidedly dynamic in the US. On 14 December Trump Media shareholders approved the merger with nuclear fusion company TAE Technologies. The deal was originally valued at more than $6 billion; subsequent share-price declines have put considerable pressure on the implied valuation. The merger brings a company with media and crypto operations together with a firm pursuing a capital-intensive energy project. <a href="https://www.reuters.com/legal/government/trump-media-shareholders-approve-fusion-energy-merger-sources-say-2026-12-14/">Reuters, 14 December</a></p>
<p class="hl-copy">Trump Media took out Bitcoin-backed loans totalling $450 million to refinance and retire older convertible bonds: $250 million from Coinbase and $200 million from Blockchain.com. Bonds worth around $883.50 million were repurchased or retired in the transaction. Bitcoin's decline puts pressure on the collateral; additional collateral must come from available assets. Investor's Business Daily estimates the loans add approximately $2.50 million to monthly interest costs, with freely available cash for the merging company estimated at around $179 million. The loans and refinancing are therefore central to understanding the business model. <a href="https://www.sec.gov/Archives/edgar/data/1849635/000143774926038509/ex_1052565.htm">Trump Media, SEC filings</a> · <a href="https://www.investors.com/news/trump-media-djt-stock-nuclear-fusion-tae-bitcoin-loans/">Investor’s Business Daily</a></p>
<p class="hl-copy">The broader business circle around the family includes World Liberty Financial, the WLFI governance token and the USD1 stablecoin. The Dolomite loans in our previous section show how WLFI-backed debt and USD1 availability can be connected. On 4 December, Democratic lawmakers called for an investigation into related matters and opposed final bank approval for World Liberty Financial. Trump Media and World Liberty Financial are distinct companies operating in political and economic circles around the same family. <a href="https://headlight.dudelytics.com/en/editions/2026-12-12/">Previous edition and sources</a></p>
<p class="hl-copy">We do not like this one bit. Anyone helping set the rules for an industry in which their family is economically active must accept particularly strict rules on disclosure, conflicts of interest and independent oversight. Coinbase and Blockchain.com have legitimate lending businesses; we want to understand the terms, counterparties and collateral just as we do for every other market participant. Politicians should be the referees of the game. If they are also wearing a team jersey, we need very clear rules. Political proximity certainly does not replace demonstrable productive value.</p>
<h3 id="europa-zieht-russlands-finanznetzwerken-die-stecker" class="topic-title">10. Europe pulls the plug on Russia's financial networks</h3>
<p class="hl-copy">On 17 December the EU adopted its 22nd sanctions package against Russia. According to the Council of the EU, the measures expand existing restrictions, target financial networks again and cover additional institutions and banks. These include further restrictions on 64 financial institutions and asset freezes at six banks. Alternative financial and crypto channels such as the network around A7 also play a role; the measures extend to providers in third countries. The EU also extends its measures by three years. <a href="https://www.consilium.europa.eu/en/press/press-releases/2026/12/17/22nd-package-of-sanctions-eu-extends-sanctions-for-three-more-years-and-cuts-off-russia-s-financial-networks-revenue-streams-and-access-to-the-eu/">Council of the EU, 17 December</a></p>
<p class="hl-copy">For the productive crypto market this is more than a news item from Brussels. Cross-border transfers can help people and businesses for whom traditional finance is expensive or barely accessible. The same infrastructure can be used to evade sanctions. We therefore expect transparent rules, effective investigations and decisive action against the networks involved. A well-functioning payment service must be technically accessible and live up to its legal responsibilities.</p>
<h3 id="stablecoin-regeln-amerika-und-europa-bauen-ihre-leitplanken" class="topic-title">11. Stablecoin rules: America and Europe build their guardrails</h3>
<p class="hl-copy">In the US, banking regulator OCC opened the application process for stablecoin issuers on 14 December. The GENIUS Act takes effect on 18 January 2027; its implementation also includes transitional provisions. With new leadership in Congress from January, the prospect of another attempt at the CLARITY Act becomes interesting after it failed to win a Senate majority in September. While Congress argues over the overarching regulation of the crypto market, the regulator is already setting concrete requirements for stablecoin infrastructure. <a href="https://occ.gov/news-issuances/news-releases/2026/nr-occ-2026-115.html">OCC, 14 December</a> · <a href="https://occ.gov/news-issuances/bulletins/2026/bulletin-2026-50.html">OCC implementation rules</a> · <a href="https://occ.gov/news-issuances/bulletins/2026/bulletin-2026-65.html">Transitional provisions</a></p>
<p class="hl-copy">Europe also has an important date in early January. On 8 October ESMA published its expectations for MiCA-authorised crypto service providers in respect of non-compliant stablecoins. After the designated three-month period, their services are expected to be limited to settling or closing out such positions. The directive dates from October; the deadline is now very close. Clear market access matters to customers, issuers and exchanges. <a href="https://www.esma.europa.eu/press-news/esma-news/esma-sets-out-supervisory-expectations-services-related-unauthorised">ESMA</a></p>
<p class="hl-copy">In parallel, the work discussed last week on the digital euro and Qivalis, the joint venture of European banks that has begun gradually rolling out its euro stablecoin, continues. The two initiatives have different roles: public central bank money on the one hand and privately issued, regulated payment instruments on the other. The euro should be easy to use in a digital financial world too. <a href="https://qivalis.eu/press/news-de/qivalis-startet-schrittweise-einfuhrung-seines-euro-stablecoins">Qivalis</a> · <a href="https://headlight.dudelytics.com/en/editions/2026-12-12/">Previous edition</a></p>
<h3 id="brasilien-kundengeld-gehort-den-kunden" class="topic-title">12. Brazil: Customers' money belongs to customers</h3>
<p class="hl-copy">On 15 December the Brazilian Senate approved bill PL 4.932/2023. Customer assets held by virtual asset providers are to be segregated from company assets; in insolvency they are to belong to customers and not be used to settle corporate debts. The decision now rests with the president, who can sign or veto the bill. <a href="https://bitcoinmagazine.com/news/brazil-senate-passes-bill-to-ring-fence">Bitcoin Magazine</a> · <a href="https://coinmarketcap.com/academy/article/brazil-senate-crypto-customer-asset-segregation-bill">CoinMarketCap</a></p>
<p class="hl-copy">How remarkable that after all these years of crypto we still need to discuss who actually owns customers' assets. Brazil is taking a sensible step: anyone holding money in custody must be able to prove, even in a crisis of their own, that it belongs to someone else.</p>
<h2 id="gesellschaft-sicherheit-und-vertrauen" class="section-title">Society – Security and trust</h2>
<h3 id="das-jahr-der-digitalen-bankrauber" class="topic-title">13. The year of the digital bank robbers</h3>
<p class="hl-copy">Chainalysis estimates the crypto thefts recorded in 2026 to early December at around $10 billion, compared with $4.34 billion last year. The 29 October Binance attack alone amounted to about $6.40 billion according to the original report, roughly 65% of recorded annual losses. Attackers attributed to North Korea were responsible for <strong>86% of recorded hack losses</strong>. The distinction matters: the broader assessment puts their stolen funds at around $8 billion. TRM Labs, using a different methodology, arrives at just under $9 billion overall, with North Korea's share at around 83%. The exceptional Binance case makes up around 70% in TRM's figures. <a href="https://www.chainalysis.com/blog/2027-crypto-crime-report-stolen-funds/">Chainalysis, original report</a> · <a href="https://www.trmlabs.com/resources/blog/a-record-year-for-crypto-hacks-with-nearly-usd-9-billion-stolen">TRM Labs, original report</a> · <a href="https://www.reuters.com/legal/government/crypto-thefts-double-10-billion-2026-after-record-binance-heist-researchers-say-2026-12-17/">Reuters, comparison of both surveys</a></p>
<p class="hl-copy">The perpetrators do not even need to crack the cryptography if they can gain access to company systems. On 17 December the FBI warned about an alleged technology company called CITA Lab. According to the FBI, North Korean actors from the TraderTraitor milieu are behind the front. They try to persuade crypto company employees to execute malicious code on their computers via fake recruitment processes and coding tests. TRM believes AI technology might further facilitate such attacks; its share of actual losses cannot yet be quantified. <a href="https://www.ic3.gov/PSA/2026/PSA261217">FBI warning</a></p>
<p class="hl-copy">We spend a great deal of time debating how many billions of computational steps a future attacker needs for a cryptographic attack. Meanwhile, someone may be sending us a friendly message on LinkedIn inviting us to interview for a very well-paid job. Security architecture does not stop at the person behind the keyboard.</p>
<h3 id="sicherheit-beginnt-vor-der-blockchain" class="topic-title">14. Security starts before the blockchain</h3>
<p class="hl-copy">At Ledger, a service provider was once again the weak link this week: customer data at Yotpo were exposed according to reporting. Incident information indicates that payment data and recovery phrases were not affected; the stolen contact and personal details could, however, enable convincing fraudulent emails. This follows directly from our coverage of tampered hardware wallets. Anyone purchasing a secure wallet should also consider the supplier, setup process and handling of subsequent attempts at contact. <a href="https://decrypt.co/385337/ledger-customer-data-exposed-Bitcoin-wallet-yotpo-breach">Decrypt</a></p>
<p class="hl-copy">There were also losses at protocol level. Initia temporarily halted block production on 16 December after an attack in the MoveVM area. The publicly reported loss estimates cover different scopes; SlowMist records about $3.47 million, while earlier reports cited around $2.70 million. Roughly $379,000 was stolen from Dymension on 14 December. In both cases we expect a transparent account of the errors, affected assets and remedial measures. <a href="https://hacked.slowmist.io/?c=Blockchain">SlowMist – incident overview</a></p>
<p class="hl-copy">Progress comes from Brazil: Mercado Bitcoin resumed withdrawals to external wallets on 17 December, after around 45 days. The 2 November attack had caused losses of around $49 million according to media reports. For customers, restoring the ability to control their own funds is the most important news. <a href="https://coinmarketcap.com/academy/article/mercado-bitcoin-crypto-withdrawals-resume-45-days-hack">CoinMarketCap</a></p>
<h2 id="der-dude-praxistest-krypto-im-echten-leben" class="section-title">The Dude's practical test – Crypto in real life</h2>
<figure class="foto right"><a href="https://commons.wikimedia.org/wiki/File:Trezor_Model_T.jpg"><img src="/assets/images/2026-12-19/photo-12.jpg" width="953" height="1270" alt="Trezor Model T displaying transaction confirmation." decoding="async"></a><figcaption>Trezor Model T hardware wallet. Example image, not our test device. Photo: FlippyFlink · <a href="https://commons.wikimedia.org/wiki/File:Trezor_Model_T.jpg">Commons</a> · <a href="https://creativecommons.org/publicdomain/zero/1.0/">CC0 1.0</a></figcaption></figure><p class="hl-copy">At Dudelytics we want to get hands-on with the things we write about. That includes using hardware wallets, mining services and actually handling crypto. In a hardware wallet test we are particularly interested in how understandable setup, backup and recovery are, and how well a device displays important transaction details. Wallet security testing must extend beyond the fancy screen.</p>
<p class="hl-copy"><strong>We are keeping an eye on mining at GoMining and Infinity.</strong> At GoMining we track ongoing earnings, energy efficiency and operational deductions; right now the choice between using earnings for additional computing power or retaining them as actual proceeds is relevant. At Infinity we are following the ongoing Zcash mining test, particularly how reliably displayed earnings are actually paid out. We cannot yet present a completed payout check for that test. In future editions we will compare gross revenue, actual costs, net revenue, withdrawal fees and the amount paid out over the same period. That turns a pretty number in an app into a verifiable practical test. Private balances and access credentials for our test accounts do not belong in public.</p>
<p class="hl-copy">That fits neatly with the current hashprice of $22.14 per PH per day: someone operating 100 TH/s would, for example, earn a calculated gross $2.21 a day at that hashprice. All equipment or service costs still have to be paid out of that. Greater efficiency or cheaper electricity can give a provider a real advantage; for the user, what ultimately matters is the amount they can actually access. This calculation is a general example, not measured earnings from our accounts.</p>
<h2 id="zehn-fragen-der-vorwoche-was-ist-daraus-geworden" class="section-title">Ten questions from last week – what happened?</h2>
<div class="table-scroll" tabindex="0" role="region" aria-label="Zehn Fragen der Vorwoche"><table>
<caption>Ten questions from last week</caption><colgroup>
<col style="width: 50%">
<col style="width: 50%">
</colgroup>
<thead>
<tr class="header">
<th scope="col">Question from 12 December</th>
<th scope="col">Our status on 19 December</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">1. How is Ethereum progressing with Hegotá?</th>
<td>Post-quantum focus refined; scope freeze on 29 Dec. Separately, Glamsterdam mainnet is targeted for 26 Jan 2027.</td>
</tr>
<tr class="even">
<th scope="row">2. How are Fireblocks and institutional custodians progressing?</th>
<td>Fireblocks is working on a staged migration by the end of 2027; Circle targets March for particularly sensitive keys, and Canton scheduled its first mainnet step for this Saturday.</td>
</tr>
<tr class="odd">
<th scope="row">3. Where do Zcash, Algorand, Kaspa and Midnight stand?</th>
<td>Zcash NU8 is live, and Algorand offers a concrete technical path with Falcon. No new sufficiently documented milestone for Kaspa or Midnight this reporting week.</td>
</tr>
<tr class="even">
<th scope="row">4. Are ETF flows turning, and is stablecoin liquidity growing?</th>
<td>BTC −$902.40m, ETH +$47.70m in the trading week; stablecoin supply on 19 Dec was around $277.32bn according to DeFiLlama, down 0.52% over seven days in the same data series.</td>
</tr>
<tr class="odd">
<th scope="row">5. Are RWA tokens benefiting from the positive news?</th>
<td>Despite new institutional projects, the sector comes last: −0.88% in the current rolling seven-day window.</td>
</tr>
<tr class="even">
<th scope="row">6. What is the ECB doing?</th>
<td>It raised its deposit rate to 2.75%. Monetary pressure on risky assets persists.</td>
</tr>
<tr class="odd">
<th scope="row">7. What is happening to Germany's holding period?</th>
<td>No cabinet decision on 16 Dec; according to Schäffler, no decision is expected this year.</td>
</tr>
<tr class="even">
<th scope="row">8. How are Sky, Maple and Dolomite developing?</th>
<td>Sky again has a fragile withdrawal buffer, Maple considerably more free liquidity; at Dolomite we are tracking further repayment and free pool reserves.</td>
</tr>
<tr class="odd">
<th scope="row">9. How is Trump Media doing with its loan collateral?</th>
<td>Shareholders approved the TAE merger. Bitcoin-backed refinancing remains a significant financial obligation.</td>
</tr>
<tr class="even">
<th scope="row">10. What will happen to the CRO burn?</th>
<td>The vote on proposal 38 was scheduled to end on 17 Dec. Cronos said quorum was reached; the final result was not readable at our check. Upgrade scheduled for 12 Jan.</td>
</tr>
</tbody>
</table>
</div><h2 id="was-wir-nachste-woche-beobachten" class="section-title">What we are watching next week</h2>
<ul>
<li>Can the productive market's recovery last through the holidays, particularly against the total market excluding stablecoins?</li>
<li>Will positive Ether ETF flows strengthen, and will the decline in stablecoin supply end?</li>
<li>Which of the announced quantum-resistant schemes can actually be used in live operations, and how will the migration be organised in practice?</li>
<li>Will the withdrawal reserves at Maple and Sky remain available under further withdrawals? How will repayments at Dolomite and Aave's new risk controls develop?</li>
<li>How will the CRO vote and implementation turn out? How will Bitcoin treasury companies continue to finance their ongoing obligations?</li>
<li>And of course Germany's holding period and the upcoming US and European stablecoin regulatory dates remain on our list.</li>
</ul>
<h2 id="wirtschaft-1" class="section-title">Economy</h2>
<h3 id="das-gute-zum-schluss-die-infrastruktur-wachst" class="topic-title">15. The good news to finish: Infrastructure is growing</h3>
<p class="hl-copy">We close this week with some particularly lovely examples of why the productive crypto market excites us. Quite a lot is happening here while people outside are debating the price of their Bitcoin.</p>
<p class="hl-copy">First, Kraken's parent company Payward introduced xPO. The idea is to give investors economic exposure via tokens to price movements in selected privately held companies. The tokens are debt obligations of Payward and confer no ownership or voting rights in the underlying companies. The announced volume target is $1 billion. The offering is currently unavailable in the US, EU and UK. An interesting technical distribution channel, then, whose legal structure and issuer risk are integral to understanding the product. Meanwhile, Coinbase CEO Brian Armstrong described his company on Thursday as an AI-enabled financial application company, or agentic finance: digital assistants are increasingly expected to execute financial operations independently. <a href="https://blog.kraken.com/news/introducing-xpos">Kraken</a> · <a href="https://www.theblock.co/news/business/2026-12-17-coinbase-ceo-brian-armstrong-declares-agentic-finance-456043">The Block</a></p>
<p class="hl-copy">U.S. Bank announced that it had processed a fund subscription using a stablecoin for the first time. The subscription was paid in USDC. Such processes connect existing financial products with new payment and settlement infrastructure. We are particularly interested in how often such methods are used in future and what time and cost advantages they deliver in practice. <a href="https://ir.usbank.com/news-events/news/news-details/2026/U-S--Bank-Completes-Its-First-Stablecoin-Enabled-Fund-Subscription/default.aspx">U.S. Bank</a></p>
<figure class="foto ezb left"><a href="https://commons.wikimedia.org/wiki/File:Dcentre_racks.jpg"><img src="/assets/images/2026-12-19/photo-13.jpg" width="644" height="425" alt="Rows of server racks in a data centre." decoding="async"></a><figcaption>Server infrastructure in a data centre. Illustrative image, not an AWS facility. Photo: Lgate74 · <a href="https://commons.wikimedia.org/wiki/File:Dcentre_racks.jpg">Commons</a> · <a href="https://creativecommons.org/licenses/by/3.0/">CC BY 3.0</a></figcaption></figure><p class="hl-copy">And now Chainlink comes into play. Amazon Web Services demonstrated this week how AWS and the Chainlink Runtime Environment can implement verifiable controls for tokenised assets. The systems involved can incorporate verifiable assertions from the cloud into processes concerning tokenised assets. This is a concrete application for banks and other institutions that need to automate processes while remaining accountable for them. That is exactly the role Chainlink infrastructure fulfils: connecting different systems and making the information necessary for transactions reliably available. <a href="https://aws.amazon.com/blogs/web3/verifiable-controls-for-tokenized-assets-with-aws-and-the-chainlink-runtime-environment/">AWS Web3 Blog, 17 December</a></p>
<p class="hl-copy">Banque de France and Euroclear are also advancing the use of distributed ledgers in the market for French short-term corporate finance. On 15 December they announced further development of the Pythagore project. Tokenised money-market securities in the NEU-CP market are to be settled against central bank money using the Pontes system. The market is in the region of €300 billion, and eight issuers are envisaged for further implementation. Coordinated settlement of the security and payment could make existing settlement infrastructure more efficient. <a href="https://www.banque-france.fr/en/press-release/banque-de-france-and-euroclear-bring-tokenised-commercial-paper-market">Banque de France, 15 December</a></p>
<p class="hl-copy">That is where our conviction lies: people need tools to move money, fulfil contracts, exchange data securely and manage economic value reliably. Those who build such tools create real utility. If projects succeed in turning that utility into lasting economic value for their networks and tokens, they have a future beyond the next green or red candle.</p>
<p class="hl-copy">And if you're still searching the basement for your Bitcoin hard drive: take your time tidying up. But not too much.</p>
<p class="hl-copy">Stay curious, Dude. See you next week!</p>
<hr>
<div class="source-notes" data-markdown="1">
<p><strong>Sources and data cutoff</strong></p>
<p>Publisher: Dudelytics · Raw-data provider for Dudelytics indices: CoinGecko. News, research and company sources are linked directly in the relevant sections. Additional data sources: <a href="https://dudelytics.com/dpmi/data/">Dudelytics public DPMI data and methodology</a>, <a href="https://github.com/Dudelytics/dpmi-public-data">public data archive</a>, <a href="https://dudelytics.com/dpmi/">Index Family</a>, <a href="https://headlight.dudelytics.com/en/editions/2026-12-12/">Headlight, 12 December</a>, <a href="https://defillama.com/stablecoins?chartView=pie">DeFiLlama stablecoin market capitalisation</a>, <a href="https://farside.co.uk/btc/">Farside BTC</a>, <a href="https://farside.co.uk/eth/">Farside ETH</a>.</p>
<p><strong>Windows for our own data (UTC):</strong></p>
<div class="table-scroll" tabindex="0" role="region" aria-label="Quellzeiten und Methodik"><table>
<caption>Source times and methodology</caption><colgroup>
<col style="width: 25%">
<col style="width: 25%">
<col style="width: 25%">
<col style="width: 25%">
</colgroup>
<thead>
<tr class="header">
<th scope="col">Dataset</th>
<th scope="col">Starting source time or earlier individual reading</th>
<th scope="col">Ending source time or current individual reading</th>
<th scope="col">Method</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<th scope="row">Flagship DPMI weekly headline figure</th>
<td>11 Dec 2026, 23:57:12</td>
<td>18 Dec 2026, 23:57:15</td>
<td>DPMI-1.0 / DPMI-BENCH-1.3</td>
</tr>
<tr class="even">
<th scope="row">7-day benchmark view</th>
<td>Observed starting base specific to the 7-day view</td>
<td>Reference date 19 Dec 2026, 00:00; observed 00:22:30</td>
<td>DPMI-BENCH-1.3</td>
</tr>
<tr class="odd">
<th scope="row">Sectors</th>
<td>Rolling observed 7-day reference of the endpoint</td>
<td>19 Dec 2026, 12:02:18</td>
<td>DPMI-SF-1.1</td>
</tr>
<tr class="even">
<th scope="row">F&amp;G and DVIX, archived individual readings</th>
<td>12 Dec 2026, 14:57:12</td>
<td>19 Dec 2026, 05:32:17</td>
<td>DPMI-FG-0.3 / DVIX-0.3</td>
</tr>
<tr class="odd">
<th scope="row">Current F&amp;G</th>
<td>—</td>
<td>19 Dec 2026, 12:02:18</td>
<td>DPMI-FG-0.3</td>
</tr>
<tr class="even">
<th scope="row">Flagship DPMI, HQ, DVIX current public readings</th>
<td>—</td>
<td>19 Dec 2026, 12:07 (displayed to the minute)</td>
<td>DPMI-1.0 / DPMI-HQ-1.0 / DVIX-0.3</td>
</tr>
</tbody>
</table>
</div><p>The starting flagship DPMI value was observed on 12 Dec at 00:17:40 UTC and archived at 14:59:14; the ending value was observed on 19 Dec at 00:22:30 and archived at 05:35:29. The weekly change is calculated from unrounded published index levels. The <a href="https://github.com/Dudelytics/dpmi-public-data/blob/7f1a1142a7e4bf12a24a6694d7809d7c31f5bab8/data/2026-12-12/benchmark-dpmi.json">pinned starting file</a> and <a href="https://github.com/Dudelytics/dpmi-public-data/blob/ee065f379bb9659aefc7b5a7239f35b2fb6b5d7b/data/2026-12-19/benchmark-dpmi.json">pinned ending file</a> were checked via GitHub. Archived sentiment and stress readings: <a href="https://github.com/Dudelytics/dpmi-public-data/blob/7f1a1142a7e4bf12a24a6694d7809d7c31f5bab8/data/2026-12-12/fear-greed.json">F&amp;G 12 Dec</a>, <a href="https://github.com/Dudelytics/dpmi-public-data/blob/ee065f379bb9659aefc7b5a7239f35b2fb6b5d7b/data/2026-12-19/fear-greed.json">F&amp;G 19 Dec</a>, <a href="https://github.com/Dudelytics/dpmi-public-data/blob/7f1a1142a7e4bf12a24a6694d7809d7c31f5bab8/data/2026-12-12/dvix.json">DVIX 12 Dec</a>, <a href="https://github.com/Dudelytics/dpmi-public-data/blob/ee065f379bb9659aefc7b5a7239f35b2fb6b5d7b/data/2026-12-19/dvix.json">DVIX 19 Dec</a>. Sector breadth covers seven sectors; this edition does not report weekly individual-coin breadth. ETF data refer to completed US trading days 14–18 December. Lending pool values are liquidity snapshots. Editorial cutoff: 19 December 2026, after the current Saturday reading at 13:07 CET.</p>
<p>Dudelytics publishes its analysis free of charge. This assessment is editorial information and does not constitute investment advice.</p>
<p>Archive sources for the DPMI trend chart (reference dates): <a href="https://github.com/Dudelytics/dpmi-public-data/blob/7f1a1142a7e4bf12a24a6694d7809d7c31f5bab8/data/2026-12-12/benchmark-dpmi.json">12 Dec</a> · <a href="https://github.com/Dudelytics/dpmi-public-data/blob/8884e16526da6593525cc22e7e74e9a120da5723/data/2026-12-13/benchmark-dpmi.json">13 Dec</a> · <a href="https://github.com/Dudelytics/dpmi-public-data/blob/00ee41843826f0d00a7fa865b78033e40f50a5f7/data/2026-12-14/benchmark-dpmi.json">14 Dec</a> · <a href="https://github.com/Dudelytics/dpmi-public-data/blob/061d312878e675779a3b3d248b0c6f673dd618bd/data/2026-12-15/benchmark-dpmi.json">15 Dec</a> · <a href="https://github.com/Dudelytics/dpmi-public-data/blob/2416a0d1e5472bd3b06cb4ae22435db8217065b4/data/2026-12-16/benchmark-dpmi.json">16 Dec</a> · <a href="https://github.com/Dudelytics/dpmi-public-data/blob/fcbe470a129fc68409648099f18fc6e7667ae7b0/data/2026-12-17/benchmark-dpmi.json">17 Dec</a> · <a href="https://github.com/Dudelytics/dpmi-public-data/blob/72bc45d76205b030f4b295883a16181f390421c7/data/2026-12-18/benchmark-dpmi.json">18 Dec</a> · <a href="https://github.com/Dudelytics/dpmi-public-data/blob/ee065f379bb9659aefc7b5a7239f35b2fb6b5d7b/data/2026-12-19/benchmark-dpmi.json">19 Dec</a>.</p></div>
</div>
