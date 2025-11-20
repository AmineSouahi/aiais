<div class="header" id="topbar">
    <div class="social-icons">
        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=contact.aiais@gmail.com" target="_blank">
            <img src="/email.svg" alt="" />
        </a>
        <a href="https://web.facebook.com/Hani.elharraq" target="_blank">
            <img src="/facebook.svg" alt="" />
        </a>
        <a href="https://www.instagram.com/initiative_alamal_association_?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank">
            <img src="/instagram.svg" alt="" />
        </a>
        <a href="https://www.linkedin.com/in/association-initiative-al-amal-pour-l-int%C3%A9gration-sociale-6569662b5/" target="_blank">
            <img src="/linkedin.svg" alt="" />
        </a>
    </div>
    <div class="date-time">
        <span id="date"></span> | <span id="time"></span>
    </div>
</div>

<div class="navbar" id="navbar">
    <div class="logo">
        <a href="/"><img src="/LOGO.png" alt="Logo" /></a>
    </div>
    <div class="nav-links">
        <div class="dropdown">
            <a href="/quiNousSomme" class="dropbtn">{{ __('welcome.Qui nous sommes') }}</a>
            <div class="dropdown-content">
                <a href="/quiNousSomme#intro">Association Initiative Al Amal</a>
                <a href="/quiNousSomme#word">Mot de Président</a>
                <a href="/quiNousSomme#timeline">Notre Histoire</a>
                <a href="/quiNousSomme#board">Bureau Exécutif</a>
            </div>
        </div>
        <a href="/Cequenousfaisons">{{ __('welcome.Ce que nous faisons') }}</a>
        <a href="/Noussoutenir">{{ __('welcome.Nous soutenir') }}</a>
        <a href="/post">{{ __('welcome.News') }}</a>
    </div>

    <div class="nav-buttons">
        <div class="first-button">
            <a href="/donation" class="donate">{{ __('welcome.FAIRE UN DON') }}</a>
        </div>
        <div class="second-button">
            <a href="/partenair" class="partner">{{ __('welcome.Partenaire') }}</a>
        </div>
    </div>

    <div class="hamburger-menu">
        <div class="bar"></div>
        <div class="bar"></div>
        <div class="bar"></div>
    </div>
</div>

<div class="side-menu">
    <a href="/quiNousSomme">{{ __('welcome.Qui nous sommes') }}</a>
    <a href="/Cequenousfaisons">{{ __('welcome.Ce que nous faisons') }}</a>
    <a href="/Noussoutenir">{{ __('welcome.Nous soutenir') }}</a>
    <a href="/post">{{ __('welcome.News') }}</a>
    <a href="/donation">{{ __('welcome.FAIRE UN DON') }}</a>
    <a href="/partenair">{{ __('welcome.Partenaire') }}</a>
</div>

