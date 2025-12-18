<style>
    .site-footer {
        background: #003155;
        color: white;
        padding: 60px 0 30px;
        margin-top: 80px;
        width: 100vw;
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
    }

    .footer-container {
        max-width: 1390px;
        margin: 0 auto;
        padding: 0 40px;
    }

    .footer-top {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 60px;
        margin-bottom: 50px;
    }

    .footer-column h3 {
        font-size: 16px;
        font-weight: 700;
        color: white;
        margin-bottom: 20px;
    }

    .footer-column ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-column ul li {
        margin-bottom: 12px;
    }

    .footer-column ul li a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        font-size: 15px;
        transition: color 0.3s ease;
    }

    .footer-column ul li a:hover {
        color: white;
    }

    .footer-logo {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .footer-logo-text {
        font-size: 18px;
        font-weight: 700;
        color: white;
    }

    .footer-logo-badge {
        background: rgba(255, 255, 255, 0.15);
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .footer-middle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 30px 0;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .footer-home-icon {
        width: 24px;
        height: 24px;
        color: white;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .footer-home-icon:hover {
        color: #ffa41f;
    }

    .footer-social {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .footer-social a {
        color: white;
        transition: color 0.3s ease;
    }

    .footer-social a:hover {
        color: #ffa41f;
    }

    .footer-social svg {
        width: 20px;
        height: 20px;
    }

    .footer-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 30px;
    }

    .footer-copyright {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.6);
    }

    .footer-links {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .footer-links a {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.6);
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .footer-links a:hover {
        color: white;
    }

    .footer-links span {
        color: rgba(255, 255, 255, 0.3);
    }
</style>

<footer class="site-footer">
    <div class="footer-container">
        <!-- Footer Top - 4 Columns -->
        <div class="footer-top">
            <!-- Column 1: Domains -->
            <div class="footer-column">
                <h3>Domains</h3>
                <ul>
                    <li><a href="#">Buy domain</a></li>
                    <li><a href="#">Rates</a></li>
                    <li><a href="#">Whois</a></li>
                </ul>
            </div>

            <!-- Column 2: Services -->
            <div class="footer-column">
                <h3>Services</h3>
                <ul>
                    <li><a href="#">Web hosting</a></li>
                </ul>
            </div>

            <!-- Column 3: About us -->
            <div class="footer-column">
                <h3>About us</h3>
                <ul>
                    <li><a href="#">Contact us</a></li>
                    <li><a href="#">Customer area</a></li>
                    <li><a href="#">The company</a></li>
                </ul>
            </div>

            <!-- Column 4: Logo -->
            <div class="footer-column">
                <div class="footer-logo">
                    <span class="footer-logo-text">SECTIGO</span>
                    <span class="footer-logo-badge">Platinum Partner</span>
                </div>
            </div>
        </div>

        <!-- Footer Middle - Home Icon and Social Links -->
        <div class="footer-middle">
            <a href="/">
                <svg class="footer-home-icon" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22" fill="none" stroke="currentColor" stroke-width="2"></polyline>
                </svg>
            </a>

            <div class="footer-social">
                <!-- Facebook -->
                <a href="#" aria-label="Facebook">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                    </svg>
                </a>

                <!-- Instagram -->
                <a href="#" aria-label="Instagram">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                    </svg>
                </a>

                <!-- Twitter -->
                <a href="#" aria-label="Twitter">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                    </svg>
                </a>

                <!-- LinkedIn -->
                <a href="#" aria-label="LinkedIn">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                        <rect x="2" y="9" width="4" height="12"></rect>
                        <circle cx="4" cy="4" r="2"></circle>
                    </svg>
                </a>

                <!-- WhatsApp -->
                <a href="#" aria-label="WhatsApp">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"></path>
                    </svg>
                </a>

                <!-- Email -->
                <a href="#" aria-label="Email">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                </a>

                <!-- Skype -->
                <a href="#" aria-label="Skype">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12.069 18.874c-4.023 0-5.82-1.979-5.82-3.464 0-.765.561-1.296 1.333-1.296 1.723 0 1.273 2.477 4.487 2.477 1.641 0 2.55-.895 2.55-1.811 0-.551-.269-1.16-1.354-1.429l-3.576-.895c-2.88-.724-3.403-2.286-3.403-3.751 0-3.047 2.861-4.191 5.549-4.191 2.471 0 5.393 1.373 5.393 3.199 0 .784-.688 1.24-1.453 1.24-1.469 0-1.198-2.037-4.164-2.037-1.469 0-2.292.664-2.292 1.617s1.153 1.258 2.157 1.487l2.637.587c2.891.649 3.624 2.346 3.624 3.944 0 2.476-1.902 4.324-5.722 4.324m11.084-4.882l-.029.135-.044-.24c.015.045.044.074.059.12.12-.675.181-1.363.181-2.052 0-1.529-.301-3.012-.898-4.42-.569-1.348-1.395-2.562-2.427-3.596-1.049-1.033-2.247-1.856-3.595-2.426-1.318-.631-2.801-.93-4.328-.93-.72 0-1.444.07-2.143.204l.119.06-.239-.033.119-.025C8.91.274 7.829 0 6.731 0c-1.789 0-3.47.698-4.736 1.967C.729 3.235.032 4.923.032 6.716c0 1.143.292 2.265.844 3.258l.02-.124.041.239-.06-.115c-.114.645-.172 1.299-.172 1.955 0 1.53.3 3.017.884 4.416.568 1.362 1.378 2.576 2.427 3.609 1.034 1.05 2.247 1.857 3.595 2.442 1.394.6 2.877.898 4.404.898.659 0 1.334-.06 1.977-.179l-.119-.062.24.046-.135.03c1.002.569 2.126.871 3.294.871 1.783 0 3.459-.69 4.733-1.963 1.259-1.259 1.962-2.951 1.962-4.749 0-1.138-.299-2.262-.853-3.266"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Footer Bottom - Copyright and Links -->
        <div class="footer-bottom">
            <div class="footer-copyright">
                © 2025 Soluciones Corporativas IP, SL
            </div>

            <div class="footer-links">
                <a href="#">Abuse Policy</a>
                <span>·</span>
                <a href="#">Registrant Rights</a>
                <span>·</span>
                <a href="#">Privacy Policy</a>
                <span>·</span>
                <a href="#">Legal</a>
                <span>·</span>
                <a href="#">ICANN appearing on this page</a>
            </div>
        </div>
    </div>
</footer>
