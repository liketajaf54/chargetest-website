document.addEventListener('DOMContentLoaded', function() {
    var pageLoader = document.getElementById('pageLoader');
    var burgerMenu = document.getElementById('burgerMenu');
    var mainNav = document.getElementById('mainNav');
    var cookieBanner = document.getElementById('cookieBanner');
    var cookieSettingsPanel = document.getElementById('cookieSettingsPanel');
    
    setTimeout(function() {
        if (pageLoader) {
            pageLoader.classList.add('hidden');
        }
    }, 800);
    
    if (burgerMenu && mainNav) {
        burgerMenu.addEventListener('click', function() {
            burgerMenu.classList.toggle('active');
            mainNav.classList.toggle('active');
        });
    }
    
    var isHomePage = window.location.pathname === '/' || 
                     window.location.pathname === '/index.php' || 
                     window.location.pathname.endsWith('/index.php') ||
                     window.location.pathname === '';
    
    if (isHomePage && cookieBanner && !getCookie('cookie_consent')) {
        setTimeout(function() {
            cookieBanner.classList.add('show');
        }, 1000);
    }
    
    var cookieAccept = document.getElementById('cookieAccept');
    var cookieReject = document.getElementById('cookieReject');
    var cookieSettings = document.getElementById('cookieSettings');
    var cookieSave = document.getElementById('cookieSave');
    
    if (cookieAccept) {
        cookieAccept.addEventListener('click', function() {
            setCookie('cookie_consent', 'accepted', 365);
            setCookie('analytics', 'true', 365);
            hideCookieBanner();
        });
    }
    
    if (cookieReject) {
        cookieReject.addEventListener('click', function() {
            setCookie('cookie_consent', 'rejected', 365);
            setCookie('analytics', 'false', 365);
            hideCookieBanner();
        });
    }
    
    if (cookieSettings && cookieSettingsPanel) {
        cookieSettings.addEventListener('click', function() {
            cookieSettingsPanel.classList.toggle('show');
        });
    }
    
    if (cookieSave) {
        cookieSave.addEventListener('click', function() {
            var analyticsCookie = document.getElementById('analyticsCookie');
            setCookie('cookie_consent', 'custom', 365);
            setCookie('analytics', analyticsCookie && analyticsCookie.checked ? 'true' : 'false', 365);
            hideCookieBanner();
        });
    }
    
    function setCookie(name, value, days) {
        var expires = '';
        if (days) {
            var date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = '; expires=' + date.toUTCString();
        }
        document.cookie = name + '=' + value + expires + '; path=/';
    }
    
    function getCookie(name) {
        var nameEQ = name + '=';
        var ca = document.cookie.split(';');
        for (var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) === ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }
    
    function hideCookieBanner() {
        if (cookieBanner) {
            cookieBanner.classList.remove('show');
        }
    }
    
    var links = document.querySelectorAll('a[href]');
    links.forEach(function(link) {
        var href = link.getAttribute('href');
        if (href && !href.startsWith('#') && !href.startsWith('mailto:') && !href.startsWith('http')) {
            link.addEventListener('click', function(e) {
                if (pageLoader) {
                    pageLoader.classList.remove('hidden');
                }
            });
        }
    });
    
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            if (pageLoader) {
                pageLoader.classList.add('hidden');
            }
        }
    });
});
