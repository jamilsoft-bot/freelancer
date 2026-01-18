<style>
      /* --- GLOBAL VARIABLES --- */
      :root {
        --primary: #007bff;
        --primary-dark: #0056b3;
        --accent: #00bcd4;
        --accent-dark: #0097a7;
        --text-dark: #333;
        --text-light: #fff;
        --bg-light: #f8f9fa;
        --card-bg: #fff;
        --success: #28a745;
        --warning: #ffc107;
        --danger: #dc3545;
        --info: #17a2b8;
        --border: #e0e0e0;
      }

      /* --- RESET & BASE STYLES --- */
      * {
        box-sizing: border-box;
      }

      .container {
        width: 90%;
        max-width: 1200px;
        margin: 0 auto;
      }

      /* --- BUTTONS --- */
      .btn {
        display: inline-block;
        padding: 10px 20px;
        border-radius: 4px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 15px;
        text-align: center;
      }
      .btn-primary {
        background-color: var(--primary);
        color: var(--text-light);
      }
      .btn-primary:hover {
        background-color: var(--primary-dark);
      }

      .btn-secondary {
        background-color: transparent;
        color: var(--primary);
        border: 2px solid var(--primary);
      }
      .btn-secondary:hover {
        background-color: var(--primary);
        color: var(--text-light);
      }

      .btn-accent {
        background-color: var(--accent);
        color: var(--text-light);
      }
      .btn-accent:hover {
        background-color: var(--accent-dark);
      }

      .btn-danger {
        background-color: var(--danger);
        color: var(--text-light);
      }
      .btn-danger:hover {
        background-color: #bd2130;
      }

      /* --- HEADER & NAVIGATION --- */
      .header {
        background-color: var(--card-bg);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        padding: 15px 0;
        position: sticky;
        top: 0;
        z-index: 1000;
      }
      .nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
      }
      .logo {
        font-size: 24px;
        font-weight: 700;
        color: var(--primary);
        cursor: pointer;
      }

      /* Public Nav */
      .nav-links {
        display: flex;
        gap: 20px;
        align-items: center;
      }
      .nav-links a {
        color: var(--text-dark);
        font-weight: 500;
      }
      .nav-links a:hover {
        color: var(--primary);
      }

      /* Dashboard Nav */
      .nav-menu {
        display: flex;
        gap: 20px;
        align-items: center;
      }
      .nav-menu a {
        color: var(--text-dark);
        font-weight: 500;
        padding: 5px 0;
        border-bottom: 2px solid transparent;
      }
      .nav-menu a:hover,
      .nav-menu a.active {
        color: var(--primary);
        border-bottom-color: var(--primary);
      }
      .user-profile {
        display: flex;
        align-items: center;
        gap: 15px;
      }
      .user-avatar {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        border: 2px solid var(--accent);
        cursor: pointer;
        background-color: #eee;
      }

      /* --- VIEW MANAGEMENT --- */
      /* All views are hidden by default, JS toggles 'active' class */
      .view-section {
        display: none;
        padding: 40px 0;
        min-height: 80vh;
      }
      .view-section.active {
        display: block;
        animation: fadeIn 0.3s ease-in-out;
      }

      @keyframes fadeIn {
        from {
          opacity: 0;
          transform: translateY(10px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      /* --- CARDS & GRIDS --- */
      .card {
        background-color: var(--card-bg);
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        padding: 30px;
        margin-bottom: 25px;
      }
      .grid-2 {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
      }
      .grid-sidebar {
        display: grid;
        grid-template-columns: 250px 1fr;
        gap: 30px;
      }

      /* --- FORMS --- */
      .form-group {
        margin-bottom: 20px;
      }
      label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 14px;
      }
      input[type="text"],
      input[type="email"],
      input[type="password"],
      input[type="number"],
      select,
      textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid var(--border);
        border-radius: 4px;
        font-size: 15px;
        font-family: inherit;
      }

      /* --- LANDING PAGE SPECIFIC --- */
      .hero {
        text-align: center;
        padding: 60px 0;
      }
      .hero h1 {
        font-size: 42px;
        margin-bottom: 10px;
        color: var(--primary);
      }
      .hero h1 span {
        color: var(--accent);
      }
      .hero p {
        font-size: 18px;
        color: #666;
        margin-bottom: 30px;
      }

      /* --- AUTH PAGES SPECIFIC --- */
      .auth-container {
        max-width: 450px;
        margin: 50px auto;
        border-top: 5px solid var(--accent);
      }
      .auth-divider {
        display: flex;
        align-items: center;
        margin: 20px 0;
        color: #999;
      }
      .auth-divider::before,
      .auth-divider::after {
        content: "";
        flex: 1;
        border-bottom: 1px solid #eee;
      }
      .auth-divider::before {
        margin-right: 10px;
      }
      .auth-divider::after {
        margin-left: 10px;
      }

      /* --- ONBOARDING SPECIFIC --- */
      .progress-bar {
        display: flex;
        justify-content: space-between;
        margin-bottom: 40px;
        position: relative;
      }
      .progress-line {
        position: absolute;
        top: 14px;
        left: 0;
        right: 0;
        height: 2px;
        background: #eee;
        z-index: 1;
      }
      .progress-line-fill {
        position: absolute;
        top: 14px;
        left: 0;
        height: 2px;
        background: var(--primary);
        z-index: 2;
        transition: width 0.3s;
      }
      .step-item {
        position: relative;
        z-index: 3;
        text-align: center;
        font-size: 12px;
        color: #999;
        font-weight: 600;
      }
      .step-dot {
        width: 30px;
        height: 30px;
        background: #eee;
        border-radius: 50%;
        margin: 0 auto 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
      }
      .step-item.active {
        color: var(--primary);
      }
      .step-item.active .step-dot {
        background: var(--primary);
      }
      .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
      }
      .category-card {
        border: 2px solid var(--border);
        padding: 20px;
        text-align: center;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.2s;
      }
      .category-card:hover,
      .category-card.selected {
        border-color: var(--primary);
        background: #f0fdff;
      }

      /* --- DASHBOARD SPECIFIC --- */
      .job-card {
        border-bottom: 1px solid #eee;
        padding: 15px 0;
      }
      .job-card:last-child {
        border-bottom: none;
      }
      .job-card h3 {
        margin: 0 0 5px;
        font-size: 18px;
      }
      .job-meta {
        font-size: 13px;
        color: #777;
        margin-bottom: 10px;
      }
      .tag {
        background: #eee;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 11px;
        margin-right: 5px;
      }

      /* --- MESSAGING --- */
      .msg-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        height: 600px;
        border: 1px solid var(--border);
        border-radius: 8px;
        overflow: hidden;
      }
      .msg-list {
        background: #fff;
        border-right: 1px solid var(--border);
        overflow-y: auto;
      }
      .msg-item {
        padding: 15px;
        border-bottom: 1px solid #f5f5f5;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
      }
      .msg-item:hover,
      .msg-item.active {
        background: #f9f9f9;
      }
      .msg-chat {
        background: #f8f9fa;
        display: flex;
        flex-direction: column;
      }
      .chat-header {
        padding: 15px;
        background: #fff;
        border-bottom: 1px solid var(--border);
        font-weight: 600;
      }
      .chat-area {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
      }
      .bubble {
        max-width: 70%;
        padding: 10px 15px;
        border-radius: 15px;
        margin-bottom: 10px;
        font-size: 14px;
      }
      .bubble.in {
        background: #fff;
        align-self: flex-start;
        border: 1px solid #eee;
      }
      .bubble.out {
        background: var(--accent);
        color: #fff;
        align-self: flex-end;
        margin-left: auto;
      }
      .chat-input-box {
        padding: 15px;
        background: #fff;
        border-top: 1px solid var(--border);
        display: flex;
        gap: 10px;
      }

      /* --- FOOTER --- */
      .footer {
        background-color: #2c3e50;
        color: #ecf0f1;
        padding: 30px 0;
        margin-top: auto;
        font-size: 13px;
        text-align: center;
      }
      .footer a {
        color: #bdc3c7;
        margin: 0 10px;
      }

      /* --- RESPONSIVE --- */
      @media (max-width: 768px) {
        .grid-2,
        .grid-sidebar,
        .msg-layout {
          grid-template-columns: 1fr;
        }
        .nav-links,
        .nav-menu {
          display: none;
        } /* Simplified mobile nav */
        .hero h1 {
          font-size: 32px;
        }
      }
    </style>
