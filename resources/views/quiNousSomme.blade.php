<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="Découvrez l'Association Initiative Al Amal, fondée en 2018 pour aider les jeunes en situation précaire à s'intégrer socio-économiquement. Apprenez-en plus sur notre histoire, notre impact et notre bureau exécutif."
    />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
      rel="stylesheet"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
    <title>AIAIS</title>
    <style>
      * {
        padding: 0;
        margin: 0;
        box-sizing: border-box;
      }

      body {
        font-family: "Poppins", sans-serif;
      }
      .header .date-time {
        color: #fff;
        font-size: 14px;
      }
      .header {
        display: flex;
        justify-content: space-between;
        background-color: #a2140f;
        top: 0;
        left: 0;
        width: 100%;
        align-items: center;
        transition: top 0.5s;
        height: 50px;
        padding: 0 20px;
        z-index: 1000;
      }

      .sticky {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
      }

      .social-icons,
      .menu-items {
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .social-icons a img {
        width: 20px;
        height: 20px;
      }
      .social-icons a:nth-child(1) img {
        width: 25px;
        height: 25px;
      }

      .menu-items a,
      .social-icons a {
        color: #fff;
        padding: 0 10px;
        text-decoration: none;
        font-size: 14px;
      }

      .navbar {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        padding: 10px 40px 10px 30px;
        z-index: 1000;
        width: 100% !important;
        margin: 0 !important;
        left: 0;
        right: 0;
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border-radius: 0 !important;
        transition: all 0.35s ease;
        position: sticky;
        top: 20px;
        box-sizing: border-box;
      }
      
      .navbar.sticky {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        transform: translateX(0) !important;
        width: 100% !important;
        border-radius: 0 !important;
        margin: 0 !important;
        padding: 8px 40px;
        background: white !important;
        border: none !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
      }

      .navbar.sticky .nav-links a {
        color: #1f2430 !important;
      }

      .navbar.sticky .nav-links a:hover {
        background: rgba(0, 0, 0, 0.05) !important;
        color: #1f2430 !important;
      }

      .navbar.sticky .second-button {
        border-color: #1f2430 !important;
      }

      .navbar.sticky .second-button a {
        color: #1f2430 !important;
      }

      .navbar.sticky .second-button:hover {
        background: rgba(0, 0, 0, 0.05) !important;
        border-color: #1f2430 !important;
      }

      .navbar .logo {
        width: 250px;
        height: 80px;
        overflow: hidden;
      }

      .navbar .logo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
      }

      .nav-links {
        display: flex;
        align-items: center;
        gap: 8px;
      }

      .nav-links a {
        text-decoration: none;
        padding: 8px 16px;
        color: white;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        border-radius: 8px;
      }
      
      .nav-links a:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
      }

      .nav-buttons {
        display: flex;
        gap: 10px;
      }

      .first-button a,
      .second-button a {
        text-decoration: none;
      }

      .first-button {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        padding: 10px 24px;
        border-radius: 12px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
      }

      .first-button:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
        cursor: pointer;
      }
      .first-button a {
        color: #fff;
        font-weight: 600;
      }

      .second-button {
        border: 1px solid rgba(255, 255, 255, 0.3);
        padding: 10px 24px;
        border-radius: 12px;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.05);
      }

      .second-button:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: translateY(-2px);
        cursor: pointer;
        border-color: rgba(255, 255, 255, 0.5);
      }

      .second-button a {
        color: white;
        font-weight: 500;
      }

      .hamburger-menu {
        display: none;
      }

      .side-menu {
        position: fixed;
        top: 0;
        left: -300px;
        width: 300px;
        height: 100%;
        background-color: #fff;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        transition: left 0.3s ease-in-out;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
      }

      .side-menu a {
        text-decoration: none;
        color: #333;
        font-size: 18px;
        padding: 40px 0;
      }
      .side-menu.show {
        left: 0;
      }

      /* ======================= */

      /* Modern Page Hero Section */
      .page-hero-section {
        position: absolute !important;
        top: 50px !important;
        left: 0 !important;
        width: 100% !important;
        height: calc(100vh - 50px) !important;
        min-height: calc(100vh - 50px) !important;
        z-index: 1;
      }

      .page-hero-background {
        position: relative;
        width: 100% !important;
        height: calc(100vh - 50px) !important;
        min-height: calc(100vh - 50px) !important;
        max-height: calc(100vh - 50px) !important;
        background-image: url('/team_2025.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: scroll;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
      }

      .page-hero-background::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(
          135deg,
          rgba(32, 79, 1, 0.85) 0%,
          rgba(200, 24, 19, 0.75) 50%,
          rgba(32, 79, 1, 0.65) 100%
        );
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
      }

      .page-hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: transparent;
        z-index: 1;
      }

      .page-hero-content {
        position: relative;
        z-index: 300;
        max-width: 900px;
        padding: 150px 40px 80px 40px;
        text-align: center;
        color: white;
      }

      .page-hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 24px;
        line-height: 1.2;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        letter-spacing: -0.5px;
      }

      .page-hero-subtitle {
        font-size: 1.25rem;
        line-height: 1.8;
        margin-bottom: 40px;
        opacity: 0.95;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
      }

      .page-hero-spacer {
        height: calc(100vh - 50px);
      }

      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(30px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      @media (max-width: 768px) {
        .page-hero-background {
          min-height: 70vh;
          background-attachment: fixed;
        }
        
        .page-hero-spacer {
          height: 70vh;
        }

        .page-hero-title {
          font-size: 2.5rem;
          margin-bottom: 20px;
        }

        .page-hero-subtitle {
          font-size: 1rem;
          padding: 0 20px;
        }

        .page-hero-content {
          padding: 60px 20px;
        }

        .intro {
          margin-top: 70vh;
        }
      }

      .intro {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 50px 0;
        position: relative;
        z-index: 2;
        background-color: #f6f7fb;
        margin-top: calc(100vh - 50px);
      }

      .intro h1 {
        font-size: 36px;
        font-weight: bold;
        margin-bottom: 40px;
        color: #c81813;
      }

      .intro img {
        width: 100%;
        height: auto;
        max-width: 1500px;
        border-radius:20px;
      }

      .intro-dis {
        max-width: 1800px;
        text-align: center;
        padding: 20px;
        margin-top: 20px;
      }
      .intro-dis h2 {
        font-size: 30px;
        color: #c81813;
        font-weight: bold;
        margin-bottom: 20px;
      }
      .intro-dis p {
        margin-top: 20px;
      }

      @media (max-width: 900px) {
        .intro h1 {
          font-size: 26px;
        }
        .intro img {
          width: 80%;
        }
        .intro-dis h2 {
          font-size: 26px;
        }
        .intro-dis p {
          text-align: justify;
        }
      }

      /* ======================= */

      .stats {
        height: 70vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        background-color: #c81813;
        padding: 50px 20px;
      }

      .stats h1 {
        color: #fff;
        font-size: 36px;
        font-weight: bold;
        margin-bottom: 40px;
        text-align: center;
      }

      .dashboard {
        display: flex;
        justify-content: center;
        align-items: stretch;
        gap: 2rem;
        width: 100%;
        max-width: 1200px;
      }

      .stat-card {
        background-color: #fff;
        border-radius: 1rem;
        padding: 2rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1),
          0 4px 6px -2px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
        overflow: hidden;
      }

      .stat-card:hover {
        transform: translateY(-5px);
      }

      .stat-card.expanded {
        flex: 3;
      }

      .card-icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        color: #ef4444;
      }

      .card-value {
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
        color: #dc2626;
      }

      .card-title {
        font-size: 1.2rem;
        color: #6b7280;
      }

      .graph-container {
        display: none;
        height: 150px;
        width: 100%;
        margin-top: 1.5rem;
      }

      .expanded .graph-container {
        display: block;
      }

      .click-indicator {
        position: absolute;
        bottom: 5px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 0.9rem;
        color: #6b7280;
        display: flex;
        align-items: center;
        opacity: 0.7;
        transition: opacity 0.3s ease;
      }

      .click-indicator i {
        margin-right: 5px;
      }

      .stat-card:hover .click-indicator {
        opacity: 1;
      }

      .expanded .click-indicator {
        display: none;
      }

      @media (max-width: 900px) {
        .stats {
          height: auto;
          padding: 40px 10px;
        }

        .stats h1 {
          font-size: 28px;
          margin-bottom: 30px;
        }

        .dashboard {
          flex-direction: column;
          align-items: center;
          gap: 1.5rem;
        }

        .stat-card {
          width: 100%;
          max-width: 350px;
        }

        .stat-card.expanded {
          order: unset; /* Remove the order property */
          max-width: none; /* Allow the card to expand fully */
          width: 100%; /* Ensure full width */
        }

        .card-value {
          font-size: 2rem;
        }

        .card-title {
          font-size: 1rem;
        }

        .graph-container {
          height: 200px; /* Increase the height for better visibility */
        }
      }

      /* ======================================= */

      .word {
        display: flex;
        align-items: center;
        padding: 40px;
        border-radius: 10px;
      }

      .word img {
        flex: 0 0 80px;
        width: 100%;
        height: 40rem;
        margin-right: 20px;
        border-radius: 8px;
        transition: transform 0.3s ease;
      }

      .word-content {
        flex: 1;
        height: 100%;
      }

      .word-content h1 {
        font-size: 36px;
        font-weight: bold;
        color: #c81813;
        margin-bottom: 10px;
        transition: color 0.3s ease;
      }

      .word-content p {
        font-size: 16px;
        line-height: 1.6;
        color: #666;
        margin-bottom: 20px;
      }

      .word-content strong {
        display: block;
        margin-top: 20px;
        font-weight: bold;
        color: #333;
        transition: color 0.3s ease;
      }

      .word-content strong:hover {
        color: #666;
      }

      .word-content strong::before {
        content: "Président,";
        display: block;
        font-size: 16px;
        color: #666;
      }

      @media only screen and (max-width: 900px) {
        .word {
          flex-direction: column;
          margin-top: 20px;
        }

        .word img {
          margin-right: 0;
          margin-bottom: 20px;
          width: 100%;
        }

        .word-content h1 {
          font-size: 20px;
        }

        .word-content p {
          font-size: 14px;
        }
      }
      /* ======================== */
      .footer {
        background-color: #1a252e;
        margin-top: 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
      }

      .footer .footer-container {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 20px;
        padding: 20px 0;
      }

      .footer .info h1,
      .footer .socials h1,
      .footer .don h1 {
        font-size: 24px;
        font-weight: bold;
        color: #fff;
        padding: 10px 0;
      }

      .footer .info li,
      .footer .socials li {
        list-style: none;
        font-size: 14px;
        color: #fff;
        padding: 10px 0;
      }

      .footer .info a,
      .footer .socials a {
        text-decoration: none;
        color: #fff;
      }

      .footer .don h3,
      .footer .don p {
        color: #e0e0e0;
        font-size: 14px;
      }

      .footer .don .don-online {
        padding: 20px 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
      }

      .footer .don .don-online a {
        text-decoration: none;
        color: #fff;
        font-size: 14px;
        background-color: #a2140f;
        padding: 10px 20px;
        border-radius: 10px;
        width: 130px;
        margin-top: 10px;
      }

      @media only screen and (max-width: 900px) {
        .header {
          display: none;
        }

        .navbar {
          position: relative;
        }

        .nav-links {
          display: none;
        }
        .first-button,
        .second-button {
          display: none;
        }

        .navbar .logo {
          width: 250px;
          height: 100px;
          overflow: hidden;
        }

        .hamburger-menu {
          width: 30px;
          height: 20px;
          display: flex;
          flex-direction: column;
          justify-content: space-between;
          cursor: pointer;
        }

        .bar {
          width: 100%;
          height: 4px;
          background-color: #333;
          transition: transform 0.3s ease;
        }
        .stat-card:nth-child(-n + 3) {
          display: block;
        }

        .footer .socials {
          display: none;
        }

        .footer .footer-container {
          grid-template-columns: 1fr 1fr;
          padding: 0 20px;
        }

        .footer .info h1,
        .footer .don h1 {
          font-size: 16px;
        }

        .footer .don .don-online {
          display: none;
        }

        .timeline {
          margin: 50px auto;
        }

        .timeline::after {
          left: 20px;
        }

        .timeline-item {
          width: 100%;
          padding-left: 40px;
          padding-right: 25px;
        }

        .timeline-item::before {
          left: 60px;
          border: medium solid #c81813;
          border-width: 10px 10px 10px 0;
          border-color: transparent #c81813 transparent transparent;
        }

        .timeline-item::after {
          left: 15px;
        }

        .left::before,
        .right::before {
          left: 60px;
          border: medium solid #c81813;
          border-width: 10px 10px 10px 0;
          border-color: transparent #c81813 transparent transparent;
        }

        .left::after,
        .right::after {
          left: 15px;
        }
      }
    </style>

    <style>
      .timeline-section {
        padding: 50px 0;
      }

      .timeline-section h2 {
        text-align: center;
        color: #c81813;
        margin-bottom: 40px;
      }

      .timeline {
        position: relative;
        max-width: 1200px;
        margin: 0 auto;
      }

      .timeline::after {
        content: "";
        position: absolute;
        width: 6px;
        background-color: #c81813;
        top: 0;
        bottom: 0;
        left: 50%;
        margin-left: -3px;
      }

      .timeline-item {
        padding: 10px 40px;
        position: relative;
        background-color: inherit;
        width: 50%;
      }

      .timeline-item::after {
        content: "";
        position: absolute;
        width: 25px;
        height: 25px;
        right: -17px;
        background-color: #c81813;
        border: 4px solid #c81813;
        top: 15px;
        border-radius: 50%;
        z-index: 1;
      }

      .left {
        left: 0;
      }

      .right {
        left: 50%;
      }

      .left::before {
        content: " ";
        height: 0;
        position: absolute;
        top: 22px;
        width: 0;
        z-index: 1;
        right: 30px;
        border: medium solid #c81813;
        border-width: 10px 0 10px 10px;
        border-color: transparent transparent transparent #c81813;
      }

      .right::before {
        content: " ";
        height: 0;
        position: absolute;
        top: 22px;
        width: 0;
        z-index: 1;
        left: 30px;
        border: medium solid #c81813;
        border-width: 10px 10px 10px 0;
        border-color: transparent #c81813 transparent transparent;
      }

      .right::after {
        left: -16px;
      }

      .content {
        padding: 20px 30px;
        background-color: white;
        position: relative;
        border-radius: 6px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      }

      .content h3 {
        color: #c81813;
      }

      @media (max-width: 900px) {
        .timeline::after {
          left: 31px;
        }

        .timeline-item {
          width: 100%;
          padding-left: 70px;
          padding-right: 25px;
        }

        .timeline-item::before {
          left: 60px;
          border: medium solid #c81813;
          border-width: 10px 10px 10px 0;
          border-color: transparent #c81813 transparent transparent;
        }

        .left::after,
        .right::after {
          left: 15px;
        }

        .right {
          left: 0%;
        }
      }
    </style>

    <style>
      .timeline-section {
        padding: 50px 0;
      }

      .timeline-section h2 {
        text-align: center;
        color: #c81813;
        margin-bottom: 40px;
      }

      .timeline {
        position: relative;
        max-width: 1200px;
        margin: 0 auto;
      }

      .timeline::after {
        content: "";
        position: absolute;
        width: 6px;
        background-color: #c81813;
        top: 0;
        bottom: 0;
        left: 50%;
        margin-left: -3px;
      }

      .timeline-item {
        padding: 10px 40px;
        position: relative;
        background-color: inherit;
        width: 50%;
      }

      .timeline-item::after {
        content: "";
        position: absolute;
        width: 25px;
        height: 25px;
        right: -17px;
        background-color: white;
        border: 4px solid #c81813;
        top: 15px;
        border-radius: 50%;
        z-index: 1;
      }

      .left {
        left: 0;
      }

      .right {
        left: 50%;
      }

      .content {
        padding: 20px 30px;
        background-color: white;
        position: relative;
        border-radius: 6px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        opacity: 0;
        transition: all 0.5s ease-in-out;
        transform: translateY(50px);
      }

      .content h3 {
        color: #c81813;
      }

      .timeline-item.show .content {
        opacity: 1;
        transform: translateY(0);
      }

      /* Mobile styles */
      @media (max-width: 900px) {
        .timeline::after {
          display: none;
        }

        .timeline-item {
          width: 100%;
          padding-left: 20px;
          padding-right: 20px;
          margin-bottom: 30px;
        }

        .timeline-item::after {
          display: none;
        }

        .timeline-item::before {
          display: none;
        }

        .left,
        .right {
          left: 0;
        }

        .content {
          padding: 15px;
          margin: 0 15px;
        }

        .content h3 {
          font-size: 1.2em;
          margin-bottom: 10px;
        }

        .content p {
          font-size: 0.9em;
        }
      }
    </style>

    <style>
      .board {
        padding: 50px 0;
      }

      .board h1 {
        text-align: center;
        color: #c81813;
        font-size: 36px;
      }

      .executive-board {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        text-align: center;
        margin-top: 40px;
      }

      .president {
        grid-column: span 3;
      }

      .member {
        padding: 15px;
      }

      .executive-board img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 15px;
      }

      .executive-board h1,
      h3 {
        margin: 0;
        font-size: 1.25rem;
        color: #333;
      }

      .executive-board p {
        margin: 5px 0;
        font-size: 1rem;
        color: #666;
      }

      .executive-board h2 {
        color: red;
        margin-bottom: 10px;
      }

      /* Responsive styles */
      @media (max-width: 900px) {
        .executive-board {
          grid-template-columns: 1fr 1fr;
          grid-template-rows: auto;
        }

        .president {
          grid-column: span 1;
        }

        .executive-board img {
          width: 120px;
          height: 120px;
        }

        .board h1 {
          font-size: 28px;
        }
      }

      @media (max-width: 480px) {
        .executive-board img {
          width: 100px;
          height: 100px;
        }

        .executive-board h1 {
          font-size: 1rem;
        }

        .executive-board p {
          font-size: 0.9rem;
        }

        .board h1 {
          font-size: 24px;
        }
      }
    </style>

    <style>
      .cta {
        background-color: #c81813;
        color: #fff;
        text-align: center;
        padding: 100px 0;
      }

      .cta h2 {
        font-size: 2.5rem;
        margin-bottom: 30px;
      }

      .cta-button {
        display: inline-block;
        background-color: #fff;
        color: #c81813;
        padding: 15px 30px;
        margin-top: 20px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: bold;
        transition: background-color 0.3s ease;
      }

      .cta-button:hover {
        background-color: #f8f8f8;
      }
    </style>
    
    <style>
        .head-text {
        text-align: center;
        margin-top: 60px;
        margin-bottom: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-top: 100px;
      }

      .head-text h1
      {
        font-size: 36px;
        color:#c81813;
      }
      
      .head-text p{
          margin-top: 20px;
          max-width: 800px;
          color:#313131;
          line-height: 26px;
      }

      .team-container {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        max-width: 1200px;
        margin: 50px auto;
        padding: 20px;
        justify-items: center;
      }

      .card {
        position: relative;
        width: 250px;
        height: 350px;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
      }

      .card:hover {
        transform: translateY(-10px);
      }

      .profile-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
      }

      .card:hover .profile-img {
        transform: scale(1.1);
      }

      .card-info {
        position: absolute;
        bottom: 10px;
        width: 90%;
        background: rgba(255, 255, 255, 0.9);
        padding: 10px 0;
        border-radius: 8px;
        margin: 0 auto;
        left: 50%;
        transform: translateX(-50%);
        text-align: center;
      }

      .name {
        font-weight: bold;
        font-size: 1.1em;
      }

      .title {
        font-size: 0.9em;
        margin-top: 5px;
      }
      
      
      @media (max-width: 900px) {
          .head-text h1
          {
            font-size: 24px;
          }
      }
    </style>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
    />
    <link rel="stylesheet" href="{{ asset('css/index.css')}}" />
  </head>
  <body>
    @include('partials.navbar')
    
    <!-- Modern Hero Section -->
    <div class="page-hero-section">
      <div class="page-hero-background">
        <div class="page-hero-overlay"></div>
        <div class="page-hero-content">
          <h1 class="page-hero-title">Qui Nous Sommes</h1>
          <p class="page-hero-subtitle">Association Initiative Al Amal Pour L'integration Sociale</p>
        </div>
      </div>
    </div>

    <!-- Spacer to push intro section below hero -->
    <div class="page-hero-spacer"></div>

    <div class="intro" id="intro">
      <img src="/team_2025.jpg" alt="Équipe de l'association" />
      <div class="intro-dis">
        <h2>Notre Mission</h2>
        <p>
          Fondée en 2018, l'Association Initiative Al Amal aide les jeunes en
          situation précaire, notamment les anciens pensionnaires des
          établissements de protection sociale, à s'intégrer
          socio-économiquement. Elle propose des formations professionnelles, du
          développement personnel, et un accompagnement scolaire, tout en
          travaillant avec des partenaires pour offrir un réseau de soutien
          solide. L'association milite également pour des politiques inclusives
          en faveur de ces jeunes, afin de construire une société plus
          équitable.
        </p>
      </div>
    </div>

    <section class="stats dashboar-section">
      <h1>Certains de nos impacts</h1>
      <div class="dashboard">
        <div class="stat-card" data-type="housed">
          <div class="card-icon"><i class="fas fa-home"></i></div>
          <div class="card-value">0</div>
          <h2 class="card-title">Bénéficiaires logés</h2>
          <div class="graph-container">
            <canvas></canvas>
          </div>
          <div class="click-indicator">
            <i class="fas fa-chart-line"></i> Click to view graph
          </div>
        </div>
        <div class="stat-card" data-type="meals">
          <div class="card-icon"><i class="fas fa-utensils"></i></div>
          <div class="card-value">0</div>
          <h2 class="card-title">Repas distribués</h2>
          <div class="graph-container">
            <canvas></canvas>
          </div>
          <div class="click-indicator">
            <i class="fas fa-chart-line"></i> Click to view graph
          </div>
        </div>
        <div class="stat-card" data-type="sponsored">
          <div class="card-icon"><i class="fas fa-users"></i></div>
          <div class="card-value">0</div>
          <h2 class="card-title">Bénéficiaires parrainés</h2>
          <div class="graph-container">
            <canvas></canvas>
          </div>
          <div class="click-indicator">
            <i class="fas fa-chart-line"></i> Click to view graph
          </div>
        </div>
      </div>
    </section>

    <div class="word" id="word">
      <img
        src="president1.jpg"
        alt="Portrait de Hani El Harraq, Président de l'Association"
      />
      <div class="word-content">
        <h1>Mot de Président</h1>
        <p>
          Chers membres et partenaires de l'Association Initiative Al Amal pour
          l'Intégration Sociale,
        </p>
        <p>
          En cette nouvelle année, je tiens à exprimer ma profonde gratitude
          envers chacun d'entre vous , depuis la création de notre association
          en 2018, a contribué à faire de l'Initiative Al Amal un acteur majeur
          dans le domaine de la protection sociale et de l'insertion
          professionnelle des jeunes issus des établissements de protection
          sociale à travers tout le royaume. Notre engagement en faveur de la
          dignité, du droit à la deuxième chance et de la protection sociale
          demeure au cœur de notre action.
        </p>
        <p>
          En tant qu'association reconnue nationalement, nous avons consolidé
          notre impact grâce à des partenariats et des conventions fructueux
          avec le secteur public et privé. L'année à venir offre de nouvelles
          opportunités pour renforcer notre mission et étendre notre influence
          positive.
        </p>
        <p>
          Ensemble, continuons à œuvrer pour offrir un avenir prometteur aux
          jeunes orphelins, en mettant l'accent sur l'insertion sociale et
          professionnelle. Je compte sur votre engagement continu et votre
          soutien indéfectible pour faire de chaque initiative une source de
          transformation positive dans la vie de ceux que nous servons.
        </p>
        <p>Avec mes salutations les plus cordiales,</p>
        <strong>Hani El Harraq</strong>
      </div>
    </div>

    <div class="timeline-section" id="timeline">
      <h2>Notre Histoire</h2>
      <div class="timeline">
        <article class="timeline-item left">
          <div class="content">
            <h3>2018</h3>
            <p>
              sous la présidence de M. Hani EL HARRAQ. L'association se consacre
              à l'accompagnement et à l'encadrement des jeunes en situation
              précaire, en particulier les pensionnaires issus des
              établissements de protection sociale (EPS).
            </p>
          </div>
        </article>
        <article class="timeline-item right">
          <div class="content">
            <h3>2019</h3>
            <p>
              L'association établit des actions et partenariats avec des acteurs
              publics et privés, afin de renforcer son action et d'offrir un
              soutien complet aux jeunes bénéficiaires.
            </p>
          </div>
        </article>
        <article class="timeline-item left">
          <div class="content">
            <h3>2020</h3>
            <p>
              Elle réussit à élargir son réseau de partenaires, à renforcer ses
              Actions d'accompagnement, et à accroître son impact sur la vie des
              jeunes en situation précaire.
            </p>
          </div>
        </article>
        <article class="timeline-item right">
          <div class="content">
            <h3>2021</h3>
            <p>
              Lancement du programme "Forsa wa Taahil", ciblant différents
              profils de jeunes, notamment les orphelins bacheliers, les
              diplômés et ceux en recherche d'insertion professionnelle. Le
              programme vise à les accompagner vers l'emploi et l'autonomie.
            </p>
          </div>
        </article>
        <article class="timeline-item left">
          <div class="content">
            <h3>2022</h3>
            <p>
              on continuent de mettre en œuvre le programme
              d'étendre son champ d'action et de renforcer les collaborations
              pour atteindre nos objectifs d'intégration sociale et économique.
            </p>
          </div>
        </article>
        <article class="timeline-item right">
          <div class="content">
            <h3>2023</h3>
            <p>
                l'année 2023 a été une année de progrès et de réalisations pour l'Association
                Initiative Al Amal. Nous sommes fiers des avancées que nous avons accomplies
                et déterminés à poursuivre notre engagement envers un avenir meilleur pour tous.
            </p>
          </div>
        </article>
      </div>
    </div>

    <section class="board" id="board">
      <h1>Bureau Exécutif</h1>
      <div class="executive-board">
        <div class="president">
          <img src="president1.jpg" alt="Hani El Harraq" />
          <h1>Hani El Harraq</h1>
          <p>Président</p>
        </div>

        <div class="member">
          <img src="vp.jpg" alt="Mohamed El Biriti" />
          <h3>MOHAMED EL BIRITI</h3>
          <p>Vice-Président</p>
        </div>

        <div class="member">
          <img src="secretary.jpg" alt="Imane Benameur" />
          <h3>IMANE BENAMEUR</h3>
          <p>Secrétaire Général</p>
        </div>

        <div class="member">
          <img src="treasurer.jpg" alt="Chaimae Laqtib" />
          <h3>CHAIMAE LAQTIB</h3>
          <p>Trésorier</p>
        </div>

        <div class="member">
          <img src="vice-treasurer.jpg" alt="Omar Cherquaoui" />
          <h3>OMAR CHERQUAOUI</h3>
          <p>Vice Trésorier</p>
        </div>

        <div class="member">
          <img src="consultant.jpg" alt="Khadija Limoune" />
          <h3>KHADIJA LIMOUNE</h3>
          <p>Consultante</p>
        </div>
      </div>
    </section>

    <section class="cta">
      <div class="container">
        <h2>Rejoignez-nous dans notre mission</h2>
        <p>
          Ensemble, nous pouvons faire la différence dans la vie des jeunes en
          situation précaire.
        </p>
        <a href="/donation" class="cta-button">Nous Soutenir</a>
      </div>
    </section>
    
  <!--  <section>-->
  <!--    <div class="head-text">-->
  <!--      <h1>-->
  <!--        Apprenez à Connaître Notre Équipe-->
  <!--      </h1>-->
  <!--    </div>-->
      
  <!--    <div class="team-container">-->
  <!--      <div class="card">-->
  <!--        <img src="/hiba.jpg" alt="Hiba EL Hariri" class="profile-img" />-->
  <!--        <div class="card-info">-->
  <!--          <div class="name">Hiba EL Hariri</div>-->
  <!--          <div class="title">Psychologue</div>-->
  <!--        </div>-->
  <!--      </div>-->
  
  <!--      <div class="card">-->
  <!--        <img-->
  <!--          src="/kaoutar.jpg"-->
  <!--          alt="Kaoutar Zehdi"-->
  <!--          class="profile-img"-->
  <!--        />-->
  <!--        <div class="card-info">-->
  <!--          <div class="name">Kaoutar Zehdi</div>-->
  <!--          <div class="title">Responsable d'accueil</div>-->
  <!--        </div>-->
  <!--      </div>-->
  
  <!--      <div class="card">-->
  <!--        <img-->
  <!--          src="/chaimae.jpg"-->
  <!--          alt="Chaimae Laqtib"-->
  <!--          class="profile-img"-->
  <!--        />-->
  <!--        <div class="card-info">-->
  <!--          <div class="name">Chaimae Laqtib</div>-->
  <!--          <div class="title">Responsable de formation</div>-->
  <!--        </div>-->
  <!--      </div>-->
  
  <!--      <div class="card">-->
  <!--        <img src="/lahcen.jpg" alt="Lahcen Ahraoune" class="profile-img" />-->
  <!--        <div class="card-info">-->
  <!--          <div class="name">Lahcen Ahraouane</div>-->
  <!--          <div class="title">Responsable IT</div>-->
  <!--        </div>-->
  <!--      </div>-->
        
  <!--      <div class="card">-->
  <!--        <img src="/hind.jpeg" alt="Hind Echarqui" class="profile-img" />-->
  <!--        <div class="card-info">-->
  <!--          <div class="name">Hind Echarqui</div>-->
  <!--          <div class="title">Comptable Financier</div>-->
  <!--        </div>-->
  <!--      </div>-->
  
  <!--      <div class="card">-->
  <!--        <img-->
  <!--          src="/mohamed.jpg"-->
  <!--          alt="Mohamed Fassih"-->
  <!--          class="profile-img"-->
  <!--        />-->
  <!--        <div class="card-info">-->
  <!--          <div class="name">Mohamed Fassih</div>-->
  <!--          <div class="title">Assistant Social</div>-->
  <!--        </div>-->
  <!--      </div>-->
  
  <!--      <div class="card">-->
  <!--        <img-->
  <!--          src="/naaima.jpg"-->
  <!--          alt="Naaima El hani"-->
  <!--          class="profile-img"-->
  <!--        />-->
  <!--        <div class="card-info">-->
  <!--          <div class="name">Naaima El hani</div>-->
  <!--          <div class="title">Responsable d'hygiène</div>-->
  <!--        </div>-->
  <!--      </div>-->
  <!--    </div>-->
  <!--</section>-->

    <div class="footer">
      <div class="footer-container">
        <div class="info">
          <h1>Contact</h1>
          <ul>
            <li>
              <a
                href="https://www.google.com/maps/place/Association+initiative+al+amal+pour+l%E2%80%99int%C3%A9gration+sociale/@33.5803527,-7.6402854,17z/data=!3m1!4b1!4m6!3m5!1s0xda7d3004054250b:0x2953bda3c7954307!8m2!3d33.5803483!4d-7.6377105!16s%2Fg%2F11vqsc8g4d?entry=ttu"
                target="_blank"
                >Adresse:45 Bd Bir Anzarane <br />
                1er étage N°1 Maarif Casablanca</a
              >
            </li>

            <li>
              <a href="#">Telephone: 06 14 12 84 81</a>
            </li>

            <li>
              <a href="#">Phone: 05 26 62 26 26</a>
            </li>
            <li>
              <a
                href="https://mail.google.com/mail/?view=cm&fs=1&to=contact.aiais@gmail.com"
                target="_blank"
                >Email: contact.aiais@gmail.com</a
              >
            </li>
          </ul>
        </div>
        <div class="socials">
          <h1>Réseaux Sociaux</h1>
          <ul>
            <li>
              <a href="https://web.facebook.com/Hani.elharraq" target="_blank"
                >facebook</a
              >
            <li>
              <a href="https://www.linkedin.com/in/association-initiative-al-amal-pour-l-int%C3%A9gration-sociale-6569662b5/"
                >Linkedin</a
              >
            <li>
              <a href="https://www.instagram.com/initiative_alamal_association_/"
                >Instagram</a
              >
            </li>
          </ul>
        </div>
        <div class="don">
          <h1>Donation</h1>
          <h3>voulez-vous faire une Donation?</h3>
          <p>Voila notre RIB: 011 780 0000772000006736 41</p>
          <div class="don-online">
            <h3>ou tu peux faire un don en ligne?</h3>
            <a class="first-button" href="/donation">Faire un don</a>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script>
      const timeline = document.querySelector(".timeline");
      const prevButton = document.getElementById("prev");
      const nextButton = document.getElementById("next");

      let currentIndex = 0;
      const timelineItems = document.querySelectorAll(".timeline-item");

      prevButton.addEventListener("click", () => {
        currentIndex =
          (currentIndex - 1 + timelineItems.length) % timelineItems.length;
        timeline.scrollLeft = timelineItems[currentIndex].offsetLeft;
      });

      nextButton.addEventListener("click", () => {
        currentIndex = (currentIndex + 1) % timelineItems.length;
        timeline.scrollLeft = timelineItems[currentIndex].offsetLeft;
      });

      $(document).ready(function () {
        $(".owl-carousel").owlCarousel({
          loop: true,
          autoplay: true,
          autoplayTimeout: 10000,
          margin: 10,
          nav: true,
          responsive: {
            0: { items: 1 },
            600: { items: 1 },
            1000: { items: 1 },
          },
        });

        // Toggle Side Menu
        $(".hamburger-menu").click(function (event) {
          event.stopPropagation(); // Prevent the click event from reaching the document
          $(".side-menu").toggleClass("show");
        });

        // Close Side Menu when clicking outside of it
        $(document).click(function (event) {
          if (
            !$(event.target).closest(".side-menu").length &&
            !$(event.target).closest(".hamburger-menu").length
          ) {
            $(".side-menu").removeClass("show");
          }
        });
      });
    </script>
    <script>
      // Glide initialization (if needed)
      if (typeof Glide !== 'undefined' && document.querySelector(".glide")) {
        new Glide(".glide").mount();
      }

      // Hamburger menu toggle
      if (document.querySelector(".hamburger-menu")) {
        document.querySelector(".hamburger-menu").addEventListener("click", function () {
          this.classList.toggle("active");
        });
      }
    </script>
    <script>
      function updateTime() {
        const dateElement = document.getElementById("date");
        const timeElement = document.getElementById("time");
        const now = new Date();

        // Format the date as 'Day, Month Date, Year'
        const options = {
          weekday: "long",
          year: "numeric",
          month: "long",
          day: "numeric",
        };
        dateElement.textContent = now.toLocaleDateString(undefined, options);

        // Format the time as 'HH:MM:SS AM/PM'
        timeElement.textContent = now.toLocaleTimeString(undefined, {
          hour: "2-digit",
          minute: "2-digit",
          second: "2-digit",
          hour12: true,
        });
      }

      setInterval(updateTime, 1000); // Update every second
      updateTime(); // Initial call to display the date and time immediately
    </script>

    <script>
      function isElementInViewport(el) {
        const rect = el.getBoundingClientRect();
        return (
          rect.top >= 0 &&
          rect.left >= 0 &&
          rect.bottom <=
            (window.innerHeight || document.documentElement.clientHeight) &&
          rect.right <=
            (window.innerWidth || document.documentElement.clientWidth)
        );
      }

      function handleScroll() {
        const timelineItems = document.querySelectorAll(".timeline-item");
        timelineItems.forEach((item) => {
          if (isElementInViewport(item)) {
            item.classList.add("show");
          }
        });
      }

      window.addEventListener("scroll", handleScroll);
      window.addEventListener("resize", handleScroll);

      // Initial call to handle items in viewport on page load
      handleScroll();
    </script>

    <script>
      function animateValue(id, start, end, duration) {
        let current = start;
        const range = end - start;
        const increment = end > start ? 1 : -1;
        const stepTime = Math.abs(Math.floor(duration / range));
        const obj = document.getElementById(id);
        const timer = setInterval(() => {
          current += increment;
          obj.innerHTML = current;
          if (current == end) {
            clearInterval(timer);
          }
        }, stepTime);
      }

      function isElementInViewport(el) {
        const rect = el.getBoundingClientRect();
        return (
          rect.top <
            (window.innerHeight || document.documentElement.clientHeight) &&
          rect.bottom > 0
        );
      }

      function handleScroll() {
        const statsSection = document.querySelector(".impact");
        if (isElementInViewport(statsSection)) {
          animateValue("bene-count", 0, 300, 2000);
          animateValue("part-count", 0, 27, 2000);
          animateValue("stat-count", 0, 19, 2000);
          window.removeEventListener("scroll", handleScroll);
        }
      }

      window.addEventListener("scroll", handleScroll);
      handleScroll();
    </script>
    
    <script>
      function isElementInViewport(el) {
        const rect = el.getBoundingClientRect();
        return (
          rect.top >= 0 &&
          rect.left >= 0 &&
          rect.bottom <=
            (window.innerHeight || document.documentElement.clientHeight) &&
          rect.right <=
            (window.innerWidth || document.documentElement.clientWidth)
        );
      }

      function handleScroll() {
        const timelineItems = document.querySelectorAll(".timeline-item");
        timelineItems.forEach((item) => {
          if (isElementInViewport(item)) {
            item.classList.add("show");
          }
        });
      }

      window.addEventListener("scroll", handleScroll);
      window.addEventListener("resize", handleScroll);

      // Initial call to handle items in viewport on page load
      handleScroll();
    </script>

    <script>
      const statCards = document.querySelectorAll(".stat-card");
      const targetValues = {
        housed: 72,
        meals: 7500,
        sponsored: 124,
      };

      const graphData = {
        housed: [10, 16, 18, 32, 56, 62, 72],
        meals: [833, 1000, 2167, 2333, 3500, 4667, 7500],
        sponsored: [40, 55, 70, 82, 90, 96, 124],
      };

      function animateValue(elem, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
          if (!startTimestamp) startTimestamp = timestamp;
          const progress = Math.min((timestamp - startTimestamp) / duration, 1);
          elem.innerHTML = Math.floor(progress * (end - start) + start);
          if (progress < 1) {
            window.requestAnimationFrame(step);
          }
        };
        window.requestAnimationFrame(step);
      }

      function createGraph(canvas, data) {
        const ctx = canvas.getContext("2d");
        new Chart(ctx, {
          type: "line",
          data: {
            labels: ["2018", "2019", "2020", "2021", "2022", "2023", "2024"],
            datasets: [
              {
                label: "Value",
                data: data,
                borderColor: "#ef4444",
                backgroundColor: "rgba(239, 68, 68, 0.1)",
                tension: 0.1,
                fill: true,
              },
            ],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
              y: {
                beginAtZero: true,
                ticks: { color: "#6b7280" },
              },
              x: {
                ticks: { color: "#6b7280" },
              },
            },
            plugins: {
              legend: { display: false },
            },
          },
        });
      }

      statCards.forEach((card) => {
        const valueElem = card.querySelector(".card-value");
        const type = card.dataset.type;
        const targetValue = targetValues[type];

        animateValue(valueElem, 0, targetValue, 2000);

        card.addEventListener("click", () => {
          if (card.classList.contains("expanded")) {
            card.classList.remove("expanded");
          } else {
            statCards.forEach((c) => c.classList.remove("expanded"));
            card.classList.add("expanded");
            const canvas = card.querySelector("canvas");
            createGraph(canvas, graphData[type]);
          }
        });
      });
    </script>
<script>
  window.addEventListener("scroll", function() {
    const header = document.querySelector('.header');
    const navbar = document.querySelector('.navbar');
    const scrollPosition = window.pageYOffset || document.documentElement.scrollTop;

    // Ajouter la classe sticky quand on scroll après 50px (pour tenir compte du header)
    if (scrollPosition > 50) {
        navbar.classList.add("sticky");
        if (header) {
          header.style.transform = "translateY(-100%)";
        }
    } else {
        navbar.classList.remove("sticky");
        if (header) {
          header.style.transform = "translateY(0)";
        }
    }
  });

  const header = document.querySelector('.header');
  if (header) {
    header.style.transition = "transform 0.3s ease";
  }

  if (document.querySelector('.hamburger-menu')) {
    document.querySelector('.hamburger-menu').addEventListener('click', function() {
      this.classList.toggle('active');
    });
  }
</script>
  </body>
</html>
