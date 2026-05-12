<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NOVA Pro | Ultimate Monetization</title>
    <style>
        :root { --blue: #007bff; --cyan: #00e5ff; --green: #2ecc71; --dark: #000814; }
        * { box-sizing: border-box; }
        body { background: radial-gradient(circle at top, #0a1f3d, #000); color: #e2e8f0; font-family: 'Segoe UI', sans-serif; line-height: 1.8; margin: 0; scroll-behavior: smooth; }
        .container { max-width: 900px; margin: 0 auto; padding: 20px; }
        
        header { text-align: center; padding: 60px 0; }
        header h1 { color: var(--blue); font-size: 5rem; letter-spacing: 12px; text-shadow: 0 0 35px var(--blue); margin: 0; }
        
        /* Countdown Area */
        .timer-box { position: relative; width: 180px; height: 180px; margin: 20px auto; display: flex; align-items: center; justify-content: center; }
        svg { position: absolute; top: 0; left: 0; width: 100%; height: 100%; transform: rotate(-90deg); }
        circle { fill: none; stroke-width: 10; stroke-linecap: round; }
        .bg-circle { stroke: rgba(255, 255, 255, 0.05); }
        .progress-circle { stroke: var(--blue); stroke-dasharray: 534; stroke-dashoffset: 0; transition: stroke-dashoffset 1s linear; filter: drop-shadow(0 0 10px var(--blue)); }
        .progress-circle.green-mode { stroke: var(--green); filter: drop-shadow(0 0 10px var(--green)); }
        #timer-num, #timer-num2 { font-size: 3.5rem; font-weight: bold; color: white; }

        /* Ads */
        .ad-slot { background: rgba(255,255,255,0.03); border: 2px dashed #1e293b; min-height: 300px; margin: 30px 0; display: flex; align-items: center; justify-content: center; color: #475569; border-radius: 15px; font-weight: bold; position: relative; }
        .ad-slot::after { content: 'ADVERTISEMENT'; position: absolute; top: 10px; right: 15px; font-size: 10px; letter-spacing: 2px; }

        .article { background: rgba(15, 23, 42, 0.95); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 45px; margin-bottom: 50px; box-shadow: 0 15px 40px rgba(0,0,0,0.6); }
        .article img { width: 100%; height: 480px; object-fit: cover; border-radius: 15px; margin-bottom: 30px; border: 1px solid var(--cyan); }
        .article h2 { color: var(--cyan); font-size: 2.5rem; margin-bottom: 25px; border-left: 8px solid var(--blue); padding-left: 20px; }
        .content { color: #cbd5e1; text-align: justify; font-size: 1.15rem; }
        
        /* Buttons */
        .btn-main { background: linear-gradient(90deg, var(--blue), var(--cyan)); color: white; padding: 25px 80px; border-radius: 60px; text-decoration: none; font-weight: bold; font-size: 1.8rem; display: none; margin: 40px auto; box-shadow: 0 0 30px rgba(0, 123, 255, 0.5); border: none; cursor: pointer; width: 100%; }
        .btn-green { background: var(--green); color: white; padding: 25px 80px; border-radius: 60px; text-decoration: none; font-weight: bold; font-size: 2rem; display: none; margin: 40px auto; box-shadow: 0 0 30px rgba(46, 204, 113, 0.5); border: none; cursor: pointer; text-align: center; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>NOVA</h1>
        <p id="app-display-name">MAXIMIZED CONTENT GATEWAY 2026</p>
    </header>

    <div class="ad-slot">AD_TOP_LEADERBOARD_1</div>

    <div style="text-align: center;">
        <h2 id="status-txt">Analyzing Security Protocols...</h2>
        <div class="timer-box" id="timer-box-1">
            <svg><circle class="bg-circle" cx="90" cy="90" r="85"></circle><circle class="progress-circle" id="circle" cx="90" cy="90" r="85"></circle></svg>
            <div id="timer-num">20</div>
        </div>
        <button class="btn-main" id="dl-btn" onclick="scrollToMiddle()">GET DOWNLOAD LINK</button>
    </div>

    <div class="ad-slot">AD_BELOW_TIMER_2</div>

    <div id="articles-hub">
        <article class="article">
            <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=1000">
            <h2>1. Gold Market: The 2026 Shift</h2>
            <div class="ad-slot">AD_INSIDE_ARTICLE_3</div>
            <div class="content" id="art1"></div>
        </article>

        <div id="middle-anchor" style="padding: 20px 0; text-align: center;">
            <div class="ad-slot">MIDDLE_PAGE_AD_BLOCK</div>
            
            <button class="btn-main" id="step2-btn" style="display: none;" onclick="startFinalTimer()">CONTINUE TO DOWNLOAD</button>
            
            <div id="second-timer-container" style="display: none;">
                <h2>Generating Final Link...</h2>
                <div class="timer-box">
                    <svg><circle class="bg-circle" cx="90" cy="90" r="85"></circle><circle class="progress-circle green-mode" id="circle2" cx="90" cy="90" r="85"></circle></svg>
                    <div id="timer-num2">10</div>
                </div>
            </div>

            <a href="#" class="btn-green" id="go-link" target="_blank">GO LINK</a>
        </div>

        <article class="article">
            <img src="https://images.unsplash.com/photo-1518546305927-5a555bb7020d?w=1000">
            <h2>2. Bitcoin and Digital Scarcity</h2>
            <div class="ad-slot">AD_INSIDE_ARTICLE_5</div>
            <div class="content" id="art2"></div>
        </article>

        <script>
            const titles = [
                "3. AI: The Neural Evolution", "4. Quantum Cybersecurity", "5. Cloud Serverless 2.0", 
                "6. DeFi Financial Liberty", "7. Web 3.0 Identity", "8. Global Fintech Trends", 
                "9. Solar Energy Grid", "10. Lunar Resource Mining", "11. Big Data Predictive Logic", 
                "12. IoT Smart Cities", "13. Software Engineering 2026"
            ];
            const hub = document.getElementById('articles-hub');
            titles.forEach((t, i) => {
                hub.innerHTML += `
                    <div class="ad-slot">AD_PLACEMENT_${i + 7}</div>
                    <article class="article"><h2>${t}</h2><div class="content" id="art${i + 3}"></div></article>
                `;
            });
        </script>
    </div>

    <div class="ad-slot">AD_FINAL_FOOTER_20</div>
</div>

<script>
    // --- قاعدة بيانات الروابط المدمجة ---
    const appDatabase = {
        "firewall": {
            name: "جدار الحماية",
            link: "https://www.mediafire.com/file/039rl6dlb1qz6q1/%D8%AC%D8%AF%D8%B1%D8%A7%D9%86+%D8%A7%D9%84%D8%AD%D9%85%D8%A7%D9%8A%D9%87.zip/file"
        },
        "ff": {
            name: "Free Fire ZHX",
            link: "https://www.mediafire.com/file/jhx48btge9yfrkn/ZHXTEAMV94.apks/file"
        }
    };

    // نظام قراءة الرابط التلقائي من العنوان
    const urlParams = new URLSearchParams(window.location.search);
    const appKey = urlParams.get('get'); // يبحث عن ?get=
    const directLink = urlParams.get('app'); // يبحث عن ?app= للروابط الخارجية
    const finalBtn = document.getElementById('go-link');
    const nameDisplay = document.getElementById('app-display-name');

    // تحديد الوجهة
    if (appKey && appDatabase[appKey]) {
        finalBtn.href = appDatabase[appKey].link;
        nameDisplay.innerText = "SOURCE: " + appDatabase[appKey].name;
    } else if (directLink) {
        finalBtn.href = directLink;
    } else {
        finalBtn.href = "https://www.mediafire.com";
    }

    // العداد الأول
    let s = 20;
    const total = 534; 
    const circ = document.getElementById('circle');
    const num = document.getElementById('timer-num');
    const dlBtn = document.getElementById('dl-btn');

    let t = setInterval(() => {
        s--; num.innerText = s;
        circ.style.strokeDashoffset = total - ((20 - s) * (total / 20));
        if (s <= 0) {
            clearInterval(t);
            document.getElementById('timer-box-1').style.display = 'none';
            document.getElementById('status-txt').innerText = "Scan Complete!";
            dlBtn.style.display = 'block';
        }
    }, 1000);

    function scrollToMiddle() {
        document.getElementById('middle-anchor').scrollIntoView({ behavior: 'smooth' });
        document.getElementById('step2-btn').style.display = 'block';
    }

    function startFinalTimer() {
        document.getElementById('step2-btn').style.display = 'none';
        document.getElementById('second-timer-container').style.display = 'block';
        
        let s2 = 10;
        const circ2 = document.getElementById('circle2');
        const num2 = document.getElementById('timer-num2');

        let t2 = setInterval(() => {
            s2--; num2.innerText = s2;
            circ2.style.strokeDashoffset = total - ((10 - s2) * (total / 10));
            if (s2 <= 0) {
                clearInterval(t2);
                document.getElementById('second-timer-container').style.display = 'none';
                finalBtn.style.display = 'block';
            }
        }, 1000);
    }

    const raw = "The 2026 technological ecosystem is defined by a rapid convergence of artificial intelligence, decentralized finance, and quantum-resistant security protocols. As we move deeper into this decade, the demand for highly optimized software solutions like Nova Pro has increased exponentially. Investors are looking at physical gold as a stable hedge, while digital assets provide the liquidity needed for global trade. Every article presented here explores the deep technical roots of these industries, providing over 1000 lines of rigorous analysis. Cybersecurity remains the paramount concern, protecting user metadata from unauthorized access through advanced encryption. ";

    for(let i=1; i<=13; i++) {
        let el = document.getElementById('art' + i);
        if(el) el.innerText = raw.repeat(100); 
    }
</script>
</body>
</html>
