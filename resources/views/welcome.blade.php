<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portfolio - Resta Dwi</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  :root {
    --rose: #f1beb9;
    --rose-light: #f0c6c2;
    --rose-pale: #f6e6e4;
    --rose-bg: #ffffff;
    --text-dark: #2a1a19;
    --text-mid: #1d1919;
    --text-soft: #201818;
    --border: #ccadaa;
    --nav-bg: #c9948d;
    --shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }

  body { font-family: 'Poppins', sans-serif; background: var(--rose-bg); min-height: 100vh; }

  nav {
    background: var(--nav-bg);
    padding: 0 40px;
    display: flex;
    align-items: center;
    height: 55px;
    position: sticky;
    top: 0;
    z-index: 100;
  }

  .nav-brand { color: #1a1a1a; font-size: 16px; font-weight: 600; margin-right: auto; }
  .nav-links { display: flex; gap: 32px; }

  nav button {
    background: none;
    border: none;
    color: #1a1a1a;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 400;
    cursor: pointer;
    padding: 4px 0;
    border-bottom: 2px solid transparent;
    transition: border-color 0.2s, color 0.2s;
  }

  nav button:hover, nav button.active {
    border-bottom: 2px solid #1a1a1a;
    color: #000;
  }

  .page { display: none; }
  .page.active { display: block; animation: fadeIn 0.3s ease; }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
  }

  #home { display: none; min-height: calc(100vh - 55px); padding: 80px; align-items: center; gap: 80px; }
  #home.active { display: flex; }

  .home-photo {
    width: 280px; height: 280px; border-radius: 50%;
    background: #d4a9a3; flex-shrink: 0; overflow: hidden;
    display: flex; align-items: center; justify-content: center;
  }
  .home-photo img { width: 100%; height: 100%; object-fit: cover; }

  .home-text h1 { font-size: 38px; font-weight: 600; color: var(--text-dark); margin-bottom: 16px; line-height: 1.2; }
  .home-text h1 span { color: var(--rose-light); font-style: italic; font-weight: 300; }
  .home-text p { font-size: 15px; color: var(--text-mid); line-height: 1.8; max-width: 500px; margin-bottom: 32px; }

  .btn-next {
    display: inline-flex; align-items: center; gap: 8px;
    background: var(--rose-light); color: white; font-size: 14px;
    font-weight: 500; padding: 12px 28px; border-radius: 30px;
    cursor: pointer; border: none; box-shadow: var(--shadow);
  }

  .section-header { background: var(--nav-bg); height: 45px; width: 100%; }
  .section-title { text-align: center; font-size: 28px; font-weight: 500; color: var(--text-dark); padding: 40px 0 30px; }

  #about { display: none; min-height: calc(100vh - 55px); }
  #about.active { display: block; }
  .about-content { padding: 0 80px 60px; }

  .about-top {
    display: grid; grid-template-columns: 1fr 120px 1fr;
    gap: 24px; align-items: center; max-width: 900px; margin: 0 auto 32px;
  }

  .about-box { background: var(--rose-pale); border-radius: 24px; padding: 24px; min-height: 120px; box-shadow: var(--shadow); }
  .about-box label { font-size: 12px; font-weight: 600; color: var(--rose); display: block; margin-bottom: 8px; }
  .about-box p { font-size: 14px; color: var(--text-dark); line-height: 1.6; }

  .about-avatar {
    width: 100px; height: 100px; border-radius: 50%;
    background: var(--rose-pale); display: flex; align-items: center;
    justify-content: center; font-size: 44px; color: white; box-shadow: var(--shadow);
  }

  .about-bottom { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 24px; max-width: 900px; margin: 0 auto; }

  .about-desc-box { background: var(--rose-pale); border-radius: 24px; padding: 24px; min-height: 180px; box-shadow: var(--shadow); }
  .about-desc-box label { font-size: 12px; font-weight: 600; color: var(--rose); display: block; margin-bottom: 10px; }
  .about-desc-box p { font-size: 13px; color: var(--text-mid); line-height: 1.7; }

  #skills { display: none; min-height: calc(100vh - 55px); }
  #skills.active { display: block; }
  .skills-content { padding: 0 40px 60px; }

  .skills-wrapper {
    max-width: 700px;
    margin: 0 auto;
    background: var(--rose-pale);
    border-radius: 24px;
    padding: 32px;
    box-shadow: var(--shadow);
    display: flex;
    flex-direction: column;
    gap: 32px;
  }

  .skill-category-row {
    display: flex;
    align-items: flex-start;
    gap: 24px;
  }

  .skill-category-icon {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background: white;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
    box-shadow: var(--shadow);
    overflow: hidden;
  }

  .skill-category-icon img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
  }

  .skill-category-info { flex: 1; }

  .skill-category-name {
    font-size: 15px;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 10px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .skill-list { display: flex; flex-direction: column; gap: 6px; }

  .skill-list-item {
    font-size: 14px;
    color: var(--text-mid);
    line-height: 1.6;
  }

  .skill-list-item::before { content: '• '; color: var(--nav-bg); font-weight: 600; }

  #experience { display: none; min-height: calc(100vh - 55px); }
  #experience.active { display: block; }
  .exp-content { padding: 0 40px 60px; }

  .exp-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px; max-width: 1200px; margin: 0 auto;
  }

  .exp-card {
    background: var(--rose-pale); border-radius: 24px; padding: 32px;
    text-align: center; box-shadow: var(--shadow);
    display: flex; flex-direction: column; justify-content: flex-start;
  }

  .exp-card h4 { font-size: 18px; color: var(--rose); font-weight: 600; margin-bottom: 8px; }
  .exp-date { font-size: 13px; color: var(--text-soft); margin-bottom: 16px; }
  .exp-date::before { content: '• '; }
  .exp-card p { font-size: 14px; color: var(--text-mid); line-height: 1.7; }

  #projects { display: none; min-height: calc(100vh - 55px); }
  #projects.active { display: block; }
  .proj-content { padding: 0 40px 60px; }

  .proj-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 260px));
    gap: 30px; max-width: 1200px; margin: 0 auto; justify-content: center;
  }

  .proj-card {
    background: var(--rose-pale); border-radius: 24px; padding: 28px 20px;
    display: flex; flex-direction: column; align-items: center;
    cursor: pointer; transition: transform 0.2s, box-shadow 0.2s;
    box-shadow: var(--shadow); text-align: center; width: 100%;
  }

  .proj-card:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(0,0,0,0.12); }

  .proj-thumb {
    width: 130px; height: 130px; border-radius: 50%;
    background: #eadebc; display: flex; align-items: center;
    justify-content: center; overflow: hidden; flex-shrink: 0; margin-bottom: 16px;
  }

  .proj-thumb img { width: 100%; height: 100%; object-fit: cover; }
  .proj-card-body { padding: 0; flex-grow: 1; }

  .proj-card-body p {
    font-size: 14px; color: var(--text-mid); line-height: 1.6; text-align: center;
    display: -webkit-box; -webkit-line-clamp: 5; -webkit-box-orient: vertical; overflow: hidden;
  }

  #contact { display: none; min-height: calc(100vh - 55px); }
  #contact.active { display: block; }
  .contact-content { padding: 0 80px 60px; max-width: 650px; margin: 0 auto; }

  .contact-item {
    display: flex; align-items: center; gap: 16px;
    background: white; border: 1px solid var(--border);
    border-radius: 50px; padding: 14px 28px;
    margin-bottom: 20px; cursor: pointer; box-shadow: var(--shadow);
  }

  .contact-icon { width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; }
  .contact-item span.label { font-size: 15px; color: var(--text-dark); flex: 1; }
  .contact-arrow { color: var(--text-soft); font-size: 18px; }

  .btn-back {
    display: block; background: var(--rose-light); color: white;
    font-size: 14px; padding: 12px; border-radius: 30px; cursor: pointer;
    border: none; width: 160px; margin: 32px auto 0; text-align: center; box-shadow: var(--shadow);
  }

  #proj-detail { display: none; min-height: calc(100vh - 55px); }
  #proj-detail.active { display: block; }
  .detail-content { padding: 40px 80px 60px; max-width: 700px; margin: 0 auto; }

  .detail-card { background: white; border: 1px solid var(--border); border-radius: 24px; padding: 32px; box-shadow: var(--shadow); }
  .detail-thumb { width: 100%; height: 320px; background: var(--rose-pale); border-radius: 16px; overflow: hidden; margin-bottom: 24px; }
  .detail-thumb img { width: 100%; height: 100%; object-fit: cover; }
  .detail-card h3 { color: var(--nav-bg); font-size: 22px; font-weight: 600; margin-bottom: 12px; }
  .tech-tags { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
  .tech-tag { background: var(--rose-pale); color: var(--text-dark); padding: 4px 14px; border-radius: 20px; font-size: 12px; }
  .detail-card p { font-size: 15px; color: var(--text-mid); line-height: 1.8; }

  @media (max-width: 768px) {
    #home { padding: 40px 24px; flex-direction: column; text-align: center; }
    .home-photo { width: 180px; height: 180px; margin: 0 auto; }
    .home-text h1 { font-size: 26px; }
    .about-content { padding: 0 24px 40px; }
    .about-top { grid-template-columns: 1fr; }
    .about-avatar { margin: 0 auto; }
    .about-bottom { grid-template-columns: 1fr; }
    .skills-content, .exp-content, .proj-content { padding: 0 20px 40px; }
    .skills-wrapper { padding: 20px; }
    .skill-category-icon { width: 70px; height: 70px; font-size: 28px; }
    .contact-content { padding: 0 24px 40px; }
    .detail-content { padding: 24px; }
    .nav-links { gap: 16px; }
    nav { padding: 0 16px; }
    .proj-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 200px)); }
  }