<section id="view-home" class="view-section active">
        <div class="container">
          <div class="hero">
            <h1>
              Hire the best freelancers<br />for any job, <span>online</span>.
            </h1>
            <p>
              World's largest marketplace connecting clients and top-tier remote
              professionals.
            </p>
            <button
              onclick="app.router('signup')"
              class="btn btn-primary"
              style="padding: 15px 30px; font-size: 18px"
            >
              Hire a Freelancer
            </button>
            <button
              onclick="app.router('signup')"
              class="btn btn-secondary"
              style="padding: 15px 30px; font-size: 18px"
            >
              Earn Money Freelancing
            </button>
          </div>

          <div class="card" style="text-align: center">
            <h2>How Jamilsoft Works</h2>
            <div class="category-grid" style="margin-top: 30px">
              <div>
                <div style="font-size: 40px">📋</div>
                <h4>1. Post a Job</h4>
              </div>
              <div>
                <div style="font-size: 40px">✅</div>
                <h4>2. Choose Talent</h4>
              </div>
              <div>
                <div style="font-size: 40px">💬</div>
                <h4>3. Track Progress</h4>
              </div>
              <div>
                <div style="font-size: 40px">💳</div>
                <h4>4. Pay Safely</h4>
              </div>
            </div>
          </div>
        </div>
      </section>
