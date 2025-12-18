<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OVER HORIZON | Beyond the Event Horizon</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700&family=Oswald:wght@500;700&display=swap" rel="stylesheet">
    <style>
        /* --- RESET & BASICS --- */
        html { scroll-behavior: smooth; } 
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --bg-color: #050505; --text-main: #ffffff; --text-muted: #888888; --accent: #ffffff; }
        body { background-color: var(--bg-color); color: var(--text-main); font-family: 'Montserrat', sans-serif; line-height: 1.6; overflow-x: hidden; }
        h1, h2, h3 { font-family: 'Oswald', sans-serif; text-transform: uppercase; letter-spacing: 2px; }
        a { text-decoration: none; color: var(--text-main); transition: 0.3s; }
        
        /* --- NAVIGATION --- */
        nav {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 50px;
            background: rgba(0,0,0,0.95);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(5px);
            border-bottom: 1px solid #222;
            height: 150px; 
        }

        .nav-logo {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px 0;
        }

        .nav-logo img {
            height: 100%; 
            width: auto;
            object-fit: contain;
            display: block;
            transition: transform 0.3s ease;
        }

        .nav-logo:hover img { transform: scale(1.05); }

        .nav-links { z-index: 2; }
        .nav-links a { margin-left: 30px; font-size: 1rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; font-weight: bold; }
        .nav-links a:hover { color: var(--accent); }

        /* --- HERO SECTION --- */
        .hero { height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,1)), url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center; padding: 0 20px; }
        .hero h1 { font-size: 4rem; margin-bottom: 10px; line-height: 1.1; }
        .hero .est { font-size: 1rem; letter-spacing: 5px; color: var(--text-muted); margin-bottom: 20px; }
        .hero p { font-size: 1.2rem; margin-bottom: 40px; max-width: 600px; }
        
        .btn { 
            display: inline-block;
            padding: 15px 40px; 
            border: 2px solid var(--accent); 
            background: transparent; 
            color: var(--accent); 
            font-family: 'Oswald', sans-serif; 
            font-size: 1rem; 
            cursor: pointer; 
            text-transform: uppercase; 
            letter-spacing: 2px; 
            transition: all 0.3s ease; 
        }
        .btn:hover { background: var(--accent); color: var(--bg-color); }

        /* --- SECTIONS --- */
        .philosophy { padding: 100px 20px; text-align: center; background-color: #0a0a0a; }
        .philosophy h2 { font-size: 3rem; margin-bottom: 40px; }
        .philosophy-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; max-width: 1200px; margin: 0 auto; text-align: left; }
        .phil-card { padding: 20px; border-left: 1px solid #333; }
        .phil-card h3 { color: var(--text-muted); margin-bottom: 15px; font-size: 1.5rem; }
        .phil-card p { font-size: 0.95rem; color: #ccc; }

        .collection { padding: 100px 50px; background-color: var(--bg-color); }
        .section-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 60px; border-bottom: 1px solid #333; padding-bottom: 20px; }
        .section-header h2 { font-size: 2.5rem; }
        .collection-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        
        /* --- UPDATED COLLECTION CARD STYLES --- */
        .collection-item { position: relative; height: 600px; overflow: hidden; background: #111; cursor: pointer; }
        
        .collection-item img { width: 100%; height: 100%; object-fit: cover; filter: grayscale(30%) contrast(1.1); transition: transform 0.5s ease, filter 0.5s ease; }
        .collection-item:hover img { transform: scale(1.05); filter: grayscale(0%) contrast(1); }
        
        /* The Overlay Container */
        .overlay { 
            position: absolute; 
            bottom: 0; 
            left: 0; 
            width: 100%; 
            padding: 30px; 
            /* Make background darker on bottom to make text readable */
            background: linear-gradient(transparent, rgba(0,0,0,0.95) 20%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            transition: 0.3s ease;
        }

        .overlay h3 { font-size: 2rem; margin-bottom: 5px; transition: 0.3s ease; }
        .overlay span.number { font-size: 0.9rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }

        /* NEW: Hidden Metaphor Text */
        .metaphor-text {
            font-size: 0.9rem;
            color: #ccc;
            margin-bottom: 20px;
            max-height: 0;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s ease;
            overflow: hidden;
            font-weight: 300;
            border-left: 2px solid var(--accent);
            padding-left: 15px;
        }

        /* NEW: Hidden View Button */
        .card-btn {
            display: inline-block;
            padding: 10px 25px;
            border: 1px solid #fff;
            color: #fff;
            text-transform: uppercase;
            font-family: 'Oswald', sans-serif;
            font-size: 0.8rem;
            letter-spacing: 1px;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s ease 0.1s; /* Slight delay */
            width: fit-content;
        }
        
        .card-btn:hover { background: #fff; color: #000; }

        /* HOVER EFFECTS: REVEAL TEXT */
        .collection-item:hover .metaphor-text {
            max-height: 100px; /* Expands height */
            opacity: 1;
            transform: translateY(0);
            margin-bottom: 15px;
        }

        .collection-item:hover .card-btn {
            opacity: 1;
            transform: translateY(0);
        }

        /* Shift the Title up slightly on hover */
        .collection-item:hover h3 {
            transform: translateY(-5px);
            color: var(--accent);
        }


        footer { padding: 50px; background: #000; border-top: 1px solid #222; text-align: center; }
        .footer-logo { width: 100px; margin-bottom: 20px; opacity: 0.8; }
        .footer-text { color: var(--text-muted); font-size: 0.8rem; margin-top: 20px; }

        @media (max-width: 768px) { 
            .hero h1 { font-size: 2.5rem; } 
            nav { height: 100px; justify-content: center; } 
            .nav-logo { position: static; transform: none; width: 100%; height: 80%; }
            .nav-logo img { height: 100%; width: auto; margin: 0 auto; }
            .nav-links { display: none; } 
            .collection { padding: 50px 20px; } 
            /* On mobile, show text always or adjust behavior */
            .collection-item:hover .metaphor-text { max-height: 150px; }
        }
    </style>
</head>
<body>

    <nav>
        <a href="#" class="nav-logo">
            <img src="images/weblogo.png" alt="Overhorizon Logo">
        </a>
        <div class="nav-links">
            <a href="#">The Shift</a>
            <a href="#collections">Collection</a>
            <a href="#">Contact</a>
        </div>
    </nav>

    <header class="hero">
        <div class="est">EST. 2024</div>
        <h1>BEYOND THE<br>EVENT HORIZON</h1>
        <p>Don't just reach the limit. Evolve.</p>
        <a href="#collections" class="btn">View Collection</a>
    </header>

    <section class="philosophy">
        <h2>THE SHIFT</h2>
        <div class="philosophy-grid">
            <div class="phil-card">
                <h3>The Boundary</h3>
                <p>At the event horizon of a black hole, the laws of physics shift. Time dilates, and what was once a boundary becomes a gateway to the unknown.</p>
            </div>
            <div class="phil-card">
                <h3>The Threshold</h3>
                <p>Overhorizon represents this very threshold in your own life. It is the moment you push past your perceived limits, ignoring the constraints that tell you to stop.</p>
            </div>
            <div class="phil-card">
                <h3>The Evolution</h3>
                <p>When you cross that line—in the gym, in business, or in mind—you don't just succeed; you evolve.</p>
            </div>
        </div>
    </section>

    <section id="collections" class="collection">
        <div class="section-header">
            <h2>THE COLLECTION</h2>
            <span>01 / 02 / 03 / 04</span>
        </div>

        <div class="collection-grid">
            
            <a href="#" class="collection-item">
                <img src="images/shirt.jpg" alt="Overhorizon Apparel">
                <div class="overlay">
                    <span class="number">01.</span>
                    <h3>SINGULARITY</h3>
                    <p class="metaphor-text">Infinite density. Pure potential. The universe began as a single point. So does your evolution.</p>
                    <span class="card-btn">VIEW</span>
                </div>
            </a>

            <a href="#" class="collection-item">
                <img src="images/Archetypes.png" alt="Archetypes">
                <div class="overlay">
                    <span class="number">02.</span>
                    <h3>Archetypes</h3>
                    <p class="metaphor-text">Burn the blueprint. Break the cast. The future is heavy, So bury the past. Shatter the mold. Forge the Archetype.</p>
                    <span class="card-btn">VIEW</span>
                </div>
            </a>

            <a href="#" class="collection-item">
                <img src="images/REMNANT.png" alt="REMNANT">
                <div class="overlay">
                    <span class="number">03.</span>
                    <h3>REMNANT</h3>
                    <p class="metaphor-text">From the death of stars comes the gold of the future. These Remnants survive the dark to rise Over the Horizon.</p>
                    <span class="card-btn">VIEW</span>
                </div>
            </a>

            <a href="#" class="collection-item">
                <img src="images/wintercollection.png" alt="Winter Collection">
                <div class="overlay">
                    <span class="number">04.</span>
                    <h3>WINTER IS COMING</h3>
                    <p class="metaphor-text">The cold reveals the cracks. Forge yourself to withstand the freeze.</p>
                    <span class="card-btn">VIEW</span>
                </div>
            </a>

        </div>
    </section>

    <footer>
        <img src="images/weblogo.png" alt="Overhorizon Logo" class="footer-logo">
        <p style="color: #fff; letter-spacing: 2px;">GO OVERHORIZON.</p>
        <div class="footer-text">
            &copy; 2024 OVER HORIZON. ALL RIGHTS RESERVED.
        </div>
    </footer>

</body>
</html>