</style>
</head>
<body>

<nav>
  <span class="nav-brand" onclick="showPage('home')" style="cursor: pointer;">HOME</span>
  <div class="nav-links">
    <button onclick="showPage('about')">About</button>
    <button onclick="showPage('skills')">Skills</button>
    <button onclick="showPage('experience')">Experience</button>
    <button onclick="showPage('projects')">Projects</button>
    <button onclick="showPage('contact')">Contact</button>
  </div>
</nav>

<div id="home" class="page active">
  <div class="home-photo">
    <img src="{{ asset('images/foto.jpeg') }}" alt="Resta Dwi">
  </div>
  <div class="home-text">
    <h1>Hallo, saya <span>Resta Dwi</span></h1>
    <p>Siswi SMKN 4 Tasikmalaya Jurusan Rekayasa Perangkat Lunak. Saya sedang mempelajari hal-hal baru. Melalui website ini, saya ingin berbagi projek yang telah saya kerjakan.</p>
    <button class="btn-next" onclick="showPage('about')">Next →</button>
  </div>
</div>

<div id="about" class="page">
  <div class="section-header"></div>
  <h2 class="section-title">ABOUT ME</h2>
  <div class="about-content">
    <div class="about-top">
      <div class="about-box"> <label>LOCATION:</label> <p>Kp. Golempang RT 01 / RW 07, Kelurahan Sukajaya, Kecamatan Purbaratu</p> </div>
      <div class="about-avatar">R</div>
      <div class="about-box"> <label>DATE OF BIRTH:</label> <p>20 Juli 2009</p> </div>
    </div>
    <div class="about-bottom">
      <div class="about-desc-box"> <label>DESKRIPSI:</label> <p>Saya mulai belajar coding dari nol dan setiap hari berusaha memahami satu hal baru. Walau masih banyak yang harus dipelajari, saya percaya proses tidak akan mengkhianati hasil!</p> </div>
      <div class="about-desc-box"> <label>VISION:</label> <p>Menjadi seorang web developer perempuan yang kompeten, kreatif, dan berdampak — yang bisa menciptakan pengalaman digital yang cantik sekaligus bermakna.</p> </div>
      <div class="about-desc-box"> <label>MISSION:</label> <p>Terus belajar dan berkembang setiap hari, membangun website yang tidak hanya indah tetapi juga bermanfaat bagi banyak orang.</p> </div>
    </div>
  </div>
