
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>WiFi — Home</title>
    <meta name="description" content="WiFi management and info dashboard." />
    <style>
        :root{
            --accent:#0b76ef;
            --muted:#6b7280;
            --bg:#f7fafc;
            --card:#ffffff;
            --radius:10px;
            --maxw:1200px;
            --gap:18px;
            --dur:280ms;
            --ease:cubic-bezier(.2,.9,.2,1);
            font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            color:#111827;
        }
        *{box-sizing:border-box}
        html {font-size:16px}
        body{
            margin:0;
            min-height:100vh;
            display:flex;
            align-items:flex-start;
            justify-content:center;
            padding:28px;
            line-height:1.35;
            position:relative;
            overflow-x:hidden;
            background:transparent;
        }

        /* Animated layered background */
        body::before{
            content:"";
            position:fixed;
            inset:0;
            z-index:-3;
            pointer-events:none;
            /* layered soft blobs + subtle gradient */
            background:
                radial-gradient(circle at 10% 15%, rgba(11,118,239,0.14) 0%, rgba(11,118,239,0.06) 12%, transparent 35%),
                radial-gradient(circle at 85% 80%, rgba(109,211,255,0.12) 0%, rgba(109,211,255,0.04) 14%, transparent 38%),
                radial-gradient(circle at 60% 25%, rgba(14,197,178,0.06) 0%, transparent 30%),
                linear-gradient(180deg,#f8fbff 0%, #f7fafc 60%);
            background-blend-mode:screen,screen,screen,normal;
            filter: blur(44px) saturate(110%);
            transform: translateZ(0) scale(1);
            transition: transform 600ms var(--ease);
            animation: bgFloat 14s ease-in-out infinite;
        }

        body::after{
            content:"";
            position:fixed;
            inset:0;
            z-index:-2;
            pointer-events:none;
            /* subtle conic / noise overlay for depth */
            background:
                conic-gradient(from 200deg at 50% 50%, rgba(11,118,239,0.02), rgba(109,211,255,0.02), rgba(11,118,239,0.02)),
                linear-gradient(180deg, rgba(255,255,255,0.04), rgba(255,255,255,0));
            mix-blend-mode:overlay;
            opacity:0.95;
            backdrop-filter: blur(2px);
        }

        @keyframes bgFloat {
            0%{ transform: translateY(0px) scale(1) rotate(0.01deg); }
            25%{ transform: translateY(-12px) scale(1.02) rotate(-0.2deg); }
            50%{ transform: translateY(-6px) scale(1.01) rotate(0.1deg); }
            75%{ transform: translateY(-14px) scale(1.03) rotate(0.2deg); }
            100%{ transform: translateY(0px) scale(1) rotate(0.01deg); }
        }

        .wrap{max-width:var(--maxw);width:100%;padding:12px;position:relative;z-index:0}
        header{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;gap:12px}
        .brand{display:flex;gap:12px;align-items:center}
        .logo{width:48px;height:48px;border-radius:10px;background:linear-gradient(135deg,var(--accent),#6dd3ff);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:18px;box-shadow:0 6px 18px rgba(11,118,239,0.18);transition:transform var(--dur) var(--ease),box-shadow var(--dur) var(--ease);transform-origin:center}
        .logo:hover{transform:translateY(-4px) scale(1.03);box-shadow:0 14px 40px rgba(11,118,239,0.16)}
        nav{display:flex;gap:14px;align-items:center}
        nav a{color:var(--muted);text-decoration:none;font-weight:600;padding:8px 10px;border-radius:8px;transition:color var(--dur) var(--ease),background var(--dur) var(--ease),transform var(--dur) var(--ease)}
        nav a:hover{background:rgba(11,118,239,0.06);color:var(--accent);transform:translateY(-2px)}
        /* Mobile menu */
        #menuBtn{display:none;border:0;background:transparent;font-size:22px;padding:6px;cursor:pointer;color:var(--muted)}
        .hero{display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start;margin-bottom:20px}
        .card{background:var(--card);border-radius:var(--radius);padding:22px;box-shadow:0 8px 30px rgba(16,24,40,0.06);transition:transform var(--dur) var(--ease),box-shadow var(--dur) var(--ease),opacity var(--dur) var(--ease);will-change:transform}
        .card.hoverable:hover{transform:translateY(-8px) scale(1.01);box-shadow:0 18px 50px rgba(16,24,40,0.12)}
        .title{font-size:clamp(20px,2.4vw,28px);margin:0 0 8px;opacity:0;transform:translateY(8px);transition:opacity 420ms var(--ease),transform 420ms var(--ease)}
        .title.in{opacity:1;transform:translateY(0)}
        .lead{color:var(--muted);margin:0 0 14px;opacity:0;transform:translateY(6px);transition:opacity 420ms var(--ease) 80ms,transform 420ms var(--ease) 80ms}
        .lead.in{opacity:1;transform:translateY(0)}
        .actions{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:8px}
        .btn{background:var(--accent);color:#fff;padding:10px 14px;border-radius:10px;text-decoration:none;font-weight:700;display:inline-block;border:0;cursor:pointer;transition:transform 220ms var(--ease),box-shadow 220ms var(--ease),opacity 220ms var(--ease)}
        .btn:hover{transform:translateY(-4px) scale(1.02);box-shadow:0 10px 30px rgba(11,118,239,0.14)}
        .btn.ghost{background:transparent;color:var(--accent);border:1px solid rgba(11,118,239,0.12)}
        .stats{display:flex;gap:12px;margin-top:12px}
        .stat{background:#f8fbff;padding:12px;border-radius:8px;text-align:center;flex:1;min-width:90px;transition:transform 280ms var(--ease),box-shadow 280ms var(--ease)}
        .stat:hover{transform:translateY(-6px)}
        .stat b{display:block;font-size:16px}
        .panel{display:flex;flex-direction:column;gap:12px}
        .qr{display:flex;align-items:center;gap:12px}
        .qr img{width:120px;max-width:100%;height:auto;border-radius:10px;background:#fff;box-shadow:0 6px 18px rgba(0,0,0,0.06);transition:opacity 360ms var(--ease),transform 360ms var(--ease)}
        .qr img.hidden{opacity:0;transform:scale(.98)}
        .info small{color:var(--muted)}
        .features{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:14px}
        .feature{padding:14px;border-radius:10px;background:#fff;border:1px solid rgba(15,23,42,0.03);text-align:center;transition:transform 300ms var(--ease),box-shadow 300ms var(--ease),opacity 300ms var(--ease);transform-origin:center;opacity:0;transform:translateY(8px)}
        .feature.in{opacity:1;transform:translateY(0)}
        .feature:hover{transform:translateY(-8px) scale(1.02);box-shadow:0 18px 40px rgba(16,24,40,0.08)}
        .feature h4{margin:8px 0 6px;font-size:15px}
        footer{margin-top:18px;color:var(--muted);font-size:13px;text-align:center}
        form .row{display:flex;gap:8px}
        input,select,button[type="submit"]{padding:10px;border-radius:8px;border:1px solid #e6eef9;background:transparent;flex:1;font-size:14px}
        button.btn{display:inline-flex;align-items:center;justify-content:center}
        /* reveal helper */
        .reveal{opacity:0;transform:translateY(8px);transition:opacity 420ms var(--ease),transform 420ms var(--ease)}
        .reveal.in{opacity:1;transform:translateY(0)}
        /* tilt transform */
        .tilt{transform-style:preserve-3d;will-change:transform}
        /* Responsive behavior */
        @media (max-width:1100px){
            .hero{grid-template-columns:1fr 320px}
            .features{grid-template-columns:repeat(2,1fr)}
        }
        @media (max-width:900px){
            .hero{grid-template-columns:1fr;gap:14px}
            nav a{display:none}
            #menuBtn{display:inline-block}
            /* mobile nav dropdown */
            nav.responsive{position:absolute;right:16px;top:72px;background:var(--card);box-shadow:0 10px 30px rgba(0,0,0,0.08);border-radius:10px;padding:8px;flex-direction:column;align-items:flex-start}
            nav.responsive a{display:block;padding:10px 14px}
            .panel{order:0}
        }
        @media (max-width:520px){
            .features{grid-template-columns:1fr}
            .actions{flex-direction:column}
            .actions .btn{width:100%}
            .row{flex-direction:column}
            input,select,button{width:100%}
            header{align-items:center}
            .logo{width:44px;height:44px}
            body{padding:18px}
        }
    </style>
</head>
<body>
    <div class="wrap">
        <header>
            <div class="brand">
                <div class="logo tilt">Wi</div>
                <div>
                    <div style="font-weight:800;font-size:14px" class="reveal">WiFi</div>
                    <div style="font-size:12px;color:var(--muted)" class="reveal" style="transition-delay:60ms">Network management</div>
                </div>
            </div>

            <nav id="mainNav" aria-label="Main navigation">
                <a href="#status">Status</a>
                <a href="#clients">Clients</a>
                <a href="#settings">Settings</a>
            </nav>

            <button id="menuBtn" aria-expanded="false" aria-controls="mainNav">☰</button>
        </header>

        <section class="hero">
            <div class="card hoverable tilt" id="mainCard">
                <h1 class="title">Manage your WiFi network from one place</h1>
                <p class="lead">Monitor clients, view status, and share access quickly with QR codes or guest credentials.</p>

                <div class="actions">
                    <a class="btn" href="#clients">View Clients</a>
                    <a class="btn ghost" href="#settings">Network Settings</a>
                </div>

                <div class="stats" aria-hidden="false" style="margin-top:12px">
                    <div class="stat reveal"><b id="clientsCount" data-target="23">0</b><small>Active clients</small></div>
                    <div class="stat reveal"><b id="uptime">7d 4h</b><small>Uptime</small></div>
                    <div class="stat reveal"><b id="throughput" data-target="120">0 Mbps</b><small>Current throughput</small></div>
                </div>

                <div class="features" style="margin-top:14px">
                    <div class="feature" role="article">
                        <div style="font-size:20px">🔒</div>
                        <h4>Secure Access</h4>
                        <div style="color:var(--muted)">WPA2/WPA3 support and guest isolation.</div>
                    </div>
                    <div class="feature" role="article">
                        <div style="font-size:20px">📶</div>
                        <h4>Coverage Map</h4>
                        <div style="color:var(--muted)">Visualize signal strength per area.</div>
                    </div>
                    <div class="feature" role="article">
                        <div style="font-size:20px">⚙️</div>
                        <h4>Quick Config</h4>
                        <div style="color:var(--muted)">Create SSIDs, schedules and access rules.</div>
                    </div>
                </div>
            </div>

            <aside class="card panel hoverable tilt" aria-label="Quick actions" id="sidePanel">
                <div>
                    <strong>Guest access</strong>
                    <p class="lead" style="margin:6px 0 12px">Create a guest login or share via QR code.</p>
                    <form id="guestForm" action="#" onsubmit="return false;">
                        <div class="row" style="margin-bottom:8px">
                            <input id="guestName" placeholder="Guest name" />
                        </div>
                        <div class="row" style="margin-bottom:12px">
                            <input id="guestPass" placeholder="Password (optional)" />
                        </div>
                        <div class="row">
                            <button type="button" class="btn" onclick="createGuest()">Create</button>
                            <button type="button" class="btn ghost" onclick="generateQR()">QR</button>
                        </div>
                    </form>
                </div>

                <div style="display:flex;gap:12px;align-items:center;margin-top:6px;flex-wrap:wrap">
                    <div class="qr">
                        <img id="qrImg" class="hidden" src="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='120' height='120'><rect width='120' height='120' fill='%23f3f9ff'/><text x='50%' y='50%' dominant-baseline='middle' text-anchor='middle' font-size='12' fill='%230b76ef'>QR</text></svg>" alt="QR code" />
                    </div>
                    <div class="info">
                        <div><strong id="ssid">SSID: MyWiFi</strong></div>
                        <small id="pass">Password: ••••••••</small>
                    </div>
                </div>
            </aside>
        </section>

        <section id="status" class="card reveal" style="margin-bottom:12px">
            <h3 style="margin:0 0 10px">Network status</h3>
            <div style="display:flex;gap:12px;flex-wrap:wrap">
                <div style="flex:1;min-width:220px">
                    <p style="margin:0 0 6px"><strong>Router:</strong> Online</p>
                    <p style="margin:0;color:var(--muted)">IP: 192.168.1.1 · Model: AC-Pro</p>
                </div>
                <div style="flex:1;min-width:220px">
                    <p style="margin:0 0 6px"><strong>WAN:</strong> Connected</p>
                    <p style="margin:0;color:var(--muted)">ISP: ExampleNet · 250 Mbps</p>
                </div>
            </div>
        </section>

        <footer>
            © <?php echo date('Y'); ?> WiFi · <a href="#settings" style="color:var(--accent)">Admin</a>
        </footer>
    </div>

    <script>
        (function(){
            const menuBtn = document.getElementById('menuBtn');
            const nav = document.getElementById('mainNav');

            function toggleNav(){
                const expanded = menuBtn.getAttribute('aria-expanded') === 'true';
                menuBtn.setAttribute('aria-expanded', String(!expanded));
                nav.classList.toggle('responsive');
            }

            menuBtn.addEventListener('click', toggleNav);

            // Close mobile nav when resizing up
            window.addEventListener('resize', () => {
                if(window.innerWidth > 900){
                    nav.classList.remove('responsive');
                    menuBtn.setAttribute('aria-expanded', 'false');
                }
            });

            // entrance reveals
            function initReveals(){
                const obs = new IntersectionObserver((entries) => {
                    entries.forEach(e => {
                        if(e.isIntersecting){
                            e.target.classList.add('in');
                            obs.unobserve(e.target);
                        }
                    });
                }, {threshold: 0.12});
                document.querySelectorAll('.reveal, .feature').forEach(el => obs.observe(el));
            }

            // simple count-up for numeric stats
            function animateCounters(){
                const clients = document.getElementById('clientsCount');
                const throughput = document.getElementById('throughput');
                function run(el){
                    const target = parseInt(el.dataset.target || el.textContent.replace(/\D/g,''),10) || 0;
                    let current = 0;
                    const dur = 900;
                    const stepTime = Math.max(12, Math.floor(dur / Math.max(1,target)));
                    const timer = setInterval(() => {
                        current += Math.max(1, Math.round(target/20));
                        if(current >= target){
                            current = target; clearInterval(timer);
                        }
                        if(el.id === 'throughput') el.textContent = current + ' Mbps';
                        else el.textContent = current;
                    }, stepTime);
                }
                if(clients) run(clients);
                if(throughput) run(throughput);
            }

            // tilt effect for elements with .tilt
            function initTilt(){
                const nodes = document.querySelectorAll('.tilt');
                nodes.forEach(node => {
                    let rect = null;
                    let raf = null;
                    function onMove(e){
                        if(!rect) rect = node.getBoundingClientRect();
                        const x = (e.clientX - (rect.left + rect.width/2)) / rect.width;
                        const y = (e.clientY - (rect.top + rect.height/2)) / rect.height;
                        const rx = (y * 8) * -1;
                        const ry = (x * 12);
                        cancelAnimationFrame(raf);
                        raf = requestAnimationFrame(() => {
                            node.style.transform = `perspective(800px) rotateX(${rx}deg) rotateY(${ry}deg) translateZ(0)`;
                        });
                    }
                    function onLeave(){ node.style.transform = ''; }
                    node.addEventListener('mousemove', onMove);
                    node.addEventListener('mouseleave', onLeave);
                });
            }

            // Improve QR UX: fade-in when updated
            function setQR(src){
                const img = document.getElementById('qrImg');
                img.classList.add('hidden');
                // preload
                const tmp = new Image();
                tmp.onload = () => {
                    img.src = src;
                    requestAnimationFrame(()=> img.classList.remove('hidden'));
                };
                tmp.src = src;
            }

            // lightweight interactions for prototype
            window.createGuest = function(){
                const name = document.getElementById('guestName').value || 'Guest';
                const pass = document.getElementById('guestPass').value || generatePassword();
                document.getElementById('ssid').textContent = 'SSID: Guest-' + name;
                document.getElementById('pass').textContent = 'Password: ' + pass;
                const prev = document.getElementById('guestNotice');
                if(prev) prev.remove();
                const note = document.createElement('div');
                note.id = 'guestNotice';
                note.style.marginTop = '8px';
                note.style.color = 'var(--accent)';
                note.style.opacity = '0';
                note.style.transition = 'opacity 300ms var(--ease)';
                note.textContent = 'Guest created: ' + name;
                document.getElementById('guestForm').appendChild(note);
                requestAnimationFrame(()=> note.style.opacity = '1');
            }

            window.generatePassword = function(){
                return Math.random().toString(36).slice(-8);
            }

            window.generateQR = function(){
                const ssid = encodeURIComponent(document.getElementById('ssid').textContent.replace('SSID: ',''));
                const pass = encodeURIComponent(document.getElementById('pass').textContent.replace('Password: ',''));
                const payload = 'WIFI:T:WPA;S:' + ssid + ';P:' + pass + ';;';
                const url = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' + encodeURIComponent(payload);
                setQR(url);
            }

            // init on DOM ready
            document.addEventListener('DOMContentLoaded', () => {
                initReveals();
                animateCounters();
                initTilt();
                // reveal main title/lead explicitly
                requestAnimationFrame(()=> {
                    document.querySelector('.title')?.classList.add('in');
                    document.querySelector('.lead')?.classList.add('in');
                });
            });
        })();
    </script>
</body>
</html>