</div>

<div id="skills" class="page">
  <div class="section-header"></div>
  <h2 class="section-title">MY SKILLS</h2>
  <div class="skills-content">
    <div class="skills-wrapper">
      @if($skills->isEmpty())
        <p style="text-align: center; color: var(--text-soft);">Belum ada data skill di database.</p>
      @else
        @php
          $categoryIcons = [
            'Design'      => '🎨',
            'Programming' => '💻',
            'Makeup'      => '💄',
            'Art'         => '🩰',
          ];
        @endphp
        @foreach($skills->groupBy('category') as $category => $items)
        <div class="skill-category-row">
          <div class="skill-category-icon">
            @if($items->first()->icon)
              <img src="{{ asset('storage/' . $items->first()->icon) }}" alt="{{ $category }}">
            @else
              {{ $categoryIcons[$category] ?? '⭐' }}
            @endif
          </div>
          <div class="skill-category-info">
            <div class="skill-category-name">{{ $category }}</div>
            <div class="skill-list">
              @foreach($items as $skill)
              <div class="skill-list-item">{{ $skill->name }} ({{ $skill->percentage }}%)</div>
              @endforeach
            </div>
          </div>
        </div>
        @endforeach
      @endif
    </div>
  </div>
</div>

<div id="experience" class="page">
  <div class="section-header"></div>
  <h2 class="section-title">My Experience</h2>
  <div class="exp-content">
    <div class="exp-grid">
      @if($experiences->isEmpty())
        <p style="text-align: center; color: var(--text-soft); grid-column: 1/-1;">Belum ada data pengalaman di database.</p>
      @else
        @foreach($experiences as $exp)
        <div class="exp-card">
          <h4>{{ $exp->title }}</h4>
          <div class="exp-date">{{ $exp->date }}</div>
          <p>{{ $exp->description }}</p>
        </div>
        @endforeach
      @endif
    </div>
  </div>
</div>

<div id="projects" class="page">
  <div class="section-header"></div>
  <h2 class="section-title">My Projects</h2>
  <div class="proj-content">
    <div class="proj-grid">
      @if($projects->isEmpty())
        <p style="text-align: center; color: var(--text-soft); grid-column: 1/-1;">Belum ada data projek di database.</p>
      @else
        @foreach($projects as $index => $project)
        <div class="proj-card" onclick="showProjDetail({{ $index }})">
          <div class="proj-thumb">
            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}">
          </div>
          <div class="proj-card-body">
            <p>{{ $project->description }}</p>
          </div>
        </div>
        @endforeach
      @endif
    </div>
  </div>
</div>

<div id="proj-detail" class="page">
  <div class="detail-content">
    <div class="detail-card">
      <div class="detail-thumb"><img id="detail-img" src="" alt=""></div>
      <h3 id="detail-title"></h3>
      <div class="tech-tags" id="detail-tags"></div>
      <p id="detail-desc"></p>
      <br>
      <button class="btn-back" onclick="showPage('projects')">← Kembali ke Projects</button>
    </div>
  </div>
</div>

<div id="contact" class="page">
  <div class="section-header"></div>
  <h2 class="section-title">Contact Me</h2>
  <div class="contact-content">
    <div class="contact-item" onclick="window.open('https://wa.me/6285824509522','_blank')">
      <div class="contact-icon"><img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" width="32" height="32" alt="WhatsApp"></div>
      <span class="label">+62 858-2450-9522</span> <span class="contact-arrow">→</span>
    </div>
    <div class="contact-item" onclick="window.open('mailto:restacantik@gmail.com','_blank')">
      <div class="contact-icon"><img src="https://upload.wikimedia.org/wikipedia/commons/7/7e/Gmail_icon_%282020%29.svg" width="28" height="28" alt="Email"></div>
      <span class="label">restacantik@gmail.com</span> <span class="contact-arrow">→</span>
    </div>
    <div class="contact-item" onclick="window.open('https://instagram.com/_restadwilestari','_blank')">
      <div class="contact-icon"><img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png" width="30" height="30" alt="Instagram"></div>
      <span class="label">_restadwilestari</span> <span class="contact-arrow">→</span>
    </div>
    <button class="btn-back" onclick="showPage('home')">Back</button>
  </div>
</div>

<script>
  const projects = @json($projects);

  function showPage(id) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    const targetPage = document.getElementById(id);
    if (targetPage) targetPage.classList.add('active');
    window.scrollTo(0, 0);
  }

  function showProjDetail(idx) {
    const p = projects[idx];
    const img = document.getElementById('detail-img');
    img.src = "{{ asset('storage') }}/" + p.image;
    img.alt = p.title;
    document.getElementById('detail-title').textContent = p.title;
    document.getElementById('detail-desc').textContent = p.description;
    const tagsEl = document.getElementById('detail-tags');
    if(p.tech_stack) {
      tagsEl.innerHTML = p.tech_stack.split(',').map(t => `<span class="tech-tag">${t.trim()}</span>`).join('');
    } else {
      tagsEl.innerHTML = '';
    }
    showPage('proj-detail');
  }
</script>
</body>
</html>